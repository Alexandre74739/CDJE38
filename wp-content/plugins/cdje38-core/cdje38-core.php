<?php
/**
 * Plugin Name:       CDJE38 Core
 * Plugin URI:        https://fablioo.com
 * Description:       Fonctionnalités métier du site du CDJE38 : clubs, événements, documents, rôle « Président de club », notifications et formulaire de contact. Indépendante du thème pour que les données survivent à un changement graphique.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Fablioo
 * Author URI:        https://fablioo.com
 * License:           GPL-2.0-or-later
 * Text Domain:       cdje38-core
 *
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'CDJE38_CORE_VERSION', '0.1.0' );
define( 'CDJE38_CORE_FILE', __FILE__ );
define( 'CDJE38_CORE_DIR', plugin_dir_path( __FILE__ ) );

/*
 * Un fichier par sujet. Le modèle de données est décrit dans docs/architecture.md.
 * À ajouter au fil du développement :
 *   includes/post-types.php    cdje_club, cdje_evenement, cdje_document
 *   includes/taxonomies.php    cdje_cadence, cdje_homologation, cdje_licence, cdje_type, cdje_doc_cat
 *   includes/meta.php          register_post_meta + metaboxes
 */
require CDJE38_CORE_DIR . 'includes/roles.php';
require CDJE38_CORE_DIR . 'includes/media.php';
require CDJE38_CORE_DIR . 'includes/svg.php';
require CDJE38_CORE_DIR . 'includes/comments.php';
require CDJE38_CORE_DIR . 'includes/acces.php';
require CDJE38_CORE_DIR . 'includes/clubs.php';
require CDJE38_CORE_DIR . 'includes/evenements.php';
require CDJE38_CORE_DIR . 'includes/competitions.php';
require CDJE38_CORE_DIR . 'includes/resultats-ffe.php';
require CDJE38_CORE_DIR . 'includes/actualites.php';
require CDJE38_CORE_DIR . 'includes/dossiers.php';
require CDJE38_CORE_DIR . 'includes/pied-de-page.php';
require CDJE38_CORE_DIR . 'includes/partenaires.php';
require CDJE38_CORE_DIR . 'includes/plan-du-site.php';
require CDJE38_CORE_DIR . 'includes/page-introuvable.php';
require CDJE38_CORE_DIR . 'includes/courriel.php';
require CDJE38_CORE_DIR . 'includes/notifications.php';
require CDJE38_CORE_DIR . 'includes/securite.php';
require CDJE38_CORE_DIR . 'includes/comptes.php';

/**
 * Activation : crée le rôle « Président de club » et met à jour les règles de réécriture.
 */
register_activation_hook( __FILE__, function () {
	cdje38_core_installer_roles();
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( CDJE38_CORE_TACHE_CLASSEMENTS );
	flush_rewrite_rules();
} );
