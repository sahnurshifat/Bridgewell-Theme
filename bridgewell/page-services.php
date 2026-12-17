<?php
/**
 * Services overview (page slug "services").
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="ov">
	<div class="container">
		<h1 class="ov__title">Six ways we can help.</h1>
		<p class="ov__lead">Pick one, or combine them. Every project starts with a free chat about what you actually need.</p>
		<ul class="ov__list">
			<?php foreach ( bw_services() as $s ) : $c = bw_service_content( $s['slug'] ); ?>
				<li>
					<a class="ov__row" href="<?php echo esc_url( bw_url( 'services/' . $s['slug'] ) ); ?>">
						<span class="ov__icon"><?php echo bw_service_icon( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="ov__text"><strong><?php echo esc_html( $s['title'] ); ?></strong><span><?php echo esc_html( $s['desc'] ); ?></span></span>
						<span class="ov__price">from <?php echo esc_html( $c['price'] . $c['unit'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/cta' );
get_footer();
