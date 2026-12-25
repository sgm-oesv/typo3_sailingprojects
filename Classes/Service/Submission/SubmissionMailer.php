<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Service\Submission;

use TYPO3\CMS\Core\Mail\MailerInterface;
use TYPO3\CMS\Core\Mail\MailMessage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\MailUtility;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

final class SubmissionMailer
{
    public function __construct(private readonly MailerInterface $mailer) {}

    public function send(string $recipient, int $projectUid, string $title, int $area, string $submitter, string $note): void
    {
        $title = str_replace(["\r", "\n"], ' ', $title);
        $note = trim(str_replace(["\r\n", "\r"], "\n", $note));
        $areaLabel = (string)LocalizationUtility::translate('area.' . $area, 'Sailingprojects');
        $mail = GeneralUtility::makeInstance(MailMessage::class);
        $from = MailUtility::getSystemFrom();
        if ($from !== null) {
            $mail->setFrom($from);
        }
        $mail
            ->to($recipient)
            ->subject((string)LocalizationUtility::translate('mail.subject', 'Sailingprojects', [$title]))
            ->text((string)LocalizationUtility::translate('mail.body', 'Sailingprojects', [$title, $projectUid, $areaLabel, $submitter, $note]));
        $this->mailer->send($mail);
    }
}
