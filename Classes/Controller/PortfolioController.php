<?php

declare(strict_types=1);

/*
 * This file is part of the package lanius/portfolioman.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Lanius\Portfolioman\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\MetaTag\MetaTagManagerRegistry;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Lanius\Portfolioman\Domain\Repository\PortfolioRepository;
use Lanius\Portfolioman\Domain\Repository\CategoryRepository;
use Lanius\Portfolioman\Domain\Model\Portfolio;

use Lanius\Portfolioman\PageTitle\TitleTag;
use Lanius\Portfolioman\Service\StructuredDataService;


class PortfolioController extends ActionController
{
    public function __construct(
        private readonly PortfolioRepository $portfolioRepository,
        private readonly CategoryRepository $categoryRepository,
    ) {}


    protected TitleTag $titleProvider;

    public function initializeAction(): void
    {
        $this->titleProvider = GeneralUtility::makeInstance(TitleTag::class);
    }



    public function indexAction(): ResponseInterface
    {
        $assetCollector = GeneralUtility::makeInstance(AssetCollector::class);

        $assetCollector->addStyleSheet(
            'portfolio-list',
            'EXT:portfolioman/Resources/Public/Css/portfolio-list.css'
        );
        if ($this->settings['cat_menu'] == 1) {
            $assetCollector->addJavaScript(
                'postfolio-shuffle',
                'EXT:portfolioman/Resources/Public/JavaScript/shuffle.min.js'
            );
            $assetCollector->addJavaScript(
                'postfolio-functions',
                'EXT:portfolioman/Resources/Public/JavaScript/functions.js'
            );
        }
        $portfolios = $this->portfolioRepository->findAllPortfolios();

        $i = 0;
        $references = [];
        foreach ($portfolios as $portfolio) {
            $references[$i] = new \stdClass();
            $references[$i]->portfolio = $portfolio;

            $references[$i]->portfolio->setContentElements(
                $this->portfolioRepository->findAllWithContentElements(
                    (int)$portfolio->getUid(),
                    (int)$portfolio->getPid()
                )
            );
            $groups = [];

            foreach ($portfolio->getCategories() as $category) {
                $groups[] = (string)$category->getUid();
            }

            $i++;
        }


        $categories = $this->categoryRepository->findAll();
        $this->view->assign('categories', $categories);
        $this->view->assign('references', $references);


        return $this->htmlResponse();
    }



    public function showAction(Portfolio $portfolio): ResponseInterface
    {
        if ($portfolio->getSeoTitle()) {
            $this->titleProvider->setTitle($portfolio->getSeoTitle());
        } else {
            $this->titleProvider->setTitle($portfolio->getTitle());
        }

        if (null !== $portfolio->getMetaDescription()) {
            $metaTag = GeneralUtility::makeInstance(MetaTagManagerRegistry::class)->getManagerForProperty('description');
            $metaTag->addProperty('description', $portfolio->getMetaDescription());
        }
        if (null !== $portfolio->getMetaKeywords()) {
            $metaTag = GeneralUtility::makeInstance(MetaTagManagerRegistry::class)->getManagerForProperty('keywords');
            $metaTag->addProperty('keywords', $portfolio->getMetaKeywords());
        }
        if ($portfolio->isRobots()) {
            $metaTag = GeneralUtility::makeInstance(MetaTagManagerRegistry::class)->getManagerForProperty('robots');
            $metaTag->addProperty('robots', 'noindex,nofollow');
        } else {
            $metaTag = GeneralUtility::makeInstance(MetaTagManagerRegistry::class)->getManagerForProperty('robots');
            $metaTag->addProperty('robots', 'index,follow');
        }

        $portfolio->setContentElements(
            $this->portfolioRepository->findAllWithContentElements(
                (int)$portfolio->getUid(),
                (int)$portfolio->getPid()
            )
        );
        $crdate = $this->portfolioRepository->getCrdate($portfolio->getUid());
        $tstamp = $this->portfolioRepository->getTstamp($portfolio->getUid());
        $portfolio->setCrdate($crdate);
        $portfolio->setTstamp($tstamp);
        $this->view->assign('portfolio', $portfolio);

        GeneralUtility::makeInstance(StructuredDataService::class)
            ->addPortfolioStructuredData($portfolio);

        return $this->htmlResponse();
    }
}
