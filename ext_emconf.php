<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Portfolioman',
    'description' => 'TYPO3 extension to manage and display portfolio and reference projects.',
    'category' => 'fe',
    'state' => 'stable',
    'author' => 'Andre Lanius',
    'author_email' => 'a-lanius@web.de',
    'author_company' => 'Andre Lanius',
    'version' => '1.0.1',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.9.99',
            'tt_address' => '0.0.0-0.0.0',
            'php' => '8.2.0-8.4.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
