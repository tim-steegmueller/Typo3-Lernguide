<?php

defined('TYPO3') || die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility as E;

$extensionKey = 'imp_fce';
$ctype = 'fce_explainerbox';

E::addTcaSelectItem(
    'tt_content',
    'CType',
    ['Explainer Box', $ctype, 'content-special-div']
);

$GLOBALS['TCA']['tt_content']['types'][$ctype] = [
    'showitem' => '
        --palette--;;general,
        header;Überschrift,
        subheader;Untertitel,
        bodytext;Inhalt;;richtext:rte_transform[mode=ts_css],
        image;Diagramm,
        imagecaption;Bildunterschrift,
        --div--;Darstellung,--palette--;;frames,
        --div--;Zugriff,--palette--;;hidden,--palette--;;access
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
                'overrideChildTca' => [
                    'types' => [
                        '0' => ['showitem' => ''],
                        '1' => ['showitem' => 'crop,--palette--;;filePalette'],
                    ],
                ],
            ],
        ],
    ],
    'previewRenderer' => \Imp\ImpFce\Preview\ExplainerBoxPreviewRenderer::class,
];
