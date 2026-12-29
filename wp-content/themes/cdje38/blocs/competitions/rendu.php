<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$publics = function_exists('cdje38_core_parcours') ? cdje38_core_parcours() : array();

$parcours_des_publics = function () use ($publics): void {
	if (!$publics) {
		echo '<p class="agenda__vide">' . esc_html__('Les parcours apparaîtront ici dès que les compétitions officielles auront été ajoutées dans le menu Agenda.', 'cdje38') . '</p>';
		return;
	}
	?>
	<div class="parcours" data-parcours>
		<div class="parcours__onglets" aria-label="<?php esc_attr_e('Choisir votre profil', 'cdje38'); ?>" data-parcours-onglets hidden>
			<?php foreach ($publics as $public) : ?>
				<button type="button" class="parcours__onglet" id="onglet-<?php echo esc_attr($public['slug']); ?>" aria-controls="parcours-<?php echo esc_attr($public['slug']); ?>"><?php echo esc_html($public['nom']); ?></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ($publics as $public) : ?>
			<?php cdje38_parcours_public($public); ?>
		<?php endforeach; ?>
	</div>
	<?php
};

if (defined('REST_REQUEST') && REST_REQUEST && !empty($_GET['cdje38_liste_seule'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	$parcours_des_publics();
	return;
}
wp_enqueue_script('cdje38-apparition');
wp_enqueue_script('cdje38-parcours');
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'agenda competitions', 'id' => $attributes['anchor'] ?? 'competitions')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<?php cdje38_pixels_cotes(); ?>
	<div class="conteneur">
		<?php if (trim(wp_strip_all_tags($content))) : ?>
			<div class="section-entete" data-apparition-entete>
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
			</div>
		<?php endif; ?>
		<?php $parcours_des_publics(); ?>
	</div>
</section>
