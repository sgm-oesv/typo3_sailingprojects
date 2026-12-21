<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member',
        'label' => 'last_name',
        'label_alt' => 'first_name',
        // Titel überall als "Nachname, Vorname" anzeigen (List-/Records-Modul, Select-Felder)
        'label_userFunc' => \Sgmoesv\Sailingprojects\Backend\RecordTitle::class . '->member',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
        'typeicon_classes' => [
            'default' => 'tx-sailingprojects-member',
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => '
                first_name, last_name, oesv_id, world_sailing_id,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:social, social_youtube, social_facebook, social_instagram, social_linkedin
            ',
        ],
    ],
    'columns' => [
        'first_name' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.first_name',
            'config' => [
                'type' => 'input',
                'eval' => 'trim,required',
                'max' => 255,
            ],
        ],
        'last_name' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.last_name',
            'config' => [
                'type' => 'input',
                'eval' => 'trim,required',
                'max' => 255,
            ],
        ],
        'oesv_id' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.oesv_id',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'world_sailing_id' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.world_sailing_id',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'social_youtube' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.social_youtube',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
        'social_facebook' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.social_facebook',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
        'social_instagram' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.social_instagram',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
        'social_linkedin' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.social_linkedin',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
    ],
];
