<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

function cdje38_bibliotheque( array $groupes, string $attributs_section ): void {
	$total = array_sum(
		array_map(
			function ( array $groupe ): int {
				return count( $groupe['documents'] );
			},
			$groupes
		)
	);
	?>
	<section <?php echo $attributs_section; // phpcs:ignore WordPress.Security.EscapeOutput -- échappé par WordPress. ?> data-bibliotheque>
		<?php cdje38_pixels_cotes(); ?>
		<div class="bibliotheque__grille conteneur">
			<?php if ( count( $groupes ) > 1 ) : ?>
				<div class="bibliotheque__menu" hidden>
					<?php
					$options = array( '' => sprintf( '%s (%s)', __( 'Tous les documents', 'cdje38' ), number_format_i18n( $total ) ) );
					foreach ( $groupes as $groupe ) {
						$options[ $groupe['slug'] ] = sprintf( '%s (%s)', $groupe['nom'], number_format_i18n( count( $groupe['documents'] ) ) );
					}
					cdje38_menu_deroulant(
						array(
							'id'      => wp_unique_id( 'dossier-documents-' ),
							'nom'     => 'dossier',
							'libelle' => __( 'Documents', 'cdje38' ),
							'options' => $options,
						)
					);
					?>
				</div>
			<?php endif; ?>
			<div class="bibliotheque__groupes" aria-live="polite">
				<?php foreach ( $groupes as $groupe ) : ?>
					<section class="bibliotheque__groupe" id="<?php echo esc_attr( 'documents-' . $groupe['slug'] ); ?>" data-groupe="<?php echo esc_attr( $groupe['slug'] ); ?>">
						<div class="bibliotheque__entete">
							<h2 class="bibliotheque__nom"><?php echo esc_html( $groupe['nom'] ); ?></h2>
							<?php if ( $groupe['description'] ) : ?>
								<p class="bibliotheque__presentation"><?php echo esc_html( $groupe['description'] ); ?></p>
							<?php endif; ?>
						</div>
						<ul class="bibliotheque__liste">
							<?php foreach ( $groupe['documents'] as $document ) : ?>
								<li>
									<a class="bibliotheque__document" href="<?php echo esc_url( $document['url'] ); ?>" target="_blank" rel="noopener">
										<span class="bibliotheque__fichier" aria-hidden="true"><?php echo esc_html( $document['format'] ); ?></span>
										<span class="bibliotheque__infos">
											<span class="bibliotheque__titre"><?php echo esc_html( $document['titre'] ); ?></span>
											<?php if ( $document['description'] ) : ?>
												<span class="bibliotheque__description"><?php echo esc_html( $document['description'] ); ?></span>
											<?php endif; ?>
										</span>
										<span class="bibliotheque__details"><?php echo esc_html( cdje38_details_document( $document ) ); ?></span>
										<span class="bibliotheque__action"><?php cdje38_icone( 'telecharger' ); ?><span class="screen-reader-text"><?php esc_html_e( '(s’ouvre dans un nouvel onglet)', 'cdje38' ); ?></span></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

function cdje38_details_document( array $document ): string {
	$details = array_filter( array( $document['format'] ) );
	if ( $document['pages'] ) {
		/* translators: %s : nombre de pages. */
		$details[] = sprintf( _n( '%s page', '%s pages', $document['pages'], 'cdje38' ), number_format_i18n( $document['pages'] ) );
	}
	if ( $document['taille'] ) {
		$details[] = size_format( $document['taille'], $document['taille'] < MB_IN_BYTES ? 0 : 1 );
	}
	return implode( ', ', $details );
}
