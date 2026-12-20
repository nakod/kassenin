<?php

namespace App\DataFixtures;

use App\Entity\Album;
use App\Entity\ArtistProfile;
use App\Entity\Concert;
use App\Entity\Track;
use App\Entity\Video;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/** Données de démonstration (textes entre crochets à remplacer). */
class DemoFixtures extends Fixture
{
    public function load(ObjectManager $om): void
    {
        $om->persist((new ArtistProfile())
            ->setName("[Nom de l'artiste]")
            ->setTagline("[Une phrase d'accroche : le message de l'album, en une ligne.]")
            ->setBioTitle('[Une voix, une mission]')
            ->setShortBio("[Biographie courte, 3 à 4 phrases.]")
            ->setOrigin('[Ville, pays]')
            ->setLanguages('[Français, …]')
            ->setQuote("[Verset ou citation de l'artiste]")
            ->setQuoteReference('[Référence]'));

        $album = (new Album())->setTitle('[Titre du nouvel album]')->setSlug('nouvel-album')
            ->setFeatured(true)->setReleaseDate(new \DateTimeImmutable('today'));
        for ($i = 1; $i <= 5; ++$i) {
            $album->addTrack((new Track())->setPosition($i)->setTitle("[Titre $i]"));
        }
        $om->persist($album);

        foreach (['[Album précédent]', '[Single]', '[Album live]', '[Premier album]'] as $n => $t) {
            $om->persist((new Album())->setTitle($t)->setSlug('sortie-'.($n + 1))
                ->setReleaseDate(new \DateTimeImmutable('-'.($n + 1).' years')));
        }

        $om->persist((new Video())->setTitle('[Titre du clip] — Clip officiel')->setYoutubeId('[ID_YOUTUBE]')->setFeatured(true));

        $om->persist((new Concert())->setCity('[Ville]')->setCountry('[Pays]')->setVenue('[Lieu / église]'));

        $om->flush();
    }
}
