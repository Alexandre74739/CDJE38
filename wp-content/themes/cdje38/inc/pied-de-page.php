<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_pixels_pied( string $coin ): void {
	$colonnes = 'bas' === $coin ? 44 : 28;
	$lignes   = 'bas' === $coin ? 14 : 8;
	$taille   = 17;
	$cases    = '';

	for ( $ligne = 0; $ligne < $lignes; $ligne++ ) {
		for ( $colonne = 0; $colonne < $colonnes; $colonne++ ) {
			$vers_le_coin = 'bas' === $coin
				? $colonne / ( $colonnes - 1 ) * 0.6 + pow( $ligne / ( $lignes - 1 ), 1.6 ) * 0.7
				: ( 1 - $colonne / ( $colonnes - 1 ) ) * 0.6 + pow( 1 - $ligne / ( $lignes - 1 ), 1.6 ) * 0.7;
			$probabilite  = ( $vers_le_coin - 0.72 ) * 1.25;

			if ( cdje38_case_tiree( "pied-$coin-$colonne-$ligne", $probabilite, 0 === ( $colonne + $ligne ) % 2, $probabilite < 0.4 ) ) {
				$cases .= cdje38_case_damier( 0 === crc32( "teinte-pied-$coin-$colonne-$ligne" ) % 5 ? 'ciel' : 'filigrane', $colonne, $ligne, $taille );
			}
		}
	}

	printf(
		'<svg class="pied__pixels pied__pixels--%1$s" width="%2$d" height="%3$d" viewBox="0 0 %2$d %3$d" shape-rendering="crispEdges" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $coin ),
		$colonnes * $taille,
		$lignes * $taille,
		$cases // phpcs:ignore WordPress.Security.EscapeOutput -- cases générées ci-dessus.
	);
}

function cdje38_elements_menu( string $emplacement ): array {
	$emplacements = get_nav_menu_locations();
	if ( empty( $emplacements[ $emplacement ] ) ) {
		return array();
	}
	$elements = wp_get_nav_menu_items( $emplacements[ $emplacement ] );
	return is_array( $elements ) ? $elements : array();
}

function cdje38_chemin_lien( string $adresse ): string {
	return trim( (string) wp_parse_url( $adresse, PHP_URL_PATH ), '/' );
}

function cdje38_rubriques_pied(): array {
	$elements = cdje38_elements_menu( has_nav_menu( 'pied' ) ? 'pied' : 'principal' );
	return array_values(
		array_filter(
			$elements,
			fn( $element ): bool => 0 === (int) $element->menu_item_parent && '' !== cdje38_chemin_lien( (string) $element->url )
		)
	);
}

function cdje38_pages_competitions_pied(): array {
	$elements     = cdje38_elements_menu( 'principal' );
	$competitions = 0;
	foreach ( $elements as $element ) {
		if ( 0 === (int) $element->menu_item_parent && 'competitions' === cdje38_chemin_lien( (string) $element->url ) ) {
			$competitions = (int) $element->ID;
			break;
		}
	}
	if ( ! $competitions ) {
		return array();
	}
	return array_values(
		array_filter(
			$elements,
			fn( $element ): bool => $competitions === (int) $element->menu_item_parent
		)
	);
}

function cdje38_liste_liens_pied( array $elements ): void {
	if ( ! $elements ) {
		return;
	}
	$page_courante = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- chemin seulement comparé, jamais affiché.
	echo '<ul class="pied__liens">';
	foreach ( $elements as $element ) {
		printf(
			'<li><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( $element->url ),
			cdje38_chemin_lien( (string) $element->url ) === $page_courante ? ' aria-current="page"' : '',
			esc_html( wp_strip_all_tags( $element->title ) )
		);
	}
	echo '</ul>';
}

function cdje38_coordonnees_pied(): array {
	$coordonnees = function_exists( 'cdje38_core_coordonnees' ) ? cdje38_core_coordonnees() : array();
	return array_merge(
		array(
			'courriel'  => 'cdjeisere@gmail.com',
			'telephone' => '',
			'adresse'   => '',
		),
		array_filter( $coordonnees )
	);
}

function cdje38_contacts_pied(): void {
	$coordonnees = cdje38_coordonnees_pied();
	echo '<ul class="pied__contacts">';
	if ( $coordonnees['adresse'] ) {
		echo '<li class="pied__contact">';
		cdje38_icone( 'lieu' );
		printf(
			'<span class="screen-reader-text">%1$s</span><address class="pied__adresse">%2$s</address>',
			esc_html__( 'Adresse :', 'cdje38' ),
			nl2br( esc_html( $coordonnees['adresse'] ) )
		);
		echo '</li>';
	}
	if ( $coordonnees['telephone'] ) {
		echo '<li class="pied__contact">';
		cdje38_icone( 'telephone' );
		printf(
			'<a href="tel:%1$s"><span class="screen-reader-text">%2$s</span>%3$s</a>',
			esc_attr( (string) preg_replace( '/[^0-9+]/', '', $coordonnees['telephone'] ) ),
			esc_html__( 'Téléphone :', 'cdje38' ),
			esc_html( $coordonnees['telephone'] )
		);
		echo '</li>';
	}
	if ( $coordonnees['courriel'] ) {
		echo '<li class="pied__contact">';
		cdje38_icone( 'courriel' );
		printf(
			'<a href="mailto:%1$s"><span class="screen-reader-text">%2$s</span>%3$s</a>',
			esc_attr( antispambot( $coordonnees['courriel'] ) ),
			esc_html__( 'E-mail :', 'cdje38' ),
			esc_html( antispambot( $coordonnees['courriel'] ) )
		);
		echo '</li>';
	}
	echo '</ul>';
}

function cdje38_partenaires_pied(): void {
	$partenaires = function_exists( 'cdje38_core_partenaires' ) ? cdje38_core_partenaires() : array();
	if ( ! $partenaires ) {
		return;
	}
	?>
	<div class="pied__partenaires">
		<h2 class="pied__etiquette"><?php echo esc_html( cdje38_reglages_pied()['titre_partenaires'] ); ?></h2>
		<ul class="pied__logos">
			<?php foreach ( $partenaires as $partenaire ) : ?>
				<li>
					<?php
					$image = wp_get_attachment_image(
						$partenaire['logo'],
						'medium',
						false,
						array(
							'class'   => 'pied__logo-partenaire',
							'alt'     => $partenaire['nom'],
							'loading' => 'lazy',
						)
					);
					if ( $partenaire['site'] && wp_http_validate_url( $partenaire['site'] ) ) {
						printf(
							'<a class="pied__partenaire" href="%1$s" rel="noopener noreferrer">%2$s</a>',
							esc_url( $partenaire['site'], array( 'http', 'https' ) ),
							$image // phpcs:ignore WordPress.Security.EscapeOutput -- balise produite et échappée par WordPress.
						);
					} else {
						printf(
							'<span class="pied__partenaire">%s</span>',
							$image // phpcs:ignore WordPress.Security.EscapeOutput -- balise produite et échappée par WordPress.
						);
					}
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

function cdje38_reglages_pied(): array {
	$reglages = function_exists( 'cdje38_core_pied_de_page' ) ? cdje38_core_pied_de_page() : array();
	return array_merge(
		array(
			'presentation'            => '',
			'titre_partenaires'       => __( 'Avec le soutien de', 'cdje38' ),
			'titre_site'              => __( 'Explorer le site', 'cdje38' ),
			'titre_jouer'             => __( 'Jouer en Isère', 'cdje38' ),
			'titre_contact'           => __( 'Nous contacter', 'cdje38' ),
			'mention'                 => 'CDJE38',
			'bouton_principal_texte'  => '',
			'bouton_principal_lien'   => '',
			'bouton_secondaire_texte' => '',
			'bouton_secondaire_lien'  => '',
		),
		$reglages
	);
}

function cdje38_adresse_lien_pied( string $lien ): string {
	return str_starts_with( $lien, '/' ) && ! str_starts_with( $lien, '//' ) ? home_url( $lien ) : $lien;
}

function cdje38_boutons_pied(): void {
	$reglages = cdje38_reglages_pied();
	$boutons  = array(
		'dore'  => array( $reglages['bouton_principal_texte'], $reglages['bouton_principal_lien'] ),
		'clair' => array( $reglages['bouton_secondaire_texte'], $reglages['bouton_secondaire_lien'] ),
	);
	$boutons = array_filter( $boutons, fn( array $bouton ): bool => '' !== $bouton[0] && '' !== $bouton[1] );
	if ( ! $boutons ) {
		return;
	}
	echo '<div class="pied__boutons">';
	foreach ( $boutons as $style => $bouton ) {
		printf(
			'<a class="bouton bouton--%1$s" href="%2$s">%3$s</a>',
			esc_attr( $style ),
			esc_url( cdje38_adresse_lien_pied( $bouton[1] ) ),
			esc_html( $bouton[0] )
		);
	}
	echo '</div>';
}

function cdje38_liens_legaux_pied(): array {
	if ( has_nav_menu( 'legal' ) ) {
		return array_map(
			fn( $element ): array => array(
				'texte'   => wp_strip_all_tags( $element->title ),
				'adresse' => (string) $element->url,
			),
			array_filter( cdje38_elements_menu( 'legal' ), fn( $element ): bool => 0 === (int) $element->menu_item_parent )
		);
	}
	$liens = array(
		array(
			'texte'   => __( 'Mentions légales', 'cdje38' ),
			'adresse' => home_url( '/mentions-legales/' ),
		),
	);
	$confidentialite = get_privacy_policy_url();
	if ( $confidentialite ) {
		$liens[] = array(
			'texte'   => __( 'Données personnelles', 'cdje38' ),
			'adresse' => $confidentialite,
		);
	}
	return $liens;
}
