<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

function cdje38_core_dernieres_actualites( int $nombre = 4 ): array {
	$nombre     = max( 1, $nombre );
	$epingles   = array_map( 'absint', (array) get_option( 'sticky_posts', array() ) );
	$a_la_une   = array();
	if ( $epingles ) {
		$a_la_une = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'post__in'            => $epingles,
				'posts_per_page'      => 1,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'ignore_sticky_posts' => true,
			)
		);
	}
	if ( count( $a_la_une ) >= $nombre ) {
		return $a_la_une;
	}
	$suivantes = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $nombre - count( $a_la_une ),
			'post__not_in'        => wp_list_pluck( $a_la_une, 'ID' ),
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
		)
	);
	return array_merge( $a_la_une, $suivantes );
}

function cdje38_core_actualites_du_bureau( int $nombre = 3 ): array {
	$membres_du_bureau = get_users(
		array(
			'capability' => 'manage_options',
			'fields'     => 'ID',
		)
	);
	if ( ! $membres_du_bureau ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'           => array( 'post', CDJE38_CORE_EVENEMENT ),
			'post_status'         => 'publish',
			'author__in'          => array_map( 'intval', $membres_du_bureau ),
			'posts_per_page'      => max( 1, $nombre ),
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

function cdje38_core_page_actualites(): ?WP_Post {
	$page = get_post( (int) get_option( 'page_for_posts' ) );
	return $page instanceof WP_Post && 'publish' === $page->post_status ? $page : null;
}

function cdje38_core_rubriques_actualites(): array {
	$page = cdje38_core_page_actualites();
	if ( ! $page ) {
		return array();
	}
	$rubriques = array();
	foreach ( get_pages( array( 'parent' => $page->ID, 'post_status' => 'publish', 'sort_column' => 'menu_order,post_title' ) ) as $enfant ) {
		$rubriques[ $enfant->post_name ] = $enfant;
	}
	return $rubriques;
}

function cdje38_core_types_actualites(): array {
	$types = taxonomy_exists( 'cdje_type' ) ? get_terms( array( 'taxonomy' => 'cdje_type', 'hide_empty' => true ) ) : array();
	return is_wp_error( $types ) ? array() : $types;
}

function cdje38_core_nature_filtre( string $filtre ): string {
	if ( '' === $filtre ) {
		return '';
	}
	if ( isset( cdje38_core_rubriques_actualites()[ $filtre ] ) ) {
		return 'rubrique';
	}
	return term_exists( $filtre, 'cdje_type' ) ? 'type' : '';
}

function cdje38_core_rubrique_a_du_contenu( string $rubrique ): bool {
	$categorie = get_term_by( 'slug', $rubrique, 'category' );
	return $categorie && $categorie->count > 0;
}

function cdje38_core_filtres_actualites(): array {
	$filtre    = sanitize_title( (string) get_query_var( 'rubrique' ) );
	$saison    = (string) get_query_var( 'saison' );
	$recherche = trim( sanitize_text_field( (string) get_query_var( 'recherche' ) ) );
	$nature    = cdje38_core_nature_filtre( $filtre );
	return array(
		'filtre'    => $nature ? $filtre : '',
		'nature'    => $nature,
		'saison'    => cdje38_core_saison_valide( $saison ) ? $saison : cdje38_core_saison_de( current_time( 'Y-m-d' ) ),
		'recherche' => mb_substr( $recherche, 0, 80 ),
	);
}

function cdje38_core_lien_actualites( array $filtres = array() ): string {
	$page = cdje38_core_page_actualites();
	$lien = $page ? (string) get_permalink( $page ) : home_url( '/' );
	if ( ! empty( $filtres['filtre'] ) ) {
		$lien = trailingslashit( $lien ) . rawurlencode( $filtres['filtre'] ) . '/';
	}
	$arguments = array();
	if ( ! empty( $filtres['saison'] ) && cdje38_core_saison_de( current_time( 'Y-m-d' ) ) !== $filtres['saison'] ) {
		$arguments['saison'] = $filtres['saison'];
	}
	if ( ! empty( $filtres['recherche'] ) ) {
		$arguments['recherche'] = rawurlencode( $filtres['recherche'] );
	}
	return $arguments ? add_query_arg( $arguments, $lien ) : $lien;
}

function cdje38_core_saisons_actualites(): array {
	global $wpdb;
	$articles  = $wpdb->get_row( $wpdb->prepare( "SELECT MIN(post_date) AS premiere, MAX(post_date) AS derniere FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type = %s", 'post' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- deux dates, requête légère.
	$evenements = $wpdb->get_row( $wpdb->prepare( "SELECT MIN(m.meta_value) AS premiere, MAX(m.meta_value) AS derniere FROM {$wpdb->postmeta} m INNER JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = %s AND p.post_type = %s AND p.post_status = 'publish'", '_cdje_date_debut', CDJE38_CORE_EVENEMENT ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- deux dates, requête légère.
	$annees    = array( (int) substr( cdje38_core_saison_de( current_time( 'Y-m-d' ) ), 0, 4 ) );
	foreach ( array( $articles, $evenements ) as $bornes ) {
		foreach ( array( 'premiere', 'derniere' ) as $borne ) {
			if ( $bornes && $bornes->$borne ) {
				$annees[] = (int) substr( cdje38_core_saison_de( (string) $bornes->$borne ), 0, 4 );
			}
		}
	}
	$saisons = array();
	for ( $annee = max( $annees ); $annee >= min( $annees ); $annee-- ) {
		$saisons[] = $annee . '-' . ( $annee + 1 );
	}
	return $saisons;
}

function cdje38_core_variables_actualites( array $variables ): array {
	$variables[] = 'rubrique';
	return $variables;
}
add_filter( 'query_vars', 'cdje38_core_variables_actualites' );

function cdje38_core_regles_actualites(): void {
	$page = (int) get_option( 'page_for_posts' );
	add_rewrite_rule( '^actualites/page/?([0-9]{1,})/?$', 'index.php?page_id=' . $page . '&paged=$matches[1]', 'top' );
	add_rewrite_rule( '^actualites/(?!page/)([^/]+)/page/?([0-9]{1,})/?$', 'index.php?page_id=' . $page . '&rubrique=$matches[1]&paged=$matches[2]', 'top' );
	add_rewrite_rule( '^actualites/(?!page/)([^/]+)/(?!(?:page|feed)/?$)([^/]+)/?$', 'index.php?category_name=$matches[1]&name=$matches[2]', 'top' );
	add_rewrite_rule( '^actualites/(?!page/)([^/]+)/?$', 'index.php?page_id=' . $page . '&rubrique=$matches[1]', 'top' );
}
add_action( 'init', 'cdje38_core_regles_actualites' );

function cdje38_core_redirections_actualites(): void {
	if ( is_post_type_archive( CDJE38_CORE_EVENEMENT ) ) {
		$type = sanitize_title( (string) get_query_var( 'type_evenement' ) );
		if ( ! $type && isset( $_GET['type_evenement'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- simple filtre d'affichage.
			$type = sanitize_title( wp_unslash( (string) $_GET['type_evenement'] ) ); // phpcs:ignore WordPress.Security.NonceVerification -- simple filtre d'affichage.
		}
		$saison    = (string) get_query_var( 'saison' );
		$recherche = trim( sanitize_text_field( (string) get_query_var( 'recherche' ) ) );
		wp_safe_redirect(
			cdje38_core_lien_actualites(
				array(
					'filtre'    => term_exists( $type, 'cdje_type' ) ? $type : '',
					'saison'    => cdje38_core_saison_valide( $saison ) ? $saison : '',
					'recherche' => mb_substr( $recherche, 0, 80 ),
				)
			),
			301
		);
		exit;
	}
	if ( ! is_home() || '' === (string) get_query_var( 'rubrique' ) || '' !== cdje38_core_filtres_actualites()['filtre'] ) {
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'cdje38_core_redirections_actualites' );

function cdje38_core_requete_actualites( WP_Query $requete ): void {
	if ( is_admin() || ! $requete->is_main_query() || ! $requete->is_home() ) {
		return;
	}
	$filtres = cdje38_core_filtres_actualites();
	$requete->set( 'post_type', array( 'post', CDJE38_CORE_EVENEMENT ) );
	if ( 'rubrique' === $filtres['nature'] ) {
		$requete->set( 'post_type', 'post' );
		$requete->set( 'category_name', $filtres['filtre'] );
	} elseif ( 'type' === $filtres['nature'] ) {
		$requete->set( 'post_type', CDJE38_CORE_EVENEMENT );
		$requete->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'cdje_type',
					'field'    => 'slug',
					'terms'    => $filtres['filtre'],
				),
			)
		);
	}
	if ( $filtres['recherche'] ) {
		$requete->set( 'cdje38_recherche', $filtres['recherche'] );
	}
	$requete->set( 'cdje38_fil_actualites', 'toutes' === $filtres['saison'] ? 'toutes' : $filtres['saison'] );
	$requete->set( 'posts_per_page', 10 );
	$requete->set( 'ignore_sticky_posts', true );
}
add_action( 'pre_get_posts', 'cdje38_core_requete_actualites' );

function cdje38_core_clauses_actualites( array $clauses, WP_Query $requete ): array {
	$saison = (string) $requete->get( 'cdje38_fil_actualites' );
	if ( '' === $saison ) {
		return $clauses;
	}
	global $wpdb;
	$reference = "COALESCE( cdje_debut.meta_value, DATE( {$wpdb->posts}.post_date ) )";
	$fin       = "COALESCE( cdje_fin.meta_value, cdje_debut.meta_value, DATE( {$wpdb->posts}.post_date ) )";
	$a_venir   = $wpdb->prepare( "( {$wpdb->posts}.post_type = %s AND {$fin} >= %s )", CDJE38_CORE_EVENEMENT, current_time( 'Y-m-d' ) );

	$clauses['join'] .= $wpdb->prepare( " LEFT JOIN {$wpdb->postmeta} cdje_debut ON ( cdje_debut.post_id = {$wpdb->posts}.ID AND cdje_debut.meta_key = %s )", '_cdje_date_debut' );
	$clauses['join'] .= $wpdb->prepare( " LEFT JOIN {$wpdb->postmeta} cdje_fin ON ( cdje_fin.post_id = {$wpdb->posts}.ID AND cdje_fin.meta_key = %s )", '_cdje_date_fin' );
	if ( 'toutes' !== $saison ) {
		$annee             = (int) substr( $saison, 0, 4 );
		$clauses['where'] .= $wpdb->prepare( " AND {$reference} BETWEEN %s AND %s", $annee . '-09-01', ( $annee + 1 ) . '-08-31' );
	}
	$clauses['orderby'] = "CASE WHEN {$a_venir} THEN 0 ELSE 1 END ASC, CASE WHEN {$a_venir} THEN {$reference} END ASC, CASE WHEN NOT {$a_venir} THEN {$reference} END DESC, {$wpdb->posts}.post_date DESC";
	return $clauses;
}
add_filter( 'posts_clauses', 'cdje38_core_clauses_actualites', 10, 2 );

add_action(
	'template_redirect',
	function () {
		if ( ! is_search() || is_admin() ) {
			return;
		}
		wp_safe_redirect(
			cdje38_core_lien_actualites(
				array(
					'saison'    => 'toutes',
					'recherche' => mb_substr( trim( get_search_query( false ) ), 0, 80 ),
				)
			),
			302
		);
		exit;
	}
);
