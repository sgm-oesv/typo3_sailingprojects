<?php

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'ext-sailingprojects' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:sailingprojects/Resources/Public/Icons/Extension.svg',
    ],
    'tx-sailingprojects-project' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:sailingprojects/Resources/Public/Icons/Project.svg',
    ],
    'tx-sailingprojects-member' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:sailingprojects/Resources/Public/Icons/Member.svg',
    ],
];
