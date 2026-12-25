<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

$filtres_agenda  = function_exists( 'cdje38_core_filtres_agenda' ) ? cdje38_core_filtres_agenda() : array( 'type' => '', 'saison' => 'toutes', 'recherche' => '' );
$saison_courante = function_exists( 'cdje38_core_saison_de' ) ? cdje38_core_saison_de( current_time( 'Y-m-d' ) ) : '';
$lien_agenda     = (string) get_post_type_archive_link( 'cdje_evenement' );
$types_agenda    = taxonomy_exists( 'cdje_type' ) ? get_terms( array( 'taxonomy' => 'cdje_type', 'hide_empty' => true ) ) : array();
$types_agenda    = is_wp_error( $types_agenda ) ? array() : $types_agenda;

$options_saison = array();
foreach ( ( function_exists( 'cdje38_core_saisons_evenements' ) ? cdje38_core_saisons_evenements() : array() ) as $saison ) {
	$options_saison[ $saison ] = $saison === $saison_courante ? sprintf( 'Saison %s (en cours)', $saison ) : sprintf( 'Saison %s', $saison );
}
$options_saison['toutes'] = __( 'Toutes les saisons', 'cdje38' );

$options_type = array( '' => __( 'Tous', 'cdje38' ) );
foreach ( $types_agenda as $type_agenda ) {
	$options_type[ $type_agenda->slug ] = $type_agenda->name;
}

cdje38_semi_hero(
	cdje38_titre_agenda( $filtres_agenda['type'] ),
	__( 'Envie de jouer une partie ce week-end ? Parties rapides du samedi après-midi, opens sur deux jours, championnats jeunes et scolaires : toutes les compétitions d’échecs organisées en Isère par les clubs et le comité sont réunies ici, de Grenoble à Vienne. Chaque annonce donne la date, le lieu, la cadence et le lien d’inscription, que vous débutiez, que vous jouiez en club depuis des années ou que vous accompagniez un jeune joueur.', 'cdje38' ),
	cdje38_contenu_page_agenda( $filtres_agenda['type'] )
);
?>

<div class="agenda-page">
<?php cdje38_pixels_cotes(); ?>

<div class="agenda-outils-bande">
<div class="conteneur">
	<form class="agenda-outils" action="<?php echo esc_url( $lien_agenda ); ?>" method="get" role="search" aria-label="<?php esc_attr_e( 'Rechercher dans l’agenda', 'cdje38' ); ?>" data-saison-courante="<?php echo esc_attr( $saison_courante ); ?>">
		<?php
		cdje38_champ_recherche(
			array(
				'id'         => 'agenda-recherche',
				'libelle'    => __( 'Rechercher un tournoi ou une ville', 'cdje38' ),
				'valeur'     => $filtres_agenda['recherche'],
				'indication' => __( 'Open, Grenoble, jeunes…', 'cdje38' ),
			)
		);
		cdje38_menu_deroulant(
			array(
				'id'      => 'agenda-saison',
				'nom'     => 'saison',
				'libelle' => __( 'Saison', 'cdje38' ),
				'options' => $options_saison,
				'valeur'  => $filtres_agenda['saison'],
			)
		);
		cdje38_choix_boutons(
			array(
				'nom'     => 'type_evenement',
				'legende' => __( 'Type d’événement', 'cdje38' ),
				'options' => $options_type,
				'valeur'  => $filtres_agenda['type'],
			)
		);
		?>
		<button type="submit" class="bouton agenda-outils__valider"><?php esc_html_e( 'Afficher', 'cdje38' ); ?></button>
	</form>
</div>
</div>

<section class="agenda" aria-labelledby="agenda-titre-resultats">
	<div class="conteneur">
		<h2 id="agenda-titre-resultats" class="screen-reader-text"><?php esc_html_e( 'Événements', 'cdje38' ); ?></h2>
		<p id="agenda-annonce" class="screen-reader-text" aria-live="polite"></p>
		<div id="agenda-resultats">
			<?php
			global $wp_query;
			$total   = (int) $wp_query->found_posts;
			$compte  = sprintf( $total > 1 ? '%d événements' : '%d événement', $total );
			$compte .= 'toutes' === $filtres_agenda['saison'] ? __( ' sur toutes les saisons', 'cdje38' ) : sprintf( ' sur la saison %s', $filtres_agenda['saison'] );
			if ( $filtres_agenda['recherche'] ) {
				$compte .= sprintf( ' pour « %s »', $filtres_agenda['recherche'] );
			}
			$lien_toutes = $filtres_agenda['recherche'] && 'toutes' !== $filtres_agenda['saison'] && function_exists( 'cdje38_core_lien_agenda' )
				? cdje38_core_lien_agenda( array_merge( $filtres_agenda, array( 'saison' => 'toutes' ) ) )
				: '';
			?>
			<p class="agenda__compte">
				<?php echo esc_html( $compte ); ?>
				<?php if ( $lien_toutes ) : ?>
					<a class="agenda__autre-saison" href="<?php echo esc_url( $lien_toutes ); ?>"><?php esc_html_e( 'Chercher dans toutes les saisons', 'cdje38' ); ?></a>
				<?php endif; ?>
			</p>

			<?php if ( have_posts() ) : ?>
				<?php
				$annee_en_cours = '';
				$mois_en_cours  = '';
				$partie_passee  = false;
				while ( have_posts() ) :
					the_post();
					$fin_evenement = (string) get_post_meta( get_the_ID(), '_cdje_date_fin', true );
					$horodatage    = (int) strtotime( (string) get_post_meta( get_the_ID(), '_cdje_date_debut', true ) );
					$annee         = wp_date( 'Y', $horodatage );
					$mois          = wp_date( 'F Y', $horodatage );
					$est_passe     = $fin_evenement && $fin_evenement < current_time( 'Y-m-d' );
					if ( $est_passe && ! $partie_passee ) :
						if ( $mois_en_cours ) :
							echo '</div></div>';
						endif;
						$partie_passee  = true;
						$mois_en_cours  = '';
						$annee_en_cours = '';
					endif;
					if ( $mois !== $mois_en_cours ) :
						if ( $mois_en_cours ) :
							echo '</div></div>';
						endif;
						if ( $annee !== $annee_en_cours ) :
							$annee_en_cours = $annee;
							echo '<p class="agenda__annee" aria-hidden="true">' . esc_html( $annee ) . '</p>';
						endif;
						$mois_en_cours = $mois;
						?>
						<div class="agenda-groupe">
							<h3 class="agenda-groupe__mois"><?php echo esc_html( ucfirst( $mois ) ); ?></h3>
							<div class="liste-evenements">
					<?php endif; ?>
					<div class="liste-evenements__element"><?php cdje38_carte_evenement( get_post(), 'h4' ); ?></div>
				<?php endwhile; ?>
				</div></div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 1,
						'prev_text'          => __( 'Précédents', 'cdje38' ),
						'next_text'          => __( 'Suivants', 'cdje38' ),
						'screen_reader_text' => __( 'Pages de l’agenda', 'cdje38' ),
						'aria_label'         => __( 'Pages de l’agenda', 'cdje38' ),
					)
				);
				?>
			<?php else : ?>
				<div class="agenda__vide">
					<p><?php esc_html_e( 'Aucun événement ne correspond à votre recherche. Essayez un autre mot, une autre saison ou affichez tous les types.', 'cdje38' ); ?></p>
					<a class="bouton bouton--secondaire" href="<?php echo esc_url( $lien_agenda ); ?>"><?php esc_html_e( 'Réinitialiser les filtres', 'cdje38' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
</div>

<?php
get_footer();
