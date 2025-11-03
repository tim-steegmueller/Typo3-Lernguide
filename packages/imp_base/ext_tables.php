<?php
defined('TYPO3') or die();
// Include TypoScript in BE Template module (optional)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    'imp_base',
    'Configuration/TypoScript',
    'IMP Base - Sitepackage'
);
