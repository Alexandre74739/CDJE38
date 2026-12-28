<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

function cdje38_core_champs_coordonnees(): array {
	return array(
		'cdje38_courriel'  => array(
			'libelle'     => __( 'E-mail du comité', 'cdje38-core' ),
			'description' => __( 'Affiché dans le pied de page de toutes les pages.', 'cdje38-core' ),
			'type'        => 'email',
			'defaut'      => 'cdjeisere@gmail.com',
		),
		'cdje38_telephone' => array(
			'libelle'     => __( 'Téléphone du comité', 'cdje38-core' ),
			'description' => __( 'Affiché dans le pied de page. Laissez vide pour ne pas l’afficher.', 'cdje38-core' ),
			'type'        => 'telephone',
			'defaut'      => '',
		),
		'cdje38_adresse'   => array(
			'libelle'     => __( 'Adresse postale du comité', 'cdje38-core' ),
			'description' => __( 'Une ligne par ligne d’adresse. Laissez vide pour ne pas l’afficher.', 'cdje38-core' ),
			'type'        => 'lignes',
			'defaut'      => '',
		),
	);
}

function cdje38_core_nettoyer_coordonnee( string $type, $valeur ): string {
	$valeur = trim( (string) $valeur );
	return match ( $type ) {
		'email'     => sanitize_email( $valeur ),
		'telephone' => trim( (string) preg_replace( '/[^0-9+ .]/', '', $valeur ) ),
		'lignes'    => sanitize_textarea_field( $valeur ),
		default     => sanitize_text_field( $valeur ),
	};
}

add_action( 'admin_init', function () {
	add_settings_section(
		'cdje38_coordonnees',
		__( 'Coordonnées du comité', 'cdje38-core' ),
		'__return_false',
		'general'
	);

	foreach ( cdje38_core_champs_coordonnees() as $cle => $champ ) {
		register_setting(
			'general',
			$cle,
			array(
				'type'              => 'string',
				'default'           => $champ['defaut'],
				'sanitize_callback' => function ( $valeur ) use ( $champ ) {
					return cdje38_core_nettoyer_coordonnee( $champ['type'], $valeur );
				},
			)
		);
		add_settings_field(
			$cle,
			$champ['libelle'],
			'cdje38_core_afficher_champ_coordonnee',
			'general',
			'cdje38_coordonnees',
			array(
				'label_for' => $cle,
				'champ'     => $champ,
			)
		);
	}
} );

function cdje38_core_afficher_champ_coordonnee( array $arguments ): void {
	$cle    = $arguments['label_for'];
	$champ  = $arguments['champ'];
	$valeur = (string) get_option( $cle, $champ['defaut'] );

	if ( 'lignes' === $champ['type'] ) {
		printf(
			'<textarea id="%1$s" name="%1$s" rows="3" class="regular-text">%2$s</textarea>',
			esc_attr( $cle ),
			esc_textarea( $valeur )
		);
	} else {
		printf(
			'<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="regular-text">',
			'email' === $champ['type'] ? 'email' : ( 'telephone' === $champ['type'] ? 'tel' : 'text' ),
			esc_attr( $cle ),
			esc_attr( $valeur )
		);
	}
	printf( '<p class="description">%s</p>', esc_html( $champ['description'] ) );
}

function cdje38_core_coordonnees(): array {
	$coordonnees = array();
	foreach ( cdje38_core_champs_coordonnees() as $cle => $champ ) {
		$coordonnees[ substr( $cle, strlen( 'cdje38_' ) ) ] = cdje38_core_nettoyer_coordonnee( $champ['type'], get_option( $cle, $champ['defaut'] ) );
	}
	return $coordonnees;
}
