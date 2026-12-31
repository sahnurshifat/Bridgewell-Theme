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
	<span class="hero__blob hero__blob--a" aria-hidden="true"></span><span class="hero__blob hero__blob--b" aria-hidden="true"></span>
	<div class="container hero__grid">
		<div class="hero__copy">
			<?php
			$title = 'Websites that work as hard as you do.';
			$words = explode( ' ', $title );
			?>
			<h1 class="hero__title" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php foreach ( $words as $i => $w ) : ?>
					<span class="w<?php echo $i >= count( $words ) - 2 ? ' w--blue' : ''; ?>" aria-hidden="true"><span class="w__in" style="--i:<?php echo (int) $i; ?>"><?php echo esc_html( $w ); ?></span></span>
				<?php endforeach; ?>
			</h1>
			<p class="hero__lead">We design and build websites, brands and online growth for businesses around the world. Plain English, fair prices, work that holds up.</p>
			<div class="hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>">Get a free quote <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<a class="btn btn--text" href="<?php echo esc_url( bw_url( 'services' ) ); ?>">See our services</a>
			</div>
			<p class="hero__alt">Prefer to talk? <a href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>">Message us on WhatsApp</a></p>
		</div>

		<div class="hero__art">
			<video class="hero__video" data-vplay autoplay muted loop playsinline preload="metadata" width="720" height="404" poster="<?php echo esc_url( BW_URI . '/assets/img/hero-poster.webp' ); ?>" aria-hidden="true" tabindex="-1">
				<source src="<?php echo esc_url( BW_URI . '/assets/img/hero.webm' ); ?>" type="video/webm">
				<source src="<?php echo esc_url( BW_URI . '/assets/img/hero.mp4' ); ?>" type="video/mp4">
			</video>
		</div>
	</div>
</section>
