<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Service\Submission;

use Sgmoesv\Sailingprojects\Exception\SubmissionValidationException;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Http\UploadedFile;
use TYPO3\CMS\Core\Resource\Enum\DuplicationBehavior;
use TYPO3\CMS\Core\Resource\Folder;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

final class ProjectSubmissionService
{
    private const PROJECT_TABLE = 'tx_sailingprojects_domain_model_project';
    private const MEMBER_TABLE = 'tx_sailingprojects_domain_model_member';
    private const MEMBERSHIP_TABLE = 'tx_sailingprojects_domain_model_membership';
    private const RESULT_TABLE = 'tx_sailingprojects_domain_model_result';
    private const FIELD_LABELS = [
        'title' => 'tx_sailingprojects_domain_model_project.title',
        'slug' => 'tx_sailingprojects_domain_model_project.slug',
        'shortDescription' => 'tx_sailingprojects_domain_model_project.short_description',
        'startDate' => 'tx_sailingprojects_domain_model_project.start_date',
        'endDate' => 'tx_sailingprojects_domain_model_project.end_date',
        'area' => 'tx_sailingprojects_domain_model_project.area',
        'maxPersons' => 'tx_sailingprojects_domain_model_project.max_persons',
        'website' => 'tx_sailingprojects_domain_model_project.website',
        'trackingUrl' => 'tx_sailingprojects_domain_model_project.tracking_url',
        'videoUrl' => 'tx_sailingprojects_domain_model_project.video_url',
        'homeBase' => 'tx_sailingprojects_domain_model_project.home_base',
        'boatName' => 'tx_sailingprojects_domain_model_project.boat_name',
        'socialYoutube' => 'tx_sailingprojects_domain_model_project.social_youtube',
        'socialFacebook' => 'tx_sailingprojects_domain_model_project.social_facebook',
        'socialInstagram' => 'tx_sailingprojects_domain_model_project.social_instagram',
        'socialLinkedin' => 'tx_sailingprojects_domain_model_project.social_linkedin',
        'firstName' => 'tx_sailingprojects_domain_model_member.first_name',
        'lastName' => 'tx_sailingprojects_domain_model_member.last_name',
        'oesvId' => 'tx_sailingprojects_domain_model_member.oesv_id',
        'nickname' => 'tx_sailingprojects_domain_model_membership.nickname',
        'eventTitle' => 'tx_sailingprojects_domain_model_result.event_title',
        'country' => 'tx_sailingprojects_domain_model_result.country',
        'placing' => 'tx_sailingprojects_domain_model_result.placing',
        'participants' => 'tx_sailingprojects_domain_model_result.participants',
        'resultUrl' => 'tx_sailingprojects_domain_model_result.result_url',
        'regattaUrl' => 'tx_sailingprojects_domain_model_result.regatta_url',
        'report' => 'tx_sailingprojects_domain_model_result.report',
    ];

    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly ResourceFactory $resourceFactory,
        private readonly SubmissionDataProvider $dataProvider,
        private readonly ImageUploadValidator $imageUploadValidator,
    ) {}

    public function submit(array $data, array $files, array $config, int $frontendUserId): array
    {
        $errors = [];
        $projectInput = is_array($data['project'] ?? null) ? $data['project'] : [];
        $projectFiles = is_array($files['project'] ?? null) ? $files['project'] : [];
        $membershipInput = is_array($data['memberships'] ?? null) ? $data['memberships'] : [];
        $membershipFiles = is_array($files['memberships'] ?? null) ? $files['memberships'] : [];
        $resultInput = is_array($data['results'] ?? null) ? $data['results'] : [];
        $resultFiles = is_array($files['results'] ?? null) ? $files['results'] : [];

        $memberOptions = $this->dataProvider->getMemberOptions($config['memberStoragePage']);
        $similarProjectOptions = $this->dataProvider->getSimilarProjectOptions($config['storagePage'], $config['areas']);

        $project = $this->normalizeProject(
            $projectInput,
            $config,
            $memberOptions,
            $similarProjectOptions,
            $errors
        );
        // Projektverfasser + Notiz (Top-Level "submitter" aus dem Formular)
        $submitterInput = is_array($data['submitter'] ?? null) ? $data['submitter'] : [];
        $submitterFirstName = $this->text($submitterInput, 'firstName', 255, $errors);
        $submitterLastName = $this->text($submitterInput, 'lastName', 255, $errors);
        $submitterNote = $this->text($submitterInput, 'note', 65535, $errors);
        $project['row']['submitter_note'] = $submitterNote;
        $submitterLabel = trim($submitterFirstName . ' ' . $submitterLastName);
        $memberships = $this->normalizeMemberships($membershipInput, $memberOptions, $membershipFiles, $errors);
        $results = $this->normalizeResults($resultInput, $resultFiles, $errors);
        $uploads = [];
        $this->collectProjectUploads($projectFiles, $uploads, $errors);
        foreach ($memberships as $index => $membership) {
            $this->collectUpload(
                $membershipFiles[$index]['portrait'] ?? null,
                self::MEMBERSHIP_TABLE,
                'portrait',
                'membership:' . $index,
                1,
                $uploads,
                $errors
            );
        }
        foreach ($results as $index => $result) {
            $this->collectUpload(
                $resultFiles[$index]['resultFile'] ?? null,
                self::RESULT_TABLE,
                'result_file',
                'result:' . $index,
                1,
                $uploads,
                $errors
            );
        }

        if ($errors !== []) {
            throw new SubmissionValidationException(array_values(array_unique($errors)));
        }

        $project['row']['slug'] = $this->getUniqueSlug($project['row']['slug'], $config['storagePage']);
        $folder = $this->getOrCreateUploadFolder($config['uploadFolder']);

        $connection = $this->connectionPool->getConnectionForTable(self::PROJECT_TABLE);
        $storedFiles = [];
        $transactionStarted = false;
        $projectFolder = null;

        try {
            $connection->beginTransaction();
            $transactionStarted = true;
            $now = time();
            $memberUids = [];
            $newMemberUids = [];
            $leaderIds = [];
            foreach ($project['leaders'] as $leaderRow) {
                $leaderIds[] = $this->resolveMemberUid($connection, $leaderRow, $config, $newMemberUids, $now);
            }

            foreach ($memberships as $index => $membership) {
                $memberUids[$index] = $this->resolveMemberUid($connection, $membership, $config, $newMemberUids, $now);
                if ($membership['isLeader']) {
                    $leaderIds[] = $memberUids[$index];
                }
            }

            $leaderIds = array_values(array_unique(array_map('intval', $leaderIds)));
            $projectUid = $this->insertProject($connection, $project, $leaderIds, $config, $frontendUserId, $now);
            // Jeder Upload landet in einem eigenen Unterordner "Projekt-<uid>"
            $projectFolder = $folder->createFolder('Projekt-' . $projectUid);
            $membershipUids = $this->insertMemberships($connection, $memberships, $memberUids, $projectUid, $config['storagePage'], $now);
            $resultUids = $this->insertResults($connection, $results, $projectUid, $config['storagePage'], $now);
            $this->persistUploads($connection, $uploads, $projectFolder, $projectUid, $membershipUids, $resultUids, $config['storagePage'], $storedFiles, $now);
            $connection->commit();
        } catch (\Throwable $exception) {
            if ($transactionStarted && $connection->isTransactionActive()) {
                $connection->rollBack();
            }
            foreach (array_reverse($storedFiles) as $storedFile) {
                try {
                    $storedFile->getStorage()->deleteFile($storedFile);
                } catch (\Throwable) {
                }
            }
            if ($projectFolder instanceof Folder) {
                try {
                    $projectFolder->delete();
                } catch (\Throwable) {
                }
            }
            throw $exception;
        }

        return [
            'uid' => $projectUid,
            'title' => $project['row']['title'],
            'area' => $project['row']['area'],
            'submitter' => $submitterLabel,
            'note' => $submitterNote,
        ];
    }

    private function normalizeProject(array $input, array $config, array $memberOptions, array $similarProjectOptions, array &$errors): array
    {
        $title = $this->text($input, 'title', 255, $errors, true);
        $startDate = $this->date($input, 'startDate', $errors);
        $endDate = $this->date($input, 'endDate', $errors);
        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            $errors[] = $this->translate('validation.dateOrder', [$this->label('endDate'), $this->label('startDate')]);
        }

        $areaValue = $input['area'] ?? null;
        $area = is_scalar($areaValue) ? (int)$areaValue : -1;
        if (!in_array($area, $config['areas'], true)) {
            $errors[] = $this->translate('validation.invalidChoice', [$this->label('area')]);
        }

        $maxPersons = $this->nonNegativeInteger($input, 'maxPersons', $errors);
        $leaders = $this->normalizeLeaders($input['leaders'] ?? [], $memberOptions, $errors);
        $similarProjects = $this->relationIds($input['similarProjects'] ?? [], $similarProjectOptions, 20, $this->label('similarProjects'), $errors);
        $slugInput = $this->text($input, 'slug', 255, $errors);
        $slug = $this->slugify($slugInput !== '' ? $slugInput : $title);

        return [
            'row' => [
                'title' => $title,
                'slug' => $slug,
                'short_description' => $this->text($input, 'shortDescription', 160, $errors),
                'description' => $this->sanitizeRichText($this->text($input, 'description', 65535, $errors)),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'area' => $area,
                'featured' => $this->checkbox($input, 'featured') ? 1 : 0,
                'max_persons' => $maxPersons,
                'contact' => $this->plainTextToHtml($this->text($input, 'contact', 65535, $errors)),
                'video_url' => $this->url($input, 'videoUrl', $errors),
                'website' => $this->url($input, 'website', $errors),
                'tracking_url' => $this->url($input, 'trackingUrl', $errors),
                'home_base' => $this->text($input, 'homeBase', 255, $errors),
                'boat_name' => $this->text($input, 'boatName', 255, $errors),
                'boat_description' => $this->plainTextToHtml($this->text($input, 'boatDescription', 65535, $errors)),
                'social_youtube' => $this->url($input, 'socialYoutube', $errors),
                'social_facebook' => $this->url($input, 'socialFacebook', $errors),
                'social_instagram' => $this->url($input, 'socialInstagram', $errors),
                'social_linkedin' => $this->url($input, 'socialLinkedin', $errors),
            ],
            'leaders' => $leaders,
            'categories' => [],
            'similarProjects' => $similarProjects,
        ];
    }

    /**
     * Projektleiter:innen wie Teammitglieder behandeln: bestehende Person
     * auswaehlen oder neue Person anlegen. Altformat (einfache UID-Liste) wird toleriert.
     */
    private function normalizeLeaders(mixed $inputRows, array $memberOptions, array &$errors): array
    {
        if (!is_array($inputRows)) {
            return [];
        }
        $rows = [];
        foreach ($inputRows as $row) {
            if (is_scalar($row)) {
                $id = (int)$row;
                if ($id > 0) {
                    if (!isset($memberOptions[$id])) {
                        $errors[] = $this->translate('validation.invalidChoice', [$this->label('leaders')]);
                    } else {
                        $rows[] = ['member' => $id, 'newMember' => null, 'newMemberKey' => ''];
                    }
                }
                continue;
            }
            if (!is_array($row)) {
                continue;
            }
            $choice = $this->normalizeMemberChoice($row, $memberOptions, true, $errors);
            if ($choice !== null) {
                $rows[] = $choice;
            }
        }
        if (count($rows) > 20) {
            $errors[] = $this->translate('validation.relationCount', [$this->label('leaders'), 20]);
        }
        return $rows;
    }

    /**
     * Gemeinsame Logik fuer "bestehende Person oder neue Person" (Leader + Memberships).
     * Liefert null bei leerer Zeile, wenn $allowEmpty true ist.
     */
    private function normalizeMemberChoice(array $input, array $memberOptions, bool $allowEmpty, array &$errors): ?array
    {
        $memberValue = $input['member'] ?? 0;
        $memberUid = is_scalar($memberValue) ? (int)$memberValue : 0;
        if (!is_scalar($memberValue)) {
            $errors[] = $this->translate('validation.invalidChoice', [$this->label('member')]);
        }
        $newMemberInput = is_array($input['newMember'] ?? null) ? $input['newMember'] : [];
        $firstName = $this->text($newMemberInput, 'firstName', 255, $errors);
        $lastName = $this->text($newMemberInput, 'lastName', 255, $errors);
        $oesvId = $this->text($newMemberInput, 'oesvId', 255, $errors);
        $hasNewMember = $firstName !== '' || $lastName !== '' || $oesvId !== '';

        if ($memberUid > 0 && $hasNewMember) {
            $errors[] = $this->translate('validation.memberChoice');
        } elseif ($memberUid > 0 && !isset($memberOptions[$memberUid])) {
            $errors[] = $this->translate('validation.invalidChoice', [$this->label('member')]);
        } elseif ($memberUid === 0 && !$hasNewMember) {
            if ($allowEmpty) {
                return null;
            }
            $errors[] = $this->translate('validation.memberRequired');
        }

        $newMember = null;
        $newMemberKey = '';
        if ($memberUid === 0 && $hasNewMember) {
            if ($firstName === '' || $lastName === '') {
                $errors[] = $this->translate('validation.memberNameRequired');
            }
            $duplicateUid = $this->dataProvider->findDuplicateMember($firstName, $lastName, $oesvId);
            if ($duplicateUid !== null && $oesvId !== '') {
                $memberUid = $duplicateUid;
            } elseif ($duplicateUid !== null) {
                $errors[] = $this->translate('validation.memberDuplicate', [trim($firstName . ' ' . $lastName)]);
            } else {
                $newMember = ['firstName' => $firstName, 'lastName' => $lastName, 'oesvId' => $oesvId];
                $newMemberKey = $oesvId !== ''
                    ? 'oesv:' . mb_strtolower($oesvId)
                    : 'name:' . mb_strtolower($firstName . ' ' . $lastName);
            }
        }

        return ['member' => $memberUid, 'newMember' => $newMember, 'newMemberKey' => $newMemberKey];
    }

    /**
     * Loest eine Member-/Leader-Zeile zur Personen-UID auf; legt neue Personen einmalig an.
     */
    private function resolveMemberUid(Connection $connection, array $row, array $config, array &$newMemberUids, int $now): int
    {
        if ((int)($row['member'] ?? 0) > 0) {
            return (int)$row['member'];
        }
        $key = (string)($row['newMemberKey'] ?? '');
        if ($key === '' || !is_array($row['newMember'] ?? null)) {
            throw new \RuntimeException('Invalid member row.');
        }
        if (!isset($newMemberUids[$key])) {
            $newMember = $row['newMember'];
            $connection->insert(self::MEMBER_TABLE, [
                'pid' => $config['memberStoragePage'],
                'tstamp' => $now,
                'crdate' => $now,
                'deleted' => 0,
                'sorting' => 0,
                'first_name' => $newMember['firstName'],
                'last_name' => $newMember['lastName'],
                'oesv_id' => $newMember['oesvId'],
                'world_sailing_id' => '',
                'social_youtube' => '',
                'social_facebook' => '',
                'social_instagram' => '',
                'social_linkedin' => '',
            ]);
            $newMemberUids[$key] = (int)$connection->lastInsertId();
        }
        return $newMemberUids[$key];
    }

    private function normalizeMemberships(array $inputRows, array $memberOptions, array $fileRows, array &$errors): array
    {
        $rows = [];
        foreach ($this->rowIndices($inputRows, $fileRows) as $index) {
            $input = is_array($inputRows[$index] ?? null) ? $inputRows[$index] : [];
            $files = is_array($fileRows[$index] ?? null) ? $fileRows[$index] : [];
            if ($this->isEmptyRow($input) && !$this->hasFiles($files)) {
                continue;
            }

            $choice = $this->normalizeMemberChoice($input, $memberOptions, false, $errors);

            $startDate = $this->date($input, 'startDate', $errors);
            $endDate = $this->date($input, 'endDate', $errors);
            if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
                $errors[] = $this->translate('validation.dateOrder', [$this->label('endDate'), $this->label('startDate')]);
            }

            $rows[$index] = [
                'member' => $choice['member'],
                'newMember' => $choice['newMember'],
                'newMemberKey' => $choice['newMemberKey'],
                'isLeader' => $this->checkbox($input, 'isLeader'),
                'data' => [
                    'nickname' => $this->text($input, 'nickname', 255, $errors),
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'tasks' => $this->text($input, 'tasks', 65535, $errors),
                ],
            ];
        }
        return $rows;
    }

    private function normalizeResults(array $inputRows, array $fileRows, array &$errors): array
    {
        $rows = [];
        foreach ($this->rowIndices($inputRows, $fileRows) as $index) {
            $input = is_array($inputRows[$index] ?? null) ? $inputRows[$index] : [];
            $files = is_array($fileRows[$index] ?? null) ? $fileRows[$index] : [];
            if ($this->isEmptyRow($input) && !$this->hasFiles($files)) {
                continue;
            }

            $eventTitle = $this->text($input, 'eventTitle', 255, $errors, true);
            $country = strtoupper($this->text($input, 'country', 3, $errors, true));
            if ($country !== '' && preg_match('/^[A-Z]{3}$/', $country) !== 1) {
                $errors[] = $this->translate('validation.country', [$this->label('country')]);
            }
            $startDate = $this->date($input, 'startDate', $errors);
            $endDate = $this->date($input, 'endDate', $errors);
            if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
                $errors[] = $this->translate('validation.dateOrder', [$this->label('endDate'), $this->label('startDate')]);
            }

            $placing = $this->text($input, 'placing', 50, $errors);
            if ($placing !== '' && (filter_var($placing, FILTER_VALIDATE_INT) === false || (int)$placing < 0)) {
                $errors[] = $this->translate('validation.invalidNumber', [$this->label('placing')]);
            }

            $rows[$index] = [
                'data' => [
                    'event_title' => $eventTitle,
                    'country' => $country,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'placing' => $placing,
                    'participants' => $this->nonNegativeInteger($input, 'participants', $errors),
                    'result_url' => $this->url($input, 'resultUrl', $errors),
                    'regatta_url' => $this->url($input, 'regattaUrl', $errors),
                    'report' => $this->sanitizeRichText($this->text($input, 'report', 65535, $errors)),
                ],
            ];
        }
        return $rows;
    }

    private function collectProjectUploads(array $files, array &$uploads, array &$errors): void
    {
        $fields = [
            'logo' => ['logo', 1],
            'titleImage' => ['title_image', 1],
            'headerImage' => ['header_image', 1],
            'sponsors' => ['sponsors', 20],
            'gallery' => ['gallery', 20],
        ];
        foreach ($fields as $property => [$column, $maxFiles]) {
            $this->collectUpload($files[$property] ?? null, self::PROJECT_TABLE, $column, 'project', $maxFiles, $uploads, $errors);
        }
    }

    private function collectUpload(mixed $value, string $table, string $field, string $foreignKey, int $maxFiles, array &$uploads, array &$errors): void
    {
        $files = $this->uploadedFiles($value);
        if (count($files) > $maxFiles) {
            $errors[] = $this->translate('validation.uploadCount', [$this->label($field), $maxFiles]);
            return;
        }
        foreach ($files as $sorting => $file) {
            $error = $this->imageUploadValidator->validate($file);
            if ($error !== null) {
                $errors[] = $error;
                continue;
            }
            $uploads[] = [
                'file' => $file,
                'extension' => $this->imageUploadValidator->getExtension($file),
                'table' => $table,
                'field' => $field,
                'foreignKey' => $foreignKey,
                'sorting' => $sorting,
            ];
        }
    }

    private function insertProject(Connection $connection, array $project, array $leaderIds, array $config, int $frontendUserId, int $now): int
    {
        $row = array_merge($project['row'], [
            'pid' => $config['storagePage'],
            'tstamp' => $now,
            'crdate' => $now,
            'deleted' => 0,
            'hidden' => 1,
            'sorting' => 0,
            'logo' => 0,
            'title_image' => 0,
            'header_image' => 0,
            'sponsors' => 0,
            'gallery' => 0,
            'leaders' => count($leaderIds),
            'members' => 0,
            'results' => 0,
            'similar_projects' => count($project['similarProjects']),
            'categories' => count($project['categories']),
            'frontend_user' => $frontendUserId,
        ]);
        $connection->insert(self::PROJECT_TABLE, $row);
        $projectUid = (int)$connection->lastInsertId();

        $this->insertRelationIds($connection, 'tx_sailingprojects_domain_model_project_leaders_mm', $projectUid, $leaderIds);
        $this->insertRelationIds($connection, 'tx_sailingprojects_domain_model_project_similar_projects_mm', $projectUid, $project['similarProjects']);
        $this->insertRelationIds(
            $connection,
            'tx_sailingprojects_domain_model_project_category_mm',
            $projectUid,
            $project['categories'],
            ['tablenames' => 'sys_category', 'fieldname' => 'categories']
        );
        return $projectUid;
    }

    private function insertMemberships(Connection $connection, array $memberships, array $memberUids, int $projectUid, int $storagePid, int $now): array
    {
        $uids = [];
        foreach ($memberships as $index => $membership) {
            $connection->insert(self::MEMBERSHIP_TABLE, array_merge($membership['data'], [
                'pid' => $storagePid,
                'tstamp' => $now,
                'crdate' => $now,
                'deleted' => 0,
                'sorting' => count($uids) + 1,
                'project' => $projectUid,
                'member' => $memberUids[$index],
                'portrait' => 0,
            ]));
            $uids[$index] = (int)$connection->lastInsertId();
        }
        $connection->update(self::PROJECT_TABLE, ['members' => count($uids)], ['uid' => $projectUid]);
        return $uids;
    }

    private function insertResults(Connection $connection, array $results, int $projectUid, int $storagePid, int $now): array
    {
        $uids = [];
        foreach ($results as $index => $result) {
            $connection->insert(self::RESULT_TABLE, array_merge($result['data'], [
                'pid' => $storagePid,
                'tstamp' => $now,
                'crdate' => $now,
                'deleted' => 0,
                'sorting' => count($uids) + 1,
                'project' => $projectUid,
                'result_file' => 0,
            ]));
            $uids[$index] = (int)$connection->lastInsertId();
        }
        $connection->update(self::PROJECT_TABLE, ['results' => count($uids)], ['uid' => $projectUid]);
        return $uids;
    }

    /**
     * Liefert den Upload-Ordner und legt ihn (rekursiv) an, falls er noch nicht existiert.
     */
    private function getOrCreateUploadFolder(string $combinedIdentifier): Folder
    {
        try {
            $object = $this->resourceFactory->retrieveFileOrFolderObject($combinedIdentifier);
            if ($object instanceof Folder) {
                return $object;
            }
        } catch (\Throwable) {
            // existiert noch nicht – wird unten segmentweise angelegt
        }

        $parts = explode(':', $combinedIdentifier, 2);
        if (count($parts) !== 2 || (int)$parts[0] <= 0) {
            throw new SubmissionValidationException([$this->translate('validation.uploadFolder')]);
        }
        $current = (int)$parts[0] . ':/';
        $folder = $this->resourceFactory->retrieveFileOrFolderObject($current);
        if (!$folder instanceof Folder) {
            throw new SubmissionValidationException([$this->translate('validation.uploadFolder')]);
        }
        foreach (array_filter(explode('/', trim($parts[1], '/'))) as $segment) {
            $current .= $segment . '/';
            try {
                $next = $this->resourceFactory->retrieveFileOrFolderObject($current);
                if ($next instanceof Folder) {
                    $folder = $next;
                    continue;
                }
            } catch (\Throwable) {
                // Segment fehlt – neu anlegen
            }
            $folder = $folder->createFolder($segment);
        }
        return $folder;
    }

    private function persistUploads(Connection $connection, array $uploads, Folder $folder, int $projectUid, array $membershipUids, array $resultUids, int $storagePid, array &$storedFiles, int $now): void
    {
        $counts = [];
        foreach ($uploads as $upload) {
            $foreignUid = match ($upload['foreignKey']) {
                'project' => $projectUid,
                default => $this->relatedUid($upload['foreignKey'], $membershipUids, $resultUids),
            };
            $targetFileName = bin2hex(random_bytes(16)) . '.' . $upload['extension'];
            $file = $folder->getStorage()->addUploadedFile(
                $upload['file'],
                $folder,
                $targetFileName,
                DuplicationBehavior::RENAME
            );
            $storedFiles[] = $file;
            $connection->insert('sys_file_reference', [
                'pid' => $storagePid,
                'tstamp' => $now,
                'crdate' => $now,
                'deleted' => 0,
                'hidden' => 0,
                'sorting' => 0,
                'sorting_foreign' => $upload['sorting'],
                'uid_local' => $file->getUid(),
                'uid_foreign' => $foreignUid,
                'tablenames' => $upload['table'],
                'fieldname' => $upload['field'],
                'table_local' => 'sys_file',
            ]);
            $key = $upload['table'] . ':' . $foreignUid . ':' . $upload['field'];
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }

        foreach ($counts as $key => $count) {
            [$table, $uid, $field] = explode(':', $key, 3);
            $connection->update($table, [$field => $count], ['uid' => (int)$uid]);
        }
    }

    private function relatedUid(string $foreignKey, array $membershipUids, array $resultUids): int
    {
        [$type, $index] = explode(':', $foreignKey, 2);
        $uid = $type === 'membership' ? ($membershipUids[(int)$index] ?? 0) : ($resultUids[(int)$index] ?? 0);
        if ($uid <= 0) {
            throw new \RuntimeException('Invalid upload relation.');
        }
        return $uid;
    }

    private function insertRelationIds(Connection $connection, string $table, int $projectUid, array $ids, array $additionalData = []): void
    {
        foreach (array_values($ids) as $index => $uid) {
            $connection->insert($table, array_merge([
                'uid_local' => $projectUid,
                'uid_foreign' => $uid,
                'sorting' => $index + 1,
            ], $additionalData));
        }
    }

    private function relationIds(mixed $value, array $allowedOptions, int $maxItems, string $label, array &$errors): array
    {
        $values = is_array($value) ? $value : explode(',', (string)$value);
        $ids = [];
        foreach ($values as $item) {
            if (!is_scalar($item)) {
                $errors[] = $this->translate('validation.invalidChoice', [$label]);
                continue;
            }
            $id = (int)$item;
            if ($id > 0) {
                $ids[] = $id;
            }
        }
        $ids = array_values(array_unique($ids));
        if (count($ids) > $maxItems) {
            $errors[] = $this->translate('validation.relationCount', [$label, $maxItems]);
        }
        foreach ($ids as $id) {
            if (!isset($allowedOptions[$id])) {
                $errors[] = $this->translate('validation.invalidChoice', [$label]);
            }
        }
        return array_slice($ids, 0, $maxItems);
    }

    private function text(array $input, string $key, int $maxLength, array &$errors, bool $required = false): string
    {
        $value = $input[$key] ?? '';
        if (!is_scalar($value) && $value !== null) {
            $errors[] = $this->translate('validation.invalidInput', [$this->label($key)]);
            return '';
        }
        $value = trim((string)$value);
        if ($required && $value === '') {
            $errors[] = $this->translate('validation.required', [$this->label($key)]);
        }
        if (mb_strlen($value) > $maxLength) {
            $errors[] = $this->translate('validation.tooLong', [$this->label($key), $maxLength]);
        }
        return mb_substr($value, 0, $maxLength);
    }

    private function date(array $input, string $key, array &$errors): ?string
    {
        $value = $input[$key] ?? '';
        if (!is_scalar($value) && $value !== null) {
            $errors[] = $this->translate('validation.invalidDate', [$this->label($key)]);
            return null;
        }
        $value = trim((string)$value);
        if ($value === '') {
            return null;
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $dateErrors = \DateTimeImmutable::getLastErrors();
        if ($date === false || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) || $date->format('Y-m-d') !== $value) {
            $errors[] = $this->translate('validation.invalidDate', [$this->label($key)]);
            return null;
        }
        return $value;
    }

    private function url(array $input, string $key, array &$errors): string
    {
        $value = $this->text($input, $key, 2048, $errors);
        if ($value === '') {
            return '';
        }
        $scheme = strtolower((string)parse_url($value, PHP_URL_SCHEME));
        if (filter_var($value, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
            $errors[] = $this->translate('validation.invalidUrl', [$this->label($key)]);
        }
        return $value;
    }

    private function nonNegativeInteger(array $input, string $key, array &$errors): int
    {
        $value = $input[$key] ?? 0;
        if ($value === null || $value === '') {
            return 0;
        }
        if (filter_var($value, FILTER_VALIDATE_INT) === false || (int)$value < 0) {
            $errors[] = $this->translate('validation.invalidNumber', [$this->label($key)]);
            return 0;
        }
        return (int)$value;
    }

    private function checkbox(array $input, string $key): bool
    {
        return isset($input[$key]) && is_scalar($input[$key]) && (string)$input[$key] === '1';
    }

    private function plainTextToHtml(string $value): string
    {
        return $value === '' ? '' : nl2br(htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }

    /**
     * Nimmt das HTML aus dem einfachen RTE entgegen und entfernt gefaehrliche
     * Tags/Attribute. Reiner Text (Fallback ohne RTE) wird wie bisher escaped.
     */
    private function sanitizeRichText(string $value): string
    {
        if ($value === '') {
            return '';
        }
        if (strip_tags($value) === $value) {
            return $this->plainTextToHtml($value);
        }
        // Gefaehrliche Elemente samt Inhalt entfernen
        $value = (string)preg_replace(
            '/<\s*(script|style|iframe|object|embed|svg|math|link|meta|base|form)\b[^>]*>.*?<\s*\/\s*\1\s*>/is',
            '',
            $value
        );
        // Verbleibende gefaehrliche Tags (auch Self-Closing) entfernen
        $value = (string)preg_replace(
            '/<\s*\/?\s*(script|style|iframe|object|embed|svg|math|link|meta|base|form)\b[^>]*\/?\s*>/is',
            '',
            $value
        );
        // Event-Handler-Attribute (onclick, onload, ...) entfernen
        $value = (string)preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $value);
        // javascript:-URLs in href/src entschaerfen
        $value = (string)preg_replace('/(\s(?:href|src)\s*=\s*)(["\']?)\s*javascript:[^"\'>\s]*\2/i', '$1$2#$2', $value);
        return trim($value);
    }

    private function slugify(string $value): string
    {
        $value = str_replace(
            ['Ä', 'Ö', 'Ü', 'ä', 'ö', 'ü', 'ß'],
            ['Ae', 'Oe', 'Ue', 'ae', 'oe', 'ue', 'ss'],
            $value
        );
        if (function_exists('transliterator_transliterate')) {
            $value = (string)transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $value);
        } elseif (function_exists('iconv')) {
            $value = (string)iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        }
        $value = strtolower($value);
        $value = (string)preg_replace('/[^a-z0-9]+/', '-', $value);
        $value = trim($value, '-');
        return $value !== '' ? $value : 'project';
    }

    private function getUniqueSlug(string $baseSlug, int $storagePid): string
    {
        $slug = $baseSlug;
        $suffix = 2;
        while ($this->slugExists($slug, $storagePid)) {
            $slug = mb_substr($baseSlug, 0, 220) . '-' . $suffix;
            $suffix++;
        }
        return $slug;
    }

    private function slugExists(string $slug, int $storagePid): bool
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::PROJECT_TABLE);
        $uid = $queryBuilder
            ->select('uid')
            ->from(self::PROJECT_TABLE)
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($storagePid)),
                $queryBuilder->expr()->eq('slug', $queryBuilder->createNamedParameter($slug)),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0))
            )
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchOne();
        return $uid !== false;
    }

    private function uploadedFiles(mixed $value): array
    {
        if ($value instanceof UploadedFile) {
            return $value->getError() === UPLOAD_ERR_NO_FILE ? [] : [$value];
        }
        if (!is_array($value)) {
            return [];
        }
        $files = [];
        foreach ($value as $item) {
            foreach ($this->uploadedFiles($item) as $file) {
                $files[] = $file;
            }
        }
        return $files;
    }

    private function hasFiles(array $files): bool
    {
        return $this->uploadedFiles($files) !== [];
    }

    private function rowIndices(array $inputRows, array $fileRows): array
    {
        $indices = array_filter(
            array_merge(array_keys($inputRows), array_keys($fileRows)),
            static fn(int|string $index): bool => is_int($index) || ctype_digit($index)
        );
        $indices = array_values(array_unique(array_map('intval', $indices)));
        sort($indices);
        return $indices;
    }

    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (is_array($value)) {
                if (!$this->isEmptyRow($value)) {
                    return false;
                }
            } elseif ($value !== null && !is_scalar($value)) {
                return false;
            } elseif (trim((string)$value) !== '') {
                return false;
            }
        }
        return true;
    }

    private function label(string $field): string
    {
        $key = self::FIELD_LABELS[$field] ?? $field;
        if (isset(self::FIELD_LABELS[$field])) {
            return $this->translate('LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:' . $key);
        }
        return $this->translate('field.' . $key);
    }

    private function translate(string $key, array $arguments = []): string
    {
        return (string)LocalizationUtility::translate($key, 'Sailingprojects', $arguments);
    }
}
