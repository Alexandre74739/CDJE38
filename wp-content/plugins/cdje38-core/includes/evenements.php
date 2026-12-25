<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_EVENEMENT = 'cdje_evenement';

const CDJE38_CORE_LISTES_VERSION = '1';

function cdje38_core_listes_evenement(): array {
	return array(
		'cdje_cadence'      => array(
			'nom'       => __( 'Cadences', 'cdje38-core' ),
			'singulier' => __( 'Cadence', 'cdje38-core' ),
			'slug'      => 'cadence',
			'termes'    => array( 'Classique', 'Rapide', 'Blitz' ),
		),
		'cdje_homologation' => array(
			'nom'       => __( 'Homologations', 'cdje38-core' ),
			'singulier' => __( 'Homologation', 'cdje38-core' ),
			'slug'      => 'homologation',
			'termes'    => array( 'Non homologué', 'Elo FFE', 'FIDE' ),
		),
		'cdje_licence'      => array(
			'nom'       => __( 'Licences requises', 'cdje38-core' ),
			'singulier' => __( 'Licence requise', 'cdje38-core' ),
			'slug'      => 'licence',
			'termes'    => array( 'Licence A', 'Licence B', 'Sans licence' ),
		),
		'cdje_type'         => array(
			'nom'       => __( 'Types d\'événement', 'cdje38-core' ),
			'singulier' => __( 'Type d\'événement', 'cdje38-core' ),
			'slug'      => 'type',
			'termes'    => array( 'Tournoi', 'Championnat', 'Stage', 'Autre' ),
		),
	);
}

function cdje38_core_champs_evenement(): array {
	return array(
		'_cdje_date_debut'   => array( 'libelle' => __( 'Date de début', 'cdje38-core' ), 'type' => 'date' ),
		'_cdje_date_fin'     => array( 'libelle' => __( 'Date de fin (si plusieurs jours)', 'cdje38-core' ), 'type' => 'date' ),
		'_cdje_heure'        => array( 'libelle' => __( 'Heure (ex. 9 h 30)', 'cdje38-core' ), 'type' => 'texte' ),
		'_cdje_lieu'         => array( 'libelle' => __( 'Lieu (une ligne pour la salle, une pour la rue, une pour le code postal et la ville)', 'cdje38-core' ), 'type' => 'lignes' ),
		'_cdje_ville'        => array( 'libelle' => __( 'Ville', 'cdje38-core' ), 'type' => 'texte' ),
		'_cdje_inscription'  => array( 'libelle' => __( 'Lien d\'inscription', 'cdje38-core' ), 'type' => 'url' ),
		'_cdje_appariements' => array( 'libelle' => __( 'Lien des appariements', 'cdje38-core' ), 'type' => 'url' ),
		'_cdje_resultats'    => array( 'libelle' => __( 'Lien des résultats', 'cdje38-core' ), 'type' => 'url' ),
	);
}

function cdje38_core_nettoyer_champ_evenement( string $type, $valeur ): string {
	$valeur = trim( (string) $valeur );
	return match ( $type ) {
		'date'   => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $valeur ) && wp_checkdate( (int) substr( $valeur, 5, 2 ), (int) substr( $valeur, 8, 2 ), (int) substr( $valeur, 0, 4 ), $valeur ) ? $valeur : '',
		'url'    => wp_http_validate_url( $valeur ) ? esc_url_raw( $valeur, array( 'http', 'https' ) ) : '',
		'lignes' => sanitize_textarea_field( $valeur ),
		default  => sanitize_text_field( $valeur ),
	};
}

add_action( 'init', function () {
	register_post_type(
		CDJE38_CORE_EVENEMENT,
		array(
			'labels'          => array(
				'name'               => __( 'Événements', 'cdje38-core' ),
				'singular_name'      => __( 'Événement', 'cdje38-core' ),
				'menu_name'          => __( 'Agenda', 'cdje38-core' ),
				'add_new'            => __( 'Ajouter un événement', 'cdje38-core' ),
				'add_new_item'       => __( 'Ajouter un événement', 'cdje38-core' ),
				'edit_item'          => __( 'Modifier l\'événement', 'cdje38-core' ),
				'new_item'           => __( 'Nouvel événement', 'cdje38-core' ),
				'view_item'          => __( 'Voir l\'événement', 'cdje38-core' ),
				'search_items'       => __( 'Rechercher un événement', 'cdje38-core' ),
				'not_found'          => __( 'Aucun événement.', 'cdje38-core' ),
				'not_found_in_trash' => __( 'Aucun événement dans la corbeille.', 'cdje38-core' ),
				'all_items'          => __( 'Tous les événements', 'cdje38-core' ),
			),
			'public'          => true,
			'has_archive'     => 'agenda',
			'rewrite'         => array( 'slug' => 'agenda', 'with_front' => false ),
			'menu_position'   => 5,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);

	foreach ( cdje38_core_listes_evenement() as $taxonomie => $liste ) {
		register_taxonomy(
			$taxonomie,
			CDJE38_CORE_EVENEMENT,
			array(
				'labels'            => array(
					'name'          => $liste['nom'],
					'singular_name' => $liste['singulier'],
					'menu_name'     => $liste['nom'],
					'add_new_item'  => __( 'Ajouter', 'cdje38-core' ),
					'edit_item'     => __( 'Modifier', 'cdje38-core' ),
					'search_items'  => __( 'Rechercher', 'cdje38-core' ),
					'not_found'     => __( 'Aucun élément.', 'cdje38-core' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'agenda/' . $liste['slug'], 'with_front' => false ),
				'capabilities'      => array(
					'manage_terms' => 'manage_categories',
					'edit_terms'   => 'manage_categories',
					'delete_terms' => 'manage_categories',
					'assign_terms' => 'edit_posts',
				),
			)
		);
	}

	foreach ( cdje38_core_champs_evenement() as $cle => $champ ) {
		register_post_meta(
			CDJE38_CORE_EVENEMENT,
			$cle,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => false,
				'sanitize_callback' => function ( $valeur ) use ( $champ ) {
					return cdje38_core_nettoyer_champ_evenement( $champ['type'], $valeur );
				},
				'auth_callback'     => function ( $autorise, $cle_meta, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}

	foreach ( array( '_cdje_club_id', '_cdje_pdf_id' ) as $cle ) {
		register_post_meta(
			CDJE38_CORE_EVENEMENT,
			$cle,
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => false,
				'sanitize_callback' => 'absint',
				'auth_callback'     => function ( $autorise, $cle_meta, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}

	if ( get_option( 'cdje38_core_listes_version' ) !== CDJE38_CORE_LISTES_VERSION ) {
		foreach ( cdje38_core_listes_evenement() as $taxonomie => $liste ) {
			foreach ( $liste['termes'] as $terme ) {
				if ( ! term_exists( $terme, $taxonomie ) ) {
					wp_insert_term( $terme, $taxonomie );
				}
			}
		}
		update_option( 'cdje38_core_listes_version', CDJE38_CORE_LISTES_VERSION );
	}
} );

add_action( 'add_meta_boxes_' . CDJE38_CORE_EVENEMENT, function () {
	add_meta_box(
		'cdje38-evenement',
		__( 'Informations pratiques', 'cdje38-core' ),
		'cdje38_core_afficher_boite_evenement',
		CDJE38_CORE_EVENEMENT,
		'normal',
		'high'
	);
} );

function cdje38_core_afficher_boite_evenement( WP_Post $post ): void {
	wp_nonce_field( 'cdje38_evenement_' . $post->ID, 'cdje38_evenement_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( cdje38_core_champs_evenement() as $cle => $champ ) {
		if ( 'lignes' === $champ['type'] ) {
			printf(
				'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><textarea id="%1$s" name="cdje38_evenement[%1$s]" rows="3" class="large-text">%3$s</textarea></td></tr>',
				esc_attr( $cle ),
				esc_html( $champ['libelle'] ),
				esc_textarea( (string) get_post_meta( $post->ID, $cle, true ) )
			);
			continue;
		}
		$type_html = array( 'date' => 'date', 'url' => 'url' )[ $champ['type'] ] ?? 'text';
		printf(
			'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%3$s" id="%1$s" name="cdje38_evenement[%1$s]" value="%4$s" class="regular-text"%5$s></td></tr>',
			esc_attr( $cle ),
			esc_html( $champ['libelle'] ),
			esc_attr( $type_html ),
			esc_attr( (string) get_post_meta( $post->ID, $cle, true ) ),
			'_cdje_date_debut' === $cle ? ' required' : ''
		);
	}

	$pdf_id = (int) get_post_meta( $post->ID, '_cdje_pdf_id', true );
	$pdfs   = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_mime_type' => 'application/pdf',
			'post_status'    => 'inherit',
			'posts_per_page' => 200,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	echo '<tr><th scope="row"><label for="_cdje_pdf_id">' . esc_html__( 'Règlement (PDF de la médiathèque)', 'cdje38-core' ) . '</label></th><td>';
	echo '<select id="_cdje_pdf_id" name="cdje38_evenement[_cdje_pdf_id]"><option value="0">' . esc_html__( 'Aucun', 'cdje38-core' ) . '</option>';
	foreach ( $pdfs as $pdf ) {
		printf( '<option value="%d"%s>%s</option>', (int) $pdf->ID, selected( $pdf_id, $pdf->ID, false ), esc_html( get_the_title( $pdf ) ) );
	}
	echo '</select></td></tr>';
	echo '</tbody></table>';
}

add_action( 'save_post_' . CDJE38_CORE_EVENEMENT, function ( int $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['cdje38_evenement_nonce'], $_POST['cdje38_evenement'] ) || ! is_array( $_POST['cdje38_evenement'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['cdje38_evenement_nonce'] ) ), 'cdje38_evenement_' . $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$saisie = wp_unslash( $_POST['cdje38_evenement'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nettoyé champ par champ.
	foreach ( cdje38_core_champs_evenement() as $cle => $champ ) {
		$valeur = cdje38_core_nettoyer_champ_evenement( $champ['type'], $saisie[ $cle ] ?? '' );
		if ( '' === $valeur ) {
			delete_post_meta( $post_id, $cle );
		} else {
			update_post_meta( $post_id, $cle, $valeur );
		}
	}

	$pdf_id = absint( $saisie['_cdje_pdf_id'] ?? 0 );
	if ( $pdf_id && 'application/pdf' === get_post_mime_type( $pdf_id ) ) {
		update_post_meta( $post_id, '_cdje_pdf_id', $pdf_id );
	} else {
		delete_post_meta( $post_id, '_cdje_pdf_id' );
	}

	cdje38_core_completer_evenement( $post_id );
} );

function cdje38_core_completer_evenement( int $post_id ): void {
	$debut = (string) get_post_meta( $post_id, '_cdje_date_debut', true );
	$fin   = (string) get_post_meta( $post_id, '_cdje_date_fin', true );
	if ( $debut && ( ! $fin || $fin < $debut ) ) {
		update_post_meta( $post_id, '_cdje_date_fin', $debut );
	}

	if ( cdje38_core_est_limite_a_son_club() && ! get_post_meta( $post_id, '_cdje_club_id', true ) ) {
		$club = cdje38_core_club_utilisateur();
		if ( $club ) {
			update_post_meta( $post_id, '_cdje_club_id', $club );
		}
	}
}

function cdje38_core_prochains_evenements( int $nombre = 6, array $types = array() ): array {
	$types = array_filter( array_map( 'sanitize_title', $types ) );
	return get_posts(
		array(
			'tax_query'      => $types ? array( // phpcs:ignore WordPress.DB.SlowDBQuery -- filtre de l'accueil.
				array(
					'taxonomy' => 'cdje_type',
					'field'    => 'slug',
					'terms'    => $types,
				),
			) : array(),
			'post_type'      => CDJE38_CORE_EVENEMENT,
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, $nombre ),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery -- tri de l'agenda.
				'debut' => array(
					'key'  => '_cdje_date_debut',
					'type' => 'DATE',
				),
				'fin'   => array(
					'key'     => '_cdje_date_fin',
					'value'   => current_time( 'Y-m-d' ),
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
			'orderby'        => array( 'debut' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

add_filter( 'manage_' . CDJE38_CORE_EVENEMENT . '_posts_columns', function ( array $colonnes ): array {
	$nouvelles = array();
	foreach ( $colonnes as $cle => $libelle ) {
		$nouvelles[ $cle ] = $libelle;
		if ( 'title' === $cle ) {
			$nouvelles['cdje_quand'] = __( 'Quand', 'cdje38-core' );
			$nouvelles['cdje_ville'] = __( 'Ville', 'cdje38-core' );
		}
	}
	unset( $nouvelles['date'] );
	return $nouvelles;
} );

add_action( 'manage_' . CDJE38_CORE_EVENEMENT . '_posts_custom_column', function ( string $colonne, int $post_id ) {
	if ( 'cdje_ville' === $colonne ) {
		echo esc_html( (string) get_post_meta( $post_id, '_cdje_ville', true ) );
		return;
	}
	if ( 'cdje_quand' !== $colonne ) {
		return;
	}
	$debut = (string) get_post_meta( $post_id, '_cdje_date_debut', true );
	$fin   = (string) get_post_meta( $post_id, '_cdje_date_fin', true );
	if ( ! $debut ) {
		echo '&ndash;';
		return;
	}
	$texte = wp_date( 'j F Y', strtotime( $debut ) );
	if ( $fin && $fin !== $debut ) {
		$texte .= ' au ' . wp_date( 'j F Y', strtotime( $fin ) );
	}
	echo esc_html( $texte );
}, 10, 2 );

add_filter( 'manage_edit-' . CDJE38_CORE_EVENEMENT . '_sortable_columns', function ( array $colonnes ): array {
	$colonnes['cdje_quand'] = 'cdje_quand';
	return $colonnes;
} );

add_action( 'pre_get_posts', function ( WP_Query $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || CDJE38_CORE_EVENEMENT !== $query->get( 'post_type' ) ) {
		return;
	}
	$tri = $query->get( 'orderby' );
	if ( ! $tri || 'cdje_quand' === $tri ) {
		$query->set( 'meta_key', '_cdje_date_debut' );
		$query->set( 'orderby', 'meta_value' );
		if ( ! $tri ) {
			$query->set( 'order', 'DESC' );
		}
	}
} );

add_filter( 'query_vars', function ( array $variables ): array {
	return array_merge( $variables, array( 'type_evenement', 'saison', 'recherche' ) );
} );

add_action( 'init', function () {
	add_rewrite_rule( '^agenda/type/([^/]+)/page/([0-9]+)/?$', 'index.php?post_type=' . CDJE38_CORE_EVENEMENT . '&type_evenement=$matches[1]&paged=$matches[2]', 'top' );
	add_rewrite_rule( '^agenda/type/([^/]+)/?$', 'index.php?post_type=' . CDJE38_CORE_EVENEMENT . '&type_evenement=$matches[1]', 'top' );
	if ( '2' !== get_option( 'cdje38_core_regles_agenda' ) ) {
		flush_rewrite_rules( false );
		update_option( 'cdje38_core_regles_agenda', '2' );
	}
}, 20 );

function cdje38_core_lien_agenda( array $filtres = array() ): string {
	$lien = (string) get_post_type_archive_link( CDJE38_CORE_EVENEMENT );
	if ( ! empty( $filtres['type'] ) ) {
		$lien = trailingslashit( $lien ) . 'type/' . rawurlencode( $filtres['type'] ) . '/';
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

function cdje38_core_saison_valide( string $saison ): bool {
	return 'toutes' === $saison || ( preg_match( '/^(\d{4})-(\d{4})$/', $saison, $annees ) && (int) $annees[2] === (int) $annees[1] + 1 && (int) $annees[1] >= 2000 && (int) $annees[1] <= 2100 );
}

function cdje38_core_filtres_agenda(): array {
	$type      = sanitize_title( (string) get_query_var( 'type_evenement' ) );
	$saison    = (string) get_query_var( 'saison' );
	$recherche = trim( sanitize_text_field( (string) get_query_var( 'recherche' ) ) );
	return array(
		'type'      => $type && term_exists( $type, 'cdje_type' ) ? $type : '',
		'saison'    => cdje38_core_saison_valide( $saison ) ? $saison : cdje38_core_saison_de( current_time( 'Y-m-d' ) ),
		'recherche' => mb_substr( $recherche, 0, 80 ),
	);
}

function cdje38_core_saison_de( string $date ): string {
	$annee = (int) substr( $date, 0, 4 );
	$mois  = (int) substr( $date, 5, 2 );
	$debut = $mois >= 9 ? $annee : $annee - 1;
	return $debut . '-' . ( $debut + 1 );
}

function cdje38_core_saisons_evenements(): array {
	global $wpdb;
	$bornes   = $wpdb->get_row( $wpdb->prepare( "SELECT MIN(m.meta_value) AS premiere, MAX(m.meta_value) AS derniere FROM {$wpdb->postmeta} m INNER JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = %s AND p.post_type = %s AND p.post_status = 'publish'", '_cdje_date_debut', CDJE38_CORE_EVENEMENT ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- deux dates, requête légère.
	$en_cours = (int) substr( cdje38_core_saison_de( current_time( 'Y-m-d' ) ), 0, 4 );
	$debut    = $bornes && $bornes->premiere ? min( $en_cours, (int) substr( cdje38_core_saison_de( $bornes->premiere ), 0, 4 ) ) : $en_cours;
	$fin      = $bornes && $bornes->derniere ? max( $en_cours, (int) substr( cdje38_core_saison_de( $bornes->derniere ), 0, 4 ) ) : $en_cours;
	$saisons  = array();
	for ( $annee = $fin; $annee >= $debut; $annee-- ) {
		$saisons[] = $annee . '-' . ( $annee + 1 );
	}
	return $saisons;
}

add_action( 'template_redirect', function () {
	if ( ! is_post_type_archive( CDJE38_CORE_EVENEMENT ) ) {
		return;
	}
	$type_demande = (string) get_query_var( 'type_evenement' );
	if ( '' !== $type_demande && '' === cdje38_core_filtres_agenda()['type'] ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
		return;
	}
	if ( ! isset( $_GET['type_evenement'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- simple filtre d'affichage.
		return;
	}
	$filtres = cdje38_core_filtres_agenda();
	wp_safe_redirect( cdje38_core_lien_agenda( $filtres ), 301 );
	exit;
} );

add_action( 'pre_get_posts', function ( WP_Query $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( CDJE38_CORE_EVENEMENT ) ) {
		return;
	}
	$filtres = cdje38_core_filtres_agenda();
	if ( 'toutes' !== $filtres['saison'] ) {
		$annee = (int) substr( $filtres['saison'], 0, 4 );
		$query->set(
			'meta_query',
			array(
				array(
					'key'     => '_cdje_date_debut',
					'value'   => array( $annee . '-09-01', ( $annee + 1 ) . '-08-31' ),
					'compare' => 'BETWEEN',
					'type'    => 'DATE',
				),
			)
		);
	}
	$query->set( 'cdje38_ordre_agenda', true );
	$query->set( 'posts_per_page', 10 );

	if ( $filtres['type'] ) {
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'cdje_type',
					'field'    => 'slug',
					'terms'    => $filtres['type'],
				),
			)
		);
	}
	if ( $filtres['recherche'] ) {
		$query->set( 'cdje38_recherche', $filtres['recherche'] );
	}
} );

add_filter( 'posts_orderby', function ( string $ordre, WP_Query $query ): string {
	if ( ! $query->get( 'cdje38_ordre_agenda' ) ) {
		return $ordre;
	}
	global $wpdb;
	$debut = "( SELECT d.meta_value FROM {$wpdb->postmeta} d WHERE d.post_id = {$wpdb->posts}.ID AND d.meta_key = '_cdje_date_debut' LIMIT 1 )";
	$fin   = "( SELECT f.meta_value FROM {$wpdb->postmeta} f WHERE f.post_id = {$wpdb->posts}.ID AND f.meta_key = '_cdje_date_fin' LIMIT 1 )";
	return $wpdb->prepare(
		"CASE WHEN {$fin} >= %s THEN 0 ELSE 1 END ASC, CASE WHEN {$fin} >= %s THEN {$debut} END ASC, CASE WHEN {$fin} < %s THEN {$debut} END DESC, {$wpdb->posts}.post_title ASC",
		current_time( 'Y-m-d' ),
		current_time( 'Y-m-d' ),
		current_time( 'Y-m-d' )
	);
}, 10, 2 );

add_filter( 'posts_where', function ( string $where, WP_Query $query ): string {
	$recherche = (string) $query->get( 'cdje38_recherche' );
	if ( '' === $recherche ) {
		return $where;
	}
	global $wpdb;
	$motif  = '%' . $wpdb->esc_like( $recherche ) . '%';
	$where .= $wpdb->prepare(
		" AND ( {$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_content LIKE %s OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} r WHERE r.post_id = {$wpdb->posts}.ID AND r.meta_key IN ( '_cdje_ville', '_cdje_lieu' ) AND r.meta_value LIKE %s ) )",
		$motif,
		$motif,
		$motif
	);
	return $where;
}, 10, 2 );
