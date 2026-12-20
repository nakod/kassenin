# Akpene Kassenin — site officiel

Site officiel de la chanteuse gospel **Akpene Kassenin**, qui chante en éwé (Togo).
Chaîne YouTube : [Kassenin Music](https://www.youtube.com/@KasseninMusic). Album : *Yesu Lɔ mi* (2024).

## Contenu du dépôt

| Dossier | Contenu |
|---|---|
| `docs/template/` | **Maquette du site** : pages HTML statiques qui s'ouvrent directement dans un navigateur. |
| `docs/site-artiste-gospel/` | Proposition de départ, tirée de `site-artiste-gospel.zip` : première maquette, back-end Symfony + EasyAdmin, notes d'architecture et sites de référence. |
| `docs/site-artiste-gospel.zip` | Archive d'origine. |

## Voir la maquette

Ouvrir `docs/template/index.html` dans un navigateur, ou passer par WAMP :
`http://localhost/kassenin-repo/docs/template/`

| Page | Fichier |
|---|---|
| Accueil | `index.html` |
| Musique et vidéos YouTube | `musique.html` |
| Biographie | `biographie.html` |
| Ministère et témoignages | `ministere.html` |
| Actualités | `actualites.html` |
| Contact et invitations | `contact.html` |
| Mentions légales, conditions d'utilisation, confidentialité | `mentions-legales.html` |

## Choix de design

- **Fond blanc** sur tout le site. Seule la couleur du **bandeau** change.
- Le bouton **« Couleur »**, en bas à droite, permet d'essayer plusieurs teintes de bandeau. Le choix est mémorisé d'une page à l'autre.
  - *Violet foncé* : teinte par défaut.
  - *Yesu Lɔ mi* : anthracite, halos orange et doré, repris de la miniature YouTube de l'album.
  - D'autres teintes, et une couleur libre.
- **Parallaxe** dans les bandeaux : halos, rayons de lumière et cercles qui défilent à des vitesses différentes. L'effet est plus doux sur mobile et coupé si le visiteur a demandé de réduire les animations.
- **Polices** reprises de tashacobbsleonard.com, chargées depuis Google Fonts :
  - *Source Sans 3* pour le texte ;
  - *Roboto* pour les titres ;
  - *Vollkorn* pour le menu, le logo et les citations.
- **Inspirations :**
  - [tashacobbsleonard.com](https://www.tashacobbsleonard.com/) : sorties mises en avant, grille de vidéos, biographie ;
  - [cecewinans.com](https://cecewinans.com/) : pages Ministère et Actualités ;
  - [emexconseils.com](https://emexconseils.com/) : étapes numérotées et page légale séparée.
- **Responsive** : menu mobile (☰), grilles qui passent sur 2 puis 1 colonne. Vérifié en 1440 px et en 390 px.

## Structure de la maquette

```
docs/template/
  index.html, musique.html, biographie.html, ministere.html,
  actualites.html, contact.html        pages générées par outils/build_pages.py
  mentions-legales.html                page écrite à la main
  assets/css/site.css                  style commun à toutes les pages
  assets/js/site.js                    script commun : couleur du bandeau, parallaxe, menu mobile,
                                       filtres, vidéos YouTube lues sur place, formulaires de démonstration
  outils/build_pages.py                génère les 6 pages, avec le même menu et le même pied de page
```

### Modifier les pages

Les 6 pages générées partagent le même en-tête et le même pied de page. Pour les modifier, changer `outils/build_pages.py` puis régénérer :

```bash
cd docs/template
python outils/build_pages.py .
```

Une modification faite directement dans ces 6 fichiers HTML serait perdue à la prochaine génération. Le style et le script se modifient directement dans `assets/`.

### Vidéos YouTube

Chaque vidéo est un lien avec l'attribut `data-yt="<identifiant YouTube>"`. Au clic, la vidéo se lance dans la page, depuis youtube-nocookie.com. Pour ajouter une vidéo, ajouter son identifiant dans le dictionnaire `YT` du script de génération.

## Contenus à fournir

Les textes entre `[ … ]` et les zones grises sont provisoires. Il manque encore :

- la biographie courte et longue, les grandes étapes du parcours, l'origine exacte ;
- les 3 titres de l'album *Yesu Lɔ mi* qui ne sont pas publics sur YouTube, et les liens Spotify, Apple Music, Deezer et Boomplay ;
- les photos : bandeau, portrait, galerie, pochette ;
- les chiffres clés réels ;
- les contacts (booking, management, presse, WhatsApp) et les réseaux sociaux ;
- les informations légales : nom légal, adresse, RCCM, IFU, hébergeur ;
- les témoignages, avec accord de publication, et les actualités.

## Limites de la maquette

- Les formulaires (invitation, témoignage, contact, newsletter) n'envoient rien. Ils affichent seulement un message de remerciement.
- La suite prévue est de reprendre ces pages dans le back-end Symfony (`docs/site-artiste-gospel/backend/`), pour que les contenus se gèrent depuis un espace d'administration.
