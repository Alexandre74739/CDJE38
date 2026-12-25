# CDJE38 : site du Comité Départemental du Jeu d'Échecs de l'Isère

Refonte de l'ancien blog Blogger (cd-isere-echecs.blogspot.com) en un site qui centralise l'information échiquéenne du département. Réalisé par Fablioo (Alexandre-Philippe Perez).

Ce fichier sert de référence pour l'identité visuelle et les règles du projet. Respecte-le pour toute page, tout composant et tout style.

## Le projet en bref

- Public : joueurs, parents, écoles et clubs de l'Isère.
- Trois rôles :
  - **Administrateur** (3 personnes du comité) : gère tout le site, les documents, le palmarès, les clubs et les comptes des présidents.
  - **Président de club** (un compte par club) : modifie la fiche de son club et publie ses annonces et événements, sans validation. Chaque publication envoie une notification à cdjeisere@gmail.com.
  - **Visiteur** : consulte et utilise le formulaire de contact.
- Les contenus appartiennent au **club**, pas au compte : un nouveau président retrouve l'historique de son prédécesseur.
- Rubriques : Accueil, Actualités, Agenda, Clubs, Compétitions (palmarès, circuit rapides jeunes, règlements), Le comité (présentation, documents, contact).
- Une annonce de tournoi est saisie une seule fois et apparaît dans les actualités, l'agenda et la fiche du club. Champs : titre, club, dates, lieu, cadence (classique, rapide, blitz), homologation (non homologué, Elo FFE, FIDE), licence requise (A, B, aucune), affiche, PDF, lien d'inscription, informations. Appariements et résultats s'ajoutent après coup.
- Fiche club : adresse, horaires, contact, carte (OpenStreetMap), bouton vers le site du club, prochains événements.
- Utilisateurs bénévoles et non techniques : l'administration doit rester simple.
- Le comité doit être autonome à 100 % : code propre, documenté, reprenable par un autre développeur.

## Stack

WordPress avec un thème sur mesure, et les fonctionnalités métier (clubs, événements, rôles) dans une extension séparée `cdje38-core`, pour que les données survivent à un changement de thème. Hébergement mutualisé Ionos (8 à 10 € par mois).

## Contraintes RGPD

- Aucun cookie tiers, aucun outil de statistiques, donc pas de bandeau de consentement.
- Polices **hébergées sur le serveur** (pas d'appel à Google Fonts).
- Carte via OpenStreetMap, sans clé ni traceur.
- Formulaire de contact : nom, e-mail, objet, message. Rien de plus.
- Pas de commentaires sous les articles.

## Couleurs

| Nom | Hex | Rôle |
| --- | --- | --- |
| Bleu royal | `#002654` | Couleur principale : titres, menu, boutons, pied de page, bandeau d'accueil |
| Bleu ciel | `#50A1CC` | Aplats, illustrations, survols, focus |
| Vercorin | `#EEF3F9` | Fonds de blocs, cartes, sections alternées |
| Charbon | `#1E1E1E` | Texte courant |
| Doré | `#FFC933` | Accent rare : badge, filet, élément mis en avant (jaune plus franc que le `#E2BC12` de la charte PDF, choisi le 25 décembre 2026 pour mieux contraster avec le bleu royal) |
| Blanc | `#FFFFFF` | Fond principal |

```css
:root {
  --royal-blue: #002654;
  --sky-blue: #50A1CC;
  --vercorin: #EEF3F9;
  --charcoal: #1E1E1E;
  --gold: #FFC933;
  --white: #FFFFFF;
  --watermark: #1D4C86;
}
```

### Contrastes (WCAG AA)

Autorisé pour du texte :
- royal sur blanc (14.9), royal sur vercorin (13.4)
- charbon sur blanc (16.7), charbon sur vercorin (14.9)
- blanc sur royal (14.9)
- doré sur royal (9.7), royal sur doré (9.7)
- royal sur ciel (5.2), charbon sur ciel (5.8)

Interdit pour du texte :
- ciel sur blanc (2.9), blanc sur ciel (2.9)
- doré sur blanc (1.5), blanc sur doré (1.5)

Le bleu ciel et le doré sont des couleurs de décor. Un lien dans un paragraphe est en bleu royal, souligné.

## Typographie

Deux polices seulement, auto-hébergées en woff2 (`@fontsource/rammetto-one`, `@fontsource/figtree`), jamais chargées depuis Google. Pas de troisième police.

| Rôle | Police | Graisse | Site | Interligne |
| --- | --- | --- | --- | --- |
| Grand titre (H1) | Rammetto One | 400 (déjà très grasse) | 40 px (28 px mobile) | 1.1 |
| Titre de section (H2) | Rammetto One | 400 | 24 px | 1.2 |
| Intertitre, titre de carte (H3) | Figtree | 700 | 20 px | 1.3 |
| Texte courant | Figtree | 400 | 16 px | 1.6 |
| Bouton, menu | Figtree | 600 | 15 px | 1 |
| Étiquette, date | Figtree | 700, capitales, `letter-spacing: .12em` | 12 px | 1.3 |

- Rammetto One est très large : titres courts (six ou sept mots maximum), jamais en capitales.
- Polices de secours : `"Rammetto One", "Arial Black", sans-serif` et `"Figtree", Arial, sans-serif`.
- Le nom complet sous le logo fait partie du dessin du logo : sa police n'est pas réutilisée ailleurs.

## Logos

Les logos sont dans la **médiathèque WordPress** (Médias), pas dans le code. Chaque version existe en charbon (`#1E1E1E`), noir et blanc, soit 12 fichiers SVG, plus l'icône du site en PNG. Ne jamais les modifier : pour une autre taille ou un PNG, exporter depuis le SVG.

| Version | Charbon | Noir | Blanc |
| --- | --- | --- | --- |
| Primaire, avec le nom complet sous le trait | `primaire.svg` | `primaire-noir.svg` | `primaire-blanc.svg` |
| Réduit horizontal | `horizontal.svg` | `horizontal-noir.svg` | `horizontal-blanc.svg` |
| Réduit empilé (CD / JE / 38) | `reduit.svg` | `reduit-noir.svg` | `reduit-blanc.svg` |
| Favicon (CD / JE) | `favicon.svg` | `favicon-noir.svg` | `favicon-blanc.svg` |

Charbon sur fond clair (blanc, vercorin, doré), noir pour une impression en une couleur, blanc sur fond foncé (bleu royal, bleu ciel, charbon). L'icône du site (`favicon-512.png`) est le favicon blanc sur tuile bleu ciel aux coins arrondis ; WordPress en tire les tailles 32, 180 et 192 px.

SVG en médiathèque : l'extension `cdje38-core` les réserve aux administrateurs et nettoie chaque fichier avec la bibliothèque enshrined/svg-sanitize (celle de l'extension Safe SVG) ; un SVG impossible à nettoyer est refusé.

Quel logo, à quel endroit du site :

| Endroit | Fichier | Réglage | Consigne |
| --- | --- | --- | --- |
| En-tête sur grand écran (1200 px et plus) | `primaire.svg` | Personnaliser > Identité du site > Logo | Sur la carte blanche de l'en-tête, à gauche, 240 px de large (taille minimale du primaire), lien vers l'accueil |
| En-tête sur mobile et tablette | `horizontal.svg` | Personnaliser > Identité du site > Logo de l'en-tête sur mobile | Sous 1200 px, 30 à 34 px de haut |
| Pied de page | `primaire-blanc.svg` | Personnaliser > Identité du site > Logo du pied de page | Sur fond bleu royal, 200 px de large |
| Favicon et icône d'application | `favicon-512.png` | Personnaliser > Identité du site > Icône du site | Favicon blanc sur tuile bleu ciel |
| Image de partage (Open Graph) | `reduit-blanc.svg` | À faire | Centré sur fond bleu royal, 1200 × 630 px |
| Page « Le comité », mentions légales | `primaire.svg` | Bloc Image de la page | En tête de la présentation |

Les pièces d'échecs sont découpées en creux dans les lettres : elles prennent la couleur du fond. Ne jamais poser le logo sur une photo chargée ou un motif.

Règles :
- Jamais étiré, pivoté, recoloré, ni avec ombre ou contour.
- Version claire sur fond foncé, version foncée sur fond clair.
- Espace libre autour du logo : au moins la hauteur du pion du D.
- Tailles minimales : primaire 240 px de large, horizontal 100 px, réduit empilé 48 px. En dessous de 240 px, passer au réduit horizontal.
- Toujours un `alt="CDJE38, Comité Départemental du Jeu d'Échecs de l'Isère"`.

## Médiathèque

La médiathèque WordPress est l'espace où l'équipe dépose ses fichiers pour les afficher sur le site. Elle n'est jamais versionnée (`wp-content/uploads/` dans `.gitignore`) et se sauvegarde avec le site.

| Rôle | Peut téléverser | Voit et modifie |
| --- | --- | --- |
| Administrateur | Tous les types, dont SVG | Tous les fichiers |
| Président de club | JPG, PNG, WebP, PDF, 10 Mo maximum | Les fichiers de son club, y compris ceux de son prédécesseur |

- Chaque fichier téléversé par un président est rattaché à son club (méta `_cdje_club_id`). Le filtrage couvre la grille, la vue liste et l'API REST.
- Dossiers : taxonomie « Dossiers » (`cdje_dossier`) sur les fichiers, gérée dans Médias > Dossiers. Un menu « Tous les dossiers » filtre la grille et la vue liste. L'affiche d'un événement se range seule dans « Affiches de tournois/<année> » quand elle devient image mise en avant. Dossiers de départ : Affiches de tournois, Règlements et annonces (par année), Identité visuelle, Photos.
- Les images de plus de 2560 px sont réduites par WordPress. Les affiches s'affichent avec la taille `cdje38-affiche` (800 × 1600 px, jamais recadrée).
- Les pages de fichier joint sont désactivées : un lien vers un média ouvre le fichier.

## Style d'interface

Inspiration : la planche du logo. Aplats de couleur francs, grands titres très gras, peu d'effets.

- Sections pleine largeur en aplats (royal, vercorin, blanc) plutôt que des cartes flottantes. Contenu centré dans une colonne de 1440 px (`--max-width`), marges latérales de 16 à 32 px.
- Rayons d'angle : 3 px pour les boutons, 2 px pour les badges, 4 px pour les cartes.
- Bordures : 1 px `#D5DDE8` pour les cartes, 2 px bleu royal pour le bouton secondaire.
- Boutons (`.bouton`) : bleu royal, doré (`.bouton--dore`, texte bleu royal) ou secondaire blanc bordé de bleu royal (`.bouton--secondaire`). Au survol, le bouton bleu royal passe en `#1D4C86` comme les onglets de l'en-tête, le doré s'éclaircit (mélange avec 30 % de blanc), le secondaire fonce sur fond vercorin.
- Ombres : aucune au repos, sauf la carte de l'en-tête et ses sous-menus (`0 10px 30px -12px rgb(0 38 84 / .28)`). Au survol d'une carte cliquable : `0 8px 24px -8px rgb(0 38 84 / .25)`.
- Filigrane : uniquement le **38** ou le **CD** du réduit empilé, recolorés en `#1D4C86`, agrandis et recadrés par un bord des grands aplats bleu royal, avec au moins une pièce entière lisible. Un seul par écran, jamais sous le texte. Fichiers recadrés : `fili-38.svg` (en médiathèque, réglage Personnaliser > Identité du site > Filigrane), `fili-cd.svg` (à créer).
- Filet doré (1 à 2 px) : rubrique active, en-tête des documents, signature e-mail. Seule décoration hors logo.
- Bouton principal : fond bleu royal, texte blanc, Figtree 600. Survol : fond bleu ciel, texte charbon.
- Bouton secondaire : fond blanc, contour 2 px bleu royal, texte bleu royal. Survol : fond bleu royal, texte blanc.
- Pas de badges de cadence ou de licence sur les cartes (demande du 25 décembre 2026) : ces informations s'écrivent en texte, sur la fiche et dans l'agenda.
- Aucun compte sur le site public : connexion, fiches, documents et réglages se gèrent dans l'administration de WordPress.
- En-tête (jamais collant) : posé en `position: absolute` au-dessus du contenu (décalé sous la barre d'administration quand on est connecté), pour que le bandeau d'accueil passe dessous ; `#contenu` réserve sa hauteur par la variable `--header-space` (à mettre à 0 sur une page avec bandeau). Aucun doré, aucun bouton d'action. Avec un écran tactile ou sous 1024 px : carte blanche aux coins de 4 px avec ombre légère, logo réduit horizontal et icône burger. À la souris dès 1024 px : en-tête bord à bord (sans marge ni coins), contenu aligné sur la largeur du site (`--header-start`). En haut, le logo (primaire à 240 px dès 1200 px) et, à droite, un damier de cases (bleu royal, `#1D4C86`, bleu ciel, vercorin) dont le bloc de citation s'aligne sur le bord droit du contenu et dont les cases, toutes colorées, remplissent l'espace jusqu'au bord de l'écran ; hauteur de la bande égale à six cases (`--checker-cell`), généré par `cdje38_damier_entete()`, sans animation ; un second damier (`cdje38_damier_entete_gauche()`), dense au bord de l'écran et clairsemé vers le logo, équilibre la gauche ; toutes les couleurs de la charte sauf le doré ; un bloc bleu royal aligné sur la grille y porte la citation « Le plus grand échec est de ne pas avoir le courage d'oser » (Figtree 600 en capitales blanches, « échec » et « oser » en Figtree 700 bleu ciel, apostrophe typographique), lue par les lecteurs d'écran grâce au `aria-label` du SVG. En bas, une barre bleu royal d'onglets pleine hauteur (Figtree 700 14 px en capitales espacées, angles droits) : survol sur `#1D4C86`, rubrique active en bleu royal sur bleu ciel, inchangée au survol. Au survol ou au clavier, l'onglet d'une rubrique à sous-pages prend le même survol que les autres et son sous-menu blanc (même composant, même largeur de 232 px pour toutes les rubriques) s'ouvre dans son prolongement, aligné à gauche ; il reste ouvert un court instant quand la souris le quitte et se referme avec Échap.
- Concept de l'en-tête, le damier : le damier de cases du haut et le tiroir du menu mobile (plein écran sous 560 px, 420 px de large au-dessus), qui se remplit case par case en damier bleu royal et `#1D4C86` depuis le coin du bouton, puis affiche les rubriques. Les sous-pages restent repliées et s'ouvrent avec le bouton « + » de leur rubrique ; celle de la page en cours est dépliée d'office. Les icônes remplacent un texte (menu, fermer, déplier), jamais à côté d'un texte.
- Animations : bibliothèque Motion (motion.dev), auto-hébergée dans `assets/js/vendor/motion/`. Courtes (moins de 0,3 s), coupées si le visiteur demande moins d'animations (`prefers-reduced-motion`).
- Bandeau d'accueil (groupe de blocs `bandeau` de la page « Accueil », logo par le bloc `cdje38/logo-anime`) : fond blanc, texte à gauche (H1, deux phrases, bouton principal « Voir les prochains tournois » et secondaire « Trouver un club »), favicon charbon à droite (au-dessus du texte sous 1024 px), choisi dans Personnaliser > Identité du site > Logo animé de l'accueil (`favicon.svg`) et inséré en SVG par `cdje38_logo_accueil()`. Fond en pixels de damier à peine visibles (`cdje38_damier_bandeau()`, mêmes teintes que l'en-tête, cases de 17 px comme l'en-tête, 11 px sous 1200 px, opacité 8 %), clairsemés et calés en bas à droite. Animation (`assets/js/bandeau-accueil.js`, accueil seulement, coupée avec `prefers-reduced-motion`) : le titre, les paragraphes et les boutons glissent depuis la gauche l'un après l'autre, le damier se pose rangée par rangée depuis le bas, les lettres du logo partent du centre, petites et invisibles, et rejoignent leur place en spirale, chacune avec son nombre de tours, son sens et sa durée. Le bandeau tient dans la hauteur de l'écran (`100svh`, en-tête compris) ; sous 768 px, le second paragraphe est masqué pour y tenir.
- Composant « affiche agrandie », valable sur toutes les pages : `cdje38_affiche_agrandissable()` (`inc/composants.php`) affiche une image de la médiathèque dans un lien marqué `data-agrandir-affiche` (vignettes de l'accueil, affiche de la fiche événement). Le script global `affiche-agrandie.js` ouvre l'image dans une fenêtre `dialog` sans changer d'adresse, pour ces liens comme pour toute image de contenu liée à son fichier (bloc Image avec lien vers le fichier média). Fond charbon flouté et désaturé, image centrée avec ombre, croix ronde charbon accrochée au coin haut droit de l'image (dans l'image sur mobile), dorée au survol. Fermeture par la croix, Échap ou un clic à côté de l'image ; le focus revient sur le lien. Sécurité : côté PHP, pièce jointe vérifiée comme image et adresse validée puis échappée ; côté navigateur, l'adresse n'est acceptée que si elle est de la même origine, en http(s), sous `/wp-content/uploads/` et en jpg, png, gif, webp ou avif ; l'image est posée par `src` uniquement, jamais par du HTML injecté. Ctrl ou Cmd + clic garde le comportement normal du navigateur ; sans JavaScript, le lien ouvre le fichier.
- Section « Prochains tournois » (bloc du thème `cdje38/prochains-tournois`, ancre `#prochains-tournois` visée par le bouton principal du bandeau), juste sous le bandeau : fond bleu royal, sans pixels ni frise, hauteur resserrée. H2 blanc, paragraphe vercorin et bouton Doré « Voir tout l'agenda de la saison » sont des blocs ordinaires modifiables ; dès 1024 px, H2 et paragraphe à gauche, bouton aligné à droite. Le client peut insérer ce bloc sur n'importe quelle page (Ajouter un bloc > Prochains tournois) : `page.php` affiche les blocs comme l'accueil, sections pleine largeur et contenu courant centré, et le script `vitrine.js` se charge avec le bloc. La liste vient de l'agenda (`cdje38_core_prochains_evenements()`) : 3 événements à venir par défaut (jusqu'à 6), types choisis dans les réglages. Composant « vitrine » (`cdje38_vitrine_evenements()` de `inc/tournois.php`) : une ligne compacte par événement, sans bouton d'inscription (il reste sur la fiche) : jour en Rammetto One et mois, type et compte à rebours doré, titre, date, ville et cadence, vignette de l'affiche (cadre pointillé « Affiche à venir » sinon) et flèche. Un clic sur la vignette ouvre l'affiche en grand (composant « affiche agrandie » ci-dessous) ; le reste de la ligne mène à la fiche. Survol : fond filigrane, affiche qui grossit légèrement dans son cadre, flèche dorée qui avance ; pas de filet sur le côté. H2 et paragraphe aux tailles du thème, comme la section Le comité. Arrivée dans l'écran : textes depuis la gauche, puis lignes qui montent l'une après l'autre ; rien de tout cela avec la réduction des animations.
- Agenda (`archive-cdje_evenement.php`, `/agenda/`, archive du type de contenu). Le H1 et le texte du haut viennent de la page « Agenda » (slug `agenda`, marquée « Page de l'agenda » dans Pages) et se modifient dans l'éditeur comme l'accueil ; sur les vues par type, le H1 de la page est remplacé par le titre du type. Le lien « Voir la page » mène à `/agenda/` et l'adresse propre de la page y redirige (même principe que la page des articles de WordPress). Sans cette page, des textes par défaut s'affichent. Pas de sous-menu dans l'en-tête (retirés à la demande du 25 décembre 2026). Chaque type a sa propre adresse, `/agenda/type/<slug>/`, avec son H1 et son titre de page ; un type inconnu renvoie une erreur 404, l'ancienne forme `?type_evenement=` redirige vers l'adresse propre. Haut de page en semi-hero vercorin, sans chiffres ni pixels, H1 à la taille du thème (28 px, 40 px dès 768 px) comme sur l’accueil, « en Isère » lié par des espaces insécables. Le panneau de recherche est centré sur la limite entre le vercorin et le blanc (bande dégradée moitié vercorin, moitié transparente, juste derrière lui). Les côtés de la zone blanche (à partir de cette limite) portent quelques pixels pâles. Puis un panneau blanc qui chevauche le bas du semi-hero : champ « Rechercher un tournoi ou une ville » (titre, texte, ville et lieu), menu « Saison » (saison en cours par défaut, saisons précédentes, « Toutes les saisons ») et choix du type présentés comme les boutons du site (secondaire, plein quand il est choisi). Dans une saison, les événements à venir viennent d'abord, du plus proche au plus lointain, puis ceux déjà joués, du plus récent au plus ancien (sans intertitre : l'année et les mois suffisent à marquer le changement). Groupement par année (Rammetto One, 32 px au plus, sous la taille du H1) puis par mois, 10 par page, pagination numérotée. Une recherche porte sur la saison choisie, avec un lien « Chercher dans toutes les saisons ». Adresses : `?recherche=`, `?saison=2025-2026` ou `?saison=toutes`, `/agenda/type/tournoi/`, `/page/2/`. Sans JavaScript, le formulaire s'envoie avec le bouton « Afficher ». Avec JavaScript (`assets/js/agenda.js`), les résultats se rechargent sans quitter la page : la saisie attend 350 ms de pause avant la requête (debounce), la requête précédente est annulée, l'adresse suit les filtres (bouton Retour du navigateur compris), le H1 suit le type, le nombre de résultats est annoncé aux lecteurs d'écran. Animations Motion à l’arrivée (le panneau de recherche n’en a pas, il est immédiatement utilisable) : textes du semi-hero qui glissent depuis la gauche, puis le compteur, les années, les mois et les cartes ; ils restent masqués jusqu’à leur tour, sans clignotement.
- Carte d'événement (`cdje38_carte_evenement()`, même composant sur l'accueil et l'agenda, une par ligne) : case de date bleu royal (vercorin si l'événement est passé), type en capitales et compte à rebours en pastille dorée (« Terminé » sur vercorin), titre lié à la fiche, « Quand », « Où » (ville puis salle), « Cadence » (et homologation). Dès 1024 px : date, contenu, colonne d'actions de 160 px (« S'inscrire » ou « Résultats », puis « Voir l'annonce ») alignée d'une carte à l'autre, vignette de l'affiche de 80 px. En dessous, les actions passent sous le contenu et la vignette est masquée. Toute la carte mène à la fiche ; survol : bordure royal, ombre et titre souligné, sans déplacement.
- Composants de formulaire (`inc/composants.php`, réutilisables sur d'autres pages) : `cdje38_champ_recherche()`, `cdje38_menu_deroulant()` (liste native remplacée par `assets/js/menu-deroulant.js` : liste au style du site, flèches, Début, Fin, Entrée, Échap, coche sur le choix courant ; la liste native reste dans le formulaire et sert sans JavaScript) et `cdje38_choix_boutons()` (boutons radio présentés comme les boutons du site). Semi-hero : `cdje38_semi_hero()`, qui remonte sous l'en-tête pour ne laisser aucune bande blanche. Pixels pâles sur les côtés : `cdje38_pixels_cotes()`, mosaïque générée par le thème (non modifiable dans l'administration), mêmes cases de 17 px et mêmes teintes que l'en-tête, à 8 % d'opacité comme le damier du bandeau d'accueil, denses au bord et clairsemées vers l'intérieur. Motif SVG répété sur toute la hauteur de la section, placé dans la marge de la page, visible dès 1024 px. Curseur en forme de main sur tous les éléments cliquables (boutons, listes, options, choix).
- Fiche événement (`single-cdje_evenement.php`) : lien de retour à l'agenda, H1, informations en deux colonnes (date, horaire, lieu sur plusieurs lignes, type, cadence, homologation, licence), boutons (inscription ou résultats, règlement PDF, appariements), texte de l'annonce ; à droite (dessous sur mobile), l'affiche en entier dans un cadre vercorin, cliquable vers le fichier. Les liens externes ne sont affichés que s'ils sont en http ou https valides et portent `rel="noopener noreferrer nofollow"` (`cdje38_lien_externe()`).
- Section « Le comité » (groupe de blocs `comite` de la page « Accueil »), sous les prochains tournois : fond vercorin ; à gauche, H2, deux paragraphes, deux missions (carré bleu royal de 64 px avec icône blanche trophée ou école, puis titre Figtree 700 et texte) et bouton secondaire « Découvrir le comité » vers la page `le-comite` (`cdje38_lien_page()`) ; à droite (dessous sur mobile), deux photos de la médiathèque dans un cadre blanc de 10 px bordé de `#D5DDE8`, la principale (64 % de la largeur) à la hauteur du texte, la seconde (48 %, à 8 % du bord droit) qui la chevauche. Animation à l'arrivée dans l'écran (`Motion.inView`) : les textes glissent depuis la gauche l'un après l'autre, la photo principale monte, la seconde arrive de la droite en se redressant. Tout se modifie dans l'éditeur de la page « Accueil » comme une page ordinaire : textes, boutons (styles Plein, Contour, Doré), couleurs de la palette, photos, ajout de blocs.
- Événements en ligne : fond blanc sur section vercorin (agenda) ou texte blanc sur bleu royal (accueil), titre en Figtree 700.
- Proportions à respecter sur une page : blanc 50 %, vercorin 20 %, bleu royal 20 %, bleu ciel 7 %, doré 3 %.
- Affiches de tournoi : toujours en entier (`object-fit: contain`), jamais recadrées.
- Codes, dates et chiffres techniques (cadence, Elo) peuvent passer en police mono si besoin, avec parcimonie.
- Mobile d'abord. Cibles tactiles de 44 px minimum. Focus clavier visible (contour bleu ciel 2 px).
- Pas de dégradés, pas d'illustrations génériques, pas d'icônes décoratives superflues.

## Rédaction

- Français simple et direct, vouvoiement pour le public. L'information pratique d'abord (date, lieu, cadence, inscription).
- Pas de tiret long « — » ni de point médian « · ». Le tiret court ne sert qu'aux listes et aux mots composés.
- Dates au format « samedi 14 mars 2027 », heures « 9 h 30 ».

## Contacts

- Comité : cdjeisere@gmail.com
- Prestataire : Fablioo, [fablioo.com](https://fablioo.com)

## Arborescence du dépôt

```
docs/                               Charte graphique (PDF), architecture.md
wp-content/themes/cdje38/           Thème sur mesure (affichage uniquement)
  assets/fonts/                     Rammetto One et Figtree en woff2 (licence SIL OFL)
  assets/scss/                      Sources des styles en SCSS (à modifier)
    main.scss                       Assemble les partiels dans l'ordre
    _tools.scss                    Points de rupture et mixins
    base/                           Polices, variables CSS, base, typographie, mise en page
    components/                     Boutons, champs, cartes, semi-hero, affiche agrandie
    sections/                       En-tête, tiroir, bandeau, comité, prochains tournois, pied de page
    pages/                          Contenu des pages, agenda, fiche événement
  assets/css/main.css               CSS compilé depuis assets/scss (ne pas modifier à la main)
  inc/                              Fonctions du thème découpées par sujet
wp-content/plugins/cdje38-core/     Extension métier : clubs, événements, rôles, notifications
```

Le thème ne déclare aucune donnée. Tout ce qui doit survivre à un changement de thème (types de contenu, champs, rôles) vit dans `cdje38-core`. Le détail du modèle de données est dans [docs/architecture.md](docs/architecture.md).

## Styles en SCSS

Les styles s'écrivent dans `wp-content/themes/cdje38/assets/scss/`, jamais directement dans `assets/css/main.css`, qui est le fichier compilé chargé par WordPress et versionné avec ses sources. La compilation passe par l'extension VS Code « Live Sass Compiler » (glenn2223.live-sass), réglée dans `.vscode/settings.json` : elle surveille `main.scss` dès l'ouverture du projet et réécrit `assets/css/main.css` à chaque enregistrement, en CSS étendu, sans carte de sources ni préfixes ajoutés. Si la surveillance est coupée, cliquer sur « Watch Sass » dans la barre d'état.

Conventions :

- un partiel par composant, section ou page, rangé dans `base/`, `components/`, `sections/` ou `pages/`, puis ajouté dans `main.scss` à sa place (l'ordre compte pour la cascade) ;
- imbrication BEM : tout ce qui concerne un bloc est écrit dans ce bloc (`&__element`, `&--modificateur`, `&:hover`, `&::before`), ainsi que ses media queries ;
- points de rupture par les mixins de `_tools.scss` : `@include from($tablet)` (768 px), `from($desktop)` (1024 px), `from($wide)` (1200 px), `until($tablet)` (767 px et moins), `reduced-motion` ; un partiel qui s'en sert commence par `@use "../tools" as *;` ;
- variables CSS et SCSS, mixins et dossiers nommés en anglais (`--royal-blue`, `--gutter`, `$desktop`, `from()`) ; seul `--vercorin` garde le nom de la charte ; les couleurs passent toujours par ces variables, définies dans `base/_variables.scss` ;
- pas de commentaires, comme dans le reste du code ;
- mise en forme avec Prettier (Alt + Maj + F), comme le JS et le JSON.

## Démarrer en local

1. Site Local (by Flywheel) `cdje38`, racine `app/public`.
2. Activer l'extension **CDJE38 Core** (indispensable pour les SVG en médiathèque), puis le thème **CDJE38**.
3. Réglages > Permaliens : « Titre de la publication » (nécessaire pour les URL des clubs et événements).
