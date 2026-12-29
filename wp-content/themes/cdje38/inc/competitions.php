<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_club_evenement( WP_Post $evenement ): string {
	$club_id = (int) get_post_meta( $evenement->ID, '_cdje_club_id', true );
	return $club_id && 'publish' === get_post_status( $club_id ) ? wp_strip_all_tags( get_the_title( $club_id ) ) : '';
}

function cdje38_nom_saison( string $saison ): string {
	return sprintf( __( 'Saison %s', 'cdje38' ), $saison );
}

function cdje38_saison_affichee( array $saisons ): string {
	$en_cours = function_exists( 'cdje38_core_saison_de' ) ? cdje38_core_saison_de( current_time( 'Y-m-d' ) ) : '';
	return isset( $saisons[ $en_cours ] ) ? $en_cours : (string) array_key_first( $saisons );
}

function cdje38_niveau_competition( string $niveau ): string {
	$niveaux = function_exists( 'cdje38_core_niveaux_competition' ) ? cdje38_core_niveaux_competition() : array();
	return $niveaux[ $niveau ] ?? '';
}

function cdje38_palier_parcours( array $competition, string $acces, string $niveau_titre ): void {
	$evenement = $competition['prochaine'] ?? $competition['derniere'];
	$infos     = $evenement ? cdje38_infos_evenement( $evenement ) : array();
	$id        = 'palier-' . $competition['slug'];
	$details   = array_filter( array( $competition['public'], $competition['format'] ) );
	?>
	<article class="palier<?php echo $infos && ! $competition['prochaine'] ? ' palier--passe' : ''; ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>">
		<?php if ( $infos ) : ?>
			<?php cdje38_case_date( $infos, 'palier__date' ); ?>
		<?php else : ?>
			<p class="palier__date palier__date--vide" aria-hidden="true"><?php esc_html_e( 'Date à venir', 'cdje38' ); ?></p>
		<?php endif; ?>
		<div class="palier__corps">
			<p class="palier__surligne">
				<span><?php echo esc_html( cdje38_niveau_competition( $competition['niveau'] ) ); ?></span>
				<span class="palier__acces"><?php echo esc_html( $acces ); ?></span>
			</p>
			<<?php echo esc_html( $niveau_titre ); ?> class="palier__nom" id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $competition['nom'] ); ?></<?php echo esc_html( $niveau_titre ); ?>>
			<?php if ( $details ) : ?>
				<p class="palier__details"><?php echo esc_html( wptexturize( implode( '. ', $details ) ) . '.' ); ?></p>
			<?php endif; ?>
			<p class="palier__quand">
				<?php if ( $infos ) : ?>
					<?php echo esc_html( $competition['prochaine'] ? __( 'Prochaine édition :', 'cdje38' ) : __( 'Dernière édition :', 'cdje38' ) ); ?>
					<a href="<?php echo esc_url( $infos['lien'] ); ?>"><?php echo esc_html( implode( ', ', array_filter( array( $infos['date'], $infos['ville'] ) ) ) ); ?></a>
				<?php else : ?>
					<?php esc_html_e( 'Date bientôt annoncée.', 'cdje38' ); ?>
				<?php endif; ?>
			</p>
		</div>
		<?php if ( $competition['page'] ) : ?>
			<div class="palier__action">
				<a class="bouton bouton--secondaire" href="<?php echo esc_url( $competition['page'] ); ?>">
					<?php esc_html_e( 'Étapes et classement', 'cdje38' ); ?>
					<span class="screen-reader-text"><?php echo esc_html( ' : ' . $competition['nom'] ); ?></span>
				</a>
			</div>
		<?php endif; ?>
	</article>
	<?php
}

function cdje38_parcours_public( array $public ): void {
	$plusieurs = count( $public['parcours'] ) > 1;
	?>
	<div class="parcours__public" id="parcours-<?php echo esc_attr( $public['slug'] ); ?>">
		<h3 class="parcours__titre-public"><?php echo esc_html( $public['nom'] ); ?></h3>
		<?php foreach ( $public['parcours'] as $chemin ) : ?>
			<?php $arrivee = $chemin['suite'] ? end( $chemin['suite'] ) : end( $chemin['depart'] ); ?>
			<?php if ( $plusieurs ) : ?>
				<h4 class="parcours__destination"><?php echo esc_html( sprintf( __( 'Jusqu’à : %s', 'cdje38' ), $arrivee['nom'] ) ); ?></h4>
			<?php endif; ?>
			<div class="parcours__chemin" role="list">
				<?php foreach ( $chemin['depart'] as $competition ) : ?>
					<div class="parcours__element" role="listitem" data-apparition-element>
						<?php cdje38_palier_parcours( $competition, count( $chemin['depart'] ) > 1 ? __( 'Au choix', 'cdje38' ) : __( 'Sans qualification', 'cdje38' ), $plusieurs ? 'h5' : 'h4' ); ?>
					</div>
				<?php endforeach; ?>
				<?php foreach ( $chemin['suite'] as $competition ) : ?>
					<div class="parcours__element" role="listitem" data-apparition-element>
						<?php cdje38_palier_parcours( $competition, __( 'Sur qualification', 'cdje38' ), $plusieurs ? 'h5' : 'h4' ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}

function cdje38_etape_competition( WP_Post $evenement, int $numero, bool $prochaine ): void {
	$infos = cdje38_infos_evenement( $evenement );
	$club  = cdje38_club_evenement( $evenement );
	$id    = 'etape-' . $evenement->ID;
	$etat  = $infos['passe'] ? 'passee' : ( $prochaine ? 'prochaine' : 'a-venir' );
	?>
	<div class="etapes__element" role="listitem" data-apparition-element>
		<article class="etape etape--<?php echo esc_attr( $etat ); ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>">
			<p class="etape__numero" aria-hidden="true"><?php echo esc_html( (string) $numero ); ?></p>
			<div class="etape__corps">
				<p class="etape__surligne">
					<span><?php echo esc_html( sprintf( __( 'Étape %d', 'cdje38' ), $numero ) ); ?></span>
					<span class="etape__etat">
						<?php
						if ( $infos['passe'] ) {
							esc_html_e( 'Jouée', 'cdje38' );
						} elseif ( $prochaine ) {
							echo esc_html( sprintf( __( 'Prochaine étape, %s', 'cdje38' ), mb_strtolower( $infos['rebours'] ) ) );
						} else {
							echo esc_html( $infos['rebours'] );
						}
						?>
					</span>
				</p>
				<h4 class="etape__titre" id="<?php echo esc_attr( $id ); ?>">
					<a class="etape__lien" href="<?php echo esc_url( $infos['lien'] ); ?>">
						<span class="screen-reader-text"><?php echo esc_html( sprintf( __( 'Étape %d :', 'cdje38' ), $numero ) ); ?></span>
						<?php echo esc_html( ucfirst( $infos['date'] ) ); ?>
					</a>
				</h4>
				<p class="etape__lieu">
					<?php echo esc_html( implode( ', ', array_filter( array( $club, $infos['ville'] ) ) ) ?: __( 'Club d’accueil bientôt annoncé', 'cdje38' ) ); ?>
				</p>
			</div>
			<div class="etape__action">
				<?php if ( $infos['passe'] && $infos['resultats'] ) : ?>
					<?php cdje38_lien_externe( $infos['resultats'], __( 'Résultats', 'cdje38' ), sprintf( __( 'de l’étape %d', 'cdje38' ), $numero ), 'bouton bouton--secondaire etape__resultats' ); ?>
				<?php elseif ( $infos['passe'] ) : ?>
					<span class="etape__attente"><?php esc_html_e( 'Résultats à venir', 'cdje38' ); ?></span>
				<?php else : ?>
					<span class="etape__detail" aria-hidden="true"><?php esc_html_e( 'Voir l’annonce', 'cdje38' ); ?></span>
				<?php endif; ?>
			</div>
		</article>
	</div>
	<?php
}

function cdje38_progression_saison( array $evenements ): void {
	$aujourdhui = current_time( 'Y-m-d' );
	$jouees     = 0;
	foreach ( $evenements as $evenement ) {
		if ( (string) get_post_meta( $evenement->ID, '_cdje_date_fin', true ) < $aujourdhui ) {
			++$jouees;
		}
	}
	$total = count( $evenements );
	?>
	<p class="progression">
		<span class="progression__cases" aria-hidden="true">
			<?php for ( $numero = 1; $numero <= $total; $numero++ ) : ?>
				<span class="progression__case<?php echo $numero <= $jouees ? ' progression__case--jouee' : ( $numero === $jouees + 1 ? ' progression__case--prochaine' : '' ); ?>"></span>
			<?php endfor; ?>
		</span>
		<span class="progression__texte">
			<?php
			echo esc_html(
				0 === $jouees
					? sprintf( _n( '%d étape au programme', '%d étapes au programme', $total, 'cdje38' ), $total )
					: sprintf( _n( '%1$d étape jouée sur %2$d', '%1$d étapes jouées sur %2$d', $jouees, 'cdje38' ), $jouees, $total )
			);
			?>
		</span>
	</p>
	<?php
}

function cdje38_etapes_saison( array $evenements ): void {
	$aujourdhui = current_time( 'Y-m-d' );
	$prochaine  = 0;
	foreach ( $evenements as $evenement ) {
		if ( (string) get_post_meta( $evenement->ID, '_cdje_date_fin', true ) >= $aujourdhui ) {
			$prochaine = $evenement->ID;
			break;
		}
	}
	?>
	<div class="etapes__liste" role="list">
		<?php foreach ( array_values( $evenements ) as $index => $evenement ) : ?>
			<?php cdje38_etape_competition( $evenement, $index + 1, $prochaine === $evenement->ID ); ?>
		<?php endforeach; ?>
	</div>
	<?php
}

function cdje38_points( float $points ): string {
	$entier = (int) floor( $points );
	$demi   = $points - $entier >= 0.5;
	return ( $entier || ! $demi ? (string) $entier : '' ) . ( $demi ? '½' : '' );
}

function cdje38_classement_general( array $bilan, string $saison ): void {
	$categories = array_values( array_unique( array_filter( wp_list_pluck( $bilan['joueurs'], 'categorie' ) ) ) );
	sort( $categories, SORT_NATURAL );
	?>
	<div class="classement" data-classement>
		<div class="classement__outils">
			<p class="classement__bilan">
				<?php
				echo esc_html(
					sprintf(
						_n( 'Saison %4$s, après %1$d étape sur %2$d : %3$d joueurs classés.', 'Saison %4$s, après %1$d étapes sur %2$d : %3$d joueurs classés.', $bilan['classees'], 'cdje38' ),
						$bilan['classees'],
						$bilan['etapes'],
						count( $bilan['joueurs'] ),
						$saison
					)
				);
				?>
			</p>
			<div class="classement__filtres" role="group" aria-label="<?php esc_attr_e( 'Afficher une catégorie', 'cdje38' ); ?>" data-classement-filtres hidden>
				<button type="button" class="classement__filtre" aria-pressed="true" data-categorie=""><?php esc_html_e( 'Tous', 'cdje38' ); ?></button>
				<?php foreach ( $categories as $categorie ) : ?>
					<button type="button" class="classement__filtre" aria-pressed="false" data-categorie="<?php echo esc_attr( $categorie ); ?>"><?php echo esc_html( $categorie ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php if ( $bilan['manquantes'] ) : ?>
			<p class="classement__note">
				<?php echo esc_html( sprintf( _n( 'Les résultats de l’étape %s ne sont pas encore publiés par la Fédération : elle sera ajoutée au classement dès leur parution.', 'Les résultats des étapes %s ne sont pas encore publiés par la Fédération : elles seront ajoutées au classement dès leur parution.', count( $bilan['manquantes'] ), 'cdje38' ), wp_sprintf_l( '%l', $bilan['manquantes'] ) ) ); ?>
			</p>
		<?php endif; ?>
		<div class="tableau-cadre">
			<table class="tableau-donnees classement__tableau">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Place', 'cdje38' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Joueur', 'cdje38' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Cat.', 'cdje38' ); ?></th>
						<th scope="col" class="classement__club"><?php esc_html_e( 'Club', 'cdje38' ); ?></th>
						<th scope="col" class="classement__nombre classement__secondaire"><?php esc_html_e( 'Étapes', 'cdje38' ); ?></th>
						<th scope="col" class="classement__nombre"><?php esc_html_e( 'Points', 'cdje38' ); ?></th>
						<th scope="col" class="classement__nombre classement__secondaire"><?php esc_html_e( 'Départage', 'cdje38' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $bilan['joueurs'] as $joueur ) : ?>
						<tr class="classement__ligne" data-categorie="<?php echo esc_attr( $joueur['categorie'] ); ?>">
							<td class="classement__place"><?php echo esc_html( (string) $joueur['place'] ); ?></td>
							<th scope="row" class="classement__joueur"><?php echo esc_html( $joueur['nom'] ); ?></th>
							<td><?php echo esc_html( $joueur['categorie'] ); ?></td>
							<td class="classement__club"><?php echo esc_html( $joueur['club'] ); ?></td>
							<td class="classement__nombre classement__secondaire"><?php echo esc_html( (string) $joueur['etapes'] ); ?></td>
							<td class="classement__nombre classement__points"><?php echo esc_html( cdje38_points( (float) $joueur['points'] ) ); ?></td>
							<td class="classement__nombre classement__secondaire"><?php echo esc_html( (string) $joueur['departage'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php if ( count( $bilan['joueurs'] ) > 25 ) : ?>
			<button type="button" class="depliant__bouton classement__tout" aria-expanded="false" data-classement-tout hidden><?php echo esc_html( sprintf( __( 'Les %d joueurs suivants', 'cdje38' ), count( $bilan['joueurs'] ) - 20 ) ); ?></button>
		<?php endif; ?>
	</div>
	<?php
}

function cdje38_tableau_palmares( array $entetes, array $lignes, string $modificateur ): void {
	?>
	<div class="tableau-cadre">
		<table class="tableau-donnees palmares__tableau palmares__tableau--<?php echo esc_attr( $modificateur ); ?>">
			<thead>
				<tr>
					<?php foreach ( $entetes as $entete ) : ?>
						<th scope="col"><?php echo esc_html( $entete ); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $lignes as $ligne ) : ?>
					<tr>
						<?php foreach ( array_values( $ligne ) as $index => $cellule ) : ?>
							<?php if ( 0 === $index ) : ?>
								<th scope="row"><?php echo esc_html( (string) $cellule ); ?></th>
							<?php else : ?>
								<td><?php echo esc_html( (string) $cellule ); ?></td>
							<?php endif; ?>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

function cdje38_palmares_podium( array $editions ): void {
	$entetes = array( __( 'Édition', 'cdje38' ), __( 'Vainqueur', 'cdje38' ), __( 'Deuxième', 'cdje38' ), __( 'Troisième', 'cdje38' ), __( 'Joueurs', 'cdje38' ) );
	$lignes  = array_map(
		function ( array $edition ): array {
			return array( $edition['edition'], $edition['podium'][0] ?? '', $edition['podium'][1] ?? '', $edition['podium'][2] ?? '', $edition['joueurs'] ?? '' );
		},
		$editions
	);
	cdje38_tableau_palmares( $entetes, array_slice( $lignes, 0, 10 ), 'podium' );
	if ( count( $lignes ) > 10 ) {
		?>
		<details class="depliant">
			<summary class="depliant__titre"><?php echo esc_html( sprintf( __( 'Les éditions de %1$s à %2$s', 'cdje38' ), end( $lignes )[0], $lignes[10][0] ) ); ?></summary>
			<?php cdje38_tableau_palmares( $entetes, array_slice( $lignes, 10 ), 'podium' ); ?>
		</details>
		<?php
	}
}

function cdje38_palmares_categories( array $editions ): void {
	$places = array( __( '1er', 'cdje38' ), __( '2e', 'cdje38' ), __( '3e', 'cdje38' ) );
	foreach ( $editions as $index => $edition ) {
		$categories = array_keys( $edition['categories'] );
		$lignes     = array();
		foreach ( $places as $rang => $place ) {
			$ligne = array( $place );
			foreach ( $edition['categories'] as $podium ) {
				$ligne[] = $podium[ $rang ] ?? '';
			}
			$lignes[] = $ligne;
		}
		ob_start();
		cdje38_tableau_palmares( array_merge( array( __( 'Place', 'cdje38' ) ), $categories ), $lignes, 'categories' );
		$tableau = (string) ob_get_clean();
		if ( 0 === $index ) {
			echo '<h4 class="palmares__saison">' . esc_html( cdje38_nom_saison( $edition['edition'] ) ) . '</h4>' . $tableau; // phpcs:ignore WordPress.Security.EscapeOutput -- tableau échappé ci-dessus.
			continue;
		}
		echo '<details class="depliant"><summary class="depliant__titre">' . esc_html( cdje38_nom_saison( $edition['edition'] ) ) . '</summary>' . $tableau . '</details>'; // phpcs:ignore WordPress.Security.EscapeOutput -- tableau échappé ci-dessus.
	}
}
