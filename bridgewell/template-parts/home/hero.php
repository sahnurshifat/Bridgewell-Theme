<?php
/**
 * Homepage hero.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bw = bw_contact();
?>
<section class="hero">
	<div class="container hero__grid">
		<div class="hero__copy">
			<h1 class="hero__title">Websites that work as hard as you do.</h1>
			<p class="hero__lead">We design and build websites, brands and online growth for businesses around the world. Plain English, fair prices, work that holds up.</p>
			<div class="hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>">Get a free quote <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<a class="btn btn--text" href="<?php echo esc_url( bw_url( 'services' ) ); ?>">See our services</a>
			</div>
			<p class="hero__alt">Prefer to talk? <a href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>">Message us on WhatsApp</a></p>
		</div>

		<div class="hero__art">
			<video class="hero__video" autoplay muted loop playsinline preload="metadata" width="1000" height="562" poster="<?php echo esc_url( BW_URI . '/assets/img/hero-poster.webp' ); ?>" aria-hidden="true" tabindex="-1">
				<source src="<?php echo esc_url( BW_URI . '/assets/img/hero.webm' ); ?>" type="video/webm">
				<source src="<?php echo esc_url( BW_URI . '/assets/img/hero.mp4' ); ?>" type="video/mp4">
			</video>
		</div>
	</div>
</section>
