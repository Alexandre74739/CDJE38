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
| Doré | `#E2BC12` | Accent rare : badge, filet, élément mis en avant |
| Blanc | `#FFFFFF` | Fond principal |

```css
:root {
  --royal: #002654;
  --ciel: #50A1CC;
  --vercorin: #EEF3F9;
  --charbon: #1E1E1E;
  --dore: #E2BC12;
  --blanc: #FFFFFF;
  --filigrane: #1D4C86;
}
```

### Contrastes (WCAG AA)

Autorisé pour du texte :
- royal sur blanc (14.9), royal sur vercorin (13.4)
- charbon sur blanc (16.7), charbon sur vercorin (14.9)
- blanc sur royal (14.9)
- doré sur royal (8.1), royal sur doré (8.1)
- royal sur ciel (5.2), charbon sur ciel (5.8)

Interdit pour du texte :
- ciel sur blanc (2.9), blanc sur ciel (2.9)
- doré sur blanc (1.8), blanc sur doré (1.8)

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
- Les images de plus de 2560 px sont réduites par WordPress. Les affiches s'affichent avec la taille `cdje38-affiche` (800 × 1600 px, jamais recadrée).
- Les pages de fichier joint sont désactivées : un lien vers un média ouvre le fichier.

## Style d'interface

Inspiration : la planche du logo. Aplats de couleur francs, grands titres très gras, peu d'effets.

- Sections pleine largeur en aplats (royal, vercorin, blanc) plutôt que des cartes flottantes. Contenu centré dans une colonne de 1440 px (`--largeur`), marges latérales de 16 à 32 px.
- Rayons d'angle : 3 px pour les boutons, 2 px pour les badges, 4 px pour les cartes.
- Bordures : 1 px `#D5DDE8` pour les cartes, 2 px bleu royal pour le bouton secondaire.
- Boutons (`.bouton`) : bleu royal, doré (`.bouton--dore`, texte bleu royal) ou secondaire blanc bordé de bleu royal (`.bouton--secondaire`). Au survol, le bouton bleu royal passe en `#1D4C86` comme les onglets de l'en-tête, le doré s'éclaircit (mélange avec 30 % de blanc), le secondaire fonce sur fond vercorin.
- Ombres : aucune au repos, sauf la carte de l'en-tête et ses sous-menus (`0 10px 30px -12px rgb(0 38 84 / .28)`). Au survol d'une carte cliquable : `0 8px 24px -8px rgb(0 38 84 / .25)`.
- Filigrane : uniquement le **38** ou le **CD** du réduit empilé, recolorés en `#1D4C86`, agrandis et recadrés par un bord des grands aplats bleu royal, avec au moins une pièce entière lisible. Un seul par écran, jamais sous le texte. Fichiers recadrés : `fili-38.svg` (en médiathèque, réglage Personnaliser > Identité du site > Filigrane), `fili-cd.svg` (à créer).
- Filet doré (1 à 2 px) : rubrique active, en-tête des documents, signature e-mail. Seule décoration hors logo.
- Bouton principal : fond bleu royal, texte blanc, Figtree 600. Survol : fond bleu ciel, texte charbon.
- Bouton secondaire : fond blanc, contour 2 px bleu royal, texte bleu royal. Survol : fond bleu royal, texte blanc.
- Badges de cadence et de licence : fond vercorin, texte royal. Un seul badge doré par carte au maximum (ex. « FIDE »).
- Aucun compte sur le site public : connexion, fiches, documents et réglages se gèrent dans l'administration de WordPress.
- En-tête (jamais collant) : posé en `position: absolute` au-dessus du contenu (décalé sous la barre d'administration quand on est connecté), pour que le bandeau d'accueil passe dessous ; `#contenu` réserve sa hauteur par la variable `--entete-espace` (à mettre à 0 sur une page avec bandeau). Aucun doré, aucun bouton d'action. Avec un écran tactile ou sous 1024 px : carte blanche aux coins de 4 px avec ombre légère, logo réduit horizontal et icône burger. À la souris dès 1024 px : en-tête bord à bord (sans marge ni coins), contenu aligné sur la largeur du site (`--entete-debut`). En haut, le logo (primaire à 240 px dès 1200 px) et, à droite, un damier de cases (bleu royal, `#1D4C86`, bleu ciel, vercorin) dont le bloc de citation s'aligne sur le bord droit du contenu et dont les cases, toutes colorées, remplissent l'espace jusqu'au bord de l'écran ; hauteur de la bande égale à six cases (`--case-damier`), généré par `cdje38_damier_entete()`, sans animation ; un second damier (`cdje38_damier_entete_gauche()`), dense au bord de l'écran et clairsemé vers le logo, équilibre la gauche ; toutes les couleurs de la charte sauf le doré ; un bloc bleu royal aligné sur la grille y porte la citation « Le plus grand échec est de ne pas avoir le courage d'oser » (Figtree 600 en capitales blanches, « échec » et « oser » en Figtree 700 bleu ciel, apostrophe typographique), lue par les lecteurs d'écran grâce au `aria-label` du SVG. En bas, une barre bleu royal d'onglets pleine hauteur (Figtree 700 14 px en capitales espacées, angles droits) : survol sur `#1D4C86`, rubrique active en bleu royal sur bleu ciel, inchangée au survol. Au survol ou au clavier, l'onglet d'une rubrique à sous-pages prend le même survol que les autres et son sous-menu blanc (même composant, même largeur de 232 px pour toutes les rubriques) s'ouvre dans son prolongement, aligné à gauche ; il reste ouvert un court instant quand la souris le quitte et se referme avec Échap.
- Concept de l'en-tête, le damier : le damier de cases du haut et le tiroir du menu mobile (plein écran sous 560 px, 420 px de large au-dessus), qui se remplit case par case en damier bleu royal et `#1D4C86` depuis le coin du bouton, puis affiche les rubriques. Les sous-pages restent repliées et s'ouvrent avec le bouton « + » de leur rubrique ; celle de la page en cours est dépliée d'office. Les icônes remplacent un texte (menu, fermer, déplier), jamais à côté d'un texte.
- Animations : bibliothèque Motion (motion.dev), auto-hébergée dans `assets/js/vendor/motion/`. Courtes (moins de 0,3 s), coupées si le visiteur demande moins d'animations (`prefers-reduced-motion`).
- Bandeau d'accueil (groupe de blocs `bandeau` de la page « Accueil », logo par le bloc `cdje38/logo-anime`) : fond blanc, texte à gauche (H1, deux phrases, bouton principal « Voir les prochains tournois » et secondaire « Trouver un club »), favicon charbon à droite (au-dessus du texte sous 1024 px), choisi dans Personnaliser > Identité du site > Logo animé de l'accueil (`favicon.svg`) et inséré en SVG par `cdje38_logo_accueil()`. Fond en pixels de damier à peine visibles (`cdje38_damier_bandeau()`, mêmes teintes que l'en-tête, cases de 17 px comme l'en-tête, 11 px sous 1200 px, opacité 8 %), clairsemés et calés en bas à droite. Animation (`assets/js/bandeau-accueil.js`, accueil seulement, coupée avec `prefers-reduced-motion`) : le titre, les paragraphes et les boutons glissent depuis la gauche l'un après l'autre, le damier se pose rangée par rangée depuis le bas, les lettres du logo partent du centre, petites et invisibles, et rejoignent leur place en spirale, chacune avec son nombre de tours, son sens et sa durée. Le bandeau tient dans la hauteur de l'écran (`100svh`, en-tête compris) ; sous 768 px, le second paragraphe est masqué pour y tenir.
- Section « Le comité » (groupe de blocs `comite` de la page « Accueil »), sous le bandeau : fond vercorin ; à gauche, H2, deux paragraphes, deux missions (carré bleu royal de 64 px avec icône blanche trophée ou école, puis titre Figtree 700 et texte) et bouton secondaire « Découvrir le comité » vers la page `le-comite` (`cdje38_lien_page()`) ; à droite (dessous sur mobile), deux photos de la médiathèque dans un cadre blanc de 10 px bordé de `#D5DDE8`, la principale (64 % de la largeur) à la hauteur du texte, la seconde (48 %, à 8 % du bord droit) qui la chevauche. Animation à l'arrivée dans l'écran (`Motion.inView`) : les textes glissent depuis la gauche l'un après l'autre, la photo principale monte, la seconde arrive de la droite en se redressant. Tout se modifie dans l'éditeur de la page « Accueil » comme une page ordinaire : textes, boutons (styles Plein, Contour, Doré), couleurs de la palette, photos, ajout de blocs.
- Cartes d'événement : fond blanc sur section vercorin, date en étiquette Figtree 700, titre en Figtree 700.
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
  assets/css/main.css               Variables, typographie, composants
  inc/                              Fonctions du thème découpées par sujet
wp-content/plugins/cdje38-core/     Extension métier : clubs, événements, rôles, notifications
```

Le thème ne déclare aucune donnée. Tout ce qui doit survivre à un changement de thème (types de contenu, champs, rôles) vit dans `cdje38-core`. Le détail du modèle de données est dans [docs/architecture.md](docs/architecture.md).

## Démarrer en local

1. Site Local (by Flywheel) `cdje38`, racine `app/public`.
2. Activer l'extension **CDJE38 Core** (indispensable pour les SVG en médiathèque), puis le thème **CDJE38**.
3. Réglages > Permaliens : « Titre de la publication » (nécessaire pour les URL des clubs et événements).
