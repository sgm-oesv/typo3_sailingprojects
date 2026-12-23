<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Controller;

use Psr\Http\Message\ResponseInterface;
use Sgmoesv\Sailingprojects\Domain\Model\Project;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Service\FlexFormService;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Sgmoesv\Sailingprojects\Domain\Repository\ProjectRepository;
use TYPO3\CMS\Extbase\Attribute\AsController;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

#[AsController]
final class ProjectController extends ActionController
{
    public function __construct(
        private readonly ProjectRepository $projectRepository,
    ) {}

    public function initializeAction(): void
    {
        // Storage-PID aus TypoScript-Settings oder FlexForm des Content-Elements
        $storagePid = (int)($this->getEffectiveSetting('storagePage') ?? 0);
        $this->projectRepository->setStoragePid($storagePid > 0 ? $storagePid : null);
    }

    /**
     * Wert aus dem pi_flexform des aktuellen Content-Elements lesen
     * (settings.<key>), falls er nicht ueber die TypoScript-Settings gemerged wurde.
     */
    protected function getFlexformSetting(string $key): ?string
    {
        $value = $this->getFlexformValue($key);
        if ($value === null) {
            return null;
        }
        if (is_array($value)) {
            // Checkbox-/Mehrfachfelder liefern ein Array – als kommaseparierten String zurück
            $value = implode(',', array_map('strval', $value));
        }
        $value = trim((string)$value, ',');
        return $value === '' ? null : $value;
    }

    /**
     * Effektiver Einstellungswert: FlexForm-Rohwert (pi_flexform) hat Vorrang,
     * TypoScript-Settings nur als Fallback. Liefert string|array|null.
     */
    protected function getEffectiveSetting(string $key): mixed
    {
        $flexformValue = $this->getFlexformValue($key);
        if ($flexformValue !== null && $flexformValue !== '' && $flexformValue !== []) {
            return $flexformValue;
        }
        return $this->settings[$key] ?? null;
    }

    /**
     * Rohwert aus dem pi_flexform des aktuellen Content-Elements (settings.<key>),
     * unbearbeitet (string|array|null) – Checkbox-Felder kommen als Array.
     */
    protected function getFlexformValue(string $key): mixed
    {
        $flexformXml = '';
        $contentObject = $this->request->getAttribute('currentContentObject');
        if ($contentObject !== null) {
            $flexformXml = (string)($contentObject->data['pi_flexform'] ?? '');
        }
        if ($flexformXml === '' && method_exists($this->configurationManager, 'getContentObject')) {
            $cObj = $this->configurationManager->getContentObject();
            $flexformXml = (string)($cObj?->data['pi_flexform'] ?? '');
        }
        if ($flexformXml === '') {
            return null;
        }
        $data = GeneralUtility::makeInstance(FlexFormService::class)->convertFlexFormContentToArray($flexformXml);
        return $data['settings'][$key] ?? null;
    }

    /**
     * "Projekt melden"-Karte (settings.showSubmitCard + settings.submitCardText aus dem FlexForm)
     * ans Template reichen. Wird von List- und OeSV-Kader-Ansicht (ListView-Partial) verwendet.
     */
    protected function assignSubmitCard(): void
    {
        $show = $this->getEffectiveSetting('showSubmitCard');
        $this->view->assign('showSubmitCard', $show === '1' || $show === 1 || $show === true);
        $this->view->assign('submitCardText', (string)($this->getEffectiveSetting('submitCardText') ?? ''));
        $this->view->assign('submitCardLink', trim((string)($this->getEffectiveSetting('submitCardLink') ?? '')));
    }

    /**
     * Detail-Seiten-PID (settings.detailPage aus dem FlexForm) ans Template reichen.
     */
    protected function assignDetailPid(): void
    {
        // Detail-Seiten-PID aus TypoScript-Settings oder FlexForm des Content-Elements
        $detailPid = (int)($this->getEffectiveSetting('detailPage') ?? 0);
        if ($detailPid <= 0) {
            // Fallback: Seite suchen, auf der ein ProjectDetail-Content-Element liegt
            $detailPid = $this->findDetailPagePid();
        }
        $this->view->assign('detailPid', $detailPid > 0 ? $detailPid : null);
    }

    /**
     * PID der ersten Seite mit einem ProjectDetail-Content-Element (damit Detail-Links
     * auch ohne konfigurierte Detail-Seite funktionieren).
     */
    private function findDetailPagePid(): int
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tt_content');
        $row = $queryBuilder
            ->select('pid')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq('CType', $queryBuilder->createNamedParameter('sailingprojects_projectdetail')),
                $queryBuilder->expr()->eq('deleted', 0),
                $queryBuilder->expr()->eq('hidden', 0)
            )
            ->orderBy('uid')
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchAssociative();
        return is_array($row) ? (int)$row['pid'] : 0;
    }

    /**
     * Im Content-Element (FlexForm) ausgewählte Typen/Bereiche; leer = alle.
     *
     * @return int[]
     */
    protected function getSelectedAreas(): array
    {
        $raw = $this->getEffectiveSetting('areas');
        if (is_array($raw)) {
            $values = $raw;
        } else {
            $values = GeneralUtility::trimExplode(',', (string)$raw, true);
        }
        // nur numerische Werte zulassen (verhindert z. B. intval('Array') = 0)
        $areas = [];
        foreach ($values as $value) {
            if (is_numeric($value)) {
                $areas[] = (int)$value;
            }
        }
        // nur definierte Bereichswerte (0-6); ungültige/leere Auswahl = alle ausgeben
        $valid = array_intersect(array_unique($areas), range(0, 6));
        if ($areas !== [] && $valid === []) {
            GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__)->warning(
                'sailingprojects: ungueltiger FlexForm-Wert settings.areas wird ignoriert (erwartet: 0-6). Rohwert: ' . json_encode($raw),
                ['raw' => $raw]
            );
        }
        return array_values($valid);
    }

    /**
     * Standard-Ansicht der Projektliste (list|grid) aus TypoScript-Settings oder FlexForm.
     */
    protected function getDefaultView(): string
    {
        $raw = $this->getEffectiveSetting('defaultView');
        return $raw === 'grid' ? 'grid' : 'list';
    }

    /**
     * FlexForm-Option settings.limit (max. Anzahl Projekte, v. a. Slider); 0 = kein Limit.
     */
    protected function getLimit(): ?int
    {
        $raw = $this->getEffectiveSetting('limit');
        $limit = (int)(is_array($raw) ? ($raw[0] ?? 0) : $raw);
        return $limit > 0 ? $limit : null;
    }

    /**
     * FlexForm-Option "nur laufende Projekte" (settings.onlyOngoing) als bool.
     */
    protected function isOnlyOngoing(): bool
    {
        $raw = $this->getEffectiveSetting('onlyOngoing');
        return in_array($raw, ['1', 1, true, 'on'], true);
    }

    public function listAction(
        ?string $search = null,
        ?string $area = null,
        ?string $view = null,
    ): ResponseInterface {
        $this->assignDetailPid();
        $areaInt = ($area !== null && $area !== '') ? (int)$area : null;
        $allowedAreas = $this->getSelectedAreas();
        // ohne expliziten view-Parameter die im FlexForm gewählte Standard-Ansicht
        $view = ($view === 'grid' || $view === 'list') ? $view : $this->getDefaultView();
        // Sortierung läuft clientseitig über die Tabellenheader (List.js)
        $projects = $this->projectRepository->findFiltered($search, $areaInt, 'date-desc', $allowedAreas, $this->isOnlyOngoing());

        // Checkbox-Zustand der Bereichs-/Typen-Filter im Frontend
        $this->view->assignMultiple([
                'projects' => $projects,
                'search' => $search ?? '',
                'area' => $area ?? '',
                'view' => $view === 'grid' ? 'grid' : 'list',
                'showViewToggle' => true,
            ]);
        $this->assignSubmitCard();
        return $this->htmlResponse();
    }

    /**
     * OeSV-Kader: immer Kachelansicht (Tile view), ohne Umschaltmöglichkeit zum List-View.
     */
    public function oesvAction(?string $search = null, ?string $area = null): ResponseInterface
    {
        $this->assignDetailPid();
        $areaInt = ($area !== null && $area !== '') ? (int)$area : null;
        $allowedAreas = $this->getSelectedAreas();
        $projects = $this->projectRepository->findFiltered($search, $areaInt, 'date-desc', $allowedAreas, $this->isOnlyOngoing());

        $this->view->assignMultiple([
                'projects' => $projects,
                'search' => $search ?? '',
                'area' => $area ?? '',
                'view' => 'grid',
                'showViewToggle' => false,
            ]);
        $this->assignSubmitCard();
        return $this->htmlResponse();
    }

    public function detailAction(Project $project): ResponseInterface
    {
        $this->assignDetailPid();
        $memberUids = [];
        foreach ($project->getMembers() as $membership) {
            $member = $membership->getMember();
            if ($member !== null) {
                $memberUids[] = $member->getUid();
            }
        }

        $otherProjects = $this->projectRepository->findOtherProjectsOfMembers($memberUids, $project->getUid());

        $newsCategoryUids = [];
        foreach ($project->getCategories() as $category) {
            $newsCategoryUids[] = $category->getUid();
        }
        $newsCategoryUids = implode(',', $newsCategoryUids);

        $this->view->assignMultiple([
                'project' => $project,
                'otherProjects' => $otherProjects,
                'personDetails' => $this->buildPersonDetails($project),
                'videoEmbedUrl' => self::youtubeEmbedUrl($project->getVideoUrl()),
                'newsCategoryUids' => $newsCategoryUids,
                // FlexForm settings.headerMode: 'content' = Headerbild im Plugin-Inhalt,
                // 'page' = Headerbild ersetzt das Media-Element der Seite (siehe headerAction)
                'headerInContent' => $this->getEffectiveSetting('headerMode') !== 'page',
            ]);
        return $this->htmlResponse();
    }

    /**
     * Wird per TypoScript-Override anstelle des Standard-Media-Elements gerendert
     * (tt_content.media =< tt_content.list.20.Sailingprojects_Projectheader), sobald die
     * Seite per ProjectDetail-URL mit Projekt-Parameter aufgerufen wird. Entscheidet anhand
     * des FlexForm-Werts settings.headerMode des Detail-Elements auf dieser Seite:
     *  - 'page': Headerbild des Projekts als Seiten-Header ausgeben
     *  - sonst (oder Projekt ohne Headerbild): Fallback = die urspruenglichen Dateien
     *    des ersetzten Media-Elements rendern (Standardverhalten bleibt erhalten)
     */
    public function headerAction(): ResponseInterface
    {
        $project = null;
        if ($this->getDetailHeaderMode() === 'page') {
            $projectUid = (int)($this->request->getQueryParams()['tx_sailingprojects_projectdetail']['project'] ?? 0);
            if ($projectUid > 0) {
                $project = $this->projectRepository->findByUid($projectUid);
                if ($project === null || $project->getHeaderImage() === null) {
                    $project = null;
                }
            }
        }

        $files = [];
        if ($project === null) {
            $contentObject = $this->request->getAttribute('currentContentObject');
            $ceUid = (int)($contentObject?->data['uid'] ?? 0);
            if ($ceUid > 0) {
                $files = $this->getMediaFilesOfContentElement($ceUid);
            }
        }

        $this->view->assignMultiple([
                'project' => $project,
                'files' => $files,
            ]);
        return $this->htmlResponse();
    }

    /**
     * settings.headerMode aus dem FlexForm des ProjectDetail-Elements auf der aktuellen Seite.
     */
    private function getDetailHeaderMode(): string
    {
        $contentObject = $this->request->getAttribute('currentContentObject');
        $pid = (int)($contentObject?->data['pid'] ?? 0);
        if ($pid <= 0) {
            return 'content';
        }
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tt_content');
        $row = $queryBuilder
            ->select('pi_flexform')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($pid, \TYPO3\CMS\Core\Database\Connection::PARAM_INT)),
                $queryBuilder->expr()->eq('CType', $queryBuilder->createNamedParameter('sailingprojects_projectdetail')),
                $queryBuilder->expr()->eq('deleted', 0),
                $queryBuilder->expr()->eq('hidden', 0)
            )
            ->orderBy('uid')
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchAssociative();
        if (!is_array($row) || (string)($row['pi_flexform'] ?? '') === '') {
            return 'content';
        }
        $data = GeneralUtility::makeInstance(FlexFormService::class)
            ->convertFlexFormContentToArray((string)$row['pi_flexform']);
        $mode = $data['settings']['headerMode'] ?? 'content';
        return $mode === 'page' ? 'page' : 'content';
    }

    /**
     * FAL-Dateien (Feld 'media') eines tt_content-Records als File-Objekte –
     * Fallback, damit das urspruengliche Media-Element im Modus 'content' unveraendert rendert.
     *
     * @return array<int, \TYPO3\CMS\Core\Resource\FileInterface>
     */
    private function getMediaFilesOfContentElement(int $ceUid): array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('sys_file_reference');
        $rows = $queryBuilder
            ->select('uid_local')
            ->from('sys_file_reference')
            ->where(
                $queryBuilder->expr()->eq('tablenames', $queryBuilder->createNamedParameter('tt_content')),
                $queryBuilder->expr()->eq('fieldname', $queryBuilder->createNamedParameter('media')),
                $queryBuilder->expr()->eq('uid_foreign', $queryBuilder->createNamedParameter($ceUid, \TYPO3\CMS\Core\Database\Connection::PARAM_INT)),
                $queryBuilder->expr()->eq('deleted', 0)
            )
            ->orderBy('sorting_foreign')
            ->executeQuery()
            ->fetchAllAssociative();
        $resourceFactory = GeneralUtility::makeInstance(ResourceFactory::class);
        $files = [];
        foreach ($rows as $row) {
            try {
                $files[] = $resourceFactory->getFileObject((int)$row['uid_local']);
            } catch (\Throwable) {
                // Datei nicht mehr vorhanden – ueberspringen
            }
        }
        return $files;
    }

    /**
     * Personen des Projekts für die Avatar-Zeile/Lightbox im Detail-View:
     * Leader zuerst, dann Mitglieder – jede Person nur einmal, angereichert um
     * die Mitgliedschafts-Daten (Spitzname, Aufgaben, Zeitraum) und die weiteren
     * Projekte dieser Person.
     *
     * @return array<int, array{member: \Sgmoesv\Sailingprojects\Domain\Model\Member, portrait: mixed, nickname: string, tasks: string, startDate: ?\DateTimeImmutable, endDate: ?\DateTimeImmutable, isLeader: bool, otherProjects: mixed}>
     */
    private function buildPersonDetails(Project $project): array
    {
        $leaderUids = [];
        foreach ($project->getLeaders() as $leader) {
            $leaderUids[(int)$leader->getUid()] = true;
        }

        $personDetails = [];
        $seen = [];

        $addPerson = function (\Sgmoesv\Sailingprojects\Domain\Model\Member $member, $membership, bool $isLeader) use (&$personDetails, &$seen, $project) {
            $uid = (int)$member->getUid();
            if ($uid <= 0 || isset($seen[$uid])) {
                return;
            }
            $seen[$uid] = true;
            $personDetails[$uid] = [
                'member' => $member,
                'portrait' => $membership?->getPortrait(),
                'nickname' => $membership?->getNickname() ?? '',
                'tasks' => $membership?->getTasks() ?? '',
                'startDate' => $membership?->getStartDate(),
                'endDate' => $membership?->getEndDate(),
                'isLeader' => $isLeader,
                'otherProjects' => $this->projectRepository->findOtherProjectsOfMembers([$uid], $project->getUid()),
                'results' => $this->projectRepository->findResultsOfMember($uid),
            ];
        };

        // 1) Leader (mit Membership-Daten, falls vorhanden)
        foreach ($project->getLeaders() as $leader) {
            $membership = null;
            foreach ($project->getMembers() as $m) {
                if ($m->getMember()?->getUid() === $leader->getUid()) {
                    $membership = $m;
                    break;
                }
            }
            $addPerson($leader, $membership, true);
        }
        // 2) Alle übrigen Mitglieder
        foreach ($project->getMembers() as $membership) {
            $member = $membership->getMember();
            if ($member !== null) {
                $addPerson($member, $membership, isset($leaderUids[(int)$member->getUid()]));
            }
        }

        return $personDetails;
    }

    public function sliderAction(): ResponseInterface
    {
        $this->assignDetailPid();
        $allowedAreas = $this->getSelectedAreas();
        $limit = $this->getLimit();
        $projects = $this->projectRepository->findFeatured('date-desc', $allowedAreas, $this->isOnlyOngoing(), $limit);
        if (count($projects) === 0) {
            $projects = $this->projectRepository->findFiltered(null, null, 'date-desc', $allowedAreas, $this->isOnlyOngoing(), $limit);
        }

        $this->view->assign('projects', $projects);
        return $this->htmlResponse();
    }

    public function featuredAction(?Project $project = null): ResponseInterface
    {
        $this->assignDetailPid();
        if ($project === null) {
            $featured = $this->projectRepository->findFeatured('date-desc', $this->getSelectedAreas(), $this->isOnlyOngoing());
            $project = count($featured) > 0 ? $featured->getFirst() : null;
        }

        $this->view->assignMultiple([
                'project' => $project,
                'videoEmbedUrl' => $project !== null ? self::youtubeEmbedUrl($project->getVideoUrl()) : null,
            ]);
        return $this->htmlResponse();
    }

    private static function youtubeEmbedUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }
        $videoId = null;
        if (preg_match('~(?:youtube\.com/(?:watch\?[^#]*v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $matches)) {
            $videoId = $matches[1];
        }
        if ($videoId === null) {
            return null;
        }
        return 'https://www.youtube.com/embed/' . $videoId;
    }
}
