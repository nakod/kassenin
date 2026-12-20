<?php

namespace App\Controller;

use App\Entity\Album;
use App\Entity\BookingRequest;
use App\Repository\AlbumRepository;
use App\Repository\ArtistProfileRepository;
use App\Repository\ConcertRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/** Pages publiques du site. */
class SiteController extends AbstractController
{
    public function __construct(
        private readonly ArtistProfileRepository $profiles,
        private readonly AlbumRepository $albums,
    ) {
    }

    #[Route('/', name: 'home', methods: ['GET'])]
    public function home(VideoRepository $videos, ConcertRepository $concerts): Response
    {
        $featured = $this->albums->findFeatured();

        return $this->render('home/index.html.twig', [
            'profile' => $this->profiles->getProfile(),
            'featured' => $featured,
            'discography' => $this->albums->findDiscography($featured, 4),
            'videos' => $videos->findForHome(3),
            'concerts' => $concerts->findUpcoming(5),
            'eventTypes' => BookingRequest::EVENT_TYPES,
        ]);
    }

    #[Route('/biographie', name: 'biography', methods: ['GET'])]
    public function biography(): Response
    {
        return $this->render('biography.html.twig', ['profile' => $this->profiles->getProfile()]);
    }

    #[Route('/musique', name: 'discography', methods: ['GET'])]
    public function discography(): Response
    {
        return $this->render('music/index.html.twig', [
            'profile' => $this->profiles->getProfile(),
            'albums' => $this->albums->findDiscography(),
        ]);
    }

    #[Route('/musique/{slug}', name: 'album_show', methods: ['GET'])]
    public function album(Album $album): Response
    {
        if (!$album->isPublished()) {
            throw $this->createNotFoundException();
        }

        return $this->render('music/show.html.twig', [
            'profile' => $this->profiles->getProfile(),
            'album' => $album,
        ]);
    }
}
