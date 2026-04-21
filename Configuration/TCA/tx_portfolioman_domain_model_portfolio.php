<?php

return [
    'ctrl' => [
        'title' => 'Portfolio: Referenz',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'versioningWS' => true,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'typeicon_classes' => [
            'default' => 'actions-brand-typo3',
        ],
    ],
    'types' => [
        [
            'showitem' => '
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    title, slug, short_description, images, categories,
                --div--;Details,
                    has_detail_page,content_elements,
                --div--;SEO,
                    seo_title, meta_description, meta_keywords, robots,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                    --palette--;;language,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                    hidden,--palette--;;access,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended,
            ',
        ],
    ],
    'palettes' => [
        'access' => [
            'showitem' => 'starttime;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:starttime_formlabel,endtime;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:endtime_formlabel',
        ],
        'language' => [
            'showitem' => 'sys_language_uid, l10n_parent',
        ],
    ],
    'columns' => [
        'title' => [
            'exclude' => true,
            'label' => 'Title',
            'config' => [
                'type' => 'input',
            ],
        ],
        'slug' => [
            'exclude' => true,
            'label' => 'Slug',
            'config' => [
                'type' => 'slug',
                'generatorOptions' => [
                    'fields' => ['title'],
                    'fieldSeparator' => '-',
                    'replacements' => [
                        '/' => '',
                    ],
                ],
                'fallbackCharacter' => '-',
                'eval' => 'unique',
            ],
        ],
        'short_description' => [
            'exclude' => true,
            'label' => 'Kurzbeschreibung',
            'description' => 'Wird beim Hovern auf der Kachel angezeigt.',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'minimal',
            ],
        ],
        'images' => [
            'exclude' => true,
            'label' => 'Images',
            'config' => [
                'type' => 'file',
                'maxitems' => 10,
                'allowed' => 'common-image-types',
            ],
        ],
        'categories' => [
            'exclude' => true,
            'label' => 'Kategorien',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_portfolioman_domain_model_category',
                'MM' => 'tx_portfolioman_record_category_mm',
                'size' => 10,
                'autoSizeMax' => 30,
                'multiple' => 0,
            ],
        ],
        'has_detail_page' => [
            'exclude' => true,
            'label' => 'Detailseite aktivieren',
            'description' => 'Wenn aktiviert, hast du die Möglichkeit beliebig viele Inhaltselemente für die Detailseite einzubinden.',
            'onChange' => 'reload',
            'config' => [
                'type' => 'check',
                'items' => [
                    ['Detailseite anzeigen', 1]
                ],
            ],
        ],
        'content_elements' => [
            'exclude' => true,
            'label' => 'Content Elemente',
            'displayCond' => 'FIELD:has_detail_page:=:1',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tt_content',

                // 🔥 WICHTIG
                'foreign_field' => 'tx_portfolioman_parent',

                // sorgt für richtige Sortierung
                'foreign_sortby' => 'sorting',

                // 🔥 GANZ WICHTIG → ohne das knallt es oft
                'foreign_table_where' => 'AND tt_content.pid=###CURRENT_PID###',

                'maxitems' => 9999,

                'appearance' => [
                    'useSortable' => true,
                    'collapseAll' => false,
                    'expandSingle' => true,
                    'newRecordLinkAddTitle' => true,
                ],

                // 🔥 sorgt dafür, dass TYPO3 weiß, was es anlegen soll
                'overrideChildTca' => [
                    'columns' => [
                        'CType' => [
                            'config' => [
                                'default' => 'text', // oder dein eigenes CType
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'seo_title' => [
            'exclude' => true,
            'label' => 'Title',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
            ],
        ],
        'meta_description' => [
            'exclude' => true,
            'label' => 'Meta Description',
            'config' => [
                'type' => 'text',
                'rows' => 3,
                'max' => 160,
                'renderType' => 'metaCounterField',
                'eval' => 'trim',
            ],
        ],
        'meta_keywords' => [
            'exclude' => true,
            'label' => 'Meta Keywords',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
            ],
        ],
        'robots' => [
            'exclude' => true,
            'label' => 'Von Suchmaschinen ausschließen',
            'config' => [
                'type' => 'check',
            ],
        ],
    ],
];
