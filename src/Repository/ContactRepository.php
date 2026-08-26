<?php

namespace App\Repository;

use App\Entity\Contact;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ContactRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contact::class);
    }

    public function searchContacts(
        ?string $search,
        int $page,
        int $limit = 10,
    ): array {
        $queryBuilder = $this->createQueryBuilder('c')
            ->orderBy('c.createdAt', 'DESC');

        if (!empty($search)) {
            $queryBuilder
                ->andWhere(
                    'c.name LIKE :search
                    OR c.email LIKE :search
                    OR c.subject LIKE :search'
                )
                ->setParameter('search', '%'.$search.'%');
        }

        $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        return $queryBuilder->getQuery()->getResult();
    }

    public function countContacts(?string $search): int
    {
        $queryBuilder = $this->createQueryBuilder('c')
            ->select('COUNT(c.id)');

        if (!empty($search)) {
            $queryBuilder
                ->andWhere(
                    'c.name LIKE :search
                    OR c.email LIKE :search
                    OR c.subject LIKE :search'
                )
                ->setParameter('search', '%'.$search.'%');
        }

        return (int) $queryBuilder
            ->getQuery()
            ->getSingleScalarResult();
    }
}
