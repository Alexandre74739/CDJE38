<?php
/**
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="contenu-accueil">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
