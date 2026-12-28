<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	wp_register_script(
		'cdje38-blocs-editeur',
		CDJE38_THEME_URI . '/assets/js/blocs-editeur.js',
		array( 'wp-blocks', 'wp-block-editor', 'wp-element', 'wp-components', 'wp-server-side-render', 'wp-data' ),
		cdje38_version_fichier( '/assets/js/blocs-editeur.js' ),
		true
	);

	register_block_type( CDJE38_THEME_DIR . '/blocs/logo-anime' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/prochains-tournois' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/dernieres-actualites' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/carte-clubs' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/liste-clubs' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/photos-comite' );

	register_block_style(
		'core/button',
		array(
			'name'  => 'dore',
			'label' => __( 'Doré', 'cdje38' ),
		)
	);
} );

add_filter( 'render_block_core/group', function ( string $contenu, array $bloc ): string {
	$classes = ' ' . ( $bloc['attrs']['className'] ?? '' ) . ' ';
	if ( str_contains( $classes, ' bandeau ' ) ) {
		$decor = 'cdje38_damier_bandeau';
	} elseif ( str_contains( $classes, ' comite ' ) ) {
		$decor = 'cdje38_pixels_cotes';
	} else {
		return $contenu;
	}
	ob_start();
	$decor();
	$fond = (string) ob_get_clean();
	return (string) preg_replace( '/^(\s*<[a-z]+[^>]*>)/', '$1' . str_replace( '$', '\$', $fond ), $contenu, 1 );
}, 10, 2 );

add_action( 'enqueue_block_editor_assets', function () {
	$id_du_logo = (int) get_theme_mod( 'cdje38_logo_accueil' );
	wp_add_inline_script(
		'cdje38-blocs-editeur',
		'window.cdje38Blocs = ' . wp_json_encode(
			array(
				'logo'  => $id_du_logo ? wp_get_attachment_url( $id_du_logo ) : '',
				'types' => cdje38_types_evenement_editeur(),
			)
		) . ';',
		'before'
	);
} );

function cdje38_types_evenement_editeur(): array {
	if ( ! taxonomy_exists( 'cdje_type' ) ) {
		return array();
	}
	$termes = get_terms( array( 'taxonomy' => 'cdje_type', 'hide_empty' => false ) );
	if ( is_wp_error( $termes ) ) {
		return array();
	}
	return array_map(
		function ( WP_Term $terme ): array {
			return array( 'slug' => $terme->slug, 'nom' => $terme->name );
		},
		$termes
	);
}
