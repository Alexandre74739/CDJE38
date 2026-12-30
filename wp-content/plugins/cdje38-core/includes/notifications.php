<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

function cdje38_core_courriel_comite(): string {
	$coordonnees = function_exists( 'cdje38_core_coordonnees' ) ? cdje38_core_coordonnees() : array();
	return ! empty( $coordonnees['courriel'] ) ? (string) $coordonnees['courriel'] : (string) get_option( 'admin_email' );
}

function cdje38_core_nom_type_publication( string $type ): string {
	$objet = get_post_type_object( $type );
	return $objet ? (string) $objet->labels->singular_name : $type;
}

add_action(
	'transition_post_status',
	function ( string $nouveau_statut, string $ancien_statut, WP_Post $publication ) {
		if ( 'publish' !== $nouveau_statut || 'publish' === $ancien_statut || wp_is_post_revision( $publication ) ) {
			return;
		}
		if ( ! in_array( $publication->post_type, array( 'post', 'cdje_evenement', CDJE38_CORE_CLUB ), true ) ) {
			return;
		}
		$auteur = wp_get_current_user();
		if ( ! in_array( CDJE38_CORE_ROLE_PRESIDENT, (array) $auteur->roles, true ) ) {
			return;
		}

		$club     = (int) get_user_meta( $auteur->ID, '_cdje_club_id', true );
		$nom_club = $club ? wp_strip_all_tags( get_the_title( $club ) ) : __( 'un club', 'cdje38-core' );
		$titre    = wp_strip_all_tags( get_the_title( $publication ) );

		wp_mail(
			cdje38_core_courriel_comite(),
			sprintf( __( 'Nouvelle publication sur le site : %1$s (%2$s)', 'cdje38-core' ), $titre, $nom_club ),
			implode(
				"\n",
				array(
					sprintf( __( '%1$s vient de publier sur le site du comité, sans validation préalable.', 'cdje38-core' ), $nom_club ),
					'',
					sprintf( __( 'Titre : %s', 'cdje38-core' ), $titre ),
					sprintf( __( 'Type : %s', 'cdje38-core' ), cdje38_core_nom_type_publication( $publication->post_type ) ),
					sprintf( __( 'Publié par : %s', 'cdje38-core' ), $auteur->display_name ),
					'',
					sprintf( __( 'Voir la publication : %s', 'cdje38-core' ), get_permalink( $publication ) ),
					sprintf( __( 'La modifier ou la retirer : %s', 'cdje38-core' ), admin_url( 'post.php?post=' . $publication->ID . '&action=edit' ) ),
				)
			)
		);
	},
	10,
	3
);
