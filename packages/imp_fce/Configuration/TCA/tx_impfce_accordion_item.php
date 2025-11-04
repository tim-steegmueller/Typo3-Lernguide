<?php
return [
  'ctrl' => [
    'title' => 'Accordion Items',
    'label' => 'headline',
    'tstamp' => 'tstamp',
    'crdate' => 'crdate',
    'cruser_id' => 'cruser_id',
    'sortby' => 'sorting',
    'delete' => 'deleted',
    'enablecolumns' => [
      'disabled' => 'hidden'
    ],
    'searchFields' => 'headline,content',
    'iconfile' => 'EXT:imp_fce/Resources/Public/Icons/accordion_item.svg',
  ],
  'interface' => [
    'showRecordFieldList' => 'headline,content,link,linktext',
  ],
  'types' => [
    '1' => ['showitem' => 'headline, content, link, linktext']
  ],
  'columns' => [
    'headline' => [
      'exclude' => 0,
      'label' => 'Überschrift',
      'config' => [
        'type' => 'input',
        'size' => 30,
      ],
    ],
    'content' => [
      'exclude' => 0,
      'label' => 'Inhalt',
      'config' => [
        'type' => 'text',
        'cols' => 40,
        'rows' => 5,
      ],
    ],
    'link' => [
      'exclude' => 0,
      'label' => 'Link (Typolink)',
      'config' => [
        'type' => 'input',
        'size' => 30
      ]
    ],
    'linktext' => [
      'exclude' => 0,
      'label' => 'Linktext',
      'config' => [
        'type' => 'input',
        'size' => 30
      ]
    ],
    'parentid' => [
      'config' => [
        'type' => 'passthrough'
      ]
    ],
  ],
];
