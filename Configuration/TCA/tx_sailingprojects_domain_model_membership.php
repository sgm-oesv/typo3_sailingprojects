<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership',
        'label' => 'member',
        // Titel als "Nachname, Vorname (Spitzename) – Projekt" anzeigen
        'label_userFunc' => \Sgmoesv\Sailingprojects\Backend\RecordTitle::class . '->membership',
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
                project, member, nickname, portrait, start_date, end_date, tasks
            ',
        ],
    ],
    'columns' => [
        'project' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.project',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_sailingprojects_domain_model_project',
                'foreign_table_where' => 'AND tx_sailingprojects_domain_model_project.deleted=0 AND tx_sailingprojects_domain_model_project.hidden=0 ORDER BY tx_sailingprojects_domain_model_project.title',
                'minitems' => 1,
                'maxitems' => 1,
                'required' => true,
                'default' => 0,
            ],
        ],
        'member' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.member',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_sailingprojects_domain_model_member',
                'foreign_table_where' => 'AND tx_sailingprojects_domain_model_member.deleted=0 ORDER BY tx_sailingprojects_domain_model_member.last_name, tx_sailingprojects_domain_model_member.first_name',
                'minitems' => 1,
                'maxitems' => 1,
                'required' => true,
                'default' => 0,
            ],
        ],
        'nickname' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.nickname',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 255,
                'placeholder' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.nickname.placeholder',
            ],
        ],
        'portrait' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.portrait',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 1,
                'minitems' => 0,
            ],
        ],
        'start_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.start_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',
            ],
        ],
        'end_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.end_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',
            ],
        ],
        'tasks' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.tasks',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 3,
                'eval' => 'trim',
                'placeholder' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_membership.tasks.placeholder',
            ],
        ],
    ],
];
