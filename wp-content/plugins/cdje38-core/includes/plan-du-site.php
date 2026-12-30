<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wp_sitemaps_add_provider',
	function ( $fournisseur, string $nom ) {
		return in_array( $nom, array( 'users', 'taxonomies' ), true ) ? false : $fournisseur;
	},
	10,
	2
);

if ( class_exists( 'WP_Sitemaps_Provider' ) ) {
	final class Cdje38_Core_Plan_Rubriques extends WP_Sitemaps_Provider {
		public function __construct() {
			$this->name        = 'rubriques';
			$this->object_type = 'rubriques';
		}

		public function get_url_list( $numero_page, $sous_type = '' ): array {
			if ( 1 !== (int) $numero_page ) {
				return array();
			}
			return array_map(
				fn( WP_Term $type ): array => array( 'loc' => cdje38_core_lien_actualites( array( 'filtre' => $type->slug ) ) ),
				cdje38_core_types_actualites()
			);
		}

		public function get_max_num_pages( $sous_type = '' ): int {
			return cdje38_core_types_actualites() ? 1 : 0;
		}
	}

	add_action(
		'init',
		function () {
			wp_register_sitemap_provider( 'rubriques', new Cdje38_Core_Plan_Rubriques() );
		}
	);
}
