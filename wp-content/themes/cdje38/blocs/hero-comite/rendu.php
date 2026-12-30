<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$identifiants_photos = array_values(array_filter(array_map('absint', (array) ($attributes['photos'] ?? array())), 'wp_attachment_is_image'));
wp_enqueue_script('cdje38-hero-comite');
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'hero-comite')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-hero-comite>
	<div class="hero-comite__texte">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs internes rendus par WordPress. ?>
	</div>
	<?php cdje38_damier_photos($identifiants_photos); ?>
</section>
