<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_PARTENAIRE = 'cdje_partenaire';

add_action( 'init', function () {
	register_post_type(
		CDJE38_CORE_PARTENAIRE,
		array(
			'labels'          => array(
				'name'                  => __( 'Partenaires', 'cdje38-core' ),
				'singular_name'         => __( 'Partenaire', 'cdje38-core' ),
				'menu_name'             => __( 'Partenaires', 'cdje38-core' ),
				'add_new'               => __( 'Ajouter un partenaire', 'cdje38-core' ),
				'add_new_item'          => __( 'Ajouter un partenaire', 'cdje38-core' ),
				'edit_item'             => __( 'Modifier le partenaire', 'cdje38-core' ),
				'new_item'              => __( 'Nouveau partenaire', 'cdje38-core' ),
				'search_items'          => __( 'Rechercher un partenaire', 'cdje38-core' ),
				'not_found'             => __( 'Aucun partenaire.', 'cdje38-core' ),
				'not_found_in_trash'    => __( 'Aucun partenaire dans la corbeille.', 'cdje38-core' ),
				'all_items'             => __( 'Tous les partenaires', 'cdje38-core' ),
				'featured_image'        => __( 'Logo du partenaire', 'cdje38-core' ),
				'set_featured_image'    => __( 'Choisir le logo', 'cdje38-core' ),
				'remove_featured_image' => __( 'Retirer le logo', 'cdje38-core' ),
				'use_featured_image'    => __( 'Utiliser comme logo', 'cdje38-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => CDJE38_CORE_PAGE_PIED,
			'show_in_rest'    => true,
			'supports'        => array( 'title', 'thumbnail', 'page-attributes' ),
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts'       => 'manage_options',
				'edit_posts'         => 'manage_options',
				'edit_others_posts'  => 'manage_options',
				'publish_posts'      => 'manage_options',
				'delete_posts'       => 'manage_options',
				'read_private_posts' => 'manage_options',
			),
			'map_meta_cap'    => true,
		)
	);

	register_post_meta(
		CDJE38_CORE_PARTENAIRE,
		'_cdje_site',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => false,
			'sanitize_callback' => 'cdje38_core_nettoyer_site_partenaire',
			'auth_callback'     => function ( $autorise, $cle_meta, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
} );

function cdje38_core_nettoyer_site_partenaire( $valeur ): string {
	$valeur = trim( (string) $valeur );
	return wp_http_validate_url( $valeur ) ? esc_url_raw( $valeur, array( 'http', 'https' ) ) : '';
}

add_action( 'add_meta_boxes_' . CDJE38_CORE_PARTENAIRE, function () {
	add_meta_box(
		'cdje38-partenaire',
		__( 'Site du partenaire', 'cdje38-core' ),
		'cdje38_core_afficher_boite_partenaire',
		CDJE38_CORE_PARTENAIRE,
		'normal',
		'high'
	);
} );

function cdje38_core_afficher_boite_partenaire( WP_Post $post ): void {
	wp_nonce_field( 'cdje38_partenaire_' . $post->ID, 'cdje38_partenaire_nonce' );
	printf(
		'<p><label for="cdje38-partenaire-site">%1$s</label></p><p><input type="url" id="cdje38-partenaire-site" name="cdje38_partenaire_site" value="%2$s" class="large-text" placeholder="https://"></p><p class="description">%3$s</p>',
		esc_html__( 'Adresse du site, ouverte au clic sur le logo dans le pied de page', 'cdje38-core' ),
		esc_attr( (string) get_post_meta( $post->ID, '_cdje_site', true ) ),
		esc_html__( 'Le logo se choisit dans la boîte « Logo du partenaire », dans sa version en couleur, sans le modifier. Le champ « Ordre » des attributs règle sa place : le plus petit nombre passe en premier.', 'cdje38-core' )
	);
}

add_action( 'save_post_' . CDJE38_CORE_PARTENAIRE, function ( int $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['cdje38_partenaire_nonce'], $_POST['cdje38_partenaire_site'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['cdje38_partenaire_nonce'] ) ), 'cdje38_partenaire_' . $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$site = cdje38_core_nettoyer_site_partenaire( wp_unslash( $_POST['cdje38_partenaire_site'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- adresse validée par la fonction de nettoyage.
	if ( '' === $site ) {
		delete_post_meta( $post_id, '_cdje_site' );
		return;
	}
	update_post_meta( $post_id, '_cdje_site', $site );
} );

add_action( 'added_post_meta', 'cdje38_core_ranger_logo_partenaire', 10, 4 );
add_action( 'updated_post_meta', 'cdje38_core_ranger_logo_partenaire', 10, 4 );

function cdje38_core_ranger_logo_partenaire( $meta_id, $post_id, $cle, $valeur ): void {
	$id_logo = (int) $valeur;
	if ( '_thumbnail_id' !== $cle || ! $id_logo || CDJE38_CORE_PARTENAIRE !== get_post_type( (int) $post_id ) ) {
		return;
	}
	if ( wp_get_object_terms( $id_logo, CDJE38_CORE_DOSSIER, array( 'fields' => 'ids' ) ) ) {
		return;
	}
	cdje38_core_ranger_media( $id_logo, array( __( 'Identité visuelle', 'cdje38-core' ), __( 'Partenaires', 'cdje38-core' ) ) );
}

function cdje38_core_partenaires(): array {
	$partenaires = get_posts(
		array(
			'post_type'      => CDJE38_CORE_PARTENAIRE,
			'post_status'    => 'publish',
			'posts_per_page' => 30,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
	$liste = array();
	foreach ( $partenaires as $partenaire ) {
		$id_logo = (int) get_post_thumbnail_id( $partenaire );
		if ( ! $id_logo ) {
			continue;
		}
		$liste[] = array(
			'nom'  => html_entity_decode( wp_strip_all_tags( get_the_title( $partenaire ) ), ENT_QUOTES, 'UTF-8' ),
			'logo' => $id_logo,
			'site' => (string) get_post_meta( $partenaire->ID, '_cdje_site', true ),
		);
	}
	return $liste;
}

add_action( 'pre_get_posts', function ( WP_Query $requete ) {
	if ( ! is_admin() || ! $requete->is_main_query() || CDJE38_CORE_PARTENAIRE !== $requete->get( 'post_type' ) || $requete->get( 'orderby' ) ) {
		return;
	}
	$requete->set(
		'orderby',
		array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		)
	);
} );

add_filter( 'manage_' . CDJE38_CORE_PARTENAIRE . '_posts_columns', function ( array $colonnes ): array {
	$nouvelles = array();
	foreach ( $colonnes as $cle => $libelle ) {
		if ( 'title' === $cle ) {
			$nouvelles['cdje_logo'] = __( 'Logo', 'cdje38-core' );
		}
		$nouvelles[ $cle ] = $libelle;
		if ( 'title' === $cle ) {
			$nouvelles['cdje_site']  = __( 'Site', 'cdje38-core' );
			$nouvelles['cdje_ordre'] = __( 'Ordre', 'cdje38-core' );
		}
	}
	unset( $nouvelles['date'] );
	return $nouvelles;
} );

add_action( 'manage_' . CDJE38_CORE_PARTENAIRE . '_posts_custom_column', function ( string $colonne, int $post_id ) {
	if ( 'cdje_logo' === $colonne ) {
		$id_logo = (int) get_post_thumbnail_id( $post_id );
		echo $id_logo
			? wp_get_attachment_image( $id_logo, 'thumbnail', false, array( 'style' => 'width:auto;max-width:96px;height:40px;object-fit:contain' ) )
			: esc_html__( 'Aucun logo : non affiché', 'cdje38-core' );
		return;
	}
	if ( 'cdje_site' === $colonne ) {
		echo esc_html( (string) get_post_meta( $post_id, '_cdje_site', true ) );
		return;
	}
	if ( 'cdje_ordre' === $colonne ) {
		echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
	}
}, 10, 2 );

add_filter( 'admin_post_thumbnail_html', function ( string $contenu, int $post_id ): string {
	if ( CDJE38_CORE_PARTENAIRE !== get_post_type( $post_id ) ) {
		return $contenu;
	}
	return $contenu . sprintf(
		'<p class="description">%s</p>',
		esc_html__( 'PNG, JPG ou SVG, en couleur, idéalement sur fond transparent et sans marges autour. Le thème le place sur une petite tuile blanche et ajuste sa taille.', 'cdje38-core' )
	);
}, 10, 2 );
