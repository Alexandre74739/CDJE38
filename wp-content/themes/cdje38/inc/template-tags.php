<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_logo_alt(): string {
	return __( "CDJE38, Comité Départemental du Jeu d'Échecs de l'Isère", 'cdje38' );
}

function cdje38_logo( int $attachment_id, array $attrs = array() ): void {
	$url = $attachment_id ? wp_get_attachment_url( $attachment_id ) : false;

	if ( ! $url || ! str_starts_with( (string) get_post_mime_type( $attachment_id ), 'image/' ) ) {
		echo '<span class="logo-texte">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
		return;
	}

	$meta  = wp_get_attachment_metadata( $attachment_id );
	$attrs = array_merge(
		array(
			'src'    => $url,
			'alt'    => cdje38_logo_alt(),
			'width'  => $meta['width'] ?? '',
			'height' => $meta['height'] ?? '',
		),
		$attrs
	);

	$html = '<img';
	foreach ( array_filter( $attrs, 'strlen' ) as $name => $value ) {
		$value = 'src' === $name ? esc_url( $value ) : esc_attr( $value );
		$html .= sprintf( ' %s="%s"', esc_attr( $name ), $value );
	}
	echo $html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- échappé ci-dessus.
}

function cdje38_logo_pied(): void {
	cdje38_logo( (int) get_theme_mod( 'cdje38_logo_pied' ), array( 'class' => 'pied__logo' ) );
}

function cdje38_filigrane( string $classe ): void {
	$id  = (int) get_theme_mod( 'cdje38_filigrane' );
	$url = $id ? wp_get_attachment_url( $id ) : false;
	if ( ! $url ) {
		return;
	}
	$meta = wp_get_attachment_metadata( $id );
	printf(
		'<img class="%s" src="%s" alt="" aria-hidden="true" width="%d" height="%d" loading="lazy">',
		esc_attr( $classe ),
		esc_url( $url ),
		(int) ( $meta['width'] ?? 0 ),
		(int) ( $meta['height'] ?? 0 )
	);
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_setting(
		'cdje38_logo_accueil',
		array(
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'cdje38_logo_accueil',
			array(
				'label'       => __( "Logo animé de l'accueil", 'cdje38' ),
				'description' => __( 'Réduit empilé charbon (reduit.svg), en SVG : ses lettres sont animées une à une.', 'cdje38' ),
				'section'     => 'title_tagline',
				'mime_type'   => 'image',
				'priority'    => 9,
			)
		)
	);

	$wp_customize->add_setting(
		'cdje38_logo_pied',
		array(
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'cdje38_logo_pied',
			array(
				'label'       => __( 'Logo du pied de page', 'cdje38' ),
				'description' => __( 'Version blanche du logo primaire, sur fond bleu royal.', 'cdje38' ),
				'section'     => 'title_tagline',
				'mime_type'   => 'image',
				'priority'    => 9,
			)
		)
	);

	$wp_customize->add_setting(
		'cdje38_logo_compact',
		array(
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'cdje38_logo_compact',
			array(
				'label'       => __( "Logo de l'en-tête sur mobile", 'cdje38' ),
				'description' => __( 'Réduit horizontal, charbon (horizontal.svg). Le logo principal ci-dessus est le primaire, affiché sur ordinateur.', 'cdje38' ),
				'section'     => 'title_tagline',
				'mime_type'   => 'image',
				'priority'    => 9,
			)
		)
	);

	$wp_customize->add_setting(
		'cdje38_filigrane',
		array(
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'cdje38_filigrane',
			array(
				'label'       => __( 'Filigrane', 'cdje38' ),
				'description' => __( 'Le 38 du réduit empilé, en #1D4C86 (fili-38.svg). Décor du bandeau bleu de l\'en-tête et du menu mobile.', 'cdje38' ),
				'section'     => 'title_tagline',
				'mime_type'   => 'image',
				'priority'    => 9,
			)
		)
	);
} );

function cdje38_logo_accueil( string $classe ): void {
	$id      = (int) get_theme_mod( 'cdje38_logo_accueil' );
	$fichier = $id ? get_attached_file( $id ) : '';

	if ( ! $fichier || 'image/svg+xml' !== get_post_mime_type( $id ) || ! is_readable( $fichier ) ) {
		return;
	}

	$svg = (string) file_get_contents( $fichier );
	$svg = (string) preg_replace( '/<svg\b[^>]*?\s(viewBox="[^"]*")[^>]*>/i', '<svg $1>', $svg, 1 );
	$svg = (string) preg_replace(
		'/<svg\b/i',
		sprintf( '<svg class="%s" role="img" aria-label="%s" focusable="false"', esc_attr( $classe ), esc_attr( cdje38_logo_alt() ) ),
		$svg,
		1
	);

	echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG nettoyé au téléversement par cdje38-core.
}

function cdje38_logo_entete(): void {
	$id_primaire = (int) get_theme_mod( 'custom_logo' );
	$id_compact  = (int) get_theme_mod( 'cdje38_logo_compact' );
	$url_compact = $id_compact ? wp_get_attachment_url( $id_compact ) : false;

	if ( ! $url_compact ) {
		cdje38_logo( $id_primaire, array( 'class' => 'entete__logo-image', 'fetchpriority' => 'high' ) );
		return;
	}

	$url_primaire = $id_primaire ? wp_get_attachment_url( $id_primaire ) : false;
	echo '<picture>';
	if ( $url_primaire ) {
		$meta_primaire = wp_get_attachment_metadata( $id_primaire );
		printf(
			'<source media="(min-width: 1200px) and (hover: hover)" srcset="%s" width="%d" height="%d">',
			esc_url( $url_primaire ),
			(int) ( $meta_primaire['width'] ?? 0 ),
			(int) ( $meta_primaire['height'] ?? 0 )
		);
	}
	cdje38_logo( $id_compact, array( 'class' => 'entete__logo-image', 'fetchpriority' => 'high' ) );
	echo '</picture>';
}

function cdje38_icone( string $nom ): void {
	$traces = array(
		'menu'        => '<path d="M4 6.5h16M4 12h16M4 17.5h16"/>',
		'fermer'      => '<path d="M6 6l12 12M18 6 6 18"/>',
		'plus'        => '<path d="M5 12h14"/><path class="icone__vertical" d="M12 5v14"/>',
		'haut'        => '<path d="M12 19V5M5.5 11.5 12 5l6.5 6.5"/>',
		'courriel'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/>',
		'telephone'   => '<path d="M21 16.4v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 3.1 3.6 2 2 0 0 1 5.1 1.5h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L9.1 9.4a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'lieu'        => '<path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'telecharger' => '<path d="M12 4v11M6.5 10 12 15.5 17.5 10M5 20h14"/>',
	);
	if ( ! isset( $traces[ $nom ] ) ) {
		return;
	}
	printf(
		'<svg class="icone icone--%s" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( $nom ),
		$traces[ $nom ] // phpcs:ignore WordPress.Security.EscapeOutput -- tracés fixes du thème.
	);
}

add_filter(
	'wp_nav_menu_objects',
	function ( array $elements ): array {
		$enfants = array();
		foreach ( $elements as $element ) {
			if ( $element->menu_item_parent ) {
				$enfants[ (int) $element->menu_item_parent ][] = $element;
			}
		}
		$enfants_uniques = array_filter(
			$enfants,
			function ( array $liste ): bool {
				return 1 === count( $liste );
			}
		);
		if ( ! $enfants_uniques ) {
			return $elements;
		}
		$elements_retires = array();
		foreach ( $enfants_uniques as $liste ) {
			$elements_retires[] = (int) $liste[0]->ID;
		}
		foreach ( $elements as $element ) {
			if ( isset( $enfants_uniques[ (int) $element->ID ] ) ) {
				$element->classes = array_values( array_diff( (array) $element->classes, array( 'menu-item-has-children' ) ) );
			}
		}
		return array_values(
			array_filter(
				$elements,
				function ( $element ) use ( $elements_retires ): bool {
					return ! in_array( (int) $element->ID, $elements_retires, true );
				}
			)
		);
	}
);

add_filter(
	'nav_menu_item_id',
	function ( $id_element, $element, $arguments ) {
		return empty( $arguments->cdje38_tiroir ) ? $id_element : '';
	},
	10,
	3
);

function cdje38_dernier_parent_tiroir( ?int $nouvel_id = null ): int {
	static $id_parent = 0;
	if ( null !== $nouvel_id ) {
		$id_parent = $nouvel_id;
	}
	return $id_parent;
}

add_filter(
	'walker_nav_menu_start_el',
	function ( $sortie, $element, $profondeur, $arguments ) {
		if ( empty( $arguments->cdje38_tiroir ) || 0 !== $profondeur || ! in_array( 'menu-item-has-children', (array) $element->classes, true ) ) {
			return $sortie;
		}
		cdje38_dernier_parent_tiroir( (int) $element->ID );
		ob_start();
		cdje38_icone( 'plus' );
		$icone = ob_get_clean();
		return $sortie . sprintf(
			'<button class="tiroir__deplier" type="button" aria-expanded="false" aria-controls="tiroir-sous-menu-%1$d" aria-label="%2$s">%3$s</button>',
			(int) $element->ID,
			esc_attr( sprintf( __( 'Afficher les pages de la rubrique %s', 'cdje38' ), $element->title ) ),
			$icone // phpcs:ignore WordPress.Security.EscapeOutput -- icône fixe du thème.
		);
	},
	10,
	4
);

add_filter(
	'nav_menu_submenu_attributes',
	function ( $attributs, $arguments ) {
		if ( empty( $arguments->cdje38_tiroir ) ) {
			return $attributs;
		}
		$attributs['id']     = 'tiroir-sous-menu-' . cdje38_dernier_parent_tiroir();
		$attributs['hidden'] = 'hidden';
		return $attributs;
	},
	10,
	2
);

function cdje38_case_damier( string $teinte, int $colonne, int $ligne, int $taille ): string {
	return sprintf(
		'<rect class="damier-entete__case--%1$s" x="%2$d" y="%3$d" width="%4$d" height="%4$d"/>',
		$teinte,
		$colonne * $taille,
		$ligne * $taille,
		$taille
	);
}

function cdje38_teinte_damier( string $graine ): string {
	$teintes = array( 'royal', 'filigrane', 'ciel', 'vercorin', 'royal', 'filigrane', 'ciel' );
	return $teintes[ crc32( $graine ) % count( $teintes ) ];
}

function cdje38_case_tiree( string $graine, float $probabilite, bool $en_damier, bool $clairseme ): bool {
	$tirage = ( crc32( $graine ) % 1000 ) / 1000;
	if ( $tirage >= $probabilite ) {
		return false;
	}
	return ! ( $clairseme && ! $en_damier && $tirage > $probabilite * 0.5 );
}

function cdje38_damier_entete(): void {
	$colonnes        = 40;
	$bordure         = 24;
	$lignes          = 6;
	$taille          = 20;
	$debut_citation  = 15;
	$lignes_citation = array( 1, 4 );
	$cases           = '';

	for ( $colonne = 0; $colonne < $colonnes + $bordure; $colonne++ ) {
		for ( $ligne = 0; $ligne < $lignes; $ligne++ ) {
			if ( $colonne >= $colonnes ) {
				$teinte = $colonnes === $colonne ? 'ciel' : cdje38_teinte_damier( "plein-$colonne-$ligne" );
				$cases .= cdje38_case_damier( $teinte, $colonne, $ligne, $taille );
				continue;
			}

			if ( $colonne >= $debut_citation && $ligne >= $lignes_citation[0] && $ligne <= $lignes_citation[1] ) {
				continue;
			}

			$avancee     = $colonne / ( $colonnes - 1 );
			$probabilite = $avancee > 0.36 ? 0.86 : pow( $avancee / 0.36, 1.8 ) * 0.8 + ( $ligne / ( $lignes - 1 ) ) * 0.12 - 0.05;

			if ( cdje38_case_tiree( "case-$colonne-$ligne", $probabilite, 0 === ( $colonne + $ligne ) % 2, $avancee <= 0.36 ) ) {
				$cases .= cdje38_case_damier( cdje38_teinte_damier( "teinte-$colonne-$ligne" ), $colonne, $ligne, $taille );
			}
		}
	}

	$hauteur_citation = ( $lignes_citation[1] - $lignes_citation[0] + 1 ) * $taille;
	$haut_citation    = $lignes_citation[0] * $taille;
	$bord_droit       = $colonnes * $taille - 30;

	$citation = sprintf(
		'<rect class="damier-entete__case--royal" x="%1$d" y="%2$d" width="%3$d" height="%4$d"/><text class="damier-entete__citation" text-anchor="end"><tspan x="%5$d" y="%6$d">%7$s <tspan class="damier-entete__fort">%8$s</tspan> %9$s</tspan><tspan x="%5$d" y="%10$d">%11$s<tspan class="damier-entete__fort">%12$s</tspan></tspan></text>',
		$debut_citation * $taille,
		$haut_citation,
		( $colonnes - $debut_citation ) * $taille,
		$hauteur_citation,
		$bord_droit,
		$haut_citation + 35,
		esc_html( mb_strtoupper( __( 'Le plus grand', 'cdje38' ) ) ),
		esc_html( mb_strtoupper( __( 'échec', 'cdje38' ) ) ),
		esc_html( mb_strtoupper( __( 'est de ne pas', 'cdje38' ) ) ),
		$haut_citation + 63,
		esc_html( mb_strtoupper( __( 'avoir le courage d’', 'cdje38' ) ) ),
		esc_html( mb_strtoupper( __( 'oser', 'cdje38' ) ) )
	);

	printf(
		'<svg class="damier-entete damier-entete--droite" viewBox="0 0 %1$d %2$d" preserveAspectRatio="xMaxYMax slice" role="img" aria-label="%3$s" focusable="false">%4$s%5$s</svg>',
		( $colonnes + $bordure ) * $taille,
		$lignes * $taille,
		esc_attr__( 'Le plus grand échec est de ne pas avoir le courage d’oser', 'cdje38' ),
		$cases, // phpcs:ignore WordPress.Security.EscapeOutput -- cases générées ci-dessus.
		$citation // phpcs:ignore WordPress.Security.EscapeOutput -- textes échappés ci-dessus.
	);
}

function cdje38_damier_entete_gauche(): void {
	$colonnes = 24;
	$lignes   = 6;
	$taille   = 20;
	$cases    = '';

	for ( $colonne = 0; $colonne < $colonnes; $colonne++ ) {
		for ( $ligne = 0; $ligne < $lignes; $ligne++ ) {
			$eloignement = 1 - $colonne / ( $colonnes - 1 );
			$probabilite = pow( $eloignement, 1.4 ) * 0.95 + ( $ligne / ( $lignes - 1 ) ) * 0.08 - 0.06;

			if ( cdje38_case_tiree( "gauche-$colonne-$ligne", $probabilite, 0 === ( $colonne + $ligne ) % 2, $eloignement < 0.6 ) ) {
				$cases .= cdje38_case_damier( cdje38_teinte_damier( "teinte-gauche-$colonne-$ligne" ), $colonne, $ligne, $taille );
			}
		}
	}

	printf(
		'<svg class="damier-entete damier-entete--gauche" viewBox="0 0 %1$d %2$d" preserveAspectRatio="xMaxYMax slice" aria-hidden="true" focusable="false">%3$s</svg>',
		$colonnes * $taille,
		$lignes * $taille,
		$cases // phpcs:ignore WordPress.Security.EscapeOutput -- cases générées ci-dessus.
	);
}

function cdje38_damier_bandeau(): void {
	$colonnes = 96;
	$lignes   = 48;
	$taille   = 17;
	$rangees  = '';

	for ( $ligne = 0; $ligne < $lignes; $ligne++ ) {
		$cases = '';
		for ( $colonne = 0; $colonne < $colonnes; $colonne++ ) {
			$vers_la_droite = $colonne / ( $colonnes - 1 );
			$vers_le_bas    = $ligne / ( $lignes - 1 );


			$probabilite = ( $vers_la_droite * 0.75 + pow( $vers_le_bas, 2.2 ) - 0.85 ) * 1.2;

			if ( cdje38_case_tiree( "bandeau-$colonne-$ligne", $probabilite, 0 === ( $colonne + $ligne ) % 2, $probabilite < 0.5 ) ) {
				$cases .= cdje38_case_damier( cdje38_teinte_damier( "teinte-bandeau-$colonne-$ligne" ), $colonne, $ligne, $taille );
			}
		}
		if ( $cases ) {
			$rangees .= '<g class="bandeau__rangee">' . $cases . '</g>';
		}
	}

	printf(
		'<svg class="bandeau__damier" width="%1$d" height="%2$d" viewBox="0 0 %1$d %2$d" shape-rendering="crispEdges" aria-hidden="true" focusable="false">%3$s</svg>',
		$colonnes * $taille,
		$lignes * $taille,
		$rangees // phpcs:ignore WordPress.Security.EscapeOutput -- cases générées ci-dessus.
	);
}
