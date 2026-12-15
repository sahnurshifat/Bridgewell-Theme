<?php
/**
 * Single blog post.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class( 'page-wrap' ); ?>>
		<header class="page-head">
			<div class="container container--narrow">
				<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
				<h1><?php the_title(); ?></h1>
			</div>
		</header>

		<div class="container container--narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="post-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="prose">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
<?php endwhile; ?>
<?php
get_footer();
