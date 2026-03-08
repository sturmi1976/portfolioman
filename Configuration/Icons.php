<?php

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'ext-portfolioman-plugin' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:portfolioman/Resources/Public/Icons/Plugin.svg',
    ],
    'ext-portfolioman-icon' => [
        'provider' => \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        'source' => 'EXT:portfolioman/Resources/Public/Icons/Portfolio.svg',
    ],
];
