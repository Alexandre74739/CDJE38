<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_pixels_cote( string $cote ): void {
	wp_enqueue_script( 'cdje38-pixels' );
	static $numero = 0;
	++$numero;
	$colonnes = 16;
	$lignes   = 48;
	$taille   = 17;
	$motif    = 'pixels-cote-' . $numero;
	$cases    = '';

	for ( $colonne = 0; $colonne < $colonnes; $colonne++ ) {
		for ( $ligne = 0; $ligne < $lignes; $ligne++ ) {
			$eloignement = $colonne / ( $colonnes - 1 );
			$probabilite = pow( 1 - $eloignement, 2.4 ) * 0.42 - 0.03;
			if ( cdje38_case_tiree( "cote-$cote-$colonne-$ligne", $probabilite, 0 === ( $colonne + $ligne ) % 2, $eloignement > 0.25 ) ) {
				$position = 'gauche' === $cote ? $colonne : $colonnes - 1 - $colonne;
				$cases   .= cdje38_case_damier( cdje38_teinte_damier( "teinte-cote-$cote-$colonne-$ligne" ), $position, $ligne, $taille );
			}
		}
	}

	printf(
		'<div class="pixels-cote pixels-cote--%1$s" aria-hidden="true"><svg width="%2$d" height="100%%" focusable="false"><defs><pattern id="%3$s" width="%2$d" height="%4$d" patternUnits="userSpaceOnUse">%5$s</pattern></defs><rect width="100%%" height="100%%" fill="url(#%3$s)"/></svg></div>',
		esc_attr( $cote ),
		$colonnes * $taille,
		esc_attr( $motif ),
		$lignes * $taille,
		$cases // phpcs:ignore WordPress.Security.EscapeOutput -- cases générées ci-dessus.
	);
}

function cdje38_pixels_cotes(): void {
	cdje38_pixels_cote( 'gauche' );
	cdje38_pixels_cote( 'droite' );
}

function cdje38_semi_hero( string $titre, string $texte, string $contenu = '', int $page_parente = 0 ): void {
	wp_enqueue_script( 'cdje38-apparition' );
	?>
	<section class="semi-hero" data-apparition>
		<div class="conteneur semi-hero__contenu" data-apparition-entete>
			<?php if ( $page_parente ) : ?>
				<p class="semi-hero__retour"><a href="<?php echo esc_url( get_permalink( $page_parente ) ); ?>"><?php echo esc_html( sprintf( __( 'Retour à la page %s', 'cdje38' ), wp_strip_all_tags( get_the_title( $page_parente ) ) ) ); ?></a></p>
			<?php endif; ?>
			<?php if ( $contenu ) : ?>
				<?php echo $contenu; // phpcs:ignore WordPress.Security.EscapeOutput -- blocs rendus par WordPress. ?>
			<?php else : ?>
				<h1><?php echo esc_html( $titre ); ?></h1>
				<?php if ( $texte ) : ?>
					<p><?php echo esc_html( $texte ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

function cdje38_damier_photos( array $identifiants_photos ): void {
	$colonnes      = 5;
	$rangees       = 4;
	$teintes       = array( 'royal', 'filigrane', 'ciel', 'vercorin' );
	$numero_photo  = 0;
	$numero_teinte = 0;
	$nombre_photos = count( $identifiants_photos );
	?>
	<div class="damier-photos" aria-hidden="true">
		<?php
		for ( $rangee = 0; $rangee < $rangees; $rangee++ ) {
			for ( $colonne = 0; $colonne < $colonnes; $colonne++ ) {
				$diagonale = $rangee + $colonnes - 1 - $colonne;
				if ( 0 === ( $rangee + $colonne ) % 2 && $nombre_photos ) {
					$identifiant = $identifiants_photos[ $numero_photo % $nombre_photos ];
					++$numero_photo;
					printf( '<span class="damier-photos__case damier-photos__case--photo" data-diagonale="%d">', (int) $diagonale );
					echo wp_get_attachment_image( $identifiant, 'medium_large', false, array( 'alt' => '', 'loading' => 'eager', 'sizes' => '(min-width: 1024px) 12vw, 20vw' ) );
					echo '</span>';
				} else {
					printf( '<span class="damier-photos__case damier-photos__case--%s" data-diagonale="%d"></span>', esc_attr( $teintes[ $numero_teinte % count( $teintes ) ] ), (int) $diagonale );
					++$numero_teinte;
				}
			}
		}
		?>
	</div>
	<?php
}

function cdje38_champ_recherche( array $reglages ): void {
	$reglages = wp_parse_args(
		$reglages,
		array(
			'id'          => '',
			'nom'         => 'recherche',
			'libelle'     => '',
			'valeur'      => '',
			'indication'  => '',
			'longueur'    => 80,
		)
	);
	?>
	<div class="champ champ--recherche">
		<label class="champ__libelle" for="<?php echo esc_attr( $reglages['id'] ); ?>"><?php echo esc_html( $reglages['libelle'] ); ?></label>
		<input class="champ__saisie" type="search" id="<?php echo esc_attr( $reglages['id'] ); ?>" name="<?php echo esc_attr( $reglages['nom'] ); ?>" value="<?php echo esc_attr( $reglages['valeur'] ); ?>" placeholder="<?php echo esc_attr( $reglages['indication'] ); ?>" maxlength="<?php echo (int) $reglages['longueur']; ?>" autocomplete="off" enterkeyhint="search">
	</div>
	<?php
}

function cdje38_menu_deroulant( array $reglages ): void {
	$reglages = wp_parse_args(
		$reglages,
		array(
			'id'      => '',
			'nom'     => '',
			'libelle' => '',
			'options' => array(),
			'valeur'  => '',
		)
	);
	?>
	<div class="champ menu-deroulant" data-menu-deroulant>
		<label class="champ__libelle" id="<?php echo esc_attr( $reglages['id'] ); ?>-libelle" for="<?php echo esc_attr( $reglages['id'] ); ?>"><?php echo esc_html( $reglages['libelle'] ); ?></label>
		<div class="menu-deroulant__cadre">
			<select class="champ__saisie menu-deroulant__natif" id="<?php echo esc_attr( $reglages['id'] ); ?>" name="<?php echo esc_attr( $reglages['nom'] ); ?>">
				<?php foreach ( $reglages['options'] as $valeur => $libelle ) : ?>
					<option value="<?php echo esc_attr( (string) $valeur ); ?>"<?php selected( (string) $reglages['valeur'], (string) $valeur ); ?>><?php echo esc_html( $libelle ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
	<?php
}

function cdje38_choix_boutons( array $reglages ): void {
	$reglages = wp_parse_args(
		$reglages,
		array(
			'nom'     => '',
			'legende' => '',
			'options' => array(),
			'valeur'  => '',
		)
	);
	?>
	<fieldset class="champ choix-boutons">
		<legend class="champ__libelle"><?php echo esc_html( $reglages['legende'] ); ?></legend>
		<div class="choix-boutons__liste">
			<?php foreach ( $reglages['options'] as $valeur => $libelle ) : ?>
				<label class="choix-boutons__choix">
					<input type="radio" name="<?php echo esc_attr( $reglages['nom'] ); ?>" value="<?php echo esc_attr( (string) $valeur ); ?>"<?php checked( (string) $reglages['valeur'], (string) $valeur ); ?>>
					<span class="bouton bouton--secondaire"><?php echo esc_html( $libelle ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<?php
}

function cdje38_page_a_un_titre_principal( string $contenu ): bool {
	return cdje38_blocs_contiennent_titre_principal( parse_blocks( $contenu ) );
}

function cdje38_separer_haut_de_page( string $contenu ): array {
	$blocs = array_values(
		array_filter(
			parse_blocks( $contenu ),
			function ( array $bloc ): bool {
				return null !== $bloc['blockName'];
			}
		)
	);
	if ( ! $blocs || 'core/heading' !== $blocs[0]['blockName'] || 1 !== (int) ( $blocs[0]['attrs']['level'] ?? 2 ) ) {
		return array( '', $contenu );
	}
	$haut = array( array_shift( $blocs ) );
	while ( $blocs && 'core/paragraph' === $blocs[0]['blockName'] ) {
		$haut[] = array_shift( $blocs );
	}
	return array( apply_filters( 'the_content', serialize_blocks( $haut ) ), serialize_blocks( $blocs ) );
}

function cdje38_blocs_contiennent_titre_principal( array $blocs ): bool {
	foreach ( $blocs as $bloc ) {
		if ( 'core/heading' === $bloc['blockName'] && 1 === (int) ( $bloc['attrs']['level'] ?? 2 ) ) {
			return true;
		}
		if ( ! empty( $bloc['innerBlocks'] ) && cdje38_blocs_contiennent_titre_principal( $bloc['innerBlocks'] ) ) {
			return true;
		}
	}
	return false;
}

function cdje38_affiche_agrandissable( int $id_image, string $taille, string $classe, string $titre, array $attributs_image = array() ): void {
	if ( ! $id_image || ! wp_attachment_is_image( $id_image ) ) {
		return;
	}
	$adresse = wp_get_attachment_image_url( $id_image, 'full' );
	if ( ! $adresse || ! wp_http_validate_url( $adresse ) ) {
		return;
	}
	$attributs_image = wp_parse_args(
		$attributs_image,
		array(
			'alt'     => sprintf( __( 'Agrandir l’affiche : %s', 'cdje38' ), $titre ),
			'loading' => 'lazy',
		)
	);
	?>
	<a class="<?php echo esc_attr( $classe ); ?>" href="<?php echo esc_url( $adresse ); ?>" data-agrandir-affiche>
		<?php echo wp_get_attachment_image( $id_image, $taille, false, $attributs_image ); ?>
	</a>
	<?php
}
