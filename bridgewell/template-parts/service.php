<?php
/**
 * One service page, picked by the page slug.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// get_template_part() runs in its own scope, so work out the service here.
$bw_slug = get_post_field( 'post_name', get_queried_object_id() );
$svc     = bw_service_content( $bw_slug );
$meta    = null;
foreach ( bw_services() as $bw_s ) {
	if ( $bw_s['slug'] === $bw_slug ) {
		$meta = $bw_s;
	}
}
if ( ! $svc || ! $meta ) {
	return;
}
?>
<article class="svc">
	<header class="svc-hero">
		<div class="container svc-hero__grid">
			<div>
				<p class="svc-hero__name"><?php echo esc_html( $meta['title'] ); ?></p>
				<h1><?php echo esc_html( $svc['headline'] ); ?></h1>
				<p class="svc-hero__intro"><?php echo esc_html( $svc['intro'] ); ?></p>
				<div class="hero__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( add_query_arg( 'service', $meta['slug'], bw_url( 'get-a-quote' ) ) ); ?>">Get a free quote <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<a class="btn btn--text" href="<?php echo esc_url( bw_contact()['whatsapp_url'] ); ?>">Ask on WhatsApp</a>
				</div>
			</div>
			<div class="svc-art" aria-hidden="false"><?php echo bw_service_art( $meta['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</header>

	<div class="svc-price">
		<div class="container svc-price__row">
			<span class="svc-price__icon"><?php echo bw_service_icon( $meta['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<p class="svc-price__num"><span>Starting from</span> <?php echo esc_html( $svc['price'] ); ?><small><?php echo esc_html( $svc['unit'] ); ?></small></p>
			<p class="svc-price__note"><?php echo esc_html( $svc['price_note'] ); ?> Prices are in US dollars. We accept Wise, Payoneer and PayPal.</p>
		</div>
	</div>

	<section class="section">
		<div class="container svc-split">
			<h2>What you get</h2>
			<ul class="ticks">
				<?php foreach ( $svc['gets'] as $item ) : ?>
					<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section section--tint">
		<div class="container svc-split">
			<h2>How it works</h2>
			<ol class="svc-steps">
				<?php foreach ( $svc['steps'] as $i => $step ) : ?>
					<li><span class="svc-steps__n"><?php echo (int) ( $i + 1 ); ?></span><div><h3><?php echo esc_html( $step[0] ); ?></h3><p><?php echo esc_html( $step[1] ); ?></p></div></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="section">
		<div class="container svc-split">
			<h2>Common questions</h2>
			<div class="faq">
				<?php foreach ( $svc['faqs'] as $faq ) : ?>
					<details><summary><?php echo esc_html( $faq[0] ); ?></summary><p><?php echo esc_html( $faq[1] ); ?></p></details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/home/cta' ); ?>
</article>
