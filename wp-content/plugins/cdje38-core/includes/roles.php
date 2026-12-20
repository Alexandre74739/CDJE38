<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_ROLE_PRESIDENT = 'cdje_president';

const CDJE38_CORE_CAP_ESPACE_CLUB = 'cdje_espace_club';

const CDJE38_CORE_ROLES_VERSION = '2';

function cdje38_core_installer_roles(): void {
	foreach ( get_users( array( 'role' => 'cdje_directeur' ) ) as $ancien ) {
		$ancien->set_role( CDJE38_CORE_ROLE_PRESIDENT );
	}
	remove_role( 'cdje_directeur' );

	remove_role( CDJE38_CORE_ROLE_PRESIDENT );
	add_role(
		CDJE38_CORE_ROLE_PRESIDENT,
		__( 'Président de club', 'cdje38-core' ),
		array(
			'read'                      => true,
			'upload_files'              => true,
			'edit_posts'                => true,
			'edit_published_posts'      => true,
			'publish_posts'             => true,
			'delete_posts'              => true,
			'delete_published_posts'    => true,
			CDJE38_CORE_CAP_ESPACE_CLUB => true,
		)
	);

	$admin = get_role( 'administrator' );
	if ( $admin ) {
		$admin->add_cap( CDJE38_CORE_CAP_ESPACE_CLUB );
	}

	update_option( 'cdje38_core_roles_version', CDJE38_CORE_ROLES_VERSION );
}

add_action( 'init', function () {
	if ( get_option( 'cdje38_core_roles_version' ) !== CDJE38_CORE_ROLES_VERSION ) {
		cdje38_core_installer_roles();
	}
} );

function cdje38_core_club_utilisateur( int $user_id = 0 ): int {
	return (int) get_user_meta( $user_id ?: get_current_user_id(), '_cdje_club_id', true );
}

function cdje38_core_est_limite_a_son_club( int $user_id = 0 ): bool {
	$user = get_userdata( $user_id ?: get_current_user_id() );
	return $user && in_array( CDJE38_CORE_ROLE_PRESIDENT, (array) $user->roles, true ) && ! user_can( $user, 'edit_others_posts' );
}
