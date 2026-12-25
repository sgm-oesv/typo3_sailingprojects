<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Service\Submission;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;

final class SubmissionDataProvider
{
    private const MEMBER_TABLE = 'tx_sailingprojects_domain_model_member';
    private const PROJECT_TABLE = 'tx_sailingprojects_domain_model_project';

    public function __construct(private readonly ConnectionPool $connectionPool) {}

    /**
     * uid => ['firstName' => ..., 'lastName' => ..., 'oesvId' => ...] – fuer das
     * Uebernehmen der Daten in die Formularfelder per JavaScript.
     */
    public function getMemberData(int $storagePid): array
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

        $data = [];
        foreach ($rows as $row) {
            $data[(int)$row['uid']] = [
                'firstName' => (string)$row['first_name'],
                'lastName' => (string)$row['last_name'],
                'oesvId' => (string)$row['oesv_id'],
            ];
        }
        return $data;
    }

    public function getMemberOptions(int $storagePid): array
    {
        $options = [];
        foreach ($this->getMemberData($storagePid) as $uid => $member) {
            $name = trim($member['firstName'] . ' ' . $member['lastName']);
            if ($member['oesvId'] !== '') {
                $name .= ' (OeSV-ID: ' . $member['oesvId'] . ')';
            }
            $options[$uid] = $name;
        }
        return $options;
    }

    public function getSimilarProjectOptions(int $storagePid, array $areas = []): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::PROJECT_TABLE);
        $rows = $queryBuilder
            ->select('uid', 'title')
            ->from(self::PROJECT_TABLE)
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($storagePid, \Doctrine\DBAL\ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('hidden', $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER))
            );
        if ($areas !== []) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->in(
                    'area',
                    $queryBuilder->createNamedParameter(array_values(array_map('intval', $areas)), Connection::PARAM_INT_ARRAY)
                )
            );
        }
        $rows = $rows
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
