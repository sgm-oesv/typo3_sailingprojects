<?php

declare(strict_types=1);

use Sgmoesv\Sailingprojects\Controller\ProjectController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'Project',
    [
        ProjectController::class => ['list', 'detail', 'slider', 'featured'],
    ],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
