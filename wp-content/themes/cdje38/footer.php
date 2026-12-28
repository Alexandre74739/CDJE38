<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="pied">
	<?php cdje38_pixels_pied( 'haut' ); ?>
	<?php cdje38_pixels_pied( 'bas' ); ?>
	<div class="pied__corps conteneur">
		<div class="pied__colonnes">
			<div class="pied__marque">
				<a class="pied__accueil" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php cdje38_logo_pied(); ?>
				</a>
				<p class="pied__presentation"><?php esc_html_e( 'Le comité fédère les clubs d’échecs de l’Isère, organise les championnats jeunes et scolaires et relaie les tournois de tout le département.', 'cdje38' ); ?></p>
				<?php cdje38_partenaires_pied(); ?>
			</div>

			<nav class="pied__colonne" aria-labelledby="pied-titre-site">
				<h2 class="pied__titre" id="pied-titre-site"><?php esc_html_e( 'Explorer le site', 'cdje38' ); ?></h2>
				<?php cdje38_liste_liens_pied( cdje38_rubriques_pied() ); ?>
			</nav>

			<div class="pied__colonne">
				<h2 class="pied__titre"><?php esc_html_e( 'Jouer en Isère', 'cdje38' ); ?></h2>
				<div class="pied__boutons">
					<a class="bouton bouton--dore" href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>"><?php esc_html_e( 'Voir les tournois', 'cdje38' ); ?></a>
					<a class="bouton bouton--clair" href="<?php echo esc_url( home_url( '/#carte-des-clubs' ) ); ?>"><?php esc_html_e( 'Trouver un club', 'cdje38' ); ?></a>
				</div>
				<?php cdje38_liste_liens_pied( cdje38_pages_competitions_pied() ); ?>
			</div>

			<div class="pied__colonne">
				<h2 class="pied__titre"><?php esc_html_e( 'Nous contacter', 'cdje38' ); ?></h2>
				<?php cdje38_contacts_pied(); ?>
			</div>
		</div>

		<div class="pied__bas">
			<div class="pied__signature">
				<p>
					<?php
					printf(
						esc_html__( '© %s CDJE38, association loi 1901 affiliée à la Fédération Française des Échecs', 'cdje38' ),
						esc_html( wp_date( 'Y' ) )
					);
					?>
				</p>
				<p>
					<?php esc_html_e( 'Conçu et développé par Alexandre-Philippe Perez chez', 'cdje38' ); ?>
					<a href="https://fablioo.com" rel="noopener">Fablioo</a>
				</p>
			</div>
			<ul class="pied__legal">
				<?php foreach ( cdje38_liens_legaux_pied() as $lien ) : ?>
					<li><a href="<?php echo esc_url( $lien['adresse'] ); ?>"><?php echo esc_html( $lien['texte'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</footer>

<button class="haut-de-page" type="button" hidden aria-label="<?php esc_attr_e( 'Revenir en haut de la page', 'cdje38' ); ?>">
	<?php cdje38_icone( 'haut' ); ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
