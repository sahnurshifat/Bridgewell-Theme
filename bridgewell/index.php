<?php
/**
 * Blog index, categories and search results.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="pg-head">
	<div class="container">
		<h1><?php echo is_home() ? esc_html__( 'Notes from the studio.', 'bridgewell' ) : esc_html( get_the_archive_title() ); ?></h1>
		<?php if ( is_home() ) : ?>
			<p>Plain-English guides on websites, design and getting found online.</p>
		<?php endif; ?>
	</div>
</header>

<section class="section">
	<div class="container">
	<div class="posts">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<a <?php post_class( 'posts__item' ); ?> href="<?php the_permalink(); ?>">
					<span class="posts__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<span><?php echo esc_html( bw_reading_time() ); ?> min read</span>
					</span>
					<span class="posts__body">
						<h2><?php the_title(); ?></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
						<span class="posts__more">Read the guide <?php echo bw_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</span>
					<?php if ( has_post_thumbnail() ) : ?>
						<span class="posts__thumb"><?php the_post_thumbnail( 'bw-card' ); ?></span>
					<?php endif; ?>
				</a>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing here yet. Check back soon.', 'bridgewell' ); ?></p>
		<?php endif; ?>
	</div>
	</div>
</section>
<?php
get_footer();
