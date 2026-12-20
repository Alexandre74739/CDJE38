<?php
/**
 * Pied de page : logo primaire blanc sur bleu royal, menu secondaire, contact.
 *
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="pied">
	<div class="conteneur">
		<?php cdje38_logo_pied(); ?>

		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'pied',
				'container'      => false,
				'menu_class'     => 'pied__menu',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>

		<p>
			<?php esc_html_e( 'Une question ?', 'cdje38' ); ?>
			<a href="mailto:cdjeisere@gmail.com">cdjeisere@gmail.com</a>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
