<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Repository;

use Sgmoesv\Sailingprojects\Domain\Model\Project;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

class ProjectRepository extends Repository
{
    public function createQuery(): QueryInterface
    {
        $query = parent::createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        return $query;
    }

    /**
     * @return QueryResultInterface|Project[]
     */
    public function findFiltered(?string $search = null, ?int $area = null, string $sort = 'date-desc'): QueryResultInterface
    {
        $query = $this->createQuery();

        $constraints = [];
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
        if ($constraints !== []) {
            $query->matching($query->logicalAnd(...$constraints));
        }

        $query->setOrderings($this->getOrderings($sort));

        return $query->execute();
    }

    /**
     * @return QueryResultInterface|Project[]
     */
    public function findFeatured(string $sort = 'date-desc'): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->matching($query->equals('featured', true));
        $query->setOrderings($this->getOrderings($sort));
        return $query->execute();
    }

    /**
     * Projects in which at least one member matches one of the given identifiers
     * (OeSV-ID, World-Sailing-ID or full name), excluding the given project itself.
     *
     * @param string[] $identifiers
     * @return QueryResultInterface|Project[]
     */
    public function findOtherProjectsOfMembers(array $identifiers, int $excludeUid): QueryResultInterface
    {
        $identifiers = array_values(array_unique(array_filter(array_map('trim', $identifiers))));
        if ($identifiers === []) {
            return $this->createQuery()->matching($this->createQuery()->equals('uid', 0))->execute();
        }

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_sailingprojects_domain_model_project');
        $memberMatches = [];
        foreach ($identifiers as $identifier) {
            $memberMatches[] = $queryBuilder->expr()->or(
                $queryBuilder->expr()->eq('m.oesv_id', $queryBuilder->createNamedParameter($identifier)),
                $queryBuilder->expr()->eq('m.world_sailing_id', $queryBuilder->createNamedParameter($identifier)),
                $queryBuilder->expr()->eq(
                    $queryBuilder->func()->concat('m.first_name', $queryBuilder->createNamedParameter(' '), 'm.last_name'),
                    $queryBuilder->createNamedParameter($identifier)
                )
            );
        }
        $uids = $queryBuilder
            ->select('p.uid')
            ->distinct()
            ->from('tx_sailingprojects_domain_model_project', 'p')
            ->innerJoin('p', 'tx_sailingprojects_domain_model_member', 'm', 'm.project = p.uid')
            ->where(
                $queryBuilder->expr()->and(...$memberMatches),
                $queryBuilder->expr()->neq('p.uid', $excludeUid),
                $queryBuilder->expr()->eq('p.deleted', 0),
                $queryBuilder->expr()->eq('p.hidden', 0),
                $queryBuilder->expr()->eq('m.deleted', 0)
            )
            ->executeQuery()
            ->fetchFirstColumn();

        $query = $this->createQuery();
        $query->matching($query->in('uid', $uids));
        $query->setOrderings($this->getOrderings('date-desc'));
        return $query->execute();
    }

    /**
     * @return array<string, string>
     */
    private function getOrderings(string $sort): array
    {
        return match ($sort) {
            'sorting' => ['sorting' => QueryInterface::ORDER_ASCENDING, 'startDate' => QueryInterface::ORDER_DESCENDING, 'title' => QueryInterface::ORDER_ASCENDING],
            'date-asc' => ['startDate' => QueryInterface::ORDER_ASCENDING],
            'title-asc' => ['title' => QueryInterface::ORDER_ASCENDING],
            'title-desc' => ['title' => QueryInterface::ORDER_DESCENDING],
            default => ['sorting' => QueryInterface::ORDER_ASCENDING, 'startDate' => QueryInterface::ORDER_DESCENDING, 'title' => QueryInterface::ORDER_ASCENDING],
        };
    }
}
