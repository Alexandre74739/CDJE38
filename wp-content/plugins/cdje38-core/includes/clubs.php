<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_CLUB = 'cdje_club';

const CDJE38_CORE_PUBLICATIONS_CLUB_PAR_PAGE = 10;

function cdje38_core_champs_club(): array {
	return array(
		'_cdje_adresse'   => array( 'libelle' => __( 'Salle de jeu (une ligne pour la salle, une pour la rue, une pour le code postal et la ville)', 'cdje38-core' ), 'type' => 'lignes' ),
		'_cdje_ville'     => array( 'libelle' => __( 'Ville', 'cdje38-core' ), 'type' => 'texte' ),
		'_cdje_horaires'  => array( 'libelle' => __( 'Horaires', 'cdje38-core' ), 'type' => 'lignes' ),
		'_cdje_email'     => array( 'libelle' => __( 'E-mail de contact', 'cdje38-core' ), 'type' => 'email' ),
		'_cdje_telephone' => array( 'libelle' => __( 'Téléphone', 'cdje38-core' ), 'type' => 'texte' ),
		'_cdje_site'      => array( 'libelle' => __( 'Site du club', 'cdje38-core' ), 'type' => 'url' ),
		'_cdje_lat'       => array( 'libelle' => __( 'Latitude (calculée depuis l\'adresse si elle est vide)', 'cdje38-core' ), 'type' => 'latitude' ),
		'_cdje_lng'       => array( 'libelle' => __( 'Longitude (calculée depuis l\'adresse si elle est vide)', 'cdje38-core' ), 'type' => 'longitude' ),
	);
}

function cdje38_core_nettoyer_champ_club( string $type, $valeur ): string {
	$valeur = trim( (string) $valeur );
	if ( in_array( $type, array( 'latitude', 'longitude' ), true ) ) {
		$valeur = str_replace( ',', '.', $valeur );
		$limite = 'latitude' === $type ? 90 : 180;
		return is_numeric( $valeur ) && abs( (float) $valeur ) <= $limite ? (string) round( (float) $valeur, 6 ) : '';
	}
	return match ( $type ) {
		'email'  => sanitize_email( $valeur ),
		'url'    => wp_http_validate_url( $valeur ) ? esc_url_raw( $valeur, array( 'http', 'https' ) ) : '',
		'lignes' => sanitize_textarea_field( $valeur ),
		default  => sanitize_text_field( $valeur ),
	};
}

add_action( 'init', function () {
	register_post_type(
		CDJE38_CORE_CLUB,
		array(
			'labels'             => array(
				'name'               => __( 'Clubs', 'cdje38-core' ),
				'singular_name'      => __( 'Club', 'cdje38-core' ),
				'menu_name'          => __( 'Clubs', 'cdje38-core' ),
				'add_new'            => __( 'Ajouter un club', 'cdje38-core' ),
				'add_new_item'       => __( 'Ajouter un club', 'cdje38-core' ),
				'edit_item'          => __( 'Modifier le club', 'cdje38-core' ),
				'new_item'           => __( 'Nouveau club', 'cdje38-core' ),
				'search_items'       => __( 'Rechercher un club', 'cdje38-core' ),
				'not_found'          => __( 'Aucun club.', 'cdje38-core' ),
				'not_found_in_trash' => __( 'Aucun club dans la corbeille.', 'cdje38-core' ),
				'all_items'          => __( 'Tous les clubs', 'cdje38-core' ),
			),
			'public'             => true,
			'has_archive'        => false,
			'rewrite'            => array(
				'slug'       => 'clubs',
				'with_front' => false,
			),
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 6,
			'menu_icon'          => 'dashicons-location-alt',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'revisions' ),
			'capability_type'    => 'post',
			'capabilities'       => array( 'create_posts' => 'manage_options' ),
			'map_meta_cap'       => true,
		)
	);

	foreach ( cdje38_core_champs_club() as $cle => $champ ) {
		register_post_meta(
			CDJE38_CORE_CLUB,
			$cle,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => false,
				'sanitize_callback' => function ( $valeur ) use ( $champ ) {
					return cdje38_core_nettoyer_champ_club( $champ['type'], $valeur );
				},
				'auth_callback'     => function ( $autorise, $cle_meta, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
} );

add_action( 'add_meta_boxes_' . CDJE38_CORE_CLUB, function () {
	add_meta_box(
		'cdje38-club',
		__( 'Coordonnées du club', 'cdje38-core' ),
		'cdje38_core_afficher_boite_club',
		CDJE38_CORE_CLUB,
		'normal',
		'high'
	);
} );

function cdje38_core_afficher_boite_club( WP_Post $post ): void {
	wp_nonce_field( 'cdje38_club_' . $post->ID, 'cdje38_club_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( cdje38_core_champs_club() as $cle => $champ ) {
		$valeur = (string) get_post_meta( $post->ID, $cle, true );
		if ( 'lignes' === $champ['type'] ) {
			printf(
				'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><textarea id="%1$s" name="cdje38_club[%1$s]" rows="3" class="large-text">%3$s</textarea></td></tr>',
				esc_attr( $cle ),
				esc_html( $champ['libelle'] ),
				esc_textarea( $valeur )
			);
			continue;
		}
		$type_html = array( 'email' => 'email', 'url' => 'url' )[ $champ['type'] ] ?? 'text';
		printf(
			'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%3$s" id="%1$s" name="cdje38_club[%1$s]" value="%4$s" class="regular-text"%5$s></td></tr>',
			esc_attr( $cle ),
			esc_html( $champ['libelle'] ),
			esc_attr( $type_html ),
			esc_attr( $valeur ),
			in_array( $champ['type'], array( 'latitude', 'longitude' ), true ) ? ' inputmode="decimal"' : ''
		);
	}
	echo '</tbody></table>';
}

add_action( 'save_post_' . CDJE38_CORE_CLUB, function ( int $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['cdje38_club_nonce'], $_POST['cdje38_club'] ) || ! is_array( $_POST['cdje38_club'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['cdje38_club_nonce'] ) ), 'cdje38_club_' . $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$adresse_avant = (string) get_post_meta( $post_id, '_cdje_adresse', true );
	$saisie        = wp_unslash( $_POST['cdje38_club'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nettoyé champ par champ.
	foreach ( cdje38_core_champs_club() as $cle => $champ ) {
		$valeur = cdje38_core_nettoyer_champ_club( $champ['type'], $saisie[ $cle ] ?? '' );
		if ( '' === $valeur ) {
			delete_post_meta( $post_id, $cle );
		} else {
			update_post_meta( $post_id, $cle, $valeur );
		}
	}

	$adresse        = (string) get_post_meta( $post_id, '_cdje_adresse', true );
	$sans_position  = '' === (string) get_post_meta( $post_id, '_cdje_lat', true ) || '' === (string) get_post_meta( $post_id, '_cdje_lng', true );
	$adresse_changee = $adresse !== $adresse_avant;
	if ( $adresse && ( $sans_position || $adresse_changee ) ) {
		cdje38_core_placer_club( $post_id, $adresse . ' ' . get_post_meta( $post_id, '_cdje_ville', true ) );
	}
} );

function cdje38_core_placer_club( int $post_id, string $adresse ): bool {
	$reponse = wp_remote_get(
		add_query_arg(
			array(
				'q'     => rawurlencode( preg_replace( '/\s+/', ' ', $adresse ) ),
				'limit' => 1,
			),
			'https://api-adresse.data.gouv.fr/search/'
		),
		array( 'timeout' => 5 )
	);
	if ( is_wp_error( $reponse ) || 200 !== wp_remote_retrieve_response_code( $reponse ) ) {
		return false;
	}
	$donnees     = json_decode( wp_remote_retrieve_body( $reponse ), true );
	$coordonnees = $donnees['features'][0]['geometry']['coordinates'] ?? null;
	if ( ! is_array( $coordonnees ) || 2 !== count( $coordonnees ) ) {
		return false;
	}
	update_post_meta( $post_id, '_cdje_lng', cdje38_core_nettoyer_champ_club( 'longitude', $coordonnees[0] ) );
	update_post_meta( $post_id, '_cdje_lat', cdje38_core_nettoyer_champ_club( 'latitude', $coordonnees[1] ) );
	return true;
}

function cdje38_core_lien_clubs(): string {
	$page_clubs = get_page_by_path( 'clubs' );
	return $page_clubs && 'publish' === $page_clubs->post_status ? (string) get_permalink( $page_clubs ) : home_url( '/#carte-des-clubs' );
}

function cdje38_core_tous_les_clubs(): array {
	return get_posts(
		array(
			'post_type'      => CDJE38_CORE_CLUB,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
}

function cdje38_core_date_de_reference( WP_Post $publication ): string {
	$debut = CDJE38_CORE_EVENEMENT === $publication->post_type ? (string) get_post_meta( $publication->ID, '_cdje_date_debut', true ) : '';
	return $debut ? $debut : get_the_date( 'Y-m-d', $publication );
}

function cdje38_core_publications_du_club( int $club_id ): array {
	$a_venir = cdje38_core_prochains_evenements( 100, array(), $club_id );
	$autres  = get_posts(
		array(
			'post_type'      => array( 'post', CDJE38_CORE_EVENEMENT ),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_key'       => '_cdje_club_id', // phpcs:ignore WordPress.DB.SlowDBQuery -- publications d'un club.
			'meta_value'     => $club_id, // phpcs:ignore WordPress.DB.SlowDBQuery -- publications d'un club.
		)
	);
	$deja_vues = wp_list_pluck( $a_venir, 'ID' );
	$autres    = array_filter(
		$autres,
		function ( WP_Post $publication ) use ( $deja_vues ): bool {
			return ! in_array( $publication->ID, $deja_vues, true );
		}
	);
	usort(
		$autres,
		function ( WP_Post $premiere, WP_Post $seconde ): int {
			return strcmp( cdje38_core_date_de_reference( $seconde ), cdje38_core_date_de_reference( $premiere ) );
		}
	);
	return array_merge( $a_venir, $autres );
}

add_filter( 'redirect_canonical', function ( $adresse ) {
	if ( ! is_singular( CDJE38_CORE_CLUB ) || (int) get_query_var( 'paged' ) < 2 ) {
		return $adresse;
	}
	$pages = (int) ceil( count( cdje38_core_publications_du_club( (int) get_queried_object_id() ) ) / CDJE38_CORE_PUBLICATIONS_CLUB_PAR_PAGE );
	return (int) get_query_var( 'paged' ) <= $pages ? false : $adresse;
} );

function cdje38_core_clubs_sur_la_carte(): array {
	$clubs  = cdje38_core_tous_les_clubs();
	$places = array();
	foreach ( $clubs as $club ) {
		$latitude  = (string) get_post_meta( $club->ID, '_cdje_lat', true );
		$longitude = (string) get_post_meta( $club->ID, '_cdje_lng', true );
		if ( '' === $latitude || '' === $longitude ) {
			continue;
		}
		$places[] = array(
			'id'        => $club->ID,
			'nom'       => html_entity_decode( wp_strip_all_tags( get_the_title( $club ) ), ENT_QUOTES, 'UTF-8' ),
			'ville'     => (string) get_post_meta( $club->ID, '_cdje_ville', true ),
			'adresse'   => (string) get_post_meta( $club->ID, '_cdje_adresse', true ),
			'site'      => (string) get_post_meta( $club->ID, '_cdje_site', true ),
			'fiche'     => (string) get_permalink( $club ),
			'latitude'  => (float) $latitude,
			'longitude' => (float) $longitude,
		);
	}
	return $places;
}

add_filter( 'map_meta_cap', function ( array $caps, string $cap, int $user_id, array $args ): array {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post', 'publish_post' ), true ) || empty( $args[0] ) ) {
		return $caps;
	}
	if ( CDJE38_CORE_CLUB !== get_post_type( (int) $args[0] ) || ! cdje38_core_est_limite_a_son_club( $user_id ) ) {
		return $caps;
	}
	if ( 'delete_post' !== $cap && (int) $args[0] === cdje38_core_club_utilisateur( $user_id ) ) {
		return array( CDJE38_CORE_CAP_ESPACE_CLUB );
	}
	return array( 'do_not_allow' );
}, 10, 4 );

add_filter( 'map_meta_cap', function ( array $caps, string $cap, int $user_id, array $args ): array {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post', 'publish_post' ), true ) || empty( $args[0] ) ) {
		return $caps;
	}
	$publication = get_post( (int) $args[0] );
	if ( ! $publication || ! in_array( $publication->post_type, array( 'post', CDJE38_CORE_EVENEMENT ), true ) || ! cdje38_core_est_limite_a_son_club( $user_id ) ) {
		return $caps;
	}
	$club_publication = (int) get_post_meta( $publication->ID, '_cdje_club_id', true );
	$club_utilisateur = cdje38_core_club_utilisateur( $user_id );
	if ( $club_utilisateur && $club_publication === $club_utilisateur ) {
		return array( 'delete_post' === $cap ? 'delete_posts' : 'edit_posts' );
	}
	if ( ! $club_publication && (int) $publication->post_author === $user_id ) {
		return $caps;
	}
	return array( 'do_not_allow' );
}, 10, 4 );

add_action( 'save_post_post', function ( int $post_id ) {
	if ( wp_is_post_revision( $post_id ) || ! cdje38_core_est_limite_a_son_club() || get_post_meta( $post_id, '_cdje_club_id', true ) ) {
		return;
	}
	$club = cdje38_core_club_utilisateur();
	if ( $club ) {
		update_post_meta( $post_id, '_cdje_club_id', $club );
	}
} );

add_action( 'pre_get_posts', function ( WP_Query $requete ) {
	if ( ! is_admin() || ! $requete->is_main_query() || CDJE38_CORE_CLUB !== $requete->get( 'post_type' ) || ! cdje38_core_est_limite_a_son_club() ) {
		return;
	}
	$requete->set( 'post__in', array( cdje38_core_club_utilisateur() ?: -1 ) );
} );

add_filter( 'wp_insert_post_data', function ( array $donnees, array $brutes ): array {
	if ( CDJE38_CORE_CLUB !== $donnees['post_type'] || empty( $brutes['ID'] ) || ! cdje38_core_est_limite_a_son_club() ) {
		return $donnees;
	}
	$club = get_post( (int) $brutes['ID'] );
	if ( $club ) {
		$donnees['post_status'] = $club->post_status;
		$donnees['post_name']   = $club->post_name;
	}
	return $donnees;
}, 10, 2 );

add_filter( 'manage_' . CDJE38_CORE_CLUB . '_posts_columns', function ( array $colonnes ): array {
	$nouvelles = array();
	foreach ( $colonnes as $cle => $libelle ) {
		$nouvelles[ $cle ] = $libelle;
		if ( 'title' === $cle ) {
			$nouvelles['cdje_ville'] = __( 'Ville', 'cdje38-core' );
			$nouvelles['cdje_carte'] = __( 'Sur la carte', 'cdje38-core' );
		}
	}
	unset( $nouvelles['date'] );
	return $nouvelles;
} );

add_action( 'manage_' . CDJE38_CORE_CLUB . '_posts_custom_column', function ( string $colonne, int $post_id ) {
	if ( 'cdje_ville' === $colonne ) {
		echo esc_html( (string) get_post_meta( $post_id, '_cdje_ville', true ) );
		return;
	}
	if ( 'cdje_carte' === $colonne ) {
		$place = get_post_meta( $post_id, '_cdje_lat', true ) && get_post_meta( $post_id, '_cdje_lng', true );
		echo $place ? esc_html__( 'Oui', 'cdje38-core' ) : esc_html__( 'Non : vérifiez l\'adresse', 'cdje38-core' );
	}
}, 10, 2 );
