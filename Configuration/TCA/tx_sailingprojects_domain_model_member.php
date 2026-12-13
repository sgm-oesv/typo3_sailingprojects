<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member',
        'label' => 'fe_user',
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
                project, fe_user, start_date, end_date, tasks
            ',
        ],
    ],
    'columns' => [
        'project' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.project',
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
        'fe_user' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.fe_user',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                'foreign_table_where' => 'ORDER BY fe_users.username',
                'minitems' => 1,
                'maxitems' => 1,
                'required' => true,
                'default' => 0,
            ],
        ],
        'start_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.start_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',
                'default' => 0,
            ],
        ],
        'end_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.end_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',
                'default' => 0,
            ],
        ],
        'tasks' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.tasks',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 3,
                'eval' => 'trim',
                'placeholder' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.tasks.placeholder',
            ],
        ],
    ],
];
