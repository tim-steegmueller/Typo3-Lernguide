<?php

defined('TYPO3') or die();


\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
    '@import "EXT:imp_base/Configuration/PageTS/setup.tsconfig"'

);
$iconRegistry = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TYPO3\CMS\Core\Imaging\IconRegistry::class);

$iconRegistry->registerIcon(
    'impLogo',

    \TYPO3\CMS\Core\Imaging\IconProvider\BitmapIconProvider::class,
    ['source' => 'EXT:imp_base/Resources/Public/Icons/impLogo.png']
);

$iconRegistry->registerIcon(
    'ext-imp_base-logo',
    \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
    ['source' => 'EXT:imp_base/Resources/Public/Icons/ext-imp_base-logo.svg']
);
