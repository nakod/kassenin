<?php

namespace App\Controller\Admin;

use App\Entity\Album;
use App\Entity\ArtistProfile;
use App\Entity\BookingRequest;
use App\Entity\Concert;
use App\Entity\NewsletterSubscriber;
use App\Entity\Track;
use App\Entity\Video;
use App\Enum\BookingStatus;
use App\Repository\BookingRequestRepository;
use App\Repository\ConcertRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** Back-office : l'artiste (ou son équipe) met à jour le site elle-même. */
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly BookingRequestRepository $bookings,
        private readonly ConcertRepository $concerts,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'newBookings' => $this->bookings->count(['status' => BookingStatus::New]),
            'upcoming' => $this->concerts->findUpcoming(5),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('Site officiel — administration')->setLocales(['fr']);
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::linkToRoute('Voir le site', 'fa fa-eye', 'home');
        yield MenuItem::section('Contenu');
        yield MenuItem::linkToCrud('Profil de l\'artiste', 'fa fa-user', ArtistProfile::class);
        yield MenuItem::linkToCrud('Albums & singles', 'fa fa-compact-disc', Album::class);
        yield MenuItem::linkToCrud('Titres', 'fa fa-music', Track::class);
        yield MenuItem::linkToCrud('Vidéos', 'fa fa-video', Video::class);
        yield MenuItem::linkToCrud('Concerts', 'fa fa-calendar', Concert::class);
        yield MenuItem::section('Contacts');
        yield MenuItem::linkToCrud('Demandes d\'invitation', 'fa fa-envelope', BookingRequest::class);
        yield MenuItem::linkToCrud('Newsletter', 'fa fa-at', NewsletterSubscriber::class);
    }
}
