<?php
/**
 * Réglages du thème : supports, menus, nettoyage du <head>.
 *
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'cdje38', CDJE38_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );

	// Logo d'en-tête : « Logo CDJE38 réduit horizontal, charbon », choisi dans la médiathèque.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 67,
			'width'       => 289,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/main.css', 'assets/css/editeur.css' ) );

	// Affiches de tournoi : jamais recadrées (charte), largeur limitée pour le poids.
	add_image_size( 'cdje38-affiche', 800, 1600, false );

	register_nav_menus(
		array(
			'principal' => __( 'Menu principal', 'cdje38' ),
			'pied'      => __( 'Pied de page', 'cdje38' ),
			'legal'     => __( 'Liens légaux du pied de page', 'cdje38' ),
		)
	);
} );

/*
 * RGPD : pas d'emojis chargés depuis s.w.org, pas de lien vers des services tiers.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'emoji_svg_url', '__return_false' );
