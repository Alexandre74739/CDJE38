<?php
/**
 * Thème CDJE38 : point d'entrée.
 *
 * Chaque sujet a son fichier dans inc/. Aucune donnée métier ici :
 * les types de contenu et les rôles sont dans l'extension cdje38-core.
 *
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

define( 'CDJE38_THEME_VERSION', '0.1.0' );
define( 'CDJE38_THEME_DIR', get_template_directory() );
define( 'CDJE38_THEME_URI', get_template_directory_uri() );

require CDJE38_THEME_DIR . '/inc/setup.php';
require CDJE38_THEME_DIR . '/inc/assets.php';
require CDJE38_THEME_DIR . '/inc/template-tags.php';
require CDJE38_THEME_DIR . '/inc/composants.php';
require CDJE38_THEME_DIR . '/inc/tournois.php';
require CDJE38_THEME_DIR . '/inc/actualites.php';
require CDJE38_THEME_DIR . '/inc/clubs.php';
require CDJE38_THEME_DIR . '/inc/competitions.php';
require CDJE38_THEME_DIR . '/inc/bibliotheque.php';
require CDJE38_THEME_DIR . '/inc/blocs.php';
require CDJE38_THEME_DIR . '/inc/pied-de-page.php';
require CDJE38_THEME_DIR . '/inc/page-introuvable.php';
