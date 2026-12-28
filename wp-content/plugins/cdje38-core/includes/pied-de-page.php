<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

const CDJE38_CORE_PAGE_PIED   = 'cdje38-pied-de-page';
const CDJE38_CORE_OPTION_PIED = 'cdje38_pied_de_page';

function cdje38_core_champs_pied(): array {
	return array(
		'presentation' => array(
			'section'     => 'textes',
			'libelle'     => __( 'Présentation du comité', 'cdje38-core' ),
			'description' => __( 'Phrase affichée sous le logo. Laissez vide pour ne pas l’afficher.', 'cdje38-core' ),
			'type'        => 'texte_long',
			'defaut'      => __( 'Le comité fédère les clubs d’échecs de l’Isère, organise les championnats jeunes et scolaires et relaie les tournois de tout le département.', 'cdje38-core' ),
		),
		'titre_partenaires' => array(
			'section'     => 'textes',
			'libelle'     => __( 'Titre au-dessus des partenaires', 'cdje38-core' ),
			'type'        => 'texte',
			'obligatoire' => true,
			'defaut'      => __( 'Avec le soutien de', 'cdje38-core' ),
		),
		'titre_site' => array(
			'section'     => 'textes',
			'libelle'     => __( 'Titre de la 2e colonne', 'cdje38-core' ),
			'type'        => 'texte',
			'obligatoire' => true,
			'defaut'      => __( 'Explorer le site', 'cdje38-core' ),
		),
		'titre_jouer' => array(
			'section'     => 'textes',
			'libelle'     => __( 'Titre de la 3e colonne', 'cdje38-core' ),
			'type'        => 'texte',
			'obligatoire' => true,
			'defaut'      => __( 'Jouer en Isère', 'cdje38-core' ),
		),
		'titre_contact' => array(
			'section'     => 'textes',
			'libelle'     => __( 'Titre de la 4e colonne', 'cdje38-core' ),
			'type'        => 'texte',
			'obligatoire' => true,
			'defaut'      => __( 'Nous contacter', 'cdje38-core' ),
		),
		'mention' => array(
			'section'     => 'textes',
			'libelle'     => __( 'Mention en bas de page', 'cdje38-core' ),
			'description' => __( 'Précédée automatiquement de « © » et de l’année en cours.', 'cdje38-core' ),
			'type'        => 'texte',
			'classe'      => 'large-text',
			'obligatoire' => true,
			'defaut'      => __( 'CDJE38, association loi 1901 affiliée à la Fédération Française des Échecs', 'cdje38-core' ),
		),
		'bouton_principal_texte' => array(
			'section' => 'boutons',
			'libelle' => __( 'Bouton jaune : texte', 'cdje38-core' ),
			'type'    => 'texte',
			'defaut'  => __( 'Voir les tournois', 'cdje38-core' ),
		),
		'bouton_principal_lien' => array(
			'section'     => 'boutons',
			'libelle'     => __( 'Bouton jaune : lien', 'cdje38-core' ),
			'description' => __( 'Adresse complète (https://…) ou chemin du site (/actualites/). Texte ou lien vide : bouton masqué.', 'cdje38-core' ),
			'type'        => 'lien',
			'defaut'      => '/actualites/',
		),
		'bouton_secondaire_texte' => array(
			'section' => 'boutons',
			'libelle' => __( 'Bouton à bordure blanche : texte', 'cdje38-core' ),
			'type'    => 'texte',
			'defaut'  => __( 'Trouver un club', 'cdje38-core' ),
		),
		'bouton_secondaire_lien' => array(
			'section'     => 'boutons',
			'libelle'     => __( 'Bouton à bordure blanche : lien', 'cdje38-core' ),
			'description' => __( 'Adresse complète (https://…) ou chemin du site (/#carte-des-clubs). Texte ou lien vide : bouton masqué.', 'cdje38-core' ),
			'type'        => 'lien',
			'defaut'      => '/#carte-des-clubs',
		),
	);
}

function cdje38_core_champs_coordonnees(): array {
	return array(
		'cdje38_telephone' => array(
			'libelle'     => __( 'Téléphone', 'cdje38-core' ),
			'description' => __( 'Laissez vide pour ne pas l’afficher.', 'cdje38-core' ),
			'type'        => 'telephone',
			'defaut'      => '',
		),
		'cdje38_courriel'  => array(
			'libelle'     => __( 'E-mail', 'cdje38-core' ),
			'description' => __( 'Protégé contre les robots collecteurs d’adresses.', 'cdje38-core' ),
			'type'        => 'email',
			'defaut'      => 'cdjeisere@gmail.com',
		),
		'cdje38_adresse'   => array(
			'libelle'     => __( 'Adresse postale', 'cdje38-core' ),
			'description' => __( 'Une ligne par ligne d’adresse. Laissez vide pour ne pas l’afficher.', 'cdje38-core' ),
			'type'        => 'lignes',
			'defaut'      => '',
		),
	);
}

function cdje38_core_nettoyer_lien_pied( string $valeur ): string {
	if ( '' === $valeur ) {
		return '';
	}
	if ( str_starts_with( $valeur, '/' ) && ! str_starts_with( $valeur, '//' ) ) {
		return esc_url_raw( $valeur );
	}
	return wp_http_validate_url( $valeur ) ? esc_url_raw( $valeur, array( 'http', 'https' ) ) : '';
}

function cdje38_core_nettoyer_coordonnee( string $type, $valeur ): string {
	$valeur = trim( (string) $valeur );
	return match ( $type ) {
		'email'      => sanitize_email( $valeur ),
		'telephone'  => trim( (string) preg_replace( '/[^0-9+ .]/', '', $valeur ) ),
		'lignes'     => sanitize_textarea_field( $valeur ),
		'texte_long' => trim( (string) preg_replace( '/\s+/', ' ', sanitize_textarea_field( $valeur ) ) ),
		'lien'       => cdje38_core_nettoyer_lien_pied( $valeur ),
		default      => sanitize_text_field( $valeur ),
	};
}

function cdje38_core_nettoyer_reglages_pied( $valeurs ): array {
	$valeurs = is_array( $valeurs ) ? $valeurs : array();
	$propres = array();
	foreach ( cdje38_core_champs_pied() as $cle => $champ ) {
		$propres[ $cle ] = cdje38_core_nettoyer_coordonnee( $champ['type'], $valeurs[ $cle ] ?? '' );
	}
	return $propres;
}

add_action( 'admin_menu', function () {
	add_menu_page(
		__( 'Pied de page', 'cdje38-core' ),
		__( 'Pied de page', 'cdje38-core' ),
		'manage_options',
		CDJE38_CORE_PAGE_PIED,
		'cdje38_core_afficher_page_pied',
		'dashicons-align-wide',
		61
	);
	add_submenu_page(
		CDJE38_CORE_PAGE_PIED,
		__( 'Pied de page', 'cdje38-core' ),
		__( 'Textes et contact', 'cdje38-core' ),
		'manage_options',
		CDJE38_CORE_PAGE_PIED,
		'cdje38_core_afficher_page_pied'
	);
}, 9 );

add_action( 'admin_menu', function () {
	add_submenu_page(
		CDJE38_CORE_PAGE_PIED,
		__( 'Ajouter un partenaire', 'cdje38-core' ),
		__( 'Ajouter un partenaire', 'cdje38-core' ),
		'manage_options',
		'post-new.php?post_type=' . CDJE38_CORE_PARTENAIRE
	);
}, 11 );

add_action( 'admin_init', function () {
	register_setting(
		CDJE38_CORE_OPTION_PIED,
		CDJE38_CORE_OPTION_PIED,
		array(
			'type'              => 'array',
			'default'           => array(),
			'sanitize_callback' => 'cdje38_core_nettoyer_reglages_pied',
		)
	);

	$sections = array(
		'textes'      => __( 'Textes', 'cdje38-core' ),
		'boutons'     => __( 'Boutons de la colonne « Jouer en Isère »', 'cdje38-core' ),
		'coordonnees' => __( 'Coordonnées du comité', 'cdje38-core' ),
	);
	foreach ( $sections as $cle => $titre ) {
		add_settings_section( 'cdje38_pied_' . $cle, $titre, '__return_false', CDJE38_CORE_PAGE_PIED );
	}

	foreach ( cdje38_core_champs_pied() as $cle => $champ ) {
		add_settings_field(
			'cdje38-pied-' . $cle,
			$champ['libelle'],
			'cdje38_core_afficher_champ_pied',
			CDJE38_CORE_PAGE_PIED,
			'cdje38_pied_' . $champ['section'],
			array(
				'label_for' => 'cdje38-pied-' . $cle,
				'nom'       => CDJE38_CORE_OPTION_PIED . '[' . $cle . ']',
				'valeur'    => cdje38_core_pied_de_page()[ $cle ],
				'champ'     => $champ,
			)
		);
	}

	foreach ( cdje38_core_champs_coordonnees() as $cle => $champ ) {
		register_setting(
			CDJE38_CORE_OPTION_PIED,
			$cle,
			array(
				'type'              => 'string',
				'default'           => $champ['defaut'],
				'sanitize_callback' => function ( $valeur ) use ( $champ ) {
					return cdje38_core_nettoyer_coordonnee( $champ['type'], $valeur );
				},
			)
		);
		add_settings_field(
			$cle,
			$champ['libelle'],
			'cdje38_core_afficher_champ_pied',
			CDJE38_CORE_PAGE_PIED,
			'cdje38_pied_coordonnees',
			array(
				'label_for' => $cle,
				'nom'       => $cle,
				'valeur'    => (string) get_option( $cle, $champ['defaut'] ),
				'champ'     => $champ,
			)
		);
	}
} );

function cdje38_core_afficher_champ_pied( array $arguments ): void {
	$champ = $arguments['champ'];

	if ( in_array( $champ['type'], array( 'lignes', 'texte_long' ), true ) ) {
		printf(
			'<textarea id="%1$s" name="%2$s" rows="%3$d" class="large-text">%4$s</textarea>',
			esc_attr( $arguments['label_for'] ),
			esc_attr( $arguments['nom'] ),
			'texte_long' === $champ['type'] ? 3 : 4,
			esc_textarea( $arguments['valeur'] )
		);
	} else {
		$types = array(
			'email'     => 'email',
			'telephone' => 'tel',
		);
		printf(
			'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="%5$s">',
			esc_attr( $types[ $champ['type'] ] ?? 'text' ),
			esc_attr( $arguments['label_for'] ),
			esc_attr( $arguments['nom'] ),
			esc_attr( $arguments['valeur'] ),
			esc_attr( $champ['classe'] ?? 'regular-text' )
		);
	}
	if ( ! empty( $champ['description'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $champ['description'] ) );
	}
	if ( ! empty( $champ['obligatoire'] ) ) {
		printf(
			'<p class="description">%s</p>',
			esc_html( sprintf( __( 'Laissez vide pour revenir à « %s ».', 'cdje38-core' ), $champ['defaut'] ) )
		);
	}
}

function cdje38_core_afficher_page_pied(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$autres_reglages = array(
		array(
			'texte'   => __( 'Logos des partenaires', 'cdje38-core' ),
			'adresse' => admin_url( 'edit.php?post_type=' . CDJE38_CORE_PARTENAIRE ),
			'aide'    => __( 'ajout, ordre et lien de chaque partenaire', 'cdje38-core' ),
		),
		array(
			'texte'   => __( 'Menus', 'cdje38-core' ),
			'adresse' => admin_url( 'nav-menus.php?action=locations' ),
			'aide'    => __( 'liens de la 2e colonne (emplacement « Pied de page », sinon le menu principal), liens légaux (emplacement « Liens légaux ») et pages de la 3e colonne (sous-menu « Compétitions » du menu principal)', 'cdje38-core' ),
		),
		array(
			'texte'   => __( 'Logo blanc', 'cdje38-core' ),
			'adresse' => admin_url( 'customize.php?autofocus[section]=title_tagline' ),
			'aide'    => __( 'Personnaliser > Identité du site > Logo du pied de page', 'cdje38-core' ),
		),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Pied de page', 'cdje38-core' ); ?></h1>
		<p><?php esc_html_e( 'Le pied de page est affiché sur toutes les pages. Saisissez ici son contenu : la mise en forme (couleurs, tailles, disposition) est gérée par le thème.', 'cdje38-core' ); ?></p>
		<p><?php esc_html_e( 'Se règle ailleurs :', 'cdje38-core' ); ?></p>
		<ul class="ul-disc">
			<?php foreach ( $autres_reglages as $reglage ) : ?>
				<li><a href="<?php echo esc_url( $reglage['adresse'] ); ?>"><?php echo esc_html( $reglage['texte'] ); ?></a> : <?php echo esc_html( $reglage['aide'] ); ?></li>
			<?php endforeach; ?>
		</ul>
		<form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
			<?php
			settings_fields( CDJE38_CORE_OPTION_PIED );
			do_settings_sections( CDJE38_CORE_PAGE_PIED );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

function cdje38_core_pied_de_page(): array {
	$enregistres = get_option( CDJE38_CORE_OPTION_PIED, array() );
	$enregistres = is_array( $enregistres ) ? $enregistres : array();
	$reglages    = array();
	foreach ( cdje38_core_champs_pied() as $cle => $champ ) {
		$reglages[ $cle ] = array_key_exists( $cle, $enregistres ) ? (string) $enregistres[ $cle ] : $champ['defaut'];
		if ( '' === $reglages[ $cle ] && ! empty( $champ['obligatoire'] ) ) {
			$reglages[ $cle ] = $champ['defaut'];
		}
	}
	return $reglages;
}

function cdje38_core_coordonnees(): array {
	$coordonnees = array();
	foreach ( cdje38_core_champs_coordonnees() as $cle => $champ ) {
		$coordonnees[ substr( $cle, strlen( 'cdje38_' ) ) ] = cdje38_core_nettoyer_coordonnee( $champ['type'], get_option( $cle, $champ['defaut'] ) );
	}
	return $coordonnees;
}
