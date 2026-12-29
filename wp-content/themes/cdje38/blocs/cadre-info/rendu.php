<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$titre = trim((string) ($attributes['titre'] ?? ''));
$texte = trim((string) ($attributes['texte'] ?? ''));
$piece = in_array($attributes['piece'] ?? '', array('pion', 'cavalier', 'fou', 'tour', 'dame', 'roi'), true) ? $attributes['piece'] : '';

if ('' === $titre && '' === $texte) {
	return;
}
?>
<aside <?php echo get_block_wrapper_attributes(array('class' => 'cadre-info')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?>>
	<div class="cadre-info__corps">
		<?php if ($titre) : ?>
			<h2 class="cadre-info__titre"><?php echo wp_kses($titre, array('em' => array(), 'strong' => array())); ?></h2>
		<?php endif; ?>
		<?php if ($texte) : ?>
			<p class="cadre-info__texte"><?php echo wp_kses($texte, array('a' => array('href' => array()), 'strong' => array(), 'em' => array(), 'br' => array())); ?></p>
		<?php endif; ?>
	</div>
	<span class="cadre-info__plateau" aria-hidden="true">
		<?php if ($piece) : ?>
			<span class="cadre-info__piece piece piece--<?php echo esc_attr($piece); ?>"></span>
		<?php endif; ?>
	</span>
</aside>
