<?php
/**
 * Rôle « Directeur de club » et rattachement d'un compte à son club.
 *
 * Les contenus appartiennent au club, pas au compte : un nouveau directeur
 * rattaché au même club retrouve tout ce que son prédécesseur a publié.
 * Le rattachement est la méta utilisateur _cdje_club_id.
 *
 * Droits de départ : ceux d'un auteur WordPress (téléverser des fichiers,
 * publier des actualités). Les droits sur les clubs et les événements
 * s'ajouteront avec leurs types de contenu (docs/architecture.md).
 *
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_ROLE_DIRECTEUR = 'cdje_directeur';

/**
 * Version des rôles : l'augmenter à chaque changement de droits pour que
 * cdje38_core_installer_roles() les réenregistre au prochain chargement.
 */
const CDJE38_CORE_ROLES_VERSION = '1';

/**
 * Crée ou met à jour le rôle. Appelée à l'activation et après une mise à jour.
 */
function cdje38_core_installer_roles(): void {
	remove_role( CDJE38_CORE_ROLE_DIRECTEUR );
	add_role(
		CDJE38_CORE_ROLE_DIRECTEUR,
		__( 'Directeur de club', 'cdje38-core' ),
		array(
			'read'                   => true,
			'upload_files'           => true,
			'edit_posts'             => true,
			'edit_published_posts'   => true,
			'publish_posts'          => true,
			'delete_posts'           => true,
			'delete_published_posts' => true,
		)
	);
	update_option( 'cdje38_core_roles_version', CDJE38_CORE_ROLES_VERSION );
}

add_action( 'init', function () {
	if ( get_option( 'cdje38_core_roles_version' ) !== CDJE38_CORE_ROLES_VERSION ) {
		cdje38_core_installer_roles();
	}
} );

/**
 * ID du club d'un utilisateur, 0 s'il n'est rattaché à aucun club.
 */
function cdje38_core_club_utilisateur( int $user_id = 0 ): int {
	return (int) get_user_meta( $user_id ?: get_current_user_id(), '_cdje_club_id', true );
}

/**
 * Vrai si l'utilisateur ne voit que les contenus de son club
 * (directeur de club), faux pour les administrateurs.
 */
function cdje38_core_est_limite_a_son_club( int $user_id = 0 ): bool {
	$user = get_userdata( $user_id ?: get_current_user_id() );
	return $user && in_array( CDJE38_CORE_ROLE_DIRECTEUR, (array) $user->roles, true ) && ! user_can( $user, 'edit_others_posts' );
}
