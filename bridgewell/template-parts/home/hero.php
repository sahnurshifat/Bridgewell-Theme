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
			<p class="eyebrow">Digital agency &middot; Dhaka, Bangladesh</p>
			<h1 class="hero__title">Websites that work <span class="scribble">as hard</span> as you do.</h1>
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
			<p class="hero__note" aria-hidden="true">
				<svg width="34" height="34" viewBox="0 0 34 34" fill="none" focusable="false"><path d="M30 28 C 18 30, 6 22, 5 6 M3 14 L5 5 L12 10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				<span>made with care in Dhaka</span>
			</p>
		</div>
	</div>

	<div class="container">
		<ul class="trust">
			<li><?php echo bw_icon( 'pin', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span>Based in Dhaka, Bangladesh</span></li>
			<li><?php echo bw_icon( 'globe', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span>Open to clients worldwide</span></li>
			<li><?php echo bw_icon( 'chat', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span>Plain English, no jargon</span></li>
		</ul>
	</div>
</section>
