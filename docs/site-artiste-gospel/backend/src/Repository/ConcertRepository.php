<?php

namespace App\Repository;

use App\Entity\Concert;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Concert> */
class ConcertRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Concert::class);
    }

    /** @return Concert[] */
    public function findUpcoming(int $limit = 0): array
    {
        $qb = $this->createQueryBuilder('c')
            ->where('c.published = true')
            ->andWhere('c.startsAt >= :now')->setParameter('now', new \DateTimeImmutable('today'))
            ->orderBy('c.startsAt', 'ASC');
        if ($limit > 0) {
            $qb->setMaxResults($limit);
        }
        return $qb->getQuery()->getResult();
    }
}
