<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Service\Submission;

use TYPO3\CMS\Core\Http\UploadedFile;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

final class ImageUploadValidator
{
    public const MAX_FILE_SIZE = 5242880;
    private const MIME_TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
    ];

    public function validate(UploadedFile $file): ?string
    {
        if ($file->getError() !== UPLOAD_ERR_OK) {
            return $this->translate('validation.uploadError');
        }

        $path = $file->getTemporaryFileName();
        if ($path === null || !is_file($path)) {
            return $this->translate('validation.uploadError');
        }

        $size = filesize($path);
        if ($size === false || $size < 1) {
            return $this->translate('validation.uploadError');
        }
        if ($size > self::MAX_FILE_SIZE) {
            return $this->translate('validation.fileTooLarge', [5]);
        }

        $extension = $this->getExtension($file);
        if (!isset(self::MIME_TYPES[$extension])) {
            return $this->translate('validation.invalidImageType');
        }

        try {
            $detectedMimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        } catch (\Throwable) {
            return $this->translate('validation.invalidImage');
        }

        $imageInfo = @getimagesize($path);
        $expectedMimeType = self::MIME_TYPES[$extension];
        if ($detectedMimeType !== $expectedMimeType || !is_array($imageInfo) || ($imageInfo['mime'] ?? '') !== $expectedMimeType) {
            return $this->translate('validation.invalidImage');
        }

        return null;
    }

    public function getExtension(UploadedFile $file): string
    {
        return strtolower(pathinfo((string)$file->getClientFilename(), PATHINFO_EXTENSION));
    }

    private function translate(string $key, array $arguments = []): string
    {
        return (string)LocalizationUtility::translate($key, 'Sailingprojects', $arguments);
    }
}
