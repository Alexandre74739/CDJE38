<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="bandeau" aria-labelledby="bandeau-titre">
	<?php cdje38_damier_bandeau(); ?>

	<div class="conteneur bandeau__grille">
		<div class="bandeau__texte">
			<h1 class="bandeau__titre" id="bandeau-titre"><?php esc_html_e( "Vos tournois et vos clubs en\u{00A0}Isère", 'cdje38' ); ?></h1>
			<p class="bandeau__accroche" data-entree="texte"><?php esc_html_e( "Un open le week-end, un blitz en semaine ou un nouveau club près de chez vous\u{00A0}? Retrouvez ici le calendrier des tournois de l'Isère, les fiches des seize clubs du département et les résultats de la saison.", 'cdje38' ); ?></p>
			<p class="bandeau__accroche bandeau__accroche--detail" data-entree="texte"><?php esc_html_e( "Chaque tournoi indique sa date, son lieu, sa cadence et son lien d'inscription, publiés directement par les clubs.", 'cdje38' ); ?></p>
			<div class="bandeau__actions" data-entree="texte">
				<a class="bouton" href="<?php echo esc_url( cdje38_lien_rubrique( 'cdje_evenement', 'agenda' ) ); ?>"><?php esc_html_e( 'Voir les prochains tournois', 'cdje38' ); ?></a>
				<a class="bouton bouton--secondaire" href="<?php echo esc_url( cdje38_lien_rubrique( 'cdje_club', 'clubs' ) ); ?>"><?php esc_html_e( 'Trouver un club', 'cdje38' ); ?></a>
			</div>
		</div>

		<div class="bandeau__visuel">
			<?php cdje38_logo_accueil( 'bandeau__logo' ); ?>
		</div>
	</div>
</section>
