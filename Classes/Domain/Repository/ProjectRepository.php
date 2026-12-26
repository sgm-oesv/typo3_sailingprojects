<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Repository;

use Doctrine\DBAL\ArrayParameterType;
use Sgmoesv\Sailingprojects\Domain\Model\Project;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

class ProjectRepository extends Repository
{
    /**
     * Storage-PID aus dem Content-Element (FlexForm). null = alle Seiten.
     */
    protected ?int $storagePid = null;

    public function setStoragePid(?int $storagePid): void
    {
        $this->storagePid = $storagePid;
    }

    public function createQuery(): QueryInterface
    {
        $query = parent::createQuery();
        if ($this->storagePid !== null && $this->storagePid > 0) {
            $query->getQuerySettings()
                ->setRespectStoragePage(true)
                ->setStoragePageIds([$this->storagePid]);
        } else {
            $query->getQuerySettings()->setRespectStoragePage(false);
        }
        return $query;
    }

    /**
     * @return QueryResultInterface|Project[]
     */
    /**
     * @param int[] $allowedAreas aus dem Content-Element (FlexForm); leer = alle
     */
    public function findFiltered(?string $search = null, ?int $area = null, string $sort = 'sorting', array $allowedAreas = [], bool $onlyOngoing = false, ?int $limit = null): QueryResultInterface
    {
        $query = $this->createQuery();

        $constraints = [];
        if ($onlyOngoing) {
            // nur laufende Projekte: kein Enddatum gesetzt
            $constraints[] = $query->equals('endDate', null);
        }
        if ($search !== null && trim($search) !== '') {
            $constraints[] = $query->logicalOr(
                $query->like('title', '%' . trim($search) . '%'),
                $query->like('shortDescription', '%' . trim($search) . '%'),
                $query->like('boatName', '%' . trim($search) . '%'),
                $query->like('homeBase', '%' . trim($search) . '%'),
            );
        }
        if ($area !== null) {
            $constraints[] = $query->equals('area', $area);
        }
        if ($allowedAreas !== []) {
            $constraints[] = $query->in('area', array_map('intval', $allowedAreas));
        }
        if ($constraints !== []) {
            $query->matching($query->logicalAnd(...$constraints));
        }

        $query->setOrderings($this->getOrderings($sort));
        if ($limit !== null && $limit > 0) {
            $query->setLimit($limit);
        }

        return $query->execute();
    }

    /**
     * @return QueryResultInterface|Project[]
     */
    /**
     * @param int[] $allowedAreas aus dem Content-Element (FlexForm); leer = alle
     */
    public function findFeatured(string $sort = 'date-desc', array $allowedAreas = [], bool $onlyOngoing = false, ?int $limit = null): QueryResultInterface
    {
        $query = $this->createQuery();
        $constraints = [$query->equals('featured', true)];
        if ($allowedAreas !== []) {
            $constraints[] = $query->in('area', array_map('intval', $allowedAreas));
        }
        if ($onlyOngoing) {
            $constraints[] = $query->equals('endDate', null);
        }
        $query->matching($query->logicalAnd(...$constraints));
        $query->setOrderings($this->getOrderings($sort));
        if ($limit !== null && $limit > 0) {
            $query->setLimit($limit);
        }
        return $query->execute();
    }

    /**
     * Projects in which at least one of the given team member records (persons)
     * has a membership, excluding the given project itself.
     *
     * @param int[] $memberUids
     * @return QueryResultInterface|Project[]
     */
    public function findOtherProjectsOfMembers(array $memberUids, int $excludeUid): QueryResultInterface
    {
        $memberUids = array_values(array_unique(array_filter(array_map('intval', $memberUids))));
        if ($memberUids === []) {
            return $this->createQuery()->matching($this->createQuery()->equals('uid', 0))->execute();
        }

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_sailingprojects_domain_model_project');
        $uids = $queryBuilder
            ->select('p.uid')
            ->distinct()
            ->from('tx_sailingprojects_domain_model_project', 'p')
            ->innerJoin('p', 'tx_sailingprojects_domain_model_membership', 'm', 'm.project = p.uid')
            ->where(
                $queryBuilder->expr()->in(
                    'm.member',
                    $queryBuilder->createNamedParameter($memberUids, ArrayParameterType::INTEGER)
                ),
                $queryBuilder->expr()->neq('p.uid', $excludeUid),
                $queryBuilder->expr()->eq('p.deleted', 0),
                $queryBuilder->expr()->eq('p.hidden', 0),
                $queryBuilder->expr()->eq('m.deleted', 0)
            )
            ->executeQuery()
            ->fetchFirstColumn();

        // keine weiteren Projekte gefunden -> leere Ergebnisliste ohne IN-Constraint
        // (IN mit leerer Liste wirft BadConstraintException, sobald count() aufgerufen wird)
        if ($uids === []) {
            $emptyQuery = $this->createQuery();
            return $emptyQuery->matching($emptyQuery->equals('uid', 0))->execute();
        }

        $query = $this->createQuery();
        $query->matching($query->in('uid', $uids));
        $query->setOrderings($this->getOrderings('date-desc'));
        return $query->execute();
    }

    /**
     * Regatta-Ergebnisse einer Person über alle Projekte, in denen sie eine
     * Membership hat – eingeschränkt auf den Zeitraum der jeweiligen
     * Mitgliedschaft: Ergebnis-Datum muss zwischen m.start_date und m.end_date
     * liegen; ohne m.end_date werden alle Ergebnisse ab m.start_date genommen
     * (bzw. alle, wenn auch m.start_date fehlt). Ergebnisse ohne Datum werden
     * übernommen (Projektbezug genügt).
     *
     * @return array<int, array{eventTitle: string, country: string, placing: ?int, dateLabel: string, projectTitle: string}>
     */
    public function findResultsOfMember(int $memberUid): array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_sailingprojects_domain_model_result');
        $rows = $queryBuilder
            ->select(
                'r.event_title', 'r.country', 'r.placing', 'r.start_date', 'r.end_date',
                'p.title AS project_title', 'm.start_date AS m_start', 'm.end_date AS m_end'
            )
            ->from('tx_sailingprojects_domain_model_result', 'r')
            ->innerJoin('r', 'tx_sailingprojects_domain_model_membership', 'm', 'm.project = r.project')
            ->innerJoin('r', 'tx_sailingprojects_domain_model_project', 'p', 'p.uid = r.project')
            ->where(
                $queryBuilder->expr()->eq('m.member', $queryBuilder->createNamedParameter($memberUid)),
                $queryBuilder->expr()->eq('r.deleted', 0),
                $queryBuilder->expr()->eq('m.deleted', 0),
                $queryBuilder->expr()->eq('p.deleted', 0),
                $queryBuilder->expr()->eq('p.hidden', 0)
            )
            ->orderBy('r.start_date', 'DESC')
            ->addOrderBy('r.uid', 'DESC')
            ->executeQuery()
            ->fetchAllAssociative();

        $results = [];
        foreach ($rows as $row) {
            $resDate = null;
            if (!empty($row['start_date'])) {
                $resDate = new \DateTimeImmutable((string)$row['start_date']);
            } elseif (!empty($row['end_date'])) {
                $resDate = new \DateTimeImmutable((string)$row['end_date']);
            }
            $mStart = !empty($row['m_start']) ? new \DateTimeImmutable((string)$row['m_start']) : null;
            $mEnd = !empty($row['m_end']) ? new \DateTimeImmutable((string)$row['m_end']) : null;
            if ($resDate !== null) {
                if ($mStart !== null && $resDate < $mStart) {
                    continue;
                }
                if ($mEnd !== null && $resDate > $mEnd) {
                    continue;
                }
            }
            $results[] = [
                'eventTitle' => (string)$row['event_title'],
                'country' => (string)$row['country'],
                'placing' => ($row['placing'] !== null && $row['placing'] !== '') ? (int)$row['placing'] : null,
                'dateLabel' => $resDate !== null ? $resDate->format('d.m.Y') : '',
                'projectTitle' => (string)$row['project_title'],
            ];
        }
        return $results;
    }

    /**
     * @return array<string, string>
     */
    private function getOrderings(string $sort): array
    {
        return match ($sort) {
            'sorting' => ['sorting' => QueryInterface::ORDER_ASCENDING, 'startDate' => QueryInterface::ORDER_DESCENDING, 'title' => QueryInterface::ORDER_ASCENDING],
            'date-asc' => ['startDate' => QueryInterface::ORDER_ASCENDING],
            'date-desc' => ['startDate' => QueryInterface::ORDER_DESCENDING, 'title' => QueryInterface::ORDER_ASCENDING],
            'title-asc' => ['title' => QueryInterface::ORDER_ASCENDING],
            'title-desc' => ['title' => QueryInterface::ORDER_DESCENDING],
            default => ['sorting' => QueryInterface::ORDER_ASCENDING, 'startDate' => QueryInterface::ORDER_DESCENDING, 'title' => QueryInterface::ORDER_ASCENDING],
        };
    }
}
