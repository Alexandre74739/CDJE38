<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_dates_evenement( int $post_id ): array {
	$debut = (string) get_post_meta( $post_id, '_cdje_date_debut', true );
	$fin   = (string) get_post_meta( $post_id, '_cdje_date_fin', true );
	return array( $debut, $fin && $fin > $debut ? $fin : $debut );
}

function cdje38_quand_evenement( int $post_id, bool $avec_heure = true ): string {
	list( $debut, $fin ) = cdje38_dates_evenement( $post_id );
	$horodatage_debut    = strtotime( $debut );
	$horodatage_fin      = strtotime( $fin );
	if ( ! $horodatage_debut ) {
		return '';
	}
	if ( $debut === $fin ) {
		$texte = wp_date( 'l j F Y', $horodatage_debut );
		$heure = (string) get_post_meta( $post_id, '_cdje_heure', true );
		return $heure && $avec_heure ? sprintf( '%s, %s', $texte, str_replace( ' ', "\u{00A0}", $heure ) ) : $texte;
	}
	$format_debut = wp_date( 'Y', $horodatage_debut ) !== wp_date( 'Y', $horodatage_fin ) ? 'l j F Y' : ( wp_date( 'm', $horodatage_debut ) !== wp_date( 'm', $horodatage_fin ) ? 'l j F' : 'l j' );
	return sprintf( 'du %s au %s', wp_date( $format_debut, $horodatage_debut ), wp_date( 'l j F Y', $horodatage_fin ) );
}

function cdje38_compte_a_rebours( int $post_id ): string {
	list( $debut, $fin ) = cdje38_dates_evenement( $post_id );
	$aujourdhui          = current_time( 'Y-m-d' );
	if ( ! $debut ) {
		return '';
	}
	if ( $debut <= $aujourdhui ) {
		return $fin > $aujourdhui || $debut < $aujourdhui ? __( 'En cours', 'cdje38' ) : __( 'Aujourd’hui', 'cdje38' );
	}
	$jours = (int) ( ( strtotime( $debut ) - strtotime( $aujourdhui ) ) / DAY_IN_SECONDS );
	if ( 1 === $jours ) {
		return __( 'Demain', 'cdje38' );
	}
	if ( $jours < 14 ) {
		return sprintf( __( 'Dans %d jours', 'cdje38' ), $jours );
	}
	if ( $jours < 61 ) {
		return sprintf( __( 'Dans %d semaines', 'cdje38' ), (int) round( $jours / 7 ) );
	}
	return sprintf( __( 'Dans %d mois', 'cdje38' ), (int) round( $jours / 30.4 ) );
}

function cdje38_termes_evenement( int $post_id, string $taxonomie ): string {
	$termes = get_the_terms( $post_id, $taxonomie );
	return $termes && ! is_wp_error( $termes ) ? implode( ', ', wp_list_pluck( $termes, 'name' ) ) : '';
}

function cdje38_mois_court( int $horodatage ): string {
	$mois = array( 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.' );
	return $mois[ (int) wp_date( 'n', $horodatage ) - 1 ];
}

function cdje38_lignes_lieu( string $lieu ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', wptexturize( $lieu ) ) ) ) );
}

function cdje38_infos_evenement( WP_Post $evenement ): array {
	list( $debut, $fin ) = cdje38_dates_evenement( $evenement->ID );
	$lieu                = cdje38_lignes_lieu( (string) get_post_meta( $evenement->ID, '_cdje_lieu', true ) );
	return array(
		'debut'        => (int) strtotime( $debut ),
		'fin'          => (int) strtotime( $fin ),
		'plusieurs'    => $fin !== $debut,
		'titre'        => get_the_title( $evenement ),
		'lien'         => get_permalink( $evenement ),
		'quand'        => cdje38_quand_evenement( $evenement->ID ),
		'date'         => cdje38_quand_evenement( $evenement->ID, false ),
		'heure'        => str_replace( ' ', "\u{00A0}", (string) get_post_meta( $evenement->ID, '_cdje_heure', true ) ),
		'ville'        => wptexturize( (string) get_post_meta( $evenement->ID, '_cdje_ville', true ) ),
		'lieu'         => $lieu,
		'salle'        => $lieu[0] ?? '',
		'inscription'  => (string) get_post_meta( $evenement->ID, '_cdje_inscription', true ),
		'resultats'    => (string) get_post_meta( $evenement->ID, '_cdje_resultats', true ),
		'passe'        => $fin < current_time( 'Y-m-d' ),
		'rebours'      => cdje38_compte_a_rebours( $evenement->ID ),
		'type'         => cdje38_termes_evenement( $evenement->ID, 'cdje_type' ),
		'cadence'      => cdje38_termes_evenement( $evenement->ID, 'cdje_cadence' ),
		'homologation' => cdje38_termes_evenement( $evenement->ID, 'cdje_homologation' ),
		'licence'      => cdje38_termes_evenement( $evenement->ID, 'cdje_licence' ),
		'affiche'      => (int) get_post_thumbnail_id( $evenement ),
	);
}

function cdje38_lien_externe( string $url, string $texte, string $precision, string $classe ): void {
	if ( ! wp_http_validate_url( $url ) ) {
		return;
	}
	printf(
		'<a class="%1$s" href="%2$s" rel="noopener noreferrer nofollow">%3$s<span class="screen-reader-text"> %4$s</span></a>',
		esc_attr( $classe ),
		esc_url( $url, array( 'http', 'https' ) ),
		esc_html( $texte ),
		esc_html( $precision )
	);
}

function cdje38_bouton_inscription( array $infos, string $classe ): void {
	$titre = wp_strip_all_tags( $infos['titre'] );
	if ( $infos['passe'] ) {
		if ( $infos['resultats'] ) {
			cdje38_lien_externe( $infos['resultats'], __( 'Résultats', 'cdje38' ), $titre, $classe );
		}
		return;
	}
	if ( $infos['inscription'] ) {
		cdje38_lien_externe( $infos['inscription'], __( 'S’inscrire', 'cdje38' ), sprintf( 'à %s', $titre ), $classe );
	}
}

function cdje38_case_date( array $infos, string $classe ): void {
	?>
	<p class="<?php echo esc_attr( $classe ); ?>" aria-hidden="true">
		<span class="<?php echo esc_attr( $classe ); ?>-jour-semaine"><?php echo esc_html( mb_substr( wp_date( 'D', $infos['debut'] ), 0, 3 ) . '.' ); ?></span>
		<span class="<?php echo esc_attr( $classe ); ?>-jour"><?php echo esc_html( wp_date( 'j', $infos['debut'] ) ); ?></span>
		<span class="<?php echo esc_attr( $classe ); ?>-mois"><?php echo esc_html( cdje38_mois_court( $infos['debut'] ) ); ?></span>
	</p>
	<?php
}

function cdje38_carte_evenement( WP_Post $evenement, string $niveau_titre = 'h3' ): void {
	$infos        = cdje38_infos_evenement( $evenement );
	$id           = 'evenement-' . $evenement->ID;
	$niveau_titre = in_array( $niveau_titre, array( 'h2', 'h3', 'h4' ), true ) ? $niveau_titre : 'h3';
	?>
	<article class="carte-evenement<?php echo $infos['passe'] ? ' carte-evenement--passee' : ''; ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>">
		<?php cdje38_case_date( $infos, 'carte-evenement__date' ); ?>
		<div class="carte-evenement__corps">
			<p class="carte-evenement__surligne">
				<?php if ( $infos['type'] ) : ?>
					<span><?php echo esc_html( $infos['type'] ); ?></span>
				<?php endif; ?>
				<span class="carte-evenement__rebours"><?php echo esc_html( $infos['passe'] ? __( 'Terminé', 'cdje38' ) : $infos['rebours'] ); ?></span>
			</p>
			<<?php echo esc_html( $niveau_titre ); ?> class="carte-evenement__titre" id="<?php echo esc_attr( $id ); ?>">
				<a class="carte-evenement__lien" href="<?php echo esc_url( $infos['lien'] ); ?>"><?php echo esc_html( $infos['titre'] ); ?></a>
			</<?php echo esc_html( $niveau_titre ); ?>>
			<div class="carte-evenement__infos">
				<div>
					<span class="carte-evenement__libelle"><?php esc_html_e( 'Quand', 'cdje38' ); ?></span>
					<span class="carte-evenement__valeur"><?php echo esc_html( ucfirst( $infos['quand'] ) ); ?></span>
				</div>
				<div>
					<span class="carte-evenement__libelle"><?php esc_html_e( 'Où', 'cdje38' ); ?></span>
					<span class="carte-evenement__valeur">
						<?php if ( $infos['ville'] || $infos['salle'] ) : ?>
							<?php echo esc_html( $infos['ville'] ? $infos['ville'] : $infos['salle'] ); ?>
							<?php if ( $infos['ville'] && $infos['salle'] && $infos['salle'] !== $infos['ville'] ) : ?>
								<span class="carte-evenement__salle"><?php echo esc_html( $infos['salle'] ); ?></span>
							<?php endif; ?>
						<?php else : ?>
							<?php esc_html_e( 'Lieu bientôt annoncé', 'cdje38' ); ?>
						<?php endif; ?>
					</span>
				</div>
				<?php if ( $infos['cadence'] ) : ?>
					<div>
						<span class="carte-evenement__libelle"><?php esc_html_e( 'Cadence', 'cdje38' ); ?></span>
						<span class="carte-evenement__valeur"><?php echo esc_html( $infos['cadence'] . ( $infos['homologation'] && 'Non homologué' !== $infos['homologation'] ? ', homologué ' . $infos['homologation'] : '' ) ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="carte-evenement__actions">
			<?php cdje38_bouton_inscription( $infos, 'bouton carte-evenement__inscription' ); ?>
			<span class="carte-evenement__detail" aria-hidden="true"><?php esc_html_e( 'Voir l’annonce', 'cdje38' ); ?></span>
		</div>
		<?php if ( $infos['affiche'] ) : ?>
			<figure class="carte-evenement__affiche" aria-hidden="true">
				<?php echo wp_get_attachment_image( $infos['affiche'], 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
			</figure>
		<?php endif; ?>
	</article>
	<?php
}

function cdje38_titre_agenda( string $type ): string {
	$titres = array(
		'tournoi'     => __( 'Tournois et opens d’échecs en Isère', 'cdje38' ),
		'championnat' => __( 'Championnats d’échecs en Isère, jeunes et scolaires', 'cdje38' ),
		'stage'       => __( 'Stages d’échecs en Isère pour progresser', 'cdje38' ),
	);
	$titre = $titres[ $type ] ?? __( 'Tournois d’échecs en Isère : l’agenda de la saison', 'cdje38' );
	return str_replace( array( ' en Isère', ' :' ), array( "\u{00A0}en\u{00A0}Isère", "\u{00A0}:" ), $titre );
}

add_filter( 'document_title_parts', function ( array $parties ): array {
	if ( is_post_type_archive( 'cdje_evenement' ) && function_exists( 'cdje38_core_filtres_agenda' ) ) {
		$filtres          = cdje38_core_filtres_agenda();
		$saison           = 'toutes' !== $filtres['saison'] ? $filtres['saison'] : '';
		if ( '' === $filtres['type'] ) {
			$parties['title'] = $saison ? sprintf( __( 'Tournois d’échecs en Isère : agenda de la saison %s', 'cdje38' ), $saison ) : __( 'Tournois d’échecs en Isère : agenda de toutes les saisons', 'cdje38' );
		} else {
			$parties['title'] = cdje38_titre_agenda( $filtres['type'] ) . ( $saison ? sprintf( __( ', saison %s', 'cdje38' ), $saison ) : '' );
		}
	}
	return $parties;
} );

function cdje38_page_agenda(): ?WP_Post {
	$page = get_page_by_path( 'agenda' );
	return $page instanceof WP_Post && 'publish' === $page->post_status ? $page : null;
}

function cdje38_contenu_page_agenda( string $type ): string {
	$page = cdje38_page_agenda();
	if ( ! $page || '' === trim( $page->post_content ) ) {
		return '';
	}
	$html = '';
	foreach ( parse_blocks( $page->post_content ) as $bloc ) {
		if ( $type && 'core/heading' === $bloc['blockName'] && 1 === (int) ( $bloc['attrs']['level'] ?? 2 ) ) {
			$html .= '<h1 class="wp-block-heading">' . esc_html( cdje38_titre_agenda( $type ) ) . '</h1>';
			continue;
		}
		$html .= render_block( $bloc );
	}
	return $html;
}

add_filter( 'page_link', function ( string $lien, int $page_id ): string {
	$page = cdje38_page_agenda();
	return $page && $page->ID === $page_id ? (string) get_post_type_archive_link( 'cdje_evenement' ) : $lien;
}, 10, 2 );

add_action( 'template_redirect', function () {
	$page = cdje38_page_agenda();
	if ( $page && is_page( $page->ID ) ) {
		wp_safe_redirect( (string) get_post_type_archive_link( 'cdje_evenement' ), 301 );
		exit;
	}
} );

add_filter( 'display_post_states', function ( array $etats, WP_Post $post ): array {
	$page = cdje38_page_agenda();
	if ( $page && $page->ID === $post->ID ) {
		$etats['cdje38_agenda'] = __( 'Page de l’agenda', 'cdje38' );
	}
	return $etats;
}, 10, 2 );
function cdje38_vitrine_evenements( array $evenements ): void {
	if ( ! $evenements ) {
		echo '<p class="tournois__vide">' . esc_html__( 'Les clubs n’ont pas encore annoncé leurs prochains tournois. Les annonces arrivent en général quelques semaines avant chaque compétition : repassez bientôt ou parcourez l’agenda de la saison.', 'cdje38' ) . '</p>';
		return;
	}
	?>
	<div class="vitrine">
		<?php foreach ( $evenements as $index => $evenement ) : ?>
			<?php
			$infos = cdje38_infos_evenement( $evenement );
			$id    = 'vitrine-' . $index;
			?>
			<div class="vitrine__ligne">
				<article class="ligne-evenement" aria-labelledby="<?php echo esc_attr( $id ); ?>">
					<p class="ligne-evenement__date" aria-hidden="true">
						<span class="ligne-evenement__jour"><?php echo esc_html( wp_date( 'j', $infos['debut'] ) ); ?></span>
						<span class="ligne-evenement__mois"><?php echo esc_html( cdje38_mois_court( $infos['debut'] ) ); ?></span>
					</p>
					<div class="ligne-evenement__corps">
						<p class="ligne-evenement__surligne">
							<?php if ( $infos['type'] ) : ?>
								<span><?php echo esc_html( $infos['type'] ); ?></span>
							<?php endif; ?>
							<span class="ligne-evenement__rebours"><?php echo esc_html( $infos['rebours'] ); ?></span>
						</p>
						<h3 class="ligne-evenement__titre" id="<?php echo esc_attr( $id ); ?>">
							<a class="ligne-evenement__lien" href="<?php echo esc_url( $infos['lien'] ); ?>"><?php echo esc_html( $infos['titre'] ); ?></a>
						</h3>
						<p class="ligne-evenement__infos">
							<span><?php echo esc_html( ucfirst( $infos['quand'] ) ); ?></span>
							<span><?php echo esc_html( $infos['ville'] ? $infos['ville'] : __( 'Lieu bientôt annoncé', 'cdje38' ) ); ?></span>
							<?php if ( $infos['cadence'] ) : ?>
								<span><?php echo esc_html( $infos['cadence'] ); ?></span>
							<?php endif; ?>
						</p>
					</div>
					<?php if ( $infos['affiche'] ) : ?>
						<?php cdje38_affiche_agrandissable( $infos['affiche'], 'medium', 'ligne-evenement__affiche', $infos['titre'] ); ?>
					<?php else : ?>
						<p class="ligne-evenement__affiche ligne-evenement__affiche--vide" aria-hidden="true">
							<span><?php esc_html_e( 'Affiche à venir', 'cdje38' ); ?></span>
						</p>
					<?php endif; ?>
					<span class="ligne-evenement__fleche" aria-hidden="true"></span>
				</article>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}
