<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

$photos_du_bloc = array(
	'principale' => (int) ( $attributes['principale'] ?? 0 ),
	'secondaire' => (int) ( $attributes['secondaire'] ?? 0 ),
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'comite__photos' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?>>
	<?php foreach ( $photos_du_bloc as $role_de_la_photo => $id_de_la_photo ) : ?>
		<?php if ( $id_de_la_photo && wp_attachment_is_image( $id_de_la_photo ) ) : ?>
			<figure class="comite__photo comite__photo--<?php echo esc_attr( $role_de_la_photo ); ?>">
				<?php echo wp_get_attachment_image( $id_de_la_photo, 'large', false, array( 'loading' => 'lazy' ) ); ?>
			</figure>
		<?php endif; ?>
	<?php endforeach; ?>
</div>
