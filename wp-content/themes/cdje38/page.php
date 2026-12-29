<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	list( $haut_de_page, $suite_de_page ) = cdje38_separer_haut_de_page( get_the_content() );
	if ( $haut_de_page ) {
		cdje38_semi_hero( '', '', $haut_de_page, wp_get_post_parent_id() );
	} elseif ( ! cdje38_page_a_un_titre_principal( $suite_de_page ) ) {
		cdje38_semi_hero( get_the_title(), '', '', wp_get_post_parent_id() );
	}
	?>
	<div class="contenu-page">
		<?php echo apply_filters( 'the_content', $suite_de_page ); // phpcs:ignore WordPress.Security.EscapeOutput -- contenu de la page rendu par WordPress. ?>
	</div>
	<?php
endwhile;

get_footer();
