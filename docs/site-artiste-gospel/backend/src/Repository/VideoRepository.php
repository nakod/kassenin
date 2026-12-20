<?php

namespace App\Repository;

use App\Entity\Video;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Video> */
class VideoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Video::class);
    }

    /** @return Video[] La vidéo mise en avant d'abord, puis les autres par position. */
    public function findForHome(int $limit = 3): array
    {
        return $this->createQueryBuilder('v')
            ->orderBy('v.featured', 'DESC')
            ->addOrderBy('v.position', 'ASC')
            ->addOrderBy('v.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }
}
