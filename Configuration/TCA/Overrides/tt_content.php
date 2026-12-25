<?php

declare(strict_types=1);

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

// Offizielle Registrierung der CTypes inkl. Label, Icon, Wizard-Tab ("Sailing Projects")
// und FlexForm. configurePlugin() allein traegt in v13/v14 keinen TCA-Eintrag mehr ein.
$plugins = [
    'Project' => ['wizard.project.title', 'wizard.project.description'],
    'ProjectDetail' => ['wizard.projectdetail.title', 'wizard.projectdetail.description'],
    'ProjectSlider' => ['wizard.projectslider.title', 'wizard.projectslider.description'],
    'ProjectFeatured' => ['wizard.projectfeatured.title', 'wizard.projectfeatured.description'],
    'ProjectOesvKader' => ['wizard.projectoesvkader.title', 'wizard.projectoesvkader.description'],
    'ProjectSubmit' => ['wizard.projectsubmit.title', 'wizard.projectsubmit.description'],
];

// ProjectDetail hat ein eigenes FlexForm (zusaetzlich settings.headerMode),
// alle anderen Plugins teilen sich Plugin.xml.
$flexForms = [
    'ProjectDetail' => 'FILE:EXT:sailingprojects/Configuration/FlexForms/ProjectDetail.xml',
    'ProjectSubmit' => 'FILE:EXT:sailingprojects/Configuration/FlexForms/ProjectSubmit.xml',
];
$defaultFlexForm = 'FILE:EXT:sailingprojects/Configuration/FlexForms/Plugin.xml';

foreach ($plugins as $pluginName => [$titleKey, $descriptionKey]) {
    $ctype = ExtensionUtility::registerPlugin(
        'Sailingprojects',
        $pluginName,
        'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:' . $titleKey,
        'ext-sailingprojects',
        'sailingprojects',
        'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:' . $descriptionKey,
        $flexForms[$pluginName] ?? $defaultFlexForm,
    );
    // FlexForm-Feld ans Content-Element haengen (bei leerem showitem Default-Type als Basis)
    $showitem = $GLOBALS['TCA']['tt_content']['types'][$ctype]['showitem']
        ?? $GLOBALS['TCA']['tt_content']['types']['default']['showitem']
        ?? '';
    if (!str_contains($showitem, 'pi_flexform')) {
        $GLOBALS['TCA']['tt_content']['types'][$ctype]['showitem'] = trim($showitem . ', pi_flexform', ', ');
    }
}
