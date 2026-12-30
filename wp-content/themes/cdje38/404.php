<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();
wp_enqueue_script( 'cdje38-apparition' );
?>

<section class="introuvable" data-apparition>
	<?php cdje38_damier_bandeau(); ?>
	<div class="conteneur introuvable__texte" data-apparition-entete>
		<p class="introuvable__erreur" aria-hidden="true">404</p>
		<?php echo cdje38_texte_page_introuvable(); // phpcs:ignore WordPress.Security.EscapeOutput -- blocs rendus par WordPress ou textes échappés. ?>
	</div>
</section>

<?php
get_footer();
