<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

$nombre_affiche = min( 7, max( 3, (int) ( $attributes['nombre'] ?? 4 ) ) );
$publications   = function_exists( 'cdje38_core_dernieres_actualites' ) ? cdje38_core_dernieres_actualites( $nombre_affiche ) : array();

if ( defined( 'REST_REQUEST' ) && REST_REQUEST && ! empty( $_GET['cdje38_liste_seule'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	cdje38_liste_actualites( $publications );
	return;
}
wp_enqueue_script( 'cdje38-apparition' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'actualites', 'id' => $attributes['anchor'] ?? 'actualites' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<?php cdje38_pixels_cotes(); ?>
	<div class="actualites__grille conteneur">
		<div class="actualites__entete" data-apparition-entete>
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
		</div>
		<?php cdje38_liste_actualites( $publications ); ?>
	</div>
</section>
