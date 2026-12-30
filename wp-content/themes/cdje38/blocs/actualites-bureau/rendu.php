<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

$publications_du_bureau = function_exists( 'cdje38_core_actualites_du_bureau' ) ? cdje38_core_actualites_du_bureau( 3 ) : array();

if ( defined( 'REST_REQUEST' ) && REST_REQUEST && ! empty( $_GET['cdje38_liste_seule'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	cdje38_liste_actualites_bureau( $publications_du_bureau );
	return;
}
wp_enqueue_script( 'cdje38-apparition' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'actus-bureau' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<?php cdje38_pixels_cotes(); ?>
	<div class="actus-bureau__entete" data-apparition-entete>
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
	</div>
	<?php cdje38_liste_actualites_bureau( $publications_du_bureau ); ?>
</section>
