<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'impact.media site package',
    'description' => 'Our site package for Typo3 Testseite',
    'category' => 'misc',
    'author' => 'Your Name',
    'author_email' => 'your.name@impactmedia.de',
    'author_company' => 'impact.media GmbH',
    'state' => 'stable',
    'uploadfolder' => FALSE,
    'createDirs' => '',
    'clearCacheOnLoad' => TRUE,
    'version' => '0.1',
    'constraints' => [
        'depends' => [
            'typo3' => '11.00.00-11.99.99'
        ],
        'conflicts' => [],
        'suggests' => []
    ]
];