<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Controller;

use Psr\Http\Message\ResponseInterface;
use Sgmoesv\Sailingprojects\Exception\SubmissionValidationException;
use Sgmoesv\Sailingprojects\Service\Submission\ProjectSubmissionService;
use Sgmoesv\Sailingprojects\Service\Submission\SubmissionDataProvider;
use Sgmoesv\Sailingprojects\Service\Submission\SubmissionMailer;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Attribute\AsController;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3\CMS\Frontend\Authentication\FrontendUserAuthentication;
use TYPO3\CMS\Core\Service\FlexFormService;

#[AsController]
final class ProjectSubmitController extends ActionController
{
    private ?FrontendUserAuthentication $frontendUser = null;
    private int $frontendUserId = 0;
    private array $config = [];
    private string $accessDenied = '';

    public function __construct(
        private readonly ProjectSubmissionService $submissionService,
        private readonly SubmissionDataProvider $dataProvider,
        private readonly SubmissionMailer $submissionMailer,
    ) {}

    public function initializeAction(): void
    {
        // Kein TYPO3-Fehler (ForbiddenException) fuer anonyme Besucher, sondern freundlicher Hinweis
        // im Template (accessDenied = 'login' / 'group').
        $frontendUser = $this->request->getAttribute('frontend.user');
        $frontendUserId = $frontendUser instanceof FrontendUserAuthentication
            ? (int)($frontendUser->user['uid'] ?? 0)
            : 0;
        if ($frontendUserId <= 0) {
            $this->accessDenied = 'login';
            return;
        }
        $this->frontendUser = $frontendUser;
        $this->frontendUserId = $frontendUserId;
        $this->config = $this->readConfig();

        if ($this->config['allowedGroups'] !== []) {
            $frontendUser->fetchGroupData($this->request);
            $groupIds = array_map('intval', $frontendUser->groupData['uid'] ?? []);
            if (array_intersect($this->config['allowedGroups'], $groupIds) === []) {
                $this->accessDenied = 'group';
            }
        }
    }

    public function newAction(): ResponseInterface
    {
        if ($this->accessDenied !== '') {
            $this->view->assign('accessDenied', $this->accessDenied);
            return $this->htmlResponse();
        }
        $this->assignFormData();
        return $this->htmlResponse();
    }

    public function createAction(): ResponseInterface
    {
        if ($this->accessDenied !== '') {
            $this->view->assign('accessDenied', $this->accessDenied);
            return $this->htmlResponse();
        }
        $parsedBody = $this->request->getParsedBody();
        $data = is_array($parsedBody) && isset($parsedBody['tx_sailingprojects_projectsubmit']) && is_array($parsedBody['tx_sailingprojects_projectsubmit'])
            ? $parsedBody['tx_sailingprojects_projectsubmit']
            : [];
        $files = $this->request->getUploadedFiles();

        try {
            $project = $this->submissionService->submit($data, $files, $this->config, $this->frontendUserId);
            $this->addFlashMessage($this->translate('submit.success'), '', ContextualFeedbackSeverity::OK);
            try {
                $this->submissionMailer->send(
                    $this->config['notificationEmail'],
                    $project['uid'],
                    $project['title'],
                    $project['area'],
                    $this->getSubmitterLabel()
                );
            } catch (\Throwable $exception) {
                GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__)->error(
                    'Project submission notification failed: ' . $exception->getMessage(),
                    ['projectUid' => $project['uid'], 'exception' => $exception]
                );
                $this->addFlashMessage($this->translate('mail.failed'), '', ContextualFeedbackSeverity::WARNING);
            }
            return $this->redirect('new');
        } catch (SubmissionValidationException $exception) {
            $this->assignFormData($data);
            $this->view->assign('errors', $exception->getErrors());
            return $this->htmlResponse();
        } catch (\Throwable $exception) {
            GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__)->error(
                'Project submission failed: ' . $exception->getMessage(),
                ['exception' => $exception]
            );
            $this->assignFormData($data);
            $this->view->assign('errors', [$this->translate('validation.submitFailed')]);
            return $this->htmlResponse();
        }
    }

    private function assignFormData(?array $formData = null): void
    {
        $formData ??= [];
        $membershipRows = isset($formData['memberships']) && is_array($formData['memberships']) && $formData['memberships'] !== []
            ? $formData['memberships']
            : [[]];
        $resultRows = isset($formData['results']) && is_array($formData['results']) && $formData['results'] !== []
            ? $formData['results']
            : [[]];

        $this->view->assignMultiple([
            'formData' => $formData,
            'areaOptions' => $this->getAreaOptions(),
            'memberOptions' => $this->dataProvider->getMemberOptions($this->config['memberStoragePage']),
            'categoryOptions' => $this->dataProvider->getCategoryOptions(),
            'similarProjectOptions' => $this->dataProvider->getSimilarProjectOptions($this->config['storagePage']),
            'membershipRows' => $membershipRows,
            'resultRows' => $resultRows,
            'nextMembershipIndex' => $this->getNextIndex($membershipRows),
            'nextResultIndex' => $this->getNextIndex($resultRows),
            'emptyRow' => [],
            'acceptedFileTypes' => '.jpg,.jpeg,.png,.gif,.webp',
        ]);
    }

    private function readConfig(): array
    {
        $storagePage = $this->positiveIntegerSetting('storagePage');
        $memberStoragePage = $this->positiveIntegerSetting('memberStoragePage');
        $areas = array_values(array_intersect($this->integerListSetting('areas', true), range(0, 6)));
        if ($areas === []) {
            $areas = range(0, 6);
        }
        $uploadFolder = trim((string)($this->setting('uploadFolder') ?? ''));
        if (preg_match('/^\d+:\//', $uploadFolder) !== 1) {
            throw new \RuntimeException('Invalid sailingprojects uploadFolder setting.');
        }
        $uploadFolder = rtrim($uploadFolder, '/') . '/';
        $notificationEmail = trim((string)($this->setting('notificationEmail') ?? ''));
        if (GeneralUtility::validEmail($notificationEmail) === false) {
            throw new \RuntimeException('Invalid sailingprojects notificationEmail setting.');
        }

        return [
            'storagePage' => $storagePage,
            'memberStoragePage' => $memberStoragePage,
            'areas' => $areas,
            'allowedGroups' => $this->integerListSetting('allowedGroups'),
            'uploadFolder' => $uploadFolder,
            'notificationEmail' => $notificationEmail,
        ];
    }

    private function positiveIntegerSetting(string $key): int
    {
        $setting = $this->setting($key);
        if (is_array($setting)) {
            $setting = reset($setting);
        }
        $value = (int)($setting ?? 0);
        if ($value <= 0) {
            throw new \RuntimeException('Missing sailingprojects setting: ' . $key);
        }
        return $value;
    }

    private function integerListSetting(string $key, bool $allowZero = false): array
    {
        $value = $this->setting($key);
        if ($value === null || $value === '' || $value === []) {
            return [];
        }
        $values = is_array($value) ? $value : explode(',', (string)$value);
        $values = array_filter($values, static fn(mixed $item): bool => is_scalar($item) && trim((string)$item) !== '');
        return array_values(array_unique(array_filter(
            array_map('intval', $values),
            static fn(int $id): bool => $allowZero ? $id >= 0 : $id > 0
        )));
    }

    private function setting(string $key): mixed
    {
        $flexFormValue = $this->flexFormValue($key);
        return $flexFormValue ?? ($this->settings[$key] ?? null);
    }

    private function flexFormValue(string $key): mixed
    {
        $contentObject = $this->request->getAttribute('currentContentObject');
        if ($contentObject === null) {
            return null;
        }
        $flexFormXml = (string)($contentObject->data['pi_flexform'] ?? '');
        if ($flexFormXml === '') {
            return null;
        }
        $data = GeneralUtility::makeInstance(FlexFormService::class)->convertFlexFormContentToArray($flexFormXml);
        return $data['settings'][$key] ?? null;
    }

    private function getAreaOptions(): array
    {
        $options = [];
        foreach ($this->config['areas'] as $area) {
            $options[$area] = $this->translate('area.' . $area);
        }
        return $options;
    }

    private function getNextIndex(array $rows): int
    {
        $indices = array_map('intval', array_keys($rows));
        return $indices === [] ? 0 : max($indices) + 1;
    }

    private function getSubmitterLabel(): string
    {
        $user = $this->frontendUser?->user ?? [];
        $username = trim((string)($user['username'] ?? ''));
        $email = trim((string)($user['email'] ?? ''));
        return trim($username . ($email !== '' ? ' (' . $email . ')' : ''), ' ()');
    }

    private function translate(string $key, array $arguments = []): string
    {
        return (string)LocalizationUtility::translate($key, 'Sailingprojects', $arguments);
    }
}
