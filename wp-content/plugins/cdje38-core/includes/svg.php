<?php
/**
 * Téléversement des SVG dans la médiathèque, réservé aux administrateurs.
 *
 * WordPress refuse les SVG par défaut : un SVG est du XML et peut porter du
 * JavaScript (XSS), des entités externes (XXE) ou des liens vers des ressources
 * distantes. Comme l'extension Safe SVG de 10up, on applique trois règles :
 * 1. seuls les administrateurs peuvent téléverser un SVG ;
 * 2. chaque fichier est nettoyé par enshrined/svg-sanitize (vendor/svg-sanitizer) ;
 * 3. un fichier impossible à nettoyer est refusé.
 *
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Charge la bibliothèque de nettoyage (espace de noms enshrined\svgSanitize).
 */
spl_autoload_register( function ( string $class ) {
	$prefix = 'enshrined\\svgSanitize\\';
	if ( ! str_starts_with( $class, $prefix ) ) {
		return;
	}
	$file = CDJE38_CORE_DIR . 'vendor/svg-sanitizer/src/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
	if ( is_readable( $file ) ) {
		require $file;
	}
} );

/**
 * Autorise le type SVG pour les administrateurs uniquement.
 */
add_filter( 'upload_mimes', function ( array $mimes ): array {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}, 20 );

/**
 * PHP peut détecter un SVG sans en-tête XML comme text/plain ou text/xml :
 * on confirme le type à partir de l'extension et du contenu.
 */
add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename ) {
	if ( ! current_user_can( 'manage_options' ) || 'svg' !== strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) ) {
		return $data;
	}
	$head = (string) file_get_contents( $file, false, null, 0, 2048 );
	if ( false !== stripos( $head, '<svg' ) ) {
		$data['ext']             = 'svg';
		$data['type']            = 'image/svg+xml';
		$data['proper_filename'] = false;
	}
	return $data;
}, 10, 3 );

/**
 * Nettoie chaque SVG avant son enregistrement, quel que soit le chemin
 * (médiathèque, éditeur, WP-CLI). Un fichier impossible à nettoyer est refusé.
 */
add_filter( 'wp_handle_upload_prefilter', 'cdje38_core_nettoyer_svg' );
add_filter( 'wp_handle_sideload_prefilter', 'cdje38_core_nettoyer_svg' );

function cdje38_core_nettoyer_svg( array $file ): array {
	if ( 'svg' !== strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) ) ) {
		return $file;
	}

	$refus = __( 'Ce fichier SVG est invalide ou contient du code, il a été refusé.', 'cdje38-core' );
	$brut  = file_get_contents( $file['tmp_name'] );
	if ( false === $brut ) {
		$file['error'] = $refus;
		return $file;
	}

	$sanitizer = new \enshrined\svgSanitize\Sanitizer();
	$sanitizer->removeRemoteReferences( true );
	$propre = $sanitizer->sanitize( $brut );

	if ( false === $propre || '' === trim( $propre ) ) {
		$file['error'] = $refus;
		return $file;
	}

	// Défense en profondeur : rien d'exécutable ne doit subsister.
	if ( preg_match( '/<script|\son[a-z]+\s*=|javascript:/i', $propre ) ) {
		$file['error'] = $refus;
		return $file;
	}

	file_put_contents( $file['tmp_name'], $propre );
	$file['size'] = strlen( $propre );
	return $file;
}

/**
 * Enregistre la largeur et la hauteur d'un SVG, lues dans width/height ou viewBox,
 * pour que le thème affiche le logo avec les bonnes proportions.
 */
add_filter( 'wp_generate_attachment_metadata', function ( $metadata, $attachment_id ) {
	if ( 'image/svg+xml' !== get_post_mime_type( $attachment_id ) ) {
		return $metadata;
	}
	$path = get_attached_file( $attachment_id );
	$svg  = $path ? (string) file_get_contents( $path, false, null, 0, 4096 ) : '';

	$width  = 0;
	$height = 0;
	if ( preg_match( '/<svg[^>]*\bwidth="([\d.]+)(px)?"[^>]*>/i', $svg, $w ) && preg_match( '/<svg[^>]*\bheight="([\d.]+)(px)?"[^>]*>/i', $svg, $h ) ) {
		$width  = (int) round( (float) $w[1] );
		$height = (int) round( (float) $h[1] );
	} elseif ( preg_match( '/viewBox="[\d.\-]+[\s,]+[\d.\-]+[\s,]+([\d.]+)[\s,]+([\d.]+)"/i', $svg, $vb ) ) {
		$width  = (int) round( (float) $vb[1] );
		$height = (int) round( (float) $vb[2] );
	}

	if ( $width && $height ) {
		$metadata           = is_array( $metadata ) ? $metadata : array();
		$metadata['width']  = $width;
		$metadata['height'] = $height;
		$metadata['file']   = _wp_relative_upload_path( $path );
		$metadata['sizes']  = array();
	}
	return $metadata;
}, 10, 2 );
