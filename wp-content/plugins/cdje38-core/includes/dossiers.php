<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_DOSSIER = 'cdje_dossier';

add_action( 'init', function () {
	register_taxonomy(
		CDJE38_CORE_DOSSIER,
		'attachment',
		array(
			'labels'                => array(
				'name'          => __( 'Dossiers', 'cdje38-core' ),
				'singular_name' => __( 'Dossier', 'cdje38-core' ),
				'menu_name'     => __( 'Dossiers', 'cdje38-core' ),
				'all_items'     => __( 'Tous les dossiers', 'cdje38-core' ),
				'add_new_item'  => __( 'Ajouter un dossier', 'cdje38-core' ),
				'edit_item'     => __( 'Modifier le dossier', 'cdje38-core' ),
				'parent_item'   => __( 'Dossier parent', 'cdje38-core' ),
				'search_items'  => __( 'Rechercher un dossier', 'cdje38-core' ),
				'not_found'     => __( 'Aucun dossier.', 'cdje38-core' ),
			),
			'hierarchical'          => true,
			'public'                => false,
			'show_ui'               => true,
			'show_admin_column'     => true,
			'show_in_rest'          => true,
			'query_var'             => true,
			'rewrite'               => false,
			'update_count_callback' => '_update_generic_term_count',
			'capabilities'          => array(
				'manage_terms' => 'upload_files',
				'edit_terms'   => 'upload_files',
				'delete_terms' => 'manage_options',
				'assign_terms' => 'upload_files',
			),
		)
	);
} );

function cdje38_core_dossier( string $nom, int $parent = 0 ): int {
	$existant = term_exists( $nom, CDJE38_CORE_DOSSIER, $parent );
	if ( $existant ) {
		return (int) $existant['term_id'];
	}
	$cree = wp_insert_term( $nom, CDJE38_CORE_DOSSIER, array( 'parent' => $parent ) );
	return is_wp_error( $cree ) ? 0 : (int) $cree['term_id'];
}

function cdje38_core_ranger_media( int $attachment_id, array $chemin ): void {
	$parent = 0;
	foreach ( $chemin as $nom ) {
		$parent = cdje38_core_dossier( $nom, $parent );
		if ( ! $parent ) {
			return;
		}
	}
	wp_set_object_terms( $attachment_id, array( $parent ), CDJE38_CORE_DOSSIER );
}

function cdje38_core_ranger_affiche( int $post_id, int $attachment_id ): void {
	if ( ! $attachment_id || CDJE38_CORE_EVENEMENT !== get_post_type( $post_id ) || wp_get_object_terms( $attachment_id, CDJE38_CORE_DOSSIER, array( 'fields' => 'ids' ) ) ) {
		return;
	}
	$debut = (string) get_post_meta( $post_id, '_cdje_date_debut', true );
	cdje38_core_ranger_media( $attachment_id, array_filter( array( __( 'Affiches de tournois', 'cdje38-core' ), $debut ? substr( $debut, 0, 4 ) : '' ) ) );
}

add_action( 'added_post_meta', 'cdje38_core_ranger_affiche_meta', 10, 4 );
add_action( 'updated_post_meta', 'cdje38_core_ranger_affiche_meta', 10, 4 );

function cdje38_core_ranger_affiche_meta( $meta_id, $post_id, $cle, $valeur ): void {
	if ( '_thumbnail_id' === $cle ) {
		cdje38_core_ranger_affiche( (int) $post_id, (int) $valeur );
	}
}

add_filter( 'ajax_query_attachments_args', function ( array $args ): array {
	$dossier = isset( $_REQUEST['query']['cdje_dossier'] ) ? sanitize_title( wp_unslash( $_REQUEST['query']['cdje_dossier'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- filtre de lecture de la médiathèque, nonce vérifié par WordPress.
	if ( $dossier && term_exists( $dossier, CDJE38_CORE_DOSSIER ) ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery -- filtre de la médiathèque.
			array(
				'taxonomy' => CDJE38_CORE_DOSSIER,
				'field'    => 'slug',
				'terms'    => $dossier,
			),
		);
	}
	return $args;
} );

add_action( 'restrict_manage_posts', function ( string $type ) {
	if ( 'attachment' !== $type ) {
		return;
	}
	wp_dropdown_categories(
		array(
			'taxonomy'        => CDJE38_CORE_DOSSIER,
			'name'            => CDJE38_CORE_DOSSIER,
			'value_field'     => 'slug',
			'show_option_all' => __( 'Tous les dossiers', 'cdje38-core' ),
			'hierarchical'    => true,
			'hide_empty'      => false,
			'show_count'      => true,
			'selected'        => isset( $_GET[ CDJE38_CORE_DOSSIER ] ) ? sanitize_title( wp_unslash( $_GET[ CDJE38_CORE_DOSSIER ] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- filtre de liste en lecture.
		)
	);
} );

add_action( 'wp_enqueue_media', function () {
	if ( ! current_user_can( 'upload_files' ) ) {
		return;
	}
	$dossiers = get_terms( array( 'taxonomy' => CDJE38_CORE_DOSSIER, 'hide_empty' => false, 'orderby' => 'name' ) );
	if ( is_wp_error( $dossiers ) ) {
		return;
	}
	$liste = array();
	foreach ( $dossiers as $dossier ) {
		$ancetres = array_reverse( get_ancestors( $dossier->term_id, CDJE38_CORE_DOSSIER, 'taxonomy' ) );
		$noms     = array_map(
			function ( int $id ): string {
				return (string) get_term_field( 'name', $id, CDJE38_CORE_DOSSIER );
			},
			$ancetres
		);
		$noms[]  = $dossier->name;
		$liste[] = array( 'slug' => $dossier->slug, 'nom' => implode( ' / ', $noms ) );
	}
	usort(
		$liste,
		function ( array $a, array $b ): int {
			return strcmp( $a['nom'], $b['nom'] );
		}
	);
	wp_add_inline_script(
		'media-views',
		'window.cdje38Dossiers = ' . wp_json_encode( $liste ) . ';' . file_get_contents( CDJE38_CORE_DIR . 'assets/dossiers-media.js' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local de l'extension.
		'after'
	);
} );
