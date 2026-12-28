<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$clubs = function_exists('cdje38_core_clubs_sur_la_carte') ? cdje38_core_clubs_sur_la_carte() : array();
if (!$clubs) {
	return;
}

wp_enqueue_style('leaflet');
wp_enqueue_script('cdje38-carte-clubs');
wp_enqueue_script('cdje38-apparition');

$identifiant = wp_unique_id('carte-clubs-');
$choix_clubs = array('' => __('Tous les clubs', 'cdje38'));
foreach ($clubs as $club) {
	$choix_clubs[$club['id']] = $club['ville'] && false === mb_stripos($club['nom'], $club['ville']) ? $club['nom'] . ', ' . $club['ville'] : $club['nom'];
}
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'carte-clubs', 'id' => $attributes['anchor'] ?? 'carte-des-clubs')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-apparition>
	<?php cdje38_pixels_cotes(); ?>
	<svg class="carte-clubs__filtres" width="0" height="0" aria-hidden="true" focusable="false"><filter id="cdje38-relief-vert" color-interpolation-filters="sRGB"><feColorMatrix type="matrix" values="0 0 0 0 0.24 0 0 0 0 0.52 0 0 0 0 0.36 0 0 0 1.25 0" /></filter></svg>
	<div class="carte-clubs__grille conteneur">
		<div class="carte-clubs__entete">
			<div class="carte-clubs__texte" data-apparition-entete>
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
			</div>
			<div class="carte-clubs__choix" data-apparition-element>
				<?php
				cdje38_menu_deroulant(
					array(
						'id'      => $identifiant . '-choix',
						'nom'     => 'club',
						'libelle' => __('Choisir un club', 'cdje38'),
						'options' => $choix_clubs,
					)
				);
				?>
			</div>
		</div>
		<div class="carte-clubs__cadre">
			<div class="carte-clubs__calques" role="group" aria-label="<?php esc_attr_e('Fond de carte', 'cdje38'); ?>" data-calques hidden>
				<button type="button" class="carte-clubs__calque" data-calque="satellite" aria-pressed="true"><?php esc_html_e('Satellite', 'cdje38'); ?></button>
				<button type="button" class="carte-clubs__calque" data-calque="relief" aria-pressed="false"><?php esc_html_e('Relief', 'cdje38'); ?></button>
			</div>
			<div class="carte-clubs__carte" id="<?php echo esc_attr($identifiant); ?>" role="region" aria-label="<?php esc_attr_e('Carte des clubs d\'échecs de l\'Isère', 'cdje38'); ?>" data-carte-clubs="<?php echo esc_attr(wp_json_encode($clubs)); ?>"></div>
			<div class="carte-clubs__fiche" role="region" aria-label="<?php esc_attr_e('Fiche du club', 'cdje38'); ?>" aria-live="polite" data-fiche-club hidden>
				<button type="button" class="carte-clubs__fermer" data-fermer-fiche aria-label="<?php esc_attr_e('Fermer la fiche du club', 'cdje38'); ?>"></button>
				<p class="carte-clubs__fiche-titre" tabindex="-1" data-fiche-nom></p>
				<p class="carte-clubs__fiche-adresse" data-fiche-adresse></p>
				<a class="carte-clubs__fiche-lien" data-fiche-page hidden><?php esc_html_e('Voir la fiche du club', 'cdje38'); ?></a>
				<a class="carte-clubs__fiche-lien" target="_blank" rel="noopener noreferrer nofollow" data-fiche-site hidden><?php esc_html_e('Site du club', 'cdje38'); ?><span class="screen-reader-text"><?php esc_html_e(' (nouvel onglet)', 'cdje38'); ?></span></a>
			</div>
		</div>
	</div>
</section>
