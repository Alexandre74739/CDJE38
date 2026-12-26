<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

$filtres_actualites = function_exists( 'cdje38_core_filtres_actualites' ) ? cdje38_core_filtres_actualites() : array( 'filtre' => '', 'nature' => '', 'saison' => 'toutes', 'recherche' => '' );
$saison_courante    = function_exists( 'cdje38_core_saison_de' ) ? cdje38_core_saison_de( current_time( 'Y-m-d' ) ) : '';
$lien_actualites    = function_exists( 'cdje38_core_lien_actualites' ) ? cdje38_core_lien_actualites() : home_url( '/' );

$options_saison = array();
foreach ( ( function_exists( 'cdje38_core_saisons_actualites' ) ? cdje38_core_saisons_actualites() : array() ) as $saison ) {
	$options_saison[ $saison ] = $saison === $saison_courante ? sprintf( 'Saison %s (en cours)', $saison ) : sprintf( 'Saison %s', $saison );
}
$options_saison['toutes'] = __( 'Toutes les saisons', 'cdje38' );

$options_filtre = array( '' => __( 'Tout', 'cdje38' ) );
foreach ( ( function_exists( 'cdje38_core_types_actualites' ) ? cdje38_core_types_actualites() : array() ) as $type_evenement ) {
	$options_filtre[ $type_evenement->slug ] = $type_evenement->name;
}
foreach ( ( function_exists( 'cdje38_core_rubriques_actualites' ) ? cdje38_core_rubriques_actualites() : array() ) as $slug_rubrique => $page_rubrique ) {
	if ( $slug_rubrique === $filtres_actualites['filtre'] || cdje38_core_rubrique_a_du_contenu( $slug_rubrique ) ) {
		$options_filtre[ $slug_rubrique ] = get_the_title( $page_rubrique );
	}
}

$titre_filtre = cdje38_titre_filtre_actualites( $filtres_actualites );
cdje38_semi_hero(
	$titre_filtre ? $titre_filtre : __( 'Tournois et actualités des échecs en Isère', 'cdje38' ),
	__( 'Envie de jouer une partie ce week-end ou de savoir qui a remporté le dernier championnat ? Les compétitions organisées en Isère par les clubs et le comité, de Grenoble à Vienne, sont réunies ici avec leurs résultats et les nouvelles des clubs. Que vous débutiez, que vous jouiez en club depuis des années ou que vous accompagniez un jeune joueur, vous avez votre place.', 'cdje38' ),
	cdje38_contenu_entete_actualites( $filtres_actualites )
);
?>

<div class="agenda-page">
<?php cdje38_pixels_cotes(); ?>

<div class="agenda-outils-bande">
<div class="conteneur">
	<form class="agenda-outils" action="<?php echo esc_url( $lien_actualites ); ?>" method="get" role="search" aria-label="<?php esc_attr_e( 'Rechercher dans les tournois et les actualités', 'cdje38' ); ?>" data-saison-courante="<?php echo esc_attr( $saison_courante ); ?>" data-nom-filtre="rubrique" data-chemin-filtre="">
		<?php
		cdje38_champ_recherche(
			array(
				'id'         => 'actualites-recherche',
				'libelle'    => __( 'Rechercher un tournoi, une ville ou un club', 'cdje38' ),
				'valeur'     => $filtres_actualites['recherche'],
				'indication' => __( 'Open, Grenoble, jeunes…', 'cdje38' ),
			)
		);
		cdje38_menu_deroulant(
			array(
				'id'      => 'actualites-saison',
				'nom'     => 'saison',
				'libelle' => __( 'Saison', 'cdje38' ),
				'options' => $options_saison,
				'valeur'  => $filtres_actualites['saison'],
			)
		);
		cdje38_choix_boutons(
			array(
				'nom'     => 'rubrique',
				'legende' => __( 'Afficher', 'cdje38' ),
				'options' => $options_filtre,
				'valeur'  => $filtres_actualites['filtre'],
			)
		);
		?>
		<button type="submit" class="bouton agenda-outils__valider"><?php esc_html_e( 'Afficher', 'cdje38' ); ?></button>
	</form>
</div>
</div>

<section class="agenda" aria-labelledby="agenda-titre-resultats">
	<div class="conteneur">
		<h2 id="agenda-titre-resultats" class="screen-reader-text"><?php esc_html_e( 'Tournois et actualités', 'cdje38' ); ?></h2>
		<p id="agenda-annonce" class="screen-reader-text" aria-live="polite"></p>
		<div id="agenda-resultats">
			<?php
			global $wp_query;
			$total   = (int) $wp_query->found_posts;
			$compte  = sprintf( $total > 1 ? '%d publications' : '%d publication', $total );
			$compte .= 'toutes' === $filtres_actualites['saison'] ? __( ' sur toutes les saisons', 'cdje38' ) : sprintf( ' sur la saison %s', $filtres_actualites['saison'] );
			if ( $filtres_actualites['recherche'] ) {
				$compte .= sprintf( ' pour « %s »', $filtres_actualites['recherche'] );
			}
			$lien_toutes = $filtres_actualites['recherche'] && 'toutes' !== $filtres_actualites['saison'] && function_exists( 'cdje38_core_lien_actualites' )
				? cdje38_core_lien_actualites( array_merge( $filtres_actualites, array( 'saison' => 'toutes' ) ) )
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
					$est_evenement = 'cdje_evenement' === get_post_type();
					$debut         = $est_evenement ? (string) get_post_meta( get_the_ID(), '_cdje_date_debut', true ) : '';
					$fin           = $est_evenement ? (string) get_post_meta( get_the_ID(), '_cdje_date_fin', true ) : '';
					$horodatage    = $debut ? (int) strtotime( $debut ) : (int) get_post_timestamp();
					$annee         = wp_date( 'Y', $horodatage );
					$mois          = wp_date( 'F Y', $horodatage );
					$est_passe     = ! $est_evenement || ( $fin ? $fin : $debut ) < current_time( 'Y-m-d' );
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
					<div class="liste-evenements__element"><?php cdje38_carte_publication( get_post(), 'h4' ); ?></div>
				<?php endwhile; ?>
				</div></div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 1,
						'prev_text'          => __( 'Précédentes', 'cdje38' ),
						'next_text'          => __( 'Suivantes', 'cdje38' ),
						'screen_reader_text' => __( 'Pages des tournois et actualités', 'cdje38' ),
						'aria_label'         => __( 'Pages des tournois et actualités', 'cdje38' ),
					)
				);
				?>
			<?php else : ?>
				<div class="agenda__vide">
					<p><?php esc_html_e( 'Rien ne correspond à votre recherche. Essayez un autre mot, une autre saison ou affichez tout.', 'cdje38' ); ?></p>
					<a class="bouton bouton--secondaire" href="<?php echo esc_url( $lien_actualites ); ?>"><?php esc_html_e( 'Réinitialiser les filtres', 'cdje38' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
</div>

<?php
get_footer();
