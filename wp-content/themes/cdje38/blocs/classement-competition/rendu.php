<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$competition = function_exists('cdje38_core_competition') ? cdje38_core_competition((string) ($attributes['competition'] ?? '')) : null;
$saisons = $competition ? cdje38_core_saisons_competition($competition->term_id) : array();
$saison_affichee = $saisons ? cdje38_saison_affichee($saisons) : '';
$bilan = $saison_affichee ? cdje38_core_classement_general($saisons[$saison_affichee]) : array();

$classement_de_la_saison = function () use ($bilan, $saison_affichee): void {
	if (!$bilan || !$bilan['joueurs']) {
		echo '<p class="agenda__vide">' . esc_html__('Le classement général apparaîtra ici dès que les résultats de la première étape auront été publiés par la Fédération.', 'cdje38') . '</p>';
		return;
	}
	cdje38_classement_general($bilan, $saison_affichee);
};

if (defined('REST_REQUEST') && REST_REQUEST && !empty($_GET['cdje38_liste_seule'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	$classement_de_la_saison();
	return;
}
wp_enqueue_script('cdje38-apparition');
wp_enqueue_script('cdje38-classement');
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'agenda classement-competition', 'id' => $attributes['anchor'] ?? 'classement')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<?php cdje38_pixels_cotes(); ?>
	<div class="conteneur">
		<?php if (trim(wp_strip_all_tags($content))) : ?>
			<div class="section-entete" data-apparition-entete>
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
			</div>
		<?php endif; ?>
		<div data-apparition-element>
			<?php $classement_de_la_saison(); ?>
		</div>
	</div>
</section>
