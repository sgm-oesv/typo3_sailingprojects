<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member',
        'label' => 'last_name',
        'label_alt' => 'first_name, oesv_id, world_sailing_id',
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
                project, first_name, last_name, nickname, oesv_id, world_sailing_id, start_date, end_date, tasks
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
        'nickname' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.nickname',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 255,
                'placeholder' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_member.nickname.placeholder',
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
