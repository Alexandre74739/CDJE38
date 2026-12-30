<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

function cdje38_version_fichier(string $chemin): string
{
	$fichier = CDJE38_THEME_DIR . $chemin;
	$horodatage = file_exists($fichier) ? filemtime($fichier) : false;
	return $horodatage ? (string) $horodatage : CDJE38_THEME_VERSION;
}

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'cdje38-main',
		CDJE38_THEME_URI . '/assets/css/main.css',
		array(),
		cdje38_version_fichier('/assets/css/main.css')
	);

	wp_enqueue_script(
		'motion',
		CDJE38_THEME_URI . '/assets/js/vendor/motion/motion.js',
		array(),
		'15.0.3',
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_enqueue_script(
		'cdje38-main',
		CDJE38_THEME_URI . '/assets/js/main.js',
		array('motion'),
		cdje38_version_fichier('/assets/js/main.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_enqueue_script(
		'cdje38-affiche-agrandie',
		CDJE38_THEME_URI . '/assets/js/affiche-agrandie.js',
		array('motion'),
		cdje38_version_fichier('/assets/js/affiche-agrandie.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_enqueue_script(
		'cdje38-haut-de-page',
		CDJE38_THEME_URI . '/assets/js/haut-de-page.js',
		array('motion'),
		cdje38_version_fichier('/assets/js/haut-de-page.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	if (is_front_page()) {
		wp_enqueue_script(
			'cdje38-bandeau-accueil',
			CDJE38_THEME_URI . '/assets/js/bandeau-accueil.js',
			array('motion'),
			cdje38_version_fichier('/assets/js/bandeau-accueil.js'),
			array('strategy' => 'defer', 'in_footer' => true)
		);
	}

	wp_register_script(
		'cdje38-pixels',
		CDJE38_THEME_URI . '/assets/js/pixels.js',
		array(),
		cdje38_version_fichier('/assets/js/pixels.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_script(
		'cdje38-apparition',
		CDJE38_THEME_URI . '/assets/js/apparition.js',
		array('motion'),
		cdje38_version_fichier('/assets/js/apparition.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_script(
		'cdje38-hero-comite',
		CDJE38_THEME_URI . '/assets/js/hero-comite.js',
		array('motion'),
		cdje38_version_fichier('/assets/js/hero-comite.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_script(
		'cdje38-bibliotheque',
		CDJE38_THEME_URI . '/assets/js/bibliotheque.js',
		array('motion', 'cdje38-menu-deroulant'),
		cdje38_version_fichier('/assets/js/bibliotheque.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_script(
		'cdje38-parcours',
		CDJE38_THEME_URI . '/assets/js/parcours.js',
		array('motion'),
		cdje38_version_fichier('/assets/js/parcours.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_script(
		'cdje38-classement',
		CDJE38_THEME_URI . '/assets/js/classement.js',
		array(),
		cdje38_version_fichier('/assets/js/classement.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_style(
		'leaflet',
		CDJE38_THEME_URI . '/assets/js/vendor/leaflet/leaflet.css',
		array(),
		'1.9.4'
	);

	wp_register_script(
		'leaflet',
		CDJE38_THEME_URI . '/assets/js/vendor/leaflet/leaflet.js',
		array(),
		'1.9.4',
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_script(
		'cdje38-carte-clubs',
		CDJE38_THEME_URI . '/assets/js/carte-clubs.js',
		array('leaflet', 'cdje38-menu-deroulant'),
		cdje38_version_fichier('/assets/js/carte-clubs.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	wp_register_script(
		'cdje38-menu-deroulant',
		CDJE38_THEME_URI . '/assets/js/menu-deroulant.js',
		array(),
		cdje38_version_fichier('/assets/js/menu-deroulant.js'),
		array('strategy' => 'defer', 'in_footer' => true)
	);

	if (is_home()) {
		wp_enqueue_script(
			'cdje38-agenda',
			CDJE38_THEME_URI . '/assets/js/agenda.js',
			array('motion', 'cdje38-menu-deroulant'),
			cdje38_version_fichier('/assets/js/agenda.js'),
			array('strategy' => 'defer', 'in_footer' => true)
		);
	}

	if (is_singular('cdje_club')) {
		wp_enqueue_style('leaflet');
		wp_enqueue_script('cdje38-carte-clubs');
	}
});

add_action('wp_head', function () {
	$fonts = array('rammetto-one-latin-400-normal.woff2', 'figtree-latin-400-normal.woff2');
	foreach ($fonts as $font) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url(CDJE38_THEME_URI . '/assets/fonts/' . $font)
		);
	}
}, 1);

