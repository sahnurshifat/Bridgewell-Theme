<?php
/**
 * Pricing page (page slug "pricing"). Prices live in inc/service-content.php.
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
		<h1 class="ov__title">Clear prices, no surprises.</h1>
		<p class="ov__lead">These are starting prices in US dollars. After a free chat we send a fixed quote for your exact project, and nothing starts until you agree. We accept Wise, Payoneer and PayPal.</p>
		<ul class="ov__list">
			<?php foreach ( bw_services() as $s ) : $c = bw_service_content( $s['slug'] ); ?>
				<li>
					<a class="ov__row" href="<?php echo esc_url( bw_url( 'services/' . $s['slug'] ) ); ?>">
						<span class="ov__icon"><?php echo bw_service_icon( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="ov__text"><strong><?php echo esc_html( $s['title'] ); ?></strong><span><?php echo esc_html( $c['price_note'] ); ?></span></span>
						<span class="ov__price">from <?php echo esc_html( $c['price'] . $c['unit'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="ov__foot">Not sure what you need? <a href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>">Tell us about your project</a> and we will suggest the simplest option.</p>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/cta' );
get_footer();
