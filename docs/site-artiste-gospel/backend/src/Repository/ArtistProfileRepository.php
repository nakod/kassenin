<?php

namespace App\Repository;

use App\Entity\ArtistProfile;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<ArtistProfile> */
class ArtistProfileRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArtistProfile::class);
    }

    /** Retourne la fiche de l'artiste (la première), ou une fiche vide non enregistrée. */
    public function getProfile(): ArtistProfile
    {
        return $this->findOneBy([], ['id' => 'ASC']) ?? (new ArtistProfile())->setName('[Nom de l\'artiste]');
    }
}
