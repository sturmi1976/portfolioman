<?php

declare(strict_types=1);

namespace Lanius\Portfolioman\Configuration\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\Event\SiteConfigurationLoadedEvent;
use TYPO3\CMS\Core\Configuration\Loader\YamlFileLoader;
use TYPO3\CMS\Core\Utility\ArrayUtility;

#[AsEventListener(
    identifier: 'portfolioman/import-routes-into-site-configuration',
)]
final readonly class ImportRoutesIntoSiteConfiguration
{
    private const ROUTES = 'EXT:portfolioman/Configuration/Routes/portfolio.yaml';

    public function __construct(
        private YamlFileLoader $yamlFileLoader,
    ) {}

    public function __invoke(SiteConfigurationLoadedEvent $event): void
    {
        $routeConfiguration = $this->yamlFileLoader->load(self::ROUTES);
        $siteConfiguration = $event->getConfiguration();

        ArrayUtility::mergeRecursiveWithOverrule(
            $siteConfiguration,
            $routeConfiguration,
        );

        $event->setConfiguration($siteConfiguration);
    }
}
