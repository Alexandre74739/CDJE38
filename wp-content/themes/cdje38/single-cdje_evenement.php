<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$infos_evenement = cdje38_infos_evenement( get_post() );
	$pdf_reglement   = (int) get_post_meta( get_the_ID(), '_cdje_pdf_id', true );
	$appariements    = (string) get_post_meta( get_the_ID(), '_cdje_appariements', true );
	?>
	<article class="fiche-evenement">
		<div class="conteneur fiche-evenement__grille<?php echo has_post_thumbnail() ? '' : ' fiche-evenement__grille--sans-affiche'; ?>">
			<div class="fiche-evenement__texte">
				<p class="fiche-evenement__retour"><a href="<?php echo esc_url( function_exists( 'cdje38_core_lien_actualites' ) ? cdje38_core_lien_actualites() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour aux tournois et actualités', 'cdje38' ); ?></a></p>
				<h1><?php the_title(); ?></h1>
				<div class="fiche-evenement__infos">
					<div>
						<span class="fiche-evenement__libelle"><?php esc_html_e( 'Date', 'cdje38' ); ?></span>
						<span class="fiche-evenement__valeur"><?php echo esc_html( ucfirst( $infos_evenement['date'] ) ); ?></span>
					</div>
					<?php if ( $infos_evenement['heure'] ) : ?>
						<div>
							<span class="fiche-evenement__libelle"><?php esc_html_e( 'Horaire', 'cdje38' ); ?></span>
							<span class="fiche-evenement__valeur"><?php echo esc_html( $infos_evenement['heure'] ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( $infos_evenement['lieu'] || $infos_evenement['ville'] ) : ?>
						<div>
							<span class="fiche-evenement__libelle"><?php esc_html_e( 'Lieu', 'cdje38' ); ?></span>
							<span class="fiche-evenement__valeur">
								<?php foreach ( ( $infos_evenement['lieu'] ? $infos_evenement['lieu'] : array( $infos_evenement['ville'] ) ) as $ligne_lieu ) : ?>
									<span class="fiche-evenement__ligne"><?php echo esc_html( $ligne_lieu ); ?></span>
								<?php endforeach; ?>
							</span>
						</div>
					<?php endif; ?>
					<?php
					$details_jeu = array_filter(
						array(
							__( 'Type', 'cdje38' )         => $infos_evenement['type'],
							__( 'Cadence', 'cdje38' )      => $infos_evenement['cadence'],
							__( 'Homologation', 'cdje38' ) => $infos_evenement['homologation'],
							__( 'Licence', 'cdje38' )      => $infos_evenement['licence'],
						)
					);
					foreach ( $details_jeu as $libelle_detail => $valeur_detail ) :
						?>
						<div>
							<span class="fiche-evenement__libelle"><?php echo esc_html( $libelle_detail ); ?></span>
							<span class="fiche-evenement__valeur"><?php echo esc_html( $valeur_detail ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="fiche-evenement__actions">
					<?php cdje38_bouton_inscription( $infos_evenement, 'bouton' ); ?>
					<?php if ( $pdf_reglement && wp_get_attachment_url( $pdf_reglement ) ) : ?>
						<a class="bouton bouton--secondaire" href="<?php echo esc_url( (string) wp_get_attachment_url( $pdf_reglement ) ); ?>"><?php esc_html_e( 'Règlement (PDF)', 'cdje38' ); ?></a>
					<?php endif; ?>
					<?php if ( $appariements ) : ?>
						<?php cdje38_lien_externe( $appariements, __( 'Appariements', 'cdje38' ), wp_strip_all_tags( $infos_evenement['titre'] ), 'bouton bouton--secondaire' ); ?>
					<?php endif; ?>
				</div>
				<div class="fiche-evenement__contenu">
					<?php the_content(); ?>
				</div>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="fiche-evenement__affiche">
					<?php cdje38_affiche_agrandissable( (int) get_post_thumbnail_id(), 'cdje38-affiche', 'fiche-evenement__lien-affiche', get_the_title(), array( 'class' => 'affiche', 'loading' => 'eager' ) ); ?>
				</figure>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
