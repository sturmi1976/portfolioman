<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;


ExtensionManagementUtility::addTcaSelectItemGroup(
    'tt_content',
    'CType',
    'portfolioman_portfolio',
    'Portfolio/Referenzen'
);


$plugin = ExtensionUtility::registerPlugin(
    'Portfolioman',
    'Portfolio',
    'Portfolio',
    'ext-portfolioman-icon',
    'portfolioman_portfolio',
    'Zur Darstellung von Referenzen im Frontend.',
    'FILE:EXT:portfolioman/Configuration/FlexForms/plugin.xml',
);


ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    '--div--;Einstellungen,pi_flexform,',
    $plugin,
    'after:subheader',
);



\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns(
    'tt_content',
    [
        'tx_portfolioman_parent' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
    ]
);
