<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_NIVEAU_VISITEUR    = 0;
const CDJE38_CORE_NIVEAU_UTILISATEUR = 1;
const CDJE38_CORE_NIVEAU_PRESIDENT   = 2;
const CDJE38_CORE_NIVEAU_ADMIN       = 3;

function cdje38_core_acces_possibles(): array {
	return array(
		''            => array( __( 'Tout le monde', 'cdje38-core' ), CDJE38_CORE_NIVEAU_VISITEUR ),
		'utilisateur' => array( __( 'Comptes connectés', 'cdje38-core' ), CDJE38_CORE_NIVEAU_UTILISATEUR ),
		'president'   => array( __( 'Présidents de club et administrateurs', 'cdje38-core' ), CDJE38_CORE_NIVEAU_PRESIDENT ),
		'admin'       => array( __( 'Administrateurs', 'cdje38-core' ), CDJE38_CORE_NIVEAU_ADMIN ),
	);
}

function cdje38_core_niveau_utilisateur( int $user_id = 0 ): int {
	$user_id = $user_id ?: get_current_user_id();
	if ( ! $user_id ) {
		return CDJE38_CORE_NIVEAU_VISITEUR;
	}
	if ( user_can( $user_id, 'manage_options' ) ) {
		return CDJE38_CORE_NIVEAU_ADMIN;
	}
	if ( user_can( $user_id, CDJE38_CORE_CAP_ESPACE_CLUB ) ) {
		return CDJE38_CORE_NIVEAU_PRESIDENT;
	}
	return CDJE38_CORE_NIVEAU_UTILISATEUR;
}

function cdje38_core_niveau_requis( int $post_id ): int {
	$possibles = cdje38_core_acces_possibles();
	$niveau    = CDJE38_CORE_NIVEAU_VISITEUR;
	foreach ( array_merge( array( $post_id ), get_post_ancestors( $post_id ) ) as $id ) {
		$valeur = (string) get_post_meta( $id, '_cdje_acces', true );
		$niveau = max( $niveau, $possibles[ $valeur ][1] ?? CDJE38_CORE_NIVEAU_VISITEUR );
	}
	return $niveau;
}

function cdje38_core_peut_voir( int $post_id, int $user_id = 0 ): bool {
	return cdje38_core_niveau_utilisateur( $user_id ) >= cdje38_core_niveau_requis( $post_id );
}

function cdje38_core_pages_interdites( int $user_id = 0 ): array {
	static $cache = array();
	$niveau = cdje38_core_niveau_utilisateur( $user_id );
	if ( isset( $cache[ $niveau ] ) ) {
		return $cache[ $niveau ];
	}

	$reservees = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'any',
			'fields'           => 'ids',
			'posts_per_page'   => -1,
			'meta_key'         => '_cdje_acces', // phpcs:ignore WordPress.DB.SlowDBQuery -- quelques pages seulement.
			'meta_compare'     => '!=',
			'meta_value'       => '', // phpcs:ignore WordPress.DB.SlowDBQuery
			'suppress_filters' => true,
		)
	);

	$interdites = array();
	foreach ( $reservees as $id ) {
		if ( cdje38_core_niveau_requis( $id ) > $niveau ) {
			$interdites[] = $id;
			foreach ( get_pages( array( 'child_of' => $id, 'post_status' => 'publish,private,draft' ) ) as $enfant ) {
				$interdites[] = $enfant->ID;
			}
		}
	}

	$cache[ $niveau ] = array_values( array_unique( array_map( 'intval', $interdites ) ) );
	return $cache[ $niveau ];
}

add_action( 'init', function () {
	register_post_meta(
		'page',
		'_cdje_acces',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => false,
			'sanitize_callback' => function ( $valeur ) {
				return array_key_exists( (string) $valeur, cdje38_core_acces_possibles() ) ? (string) $valeur : '';
			},
			'auth_callback'     => function () {
				return current_user_can( 'manage_options' );
			},
		)
	);
} );

add_action( 'add_meta_boxes_page', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	add_meta_box(
		'cdje38-acces',
		__( 'Accès', 'cdje38-core' ),
		function ( WP_Post $post ) {
			$actuel = (string) get_post_meta( $post->ID, '_cdje_acces', true );
			wp_nonce_field( 'cdje38_acces_' . $post->ID, 'cdje38_acces_nonce' );
			echo '<p>' . esc_html__( 'Qui peut voir cette page et ses sous-pages ?', 'cdje38-core' ) . '</p>';
			foreach ( cdje38_core_acces_possibles() as $valeur => $infos ) {
				printf(
					'<p><label><input type="radio" name="cdje38_acces" value="%s" %s> %s</label></p>',
					esc_attr( $valeur ),
					checked( $actuel, $valeur, false ),
					esc_html( $infos[0] )
				);
			}
			if ( $post->post_parent && cdje38_core_niveau_requis( $post->post_parent ) > CDJE38_CORE_NIVEAU_VISITEUR ) {
				echo '<p class="description">' . esc_html__( 'La page parente est réservée : cette page l\'est au moins autant.', 'cdje38-core' ) . '</p>';
			}
		},
		'page',
		'side'
	);
} );

add_action( 'save_post_page', function ( int $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['cdje38_acces_nonce'], $_POST['cdje38_acces'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['cdje38_acces_nonce'] ) ), 'cdje38_acces_' . $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$valeur = sanitize_key( wp_unslash( $_POST['cdje38_acces'] ) );
	if ( '' === $valeur ) {
		delete_post_meta( $post_id, '_cdje_acces' );
	} else {
		update_post_meta( $post_id, '_cdje_acces', $valeur );
	}
} );

add_action( 'template_redirect', function () {
	if ( ! is_singular( 'page' ) ) {
		return;
	}
	$post_id = (int) get_queried_object_id();
	if ( cdje38_core_peut_voir( $post_id ) ) {
		return;
	}

	nocache_headers();
	if ( ! is_user_logged_in() ) {
		wp_safe_redirect( wp_login_url( get_permalink( $post_id ) ) );
		exit;
	}

	status_header( 403 );
	$gabarit = locate_template( 'acces-refuse.php' );
	if ( $gabarit ) {
		include $gabarit;
		exit;
	}
	wp_die(
		esc_html__( 'Cette page est réservée à un autre type de compte.', 'cdje38-core' ),
		esc_html__( 'Accès réservé', 'cdje38-core' ),
		array( 'response' => 403 )
	);
}, 1 );

add_filter( 'wp_robots', function ( array $robots ) {
	if ( is_singular( 'page' ) && cdje38_core_niveau_requis( (int) get_queried_object_id() ) > CDJE38_CORE_NIVEAU_VISITEUR ) {
		$robots['noindex'] = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );

add_filter( 'wp_nav_menu_objects', function ( array $items ) {
	$interdites = cdje38_core_pages_interdites();
	if ( ! $interdites ) {
		return $items;
	}
	$retires = array();
	foreach ( $items as $cle => $item ) {
		$page_interdite = 'post_type' === $item->type && 'page' === $item->object && in_array( (int) $item->object_id, $interdites, true );
		if ( $page_interdite || in_array( (int) $item->menu_item_parent, $retires, true ) ) {
			$retires[] = (int) $item->ID;
			unset( $items[ $cle ] );
		}
	}
	return $items;
} );

add_action( 'pre_get_posts', function ( WP_Query $query ) {
	if ( is_admin() || ! ( $query->is_search() || $query->is_feed() ) ) {
		return;
	}
	$interdites = cdje38_core_pages_interdites();
	if ( $interdites ) {
		$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), $interdites ) );
	}
} );

add_filter( 'rest_page_query', function ( array $args ) {
	$interdites = cdje38_core_pages_interdites();
	if ( $interdites ) {
		$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), $interdites );
	}
	return $args;
} );

add_filter( 'rest_request_before_callbacks', function ( $response, $handler, WP_REST_Request $request ) {
	if ( is_wp_error( $response ) || ! preg_match( '#^/wp/v2/pages/(\d+)#', $request->get_route(), $id ) ) {
		return $response;
	}
	if ( ! cdje38_core_peut_voir( (int) $id[1] ) ) {
		return new WP_Error( 'cdje38_acces_reserve', __( 'Page réservée.', 'cdje38-core' ), array( 'status' => rest_authorization_required_code() ) );
	}
	return $response;
}, 10, 3 );

add_filter( 'wp_sitemaps_posts_query_args', function ( array $args, string $post_type ) {
	if ( 'page' === $post_type ) {
		$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), cdje38_core_pages_interdites( 0 ) );
	}
	return $args;
}, 10, 2 );
