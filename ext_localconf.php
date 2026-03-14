<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addTypoScript(
    'placeholder',
    'setup',
    '@import "EXT:placeholder/Configuration/TypoScript/setup.typoscript"'
);
