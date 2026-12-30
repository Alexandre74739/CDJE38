# Architecture technique

Modèle de données et gabarits du site. À mettre à jour à chaque décision validée par le bureau.

## Répartition thème / extension

| Élément | Où | Pourquoi |
| --- | --- | --- |
| Types de contenu, taxonomies, champs | `cdje38-core` | Les données survivent à un changement de thème |
| Rôle « Président de club », niveaux d'accès et droits | `cdje38-core` | Idem |
| Notification e-mail à chaque publication | `cdje38-core` | Logique métier |
| Formulaire de contact (traitement) | `cdje38-core` | Pas d'extension tierce, RGPD maîtrisé |
| Gabarits, styles, logos, polices | `cdje38` (thème) | Affichage seulement |

Pas d'ACF ni de constructeur de pages : les champs sont des méta-données enregistrées avec `register_post_meta()` et saisies dans des metaboxes simples. Moins de dépendances, reprise plus facile.

## Types de contenu

### `cdje_club` (Clubs)

Les 16 clubs. Une fiche par club, créée par un administrateur (menu « Clubs », création réservée à `manage_options`). Code : `cdje38-core/includes/clubs.php`. Fiche publique à `/clubs/<club>/` (pas d'archive du type : `/clubs/` sera une page de Pages, `cdje38_core_lien_clubs()` y renvoie si elle est publiée, sinon vers `/#carte-des-clubs`). Les clubs alimentent aussi la carte du bloc `cdje38/carte-clubs` (`cdje38_core_clubs_sur_la_carte()`) et le menu « Club organisateur » des événements (`cdje38_core_tous_les_clubs()`). À l'enregistrement, si la latitude ou la longitude manque ou si l'adresse change, la position est calculée par la Base Adresse Nationale (api-adresse.data.gouv.fr, côté serveur, jamais depuis le navigateur du visiteur). Données de départ reprises des fiches FFE des clubs le 28 décembre 2026.

| Champ | Clé méta | Type |
| --- | --- | --- |
| Nom | titre | |
| Présentation | contenu | |
| Adresse | `_cdje_adresse` | texte |
| Ville | `_cdje_ville` | texte |
| Latitude, longitude | `_cdje_lat`, `_cdje_lng` | nombre (carte OpenStreetMap) |
| Horaires | `_cdje_horaires` | texte multiligne |
| E-mail de contact | `_cdje_email` | e-mail |
| Téléphone | `_cdje_telephone` | texte |
| Site du club | `_cdje_site` | URL |
| Logo du club | image mise en avant | |

### `cdje_evenement` (Événements et annonces de tournoi)

Saisi une seule fois, affiché dans l'agenda, la section Prochains tournois de l'accueil et la fiche du club (pas dans les actualités, réservées aux articles). Code : `cdje38-core/includes/evenements.php`. Menu « Agenda » de l'administration, liste dans « Tournois et actualités » (`/actualites/`, l'ancienne archive `/agenda/` y redirige), fiche à `/agenda/<titre>/`. Saisie dans la boîte « Informations pratiques » sous l'éditeur ; les listes (cadence, homologation, licence, type) sont des taxonomies que les administrateurs complètent eux-mêmes, leurs valeurs de départ étant créées une seule fois.

| Champ | Clé méta / taxonomie | Valeurs |
| --- | --- | --- |
| Titre, informations | titre, contenu | |
| Club organisateur | `_cdje_club_id` | ID d'un `cdje_club`, rempli d'office avec le club d'un président ; menu « Club organisateur » pour les administrateurs (« Le comité (aucun club) » par défaut) |
| Date de début, de fin | `_cdje_date_debut`, `_cdje_date_fin` | `Y-m-d` (tri et filtres agenda). Début obligatoire, fin recopiée depuis le début si elle est vide |
| Heure | `_cdje_heure` | texte, « 9 h 30 » |
| Lieu | `_cdje_lieu` | plusieurs lignes : salle, rue, code postal et ville (une par ligne) |
| Ville | `_cdje_ville` | texte, affichée sur les cartes |
| Cadence | taxonomie `cdje_cadence` | classique, rapide, blitz |
| Homologation | taxonomie `cdje_homologation` | non homologué, Elo FFE, FIDE |
| Licence requise | taxonomie `cdje_licence` | A, B, aucune |
| Type | taxonomie `cdje_type` | tournoi, championnat, stage, autre |
| Affiche | image mise en avant | affichée en entier (`object-fit: contain`) |
| Règlement PDF | `_cdje_pdf_id` | ID de pièce jointe |
| Lien d'inscription | `_cdje_inscription` | URL http ou https valide, sinon vidée à l'enregistrement |
| Appariements, résultats | `_cdje_appariements`, `_cdje_resultats` | URL http ou https valide, ajoutés après coup |

Pour le thème : `cdje38_core_prochains_evenements( $nombre, $types )` renvoie les événements publiés dont la date de fin n'est pas passée, triés par date de début, limités aux slugs de `cdje_type` donnés. `cdje38_core_filtres_agenda()` renvoie les filtres validés de l'agenda (`saison` : AAAA-AAAA ou `toutes`, saison en cours par défaut ; `type` : slug existant de `cdje_type` ; `recherche` : texte nettoyé, 80 caractères au plus), `cdje38_core_saisons_evenements()` la liste des saisons (septembre à août) couvertes par les événements et la saison en cours, `cdje38_core_lien_agenda( $filtres )` l'adresse propre d'une vue (`/agenda/type/<slug>/?saison=&recherche=`). Sur l'archive, `pre_get_posts` applique ces filtres (10 événements par page), `posts_orderby` place les événements à venir avant les passés (à venir du plus proche au plus lointain, passés du plus récent au plus ancien) et `posts_where` cherche dans le titre, le texte, la ville et le lieu, avec des valeurs passées par `$wpdb->prepare`. Règles de réécriture `agenda/type/<slug>/` et `agenda/type/<slug>/page/<n>/` ; un type inconnu renvoie une 404.

### `cdje_competition` (Compétitions officielles)

Taxonomie sur `cdje_evenement`, sous-menu « Compétitions officielles » du menu Agenda. Code : `cdje38-core/includes/competitions.php`. Gestion réservée à `manage_categories` (administrateurs), rattachement possible par tout rédacteur d'événement (`edit_posts`). Pas de page publique ni d'archive. Cocher une compétition sur un événement le fait apparaître sur les pages Compétitions (date du parcours, étapes, classement, palmarès). Les compétitions jouées hors de l'Isère (Ligue, France) sont aussi des termes, pour dessiner les parcours. Compétitions de départ (28 décembre 2026, d'après les règlements de l'ancien site et les règlements fédéraux 2026-2027) : en Isère, championnat des jeunes, championnat rapide jeunes, circuit rapides jeunes, championnat scolaire, championnat de l'Isère, coupe Jean-Claude Loubatière ; en région, championnat jeunes de la Ligue, finale rapide jeunes de la Ligue, phase académique du scolaire, phases 2 et 3 de la Loubatière ; en France, championnat de France jeunes, championnat de France scolaire, finale de la Loubatière.

| Champ | Clé méta de terme | Type |
| --- | --- | --- |
| Nom, description | nom, description du terme | description facultative |
| Échelon | `_cdje_niveau` | `departemental`, `regional` ou `national` |
| Public | `_cdje_etiquette` | texte court, devient l'onglet du parcours (compétitions en Isère seulement) |
| Qui peut jouer, Déroulement | `_cdje_public`, `_cdje_format` | texte, ligne masquée si vide |
| Compétition suivante | `_cdje_suivante` | ID du terme auquel elle qualifie, 4 paliers au plus |
| Page détaillée | `_cdje_page_id` | ID d'une page publiée, facultatif |
| Palmarès | `_cdje_palmares` | vide, `podium` (vainqueurs de chaque édition) ou `categories` (trois premiers par catégorie de chaque saison) |
| Archives du palmarès | `_cdje_palmares_archives` | éditions antérieures au site, saisies une fois (open de l'Isère de 1986 à 2025, circuit 2017-2018, 2018-2019 et 2024-2025, repris de l'ancien site) ; modifiables dans la fiche de la compétition (champ « Palmarès des éditions passées », une ligne par édition ou par catégorie, éléments séparés par des points-virgules, lus selon le mode du palmarès par `cdje38_core_archives_depuis_texte()` et réaffichés par `cdje38_core_archives_en_texte()`) ; une édition saisie remplace l'édition calculée |
| Ordre | `_cdje_ordre` | 0 à 99, le plus petit en premier |

Pour le thème : `cdje38_core_competitions( $niveau )` renvoie les compétitions triées (champs ci-dessus, `page` en URL, `prochaine` : premier événement non terminé, sinon `derniere` : dernier terminé) ; `cdje38_core_competition( $slug )` renvoie le terme ; `cdje38_core_parcours()` regroupe les compétitions de l'Isère par public et suit les compétitions suivantes (deux départs qui mènent au même endroit sont réunis) ; `cdje38_core_saisons_competition( $term_id )` renvoie ses événements groupés par saison (septembre à août), la plus récente en premier.

### Résultats de la Fédération

Code : `cdje38-core/includes/resultats-ffe.php`. Quand le lien de résultats d'un événement pointe vers `echecs.asso.fr` (`Tournois/Id/N` ou `Ref=N`), le classement final est lu sur la page « Classement » de la Fédération et gardé dans l'événement : `_cdje_classement_ffe` (place, nom, catégorie FFE, club, points), `_cdje_classement_ffe_tournoi` (numéro du tournoi lu). Lecture quelques secondes après l'enregistrement de l'événement (tâche unique), puis chaque jour pour les événements sans classement ou terminés depuis moins de 30 jours (10 par jour au plus, tâche `cdje38_core_importer_classements`, retirée à la désactivation de l'extension). Aucune donnée personnelle n'est envoyée : simple lecture d'une page publique.

Calculs : `cdje38_core_classement_general( $evenements )` additionne les points de chaque joueur sur les étapes d'une saison, départage = somme de (participants moins place), tri par points puis départage, et compte les étapes jouées, classées et sans résultats ; `cdje38_core_palmares( $term_id )` fusionne les archives et les éditions calculées (les archives priment) : en mode podium, les trois premiers de chaque édition passée ; en mode catégories, les trois premiers U8 à U16 du classement général, seulement pour une saison dont toutes les étapes sont jouées et classées.

### Dossiers de la médiathèque

Taxonomie hiérarchique `cdje_dossier` sur les pièces jointes. Code : `cdje38-core/includes/dossiers.php` et `assets/dossiers-media.js` (menu de filtre de la grille, ajouté à la barre d'outils de `wp.media`). `cdje38_core_ranger_media( $id, array( 'Parent', 'Enfant' ) )` crée les dossiers manquants et y range un fichier ; l'image mise en avant d'un événement est rangée dans « Affiches de tournois/<année de début> ».

### `post` (Actualités)

Articles classiques de WordPress, avec un champ `_cdje_club_id` facultatif pour les actualités de club. Le fil d'actualités mélange `post` et `cdje_evenement`.

### `cdje_document` (Documents officiels)

| Champ | Clé |
| --- | --- |
| Titre | titre |
| Fichier PDF | `_cdje_pdf_id` |
| Catégorie | taxonomie `cdje_doc_cat` : règlements, comptes rendus, formulaires, circuit rapides jeunes |
| Saison | `_cdje_saison`, ex. « 2026-2027 » |

### `cdje_partenaire` (Partenaires)

Partenaires et financeurs affichés dans le pied de page de toutes les pages (la convention d'un financeur demande souvent son logo sur le site). Code : `cdje38-core/includes/partenaires.php`. Sous-menus « Tous les partenaires » et « Ajouter un partenaire » du menu « Pied de page » de l'administration, réservés aux administrateurs (`manage_options` pour créer, modifier, publier et supprimer). Pas de page publique. Un partenaire sans logo n'est pas affiché. Une aide sous la boîte du logo indique le format attendu (couleur, fond transparent, sans marges) : le thème gère la taille et la tuile. Le logo choisi se range seul dans le dossier « Identité visuelle/Partenaires » de la médiathèque s'il n'est dans aucun dossier.

| Champ | Clé méta | Type |
| --- | --- | --- |
| Nom | titre | sert de texte alternatif au logo |
| Logo | image mise en avant | version en couleur, jamais modifiée |
| Site du partenaire | `_cdje_site` | URL http ou https valide, sinon vidée |
| Ordre | `menu_order` (Attributs) | le plus petit passe en premier, puis par nom |

Pour le thème : `cdje38_core_partenaires()` renvoie les partenaires publiés qui ont un logo (`nom`, `logo`, `site`), dans l'ordre choisi, 30 au plus.

### Pied de page (réglages)

Réglages du site, pas un type de contenu. Code : `cdje38-core/includes/pied-de-page.php`. Menu « Pied de page » de l'administration (administrateurs, `manage_options`), page « Textes et contact » faite avec l'API des réglages (groupe `cdje38_pied_de_page`) : le client saisit le contenu, le thème garde toute la mise en forme. La page rappelle aussi où se règle le reste : partenaires, menus et logo blanc.

| Réglage | Option | Nettoyage | Vide |
| --- | --- | --- | --- |
| Présentation du comité | `cdje38_pied_de_page[presentation]` | texte sans balises, sur une ligne | phrase masquée |
| Titre des partenaires et des colonnes 2, 3 et 4 | `[titre_partenaires]`, `[titre_site]`, `[titre_jouer]`, `[titre_contact]` | texte | texte d'origine |
| Mention en bas de page | `[mention]` | texte, précédé de « © » et de l'année | texte d'origine |
| Bouton jaune et bouton à bordure blanche | `[bouton_principal_texte]`, `[bouton_principal_lien]`, `[bouton_secondaire_texte]`, `[bouton_secondaire_lien]` | lien : URL http ou https, ou chemin du site commençant par `/` (`javascript:` et autres refusés) | bouton masqué |
| Téléphone, e-mail, adresse postale | `cdje38_telephone`, `cdje38_courriel` (par défaut cdjeisere@gmail.com), `cdje38_adresse` (une ligne par ligne d'adresse) | chiffres, `+`, espaces et points ; e-mail valide ; texte sur plusieurs lignes | ligne masquée |

Pour le thème : `cdje38_core_pied_de_page()` renvoie les textes et boutons (valeurs d'origine tant que rien n'est enregistré) et `cdje38_core_coordonnees()` renvoie `courriel`, `telephone` et `adresse`. Hors de cette page : liens de la 2e colonne (emplacement de menu « Pied de page », sinon menu principal), liens légaux (emplacement « Liens légaux du pied de page », sinon Mentions légales et la page de confidentialité de WordPress), pages de la 3e colonne (sous-menu « Compétitions » du menu principal). La ligne « Conçu et développé par » n'est pas modifiable.

### Palmarès

Pages WordPress gérées par les administrateurs (un tableau par compétition). Pas de type dédié dans le MVP.

## Rôles

| Rôle | Base | Peut |
| --- | --- | --- |
| `administrator` | WordPress | Tout |
| `subscriber` | WordPress (« Abonné », appelé utilisateur sur le site) | Lire les pages réservées aux comptes connectés. Pas d'accès à l'administration de WordPress. |
| `cdje_president` | créé par l'extension (« Président de club ») | Modifier **sa** fiche club, créer, modifier et publier des événements et actualités **de son club**, téléverser des fichiers. Rien d'autre. |

Lien compte / club : méta utilisateur `_cdje_club_id`, réglée par les administrateurs dans le champ « Club du compte » de la fiche d'un compte et du formulaire « Ajouter un compte » (`cdje38-core/includes/comptes.php`, nonce, `manage_options`). Les contenus portent `_cdje_club_id`, pas l'auteur : un nouveau président rattaché au même club retrouve tout l'historique. Les droits sont vérifiés par un filtre `map_meta_cap` qui compare le club du contenu et celui de l'utilisateur. Fiche club (`clubs.php`) : le président modifie et publie la fiche dont l'ID est son `_cdje_club_id` (capacité `cdje_espace_club`), jamais une autre, ne peut ni la supprimer ni en créer ; il ne voit que la sienne dans la liste « Clubs », et ne peut changer ni son statut ni son adresse (`wp_insert_post_data`). Articles et événements : il modifie, publie et supprime ceux qui portent le `_cdje_club_id` de son club, quel qu'en soit l'auteur, et ceux qu'il a écrits sans club ; tout le reste lui est refusé. Ses articles reçoivent le club d'office, comme ses événements. Comptes : un compte `president-<club>` par club (rôle Président de club, méta `_cdje_club_id`, e-mail de contact du club relevé sur sa fiche FFE), créé le 28 décembre 2026 sans mot de passe communiqué : le président passe par « Mot de passe oublié ».

### Niveaux d'accès aux pages

`cdje38-core/includes/acces.php`. Quatre niveaux, chacun voit ce que voient les précédents : visiteur < utilisateur (compte connecté) < président de club (capacité `cdje_espace_club`, donnée aussi aux administrateurs) < administrateur (`manage_options`).

- Méta de page `_cdje_acces` : `utilisateur`, `president` ou `admin` (vide : tout le monde). Boîte « Accès » dans l'éditeur, visible des administrateurs seulement. Les sous-pages héritent du niveau de leurs parentes.
- Page réservée : visiteur renvoyé vers la connexion puis ramené sur la page ; compte sans le niveau : gabarit `acces-refuse.php` du thème, code 403, `noindex`.
- Pages interdites retirées des menus, de la recherche, des flux, de l'API REST (liste et accès direct) et du plan du site.
- Après connexion : comportement de WordPress (administration). Tout se gère dans l'administration de WordPress, le site public n'affiche ni compte ni menu de compte.

## Notifications

`cdje38-core/includes/notifications.php`. À la première publication (`transition_post_status`, passage en `publish` depuis un autre statut) d'un article, d'un événement ou d'une fiche de club par un compte `cdje_president`, `wp_mail()` vers l'e-mail du comité réglé dans le menu Pied de page (`cdje38_core_coordonnees()`, `cdjeisere@gmail.com` par défaut, sinon l'e-mail d'administration). Objet « Nouvelle publication sur le site : <titre> (<club>) » ; texte brut avec le club (lu sur le compte, `_cdje_club_id`), le titre, le type, l'auteur, le lien public et le lien de modification. Les mises à jour d'un contenu déjà publié n'envoient rien.

## Envoi des e-mails (SMTP)

`cdje38-core/includes/courriel.php`, sans extension. Tous les e-mails de WordPress (notifications, mot de passe oublié) passent par le SMTP authentifié quand ces constantes sont définies dans `wp-config.php`, jamais dans le dépôt :

```php
define( 'CDJE38_SMTP_HOTE', 'smtp.ionos.fr' );
define( 'CDJE38_SMTP_PORT', 587 );
define( 'CDJE38_SMTP_UTILISATEUR', 'contact@domaine-du-site.fr' );
define( 'CDJE38_SMTP_MOT_DE_PASSE', '...' );
```

Port 587 en STARTTLS (465 passe en SSL). L'expéditeur est l'adresse de la boîte SMTP, au nom du site (`blogname`). Sans ces constantes (en local), WordPress envoie comme d'habitude.

## Contact

Pas de formulaire de contact (décision du 30 décembre 2026) : les liens « Écrire au comité » sont des liens `mailto:` vers l'adresse du comité, qui ouvrent la messagerie du visiteur. Le site n'envoie ni ne stocke aucun message.

## Plan du site

Plan du site natif de WordPress (`/wp-sitemap.xml`, annoncé dans `robots.txt` quand le site est ouvert aux moteurs de recherche), réglé dans `cdje38-core/includes/plan-du-site.php` :

- gardés : articles, pages, clubs et événements, avec leur date de modification ;
- retirés : les auteurs (identifiants de connexion, archives en 404) et toutes les taxonomies (les catégories font double emploi avec les pages de rubrique de « Actualités », les archives de cadence, homologation, licence et type redirigent ailleurs) ;
- ajouté : le fournisseur `rubriques` (`/wp-sitemap-rubriques-1.xml`), une adresse `/actualites/<type>/` par type d'événement qui a du contenu (Championnat, Stage, Tournoi) ;
- exclues : les pages réservées (`acces.php`) et la page « Page introuvable ».

## Page d'erreur 404

`cdje38-core/includes/page-introuvable.php` : la page de slug `page-introuvable` (`cdje38_core_page_introuvable()`, statut privé) porte les textes de la 404 ; marquée « Page d'erreur 404 » dans la liste des pages (`display_post_states`), servie en 404 à qui ne peut pas la modifier, même si elle est publiée, et exclue du plan du site. Le thème l'affiche dans `404.php`.

## Gabarits du thème (rubriques)

| Rubrique | Gabarit |
| --- | --- |
| Pages | `page.php` affiche le contenu en blocs dans `div.contenu-page`, comme l'accueil : les sections `bandeau`, `tournois`, `comite`, `actualites`, `carte-clubs` et `agenda` restent pleine largeur, le reste est centré. Si le contenu commence par un titre H1, ce titre et les paragraphes qui le suivent forment le semi-hero (`cdje38_separer_haut_de_page()`). Sinon, sans H1 dans les blocs (recherche récursive `cdje38_page_a_un_titre_principal()`), le titre de la page s'affiche dans le semi-hero. |
| Accueil | Page « Accueil », page d'accueil statique (Réglages > Lecture) servie à `/`. `front-page.php` affiche son contenu, construit en blocs WordPress standards comme toute page : groupe `bandeau` (fond en pixels ajouté par le filtre `render_block_core/group` de `inc/blocs.php`, bloc du thème « Logo animé » `cdje38/logo-anime`), puis bloc du thème « Prochains tournois » `cdje38/prochains-tournois` (rendu PHP dynamique, blocs internes pour les textes et le bouton, attributs `nombre` et `types`), puis bloc du thème « Dernières actualités » `cdje38/dernieres-actualites` (rendu PHP dynamique, blocs internes pour les textes et le bouton, attribut `nombre`), puis groupe `comite` (pixels sur les côtés ajoutés par le même filtre, photos dans le bloc du thème « Photos du comité » `cdje38/photos-comite`, rendu PHP dynamique, attributs `principale` et `secondaire`), puis bloc du thème « Carte des clubs » `cdje38/carte-clubs` (rendu PHP dynamique, blocs internes pour les textes). Les classes CSS des blocs (Avancé > Classes CSS additionnelles) portent la mise en page : `bandeau`, `bandeau__grille conteneur`, `bandeau__texte`, `bandeau__visuel`, `bandeau__detail`, `comite`, `comite__grille conteneur`, `comite__texte`, `comite__mission` (+ `--trophee` ou `--ecole` pour l'icône). Boutons : style Plein (bleu royal), Contour (secondaire) ou Doré. |
| Tournois et actualités | Page « Actualités » (`/actualites/`, ancienne page « Agenda » renommée), page des articles (Réglages > Lecture), gabarit `home.php` sur le modèle de l'ancien agenda. Requête principale dans `cdje38-core/includes/actualites.php` : événements et articles (`pre_get_posts`), filtre unique `rubrique` qui vaut un type d'événement (`cdje_type`) ou une rubrique (page enfant de « Actualités » liée à la catégorie au même identifiant), saison et ordre calculés en SQL (`posts_clauses`) sur une date de référence (début de l'événement, sinon date de publication) : à venir par date croissante, puis le reste par date décroissante. `/agenda/` et `/agenda/type/<type>/` redirigent vers `/actualites/` et `/actualites/<type>/`. Articles à `/actualites/<catégorie>/<titre>/` (permaliens `/actualites/%category%/%postname%/`, `category_base` = `actualites`), gabarit `single.php` qui reprend les classes de la fiche d'événement (`fiche-evenement`). |
| Événement | `single-cdje_evenement.php` : informations pratiques (lieu sur plusieurs lignes), texte, affiche en entier |
| Clubs | Page « Clubs » (`/clubs/`, `page.php`) : bloc « Carte des clubs » (avec le H1), bloc « Liste des clubs » (`cdje38/liste-clubs`, `inc/clubs.php`) |
| Fiche club | `single-cdje_club.php`, `/clubs/<club>/` : logo, coordonnées, carte du club, boutons Site du club et Itinéraire, présentation, prochains tournois du club |
| Compétitions | Page « Compétitions » (`/competitions/`, `page.php`) : H1 et paragraphe, bloc « Parcours des compétitions » (`cdje38/competitions`), groupe `section-page` « Avant de vous inscrire ». Pages enfants : « Règlements » (guide « Les règles du tournoi » : groupe `comite` « Avant la première ronde » avec le bloc `cdje38/photos-comite`), « Circuit rapides jeunes » (blocs `cdje38/etapes-competition` et `cdje38/classement-competition`, puis groupe `section-page` avec un bloc `cdje38/cadre-info` sur le calcul du classement), « Palmarès » (deux blocs `cdje38/palmares`, championnat de l'Isère et circuit) |
| Le comité | Page « Le comité » (`/comite/`, `page.php`) : H1 et paragraphe, groupes `comite`, `presentation`, bloc `cdje38/actualites-bureau` (trois dernières publications des administrateurs, via `cdje38_core_actualites_du_bureau()` de `cdje38-core`) et `textes-officiels` (accès aux pages enfants). Pages enfants « Contacts » (`contact`) et « Documents » (`documents`, assemblées générales comprises), faites des mêmes groupes et de blocs Tableau ; PDF en médiathèque, dossier « Documents du comité » |

## Carte

Leaflet 1.9.4 auto-hébergé dans le thème (`assets/js/vendor/leaflet/`, voir VERSION.txt). Fond Satellite : tuiles de la Géoplateforme de l'IGN (`data.geopf.fr`, service public, sans clé ni traceur), `ORTHOIMAGERY.ORTHOPHOTOS`, attribution « Photos IGN ». Fond Plan : plan de rues OpenStreetMap (`tile.openstreetmap.org`, sans clé ni traceur), attribution « Plan © contributeurs OpenStreetMap ».

## Sécurité et exploitation

- `cdje38-core/includes/securite.php` : 5 échecs de connexion depuis une même adresse IP bloquent la connexion 15 minutes (transient, message qui renvoie vers « Mot de passe oublié », compteur remis à zéro à la connexion réussie) ; XML-RPC coupé (403, en-tête `X-Pingback` et lien RSD retirés) ; éditeur de fichiers de l'administration désactivé (`DISALLOW_FILE_EDIT`) ; identifiants de connexion masqués aux visiteurs (routes `/wp/v2/users` de l'API retirées hors connexion, archives d'auteur et `?author=` en 404).
- Recherche native (`/?s=`) redirigée (302) vers la recherche de la page Actualités sur toutes les saisons (`cdje38-core/includes/actualites.php`).
- HTTPS et mises à jour automatiques réglés chez l'hébergeur.
- Sauvegarde hebdomadaire vers le Google Drive du comité.
- Désactiver les commentaires partout (extension).
- Les feuilles de style et scripts du thème portent leur date de modification comme numéro de version (`cdje38_version_fichier()` dans `inc/assets.php`) : après une mise à jour, les navigateurs chargent la nouvelle version sans vider leur cache.

## Hors MVP

Reprise des ~300 articles Blogger, inscriptions et paiements en ligne, statistiques.
