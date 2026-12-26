<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$infos = cdje38_infos_actualite( get_post() );
	?>
	<article class="fiche-evenement">
		<div class="conteneur fiche-evenement__grille fiche-evenement__grille--sans-affiche">
			<div class="fiche-evenement__texte">
				<p class="fiche-evenement__retour"><a href="<?php echo esc_url( function_exists( 'cdje38_core_lien_actualites' ) ? cdje38_core_lien_actualites() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour aux tournois et actualités', 'cdje38' ); ?></a></p>
				<h1><?php the_title(); ?></h1>
				<div class="fiche-evenement__infos">
					<div>
						<span class="fiche-evenement__libelle"><?php esc_html_e( 'Publié le', 'cdje38' ); ?></span>
						<time class="fiche-evenement__valeur" datetime="<?php echo esc_attr( $infos['date_iso'] ); ?>"><?php echo esc_html( ucfirst( get_the_date( 'l j F Y' ) ) ); ?></time>
					</div>
					<div>
						<span class="fiche-evenement__libelle"><?php esc_html_e( 'Rubrique', 'cdje38' ); ?></span>
						<span class="fiche-evenement__valeur"><?php echo esc_html( $infos['etiquette'] ); ?></span>
					</div>
				</div>
				<div class="fiche-evenement__contenu">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
