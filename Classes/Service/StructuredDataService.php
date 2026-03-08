<?php

namespace Lanius\Portfolioman\Service;

use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Lanius\Portfolioman\Domain\Model\Portfolio;

class StructuredDataService
{
    public function addPortfolioStructuredData(Portfolio $portfolio): void
    {
        $images = [];

        $baseUrl = GeneralUtility::getIndpEnv('TYPO3_REQUEST_HOST');

        foreach ($portfolio->getImages() as $image) {
            $images[] = $baseUrl . $image->getOriginalResource()->getPublicUrl();
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Project',
            'name' => $portfolio->getTitle(),
            'description' => strip_tags($portfolio->getShortDescription()),
            'url' => GeneralUtility::getIndpEnv('TYPO3_REQUEST_URL'),
            'datePublished' => date(DATE_ATOM, $portfolio->getCrdate()),
            'dateModified' => date(DATE_ATOM, $portfolio->getTstamp()),
            'image' => $images
        ];

        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $assetCollector = GeneralUtility::makeInstance(AssetCollector::class);

        $assetCollector->addInlineJavaScript(
            'schema-portfolio-' . $portfolio->getUid(),
            $json,
            ['type' => 'application/ld+json']
        );
    }
}
