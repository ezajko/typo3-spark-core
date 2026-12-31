<?php

defined('TYPO3') or die();

// Add frame_layout, debug field, header_class, subheader_class
$temporaryColumns = [
    'frame_layout' => [
        'exclude' => true,
        'label' => 'Layout (Container)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default (Container)', 'value' => 'default'],
                ['label' => 'Small (container-sm)', 'value' => 'sm'],
                ['label' => 'Medium (container-md)', 'value' => 'md'],
                ['label' => 'Large (container-lg)', 'value' => 'lg'],
                ['label' => 'Extra Large (container-xl)', 'value' => 'xl'],
                ['label' => 'Extra Extra Large (container-xxl)', 'value' => 'xxl'],
                ['label' => 'Full Width (container-fluid)', 'value' => 'fluid'],
                ['label' => 'No Container', 'value' => 'none'],
                ['label' => 'Disabled (No Wrapper)', 'value' => 'off'],
            ],
            'default' => 'default',
        ],
    ],
    'tx_spark_frame_inner' => [
        'exclude' => true,
        'label' => 'Inner Layout',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default', 'value' => 'default'],
                ['label' => 'Disabled (No Wrapper)', 'value' => 'off'],
                ['label' => 'Row', 'value' => 'row'],
                ['label' => 'Flex Center', 'value' => 'd-flex justify-content-center'],
                ['label' => 'Height 100%', 'value' => 'h-100'],
            ],
            'default' => 'default',
        ],
    ],
    'tx_spark_debug' => [
        'exclude' => true,
        'label' => 'Debug Frame Content',
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle',
            'items' => [
                [
                    'label' => 'Enable Debug Output',
                ],
            ],
        ],
    ],
    'header_class' => [
        'exclude' => true,
        'label' => 'Header Class (Visual Level)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default', 'value' => ''],
                ['label' => 'Header 1 (h1)', 'value' => 'h1'],
                ['label' => 'Header 2 (h2)', 'value' => 'h2'],
                ['label' => 'Header 3 (h3)', 'value' => 'h3'],
                ['label' => 'Header 4 (h4)', 'value' => 'h4'],
                ['label' => 'Header 5 (h5)', 'value' => 'h5'],
            ],
        ],
    ],
    'subheader_class' => [
        'exclude' => true,
        'label' => 'Subheader Class (Visual Level)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default', 'value' => ''],
                ['label' => 'Header 1 (h1)', 'value' => 'h1'],
                ['label' => 'Header 2 (h2)', 'value' => 'h2'],
                ['label' => 'Header 3 (h3)', 'value' => 'h3'],
                ['label' => 'Header 4 (h4)', 'value' => 'h4'],
                ['label' => 'Header 5 (h5)', 'value' => 'h5'],
                ['label' => 'Lead (lead)', 'value' => 'lead'],
            ],
        ],
    ],
    'tx_spark_items' => [
        'exclude' => true,
        'label' => 'List Items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_spark_listitem',
            'foreign_field' => 'tt_content',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'levelLinksPosition' => 'bottom',
                'useSortable' => true,
                'showPossibleLocalizationRecords' => true,
                'showRemovedLocalizationRecords' => true,
                'showAllLocalizationLink' => true,
                'showSynchronizationLink' => true,
                'enabledControls' => [
                    'info' => false,
                ],
            ],
        ],
    ],
    'tx_spark_timeline_items' => [
        'exclude' => true,
        'label' => 'Timeline Items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_spark_timelineitem',
            'foreign_field' => 'tt_content',
            'foreign_sortby' => 'sorting',
            'maxitems' => 199,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'levelLinksPosition' => 'bottom',
                'useSortable' => true,
                'showPossibleLocalizationRecords' => true,
                'showRemovedLocalizationRecords' => true,
                'showAllLocalizationLink' => true,
                'showSynchronizationLink' => true,
                'enabledControls' => [
                    'info' => false,
                ],
            ],
        ],
    ],
    'tx_spark_stat_items' => [
        'exclude' => true,
        'label' => 'Stat Items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_spark_statitem',
            'foreign_field' => 'tt_content',
            'foreign_sortby' => 'sorting',
            'maxitems' => 24,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'levelLinksPosition' => 'bottom',
                'useSortable' => true,
                'showPossibleLocalizationRecords' => true,
                'showRemovedLocalizationRecords' => true,
                'showAllLocalizationLink' => true,
                'showSynchronizationLink' => true,
                'enabledControls' => [
                    'info' => false,
                ],
            ],
        ],
    ],
    'tx_spark_card_header' => [
        'exclude' => true,
        'label' => 'Card Header',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
        ],
    ],
    'tx_spark_card_footer' => [
        'exclude' => true,
        'label' => 'Card Footer',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
        ],
    ],
    'tx_spark_height' => [
        'exclude' => true,
        'label' => 'Height',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Auto', 'value' => 'auto'],
                ['label' => 'Extra Small (xs)', 'value' => 'xs'],
                ['label' => 'Small (sm)', 'value' => 'sm'],
                ['label' => 'Medium (md)', 'value' => 'md'],
                ['label' => 'Large (lg)', 'value' => 'lg'],
                ['label' => 'Extra Large (xl)', 'value' => 'xl'],
                ['label' => 'Full Screen', 'value' => 'full'],
            ],
            'default' => 'auto',
        ],
    ],
    'tx_spark_variant' => [
        'exclude' => true,
        'label' => 'Variant / Color Theme',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Light', 'value' => 'light'],
                ['label' => 'Primary', 'value' => 'primary'],
                ['label' => 'Dark', 'value' => 'dark'],
                ['label' => 'Gradient', 'value' => 'gradient'],
            ],
            'default' => 'light',
        ],
    ],
    'tx_spark_accent' => [
        'exclude' => true,
        'label' => 'Accent Color',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default (Brand Blue)', 'value' => ''],
                ['label' => 'Legacy: Blue', 'value' => 'blue'],
                ['label' => 'Legacy: Teal', 'value' => 'teal'],
                ['label' => 'Legacy: Green', 'value' => 'green'],
                ['label' => 'Legacy: Orange', 'value' => 'orange'],
                ['label' => 'Legacy: Purple', 'value' => 'purple'],
                ['label' => 'Legacy: Red', 'value' => 'red'],
                ['label' => 'Section: Fakultet (Dark Blue)', 'value' => 'fakultet'],
                ['label' => 'Section: Studij (Blue)', 'value' => 'studij'],
                ['label' => 'Section: Odsjeci (Dark Teal)', 'value' => 'odsjeci'],
                ['label' => 'Section: Istraživanje (Orange)', 'value' => 'istrazivanje'],
                ['label' => 'Section: Saradnja (Dark Green)', 'value' => 'saradnja'],
                ['label' => 'Section: Aktuelnosti (Gray)', 'value' => 'aktuelnosti'],
                ['label' => 'Department: Automatika i elektronika (Cyan)', 'value' => 'dept-ae'],
                ['label' => 'Department: Elektroenergetika (Red)', 'value' => 'dept-ee'],
                ['label' => 'Department: Računarstvo i informatika (Purple)', 'value' => 'dept-ri'],
                ['label' => 'Department: Telekomunikacije (Teal)', 'value' => 'dept-tk'],
                ['label' => 'Study Program: Prvi ciklus (Bright Green)', 'value' => 'cycle-1'],
                ['label' => 'Study Program: Drugi ciklus (Bright Orange)', 'value' => 'cycle-2'],
                ['label' => 'Study Program: Treći ciklus (Dark Purple)', 'value' => 'cycle-3'],
                ['label' => 'Reserved: Javne nabavke (Yellow)', 'value' => 'javne-nabavke'],
                ['label' => 'Reserved: Konkursi (Dark Red)', 'value' => 'konkursi'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_kicker' => [
        'exclude' => true,
        'label' => 'Kicker / Eyebrow',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
        ],
    ],
    'tx_spark_card_style' => [
        'exclude' => true,
        'label' => 'Card Style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default', 'value' => ''],
                ['label' => 'Quick Link', 'value' => 'quick'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_hero_style' => [
        'exclude' => true,
        'label' => 'Hero Style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default (Centered Background)', 'value' => ''],
                ['label' => 'Media Left with Gradient Overlay', 'value' => 'media-left'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_alignment' => [
        'exclude' => true,
        'label' => 'Alignment',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Start (Left)', 'value' => 'start'],
                ['label' => 'Center', 'value' => 'center'],
                ['label' => 'End (Right)', 'value' => 'end'],
            ],
            'default' => 'start',
        ],
    ],
    'tx_spark_icon' => [
        'exclude' => true,
        'label' => 'Icon Class (Bootstrap Icons)',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
        ],
    ],
    'tx_spark_button_text' => [
        'exclude' => true,
        'label' => 'Button Text',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
        ],
    ],
    'tx_spark_overlay' => [
        'exclude' => true,
        'label' => 'Enable Overlay',
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle',
        ],
    ],
    'tx_spark_orientation' => [
        'exclude' => true,
        'label' => 'Orientation',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Vertical (Default)', 'value' => 'vertical'],
                ['label' => 'Horizontal', 'value' => 'horizontal'],
            ],
            'default' => 'vertical',
        ],
    ],
    'tx_spark_media_position' => [
        'exclude' => true,
        'label' => 'Media Position',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Top (Default)', 'value' => 'top'],
                ['label' => 'Left', 'value' => 'left'],
                ['label' => 'Right', 'value' => 'right'],
            ],
            'default' => 'top',
        ],
    ],
    'tx_spark_header_link_text' => [
        'exclude' => true,
        'label' => 'Header Link Text',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
        ],
    ],
    'tx_spark_header_link_url' => [
        'exclude' => true,
        'label' => 'Header Link URL',
        'config' => [
            'type' => 'link',
            'allowedTypes' => ['page', 'url', 'file', 'email', 'folder'],
        ],
    ],
    'tx_spark_subheader_link_text' => [
        'exclude' => true,
        'label' => 'Subheader Link Text',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
        ],
    ],
    'tx_spark_subheader_link_url' => [
        'exclude' => true,
        'label' => 'Subheader Link URL',
        'config' => [
            'type' => 'link',
            'allowedTypes' => ['page', 'url', 'file', 'email', 'folder'],
        ],
    ],
    'tx_spark_gutter_x' => [
        'exclude' => true,
        'label' => 'Horizontal Gutter (Gap X)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default (Based on Bootstrap)', 'value' => ''],
                ['label' => 'None (gx-0)', 'value' => 'gx-0'],
                ['label' => 'Extra Small (gx-1)', 'value' => 'gx-1'],
                ['label' => 'Small (gx-2)', 'value' => 'gx-2'],
                ['label' => 'Medium (gx-3)', 'value' => 'gx-3'],
                ['label' => 'Large (gx-4)', 'value' => 'gx-4'],
                ['label' => 'Extra Large (gx-5)', 'value' => 'gx-5'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_gutter_y' => [
        'exclude' => true,
        'label' => 'Vertical Gutter (Gap Y)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Default (Based on Bootstrap)', 'value' => ''],
                ['label' => 'None (gy-0)', 'value' => 'gy-0'],
                ['label' => 'Extra Small (gy-1)', 'value' => 'gy-1'],
                ['label' => 'Small (gy-2)', 'value' => 'gy-2'],
                ['label' => 'Medium (gy-3)', 'value' => 'gy-3'],
                ['label' => 'Large (gy-4)', 'value' => 'gy-4'],
                ['label' => 'Extra Large (gy-5)', 'value' => 'gy-5'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_valign' => [
        'exclude' => true,
        'label' => 'Vertical Alignment of Columns',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Stretch (Default)', 'value' => ''],
                ['label' => 'Top (align-items-start)', 'value' => 'align-items-start'],
                ['label' => 'Center (align-items-center)', 'value' => 'align-items-center'],
                ['label' => 'Bottom (align-items-end)', 'value' => 'align-items-end'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_padding_y' => [
        'exclude' => true,
        'label' => 'Inner Padding (Vertical)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'None', 'value' => ''],
                ['label' => 'Extra Small (py-1)', 'value' => 'py-1'],
                ['label' => 'Small (py-2)', 'value' => 'py-2'],
                ['label' => 'Medium (py-3)', 'value' => 'py-3'],
                ['label' => 'Large (py-4)', 'value' => 'py-4'],
                ['label' => 'Extra Large (py-5)', 'value' => 'py-5'],
                ['label' => 'Section Padding (py-5+)', 'value' => 'py-5'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_padding_x' => [
        'exclude' => true,
        'label' => 'Inner Padding Horizontal (px)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'None', 'value' => ''],
                ['label' => 'Extra Small (px-1)', 'value' => 'px-1'],
                ['label' => 'Small (px-2)', 'value' => 'px-2'],
                ['label' => 'Medium (px-3)', 'value' => 'px-3'],
                ['label' => 'Large (px-4)', 'value' => 'px-4'],
                ['label' => 'Extra Large (px-5)', 'value' => 'px-5'],
            ],
            'default' => '',
        ],
    ],
    'tx_spark_columns' => [
        'exclude' => true,
        'label' => 'Columns per Row (Grid Layout)',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'Grid: Automatic (Default)', 'value' => ''],
                ['label' => 'Card Group (Attached)', 'value' => 99],
                ['label' => '1 Column', 'value' => '1'],
                ['label' => '2 Columns', 'value' => '2'],
                ['label' => '3 Columns', 'value' => '3'],
                ['label' => '4 Columns', 'value' => '4'],
                ['label' => '5 Columns', 'value' => '5'],
                ['label' => '6 Columns', 'value' => '6'],
            ],
            'default' => '',
        ],
    ],
];

// Content Element: List Group
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'List Group',
        'value' => 'listgroup',
        'icon' => 'content-bullets',
        'group' => 'common',
    ]
);

// Content Element: CTA
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Call to Action (CTA)',
        'value' => 'cta',
        'icon' => 'content-special-html', 
        'group' => 'common',
    ]
);

// Content Element: Hero
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Hero Banner',
        'value' => 'hero',
        'icon' => 'content-image', 
        'group' => 'common',
    ]
);

// Content Element: Page Header
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Page Header',
        'value' => 'pageheader',
        'icon' => 'content-header',
        'group' => 'common',
    ]
);

// Content Element: Card
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Card',
        'value' => 'card',
        'icon' => 'content-textpic', 
        'group' => 'common',
    ]
);

// Content Element: Gallery (Manual)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Gallery (Manual)',
        'value' => 'spark_gallery',
        'icon' => 'content-image',
        'group' => 'common',
    ]
);

// Content Element: Gallery (Collection)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Gallery (Collection)',
        'value' => 'spark_gallery_collection',
        'icon' => 'content-image',
        'group' => 'common',
    ]
);

// Content Element: File (Single)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'File (Download Card)',
        'value' => 'spark_file',
        'icon' => 'content-special-uploads',
        'group' => 'common',
    ]
);

// Content Element: File Collection (List)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'File Collection (List)',
        'value' => 'spark_file_collection',
        'icon' => 'content-special-uploads',
        'group' => 'common',
    ]
);

// Content Element: Timeline
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Timeline',
        'value' => 'spark_timeline',
        'icon' => 'content-clock',
        'group' => 'common',
    ]
);

// Content Element: Stats / Key Figures
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Stats / Key Figures',
        'value' => 'spark_stats',
        'icon' => 'content-special-indexed',
        'group' => 'common',
    ]
);

$GLOBALS['TCA']['tt_content']['types']['listgroup'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            tx_spark_card_header,
            tx_spark_icon,
            tx_spark_items,
            tx_spark_card_footer,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
];

$GLOBALS['TCA']['tt_content']['types']['cta'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            bodytext;Description,
            tx_spark_button_text,
            header_link;Button Link,
            tx_spark_icon,
            tx_spark_variant,
            tx_spark_height,
            tx_spark_alignment,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
];

$GLOBALS['TCA']['tt_content']['types']['hero'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            bodytext;Content,
            image,
            tx_spark_height,
            tx_spark_overlay,
            tx_spark_hero_style,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
];

$GLOBALS['TCA']['tt_content']['types']['pageheader'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            tx_spark_button_text,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
];

$GLOBALS['TCA']['tt_content']['types']['card'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            tx_spark_card_header,
            tx_spark_media_position,
            tx_spark_card_style,
            image,
            tx_spark_icon,
            bodytext;Body Text;richtext:rte_transform[mode=ts_css],
            tx_spark_items,
            tx_spark_card_footer,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
    'columnsOverrides' => [
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
    ],
];

// Spark Gallery (Manual)
$GLOBALS['TCA']['tt_content']['types']['spark_gallery'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            --palette--;;mediaAdjustments,
            assets,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;Grid Settings;spark_grid_settings,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
    'columnsOverrides' => [
        'assets' => [
            'config' => [
                'minitems' => 1,
                'maxitems' => 99,
                'filter' => [
                    0 => [
                        'parameters' => [
                            'allowedFileExtensions' => 'jpg,jpeg,png,svg,gif,webp',
                        ],
                    ],
                ],
            ],
        ],
    ],
];

// Spark Gallery (Collection)
$GLOBALS['TCA']['tt_content']['types']['spark_gallery_collection'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            file_collections,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;Grid Settings;spark_grid_settings,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
    'columnsOverrides' => [
        'file_collections' => [
            'config' => [
                'minitems' => 1,
                'maxitems' => 5,
            ],
        ],
    ],
];

// Spark File (Single)
$GLOBALS['TCA']['tt_content']['types']['spark_file'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            assets,
            bodytext;Description,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
    'columnsOverrides' => [
        'assets' => [
            'label' => 'File (Download)',
            'config' => [
                'minitems' => 1,
                'maxitems' => 1,
            ],
        ],
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
                'richtextConfiguration' => 'simple',
            ],
        ],
    ],
];

// Spark File Collection (List)
$GLOBALS['TCA']['tt_content']['types']['spark_file_collection'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            file_collections,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
];

// Spark Timeline
$GLOBALS['TCA']['tt_content']['types']['spark_timeline'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            tx_spark_timeline_items,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
];

// Spark Stats / Key Figures
$GLOBALS['TCA']['tt_content']['types']['spark_stats'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            tx_spark_columns,
            tx_spark_stat_items,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
];

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('tt_content', $temporaryColumns);

    // Update Palette: Headers
    $GLOBALS['TCA']['tt_content']['palettes']['headers']['showitem'] = '
        header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
        --linebreak--,
        tx_spark_kicker, tx_spark_accent,
        --linebreak--,
        tx_spark_header_link_text, tx_spark_header_link_url,
        --linebreak--,
        header_layout;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_layout_formlabel,
        header_position;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_position_formlabel,
        header_class,
        --linebreak--,
        subheader;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:subheader_formlabel,
        --linebreak--,
        tx_spark_subheader_link_text, tx_spark_subheader_link_url,
        --linebreak--,
        subheader_class,
        --linebreak--,
        date;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:date_formlabel,
        header_link;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_link_formlabel,
    ';

    // Palette: Container Grid Settings
    $GLOBALS['TCA']['tt_content']['palettes']['spark_grid_settings']['showitem'] = '
        tx_spark_gutter_x, tx_spark_gutter_y,
        --linebreak--,
        tx_spark_valign, tx_spark_padding_y
    ';

    // Standard Container ShowItem Configuration (with Headers and Grid Settings)
    $containerShowItem = '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.general;general,
            --palette--;;headers,
        --div--;LLL:EXT:b13/container/Resources/Private/Language/locallang.xlf:container.colPos,
            --palette--;;container_columns,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;Grid Settings;spark_grid_settings,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.access;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ';

// Register Card Group Container
if (\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::isLoaded('container')) {
    $containerRegistry = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\B13\Container\Tca\Registry::class);

    // Card Group
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'card_group',
                'Card Group',
                'Groups cards together with equal height and spacing.',
                [
                    [
                        ['name' => 'Cards', 'colPos' => 200, 'allowed' => ['CType' => 'card']]
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-3')
    );

    // 1 Column
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_1_column',
                '1 Column',
                '100%',
                [
                    [
                        ['name' => 'Column', 'colPos' => 201]
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-1')
    );

    // 2 Columns (50/50)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_2_columns',
                '2 Columns',
                '50% / 50%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201],
                        ['name' => 'Right', 'colPos' => 202],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-2')
    );

    // 2 Columns Right (33/66)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_2_columns_right',
                '2 Columns Right',
                '33% / 66%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201, 'colspan' => 1],
                        ['name' => 'Right', 'colPos' => 202, 'colspan' => 2],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-2')
    );

    // 2 Columns Left (66/33)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_2_columns_left',
                '2 Columns Left',
                '66% / 33%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201, 'colspan' => 2],
                        ['name' => 'Right', 'colPos' => 202, 'colspan' => 1],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-2')
    );

    // 2 Columns (25/75)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_2_columns_25_75',
                '2 Columns (25% / 75%)',
                '25% / 75%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201, 'colspan' => 1],
                        ['name' => 'Right', 'colPos' => 202, 'colspan' => 3],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-2')
    );

    // 2 Columns (75/25)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_2_columns_75_25',
                '2 Columns (75% / 25%)',
                '75% / 25%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201, 'colspan' => 3],
                        ['name' => 'Right', 'colPos' => 202, 'colspan' => 1],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-2')
    );

    // 3 Columns (33/33/33)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_3_columns',
                '3 Columns',
                '33% / 33% / 33%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201],
                        ['name' => 'Middle', 'colPos' => 202],
                        ['name' => 'Right', 'colPos' => 203],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-3')
    );

    // 3 Columns Left (50/25/25)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_3_columns_left',
                '3 Columns Left',
                '50% / 25% / 25%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201, 'colspan' => 2],
                        ['name' => 'Middle', 'colPos' => 202, 'colspan' => 1],
                        ['name' => 'Right', 'colPos' => 203, 'colspan' => 1],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-3')
    );

    // 3 Columns Right (25/25/50)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_3_columns_right',
                '3 Columns Right',
                '25% / 25% / 50%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201, 'colspan' => 1],
                        ['name' => 'Middle', 'colPos' => 202, 'colspan' => 1],
                        ['name' => 'Right', 'colPos' => 203, 'colspan' => 2],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-3')
    );

    // 3 Columns Middle (25/50/25)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_3_columns_middle',
                '3 Columns Middle',
                '25% / 50% / 25%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201, 'colspan' => 1],
                        ['name' => 'Middle', 'colPos' => 202, 'colspan' => 2],
                        ['name' => 'Right', 'colPos' => 203, 'colspan' => 1],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-3')
    );

    // 4 Columns (25/25/25/25)
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'container_4_columns',
                '4 Columns',
                '25% / 25% / 25% / 25%',
                [
                    [
                        ['name' => 'Left', 'colPos' => 201],
                        ['name' => 'Middle Left', 'colPos' => 202],
                        ['name' => 'Middle Right', 'colPos' => 203],
                        ['name' => 'Right', 'colPos' => 204],
                    ]
                ]
            )
        )
            ->setIcon('content-container-columns-4')
    );

    // Accordion
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'accordion',
                'Accordion',
                'Accordion Group',
                [
                    [
                        ['name' => 'Accordion Items', 'colPos' => 200, 'allowed' => ['CType' => 'accordion_item']]
                    ]
                ]
            )
        )
            ->setIcon('content-bootstrappackage-accordion')
    );

    // Accordion Item
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'accordion_item',
                'Accordion Item',
                'Single Accordion Panel',
                [
                    [
                        ['name' => 'Content', 'colPos' => 201]
                    ]
                ]
            )
        )
            ->setIcon('content-bootstrappackage-accordion-item')
    );

    // Tabs
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'tab',
                'Tabs',
                'Tab Group',
                [
                    [
                        ['name' => 'Tab Items', 'colPos' => 200, 'allowed' => ['CType' => 'tab_item']]
                    ]
                ]
            )
        )
            ->setIcon('content-bootstrappackage-tab')
    );

    // Tab Item
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'tab_item',
                'Tab Item',
                'Single Tab Panel',
                [
                    [
                        ['name' => 'Content', 'colPos' => 201]
                    ]
                ]
            )
        )
            ->setIcon('content-bootstrappackage-tab-item')
    );

    // Carousel
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'carousel',
                'Carousel',
                'Carousel Wrapper',
                [
                    [
                        ['name' => 'Carousel Items', 'colPos' => 200, 'allowed' => ['CType' => 'carousel_item']]
                    ]
                ]
            )
        )
            ->setIcon('content-bootstrappackage-carousel')
    );

    // Carousel Item
    $containerRegistry->configureContainer(
        (
            new \B13\Container\Tca\ContainerConfiguration(
                'carousel_item',
                'Carousel Item',
                'Single Slide',
                [
                    [
                        ['name' => 'Content', 'colPos' => 201]
                    ]
                ]
            )
        )
            ->setIcon('content-bootstrappackage-carousel-item')
    );

    // Override showitem to ensure Header is visible and labeled appropriately
    $GLOBALS['TCA']['tt_content']['types']['accordion_item']['showitem'] = '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.general;general,
            header;Panel Title,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.access;access,
    ';

    $GLOBALS['TCA']['tt_content']['types']['tab_item']['showitem'] = '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.general;general,
            header;Tab Label,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.access;access,
    ';

    $GLOBALS['TCA']['tt_content']['types']['carousel_item']['showitem'] = '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.general;general,
            header;Slide Title (Internal),
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.access;access,
    ';

    // Palette: Container Grid Settings
    $GLOBALS['TCA']['tt_content']['palettes']['spark_grid_settings']['showitem'] = '
        tx_spark_gutter_x, tx_spark_gutter_y,
        --linebreak--,
        tx_spark_padding_x, tx_spark_padding_y,
        --linebreak--,
        tx_spark_valign, tx_spark_columns
    ';

    // Standard Container ShowItem Configuration (with Headers and Grid Settings)
    $containerShowItem = '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.general;general,
            --palette--;;headers,
        --div--;LLL:EXT:b13/container/Resources/Private/Language/locallang.xlf:container.colPos,
            --palette--;;container_columns,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;Grid Settings;spark_grid_settings,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.access;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ';

    // Apply to all Grid Containers
    $containerTypes = [
        'card_group',
        'container_1_column',
        'container_2_columns',
        'container_2_columns_right',
        'container_2_columns_left',
        'container_2_columns_25_75',
        'container_2_columns_75_25',
        'container_3_columns',
        'container_3_columns_left',
        'container_3_columns_right',
        'container_3_columns_middle',
        'container_4_columns',
        'accordion',
        'tab',
        'carousel'
    ];

    foreach ($containerTypes as $containerType) {
        $GLOBALS['TCA']['tt_content']['types'][$containerType]['showitem'] = $containerShowItem;
    }
}

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'headers',
    'header_class',
    'after:header_layout'
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'headers',
    'subheader_class',
    'after:subheader'
);

// Update Frame Class (Section)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'frame_class',
    [
        'label' => 'Disabled (No Section)',
        'value' => 'off',
    ]
);

// Update Palette: Frames
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'frames',
    'frame_layout, tx_spark_frame_inner, --linebreak--, tx_spark_debug',
    'after:frame_class'
);
