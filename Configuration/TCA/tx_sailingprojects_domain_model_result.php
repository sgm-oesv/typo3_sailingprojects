<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result',
        'label' => 'event_title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
        'typeicon_classes' => [
            'default' => 'tx-sailingprojects-project',
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => '
                event_title, country, start_date, end_date, placing, participants,
                result_url, regatta_url, result_file, report
            ',
        ],
    ],
    'columns' => [
        'project' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'event_title' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.event_title',
            'config' => [
                'type' => 'input',
                'eval' => 'trim,required',
                'max' => 255,
            ],
        ],
        'country' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.country',
            'config' => [
                'type' => 'input',
                'eval' => 'trim,required,upper',
                'max' => 3,
                'size' => 3,
                'placeholder' => 'AUT',
            ],
        ],
        'start_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.start_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',
            ],
        ],
        'end_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.end_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',
            ],
        ],
        'placing' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.placing',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 50,
                'placeholder' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.placing.placeholder',
            ],
        ],
        'participants' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.participants',
            'config' => [
                'type' => 'input',
                'eval' => 'int',
                'default' => 0,
                'size' => 6,
                'max' => 10,
            ],
        ],
        'result_url' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.result_url',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
        'regatta_url' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.regatta_url',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
        'result_file' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.result_file',
            'config' => [
                'type' => 'file',
                'allowed' => 'pdf,jpg,jpeg,png',
                'maxitems' => 1,
                'minitems' => 0,
            ],
        ],
        'report' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_result.report',
            'config' => [
                'type' => 'text',
                'renderType' => 'text',
                'enableRichtext' => true,
                'cols' => 40,
                'rows' => 5,
            ],
        ],
    ],
];
