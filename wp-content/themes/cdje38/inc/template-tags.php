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

function cdje38_date_longue( string $ymd ): string {
	$timestamp = strtotime( $ymd );
	return $timestamp ? wp_date( 'l j F Y', $timestamp ) : '';
}

function cdje38_filigrane_url(): string {
	$id = (int) get_theme_mod( 'cdje38_filigrane' );
	return $id ? (string) wp_get_attachment_url( $id ) : '';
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
