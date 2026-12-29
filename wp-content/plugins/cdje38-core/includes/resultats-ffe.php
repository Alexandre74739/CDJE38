<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_SITE_FFE = 'https://www.echecs.asso.fr/';

const CDJE38_CORE_TACHE_CLASSEMENT = 'cdje38_core_importer_classement';

const CDJE38_CORE_TACHE_CLASSEMENTS = 'cdje38_core_importer_classements';

function cdje38_core_tournoi_ffe( string $adresse ): int {
	$hote = (string) wp_parse_url( $adresse, PHP_URL_HOST );
	if ( ! preg_match( '/(^|\.)echecs\.asso\.fr$/i', $hote ) ) {
		return 0;
	}
	if ( preg_match( '#Tournois/Id/(\d+)#i', $adresse, $trouve ) || preg_match( '/[?&]Ref=(\d+)/i', $adresse, $trouve ) ) {
		return (int) $trouve[1];
	}
	return 0;
}

function cdje38_core_texte_cellule( string $html ): string {
	$texte = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( preg_replace( '/\s+/u', ' ', str_replace( "\u{00A0}", ' ', $texte ) ) );
}

function cdje38_core_points_ffe( string $texte ): float {
	$texte = str_replace( array( '½', ',' ), array( '.5', '.' ), $texte );
	return (float) ( '.5' === $texte ? 0.5 : $texte );
}

function cdje38_core_lire_classement_ffe( string $html ): array {
	if ( ! preg_match_all( '#<tr class=["\']?papi_liste_([tcf])["\']?[^>]*>(.*?)</tr>#is', $html, $lignes, PREG_SET_ORDER ) ) {
		return array();
	}
	$colonnes = array();
	$joueurs  = array();
	foreach ( $lignes as $ligne ) {
		preg_match_all( '#<td[^>]*>(.*?)</td>#is', $ligne[2], $cellules );
		$cellules = array_map( 'cdje38_core_texte_cellule', $cellules[1] );
		if ( 't' === $ligne[1] ) {
			$colonnes = array_flip( $cellules );
			continue;
		}
		if ( ! isset( $colonnes['Pl'], $colonnes['Nom'], $colonnes['Pts'] ) ) {
			continue;
		}
		$nom = $cellules[ $colonnes['Nom'] ] ?? '';
		if ( '' === $nom ) {
			continue;
		}
		$joueurs[] = array(
			'place'     => (int) ( $cellules[ $colonnes['Pl'] ] ?? 0 ),
			'nom'       => sanitize_text_field( $nom ),
			'categorie' => sanitize_text_field( $cellules[ $colonnes['Cat.'] ?? -1 ] ?? '' ),
			'club'      => sanitize_text_field( $cellules[ $colonnes['Club'] ?? -1 ] ?? '' ),
			'points'    => cdje38_core_points_ffe( $cellules[ $colonnes['Pts'] ] ?? '0' ),
		);
	}
	return $joueurs;
}

function cdje38_core_importer_classement( int $post_id ): bool {
	$tournoi = cdje38_core_tournoi_ffe( (string) get_post_meta( $post_id, '_cdje_resultats', true ) );
	if ( ! $tournoi ) {
		delete_post_meta( $post_id, '_cdje_classement_ffe' );
		return false;
	}
	$reponse = wp_remote_get(
		CDJE38_CORE_SITE_FFE . 'Resultats.aspx?URL=Tournois/Id/' . $tournoi . '/' . $tournoi . '&Action=Cl',
		array(
			'timeout'    => 15,
			'user-agent' => 'WordPress; ' . home_url( '/' ),
		)
	);
	update_post_meta( $post_id, '_cdje_classement_ffe_essai', time() );
	if ( is_wp_error( $reponse ) || 200 !== wp_remote_retrieve_response_code( $reponse ) ) {
		return false;
	}
	$joueurs = cdje38_core_lire_classement_ffe( (string) wp_remote_retrieve_body( $reponse ) );
	if ( ! $joueurs ) {
		return false;
	}
	update_post_meta( $post_id, '_cdje_classement_ffe', $joueurs );
	update_post_meta( $post_id, '_cdje_classement_ffe_tournoi', $tournoi );
	return true;
}

add_action( CDJE38_CORE_TACHE_CLASSEMENT, 'cdje38_core_importer_classement' );

add_action( 'save_post_' . CDJE38_CORE_EVENEMENT, function ( int $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	$tournoi = cdje38_core_tournoi_ffe( (string) get_post_meta( $post_id, '_cdje_resultats', true ) );
	if ( $tournoi !== (int) get_post_meta( $post_id, '_cdje_classement_ffe_tournoi', true ) || ( $tournoi && ! get_post_meta( $post_id, '_cdje_classement_ffe', true ) ) ) {
		delete_post_meta( $post_id, '_cdje_classement_ffe' );
		delete_post_meta( $post_id, '_cdje_classement_ffe_tournoi' );
		if ( $tournoi ) {
			wp_schedule_single_event( time() + 5, CDJE38_CORE_TACHE_CLASSEMENT, array( $post_id ) );
		}
	}
}, 20 );

add_action( 'init', function () {
	if ( ! wp_next_scheduled( CDJE38_CORE_TACHE_CLASSEMENTS ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', CDJE38_CORE_TACHE_CLASSEMENTS );
	}
} );

add_action( CDJE38_CORE_TACHE_CLASSEMENTS, function () {
	$evenements = get_posts(
		array(
			'post_type'      => CDJE38_CORE_EVENEMENT,
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery -- tâche quotidienne.
				array(
					'key'     => '_cdje_resultats',
					'value'   => 'echecs.asso.fr',
					'compare' => 'LIKE',
				),
			),
		)
	);
	$limite = gmdate( 'Y-m-d', time() - 30 * DAY_IN_SECONDS );
	$faits  = 0;
	foreach ( $evenements as $post_id ) {
		$recent = (string) get_post_meta( $post_id, '_cdje_date_fin', true ) >= $limite;
		if ( $faits < 10 && ( $recent || ! get_post_meta( $post_id, '_cdje_classement_ffe', true ) ) ) {
			cdje38_core_importer_classement( $post_id );
			++$faits;
		}
	}
} );

function cdje38_core_classement_evenement( int $post_id ): array {
	$joueurs = get_post_meta( $post_id, '_cdje_classement_ffe', true );
	return is_array( $joueurs ) ? $joueurs : array();
}

function cdje38_core_categorie_ffe( string $code ): string {
	$categories = array(
		'Ppo' => 'U8',
		'Pou' => 'U10',
		'Pup' => 'U12',
		'Ben' => 'U14',
		'Min' => 'U16',
		'Cad' => 'U18',
		'Jun' => 'U20',
	);
	return $categories[ substr( $code, 0, 3 ) ] ?? '';
}

function cdje38_core_cle_joueur( string $nom ): string {
	return strtoupper( remove_accents( preg_replace( '/\s+/u', ' ', trim( $nom ) ) ) );
}

function cdje38_core_classement_general( array $evenements ): array {
	$aujourdhui = current_time( 'Y-m-d' );
	$joueurs    = array();
	$bilan      = array(
		'etapes'     => count( $evenements ),
		'jouees'     => 0,
		'classees'   => 0,
		'manquantes' => array(),
		'joueurs'    => array(),
	);
	foreach ( array_values( $evenements ) as $index => $evenement ) {
		if ( (string) get_post_meta( $evenement->ID, '_cdje_date_fin', true ) >= $aujourdhui ) {
			continue;
		}
		++$bilan['jouees'];
		$classement = cdje38_core_classement_evenement( $evenement->ID );
		if ( ! $classement ) {
			$bilan['manquantes'][] = $index + 1;
			continue;
		}
		++$bilan['classees'];
		$participants = count( $classement );
		foreach ( $classement as $ligne ) {
			$cle = cdje38_core_cle_joueur( $ligne['nom'] );
			if ( ! isset( $joueurs[ $cle ] ) ) {
				$joueurs[ $cle ] = array(
					'nom'       => $ligne['nom'],
					'categorie' => '',
					'club'      => '',
					'points'    => 0.0,
					'departage' => 0,
					'etapes'    => 0,
				);
			}
			$joueurs[ $cle ]['categorie']  = cdje38_core_categorie_ffe( $ligne['categorie'] ) ?: $joueurs[ $cle ]['categorie'];
			$joueurs[ $cle ]['club']       = $ligne['club'] ?: $joueurs[ $cle ]['club'];
			$joueurs[ $cle ]['points']    += (float) $ligne['points'];
			$joueurs[ $cle ]['departage'] += max( 0, $participants - (int) $ligne['place'] );
			++$joueurs[ $cle ]['etapes'];
		}
	}
	usort(
		$joueurs,
		function ( array $a, array $b ): int {
			return array( $b['points'], $b['departage'], $a['nom'] ) <=> array( $a['points'], $a['departage'], $b['nom'] );
		}
	);
	foreach ( $joueurs as $index => &$joueur ) {
		$joueur['place'] = $index + 1;
	}
	unset( $joueur );
	$bilan['joueurs'] = $joueurs;
	return $bilan;
}

function cdje38_core_podiums_par_categorie( array $joueurs, array $categories = array( 'U8', 'U10', 'U12', 'U14', 'U16' ) ): array {
	$podiums = array_fill_keys( $categories, array() );
	foreach ( $joueurs as $joueur ) {
		if ( isset( $podiums[ $joueur['categorie'] ] ) && count( $podiums[ $joueur['categorie'] ] ) < 3 ) {
			$podiums[ $joueur['categorie'] ][] = $joueur['nom'];
		}
	}
	return $podiums;
}

function cdje38_core_saison_terminee( array $evenements ): bool {
	$aujourdhui = current_time( 'Y-m-d' );
	foreach ( $evenements as $evenement ) {
		if ( (string) get_post_meta( $evenement->ID, '_cdje_date_fin', true ) >= $aujourdhui || ! cdje38_core_classement_evenement( $evenement->ID ) ) {
			return false;
		}
	}
	return (bool) $evenements;
}

function cdje38_core_palmares( int $term_id ): array {
	$mode     = (string) get_term_meta( $term_id, '_cdje_palmares', true );
	$archives = get_term_meta( $term_id, '_cdje_palmares_archives', true );
	$archives = is_array( $archives ) ? $archives : array();
	$editions = array();

	if ( 'podium' === $mode ) {
		foreach ( $archives as $edition ) {
			$editions[ (string) $edition['edition'] ] = $edition;
		}
		$passes = cdje38_core_requete_evenements_competition( $term_id, array( 'avant' => current_time( 'Y-m-d' ) ) );
		foreach ( $passes as $evenement ) {
			$classement = cdje38_core_classement_evenement( $evenement->ID );
			$edition    = substr( (string) get_post_meta( $evenement->ID, '_cdje_date_debut', true ), 0, 4 );
			if ( count( $classement ) < 3 || isset( $editions[ $edition ] ) ) {
				continue;
			}
			$editions[ $edition ] = array(
				'edition' => $edition,
				'podium'  => wp_list_pluck( array_slice( $classement, 0, 3 ), 'nom' ),
				'joueurs' => count( $classement ),
			);
		}
	} elseif ( 'categories' === $mode ) {
		foreach ( $archives as $edition ) {
			$editions[ (string) $edition['edition'] ] = $edition;
		}
		foreach ( cdje38_core_saisons_competition( $term_id ) as $saison => $evenements ) {
			if ( isset( $editions[ $saison ] ) || ! cdje38_core_saison_terminee( $evenements ) ) {
				continue;
			}
			$editions[ $saison ] = array(
				'edition'    => $saison,
				'categories' => cdje38_core_podiums_par_categorie( cdje38_core_classement_general( $evenements )['joueurs'] ),
			);
		}
	}

	uksort(
		$editions,
		function ( string $a, string $b ): int {
			return array( (int) substr( $b, 0, 4 ), $b ) <=> array( (int) substr( $a, 0, 4 ), $a );
		}
	);
	return array_values( $editions );
}
