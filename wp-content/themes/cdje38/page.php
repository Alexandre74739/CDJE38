<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! cdje38_page_a_un_titre_principal( get_the_content() ) ) {
		cdje38_semi_hero( get_the_title(), '' );
	}
	?>
	<div class="contenu-page">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
