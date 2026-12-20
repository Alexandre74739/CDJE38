<?php
/**
 * Petites fonctions d'affichage réutilisées par les gabarits.
 *
 * Les logos vivent dans la médiathèque WordPress, pas dans le thème :
 * - en-tête : Personnaliser > Identité du site > Logo (réduit horizontal, charbon) ;
 * - pied de page : Personnaliser > Identité du site > Logo du pied de page (primaire, blanc) ;
 * - favicon : Personnaliser > Identité du site > Icône du site.
 *
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

/**
 * Texte alternatif unique du logo (README, section Logos).
 */
function cdje38_logo_alt(): string {
	return __( "CDJE38, Comité Départemental du Jeu d'Échecs de l'Isère", 'cdje38' );
}

/**
 * Affiche un logo de la médiathèque, avec le texte alternatif de la charte.
 * Sans logo choisi, affiche le nom du site pour que le lien reste utilisable.
 *
 * @param int   $attachment_id ID du fichier dans la médiathèque.
 * @param array $attrs         Attributs HTML supplémentaires (class...).
 */
function cdje38_logo( int $attachment_id, array $attrs = array() ): void {
	$url = $attachment_id ? wp_get_attachment_url( $attachment_id ) : false;

	if ( ! $url || ! str_starts_with( (string) get_post_mime_type( $attachment_id ), 'image/' ) ) {
		echo '<span class="logo-texte">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
		return;
	}

	// wp_get_attachment_image() ignore les SVG : on construit la balise à partir des
	// dimensions enregistrées par cdje38-core (includes/svg.php).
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

/**
 * Logo de l'en-tête (logo personnalisé de WordPress).
 */
function cdje38_logo_entete(): void {
	cdje38_logo( (int) get_theme_mod( 'custom_logo' ), array( 'fetchpriority' => 'high' ) );
}

/**
 * Logo du pied de page (réglage du thème cdje38_logo_pied).
 */
function cdje38_logo_pied(): void {
	cdje38_logo( (int) get_theme_mod( 'cdje38_logo_pied' ), array( 'class' => 'pied__logo' ) );
}

/**
 * Ajoute le choix du logo du pied de page dans Personnaliser > Identité du site.
 */
add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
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
} );

/**
 * Date au format de la charte : « samedi 14 mars 2027 ».
 *
 * @param string $ymd Date au format Y-m-d.
 */
function cdje38_date_longue( string $ymd ): string {
	$timestamp = strtotime( $ymd );
	return $timestamp ? wp_date( 'l j F Y', $timestamp ) : '';
}
