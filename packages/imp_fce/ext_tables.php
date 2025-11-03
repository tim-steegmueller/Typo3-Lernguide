<?php
\defined('TYPO3') || die();

$iconRegistry = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(
    \TYPO3\CMS\Core\Imaging\IconRegistry::class
);

// Register icon for zitat element
$iconRegistry->registerIcon(
    'zitat',
    \TYPO3\CMS\Core\Imaging\IconProvider\FontawesomeIconProvider::class,
    ['name' => 'quote-left']
);

// Register icons for new FCEs
$iconRegistry->registerIcon(
    'codebox',
    \TYPO3\CMS\Core\Imaging\IconProvider\FontawesomeIconProvider::class,
    ['name' => 'code']
);

$iconRegistry->registerIcon(
    'lernbox',
    \TYPO3\CMS\Core\Imaging\IconProvider\FontawesomeIconProvider::class,
    ['name' => 'info-circle']
);

$iconRegistry->registerIcon(
    'examplebox',
    \TYPO3\CMS\Core\Imaging\IconProvider\FontawesomeIconProvider::class,
    ['name' => 'cube']
);

// Section heading icon
$iconRegistry->registerIcon(
    'sectionheading',
    \TYPO3\CMS\Core\Imaging\IconProvider\FontawesomeIconProvider::class,
    ['name' => 'anchor']
);
