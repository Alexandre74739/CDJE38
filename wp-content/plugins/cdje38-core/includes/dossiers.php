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

function cdje38_core_bibliotheque( int $dossier_racine ): array {
	$racine = get_term( $dossier_racine, CDJE38_CORE_DOSSIER );
	if ( ! $racine instanceof WP_Term ) {
		return array();
	}
	$dossiers = get_terms(
		array(
			'taxonomy'   => CDJE38_CORE_DOSSIER,
			'parent'     => $racine->term_id,
			'hide_empty' => true,
		)
	);
	$dossiers = is_array( $dossiers ) ? $dossiers : array();
	usort( $dossiers, 'cdje38_core_comparer_dossiers' );
	$groupes = array();
	foreach ( array_merge( array( $racine ), $dossiers ) as $dossier ) {
		$documents = cdje38_core_documents_du_dossier( $dossier->term_id );
		if ( ! $documents ) {
			continue;
		}
		$groupes[] = array(
			'nom'         => $dossier->name,
			'slug'        => $dossier->slug,
			'description' => $dossier->description,
			'documents'   => $documents,
		);
	}
	return $groupes;
}

function cdje38_core_annee_du_dossier( WP_Term $dossier ): int {
	return preg_match( '/(19|20)\d{2}/', $dossier->name, $annee ) ? (int) $annee[0] : PHP_INT_MAX;
}

function cdje38_core_comparer_dossiers( WP_Term $premier, WP_Term $second ): int {
	return array( cdje38_core_annee_du_dossier( $second ), $premier->name ) <=> array( cdje38_core_annee_du_dossier( $premier ), $second->name );
}

function cdje38_core_documents_du_dossier( int $dossier ): array {
	$fichiers = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
			'tax_query'      => array(
				array(
					'taxonomy'         => CDJE38_CORE_DOSSIER,
					'terms'            => $dossier,
					'include_children' => false,
				),
			),
		)
	);
	$documents = array();
	foreach ( $fichiers as $fichier ) {
		$chemin      = get_attached_file( $fichier->ID );
		$documents[] = array(
			'id'          => $fichier->ID,
			'titre'       => get_the_title( $fichier ),
			'description' => $fichier->post_excerpt,
			'url'         => wp_get_attachment_url( $fichier->ID ),
			'format'      => strtoupper( (string) pathinfo( (string) $chemin, PATHINFO_EXTENSION ) ),
			'taille'      => $chemin && file_exists( $chemin ) ? (int) filesize( $chemin ) : 0,
			'pages'       => cdje38_core_nombre_de_pages( $fichier->ID, (string) $chemin ),
		);
	}
	return $documents;
}

function cdje38_core_nombre_de_pages( int $fichier, string $chemin ): int {
	$pages = get_post_meta( $fichier, '_cdje_nombre_pages', true );
	if ( '' !== $pages ) {
		return (int) $pages;
	}
	$pages = 0;
	if ( 'application/pdf' === get_post_mime_type( $fichier ) && $chemin && file_exists( $chemin ) ) {
		$contenu = (string) file_get_contents( $chemin ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local de la médiathèque.
		$pages   = (int) preg_match_all( '/\/Type\s*\/Page(?![a-zA-Z])/', $contenu );
	}
	update_post_meta( $fichier, '_cdje_nombre_pages', $pages );
	return $pages;
}

add_action(
	'attachment_updated',
	function ( int $fichier ): void {
		delete_post_meta( $fichier, '_cdje_nombre_pages' );
	}
);

add_filter(
	'attachment_fields_to_edit',
	function ( array $champs, WP_Post $fichier ): array {
		unset( $champs[ CDJE38_CORE_DOSSIER ] );
		$ecran = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $ecran || 'post' !== $ecran->base ) {
			$taxonomie = get_taxonomy( CDJE38_CORE_DOSSIER );
			if ( $taxonomie && current_user_can( $taxonomie->cap->assign_terms ) ) {
				$champs['cdje38_dossiers'] = array(
					'label' => __( 'Dossiers', 'cdje38-core' ),
					'input' => 'html',
					'html'  => cdje38_core_cases_dossiers( $fichier->ID ),
				);
			}
		}
		$champs['cdje38_position'] = array(
			'label' => __( 'Position', 'cdje38-core' ),
			'input' => 'html',
			'html'  => sprintf(
				'<input type="number" min="0" step="1" class="small-text" id="attachments-%1$d-cdje38_position" name="attachments[%1$d][cdje38_position]" value="%2$d">',
				$fichier->ID,
				(int) $fichier->menu_order
			),
			'helps' => __( 'Ordre dans le dossier sur la page Documents : du plus petit au plus grand nombre, puis dans l’ordre d’envoi.', 'cdje38-core' ),
		);
		return $champs;
	},
	10,
	2
);

function cdje38_core_cases_dossiers( int $fichier ): string {
	$dossiers = get_terms(
		array(
			'taxonomy'   => CDJE38_CORE_DOSSIER,
			'hide_empty' => false,
			'orderby'    => 'name',
		)
	);
	if ( is_wp_error( $dossiers ) || ! $dossiers ) {
		return esc_html__( 'Aucun dossier. Créez-en dans Médias > Dossiers.', 'cdje38-core' );
	}
	$enfants = array();
	foreach ( $dossiers as $dossier ) {
		$enfants[ $dossier->parent ][] = $dossier;
	}
	$coches = wp_get_object_terms( $fichier, CDJE38_CORE_DOSSIER, array( 'fields' => 'ids' ) );
	$coches = is_wp_error( $coches ) ? array() : array_map( 'intval', $coches );
	$html   = sprintf( '<input type="hidden" name="attachments[%d][cdje38_dossiers][]" value="0">', $fichier );
	$html  .= '<ul class="cdje38-cases-dossiers">' . cdje38_core_branche_dossiers( $enfants, 0, 0, $fichier, $coches ) . '</ul>';
	return $html;
}

function cdje38_core_branche_dossiers( array $enfants, int $parent, int $profondeur, int $fichier, array $coches ): string {
	$html = '';
	foreach ( $enfants[ $parent ] ?? array() as $dossier ) {
		$html .= sprintf(
			'<li style="padding-left:%1$dpx"><label><input type="checkbox" name="attachments[%2$d][cdje38_dossiers][]" value="%3$d"%4$s> %5$s</label></li>',
			$profondeur * 18,
			$fichier,
			$dossier->term_id,
			checked( in_array( $dossier->term_id, $coches, true ), true, false ),
			esc_html( $dossier->name )
		);
		$html .= cdje38_core_branche_dossiers( $enfants, $dossier->term_id, $profondeur + 1, $fichier, $coches );
	}
	return $html;
}

add_filter(
	'attachment_fields_to_save',
	function ( array $fichier, array $saisie ): array {
		if ( ! current_user_can( 'edit_post', $fichier['ID'] ) ) {
			return $fichier;
		}
		if ( isset( $saisie['cdje38_position'] ) ) {
			$fichier['menu_order'] = absint( $saisie['cdje38_position'] );
		}
		$taxonomie = get_taxonomy( CDJE38_CORE_DOSSIER );
		if ( isset( $saisie['cdje38_dossiers'] ) && $taxonomie && current_user_can( $taxonomie->cap->assign_terms ) ) {
			$dossiers = array_values( array_filter( array_map( 'absint', (array) $saisie['cdje38_dossiers'] ) ) );
			wp_set_object_terms( $fichier['ID'], $dossiers, CDJE38_CORE_DOSSIER );
		}
		return $fichier;
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	function (): void {
		wp_add_inline_style( 'media-views', '.cdje38-cases-dossiers{max-height:220px;margin:0;padding:6px 8px;overflow-y:auto;border:1px solid #dcdcde;border-radius:4px;background:#fff}.cdje38-cases-dossiers li{margin:0}.cdje38-cases-dossiers label{display:block;padding:6px 0}' );
	}
);
