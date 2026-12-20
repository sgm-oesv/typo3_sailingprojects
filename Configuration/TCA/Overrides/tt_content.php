<?php

declare(strict_types=1);

defined('TYPO3') or die();

// Labels/Icons fuer die eigenen CTypes setzen (configurePlugin registriert die
// CTypes automatisch, aber ohne sprechendes Label -> "Missing label" im Wizard).
$ctypeLabels = [
    'sailingprojects_project' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:wizard.project.title',
    'sailingprojects_projectdetail' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:wizard.projectdetail.title',
    'sailingprojects_projectslider' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:wizard.projectslider.title',
    'sailingprojects_projectfeatured' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:wizard.projectfeatured.title',
];

$items = &$GLOBALS['TCA']['tt_content']['columns']['CType']['config']['items'];
foreach ($ctypeLabels as $ctype => $label) {
    $found = false;
    foreach ($items as &$item) {
        if (($item['value'] ?? $item[1] ?? null) === $ctype) {
            $item['label'] = $label;
            $item[0] = $label;
            $item['icon'] = 'ext-sailingprojects';
            $found = true;
            break;
        }
    }
    unset($item);
    if (!$found) {
        $items[] = [
            'label' => $label,
            'value' => $ctype,
            'icon' => 'ext-sailingprojects',
        ];
    }
}
unset($items);
