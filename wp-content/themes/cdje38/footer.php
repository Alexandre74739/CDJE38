<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

$reglages_pied = cdje38_reglages_pied();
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
				<?php if ( $reglages_pied['presentation'] ) : ?>
					<p class="pied__presentation"><?php echo esc_html( $reglages_pied['presentation'] ); ?></p>
				<?php endif; ?>
				<?php cdje38_partenaires_pied(); ?>
			</div>

			<nav class="pied__colonne" aria-labelledby="pied-titre-site">
				<h2 class="pied__titre" id="pied-titre-site"><?php echo esc_html( $reglages_pied['titre_site'] ); ?></h2>
				<?php cdje38_liste_liens_pied( cdje38_rubriques_pied() ); ?>
			</nav>

			<div class="pied__colonne">
				<h2 class="pied__titre"><?php echo esc_html( $reglages_pied['titre_jouer'] ); ?></h2>
				<?php cdje38_boutons_pied(); ?>
				<?php cdje38_liste_liens_pied( cdje38_pages_competitions_pied() ); ?>
			</div>

			<div class="pied__colonne">
				<h2 class="pied__titre"><?php echo esc_html( $reglages_pied['titre_contact'] ); ?></h2>
				<?php cdje38_contacts_pied(); ?>
			</div>
		</div>

		<div class="pied__bas">
			<div class="pied__signature">
				<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . $reglages_pied['mention'] ); ?></p>
				<p>
					<?php esc_html_e( 'Conçu et développé par Alexandre-Philippe Perez chez', 'cdje38' ); ?>
					<a href="https://fablioo.com" rel="noopener">Fablioo</a>
				</p>
			</div>
			<?php $liens_legaux = cdje38_liens_legaux_pied(); ?>
			<?php if ( $liens_legaux ) : ?>
				<ul class="pied__legal">
					<?php foreach ( $liens_legaux as $lien ) : ?>
						<li><a href="<?php echo esc_url( $lien['adresse'] ); ?>"><?php echo esc_html( $lien['texte'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<button class="haut-de-page" type="button" hidden aria-label="<?php esc_attr_e( 'Revenir en haut de la page', 'cdje38' ); ?>">
	<?php cdje38_icone( 'haut' ); ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
