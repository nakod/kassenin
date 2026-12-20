# Back-end Symfony — site artiste gospel

Ce dossier contient le code propre au projet (`src/`, `templates/`, `public/`, `config/packages/security.yaml`).
Il se pose sur un projet Symfony standard.

## Installation

```bash
# 1. Créer le projet et installer les dépendances
composer create-project symfony/skeleton:"7.3.*" site-gospel
cd site-gospel
composer require webapp easycorp/easyadmin-bundle twig/intl-extra
composer require --dev doctrine/doctrine-fixtures-bundle

# 2. Copier le contenu de ce dossier par-dessus (src/, templates/, public/, config/)
#    Supprimer src/Controller/.gitignore s'il existe.

# 3. Configurer l'environnement
cp .env.example .env.local      # puis adapter DATABASE_URL, MAILER_DSN
php bin/console security:hash-password   # coller le hash dans ADMIN_PASSWORD_HASH

# 4. Base de données
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load    # données de démonstration (facultatif)

# 5. Dossier des fichiers envoyés depuis le back-office
mkdir -p public/uploads

# 6. Lancer
symfony serve    # ou php -S localhost:8000 -t public
```

- Site : `http://localhost:8000/`
- Back-office : `http://localhost:8000/admin` (identifiant `admin`, mot de passe choisi à l'étape 3)

## Organisation

```
src/
  Entity/            ArtistProfile, Album, Track, Video, Concert, BookingRequest, NewsletterSubscriber
  Enum/              ReleaseType, VideoCategory, BookingStatus
  Repository/        requêtes (sortie mise en avant, concerts à venir, vidéos de l'accueil…)
  Controller/
    SiteController   /, /biographie, /musique, /musique/{slug}
    FormController   POST /invitations, POST /newsletter
    Admin/           tableau de bord EasyAdmin, CRUD de chaque entité, connexion
  DataFixtures/      données de démonstration
templates/
  base.html.twig     menu + pied de page + newsletter
  home/              page d'accueil (reprise de la maquette)
  music/             discographie, fiche album (extraits audio, paroles)
  biography.html.twig
  emails/booking.html.twig   e-mail envoyé à l'équipe à chaque demande
  admin/dashboard.html.twig
public/
  css/site.css, js/site.js   parallaxe + lecteur d'extraits
```

## À savoir

- Le code PHP a été vérifié en syntaxe (PHP 8.3) mais n'a pas encore tourné dans un projet complet : prévoir un premier passage de test après installation.
- Les dates de concert s'affichent en français grâce à `twig/intl-extra`.
- Pour la production : HTTPS, sauvegarde de la base et du dossier `public/uploads`.
