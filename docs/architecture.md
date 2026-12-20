# Architecture technique

Modèle de données et gabarits du site. À mettre à jour à chaque décision validée par le bureau.

## Répartition thème / extension

| Élément | Où | Pourquoi |
| --- | --- | --- |
| Types de contenu, taxonomies, champs | `cdje38-core` | Les données survivent à un changement de thème |
| Rôle « Président de club » et droits | `cdje38-core` | Idem |
| Notification e-mail à chaque publication | `cdje38-core` | Logique métier |
| Formulaire de contact (traitement) | `cdje38-core` | Pas d'extension tierce, RGPD maîtrisé |
| Gabarits, styles, logos, polices | `cdje38` (thème) | Affichage seulement |

Pas d'ACF ni de constructeur de pages : les champs sont des méta-données enregistrées avec `register_post_meta()` et saisies dans des metaboxes simples. Moins de dépendances, reprise plus facile.

## Types de contenu

### `cdje_club` (Clubs)

Les 15 clubs. Une fiche par club, créée par un administrateur.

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

Saisi une seule fois, affiché dans les actualités, l'agenda et la fiche du club.

| Champ | Clé méta / taxonomie | Valeurs |
| --- | --- | --- |
| Titre, informations | titre, contenu | |
| Club organisateur | `_cdje_club_id` | ID d'un `cdje_club` (obligatoire) |
| Date de début, de fin | `_cdje_date_debut`, `_cdje_date_fin` | `Y-m-d` (tri et filtres agenda) |
| Heure | `_cdje_heure` | texte, « 9 h 30 » |
| Lieu | `_cdje_lieu` | texte |
| Cadence | taxonomie `cdje_cadence` | classique, rapide, blitz |
| Homologation | taxonomie `cdje_homologation` | non homologué, Elo FFE, FIDE |
| Licence requise | taxonomie `cdje_licence` | A, B, aucune |
| Type | taxonomie `cdje_type` | tournoi, championnat, stage, autre |
| Affiche | image mise en avant | affichée en entier (`object-fit: contain`) |
| Règlement PDF | `_cdje_pdf_id` | ID de pièce jointe |
| Lien d'inscription | `_cdje_inscription` | URL |
| Appariements, résultats | `_cdje_appariements`, `_cdje_resultats` | URL ou ID de PDF, ajoutés après coup |

### `post` (Actualités)

Articles classiques de WordPress, avec un champ `_cdje_club_id` facultatif pour les actualités de club. Le fil d'actualités mélange `post` et `cdje_evenement`.

### `cdje_document` (Documents officiels)

| Champ | Clé |
| --- | --- |
| Titre | titre |
| Fichier PDF | `_cdje_pdf_id` |
| Catégorie | taxonomie `cdje_doc_cat` : règlements, comptes rendus, formulaires, circuit rapides jeunes |
| Saison | `_cdje_saison`, ex. « 2026-2027 » |

### Palmarès

Pages WordPress gérées par les administrateurs (un tableau par compétition). Pas de type dédié dans le MVP.

## Rôles

| Rôle | Base | Peut |
| --- | --- | --- |
| `administrator` | WordPress | Tout |
| `cdje_president` | créé par l'extension (« Président de club ») | Modifier **sa** fiche club, créer, modifier et publier des événements et actualités **de son club**, téléverser des fichiers. Rien d'autre. |

Lien compte / club : méta utilisateur `_cdje_club_id`. Les contenus portent `_cdje_club_id`, pas l'auteur : un nouveau président rattaché au même club retrouve tout l'historique. Les droits sont vérifiés par un filtre `map_meta_cap` qui compare le club du contenu et celui de l'utilisateur.

## Notifications

À chaque passage en `publish` d'un contenu par un `cdje_president` (`transition_post_status`), `wp_mail()` vers `cdjeisere@gmail.com` avec le titre, le club et le lien de modification. Prévoir un SMTP authentifié chez Ionos pour la délivrabilité.

## Formulaire de contact

Champs : nom, e-mail, objet, message. Nonce, champ piège anti-robot, limitation par IP via transient. Envoi par `wp_mail()`, aucune donnée stockée en base.

## Gabarits du thème (rubriques)

| Rubrique | Gabarit |
| --- | --- |
| Accueil | `front-page.php` : bandeau royal + filigrane, prochains événements, dernières actualités |
| Actualités | `home.php` (page des articles) + filtres |
| Agenda | `archive-cdje_evenement.php` : vue liste et vue mensuelle, filtres club, type, cadence, homologation, licence, archives |
| Événement | `single-cdje_evenement.php` |
| Clubs | `archive-cdje_club.php` : carte OpenStreetMap + liste |
| Fiche club | `single-cdje_club.php` : coordonnées, carte, bouton vers le site, prochains événements |
| Compétitions | pages (palmarès, circuit rapides jeunes, règlements) |
| Le comité | pages (présentation, documents, contact) |

## Carte

Leaflet auto-hébergé dans le thème (`assets/vendor/leaflet/`), tuiles OpenStreetMap. Aucune clé, aucun traceur. Mentionner l'attribution OSM.

## Sécurité et exploitation

- Limitation des tentatives de connexion, HTTPS, mises à jour automatiques.
- Sauvegarde hebdomadaire vers le Google Drive du comité.
- Désactiver les commentaires partout (extension).

## Hors MVP

Reprise des ~300 articles Blogger, inscriptions et paiements en ligne, statistiques.
