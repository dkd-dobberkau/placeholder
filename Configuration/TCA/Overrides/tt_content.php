<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'Placeholder Image',
        'value' => 'placeholder_image',
        'icon' => 'content-image',
        'group' => 'special',
        'description' => 'Generates a local placeholder image',
    ]
);

$GLOBALS['TCA']['tt_content']['types']['placeholder_image'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;Title,
            pi_flexform;Configuration,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
];

ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    'FILE:EXT:placeholder/Configuration/FlexForms/Placeholder.xml',
    'placeholder_image'
);
