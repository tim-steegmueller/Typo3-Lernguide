<?php
\defined('TYPO3') || die();
// PageTS (Wizard-Eintrag)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
    "@import 'EXT:imp_fce/Configuration/PageTS/fce.tsconfig'"
);
// TypoScript Setup
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
    "@import 'EXT:imp_fce/Configuration/TypoScript/Setup/fce.typoscript'"
);
