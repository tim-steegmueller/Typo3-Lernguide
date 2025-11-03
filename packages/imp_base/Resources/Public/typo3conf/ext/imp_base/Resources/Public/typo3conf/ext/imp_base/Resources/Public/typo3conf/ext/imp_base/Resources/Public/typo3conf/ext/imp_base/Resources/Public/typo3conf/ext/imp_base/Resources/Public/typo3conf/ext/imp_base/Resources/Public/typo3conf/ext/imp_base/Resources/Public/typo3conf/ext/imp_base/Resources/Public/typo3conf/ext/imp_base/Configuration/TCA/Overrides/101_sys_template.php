<?php

if (!defined("TYPO3_MODE")){
    die('Access denied');
}
// Wir sagen TYPO3, dass es unser TypoScript-Template laden soll und wo es sich befindet
call_user_func(function () {
  \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
      'imp_base',
      'Configuration/TypoScript',
      'impact.media Sitepackage'
  );
});