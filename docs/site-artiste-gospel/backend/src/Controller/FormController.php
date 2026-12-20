<?php

namespace App\Controller;

use App\Entity\BookingRequest;
use App\Entity\NewsletterSubscriber;
use App\Repository\ArtistProfileRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/** Formulaires publics : invitation (booking) et newsletter. */
class FormController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('/invitations', name: 'booking_submit', methods: ['POST'])]
    public function booking(Request $request, MailerInterface $mailer, ArtistProfileRepository $profiles): RedirectResponse
    {
        if (!$this->isCsrfTokenValid('booking', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Session expirée, merci de réessayer.');
            return $this->redirect($this->generateUrl('home').'#invitations');
        }
        // Champ piège anti-robots : doit rester vide.
        if ('' !== (string) $request->request->get('website', '')) {
            return $this->redirect($this->generateUrl('home').'#invitations');
        }

        $b = (new BookingRequest())
            ->setName(trim((string) $request->request->get('name')))
            ->setOrganization(trim((string) $request->request->get('organization')) ?: null)
            ->setEmail(trim((string) $request->request->get('email')))
            ->setPhone(trim((string) $request->request->get('phone')) ?: null)
            ->setEventType((string) $request->request->get('event_type', 'culte'))
            ->setDateAndCity(trim((string) $request->request->get('date_city')) ?: null)
            ->setMessage(trim((string) $request->request->get('message')) ?: null);

        $errors = $this->validator->validate($b);
        if (count($errors) > 0) {
            $this->addFlash('error', 'Merci de vérifier le nom et l\'adresse e-mail.');
            return $this->redirect($this->generateUrl('home').'#invitations');
        }

        $this->em->persist($b);
        $this->em->flush();

        // Notification à l'équipe (si une adresse de booking est renseignée).
        $to = $profiles->getProfile()->getBookingEmail();
        if ($to) {
            $mailer->send((new TemplatedEmail())
                ->to($to)
                ->replyTo($b->getEmail())
                ->subject('Nouvelle demande d\'invitation — '.$b->getName())
                ->htmlTemplate('emails/booking.html.twig')
                ->context(['booking' => $b]));
        }

        $this->addFlash('success', 'Merci ! Votre demande a bien été envoyée, l\'équipe vous répondra rapidement.');
        return $this->redirect($this->generateUrl('home').'#invitations');
    }

    #[Route('/newsletter', name: 'newsletter_submit', methods: ['POST'])]
    public function newsletter(Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('newsletter', (string) $request->request->get('_token'))) {
            $s = (new NewsletterSubscriber())->setEmail((string) $request->request->get('email'));
            if (0 === count($this->validator->validate($s))) {
                $this->em->persist($s);
                $this->em->flush();
            }
            // Même message dans tous les cas, pour ne pas révéler qui est déjà inscrit.
            $this->addFlash('success', 'Merci, vous êtes inscrit(e) à la newsletter.');
        }

        return $this->redirect($this->generateUrl('home').'#contact');
    }
}
