<?php
/**
 * Gabarit de secours. Les gabarits dédiés (front-page, archive-cdje_evenement,
 * single-cdje_club...) sont listés dans docs/architecture.md.
 *
 * @package CDJE38
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section">
	<div class="conteneur">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<?php if ( is_singular() ) : ?>
						<h1><?php the_title(); ?></h1>
						<?php the_content(); ?>
					<?php else : ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>

			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<h1><?php esc_html_e( 'Aucun contenu pour le moment', 'cdje38' ); ?></h1>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
