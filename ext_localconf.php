<?php

declare(strict_types=1);

use Lanius\Portfolioman\Controller\PortfolioController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;


ExtensionUtility::configurePlugin(
    'Portfolioman',
    'Portfolio',
    [
        PortfolioController::class => 'index,show',
    ],
    [
        PortfolioController::class => '',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);




$GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry'][time()] = [
    'nodeName' => 'metaCounterField',
    'priority' => 40,
    'class' => \Lanius\Portfolioman\Backend\Form\MetaDescriptionCounterElement::class,
];