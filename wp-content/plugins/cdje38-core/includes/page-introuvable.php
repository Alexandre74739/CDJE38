<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_PAGE_INTROUVABLE = 'page-introuvable';

function cdje38_core_page_introuvable(): ?WP_Post {
	$page = get_page_by_path( CDJE38_CORE_PAGE_INTROUVABLE );
	return $page instanceof WP_Post ? $page : null;
}

add_filter(
	'display_post_states',
	function ( array $etats, WP_Post $publication ): array {
		$page = cdje38_core_page_introuvable();
		if ( $page && $page->ID === $publication->ID ) {
			$etats['cdje38_page_introuvable'] = __( 'Page d’erreur 404', 'cdje38-core' );
		}
		return $etats;
	},
	10,
	2
);

add_action(
	'template_redirect',
	function () {
		$page = cdje38_core_page_introuvable();
		if ( ! $page || ! is_page( $page->ID ) || current_user_can( 'edit_post', $page->ID ) ) {
			return;
		}
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
);

add_filter(
	'wp_sitemaps_posts_query_args',
	function ( array $args, string $type ): array {
		$page = cdje38_core_page_introuvable();
		if ( 'page' === $type && $page ) {
			$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), array( $page->ID ) );
		}
		return $args;
	},
	10,
	2
);
