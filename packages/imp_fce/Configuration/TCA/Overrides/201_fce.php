<?php

defined('TYPO3_MODE') || die();

call_user_func(function () {
    $fces = [
        'fce_zitatelement' => [
            'description' => 'Zitat',
            'icon' => 'zitat',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/zitatelement.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Zitat-Text,
                    subheader;Autor / Quelle,
                    pi_flexform;Hintergrund-Design,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            '
        ],
        'fce_codebox' => [
            'description' => 'Code Box',
            'icon' => 'codebox',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/codebox.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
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
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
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
        'fce_explainerbox' => [
            'description' => 'Explainer Box',
            'icon' => 'content-special-div',
            'previewRenderer' => \Imp\ImpFce\Preview\ExplainerBoxPreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Überschrift,
                    subheader;Untertitel,
                    bodytext;Inhalt,
                    image;Diagramm,
                    imagecaption;Bildunterschrift,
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
                'image' => [
                    'config' => [
                        'maxitems' => 1,
                    ],
                ],
            ],
        ],
        'fce_sectionheading' => [
            'description' => 'Section Heading',
            'icon' => 'sectionheading',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/sectionheading.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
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
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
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
        'fce_stepbystepbox' => [
            'description' => 'Step by Step Box',
            'icon' => 'lernbox',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/stepbystepbox.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;Schritte-Einstellungen,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
        ],
        'fce_comparisonbox' => [
            'description' => 'Comparison Box',
            'icon' => 'examplebox',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/comparisonbox.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;Vergleichs-Einstellungen,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
        ],
        'fce_accordion' => [
            'description' => 'Accordion',
            'icon' => 'accordion',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/accordion.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\AccordionPreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;Einstellungen,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
        ],
        'fce_quickrefbox' => [
            'description' => 'Quick Reference Box',
            'icon' => 'table',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/quickrefbox.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;Tabellen-Einstellungen,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
        ],
        'fce_faq' => [
            'description' => 'FAQ',
            'icon' => 'content-special-div',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/faq.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;FAQ Items,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
        ],
        'fce_parametertable' => [
            'description' => 'Parameter-Tabelle',
            'icon' => 'examplebox',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/parametertable.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;Parameter,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
        ],
        'fce_featurechecklist' => [
            'description' => 'Feature Checklist',
            'icon' => 'accordion',
            'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/featurechecklist.xml',
            'previewRenderer' => \Imp\ImpFce\Preview\FcePreviewRenderer::class,
            'items' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;Features,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,
                    --palette--;;access,
            ',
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
