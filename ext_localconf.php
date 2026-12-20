<?php

declare(strict_types=1);

use Sgmoesv\Sailingprojects\Controller\ProjectController;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

$contentElementTypes = [
    'sailingprojects_project',
    'sailingprojects_projectdetail',
    'sailingprojects_projectslider',
    'sailingprojects_projectfeatured',
];

// FlexForm an alle CTypes haengen (Storage-PID pro Content-Element einstellbar)
$flexFormFile = 'FILE:EXT:sailingprojects/Configuration/FlexForms/Plugin.xml';
foreach ($contentElementTypes as $ctype) {
    ExtensionManagementUtility::addPiFlexFormValue($ctype, $flexFormFile, $ctype);
    $GLOBALS['TCA']['tt_content']['types'][$ctype]['showitem'] =
        ($GLOBALS['TCA']['tt_content']['types'][$ctype]['showitem'] ?? '') . ', pi_flexform';
}

// Ein Plugin pro einfuegbarer Ansicht (eigenes CType im Content-Element-Wizard)
ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'Project',
    [ProjectController::class => ['list']],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'ProjectDetail',
    [ProjectController::class => ['detail']],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'ProjectSlider',
    [ProjectController::class => ['slider']],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'ProjectFeatured',
    [ProjectController::class => ['featured']],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
