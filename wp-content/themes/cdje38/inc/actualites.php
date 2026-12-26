<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_etiquette_actualite( WP_Post $publication ): string {
	foreach ( get_the_category( $publication->ID ) as $categorie ) {
		if ( 'non-classe' !== $categorie->slug && 'uncategorized' !== $categorie->slug ) {
			return $categorie->name;
		}
	}
	return __( 'Actualité', 'cdje38' );
}

function cdje38_infos_actualite( WP_Post $publication ): array {
	return array(
		'titre'     => get_the_title( $publication ),
		'lien'      => get_permalink( $publication ),
		'date'      => get_the_date( 'j F Y', $publication ),
		'date_iso'  => get_the_date( 'c', $publication ),
		'etiquette' => cdje38_etiquette_actualite( $publication ),
		'resume'    => wp_trim_words( get_the_excerpt( $publication ), 26, '…' ),
		'image'     => (int) get_post_thumbnail_id( $publication ),
	);
}

function cdje38_visuel_actualite( array $infos, string $taille ): void {
	if ( $infos['image'] ) {
		echo '<figure class="actualite__visuel" aria-hidden="true">';
		echo wp_get_attachment_image( $infos['image'], $taille, false, array( 'alt' => '', 'loading' => 'lazy' ) );
		echo '</figure>';
		return;
	}
	echo '<figure class="actualite__visuel actualite__visuel--vide" aria-hidden="true">';
	cdje38_filigrane( 'actualite__filigrane' );
	echo '</figure>';
}

function cdje38_liste_actualites( array $publications ): void {
	if ( ! $publications ) {
		echo '<p class="actualites__vide">' . esc_html__( 'Aucune actualité pour le moment. Les annonces de tournois et les résultats des clubs apparaîtront ici dès leur publication.', 'cdje38' ) . '</p>';
		return;
	}
	$une   = array_shift( $publications );
	$suite = $publications;
	?>
	<div class="actualites__liste">
		<?php cdje38_carte_actualite( $une, true ); ?>
		<?php if ( $suite ) : ?>
			<div class="actualites__suite">
				<?php foreach ( $suite as $publication ) : ?>
					<?php cdje38_carte_actualite( $publication, false ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

function cdje38_carte_actualite( WP_Post $publication, bool $est_une ): void {
	$infos = cdje38_infos_actualite( $publication );
	$id    = 'actualite-' . $publication->ID;
	?>
	<article class="actualite<?php echo $est_une ? ' actualite--une' : ''; ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>" data-apparition-element>
		<?php cdje38_visuel_actualite( $infos, $est_une ? 'large' : 'medium' ); ?>
		<div class="actualite__corps">
			<p class="actualite__surligne">
				<span class="actualite__etiquette"><?php echo esc_html( $infos['etiquette'] ); ?></span>
				<time class="actualite__date" datetime="<?php echo esc_attr( $infos['date_iso'] ); ?>"><?php echo esc_html( $infos['date'] ); ?></time>
			</p>
			<h3 class="actualite__titre" id="<?php echo esc_attr( $id ); ?>">
				<a class="actualite__lien" href="<?php echo esc_url( $infos['lien'] ); ?>"><?php echo esc_html( $infos['titre'] ); ?></a>
			</h3>
			<?php if ( $infos['resume'] ) : ?>
				<p class="actualite__resume"><?php echo esc_html( $infos['resume'] ); ?></p>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

function cdje38_contenu_entete_actualites( array $filtres ): string {
	$page = null;
	if ( 'rubrique' === $filtres['nature'] && function_exists( 'cdje38_core_rubriques_actualites' ) ) {
		$page = cdje38_core_rubriques_actualites()[ $filtres['filtre'] ] ?? null;
	}
	if ( ! $page && function_exists( 'cdje38_core_page_actualites' ) ) {
		$page = cdje38_core_page_actualites();
	}
	if ( ! $page || ! cdje38_page_a_un_titre_principal( $page->post_content ) ) {
		return '';
	}
	$titre_type = 'type' === $filtres['nature'] ? cdje38_titre_type( $filtres['filtre'] ) : '';
	$html       = '';
	foreach ( parse_blocks( $page->post_content ) as $bloc ) {
		if ( $titre_type && 'core/heading' === $bloc['blockName'] && 1 === (int) ( $bloc['attrs']['level'] ?? 2 ) ) {
			$html .= '<h1 class="wp-block-heading">' . esc_html( $titre_type ) . '</h1>';
			continue;
		}
		$html .= render_block( $bloc );
	}
	return $html;
}

function cdje38_titre_filtre_actualites( array $filtres ): string {
	if ( 'type' === $filtres['nature'] ) {
		return cdje38_titre_type( $filtres['filtre'] );
	}
	if ( 'rubrique' === $filtres['nature'] && function_exists( 'cdje38_core_rubriques_actualites' ) ) {
		$page = cdje38_core_rubriques_actualites()[ $filtres['filtre'] ] ?? null;
		return $page ? get_the_title( $page ) : '';
	}
	return '';
}

add_filter(
	'document_title_parts',
	function ( array $parties ): array {
		if ( ! is_home() || ! function_exists( 'cdje38_core_filtres_actualites' ) ) {
			return $parties;
		}
		$filtres = cdje38_core_filtres_actualites();
		$titre   = cdje38_titre_filtre_actualites( $filtres );
		if ( $titre ) {
			$parties['title'] = $titre;
		}
		if ( 'toutes' !== $filtres['saison'] ) {
			$parties['title'] .= sprintf( __( ', saison %s', 'cdje38' ), $filtres['saison'] );
		}
		return $parties;
	}
);

function cdje38_carte_publication( WP_Post $publication, string $niveau_titre = 'h3' ): void {
	if ( 'cdje_evenement' === $publication->post_type ) {
		cdje38_carte_evenement( $publication, $niveau_titre );
		return;
	}
	cdje38_carte_article( $publication, $niveau_titre );
}
function cdje38_carte_article( WP_Post $publication, string $niveau_titre = 'h3' ): void {
	$infos        = cdje38_infos_actualite( $publication );
	$id           = 'article-' . $publication->ID;
	$niveau_titre = in_array( $niveau_titre, array( 'h2', 'h3', 'h4' ), true ) ? $niveau_titre : 'h3';
	?>
	<article class="carte-evenement carte-evenement--article" aria-labelledby="<?php echo esc_attr( $id ); ?>">
		<?php cdje38_case_date( array( 'debut' => (int) get_post_timestamp( $publication ) ), 'carte-evenement__date' ); ?>
		<div class="carte-evenement__corps">
			<p class="carte-evenement__surligne">
				<span><?php echo esc_html( $infos['etiquette'] ); ?></span>
			</p>
			<<?php echo esc_html( $niveau_titre ); ?> class="carte-evenement__titre" id="<?php echo esc_attr( $id ); ?>">
				<a class="carte-evenement__lien" href="<?php echo esc_url( $infos['lien'] ); ?>"><?php echo esc_html( $infos['titre'] ); ?></a>
			</<?php echo esc_html( $niveau_titre ); ?>>
			<?php if ( $infos['resume'] ) : ?>
				<p class="carte-evenement__resume"><?php echo esc_html( $infos['resume'] ); ?></p>
			<?php endif; ?>
		</div>
		<div class="carte-evenement__actions">
			<span class="carte-evenement__detail" aria-hidden="true"><?php esc_html_e( 'Lire l’article', 'cdje38' ); ?></span>
		</div>
		<?php if ( $infos['image'] ) : ?>
			<figure class="carte-evenement__affiche carte-evenement__affiche--photo" aria-hidden="true">
				<?php echo wp_get_attachment_image( $infos['image'], 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
			</figure>
		<?php endif; ?>
	</article>
	<?php
}
