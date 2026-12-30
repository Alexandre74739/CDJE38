<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$identifiant_fond = absint($attributes['fond'] ?? 0);
wp_enqueue_script('cdje38-hero-comite');
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'hero-comite')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-hero-comite>
	<?php if ($identifiant_fond && wp_attachment_is_image($identifiant_fond)) : ?>
		<div class="hero-comite__fond">
			<?php echo wp_get_attachment_image($identifiant_fond, 'full', false, array('alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw')); ?>
		</div>
	<?php endif; ?>
	<div class="hero-comite__texte">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
	</div>
</section>
