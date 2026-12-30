<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

function cdje38_core_afficher_champ_club_compte( $utilisateur ): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$club_actuel = $utilisateur instanceof WP_User ? (int) get_user_meta( $utilisateur->ID, '_cdje_club_id', true ) : 0;
	$clubs       = get_posts(
		array(
			'post_type'      => CDJE38_CORE_CLUB,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	wp_nonce_field( 'cdje38_club_compte', 'cdje38_club_compte_nonce' );
	?>
	<h2><?php esc_html_e( 'Club', 'cdje38-core' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="cdje38-club-compte"><?php esc_html_e( 'Club du compte', 'cdje38-core' ); ?></label></th>
			<td>
				<select id="cdje38-club-compte" name="cdje38_club_compte">
					<option value="0"><?php esc_html_e( 'Aucun club', 'cdje38-core' ); ?></option>
					<?php foreach ( $clubs as $club ) : ?>
						<option value="<?php echo esc_attr( (string) $club->ID ); ?>"<?php selected( $club_actuel, $club->ID ); ?>><?php echo esc_html( wp_strip_all_tags( get_the_title( $club ) ) ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Obligatoire pour un compte « Président de club » : il ne pourra modifier que la fiche, les tournois et les actualités de ce club.', 'cdje38-core' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}
add_action( 'user_new_form', 'cdje38_core_afficher_champ_club_compte' );
add_action( 'show_user_profile', 'cdje38_core_afficher_champ_club_compte' );
add_action( 'edit_user_profile', 'cdje38_core_afficher_champ_club_compte' );

function cdje38_core_enregistrer_club_compte( int $id_utilisateur ): void {
	if (
		! current_user_can( 'manage_options' )
		|| ! isset( $_POST['cdje38_club_compte_nonce'], $_POST['cdje38_club_compte'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cdje38_club_compte_nonce'] ) ), 'cdje38_club_compte' )
	) {
		return;
	}
	$club = absint( wp_unslash( $_POST['cdje38_club_compte'] ) );
	if ( $club && CDJE38_CORE_CLUB === get_post_type( $club ) ) {
		update_user_meta( $id_utilisateur, '_cdje_club_id', $club );
		return;
	}
	delete_user_meta( $id_utilisateur, '_cdje_club_id' );
}
add_action( 'user_register', 'cdje38_core_enregistrer_club_compte' );
add_action( 'personal_options_update', 'cdje38_core_enregistrer_club_compte' );
add_action( 'edit_user_profile_update', 'cdje38_core_enregistrer_club_compte' );
