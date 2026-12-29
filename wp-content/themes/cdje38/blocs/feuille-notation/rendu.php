<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$coups = array();
foreach (preg_split('/\R/', (string) ($attributes['coups'] ?? '')) as $ligne) {
	$demi_coups = preg_split('/\s+/', trim((string) preg_replace('/^\s*\d+\s*\.+/', '', $ligne)), 2);
	if ('' !== $demi_coups[0]) {
		$coups[] = array($demi_coups[0], $demi_coups[1] ?? '');
	}
}
if (!$coups) {
	return;
}
$entete = array(
	__('Blancs', 'cdje38')   => $attributes['blancs'] ?? '',
	__('Noirs', 'cdje38')    => $attributes['noirs'] ?? '',
	__('Ronde', 'cdje38')    => $attributes['ronde'] ?? '',
	__('Résultat', 'cdje38') => $attributes['resultat'] ?? '',
);
?>
<figure <?php echo get_block_wrapper_attributes(array('class' => 'feuille-notation')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?>>
	<div class="feuille-notation__entete">
		<?php foreach ($entete as $libelle => $valeur) : ?>
			<p class="feuille-notation__champ">
				<span class="feuille-notation__libelle"><?php echo esc_html($libelle); ?></span>
				<span class="feuille-notation__valeur"><?php echo esc_html((string) $valeur); ?></span>
			</p>
		<?php endforeach; ?>
	</div>
	<table class="feuille-notation__coups">
		<caption class="screen-reader-text"><?php esc_html_e('Coups de la partie', 'cdje38'); ?></caption>
		<thead>
			<tr>
				<th scope="col"><abbr title="<?php esc_attr_e('Numéro du coup', 'cdje38'); ?>"><?php esc_html_e('N°', 'cdje38'); ?></abbr></th>
				<th scope="col"><?php esc_html_e('Blancs', 'cdje38'); ?></th>
				<th scope="col"><?php esc_html_e('Noirs', 'cdje38'); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($coups as $numero => $coup) : ?>
				<tr>
					<th scope="row"><?php echo esc_html((string) ($numero + 1)); ?></th>
					<td><?php echo esc_html($coup[0]); ?></td>
					<td><?php echo esc_html($coup[1]); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<div class="feuille-notation__signatures" aria-hidden="true">
		<span class="feuille-notation__signature"><?php esc_html_e('Signature des blancs', 'cdje38'); ?></span>
		<span class="feuille-notation__signature"><?php esc_html_e('Signature des noirs', 'cdje38'); ?></span>
	</div>
</figure>
