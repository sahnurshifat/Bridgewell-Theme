<?php
/**
 * Default page template (used until each page gets its own template).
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
				<h1><?php the_title(); ?></h1>
			</div>
		</header>
		<div class="container container--narrow prose">
			<?php the_content(); ?>
		</div>
	</article>
<?php endwhile; ?>
<?php
get_footer();
