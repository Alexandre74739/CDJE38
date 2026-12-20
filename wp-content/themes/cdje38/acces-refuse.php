<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="section">
	<div class="conteneur">
		<p class="etiquette"><?php esc_html_e( 'Accès réservé', 'cdje38' ); ?></p>
		<h1><?php esc_html_e( 'Cette page ne fait pas partie de votre espace', 'cdje38' ); ?></h1>
		<p><?php esc_html_e( "Elle est réservée à un autre type de compte. Si vous pensez que c'est une erreur, écrivez au comité.", 'cdje38' ); ?></p>
		<p>
			<a class="bouton" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( "Revenir à l'accueil", 'cdje38' ); ?></a>
			<a class="bouton bouton--secondaire" href="mailto:cdjeisere@gmail.com"><?php esc_html_e( 'Écrire au comité', 'cdje38' ); ?></a>
		</p>
	</div>
</section>
<?php
get_footer();
