<?php
/**
 * @package CDJE38
 */

defined('ABSPATH') || exit;

$pieces = array(
	'roi'      => array(__('Roi', 'cdje38'), 'R'),
	'dame'     => array(__('Dame', 'cdje38'), 'D'),
	'tour'     => array(__('Tour', 'cdje38'), 'T'),
	'fou'      => array(__('Fou', 'cdje38'), 'F'),
	'cavalier' => array(__('Cavalier', 'cdje38'), 'C'),
	'pion'     => array(__('Pion', 'cdje38'), ''),
);
?>
<ul <?php echo get_block_wrapper_attributes(array('class' => 'lettres-pieces')); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?>>
	<?php foreach ($pieces as $piece => list($nom, $lettre)) : ?>
		<li class="lettres-pieces__element">
			<span class="lettres-pieces__piece piece piece--<?php echo esc_attr($piece); ?>" aria-hidden="true"></span>
			<span class="lettres-pieces__nom"><?php echo esc_html($nom); ?></span>
			<span class="lettres-pieces__lettre"><?php echo $lettre ? esc_html($lettre) : '<span class="lettres-pieces__aucune">' . esc_html__('aucune lettre', 'cdje38') . '</span>'; ?></span>
		</li>
	<?php endforeach; ?>
</ul>
