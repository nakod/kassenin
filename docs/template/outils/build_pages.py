# Génère les pages statiques de la maquette Akpene Kassenin (en-tête et pied de page communs).
# Usage : python outils/build_pages.py .   (depuis docs/template) — régénère les 6 pages HTML.
import sys, pathlib

OUT = pathlib.Path(sys.argv[1])

FONTS = ('<link rel="preconnect" href="https://fonts.googleapis.com">\n'
         '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>\n'
         '<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,700'
         '&family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400'
         '&family=Vollkorn:ital,wght@0,600;0,900;1,500&display=swap" rel="stylesheet">')

MENU = [('musique.html', 'Musique'), ('biographie.html', 'Biographie'), ('ministere.html', 'Ministère'),
        ('actualites.html', 'Actualités'), ('contact.html', 'Contact')]

def head(title, desc):
    return f'''<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{title}</title>
<meta name="description" content="{desc}">
<meta property="og:title" content="{title}">
<meta property="og:description" content="{desc}">
{FONTS}
<link rel="stylesheet" href="assets/css/site.css">
<script>try{{var r=document.documentElement.style,t=JSON.parse(localStorage.getItem('banner-theme')||'null');if(t){{r.setProperty('--banner',t[0]);r.setProperty('--glow',t[1]);r.setProperty('--gold',t[2])}}}}catch(e){{}}</script>
</head>
<body>
'''

def nav(active):
    links = ''.join(f'<a href="{h}"{" aria-current=\"page\"" if h == active else ""}>{t}</a>' for h, t in MENU)
    return f'''
<!-- NAVIGATION -->
<header class="nav" id="nav">
  <div class="wrap">
    <a href="index.html" class="brand">Akpene Kassenin</a>
    <nav class="menu" id="menu" aria-label="Menu principal">{links}</nav>
    <a href="contact.html#invitation" class="btn btn-gold">Inviter l'artiste</a>
    <button class="burger" id="burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
  </div>
</header>
'''

SOCIAL = '''    <nav class="social" aria-label="Réseaux sociaux">
      <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/></svg></a>
      <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3c-2.8 0-4 1.8-4 4.3V11H7v4h3v6h4v-6h3l1-4h-4V8.6c0-.4.3-.6.6-.6z" fill="currentColor"/></svg></a>
      <a href="https://www.youtube.com/@KasseninMusic" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="4" fill="currentColor"/><path d="M10 9v6l5-3z" fill="var(--banner)"/></svg></a>
      <a href="#" aria-label="TikTok"><svg viewBox="0 0 24 24"><path d="M15 3c.3 2.4 1.8 4 4 4.2v3.4c-1.5 0-2.9-.5-4-1.3V15a6 6 0 1 1-6-6v3.4a2.6 2.6 0 1 0 2.6 2.6V3z" fill="currentColor"/></svg></a>
      <a href="#" aria-label="Spotify"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M7 9.5c3.5-1 7.5-.6 10 1M7.5 12.8c3-.8 6-.4 8.5.9M8 15.8c2.4-.6 4.6-.3 6.5.7" stroke="var(--banner)" stroke-width="1.6" fill="none" stroke-linecap="round"/></svg></a>
    </nav>'''

def footer():
    links = ''.join(f'<a href="{h}">{t}</a>' for h, t in MENU)
    return f'''
<!-- NEWSLETTER + PIED DE PAGE -->
<footer class="foot">
  <div class="wrap">
    <h2>Restez connecté</h2>
    <p>Nouveaux titres, actualités et moments de louange, par e-mail.</p>
    <form class="news" data-demo="Merci !"><input type="email" placeholder="Votre e-mail" aria-label="Votre e-mail" required><button class="btn btn-gold" type="submit">S'inscrire</button></form>
{SOCIAL}
    <nav class="foot-links" aria-label="Pages du site">{links}</nav>
    <p class="legal">© 2027 Akpene Kassenin · <a href="mentions-legales.html#mentions">Mentions légales</a> · <a href="mentions-legales.html#conditions">Conditions d'utilisation</a> · <a href="mentions-legales.html#confidentialite">Confidentialité</a></p>
  </div>
</footer>

<script src="assets/js/site.js"></script>
</body>
</html>
'''

def page_hero(eyebrow, title, lead, crumb):
    return f'''
<!-- BANDEAU DE PAGE EN PARALLAXE -->
<section class="page-hero" data-parallax>
  <div class="layer glow" data-speed="0.15"></div>
  <div class="layer rays" data-speed="0.35"></div>
  <div class="layer orb o1" data-speed="0.25"></div>
  <div class="layer orb o2" data-speed="0.5"></div>
  <div class="layer bokeh bk1" data-speed="0.4"></div>
  <div class="layer bokeh bk2" data-speed="0.2"></div>
  <div class="layer bokeh bk3" data-speed="0.6"></div>
  <div class="wrap" data-speed="-0.1">
    <div class="crumb"><a href="index.html">Accueil</a> / {crumb}</div>
    <span class="eyebrow">{eyebrow}</span>
    <h1 style="margin-top:14px">{title}</h1>
    <p>{lead}</p>
  </div>
</section>
'''

def band(text, ref):
    return f'''
<!-- BANDE PARALLAXE : VERSET -->
<section class="band" data-parallax>
  <div class="layer rays" data-speed="0.3"></div>
  <div class="layer mark" data-speed="0.5">“</div>
  <div class="layer bokeh bk1" data-speed="0.35"></div>
  <div class="layer bokeh bk2" data-speed="0.15"></div>
  <blockquote class="reveal">
    <p>« {text} »</p>
    <footer>{ref}</footer>
  </blockquote>
</section>
'''

CHANNEL = 'https://www.youtube.com/@KasseninMusic'
PLAYLIST = 'https://www.youtube.com/playlist?list=PLjH3cDJgIhIBA_5d6JEJwJ2CfJZOSM4D3'
YT = {  # vidéos de la chaîne Kassenin Music
  'lyrics':  ('NHea7mIcp6U', 'Yesu Lɔ Mí (Jésus nous aime) — Lyrics Video'),
  'nuwowo':  ('36DnTafL_bo', 'Nuwɔwɔ-Yeye (Nouvelle créature) — Lyrics Video'),
  'audio':   ('dqS-_dCvhL8', 'Yesu Lɔ Mí — Audio'),
}

def ytvideo(key, cat='clip', big=False, flag=None):
    vid, title = YT[key]
    cls = 'video big reveal' if big else 'video reveal'
    f = f'<span class="flag">{flag}</span>' if flag else ''
    return (f'      <a href="https://www.youtube.com/watch?v={vid}" class="{cls}" data-cat="{cat}" data-yt="{vid}">{f}'
            f'<div class="ph" style="background:#000 url(https://i.ytimg.com/vi/{vid}/hqdefault.jpg) center/cover">'
            f'<span class="pbtn">▶</span></div><b>{title}</b></a>')

PLAY = ('<svg class="i-play" width="13" height="13" viewBox="0 0 14 14"><path d="M3 1.5v11l9-5.5z" fill="currentColor"/></svg>'
        '<svg class="i-pause" width="13" height="13" viewBox="0 0 14 14"><rect x="2" y="1" width="3.5" height="12" fill="currentColor"/><rect x="8.5" y="1" width="3.5" height="12" fill="currentColor"/></svg>')

def tracks(items):
    return '\n'.join(f'          <div class="track"><span class="n">{i+1:02d}</span><span class="t">{t}</span><span class="d">{d}</span>'
                     f'<button class="play" type="button" aria-label="Écouter {t}" aria-pressed="false">{PLAY}</button></div>'
                     for i, (t, d) in enumerate(items))

TRACKS = [('Yesu Lɔ Mí (Jésus nous aime)', '4:11'), ('Nuwɔwɔ-Yeye (Nouvelle créature)', '3:55'), ('[Titre 3]', '3:47'), ('[Titre 4]', '6:20'), ('[Titre 5]', '4:55')]

def album(cat, title, kind, links):
    l = ''.join(f'<a href="{PLAYLIST if x == 'YouTube' else '#'}"{' target="_blank" rel="noopener"' if x == 'YouTube' else ''}>{x}</a>' for x in links)
    return (f'      <article class="album reveal" data-cat="{cat}"><div class="ph">Pochette</div><h3>{title}</h3>'
            f'<span class="yr">{kind} · [Année]</span><div class="links">{l}</div></article>')

def video(cat, label, title, big=False, flag=None):
    cls = 'video big reveal' if big else 'video reveal'
    f = f'<span class="flag">{flag}</span>' if flag else ''
    return (f'      <a href="#" class="{cls}" data-cat="{cat}" data-yt="[ID YouTube]">{f}<div class="ph">{label}'
            f'<span class="pbtn">▶</span></div><b>{title}</b></a>')

def post(cat, catlabel, title, excerpt, featured=False):
    cls = 'post featured reveal' if featured else 'post reveal'
    return (f'      <a href="#" class="{cls}" data-cat="{cat}"><div class="ph">Image de l\'article</div><div>'
            f'<span class="tag">{catlabel}</span><time>[JJ mois AAAA]</time><h3>{title}</h3><p>{excerpt}</p>'
            f'<span class="read">Lire la suite →</span></div></a>')

def testi(text, name, place):
    return (f'      <figure class="testi reveal" data-cat="ecrit"><blockquote>{text}</blockquote>'
            f'<figcaption class="who"><div class="ph">Photo</div><div><b>{name}</b><span>{place}</span></div></figcaption></figure>')

# ------------------------------------------------------------------ ACCUEIL
index = head('Akpene Kassenin — Site officiel', 'Site officiel d\'Akpene Kassenin : musique, vidéos, biographie, ministère et invitations.') + nav('') + f'''
<!-- BANDEAU EN PARALLAXE -->
<section class="hero" id="accueil" data-parallax>
  <div class="layer glow" data-speed="0.15"></div>
  <div class="layer rays" data-speed="0.35"></div>
  <div class="layer orb o1" data-speed="0.25"></div>
  <div class="layer orb o2" data-speed="0.5"></div>
  <div class="layer orb o3" data-speed="0.7"></div>
  <div class="layer bokeh bk1" data-speed="0.4"></div>
  <div class="layer bokeh bk2" data-speed="0.2"></div>
  <div class="layer bokeh bk3" data-speed="0.6"></div>

  <div class="wrap hero-grid">
    <div data-speed="-0.12">
      <span class="eyebrow">Album · disponible</span>
      <h1>Yesu <em>Lɔ mi</em></h1>
      <p>« Jésus nous aime » — [une phrase sur le message de l'album, une invitation à la louange et à l'espérance.]</p>
      <div class="cta">
        <a href="{PLAYLIST}" target="_blank" rel="noopener" class="btn btn-gold">▶ Écouter l'album</a>
        <a href="musique.html#youtube" class="btn btn-ghost">Voir les vidéos</a>
      </div>
      <div class="tags"><span>Spotify</span><span>Apple Music</span><span>YouTube</span><span>Deezer</span><span>Boomplay</span><span>Audiomack</span></div>
    </div>
    <div class="ph portrait" data-speed="0.18">Photo de l'artiste<br>(détourée ou plein cadre)</div>
  </div>
  <div class="scroll-hint">Défiler ↓</div>
</section>

<!-- CHIFFRES CLÉS -->
<div class="wrap stats">
  <div class="stats-card reveal">
    <div class="stat"><b data-count="5">0</b><span>Albums &amp; singles</span></div>
    <div class="stat"><b data-count="12" data-suffix=" ans">0</b><span>De ministère</span></div>
    <div class="stat"><b data-count="150" data-suffix="+">0</b><span>Églises visitées</span></div>
    <div class="stat"><b data-count="10" data-suffix=" k+">0</b><span>Vues sur YouTube</span></div>
  </div>
</div>

<!-- DERNIÈRE SORTIE -->
<section class="block" id="musique">
  <div class="wrap">
    <div class="head reveal">
      <div><span class="eyebrow">Musique</span><h2>Dernière sortie</h2></div>
      <a href="musique.html" class="more">Toute la musique →</a>
    </div>
    <div class="release">
      <div class="ph cover reveal">Pochette de l'album</div>
      <div class="reveal">
        <h3>Yesu Lɔ mi</h3>
        <p class="meta">Album · Akpene Kassenin · 2024 · chanté en éwé</p>
        <div class="tracks">
{tracks(TRACKS)}
        </div>
        <div class="cta" style="margin-top:28px">
          <a href="{PLAYLIST}" target="_blank" rel="noopener" class="btn btn-dark">▶ Écouter sur YouTube</a>
          <a href="#" class="btn btn-line">[Spotify]</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BIOGRAPHIE (extrait) -->
<section class="block bio" id="bio">
  <div class="wrap">
    <div class="bio-grid">
      <div class="bio-photo reveal">
        <div class="ph">Portrait</div>
        <div class="badge">« [Courte citation de l'artiste] »</div>
      </div>
      <div class="reveal">
        <span class="eyebrow">Biographie</span>
        <h2>[Une voix, une mission]</h2>
        <p>[Biographie courte, 3 à 4 phrases : origines, appel à la louange, parcours musical, ce que sa musique veut transmettre.]</p>
        <p>[Deuxième paragraphe : moments clés, collaborations, églises et conventions marquantes.]</p>
        <div class="facts">
          <div><small>Origine</small><strong>[Ville], Togo</strong></div>
          <div><small>Débuts</small><strong>[Année]</strong></div>
          <div><small>Langue de chant</small><strong>Éwé</strong></div>
        </div>
        <p><a href="biographie.html" class="more">Lire la biographie complète →</a></p>
      </div>
    </div>
  </div>
</section>
{band("[Verset ou citation qui résume la mission de l'artiste]", "[Référence biblique]")}
<!-- DISCOGRAPHIE -->
<section class="block" id="discographie">
  <div class="wrap">
    <div class="head reveal">
      <div><span class="eyebrow">Discographie</span><h2>Albums &amp; singles</h2></div>
      <a href="musique.html#discographie" class="more">Toute la discographie →</a>
    </div>
    <div class="grid4">
{album('album', 'Yesu Lɔ mi', 'Album', ['YouTube', 'Spotify', 'Apple Music', 'Deezer']).replace('[Année]', '2024')}
{album('single', '[Single]', 'Single', ['Spotify', 'Apple Music', 'YouTube Music', 'Boomplay'])}
{album('live', '[Album live]', 'Live', ['Spotify', 'Apple Music', 'YouTube Music', 'Audiomack'])}
{album('album', '[Premier album]', 'Album', ['Spotify', 'Apple Music', 'Deezer'])}
    </div>
  </div>
</section>

<!-- VIDÉOS -->
<section class="block videos" id="videos">
  <div class="wrap">
    <div class="head reveal">
      <div><span class="eyebrow">YouTube</span><h2>Les vidéos</h2></div>
      <a href="{CHANNEL}" target="_blank" rel="noopener" class="more">La chaîne YouTube →</a>
    </div>
    <div class="vgrid three">
{ytvideo('lyrics', 'lyrics', big=True, flag='À la une')}
{ytvideo('nuwowo')}
{ytvideo('audio', 'audio')}
    </div>
  </div>
</section>

<!-- ACTUALITÉS -->
<section class="block" id="actualites">
  <div class="wrap">
    <div class="head reveal">
      <div><span class="eyebrow">Actualités</span><h2>Les dernières nouvelles</h2></div>
      <a href="actualites.html" class="more">Toutes les actualités →</a>
    </div>
    <div class="news-grid">
{post('sorties', 'Sortie', '[Titre de l\'actualité]', '[Deux lignes de résumé : nouvelle chanson, clip, collaboration…]')}
{post('ministere', 'Ministère', '[Titre de l\'actualité]', '[Deux lignes de résumé : culte, convention, visite d\'église…]')}
{post('medias', 'Médias', '[Titre de l\'actualité]', '[Deux lignes de résumé : interview radio, télé, podcast…]')}
    </div>
  </div>
</section>

<!-- TÉMOIGNAGES -->
<section class="block bio" id="temoignages">
  <div class="wrap">
    <div class="head reveal">
      <div><span class="eyebrow">Témoignages</span><h2>Ce que Dieu fait à travers la louange</h2></div>
      <a href="ministere.html#temoignages" class="more">Tous les témoignages →</a>
    </div>
    <div class="testis">
{testi('[Témoignage d\'une personne touchée par un chant ou un culte, en deux ou trois phrases.]', '[Prénom N.]', '[Ville, pays]')}
{testi('[Témoignage : guérison, réconciliation, encouragement reçu pendant un moment de louange.]', '[Prénom N.]', '[Ville, pays]')}
{testi('[Témoignage d\'un pasteur ou d\'une église qui a reçu Akpene Kassenin.]', '[Pasteur Prénom N.]', '[Église, ville]')}
    </div>
  </div>
</section>

<!-- COMMENT INVITER -->
<section class="block" id="demarche">
  <div class="wrap">
    <div class="head reveal">
      <div><span class="eyebrow">Invitations</span><h2>Inviter Akpene Kassenin</h2><p class="lead">Églises, conventions, festivals, organisateurs : une démarche simple en quatre étapes.</p></div>
      <a href="contact.html#invitation" class="btn btn-dark">Faire une demande →</a>
    </div>
    <div class="steps">
      <div class="step reveal"><h3>Votre demande</h3><p>Remplissez le formulaire : type d'événement, date, ville et public attendu.</p></div>
      <div class="step reveal"><h3>Échange</h3><p>L'équipe vous contacte pour préciser le programme et les besoins techniques.</p></div>
      <div class="step reveal"><h3>Confirmation</h3><p>Validation des conditions, de la logistique et de la fiche technique.</p></div>
      <div class="step reveal"><h3>Le jour J</h3><p>Louange, adoration et partage avec votre assemblée.</p></div>
    </div>
  </div>
</section>
''' + footer()

# ------------------------------------------------------------------ BIOGRAPHIE
bio = head('Biographie — Akpene Kassenin', "L'histoire d'Akpene Kassenin : ses origines, son appel, son parcours et son ministère.") + nav('biographie.html') + \
  page_hero('Biographie', 'L\'histoire d\'<em>Akpene Kassenin</em>', "[Une phrase qui résume qui elle est : une voix, un appel, une mission.]", 'Biographie') + f'''
<!-- CHIFFRES -->
<div class="wrap stats">
  <div class="stats-card reveal">
    <div class="stat"><b data-count="5">0</b><span>Albums &amp; singles</span></div>
    <div class="stat"><b data-count="12" data-suffix=" ans">0</b><span>De ministère</span></div>
    <div class="stat"><b data-count="150" data-suffix="+">0</b><span>Églises visitées</span></div>
    <div class="stat"><b data-count="10" data-suffix=" k+">0</b><span>Vues sur YouTube</span></div>
  </div>
</div>

<!-- RÉCIT EN CHAPITRES -->
<section class="block">
  <div class="wrap">
    <div class="chapter reveal">
      <div class="ph">Photo d'enfance / des débuts</div>
      <div><span class="eyebrow">Les débuts</span><h2>[Titre du chapitre]</h2>
        <p>[Origines, famille, enfance à la chorale de l'église, premières expériences de chant.]</p>
        <p>[Ce qui l'a marquée, les personnes qui l'ont encouragée.]</p></div>
    </div>
    <div class="chapter reveal">
      <div class="ph">Photo en adoration</div>
      <div><span class="eyebrow">L'appel</span><h2>[Titre du chapitre]</h2>
        <p>[Le moment où elle a reçu l'appel à servir par la louange : rencontre, déclic, conviction.]</p>
        <p>[Premiers chants écrits, premiers cultes conduits.]</p></div>
    </div>
    <div class="chapter reveal">
      <div class="ph">Photo sur scène</div>
      <div><span class="eyebrow">Aujourd'hui</span><h2>[Titre du chapitre]</h2>
        <p>[Albums, collaborations, conventions et églises visitées, impact sur YouTube.]</p>
        <p>[Sa vision pour les années à venir.]</p></div>
    </div>
  </div>
</section>
{band("[Citation personnelle d'Akpene Kassenin sur sa mission]", "Akpene Kassenin")}
<!-- PARCOURS -->
<section class="block">
  <div class="wrap">
    <div class="head reveal" style="justify-content:center;text-align:center"><div><span class="eyebrow">Parcours</span><h2>Les grandes étapes</h2></div></div>
    <div class="timeline">
      <div class="tl reveal"><b>[Année]</b><h3>[Premiers pas dans la louange]</h3><p>[Une phrase de contexte.]</p></div>
      <div class="tl reveal"><b>[Année]</b><h3>[Premier single]</h3><p>[Une phrase de contexte.]</p></div>
      <div class="tl reveal"><b>[Année]</b><h3>[Premier album]</h3><p>[Une phrase de contexte.]</p></div>
      <div class="tl reveal"><b>[Année]</b><h3>[Grande convention / collaboration]</h3><p>[Une phrase de contexte.]</p></div>
      <div class="tl reveal"><b>[Année]</b><h3>[Nouvel album]</h3><p>[Une phrase de contexte.]</p></div>
    </div>
  </div>
</section>

<!-- GALERIE -->
<section class="block bio">
  <div class="wrap">
    <div class="head reveal"><div><span class="eyebrow">Galerie</span><h2>En images</h2></div></div>
    <div class="gallery reveal">
      <div class="ph">Photo</div><div class="ph">Photo</div><div class="ph">Photo</div><div class="ph">Photo</div><div class="ph">Photo</div>
    </div>
  </div>
</section>

<!-- APPEL À L'ACTION -->
<section class="block">
  <div class="wrap split">
    <div class="reveal"><span class="eyebrow">Presse &amp; invitations</span><h2>Vous organisez un événement ?</h2>
      <p class="lead">Téléchargez le kit presse (biographie, photos HD, fiche technique) ou envoyez directement une demande d'invitation.</p>
      <div class="cta" style="margin-top:28px"><a href="contact.html#invitation" class="btn btn-dark">Inviter Akpene Kassenin</a><a href="#" class="btn btn-line">Kit presse (PDF)</a></div></div>
    <div class="ph reveal">Photo</div>
  </div>
</section>
''' + footer()

# ------------------------------------------------------------------ MUSIQUE
musique = head('Musique — Akpene Kassenin', 'Albums, singles et vidéos YouTube d\'Akpene Kassenin.') + nav('musique.html') + \
  page_hero('Musique', 'Musique &amp; <em>vidéos</em>', "Écoutez l'album <em>Yesu Lɔ mi</em> et retrouvez les vidéos de la chaîne Kassenin Music.", 'Musique') + f'''
<!-- DERNIÈRE SORTIE -->
<section class="block">
  <div class="wrap">
    <div class="release">
      <div class="ph cover reveal">Pochette de l'album</div>
      <div class="reveal">
        <span class="eyebrow">Dernière sortie</span>
        <h3 style="margin-top:12px">Yesu Lɔ mi</h3>
        <p class="meta">Album · Akpene Kassenin · 2024 · chanté en éwé</p>
        <div class="tracks">
{tracks(TRACKS)}
        </div>
        <div class="cta" style="margin-top:28px">
          <a href="{PLAYLIST}" target="_blank" rel="noopener" class="btn btn-dark">▶ Écouter sur YouTube</a>
          <a href="https://www.youtube.com/watch?v=NHea7mIcp6U" target="_blank" rel="noopener" class="btn btn-line">Paroles (vidéo lyrics)</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- DISCOGRAPHIE -->
<section class="block bio" id="discographie">
  <div class="wrap">
    <div class="head reveal"><div><span class="eyebrow">Discographie</span><h2>Albums &amp; singles</h2></div></div>
    <div class="filters" data-target="#disco">
      <button type="button" data-f="all" aria-pressed="true">Tout</button><button type="button" data-f="album" aria-pressed="false">Albums</button><button type="button" data-f="single" aria-pressed="false">Singles</button><button type="button" data-f="live" aria-pressed="false">Live</button>
    </div>
    <div class="grid4" id="disco">
{album('album', 'Yesu Lɔ mi', 'Album', ['YouTube', 'Spotify', 'Apple Music', 'Deezer', 'Boomplay']).replace('[Année]', '2024')}
{album('single', '[Single]', 'Single', ['Spotify', 'Apple Music', 'YouTube Music', 'Audiomack'])}
{album('live', '[Album live]', 'Live', ['Spotify', 'Apple Music', 'YouTube Music'])}
{album('single', '[Single]', 'Single', ['Spotify', 'YouTube Music', 'Boomplay'])}
{album('album', '[Album précédent]', 'Album', ['Spotify', 'Apple Music', 'Deezer'])}
{album('single', '[Single]', 'Single', ['Spotify', 'Apple Music', 'Audiomack'])}
{album('live', '[Session acoustique]', 'Live', ['Spotify', 'YouTube Music'])}
{album('album', '[Premier album]', 'Album', ['Spotify', 'Apple Music', 'Deezer'])}
    </div>
  </div>
</section>

<!-- YOUTUBE -->
<section class="block" id="youtube">
  <div class="wrap">
    <div class="head reveal"><div><span class="eyebrow">YouTube</span><h2>Les vidéos</h2><p class="lead">Cliquez sur une vidéo pour la lancer ici même.</p></div></div>
    <div class="vgrid three" id="vids">
{ytvideo('lyrics', 'lyrics', big=True, flag='À la une')}
{ytvideo('nuwowo')}
{ytvideo('audio', 'audio')}
    </div>
    <div class="yt-cta reveal">
      <div><b>Kassenin Music sur YouTube</b><p>Abonnez-vous pour ne manquer aucune nouvelle vidéo. · <a href="{PLAYLIST}" target="_blank" rel="noopener">Écouter l'album en playlist</a></p></div>
      <a href="{CHANNEL}?sub_confirmation=1" target="_blank" rel="noopener" class="btn btn-yt">▶ S'abonner à la chaîne</a>
    </div>
  </div>
</section>
''' + footer()

# ------------------------------------------------------------------ MINISTÈRE & TÉMOIGNAGES
ministere = head('Ministère & témoignages — Akpene Kassenin', 'Le ministère d\'Akpene Kassenin : vision, engagements et témoignages.') + nav('ministere.html') + \
  page_hero('Ministère', 'Ministère &amp; <em>témoignages</em>', "[La vision du ministère en une phrase : amener les cœurs à l'adoration.]", 'Ministère') + f'''
<!-- VISION -->
<section class="block">
  <div class="wrap split">
    <div class="ph reveal">Photo en adoration</div>
    <div class="reveal">
      <span class="eyebrow">Vision</span><h2>[Titre de la vision]</h2>
      <p>[Paragraphe sur la vision : pourquoi ce ministère existe, ce qu'il veut voir changer dans les vies.]</p>
      <p>[Paragraphe sur l'église locale, la communauté, les partenaires de prière.]</p>
    </div>
  </div>
</section>

<!-- ENGAGEMENTS -->
<section class="block bio">
  <div class="wrap">
    <div class="head reveal"><div><span class="eyebrow">Ce que nous portons</span><h2>Les axes du ministère</h2></div></div>
    <div class="pillars">
      <div class="pillar reveal"><i>♪</i><h3>Louange &amp; adoration</h3><p>[Conduire les assemblées dans la présence de Dieu.]</p></div>
      <div class="pillar reveal"><i>✦</i><h3>Évangélisation</h3><p>[Porter l'Évangile par le chant, dans les églises et au-delà.]</p></div>
      <div class="pillar reveal"><i>♡</i><h3>Intercession</h3><p>[Soirées de prière et d'intercession avec les églises.]</p></div>
      <div class="pillar reveal"><i>☆</i><h3>Relève</h3><p>[Former et encourager les jeunes chantres et musiciens.]</p></div>
    </div>
  </div>
</section>
{band("[Verset qui fonde le ministère]", "[Référence biblique]")}
<!-- TÉMOIGNAGES -->
<section class="block" id="temoignages">
  <div class="wrap">
    <div class="head reveal"><div><span class="eyebrow">Témoignages</span><h2>Ce que Dieu fait à travers la louange</h2></div></div>
    <div class="filters" data-target="#testis">
      <button type="button" data-f="all" aria-pressed="true">Tous</button><button type="button" data-f="ecrit" aria-pressed="false">Écrits</button><button type="button" data-f="temoignage" aria-pressed="false">En vidéo</button>
    </div>
    <div id="testis">
      <div class="testis">
{testi('[Témoignage d\'une personne touchée par un chant ou un culte, en deux ou trois phrases.]', '[Prénom N.]', '[Ville, pays]')}
{testi('[Témoignage : guérison, réconciliation, encouragement reçu pendant un moment de louange.]', '[Prénom N.]', '[Ville, pays]')}
{testi('[Témoignage d\'un pasteur ou d\'une église qui a reçu Akpene Kassenin.]', '[Pasteur Prénom N.]', '[Église, ville]')}
{testi('[Témoignage d\'une personne qui écoute les chants au quotidien.]', '[Prénom N.]', '[Ville, pays]')}
{testi('[Témoignage d\'un responsable de convention ou de festival.]', '[Prénom N.]', '[Organisation]')}
{testi('[Témoignage reçu par message ou en commentaire YouTube.]', '[Prénom N.]', '[Ville, pays]')}
      </div>
      <div class="vgrid three" style="margin-top:24px">
{video('temoignage', 'Témoignage vidéo', '[Prénom] raconte…')}
{video('temoignage', 'Témoignage vidéo', '[Prénom] raconte…')}
{video('temoignage', 'Témoignage vidéo', '[Prénom] raconte…')}
      </div>
    </div>
  </div>
</section>

<!-- PARTAGER UN TÉMOIGNAGE -->
<section class="block bio" id="partager">
  <div class="wrap invite">
    <div class="reveal">
      <span class="eyebrow">Partagez</span><h2>Votre témoignage</h2>
      <p class="lead">Un chant vous a touché, encouragé, relevé ? Racontez-le : votre histoire peut fortifier la foi d'autres personnes.</p>
      <div class="kit"><b>Vous préférez la vidéo ?</b><p>Envoyez une courte vidéo (1 à 2 minutes) par WhatsApp.</p><a href="#">[Numéro WhatsApp] →</a></div>
    </div>
    <form class="reveal" data-demo="Merci pour votre témoignage !">
      <label>Prénom et nom<input type="text" required></label>
      <label>Ville, pays<input type="text"></label>
      <label class="full">E-mail<input type="email" required></label>
      <label class="full">Votre témoignage<textarea rows="6" required></textarea></label>
      <label class="full check"><input type="checkbox"> J'accepte que mon témoignage soit publié sur le site (prénom et ville uniquement).</label>
      <button type="submit" class="btn btn-dark">Envoyer mon témoignage</button>
    </form>
  </div>
</section>
''' + footer()

# ------------------------------------------------------------------ ACTUALITÉS
actus = head('Actualités — Akpene Kassenin', 'Sorties, ministère, médias : toute l\'actualité d\'Akpene Kassenin.') + nav('actualites.html') + \
  page_hero('Actualités', 'Les <em>actualités</em>', 'Nouvelles sorties, moments de ministère, passages dans les médias.', 'Actualités') + f'''
<section class="block">
  <div class="wrap">
    <div id="posts">
{post('sorties', 'Sortie', '[Titre de l\'actualité à la une]', '[Résumé de trois ou quatre lignes : la grande nouvelle du moment, avec ce qu\'il faut retenir et où écouter ou voir.]', featured=True)}
    </div>
    <div class="filters" data-target="#posts">
      <button type="button" data-f="all" aria-pressed="true">Toutes</button><button type="button" data-f="sorties" aria-pressed="false">Sorties</button><button type="button" data-f="ministere" aria-pressed="false">Ministère</button><button type="button" data-f="medias" aria-pressed="false">Médias</button><button type="button" data-f="evenements" aria-pressed="false">Événements</button>
    </div>
    <div class="news-grid" id="posts-grid">
{post('sorties', 'Sortie', '[Nouveau clip disponible sur YouTube]', '[Deux lignes de résumé.]')}
{post('ministere', 'Ministère', '[Culte de louange à …]', '[Deux lignes de résumé.]')}
{post('medias', 'Médias', '[Interview sur …]', '[Deux lignes de résumé.]')}
{post('evenements', 'Événement', '[Convention de …]', '[Deux lignes de résumé.]')}
{post('sorties', 'Sortie', '[Nouveau single]', '[Deux lignes de résumé.]')}
{post('medias', 'Médias', '[Passage à la télévision]', '[Deux lignes de résumé.]')}
    </div>
    <nav class="pager" aria-label="Pages"><a href="#" aria-current="page">1</a><a href="#">2</a><a href="#">3</a><a href="#" aria-label="Page suivante">→</a></nav>
  </div>
</section>
''' + footer()
# le filtre agit sur la grille (l'article à la une reste visible)
actus = actus.replace('data-target="#posts"', 'data-target="#posts-grid"')

# ------------------------------------------------------------------ CONTACT
contact = head('Contact — Akpene Kassenin', 'Contacter Akpene Kassenin : invitations, presse et informations.') + nav('contact.html') + \
  page_hero('Contact', 'Contact &amp; <em>invitations</em>', "Une invitation, une interview, une question ? L'équipe vous répond.", 'Contact') + f'''
<!-- CONTACTS -->
<section class="block">
  <div class="wrap">
    <div class="cards3">
      <div class="ccard reveal"><i>✉</i><h3>Invitations &amp; booking</h3><p>Églises, conventions, festivals, événements.</p><a href="#">[e-mail booking]</a><a href="#">[Téléphone]</a><a href="#" class="wa">WhatsApp</a></div>
      <div class="ccard reveal"><i>☎</i><h3>Management</h3><p>Partenariats, collaborations, projets.</p><a href="#">[e-mail management]</a><a href="#">[Téléphone]</a></div>
      <div class="ccard reveal"><i>✎</i><h3>Presse &amp; médias</h3><p>Interviews, émissions, kit presse.</p><a href="#">[e-mail presse]</a><a href="#">Télécharger le kit presse (PDF)</a></div>
    </div>
  </div>
</section>

<!-- FORMULAIRE D'INVITATION -->
<section class="block bio" id="invitation">
  <div class="wrap invite">
    <div class="reveal">
      <span class="eyebrow">Invitations</span><h2>Inviter Akpene Kassenin</h2>
      <p class="lead">Remplissez ce formulaire : l'équipe vous répond sous 72 h pour préciser le programme et les besoins techniques.</p>
      <div class="kit"><b>Kit presse</b><p>Biographie, photos HD, logo et fiche technique.</p><a href="#">Télécharger le kit (PDF) →</a></div>
    </div>
    <form class="reveal" data-demo="Demande envoyée, merci !">
      <label>Nom<input type="text" required></label>
      <label>Église / organisation<input type="text"></label>
      <label>E-mail<input type="email" required></label>
      <label>Téléphone / WhatsApp<input type="tel"></label>
      <label>Type d'événement<select><option>Culte / célébration</option><option>Convention / séminaire</option><option>Concert de louange</option><option>Festival</option><option>Mariage / cérémonie</option><option>Autre</option></select></label>
      <label>Date et ville<input type="text"></label>
      <label class="full">Message<textarea rows="4"></textarea></label>
      <button type="submit" class="btn btn-dark">Envoyer la demande</button>
    </form>
  </div>
</section>

<!-- MESSAGE GÉNÉRAL -->
<section class="block" id="message">
  <div class="wrap invite">
    <div class="reveal">
      <span class="eyebrow">Écrire</span><h2>Un autre message ?</h2>
      <p class="lead">Une question, un mot d'encouragement, une demande presse : écrivez-nous.</p>
      <p style="margin-top:24px;color:var(--muted)">[Ville, pays]</p>
    </div>
    <form class="reveal" data-demo="Message envoyé, merci !">
      <label>Nom<input type="text" required></label>
      <label>E-mail<input type="email" required></label>
      <label class="full">Objet<select><option>Question générale</option><option>Presse / médias</option><option>Partenariat</option><option>Autre</option></select></label>
      <label class="full">Message<textarea rows="5" required></textarea></label>
      <button type="submit" class="btn btn-dark">Envoyer</button>
    </form>
  </div>
</section>
''' + footer()

for name, html in [('index.html', index), ('biographie.html', bio), ('musique.html', musique),
                   ('ministere.html', ministere), ('actualites.html', actus), ('contact.html', contact)]:
    (OUT / name).write_text(html, encoding='utf-8')
    print(name, len(html))
