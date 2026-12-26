<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$nombre_affiche = min(6, max(3, (int) ($attributes['nombre'] ?? 3)));
$types_affiches = array_map('strval', (array) ($attributes['types'] ?? array()));
$evenements = function_exists('cdje38_core_prochains_evenements') ? cdje38_core_prochains_evenements($nombre_affiche, $types_affiches) : array();

if (defined('REST_REQUEST') && REST_REQUEST && !empty($_GET['cdje38_liste_seule'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	cdje38_vitrine_evenements($evenements);
	return;
}
wp_enqueue_script('cdje38-apparition');
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'tournois', 'id' => $attributes['anchor'] ?? 'prochains-tournois')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<div class="tournois__grille conteneur">
		<div class="tournois__entete" data-apparition-entete>
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
		</div>
		<?php cdje38_vitrine_evenements($evenements); ?>
	</div>
</section>