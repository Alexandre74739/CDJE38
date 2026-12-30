<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_texte_page_introuvable(): string {
	$page = function_exists( 'cdje38_core_page_introuvable' ) ? cdje38_core_page_introuvable() : null;
	if ( $page && '' !== trim( $page->post_content ) ) {
		return (string) apply_filters( 'the_content', $page->post_content );
	}
	return sprintf(
		'<h1>%1$s</h1><p>%2$s</p><div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%3$s">%4$s</a></div></div>',
		esc_html__( 'Cette page est introuvable', 'cdje38' ),
		esc_html__( 'L’adresse demandée n’existe pas ou plus : la page a peut-être été déplacée, renommée ou retirée. Les tournois, les clubs et les actualités des échecs à Grenoble et en Isère vous attendent sur l’accueil.', 'cdje38' ),
		esc_url( home_url( '/' ) ),
		esc_html__( 'Retour à l’accueil', 'cdje38' )
	);
}
