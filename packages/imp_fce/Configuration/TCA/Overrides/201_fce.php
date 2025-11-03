<?php

defined('TYPO3_MODE') || die();

call_user_func(function () {
    $fces = [
        'fce_zitatelement' => [
            'description' => 'Zitat',
            'icon' => 'zitat',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/zitatelement.xml',
            'items' => '
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    --palette--;;general,
                    header;Zitat,
                    pi_flexform;Einstellungen,
                --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
                    --palette--;;frames,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                    --palette--;;hidden,
                    --palette--;;access,
            '
        ],
        'fce_codebox' => [
            'description' => 'Code Box',
            'icon' => 'codebox',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/codebox.xml',
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    bodytext;Code,
                    pi_flexform;Einstellungen,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
            'columnsOverrides' => [
                'bodytext' => [
                    'config' => [
                        'enableRichtext' => false,
                    ],
                ],
            ],
        ],
        'fce_lernbox' => [
            'description' => 'Lern Box',
            'icon' => 'lernbox',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/lernbox.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\LernBoxPreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Überschrift,
                    bodytext;Inhalt,
                    pi_flexform;Einstellungen,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
            'columnsOverrides' => [
                'bodytext' => [
                    'config' => [
                        'enableRichtext' => true,
                        'richtextConfiguration' => 'default',
                    ],
                ],
            ],
        ],
        'fce_examplebox' => [
            'description' => 'Beispiel Box',
            'icon' => 'examplebox',
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    bodytext;Inhalt,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
            'columnsOverrides' => [
                'bodytext' => [
                    'config' => [
                        'enableRichtext' => true,
                        'richtextConfiguration' => 'default',
                    ],
                ],
            ],
        ],
        'fce_sectionheading' => [
            'description' => 'Section Heading',
            'icon' => 'sectionheading',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/sectionheading.xml',
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Überschrift,
                    pi_flexform;Anker-ID,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
        ],
        'fce_commandbox' => [
            'description' => 'Command Box',
            'icon' => 'codebox',
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    bodytext;Befehle,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
            'columnsOverrides' => [
                'bodytext' => [
                    'config' => [
                        'enableRichtext' => false,
                    ],
                ],
            ],
        ],
        'fce_quickrefbox' => [
            'description' => 'Quick Reference Box',
            'icon' => 'examplebox',
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    bodytext;Inhalt (Tabelle),
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
            'columnsOverrides' => [
                'bodytext' => [
                    'config' => [
                        'enableRichtext' => true,
                        'richtextConfiguration' => 'default',
                    ],
                ],
            ],
        ],
        'fce_stepbystepbox' => [
            'description' => 'Step by Step Box',
            'icon' => 'lernbox',
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    bodytext;Schritte (nummerierte Liste),
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
            'columnsOverrides' => [
                'bodytext' => [
                    'config' => [
                        'enableRichtext' => true,
                        'richtextConfiguration' => 'default',
                    ],
                ],
            ],
        ],
        'fce_comparisonbox' => [
            'description' => 'Comparison Box',
            'icon' => 'examplebox',
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    bodytext;Vorher/Falsch Inhalt,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
            'columnsOverrides' => [
                'bodytext' => [
                    'config' => [
                        'enableRichtext' => true,
                        'richtextConfiguration' => 'default',
                    ],
                ],
            ],
        ],
    ];

    $GLOBALS['TCA']['tt_content']['columns']['CType']['config']['items'][] = [
        'FCE',
        '--div--',
        '',
        'fce'
    ];

    foreach ($fces as $fce => $fceData) {

        if (empty($fceData['icon'])) {
            $fceData['icon'] = 'general';
        }
        /************************************************************
         * Register FCE
         ***********************************************************/
        if (!is_array($GLOBALS['TCA']['tt_content']['types'][$fce] ?? null)) {
            $GLOBALS['TCA']['tt_content']['types'][$fce] = [];
        }
        /************************************************************
         * Assign to Selector
         ***********************************************************/
        $GLOBALS['TCA']['tt_content']['columns']['CType']['config']['items'][] = [
            $fceData['description'],
            $fce,
            $fceData['icon'],
        ];
        /************************************************************
         * Assign Icon
         ***********************************************************/
        $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes'][$fce] = $fceData['icon'];
        /************************************************************
         * Assign Element Config
         ***********************************************************/
        if (!empty($fceData['items'])) {
            $GLOBALS['TCA']['tt_content']['types'][$fce] = [
                'showitem' => $fceData['items'],
            ];
            if (!empty($fceData['columnsOverrides'])) {
                $GLOBALS['TCA']['tt_content']['types'][$fce]['columnsOverrides'] = $fceData['columnsOverrides'];
            }
        }
        /************************************************************
         * Add flexForms for content element configuration
         ***********************************************************/
        if (!empty($fceData['flexform'])) {
            $GLOBALS['TCA']['tt_content']['types']['list']['subtypes_addlist'][$fce] = 'pi_flexform';
            \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
                '*',
                $fceData['flexform'],
                $fce
            );
        }

        // Column overrides
        if (!empty($fceData['columnsOverrides'])) {
            $GLOBALS['TCA']['tt_content']['types'][$fce]['columnsOverrides'] =
                array_merge(
                    $GLOBALS['TCA']['tt_content']['types'][$fce]['columnsOverrides'] ?? [],
                    $fceData['columnsOverrides']
                );
        }

        // Preview Renderer
        if (!empty($fceData['previewRenderer'])) {
            $GLOBALS['TCA']['tt_content']['types'][$fce]['previewRenderer'] = $fceData['previewRenderer'];
        }
    }
});
