<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$clubs = function_exists('cdje38_core_tous_les_clubs') ? cdje38_core_tous_les_clubs() : array();
if (!$clubs) {
	return;
}

$liste_des_clubs = function () use ($clubs): void {
	?>
	<div class="liste-evenements">
		<?php foreach ($clubs as $club) : ?>
			<div class="liste-evenements__element"><?php cdje38_carte_club($club); ?></div>
		<?php endforeach; ?>
	</div>
	<?php
};

if (defined('REST_REQUEST') && REST_REQUEST && !empty($_GET['cdje38_liste_seule'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- aperçu en lecture seule dans l'éditeur.
	$liste_des_clubs();
	return;
}
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'agenda liste-clubs', 'id' => $attributes['anchor'] ?? 'liste-des-clubs')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?>>
	<?php cdje38_pixels_cotes(); ?>
	<div class="conteneur">
		<?php if (trim(wp_strip_all_tags($content))) : ?>
			<div class="liste-clubs__entete">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
			</div>
		<?php endif; ?>
		<?php $liste_des_clubs(); ?>
	</div>
</section>
