<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Controller;

use Psr\Http\Message\ResponseInterface;
use Sgmoesv\Sailingprojects\Domain\Model\Project;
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
        // Storage-PID aus dem FlexForm des Content-Elements (settings.storagePage)
        $storagePid = (int)($this->settings['storagePage'] ?? 0);
        $this->projectRepository->setStoragePid($storagePid > 0 ? $storagePid : null);
    }

    /**
     * Detail-Seiten-PID (settings.detailPage aus dem FlexForm) ans Template reichen.
     */
    protected function assignDetailPid(): void
    {
        $detailPid = (int)($this->settings['detailPage'] ?? 0);
        $this->view->assign('detailPid', $detailPid > 0 ? $detailPid : null);
    }

    public function listAction(
        ?string $search = null,
        ?string $area = null,
        string $sort = 'date-desc',
        string $view = 'list',
    ): ResponseInterface {
        $this->assignDetailPid();
        $areaInt = ($area !== null && $area !== '') ? (int)$area : null;
        $projects = $this->projectRepository->findFiltered($search, $areaInt, $sort);

        return $this->htmlResponse(
            $this->view->assignMultiple([
                'projects' => $projects,
                'search' => $search ?? '',
                'area' => $area ?? '',
                'sort' => $sort,
                'view' => $view === 'grid' ? 'grid' : 'list',
            ])
        );
    }

    public function detailAction(Project $project): ResponseInterface
    {
        $this->assignDetailPid();
        $memberUids = [];
        foreach ($project->getMemberships() as $membership) {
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

        return $this->htmlResponse(
            $this->view->assignMultiple([
                'project' => $project,
                'otherProjects' => $otherProjects,
                'videoEmbedUrl' => self::youtubeEmbedUrl($project->getVideoUrl()),
                'newsCategoryUids' => $newsCategoryUids,
            ])
        );
    }

    public function sliderAction(): ResponseInterface
    {
        $this->assignDetailPid();
        $projects = $this->projectRepository->findFeatured();
        if (count($projects) === 0) {
            $projects = $this->projectRepository->findFiltered(null, null, 'date-desc');
        }

        return $this->htmlResponse(
            $this->view->assign('projects', $projects)
        );
    }

    public function featuredAction(?Project $project = null): ResponseInterface
    {
        $this->assignDetailPid();
        if ($project === null) {
            $featured = $this->projectRepository->findFeatured('date-desc');
            $project = count($featured) > 0 ? $featured->getFirst() : null;
        }

        return $this->htmlResponse(
            $this->view->assignMultiple([
                'project' => $project,
                'videoEmbedUrl' => $project !== null ? self::youtubeEmbedUrl($project->getVideoUrl()) : null,
            ])
        );
    }

    private static function youtubeEmbedUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }
        $videoId = null;
        if (preg_match('#(?:youtube\.com/(?:watch\?[^#]*v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $matches)) {
            $videoId = $matches[1];
        }
        if ($videoId === null) {
            return null;
        }
        return 'https://www.youtube.com/embed/' . $videoId;
    }
}
