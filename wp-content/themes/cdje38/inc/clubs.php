<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_carte_club( WP_Post $club, string $niveau_titre = 'h3' ): void {
	$id           = 'club-' . $club->ID;
	$niveau_titre = in_array( $niveau_titre, array( 'h2', 'h3', 'h4' ), true ) ? $niveau_titre : 'h3';
	$ville        = wptexturize( (string) get_post_meta( $club->ID, '_cdje_ville', true ) );
	$salle        = cdje38_lignes_lieu( (string) get_post_meta( $club->ID, '_cdje_adresse', true ) );
	$horaires     = cdje38_lignes_lieu( (string) get_post_meta( $club->ID, '_cdje_horaires', true ) );
	$telephone    = (string) get_post_meta( $club->ID, '_cdje_telephone', true );
	$site         = (string) get_post_meta( $club->ID, '_cdje_site', true );
	$nom          = wp_strip_all_tags( get_the_title( $club ) );
	?>
	<article class="carte-evenement carte-evenement--sans-date" aria-labelledby="<?php echo esc_attr( $id ); ?>">
		<div class="carte-evenement__corps">
			<?php if ( $ville ) : ?>
				<p class="carte-evenement__surligne">
					<span><?php echo esc_html( $ville ); ?></span>
				</p>
			<?php endif; ?>
			<<?php echo esc_html( $niveau_titre ); ?> class="carte-evenement__titre" id="<?php echo esc_attr( $id ); ?>">
				<a class="carte-evenement__lien" href="<?php echo esc_url( get_permalink( $club ) ); ?>"><?php echo esc_html( $nom ); ?></a>
			</<?php echo esc_html( $niveau_titre ); ?>>
			<div class="carte-evenement__infos">
				<?php if ( $salle ) : ?>
					<div class="carte-evenement__info carte-evenement__info--salle">
						<span class="carte-evenement__libelle"><?php esc_html_e( 'Salle de jeu', 'cdje38' ); ?></span>
						<span class="carte-evenement__valeur"><?php echo esc_html( $salle[0] ); ?></span>
					</div>
				<?php endif; ?>
				<?php if ( $horaires ) : ?>
					<div class="carte-evenement__info carte-evenement__info--horaires">
						<span class="carte-evenement__libelle"><?php esc_html_e( 'Horaires', 'cdje38' ); ?></span>
						<span class="carte-evenement__valeur">
							<?php foreach ( array_slice( $horaires, 0, 2 ) as $ligne_horaire ) : ?>
								<span class="carte-evenement__salle"><?php echo esc_html( str_replace( ' h ', "\u{00A0}h\u{00A0}", $ligne_horaire ) ); ?></span>
							<?php endforeach; ?>
						</span>
					</div>
				<?php endif; ?>
				<?php if ( $telephone ) : ?>
					<div class="carte-evenement__info carte-evenement__info--telephone">
						<span class="carte-evenement__libelle"><?php esc_html_e( 'Téléphone', 'cdje38' ); ?></span>
						<span class="carte-evenement__valeur"><?php echo esc_html( $telephone ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="carte-evenement__actions">
			<?php if ( $site ) : ?>
				<?php cdje38_lien_externe( $site, __( 'Site du club', 'cdje38' ), sprintf( __( '%s (site externe)', 'cdje38' ), $nom ), 'bouton carte-evenement__inscription' ); ?>
			<?php endif; ?>
			<span class="carte-evenement__detail" aria-hidden="true"><?php esc_html_e( 'Voir la fiche du club', 'cdje38' ); ?></span>
		</div>
		<?php if ( has_post_thumbnail( $club ) ) : ?>
			<figure class="carte-evenement__affiche" aria-hidden="true">
				<?php echo get_the_post_thumbnail( $club, 'medium', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
			</figure>
		<?php endif; ?>
	</article>
	<?php
}
