<?php
/**
 * Chargement des styles, scripts, polices et favicon.
 *
 * Polices auto-hébergées (assets/fonts), jamais de Google Fonts.
 *
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'cdje38-main',
		CDJE38_THEME_URI . '/assets/css/main.css',
		array(),
		CDJE38_THEME_VERSION
	);

	wp_enqueue_script(
		'cdje38-main',
		CDJE38_THEME_URI . '/assets/js/main.js',
		array(),
		CDJE38_THEME_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
} );

/**
 * Précharge les deux polices les plus utilisées pour éviter le saut de texte.
 */
add_action( 'wp_head', function () {
	$fonts = array( 'rammetto-one-latin-400-normal.woff2', 'figtree-latin-400-normal.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( CDJE38_THEME_URI . '/assets/fonts/' . $font )
		);
	}
}, 1 );

/*
 * Favicon : géré par WordPress (Personnaliser > Identité du site > Icône du site),
 * fichier « Icône du site CDJE38 » de la médiathèque.
 */
