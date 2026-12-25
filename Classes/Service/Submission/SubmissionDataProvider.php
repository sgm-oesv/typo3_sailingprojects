<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Service\Submission;

use TYPO3\CMS\Core\Database\ConnectionPool;

final class SubmissionDataProvider
{
    private const MEMBER_TABLE = 'tx_sailingprojects_domain_model_member';
    private const PROJECT_TABLE = 'tx_sailingprojects_domain_model_project';

    public function __construct(private readonly ConnectionPool $connectionPool) {}

    public function getMemberOptions(int $storagePid): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::MEMBER_TABLE);
        $queryBuilder
            ->select('uid', 'first_name', 'last_name', 'oesv_id')
            ->from(self::MEMBER_TABLE)
            ->where(
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER))
            );
        if ($storagePid > 0) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($storagePid, \Doctrine\DBAL\ParameterType::INTEGER))
            );
        }
        $rows = $queryBuilder
            ->orderBy('last_name', 'ASC')
            ->addOrderBy('first_name', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        $options = [];
        foreach ($rows as $row) {
            $name = trim((string)$row['last_name'] . ', ' . (string)$row['first_name'], ', ');
            if ((string)$row['oesv_id'] !== '') {
                $name .= ' (OeSV-ID: ' . (string)$row['oesv_id'] . ')';
            }
            $options[(int)$row['uid']] = $name;
        }
        return $options;
    }

    public function getCategoryOptions(): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_category');
        $rows = $queryBuilder
            ->select('uid', 'title')
            ->from('sys_category')
            ->where(
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('hidden', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER))
            )
            ->orderBy('title', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        $options = [];
        foreach ($rows as $row) {
            $options[(int)$row['uid']] = (string)$row['title'];
        }
        return $options;
    }

    public function getSimilarProjectOptions(int $storagePid): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::PROJECT_TABLE);
        $rows = $queryBuilder
            ->select('uid', 'title')
            ->from(self::PROJECT_TABLE)
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($storagePid, \Doctrine\DBAL\ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('hidden', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER))
            )
            ->orderBy('title', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        $options = [];
        foreach ($rows as $row) {
            $options[(int)$row['uid']] = (string)$row['title'];
        }
        return $options;
    }

    public function findDuplicateMember(string $firstName, string $lastName, string $oesvId): ?int
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::MEMBER_TABLE);
        $queryBuilder
            ->select('uid')
            ->from(self::MEMBER_TABLE)
            ->where($queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER)))
            ->setMaxResults(1);

        if ($oesvId !== '') {
            $queryBuilder->andWhere($queryBuilder->expr()->eq('oesv_id', $queryBuilder->createNamedParameter($oesvId)));
        } else {
            $queryBuilder->andWhere(
                'LOWER(first_name) = ' . $queryBuilder->createNamedParameter(mb_strtolower($firstName)),
                'LOWER(last_name) = ' . $queryBuilder->createNamedParameter(mb_strtolower($lastName))
            );
        }

        $uid = $queryBuilder->executeQuery()->fetchOne();
        return $uid === false ? null : (int)$uid;
    }
}
