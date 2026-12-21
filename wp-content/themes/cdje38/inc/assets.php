<?php
/**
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
		'motion',
		CDJE38_THEME_URI . '/assets/js/vendor/motion/motion.js',
		array(),
		'15.0.3',
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	wp_enqueue_script(
		'cdje38-main',
		CDJE38_THEME_URI . '/assets/js/main.js',
		array( 'motion' ),
		CDJE38_THEME_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'cdje38-bandeau-accueil',
			CDJE38_THEME_URI . '/assets/js/bandeau-accueil.js',
			array( 'motion' ),
			CDJE38_THEME_VERSION,
			array( 'strategy' => 'defer', 'in_footer' => true )
		);
	}
} );

add_action( 'wp_head', function () {
	$fonts = array( 'rammetto-one-latin-400-normal.woff2', 'figtree-latin-400-normal.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( CDJE38_THEME_URI . '/assets/fonts/' . $font )
		);
	}
}, 1 );

