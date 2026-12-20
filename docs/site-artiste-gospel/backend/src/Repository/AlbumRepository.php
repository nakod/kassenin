<?php

namespace App\Repository;

use App\Entity\Album;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Album> */
class AlbumRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Album::class);
    }

    public function findFeatured(): ?Album
    {
        return $this->findOneBy(['published' => true, 'featured' => true], ['releaseDate' => 'DESC'])
            ?? $this->findOneBy(['published' => true], ['releaseDate' => 'DESC']);
    }

    /** @return Album[] */
    public function findDiscography(?Album $exclude = null, int $limit = 0): array
    {
        $qb = $this->createQueryBuilder('a')
            ->where('a.published = true')
            ->orderBy('a.releaseDate', 'DESC');
        if ($exclude?->getId()) {
            $qb->andWhere('a.id != :ex')->setParameter('ex', $exclude->getId());
        }
        if ($limit > 0) {
            $qb->setMaxResults($limit);
        }
        return $qb->getQuery()->getResult();
    }
}
