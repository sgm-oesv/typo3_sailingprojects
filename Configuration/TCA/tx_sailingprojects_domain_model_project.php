<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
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
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    title, slug, short_description, description, start_date, end_date, area, featured,
                    max_persons, contact, submitter_note, categories,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:media,
                    logo, title_image, header_image, sponsors, gallery, video_url,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended,
                    website, tracking_url, home_base, boat_name, boat_type, boat_description, boat_gallery,
                    social_youtube, social_facebook, social_instagram, social_linkedin,
                    results, similar_projects,
                --div--;LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tca.tab.leadCrew,
                    leaders, members,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                    hidden, frontend_user
            ',
        ],
    ],
    'columns' => [
        'title' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.title',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim,required',
                'max' => 255,
            ],
        ],
        'slug' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.slug',
            'config' => [
                'type' => 'slug',
                'generatorOptions' => [
                    'fields' => ['title'],
                    'fieldSeparator' => '-',
                    'prefixParentPageSlug' => false,
                ],
                'fallbackCharacter' => '-',
                'eval' => 'uniqueInPid',
            ],
        ],
        'short_description' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.short_description',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 160,
                'placeholder' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.short_description.placeholder',
            ],
        ],
        'description' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.description',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
        'start_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.start_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',

            ],
        ],
        'end_date' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.end_date',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'date',
                'eval' => 'date',

            ],
        ],
        'area' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area.0',
                        'value' => 0,
                    ],
                    [
                        'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area.1',
                        'value' => 1,
                    ],
                    [
                        'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area.2',
                        'value' => 2,
                    ],
                    [
                        'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area.3',
                        'value' => 3,
                    ],
                    [
                        'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area.4',
                        'value' => 4,
                    ],
                    [
                        'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area.5',
                        'value' => 5,
                    ],
                    [
                        'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.area.6',
                        'value' => 6,
                    ],
                ],
                'default' => 0,
                'required' => true,
            ],
        ],
        'featured' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.featured',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'max_persons' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.max_persons',
            'config' => [
                'type' => 'input',
                'inputType' => 'number',
                'eval' => 'int',
                'default' => 0,
                'range' => [
                    'lower' => 0,
                ],
            ],
        ],
        'categories' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.categories',
            'config' => [
                'type' => 'category',
                'relationship' => 'manyToMany',
                'maxitems' => 20,
                'minitems' => 0,
                'MM' => 'tx_sailingprojects_domain_model_project_category_mm',
                'default' => 0,
            ],
        ],
        'contact' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.contact',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
        'submitter_note' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.submitter_note',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 5,
                'eval' => 'trim',
            ],
        ],
        'logo' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.logo',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 1,
                'minitems' => 0,
            ],
        ],
        'title_image' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.title_image',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 1,
                'minitems' => 0,
            ],
        ],
        'header_image' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.header_image',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 1,
                'minitems' => 0,
            ],
        ],
        'gallery' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.gallery',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 20,
                'minitems' => 0,
            ],
        ],
        'sponsors' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.sponsors',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 20,
                'minitems' => 0,
            ],
        ],
        'video_url' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.video_url',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://www.youtube.com/watch?v=...',
            ],
        ],
        'website' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.website',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
        'tracking_url' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.tracking_url',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',
            ],
        ],
        'home_base' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.home_base',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 255,
                'placeholder' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.home_base.placeholder',
            ],
        ],
        'boat_name' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.boat_name',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'boat_type' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.boat_type',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'boat_description' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.boat_description',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
        'boat_gallery' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.boat_gallery',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 20,
                'minitems' => 0,
            ],
        ],
        'social_youtube' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.social_youtube',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',            ],
        ],
        'social_facebook' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.social_facebook',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',            ],
        ],
        'social_instagram' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.social_instagram',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',            ],
        ],
        'social_linkedin' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.social_linkedin',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'max' => 2048,
                'placeholder' => 'https://...',            ],
        ],
        'leaders' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.leaders',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_sailingprojects_domain_model_member',
                'foreign_table_where' => 'AND tx_sailingprojects_domain_model_member.deleted=0 ORDER BY tx_sailingprojects_domain_model_member.last_name, tx_sailingprojects_domain_model_member.first_name',
                'MM' => 'tx_sailingprojects_domain_model_project_leaders_mm',
                'size' => 5,
                'minitems' => 0,
                'maxitems' => 20,
                'autoSizeMax' => 20,
            ],
        ],
        'members' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.members',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_sailingprojects_domain_model_membership',
                'foreign_field' => 'project',
                'foreign_sortby' => 'sorting',
                'maxitems' => 9999,
                'minitems' => 0,
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'newRecordLinkAddTitle' => true,
                ],
            ],
        ],
        'results' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.results',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_sailingprojects_domain_model_result',
                'foreign_field' => 'project',
                'foreign_sortby' => 'sorting',
                'maxitems' => 9999,
                'minitems' => 0,
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'newRecordLinkAddTitle' => true,
                ],
            ],
        ],
        'similar_projects' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.similar_projects',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_sailingprojects_domain_model_project',
                'foreign_table_where' => 'AND tx_sailingprojects_domain_model_project.pid = ###CURRENT_PID### AND tx_sailingprojects_domain_model_project.uid <> ###THIS_UID### ORDER BY tx_sailingprojects_domain_model_project.title',
                'MM' => 'tx_sailingprojects_domain_model_project_similar_projects_mm',
                'size' => 5,
                'minitems' => 0,
                'maxitems' => 20,
                'autoSizeMax' => 20,
            ],
        ],
        'hidden' => [
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.enabled',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'frontend_user' => [
            'label' => 'LLL:EXT:sailingprojects/Resources/Private/Language/locallang_db.xlf:tx_sailingprojects_domain_model_project.frontend_user',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                'foreign_table_where' => 'AND fe_users.deleted=0 AND fe_users.disable=0 ORDER BY fe_users.username',
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'readOnly' => true,
                'default' => 0,
            ],
        ],
    ],
];
