<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_COMPETITION = 'cdje_competition';

function cdje38_core_champs_competition(): array {
	return array(
		'_cdje_etiquette' => array(
			'libelle' => __( 'Public', 'cdje38-core' ),
			'aide'    => __( 'Un ou deux mots qui regroupent les compétitions sur le site : « Jeunes », « Scolaires », « Adultes », « Équipes de club ». Utile surtout pour l’échelon départemental.', 'cdje38-core' ),
		),
		'_cdje_public'    => array(
			'libelle' => __( 'Qui peut jouer', 'cdje38-core' ),
			'aide'    => __( 'Catégories d’âge, licence demandée ou mode de qualification.', 'cdje38-core' ),
		),
		'_cdje_format'    => array(
			'libelle' => __( 'Déroulement', 'cdje38-core' ),
			'aide'    => __( 'Période, nombre de rondes et cadence, en une phrase.', 'cdje38-core' ),
		),
	);
}

function cdje38_core_niveaux_competition(): array {
	return array(
		'departemental' => __( 'En Isère', 'cdje38-core' ),
		'regional'      => __( 'En région', 'cdje38-core' ),
		'national'      => __( 'En France', 'cdje38-core' ),
	);
}

function cdje38_core_modes_palmares(): array {
	return array(
		''           => __( 'Pas de palmarès', 'cdje38-core' ),
		'podium'     => __( 'Podium de chaque édition', 'cdje38-core' ),
		'categories' => __( 'Podium par catégorie d’âge, cumulé sur la saison', 'cdje38-core' ),
	);
}

add_action( 'init', function () {
	register_taxonomy(
		CDJE38_CORE_COMPETITION,
		CDJE38_CORE_EVENEMENT,
		array(
			'labels'             => array(
				'name'          => __( 'Compétitions officielles', 'cdje38-core' ),
				'singular_name' => __( 'Compétition officielle', 'cdje38-core' ),
				'menu_name'     => __( 'Compétitions officielles', 'cdje38-core' ),
				'add_new_item'  => __( 'Ajouter une compétition', 'cdje38-core' ),
				'edit_item'     => __( 'Modifier la compétition', 'cdje38-core' ),
				'search_items'  => __( 'Rechercher une compétition', 'cdje38-core' ),
				'not_found'     => __( 'Aucune compétition.', 'cdje38-core' ),
				'back_to_items' => __( 'Retour aux compétitions', 'cdje38-core' ),
			),
			'hierarchical'       => true,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'show_admin_column'  => true,
			'rewrite'            => false,
			'query_var'          => false,
			'capabilities'       => array(
				'manage_terms' => 'manage_categories',
				'edit_terms'   => 'manage_categories',
				'delete_terms' => 'manage_categories',
				'assign_terms' => 'edit_posts',
			),
		)
	);
}, 11 );

function cdje38_core_valeurs_competition( ?WP_Term $terme ): array {
	$id      = $terme ? $terme->term_id : 0;
	$valeurs = array();
	foreach ( array_keys( cdje38_core_champs_competition() ) as $cle ) {
		$valeurs[ $cle ] = $id ? (string) get_term_meta( $id, $cle, true ) : '';
	}
	$niveau = $id ? (string) get_term_meta( $id, '_cdje_niveau', true ) : '';
	$mode   = $id ? (string) get_term_meta( $id, '_cdje_palmares', true ) : '';

	$valeurs['_cdje_niveau']          = array_key_exists( $niveau, cdje38_core_niveaux_competition() ) ? $niveau : 'departemental';
	$valeurs['_cdje_suivante']        = $id ? (int) get_term_meta( $id, '_cdje_suivante', true ) : 0;
	$valeurs['_cdje_page_id']         = $id ? (int) get_term_meta( $id, '_cdje_page_id', true ) : 0;
	$valeurs['_cdje_palmares']        = array_key_exists( $mode, cdje38_core_modes_palmares() ) ? $mode : '';
	$valeurs['_cdje_ordre']           = $id ? (int) get_term_meta( $id, '_cdje_ordre', true ) : 0;
	$archives = $id ? get_term_meta( $id, '_cdje_palmares_archives', true ) : array();
	$valeurs['_cdje_palmares_archives'] = is_array( $archives ) ? $archives : array();
	return $valeurs;
}

function cdje38_core_archives_en_texte( array $archives ): string {
	$lignes = array();
	foreach ( $archives as $edition ) {
		if ( isset( $edition['categories'] ) ) {
			foreach ( $edition['categories'] as $categorie => $noms ) {
				$lignes[] = implode( ' ; ', array_merge( array( $edition['edition'], $categorie ), $noms ) );
			}
			continue;
		}
		$joueurs  = empty( $edition['joueurs'] ) ? array() : array( (string) $edition['joueurs'] );
		$lignes[] = implode( ' ; ', array_merge( array( $edition['edition'] ), (array) ( $edition['podium'] ?? array() ), $joueurs ) );
	}
	return implode( "\n", $lignes );
}

function cdje38_core_archives_depuis_texte( string $texte, string $mode ): array {
	$editions = array();
	foreach ( preg_split( '/\R/', $texte ) as $ligne ) {
		$champs = array_values( array_filter( array_map( 'trim', explode( ';', sanitize_text_field( $ligne ) ) ), 'strlen' ) );
		if ( count( $champs ) < 2 || ! preg_match( '/^\d{4}(-\d{4})?$/', $champs[0] ) ) {
			continue;
		}
		$edition = array_shift( $champs );
		if ( 'categories' === $mode ) {
			$categorie = array_shift( $champs );
			if ( $champs ) {
				$editions[ $edition ]['edition']                  = $edition;
				$editions[ $edition ]['categories'][ $categorie ] = array_slice( $champs, 0, 3 );
			}
			continue;
		}
		$joueurs              = count( $champs ) > 1 && ctype_digit( (string) end( $champs ) ) ? (int) array_pop( $champs ) : 0;
		$editions[ $edition ] = array_filter(
			array(
				'edition' => $edition,
				'podium'  => array_slice( $champs, 0, 3 ),
				'joueurs' => $joueurs,
			)
		);
	}
	return array_values( $editions );
}

function cdje38_core_afficher_champs_competition( ?WP_Term $terme ): void {
	$valeurs  = cdje38_core_valeurs_competition( $terme );
	$en_ligne = null !== $terme;
	$pages    = get_pages( array( 'post_status' => 'publish', 'sort_column' => 'menu_order,post_title' ) );
	$autres   = get_terms( array( 'taxonomy' => CDJE38_CORE_COMPETITION, 'hide_empty' => false, 'exclude' => $terme ? array( $terme->term_id ) : array() ) );
	$autres   = is_wp_error( $autres ) ? array() : $autres;

	$ouvrir = function ( string $id, string $libelle ) use ( $en_ligne ): void {
		if ( $en_ligne ) {
			printf( '<tr class="form-field"><th scope="row"><label for="%1$s">%2$s</label></th><td>', esc_attr( $id ), esc_html( $libelle ) );
		} else {
			printf( '<div class="form-field"><label for="%1$s">%2$s</label>', esc_attr( $id ), esc_html( $libelle ) );
		}
	};
	$fermer = function ( string $aide ) use ( $en_ligne ): void {
		if ( $aide ) {
			echo '<p class="description">' . esc_html( $aide ) . '</p>';
		}
		echo $en_ligne ? '</td></tr>' : '</div>';
	};
	$menu = function ( string $cle, array $options, $choisi, string $nom = '' ): void {
		printf( '<select id="%1$s" name="cdje38_competition[%2$s]">', esc_attr( $cle ), esc_attr( $nom ? $nom : $cle ) );
		foreach ( $options as $valeur => $libelle ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( (string) $valeur ), selected( (string) $choisi, (string) $valeur, false ), esc_html( $libelle ) );
		}
		echo '</select>';
	};

	wp_nonce_field( 'cdje38_competition', 'cdje38_competition_nonce' );

	$ouvrir( '_cdje_niveau', __( 'Échelon', 'cdje38-core' ) );
	$menu( '_cdje_niveau', cdje38_core_niveaux_competition(), $valeurs['_cdje_niveau'] );
	$fermer( __( 'Les compétitions en Isère sont celles du comité. Les échelons région et France décrivent la suite du parcours.', 'cdje38-core' ) );

	foreach ( cdje38_core_champs_competition() as $cle => $champ ) {
		$ouvrir( $cle, $champ['libelle'] );
		printf( '<input type="text" id="%1$s" name="cdje38_competition[%1$s]" value="%2$s">', esc_attr( $cle ), esc_attr( $valeurs[ $cle ] ) );
		$fermer( $champ['aide'] );
	}

	$suivantes = array( 0 => __( 'Aucune', 'cdje38-core' ) );
	foreach ( $autres as $autre ) {
		$suivantes[ $autre->term_id ] = $autre->name;
	}
	$ouvrir( '_cdje_suivante', __( 'Compétition suivante', 'cdje38-core' ) );
	$menu( '_cdje_suivante', $suivantes, $valeurs['_cdje_suivante'] );
	$fermer( __( 'Celle où mènent les qualifications. Elle dessine le parcours affiché sur la page Compétitions.', 'cdje38-core' ) );

	$pages_choix = array( 0 => __( 'Aucune', 'cdje38-core' ) );
	foreach ( $pages as $page ) {
		$pages_choix[ $page->ID ] = get_the_title( $page );
	}
	$ouvrir( '_cdje_page_id', __( 'Page détaillée', 'cdje38-core' ) );
	$menu( '_cdje_page_id', $pages_choix, $valeurs['_cdje_page_id'] );
	$fermer( __( 'Facultatif : une page qui présente la compétition en détail, comme celle du circuit rapides jeunes.', 'cdje38-core' ) );

	$ouvrir( '_cdje_palmares', __( 'Palmarès', 'cdje38-core' ) );
	$menu( '_cdje_palmares', cdje38_core_modes_palmares(), $valeurs['_cdje_palmares'] );
	$fermer( __( 'Le palmarès se remplit seul avec les classements publiés par la Fédération : il suffit d’ajouter le lien « Résultats » de chaque événement.', 'cdje38-core' ) );

	$ouvrir( '_cdje_palmares_archives', __( 'Palmarès des éditions passées', 'cdje38-core' ) );
	printf( '<textarea id="_cdje_palmares_archives" name="cdje38_competition[_cdje_palmares_archives]" rows="8" class="large-text">%s</textarea>', esc_textarea( cdje38_core_archives_en_texte( $valeurs['_cdje_palmares_archives'] ) ) );
	$fermer( __( 'Pour les éditions sans résultats sur le site de la Fédération, ou pour corriger une édition : une ligne par édition, les éléments séparés par des points-virgules. Podium du tournoi : « 2025 ; 1er ; 2e ; 3e ; nombre de joueurs ». Podiums par catégorie : une ligne par catégorie, « 2024-2025 ; U10 ; 1er ; 2e ; 3e ». Une ligne saisie ici remplace l’édition calculée.', 'cdje38-core' ) );

	$ouvrir( '_cdje_ordre', __( 'Ordre', 'cdje38-core' ) );
	printf( '<input type="number" id="_cdje_ordre" name="cdje38_competition[_cdje_ordre]" value="%d" min="0" max="99" step="1">', (int) $valeurs['_cdje_ordre'] );
	$fermer( __( 'La plus petite valeur passe en premier sur le site.', 'cdje38-core' ) );
}

add_action( CDJE38_CORE_COMPETITION . '_add_form_fields', function () {
	cdje38_core_afficher_champs_competition( null );
} );

add_action( CDJE38_CORE_COMPETITION . '_edit_form_fields', function ( WP_Term $terme ) {
	cdje38_core_afficher_champs_competition( $terme );
} );

function cdje38_core_enregistrer_meta_terme( int $term_id, string $cle, $valeur ): void {
	if ( '' === $valeur || 0 === $valeur || array() === $valeur ) {
		delete_term_meta( $term_id, $cle );
	} else {
		update_term_meta( $term_id, $cle, $valeur );
	}
}

function cdje38_core_enregistrer_competition( int $term_id ): void {
	if ( ! isset( $_POST['cdje38_competition_nonce'], $_POST['cdje38_competition'] ) || ! is_array( $_POST['cdje38_competition'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['cdje38_competition_nonce'] ) ), 'cdje38_competition' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$saisie = wp_unslash( $_POST['cdje38_competition'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nettoyé champ par champ.
	foreach ( array_keys( cdje38_core_champs_competition() ) as $cle ) {
		cdje38_core_enregistrer_meta_terme( $term_id, $cle, sanitize_text_field( (string) ( $saisie[ $cle ] ?? '' ) ) );
	}

	$niveau = sanitize_key( (string) ( $saisie['_cdje_niveau'] ?? '' ) );
	cdje38_core_enregistrer_meta_terme( $term_id, '_cdje_niveau', array_key_exists( $niveau, cdje38_core_niveaux_competition() ) ? $niveau : 'departemental' );

	$suivante = absint( $saisie['_cdje_suivante'] ?? 0 );
	$terme    = $suivante && $suivante !== $term_id ? get_term( $suivante, CDJE38_CORE_COMPETITION ) : null;
	cdje38_core_enregistrer_meta_terme( $term_id, '_cdje_suivante', $terme instanceof WP_Term ? $suivante : 0 );

	$page_id = absint( $saisie['_cdje_page_id'] ?? 0 );
	cdje38_core_enregistrer_meta_terme( $term_id, '_cdje_page_id', $page_id && 'page' === get_post_type( $page_id ) ? $page_id : 0 );

	$mode = sanitize_key( (string) ( $saisie['_cdje_palmares'] ?? '' ) );
	cdje38_core_enregistrer_meta_terme( $term_id, '_cdje_palmares', array_key_exists( $mode, cdje38_core_modes_palmares() ) ? $mode : '' );
	cdje38_core_enregistrer_meta_terme( $term_id, '_cdje_palmares_archives', cdje38_core_archives_depuis_texte( (string) ( $saisie['_cdje_palmares_archives'] ?? '' ), $mode ) );

	update_term_meta( $term_id, '_cdje_ordre', min( 99, absint( $saisie['_cdje_ordre'] ?? 0 ) ) );
}

add_action( 'created_' . CDJE38_CORE_COMPETITION, 'cdje38_core_enregistrer_competition' );
add_action( 'edited_' . CDJE38_CORE_COMPETITION, 'cdje38_core_enregistrer_competition' );

add_filter( 'manage_edit-' . CDJE38_CORE_COMPETITION . '_columns', function ( array $colonnes ): array {
	unset( $colonnes['description'], $colonnes['slug'] );
	$colonnes['cdje_niveau'] = __( 'Échelon', 'cdje38-core' );
	$colonnes['cdje_ordre']  = __( 'Ordre', 'cdje38-core' );
	return $colonnes;
} );

add_filter( 'manage_' . CDJE38_CORE_COMPETITION . '_custom_column', function ( string $contenu, string $colonne, int $term_id ): string {
	if ( 'cdje_niveau' === $colonne ) {
		$niveaux = cdje38_core_niveaux_competition();
		return esc_html( $niveaux[ (string) get_term_meta( $term_id, '_cdje_niveau', true ) ] ?? $niveaux['departemental'] );
	}
	return 'cdje_ordre' === $colonne ? (string) (int) get_term_meta( $term_id, '_cdje_ordre', true ) : $contenu;
}, 10, 3 );

function cdje38_core_requete_evenements_competition( int $term_id, array $reglages ): array {
	$reglages = wp_parse_args(
		$reglages,
		array(
			'apres'  => '',
			'avant'  => '',
			'ordre'  => 'ASC',
			'nombre' => -1,
		)
	);
	$filtres  = array(
		'debut' => array(
			'key'  => '_cdje_date_debut',
			'type' => 'DATE',
		),
	);
	if ( $reglages['apres'] ) {
		$filtres['apres'] = array(
			'key'     => '_cdje_date_fin',
			'value'   => $reglages['apres'],
			'compare' => '>=',
			'type'    => 'DATE',
		);
	}
	if ( $reglages['avant'] ) {
		$filtres['avant'] = array(
			'key'     => '_cdje_date_fin',
			'value'   => $reglages['avant'],
			'compare' => '<',
			'type'    => 'DATE',
		);
	}
	return get_posts(
		array(
			'post_type'      => CDJE38_CORE_EVENEMENT,
			'post_status'    => 'publish',
			'posts_per_page' => $reglages['nombre'],
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery -- liste d'une seule compétition.
				array(
					'taxonomy'         => CDJE38_CORE_COMPETITION,
					'field'            => 'term_id',
					'terms'            => $term_id,
					'include_children' => false,
				),
			),
			'meta_query'     => $filtres, // phpcs:ignore WordPress.DB.SlowDBQuery -- tri par date de début.
			'orderby'        => array( 'debut' => $reglages['ordre'], 'title' => 'ASC' ),
		)
	);
}

function cdje38_core_donnees_competition( WP_Term $terme ): array {
	$valeurs    = cdje38_core_valeurs_competition( $terme );
	$aujourdhui = current_time( 'Y-m-d' );
	$prochaine  = cdje38_core_requete_evenements_competition( $terme->term_id, array( 'apres' => $aujourdhui, 'nombre' => 1 ) );
	$derniere   = cdje38_core_requete_evenements_competition( $terme->term_id, array( 'avant' => $aujourdhui, 'ordre' => 'DESC', 'nombre' => 1 ) );
	$page       = $valeurs['_cdje_page_id'] ? get_post( $valeurs['_cdje_page_id'] ) : null;
	return array(
		'id'             => $terme->term_id,
		'slug'           => $terme->slug,
		'nom'            => $terme->name,
		'description'    => $terme->description,
		'niveau'         => $valeurs['_cdje_niveau'],
		'etiquette'      => $valeurs['_cdje_etiquette'],
		'public'         => $valeurs['_cdje_public'],
		'format'         => $valeurs['_cdje_format'],
		'suivante'       => $valeurs['_cdje_suivante'],
		'palmares'       => $valeurs['_cdje_palmares'],
		'ordre'          => $valeurs['_cdje_ordre'],
		'page'           => $page && 'publish' === $page->post_status ? get_permalink( $page ) : '',
		'prochaine'      => $prochaine[0] ?? null,
		'derniere'       => $derniere[0] ?? null,
	);
}

function cdje38_core_competitions( string $niveau = '' ): array {
	static $toutes = null;
	if ( null === $toutes ) {
		$termes = taxonomy_exists( CDJE38_CORE_COMPETITION ) ? get_terms( array( 'taxonomy' => CDJE38_CORE_COMPETITION, 'hide_empty' => false ) ) : array();
		$toutes = is_wp_error( $termes ) ? array() : array_map( 'cdje38_core_donnees_competition', $termes );
		usort(
			$toutes,
			function ( array $a, array $b ): int {
				return array( $a['ordre'], $a['nom'] ) <=> array( $b['ordre'], $b['nom'] );
			}
		);
	}
	if ( ! $niveau ) {
		return $toutes;
	}
	return array_values(
		array_filter(
			$toutes,
			function ( array $competition ) use ( $niveau ): bool {
				return $niveau === $competition['niveau'];
			}
		)
	);
}

function cdje38_core_competition_par_id( int $term_id ): ?array {
	foreach ( cdje38_core_competitions() as $competition ) {
		if ( $term_id === $competition['id'] ) {
			return $competition;
		}
	}
	return null;
}

function cdje38_core_competition( string $slug ): ?WP_Term {
	$terme = $slug ? get_term_by( 'slug', sanitize_title( $slug ), CDJE38_CORE_COMPETITION ) : false;
	return $terme instanceof WP_Term ? $terme : null;
}

function cdje38_core_parcours(): array {
	$publics = array();
	foreach ( cdje38_core_competitions( 'departemental' ) as $competition ) {
		$suite = array();
		$vues  = array( $competition['id'] );
		$id    = $competition['suivante'];
		while ( $id && ! in_array( $id, $vues, true ) && count( $suite ) < 4 ) {
			$etape = cdje38_core_competition_par_id( $id );
			if ( ! $etape ) {
				break;
			}
			$suite[] = $etape;
			$vues[]  = $id;
			$id      = $etape['suivante'];
		}
		$public = $competition['etiquette'] ? $competition['etiquette'] : __( 'Tous publics', 'cdje38-core' );
		$cle    = implode( '-', wp_list_pluck( $suite, 'id' ) );
		if ( ! isset( $publics[ $public ] ) ) {
			$publics[ $public ] = array(
				'nom'      => $public,
				'slug'     => sanitize_title( $public ),
				'parcours' => array(),
			);
		}
		if ( $cle && isset( $publics[ $public ]['parcours'][ $cle ] ) ) {
			$publics[ $public ]['parcours'][ $cle ]['depart'][] = $competition;
			continue;
		}
		$publics[ $public ]['parcours'][ $cle ? $cle : 'seule-' . $competition['id'] ] = array(
			'depart' => array( $competition ),
			'suite'  => $suite,
		);
	}
	foreach ( $publics as &$public ) {
		$public['parcours'] = array_values( $public['parcours'] );
	}
	unset( $public );
	return array_values( $publics );
}

function cdje38_core_saisons_competition( int $term_id ): array {
	$saisons = array();
	foreach ( cdje38_core_requete_evenements_competition( $term_id, array() ) as $evenement ) {
		$debut = (string) get_post_meta( $evenement->ID, '_cdje_date_debut', true );
		if ( $debut ) {
			$saisons[ cdje38_core_saison_de( $debut ) ][] = $evenement;
		}
	}
	krsort( $saisons );
	return $saisons;
}
