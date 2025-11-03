<?php
\defined('TYPO3') || die();

// TypoScript Setup
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
    "@import 'EXT:imp_container/Configuration/TypoScript/Container/Cols_2.typoscript'"
);
