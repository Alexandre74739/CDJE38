<?php
/**
 * En-tête commun : logo horizontal (lien vers l'accueil) et menu principal.
 *
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#contenu"><?php esc_html_e( 'Aller au contenu', 'cdje38' ); ?></a>

<header class="entete">
	<div class="conteneur entete__barre">
		<a class="entete__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php cdje38_logo_entete(); ?>
		</a>

		<nav aria-label="<?php esc_attr_e( 'Menu principal', 'cdje38' ); ?>">
			<button class="menu-bascule" type="button" aria-expanded="false" aria-controls="menu-principal">
				<?php esc_html_e( 'Menu', 'cdje38' ); ?>
			</button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'principal',
					'container'      => false,
					'menu_id'        => 'menu-principal',
					'menu_class'     => 'menu-principal',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="contenu">
