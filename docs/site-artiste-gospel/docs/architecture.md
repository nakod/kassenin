# Architecture du site — artiste gospel

## Pages publiques

| Page | Adresse | Contenu |
|---|---|---|
| Accueil | `/` | Menu fixe ; en-tête en parallaxe (photo plein écran, dernière sortie, boutons Écouter / Voir le clip, plateformes de streaming) ; biographie courte ; bandeau parallaxe avec verset ; dernière sortie + liste des titres ; discographie ; vidéos ; prochains concerts ; formulaire d'invitation + kit presse ; newsletter ; pied de page avec réseaux. |
| Biographie | `/biographie` | Biographie complète, portrait, lien vers les invitations. |
| Musique | `/musique` | Toute la discographie. |
| Album | `/musique/{slug}` | Pochette, liens d'écoute, titres avec extraits audio et paroles. |
| Invitation (envoi) | `POST /invitations` | Enregistre la demande et prévient l'équipe par e-mail. |
| Newsletter (envoi) | `POST /newsletter` | Enregistre l'adresse. |
| Back-office | `/admin` | Gestion de tout le contenu (accès protégé). |

## Modèle de données

| Entité | Rôle | Champs principaux |
|---|---|---|
| `ArtistProfile` | Fiche unique de l'artiste | nom, accroche, bio courte / longue, origine, année des débuts, langues, verset + référence, photos (en-tête, portrait, bandeau), kit presse PDF, e-mail de booking, téléphone, réseaux, couleur d'accent |
| `Album` | Album, single, EP, live | titre, slug, type, date de sortie, label, pochette, description, mis en avant, en ligne, liens Spotify / Apple Music / YouTube / Deezer / Boomplay |
| `Track` | Titre d'un album | position, titre, durée, extrait MP3, paroles |
| `Video` | Vidéo YouTube | titre, ID YouTube, catégorie (clip, live, coulisses, témoignage), mise en avant, date, ordre |
| `Concert` | Date de concert ou de culte | date et heure, ville, pays, lieu, organisateur, lien billetterie, affiche, en ligne |
| `BookingRequest` | Demande d'invitation | nom, organisation, e-mail, téléphone, type d'événement, date et ville, message, statut, reçue le |
| `NewsletterSubscriber` | Abonné | e-mail, date d'inscription |

## Choix techniques

- **Front** : HTML/CSS/JS sans framework, polices Fraunces (titres) + Inter (texte). Parallaxe en JavaScript léger, désactivée si l'utilisateur a demandé de réduire les animations. Mise en page fluide, testée en 1440 px et 390 px.
- **Back** : Symfony 7 + Doctrine + Twig, back-office EasyAdmin 4 pour que l'artiste mette le site à jour elle-même. PostgreSQL (ou MySQL / SQLite).
- **Formulaires** : jeton CSRF, champ piège anti-robots, validation serveur, e-mail de notification à l'adresse de booking.
- **Partage** : balises Open Graph pour un bel aperçu sur WhatsApp, Facebook, Instagram.
- **Vidéos** : intégration `youtube-nocookie.com` (moins de cookies), vignettes chargées à la demande.

## Pistes pour une V2

- Version anglaise (si tournées à l'étranger).
- Boutique (merch) ou page de dons via un prestataire de paiement (FedaPay, KkiaPay, Stripe selon le pays).
- Galerie photo, actualités / blog.
- Envoi de la newsletter (Brevo, Mailchimp) à partir de la liste des abonnés.
