<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$groupes = function_exists('cdje38_core_bibliotheque') ? cdje38_core_bibliotheque((int) ($attributes['dossier'] ?? 0)) : array();

if (!$groupes) {
	if (defined('REST_REQUEST') && REST_REQUEST) {
		echo '<p class="bibliotheque__vide">' . esc_html__('Choisissez un dossier de la médiathèque qui contient des fichiers.', 'cdje38') . '</p>';
	}
	return;
}
wp_enqueue_script('cdje38-bibliotheque');
cdje38_bibliotheque($groupes, get_block_wrapper_attributes(array('class' => 'bibliotheque')));
