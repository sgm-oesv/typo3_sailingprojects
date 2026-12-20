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
            'date-asc' => ['startDate' => QueryInterface::ORDER_ASCENDING],
            'title-asc' => ['title' => QueryInterface::ORDER_ASCENDING],
            'title-desc' => ['title' => QueryInterface::ORDER_DESCENDING],
            default => ['startDate' => QueryInterface::ORDER_DESCENDING, 'title' => QueryInterface::ORDER_ASCENDING],
        };
    }
}
