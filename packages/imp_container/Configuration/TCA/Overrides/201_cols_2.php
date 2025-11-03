<?php

use B13\Container\Tca\ContainerConfiguration;
use B13\Container\Tca\Registry;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

defined('TYPO3') || die();

call_user_func(function () {
    GeneralUtility::makeInstance(Registry::class)->configureContainer(
        (
        GeneralUtility::makeInstance(ContainerConfiguration::class,
            'ce_cols_2',
            'Spalten: 2',
            'Ein Container um zwei Spalten darzustellen.',
            [
                [
                    ['name' => 'Spalte 1', 'colPos' => 201],
                    ['name' => 'Spalte 2', 'colPos' => 202]
                ]
            ]
        ))
            ->setIcon('container-2col')
            ->setSaveAndCloseInNewContentElementWizard(false)
    );

    ExtensionManagementUtility::addPiFlexFormValue(
        '*',
        'FILE:EXT:imp_container/Configuration/FlexForms/Cols_2.xml',
        'ce_cols_2'
    );

    $GLOBALS['TCA']['tt_content']['types']['ce_cols_2']['showitem'] = '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,pi_flexform;Container Einstellungen,
        --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories,
            categories,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended,
    ';
});