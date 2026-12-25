<?php

declare(strict_types=1);

use Sgmoesv\Sailingprojects\Controller\ProjectController;
use Sgmoesv\Sailingprojects\Controller\ProjectSubmitController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

// Nur Dispatcher/TypoScript registrieren; CType-Items + FlexForm siehe
// Configuration/TCA/Overrides/tt_content.php (ExtensionUtility::registerPlugin).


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
ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'ProjectOesvKader',
    [ProjectController::class => ['oesv']],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
// Wird nicht als eigenes Content-Element eingefuegt, sondern per TypoScript-Override
// anstelle des Standard-Media-Elements gerendert (tt_content.media =< tt_content.list.20.Sailingprojects_Projectheader).
ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'ProjectHeader',
    [ProjectController::class => ['header']],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
ExtensionUtility::configurePlugin(
    'Sailingprojects',
    'ProjectSubmit',
    [ProjectSubmitController::class => ['new', 'create']],
    [ProjectSubmitController::class => ['new', 'create']],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
