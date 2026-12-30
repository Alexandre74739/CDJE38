<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_TENTATIVES_MAX = 5;
const CDJE38_CORE_DUREE_BLOCAGE  = 15 * MINUTE_IN_SECONDS;

if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );

add_filter(
	'wp_headers',
	function ( array $entetes ): array {
		unset( $entetes['X-Pingback'] );
		return $entetes;
	}
);

add_action(
	'init',
	function () {
		if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
			status_header( 403 );
			exit;
		}
	}
);

function cdje38_core_cle_tentatives(): string {
	$adresse = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'cdje38_tentatives_' . md5( $adresse );
}

add_filter(
	'authenticate',
	function ( $utilisateur ) {
		if ( (int) get_transient( cdje38_core_cle_tentatives() ) >= CDJE38_CORE_TENTATIVES_MAX ) {
			return new WP_Error(
				'cdje38_trop_de_tentatives',
				__( 'Trop de tentatives de connexion. Réessayez dans 15 minutes, ou utilisez « Mot de passe oublié ».', 'cdje38-core' )
			);
		}
		return $utilisateur;
	},
	30
);

add_action(
	'wp_login_failed',
	function () {
		$cle = cdje38_core_cle_tentatives();
		set_transient( $cle, (int) get_transient( $cle ) + 1, CDJE38_CORE_DUREE_BLOCAGE );
	}
);

add_action(
	'wp_login',
	function () {
		delete_transient( cdje38_core_cle_tentatives() );
	}
);

add_filter(
	'rest_endpoints',
	function ( array $routes ): array {
		if ( is_user_logged_in() ) {
			return $routes;
		}
		foreach ( array_keys( $routes ) as $route ) {
			if ( str_starts_with( $route, '/wp/v2/users' ) ) {
				unset( $routes[ $route ] );
			}
		}
		return $routes;
	}
);

add_action(
	'template_redirect',
	function () {
		if ( ! is_author() && ! isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- lecture seule, aucune action.
			return;
		}
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	},
	1
);
