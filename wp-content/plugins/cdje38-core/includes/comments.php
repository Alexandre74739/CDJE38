<?php
/**
 * Désactive les commentaires sur tout le site : hors périmètre du projet.
 *
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

// Ferme les commentaires et rétroliens, y compris sur les contenus existants.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );

// Retire le support des commentaires de tous les types de contenu.
add_action( 'init', function () {
	foreach ( get_post_types() as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}, 100 );

// Retire le menu « Commentaires » et l'icône de la barre d'administration.
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
} );

add_action( 'admin_bar_menu', function ( WP_Admin_Bar $bar ) {
	$bar->remove_node( 'comments' );
}, 999 );
