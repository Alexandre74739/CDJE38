<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$club_id      = get_the_ID();
	$nom_club     = wp_strip_all_tags( get_the_title() );
	$ville_club   = wptexturize( (string) get_post_meta( $club_id, '_cdje_ville', true ) );
	$lieu_accroche = str_starts_with( $ville_club, 'Les ' ) ? 'aux ' . substr( $ville_club, 4 ) : ( str_starts_with( $ville_club, 'Le ' ) ? 'au ' . substr( $ville_club, 3 ) : 'à ' . $ville_club );
	$salle_club   = cdje38_lignes_lieu( (string) get_post_meta( $club_id, '_cdje_adresse', true ) );
	$horaires     = cdje38_lignes_lieu( (string) get_post_meta( $club_id, '_cdje_horaires', true ) );
	$email_club   = (string) get_post_meta( $club_id, '_cdje_email', true );
	$telephone    = (string) get_post_meta( $club_id, '_cdje_telephone', true );
	$site_club    = (string) get_post_meta( $club_id, '_cdje_site', true );
	$latitude     = (string) get_post_meta( $club_id, '_cdje_lat', true );
	$longitude    = (string) get_post_meta( $club_id, '_cdje_lng', true );
	$sur_la_carte = '' !== $latitude && '' !== $longitude;
	$publications = function_exists( 'cdje38_core_publications_du_club' ) ? cdje38_core_publications_du_club( $club_id ) : array();
	$par_page     = defined( 'CDJE38_CORE_PUBLICATIONS_CLUB_PAR_PAGE' ) ? CDJE38_CORE_PUBLICATIONS_CLUB_PAR_PAGE : 10;
	$total_pages  = max( 1, (int) ceil( count( $publications ) / $par_page ) );
	$page_en_cours = min( $total_pages, max( 1, (int) get_query_var( 'paged' ) ) );
	$publications = array_slice( $publications, ( $page_en_cours - 1 ) * $par_page, $par_page );
	$lien_clubs   = function_exists( 'cdje38_core_lien_clubs' ) ? cdje38_core_lien_clubs() : home_url( '/' );
	$lien_tournois = function_exists( 'cdje38_core_lien_actualites' ) ? cdje38_core_lien_actualites() : home_url( '/' );
	?>
	<article class="fiche-evenement fiche-evenement--club">
		<div class="conteneur fiche-evenement__grille<?php echo $sur_la_carte ? '' : ' fiche-evenement__grille--sans-affiche'; ?>">
			<div class="fiche-evenement__texte">
				<p class="fiche-evenement__retour"><a href="<?php echo esc_url( $lien_clubs ); ?>"><?php esc_html_e( 'Retour aux clubs de l’Isère', 'cdje38' ); ?></a></p>
				<div class="fiche-evenement__titre-club">
					<?php if ( has_post_thumbnail() ) : ?>
						<span class="fiche-evenement__logo-club">
							<?php the_post_thumbnail( 'medium', array( 'alt' => '', 'loading' => 'eager' ) ); ?>
						</span>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
				</div>
				<?php if ( $ville_club ) : ?>
					<p class="fiche-evenement__accroche"><?php echo esc_html( sprintf( __( 'Club d’échecs %s, en Isère', 'cdje38' ), $lieu_accroche ) ); ?></p>
				<?php endif; ?>
				<div class="fiche-evenement__infos">
					<?php if ( $salle_club || $ville_club ) : ?>
						<div>
							<span class="fiche-evenement__libelle"><?php esc_html_e( 'Salle de jeu', 'cdje38' ); ?></span>
							<span class="fiche-evenement__valeur">
								<?php foreach ( ( $salle_club ? $salle_club : array( $ville_club ) ) as $ligne_salle ) : ?>
									<span class="fiche-evenement__ligne"><?php echo esc_html( $ligne_salle ); ?></span>
								<?php endforeach; ?>
							</span>
						</div>
					<?php endif; ?>
					<?php if ( $horaires ) : ?>
						<div>
							<span class="fiche-evenement__libelle"><?php esc_html_e( 'Horaires', 'cdje38' ); ?></span>
							<span class="fiche-evenement__valeur">
								<?php foreach ( $horaires as $ligne_horaire ) : ?>
									<span class="fiche-evenement__ligne"><?php echo esc_html( str_replace( ' h ', "\u{00A0}h\u{00A0}", $ligne_horaire ) ); ?></span>
								<?php endforeach; ?>
							</span>
						</div>
					<?php endif; ?>
					<?php if ( $email_club || $telephone ) : ?>
						<div>
							<span class="fiche-evenement__libelle"><?php esc_html_e( 'Contact', 'cdje38' ); ?></span>
							<span class="fiche-evenement__valeur">
								<?php if ( $email_club ) : ?>
									<a class="fiche-evenement__ligne fiche-evenement__contact" href="<?php echo esc_url( 'mailto:' . antispambot( $email_club ) ); ?>"><?php echo esc_html( antispambot( $email_club ) ); ?></a>
								<?php endif; ?>
								<?php if ( $telephone ) : ?>
									<a class="fiche-evenement__ligne fiche-evenement__contact" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $telephone ) ); ?>"><?php echo esc_html( $telephone ); ?></a>
								<?php endif; ?>
							</span>
						</div>
					<?php endif; ?>
				</div>
				<div class="fiche-evenement__actions">
					<?php if ( $site_club ) : ?>
						<?php cdje38_lien_externe( $site_club, __( 'Site du club', 'cdje38' ), sprintf( __( '%s (site externe)', 'cdje38' ), $nom_club ), 'bouton' ); ?>
					<?php endif; ?>
					<?php if ( $sur_la_carte ) : ?>
						<?php cdje38_lien_externe( 'https://www.openstreetmap.org/directions?to=' . rawurlencode( $latitude . ',' . $longitude ), __( 'Itinéraire', 'cdje38' ), sprintf( __( 'vers la salle de %s, sur OpenStreetMap', 'cdje38' ), $nom_club ), 'bouton bouton--secondaire' ); ?>
					<?php endif; ?>
				</div>
				<?php if ( get_the_content() ) : ?>
					<div class="fiche-evenement__contenu">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $sur_la_carte ) : ?>
				<div class="fiche-evenement__carte">
					<svg class="carte-clubs__filtres" width="0" height="0" aria-hidden="true" focusable="false"><filter id="cdje38-relief-vert" color-interpolation-filters="sRGB"><feColorMatrix type="matrix" values="0 0 0 0 0.24 0 0 0 0 0.52 0 0 0 0 0.36 0 0 0 1.25 0" /></filter></svg>
					<div class="carte-clubs__cadre">
						<div class="carte-clubs__calques" role="group" aria-label="<?php esc_attr_e( 'Fond de carte', 'cdje38' ); ?>" data-calques hidden>
							<button type="button" class="carte-clubs__calque" data-calque="satellite" aria-pressed="true"><?php esc_html_e( 'Satellite', 'cdje38' ); ?></button>
							<button type="button" class="carte-clubs__calque" data-calque="relief" aria-pressed="false"><?php esc_html_e( 'Relief', 'cdje38' ); ?></button>
						</div>
						<div class="carte-clubs__carte carte-clubs__carte--fiche" role="region" aria-label="<?php echo esc_attr( sprintf( __( 'Carte de la salle de jeu de %s', 'cdje38' ), $nom_club ) ); ?>" data-carte-seule data-carte-clubs="<?php echo esc_attr( wp_json_encode( array( array( 'id' => $club_id, 'nom' => $nom_club, 'ville' => $ville_club, 'latitude' => (float) $latitude, 'longitude' => (float) $longitude ) ) ) ); ?>"></div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</article>
	<section class="agenda" id="publications-du-club" aria-labelledby="publications-du-club-titre">
		<div class="conteneur">
			<h2 id="publications-du-club-titre"><?php esc_html_e( 'Tournois et actualités du club', 'cdje38' ); ?></h2>
			<?php if ( $publications ) : ?>
				<div class="liste-evenements">
					<?php foreach ( $publications as $publication ) : ?>
						<div class="liste-evenements__element"><?php cdje38_carte_publication( $publication, 'h3' ); ?></div>
					<?php endforeach; ?>
				</div>
				<?php if ( $total_pages > 1 ) : ?>
					<nav class="navigation pagination" aria-label="<?php esc_attr_e( 'Pages des tournois et actualités du club', 'cdje38' ); ?>">
						<div class="nav-links">
							<?php
							echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput -- liens construits et échappés par WordPress.
								array(
									'base'         => trailingslashit( get_permalink() ) . '%_%',
									'format'       => 'page/%#%/',
									'current'      => $page_en_cours,
									'total'        => $total_pages,
									'mid_size'     => 1,
									'prev_text'    => __( 'Précédentes', 'cdje38' ),
									'next_text'    => __( 'Suivantes', 'cdje38' ),
									'add_fragment' => '#publications-du-club',
								)
							);
							?>
						</div>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="agenda__vide agenda__vide--large">
					<p><?php echo esc_html( sprintf( __( '%s n’a encore rien publié sur le site. Ses prochains tournois et ses actualités apparaîtront ici.', 'cdje38' ), $nom_club ) ); ?></p>
					<a class="bouton bouton--secondaire" href="<?php echo esc_url( $lien_tournois ); ?>"><?php esc_html_e( 'Voir les tournois de l’Isère', 'cdje38' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
