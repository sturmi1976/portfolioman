<?php

declare(strict_types=1);

/*
 * This file is part of the package lanius/portfolioman.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Lanius\Portfolioman\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\Repository;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Generic\Typo3QuerySettings;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;


final class PortfolioRepository extends Repository
{

    public function findAllPortfolios(): QueryResultInterface
    {
        $query = $this->createQuery();

        return $query->execute();
    }



    public function findAllWithContentElements(int $parentId, int $pid): array
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tt_content');

        $queryBuilder = $connection->createQueryBuilder();

        return $queryBuilder
            ->select('*')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq(
                    'tx_portfolioman_parent',
                    $queryBuilder->createNamedParameter($parentId)
                ),
                $queryBuilder->expr()->eq(
                    'pid',
                    $queryBuilder->createNamedParameter($pid)
                ),
                $queryBuilder->expr()->eq('hidden', 0),
                $queryBuilder->expr()->eq('deleted', 0)
            )
            ->orderBy('sorting', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();
    }


    public function getCrdate(int $uid): int
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tx_portfolioman_domain_model_portfolio');

        $row = $connection->select(
            ['crdate'],
            'tx_portfolioman_domain_model_portfolio',
            ['uid' => $uid]
        )->fetchAssociative();

        return (int)($row['crdate'] ?? 0);
    }

    public function getTstamp(int $uid): int
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tx_portfolioman_domain_model_portfolio');

        $row = $connection->select(
            ['tstamp'],
            'tx_portfolioman_domain_model_portfolio',
            ['uid' => $uid]
        )->fetchAssociative();

        return (int)($row['tstamp'] ?? 0);
    }
}
