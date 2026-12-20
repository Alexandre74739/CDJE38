<?php
/**
 * Médiathèque partagée par l'équipe du comité et les directeurs de club.
 *
 * - Administrateurs : voient et gèrent tous les fichiers, peuvent téléverser des SVG.
 * - Directeurs de club : téléversent affiches (JPG, PNG, WebP) et PDF, voient et
 *   modifient les fichiers de leur club, y compris ceux de leur prédécesseur.
 *
 * Chaque fichier téléversé par un directeur reçoit la méta _cdje_club_id.
 * Le filtrage couvre la grille de la médiathèque (AJAX), la vue liste et l'API REST,
 * car le filtre AJAX seul ne protège pas /wp/v2/media.
 *
 * Les fichiers restent publics une fois publiés : ils sont faits pour être affichés
 * sur le site. Ils ne sont jamais versionnés (wp-content/uploads est dans .gitignore).
 *
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

/** Taille maximale d'un fichier téléversé par un directeur. */
const CDJE38_CORE_TAILLE_MAX_DIRECTEUR = 10 * MB_IN_BYTES;

/**
 * Types de fichiers autorisés pour les directeurs : affiches et documents.
 */
add_filter( 'upload_mimes', function ( array $mimes ): array {
	if ( ! cdje38_core_est_limite_a_son_club() ) {
		return $mimes;
	}
	return array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
		'pdf'          => 'application/pdf',
	);
}, 30 );

/**
 * Taille maximale pour les directeurs. WordPress réduit déjà les images
 * de plus de 2560 px ; ce plafond protège surtout l'espace disque de l'hébergement.
 */
add_filter( 'upload_size_limit', function ( int $taille ): int {
	return cdje38_core_est_limite_a_son_club() ? min( $taille, CDJE38_CORE_TAILLE_MAX_DIRECTEUR ) : $taille;
} );

/**
 * Rattache chaque nouveau fichier au club de la personne qui le téléverse.
 */
add_action( 'add_attachment', function ( int $attachment_id ) {
	$club = cdje38_core_club_utilisateur();
	if ( $club ) {
		update_post_meta( $attachment_id, '_cdje_club_id', $club );
	}
} );

/**
 * Arguments de requête qui limitent la médiathèque au club du directeur.
 * Sans club, le directeur ne voit que ses propres fichiers.
 */
function cdje38_core_limiter_requete_media( array $args ): array {
	if ( ! cdje38_core_est_limite_a_son_club() ) {
		return $args;
	}
	$club = cdje38_core_club_utilisateur();
	if ( $club ) {
		$args['meta_query']   = $args['meta_query'] ?? array();
		$args['meta_query'][] = array(
			'key'   => '_cdje_club_id',
			'value' => $club,
		);
	} else {
		$args['author'] = get_current_user_id();
	}
	return $args;
}

// Grille de la médiathèque et fenêtre « Ajouter un média ».
add_filter( 'ajax_query_attachments_args', 'cdje38_core_limiter_requete_media' );

// API REST /wp/v2/media, utilisée par l'éditeur de blocs.
add_filter( 'rest_attachment_query', 'cdje38_core_limiter_requete_media' );

// Vue liste de Médias (upload.php?mode=list).
add_action( 'pre_get_posts', function ( WP_Query $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'attachment' !== $query->get( 'post_type' ) ) {
		return;
	}
	foreach ( cdje38_core_limiter_requete_media( array() ) as $cle => $valeur ) {
		$query->set( $cle, $valeur );
	}
} );

/**
 * Droits sur un fichier : un directeur peut modifier et supprimer les fichiers
 * de son club, quel que soit le compte qui les a téléversés, et aucun autre.
 */
add_filter( 'map_meta_cap', function ( array $caps, string $cap, int $user_id, array $args ): array {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post' ), true ) || empty( $args[0] ) ) {
		return $caps;
	}
	$post = get_post( (int) $args[0] );
	if ( ! $post || 'attachment' !== $post->post_type || ! cdje38_core_est_limite_a_son_club( $user_id ) ) {
		return $caps;
	}

	$club_fichier = (int) get_post_meta( $post->ID, '_cdje_club_id', true );
	$club_user    = cdje38_core_club_utilisateur( $user_id );

	if ( $club_user && $club_fichier === $club_user ) {
		return array( 'upload_files' );
	}
	if ( ! $club_fichier && (int) $post->post_author === $user_id ) {
		return $caps;
	}
	return array( 'do_not_allow' );
}, 10, 4 );
