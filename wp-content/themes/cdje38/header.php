<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.replace( 'no-js', 'js' );</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#contenu"><?php esc_html_e( 'Aller au contenu', 'cdje38' ); ?></a>

<header class="entete">
	<div class="entete__carte">
		<div class="entete__barre">
			<a class="entete__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php cdje38_logo_entete(); ?>
			</a>

			<?php cdje38_damier_entete_gauche(); ?>
			<?php cdje38_damier_entete(); ?>

			<button class="entete__bascule" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="tiroir" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'cdje38' ); ?>">
				<?php cdje38_icone( 'menu' ); ?>
			</button>
		</div>

		<div class="entete__bas">
			<nav class="entete__nav" aria-label="<?php esc_attr_e( 'Menu principal', 'cdje38' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'principal',
						'container'      => false,
						'menu_class'     => 'entete__menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</div>
</header>

<dialog class="tiroir" id="tiroir" aria-label="<?php esc_attr_e( 'Menu', 'cdje38' ); ?>">
	<div class="tiroir__damier" aria-hidden="true"></div>
	<div class="tiroir__panneau">
		<div class="tiroir__haut">
			<button class="tiroir__fermer" type="button" aria-label="<?php esc_attr_e( 'Fermer le menu', 'cdje38' ); ?>">
				<?php cdje38_icone( 'fermer' ); ?>
			</button>
		</div>

		<nav class="tiroir__nav" aria-label="<?php esc_attr_e( 'Menu principal', 'cdje38' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'principal',
					'container'      => false,
					'menu_class'     => 'tiroir__menu',
					'depth'          => 2,
					'fallback_cb'    => false,
					'cdje38_tiroir'  => true,
				)
			);
			?>
		</nav>

		<?php cdje38_filigrane( 'tiroir__filigrane' ); ?>

	</div>
</dialog>


<main id="contenu">
