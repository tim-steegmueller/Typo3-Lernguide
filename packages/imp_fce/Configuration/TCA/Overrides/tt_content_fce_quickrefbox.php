<?php
defined('TYPO3') || die();

call_user_func(function () {
    // Sicherstellen, dass der CType existiert
    if (!isset($GLOBALS['TCA']['tt_content']['types']['fce_quickrefbox'])) {
        $GLOBALS['TCA']['tt_content']['types']['fce_quickrefbox'] = [];
    }

    // Backend-Formular: pi_flexform anzeigen
    \TYPO3\CMS\Core\Utility\ArrayUtility::mergeRecursiveWithOverrule(
        $GLOBALS['TCA']['tt_content']['types']['fce_quickrefbox'],
        [
            'showitem' => '
                --div--;Allgemein,
                    --palette--;;general,
                    header;Titel,
                    pi_flexform;Tabellen-Einstellungen,
                --div--;Darstellung,
                    --palette--;;frames,
                --div--;Zugriff,
                    --palette--;;hidden,--palette--;;access
            ',
            'columnsOverrides' => [
                'pi_flexform' => [
                    'label' => 'Einstellungen',
                    'config' => [
                        'type' => 'flex',
                        'ds' => [
                            'default' => 'FILE:EXT:imp_fce/Configuration/FlexForms/quickrefbox.xml',
                        ],
                    ],
                ],
            ],
        ]
    );

    // Optional: Icon-Klasse (falls vorhanden)
    $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes']['fce_quickrefbox'] = 'content-table';
});