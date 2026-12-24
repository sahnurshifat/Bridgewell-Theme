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
$founder = bw_founder();
?>
<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class( 'page-wrap' ); ?>>
		<header class="pg-head post-head">
			<div class="container container--narrow">
				<p class="post-head__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span><?php echo esc_html( bw_reading_time() ); ?> min read</span>
				</p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="post-head__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<p class="post-head__by">By <?php echo esc_html( $founder['name'] ); ?>, <?php echo esc_html( $founder['title'] ); ?></p>
			</div>
		</header>

		<div class="container container--narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="post-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="prose">
				<?php the_content(); ?>
			</div>

			<aside class="post-cta">
				<h2>Want this done for your business?</h2>
				<p>Tell us what you need. We reply with a clear plan and a price before anything starts.</p>
				<a class="btn btn--primary" href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>">Get a free quote</a>
			</aside>
		</div>

		<?php
		$more = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 2,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $more->have_posts() ) :
			?>
			<section class="section section--tint post-more">
				<div class="container container--narrow">
					<h2>Keep reading</h2>
					<div class="posts">
						<?php while ( $more->have_posts() ) : $more->the_post(); ?>
							<a class="posts__item" href="<?php the_permalink(); ?>">
								<span class="posts__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
								<span class="posts__body"><h3><?php the_title(); ?></h3></span>
							</a>
						<?php endwhile; ?>
					</div>
				</div>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
		<script type="application/ld+json"><?php
		echo wp_json_encode( // phpcs:ignore WordPress.Security.EscapeOutput
			array(
				'@context'      => 'https://schema.org',
				'@type'         => 'Article',
				'headline'      => get_the_title(),
				'datePublished' => get_the_date( 'c' ),
				'dateModified'  => get_the_modified_date( 'c' ),
				'author'        => array( '@type' => 'Person', 'name' => $founder['name'] ),
				'publisher'     => array( '@type' => 'Organization', 'name' => 'Bridgewell Digital' ),
				'mainEntityOfPage' => get_permalink(),
			)
		);
		?></script>
	</article>
<?php endwhile; ?>
<?php
get_footer();
