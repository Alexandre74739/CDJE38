<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$competition = function_exists('cdje38_core_competition') ? cdje38_core_competition((string) ($attributes['competition'] ?? '')) : null;
$saisons = $competition ? cdje38_core_saisons_competition($competition->term_id) : array();
$saison_affichee = $saisons ? cdje38_saison_affichee($saisons) : '';

$liste_des_etapes = function () use ($saisons, $saison_affichee): void {
	if (!$saisons) {
		echo '<p class="agenda__vide">' . esc_html__('Les étapes de la saison apparaîtront ici dès que le comité aura fixé leurs dates.', 'cdje38') . '</p>';
		return;
	}
	?>
	<div class="etapes__saison">
		<div class="etapes__tete">
			<h3 class="etapes__nom-saison"><?php echo esc_html(cdje38_nom_saison($saison_affichee)); ?></h3>
			<?php cdje38_progression_saison($saisons[$saison_affichee]); ?>
		</div>
		<?php cdje38_etapes_saison($saisons[$saison_affichee]); ?>
	</div>
	<?php foreach ($saisons as $saison => $evenements) : ?>
		<?php if ($saison === $saison_affichee) : ?>
			<?php continue; ?>
		<?php endif; ?>
		<details class="depliant etapes__archive">
			<summary class="depliant__titre"><?php echo esc_html(cdje38_nom_saison($saison)); ?></summary>
			<?php cdje38_etapes_saison($evenements); ?>
		</details>
	<?php endforeach; ?>
	<?php
};

if (defined('REST_REQUEST') && REST_REQUEST && !empty($_GET['cdje38_liste_seule'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	$liste_des_etapes();
	return;
}
wp_enqueue_script('cdje38-apparition');
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'agenda etapes', 'id' => $attributes['anchor'] ?? 'etapes')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<?php cdje38_pixels_cotes(); ?>
	<div class="conteneur">
		<?php if (trim(wp_strip_all_tags($content))) : ?>
			<div class="section-entete" data-apparition-entete>
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
			</div>
		<?php endif; ?>
		<?php $liste_des_etapes(); ?>
	</div>
</section>
