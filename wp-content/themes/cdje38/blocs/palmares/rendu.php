<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$competition = function_exists('cdje38_core_competition') ? cdje38_core_competition((string) ($attributes['competition'] ?? '')) : null;
$mode = $competition ? (string) get_term_meta($competition->term_id, '_cdje_palmares', true) : '';
$editions = $competition && function_exists('cdje38_core_palmares') ? cdje38_core_palmares($competition->term_id) : array();

$palmares_de_la_competition = function () use ($mode, $editions): void {
	if (!$editions) {
		echo '<p class="agenda__vide">' . esc_html__('Le palmarès apparaîtra ici après la première édition dont les résultats auront été publiés par la Fédération.', 'cdje38') . '</p>';
		return;
	}
	if ('categories' === $mode) {
		cdje38_palmares_categories($editions);
		return;
	}
	cdje38_palmares_podium($editions);
};

if (defined('REST_REQUEST') && REST_REQUEST && !empty($_GET['cdje38_liste_seule'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	$palmares_de_la_competition();
	return;
}
wp_enqueue_script('cdje38-apparition');
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'agenda palmares', 'id' => $attributes['anchor'] ?? 'palmares-' . ($competition->slug ?? ''))); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<?php cdje38_pixels_cotes(); ?>
	<div class="conteneur">
		<?php if (trim(wp_strip_all_tags($content))) : ?>
			<div class="section-entete" data-apparition-entete>
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
			</div>
		<?php endif; ?>
		<div data-apparition-element>
			<?php $palmares_de_la_competition(); ?>
		</div>
	</div>
</section>
