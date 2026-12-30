<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	wp_register_script(
		'cdje38-blocs-editeur',
		CDJE38_THEME_URI . '/assets/js/blocs-editeur.js',
		array( 'wp-blocks', 'wp-block-editor', 'wp-element', 'wp-components', 'wp-server-side-render', 'wp-data' ),
		cdje38_version_fichier( '/assets/js/blocs-editeur.js' ),
		true
	);

	register_block_type( CDJE38_THEME_DIR . '/blocs/logo-anime' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/prochains-tournois' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/dernieres-actualites' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/carte-clubs' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/liste-clubs' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/photos-comite' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/competitions' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/etapes-competition' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/classement-competition' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/palmares' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/cadre-info' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/feuille-notation' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/lettres-pieces' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/hero-comite' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/bibliotheque' );
	register_block_type( CDJE38_THEME_DIR . '/blocs/actualites-bureau' );

	register_block_style(
		'core/button',
		array(
			'name'  => 'dore',
			'label' => __( 'Doré', 'cdje38' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'teinte',
			'label' => __( 'Fond bleu clair', 'cdje38' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'cartes',
			'label' => __( 'Cartes', 'cdje38' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'etapes',
			'label' => __( 'Étapes numérotées', 'cdje38' ),
		)
	);
} );

add_filter( 'render_block_core/group', function ( string $contenu, array $bloc ): string {
	$classes = ' ' . ( $bloc['attrs']['className'] ?? '' ) . ' ';
	$fond    = '';
	if ( str_contains( $classes, ' bandeau ' ) ) {
		$fond = cdje38_capturer_decor( 'cdje38_damier_bandeau' );
	} elseif ( str_contains( $classes, ' comite ' ) || str_contains( $classes, ' section-page ' ) || str_contains( $classes, ' presentation ' ) || str_contains( $classes, ' faq ' ) ) {
		$fond = cdje38_capturer_decor( 'cdje38_pixels_cotes' );
	} elseif ( str_contains( $classes, ' recompense ' ) ) {
		$fond = '<span class="recompense__trophee" aria-hidden="true"></span>';
	}
	$animation = '';
	if ( str_contains( $classes, ' section-page ' ) ) {
		$animation = ' data-apparition data-apparition-enfants';
	} elseif ( str_contains( $classes, ' presentation ' ) || str_contains( $classes, ' recompense ' ) || str_contains( $classes, ' textes-officiels ' ) || str_contains( $classes, ' faq ' ) || str_contains( $classes, ' manifeste ' ) || str_contains( $classes, ' missions-comite ' ) || str_contains( $classes, ' membres-comite ' ) || ( str_contains( $classes, ' comite ' ) && ! is_front_page() ) ) {
		$animation = ' data-apparition';
	}
	if ( '' === $fond && '' === $animation ) {
		return $contenu;
	}
	if ( $animation ) {
		wp_enqueue_script( 'cdje38-apparition' );
	}
	$rendu = (string) preg_replace( '/^(\s*<[a-z]+[^>]*)>/', '$1' . $animation . '>' . str_replace( '$', '\$', $fond ), $contenu, 1 );
	if ( str_contains( $classes, ' faq ' ) ) {
		$rendu = cdje38_accordeon_exclusif( $rendu ) . cdje38_donnees_structurees_faq( $bloc );
	}
	return $rendu;
}, 10, 2 );

add_filter( 'render_block_core/list', function ( string $contenu, array $bloc ): string {
	$classes = ' ' . ( $bloc['attrs']['className'] ?? '' ) . ' ';
	if ( ! preg_match( '/ (echiquier-membres|liste-index|manifeste__reperes) /', $classes, $correspondance ) ) {
		return $contenu;
	}
	wp_enqueue_script( 'cdje38-apparition' );
	$contenu = str_replace( '<li>', '<li data-apparition-element>', $contenu );
	if ( 'echiquier-membres' !== $correspondance[1] ) {
		return $contenu;
	}
	return (string) preg_replace_callback(
		'/(<li data-apparition-element>)(\s*<strong>)(.*?)(<\/strong>)/s',
		function ( array $morceaux ): string {
			return $morceaux[1] . '<span class="echiquier-membres__initiales" aria-hidden="true">' . esc_html( cdje38_initiales( wp_strip_all_tags( $morceaux[3] ) ) ) . '</span>' . $morceaux[2] . $morceaux[3] . $morceaux[4];
		},
		$contenu
	);
}, 10, 2 );

function cdje38_initiales( string $nom ): string {
	$initiales = '';
	foreach ( preg_split( '/[\s-]+/u', trim( $nom ), -1, PREG_SPLIT_NO_EMPTY ) as $mot ) {
		$initiales .= mb_strtoupper( mb_substr( $mot, 0, 1 ) );
	}
	return mb_substr( $initiales, 0, 3 );
}

function cdje38_accordeon_exclusif( string $html ): string {
	static $numero = 0;
	++$numero;
	$balises = new WP_HTML_Tag_Processor( $html );
	while ( $balises->next_tag( 'details' ) ) {
		if ( null === $balises->get_attribute( 'name' ) ) {
			$balises->set_attribute( 'name', 'faq-' . $numero );
		}
	}
	return $balises->get_updated_html();
}

function cdje38_donnees_structurees_faq( array $bloc ): string {
	static $deja_affichees = false;
	$questions = cdje38_questions_faq( $bloc['innerBlocks'] ?? array() );
	if ( $deja_affichees || ! $questions ) {
		return '';
	}
	$deja_affichees = true;
	$donnees        = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $questions,
	);
	return '<script type="application/ld+json">' . wp_json_encode( $donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

function cdje38_questions_faq( array $blocs ): array {
	$questions = array();
	foreach ( $blocs as $bloc ) {
		if ( 'core/details' !== $bloc['blockName'] ) {
			$questions = array_merge( $questions, cdje38_questions_faq( $bloc['innerBlocks'] ?? array() ) );
			continue;
		}
		preg_match( '#<summary[^>]*>(.*?)</summary>#s', $bloc['innerHTML'], $resume );
		$question = cdje38_texte_brut( $resume[1] ?? '' );
		$reponse  = cdje38_texte_brut( implode( ' ', array_map( 'render_block', $bloc['innerBlocks'] ) ) );
		if ( '' === $question || '' === $reponse ) {
			continue;
		}
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $question,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $reponse,
			),
		);
	}
	return $questions;
}

function cdje38_texte_brut( string $html ): string {
	return trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
}

function cdje38_capturer_decor( callable $decor ): string {
	ob_start();
	$decor();
	return (string) ob_get_clean();
}


add_action( 'enqueue_block_editor_assets', function () {
	$id_du_logo = (int) get_theme_mod( 'cdje38_logo_accueil' );
	wp_add_inline_script(
		'cdje38-blocs-editeur',
		'window.cdje38Blocs = ' . wp_json_encode(
			array(
				'logo'         => $id_du_logo ? wp_get_attachment_url( $id_du_logo ) : '',
				'types'        => cdje38_types_evenement_editeur(),
				'competitions' => cdje38_competitions_editeur(),
			)
		) . ';',
		'before'
	);
} );

function cdje38_types_evenement_editeur(): array {
	if ( ! taxonomy_exists( 'cdje_type' ) ) {
		return array();
	}
	$termes = get_terms( array( 'taxonomy' => 'cdje_type', 'hide_empty' => false ) );
	if ( is_wp_error( $termes ) ) {
		return array();
	}
	return array_map(
		function ( WP_Term $terme ): array {
			return array( 'slug' => $terme->slug, 'nom' => $terme->name );
		},
		$termes
	);
}

function cdje38_competitions_editeur(): array {
	if ( ! function_exists( 'cdje38_core_competitions' ) ) {
		return array();
	}
	return array_map(
		function ( array $competition ): array {
			return array( 'slug' => $competition['slug'], 'nom' => $competition['nom'] );
		},
		cdje38_core_competitions()
	);
}
