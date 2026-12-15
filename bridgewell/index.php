<?php
/**
 * Fallback template: blog index, categories and search results.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="page-head">
	<div class="container container--narrow">
		<h1><?php echo is_home() ? esc_html__( 'Blog', 'bridgewell' ) : esc_html( get_the_archive_title() ); ?></h1>
	</div>
</header>

<div class="container section section--tight">
	<?php if ( have_posts() ) : ?>
		<div class="cards">
			<?php while ( have_posts() ) : the_post(); ?>
				<a <?php post_class( 'card' ); ?> href="<?php the_permalink(); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<span class="card__thumb"><?php the_post_thumbnail( 'bw-card' ); ?></span>
					<?php endif; ?>
					<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
					<h2 class="card__title"><?php the_title(); ?></h2>
					<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
					<span class="card__more">Read more <?php echo bw_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</a>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here yet. Check back soon.', 'bridgewell' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
