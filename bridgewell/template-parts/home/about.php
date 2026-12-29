<?php
/**
 * Homepage about + closing line.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about_text = get_theme_mod( 'bw_about_text', bw_default_about_text() );
$founder    = bw_founder();
$first      = strtok( $founder['name'], ' ' );
?>
<section class="section" id="about">
	<div class="container hab">
		<figure class="hab__photo">
			<?php echo bw_founder_photo( 'hab__img' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<figcaption class="hab__sign" aria-hidden="true"><?php echo esc_html( $first ); ?></figcaption>
		</figure>

		<div class="hab__copy">
			<h2>A Dhaka studio that talks to you like a person.</h2>
			<p><?php echo esc_html( $about_text ); ?></p>
			<p class="about__sign"><span class="about__name"><?php echo esc_html( $founder['name'] ); ?></span> <span class="about__role">&middot; <?php echo esc_html( $founder['title'] ); ?>, Bridgewell Digital</span></p>
			<p><a class="link-arrow" href="<?php echo esc_url( bw_url( 'about' ) ); ?>">More about us <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
		</div>

		<div class="lets" data-lets>
			<svg class="lets__star" viewBox="0 0 40 40" width="34" height="34" aria-hidden="true"><path d="M20 2c1.2 9.5 8.5 16.8 18 18-9.5 1.2-16.8 8.5-18 18-1.2-9.5-8.5-16.8-18-18C11.500 18.800 18.800 11.500 20 2z" fill="#1d5cff"/></svg>
			<p class="lets__text">Let&rsquo;s build something <span class="lets__em">great together.</span></p>
			<svg class="lets__bridge" viewBox="0 0 320 70" preserveAspectRatio="none" aria-hidden="true">
				<defs><linearGradient id="lb" x1="0" x2="1"><stop offset="0" stop-color="#1d5cff"/><stop offset="1" stop-color="#00d2ff"/></linearGradient></defs>
				<path class="lets__arc" d="M8 62 C 70 -6, 250 -6, 312 62" fill="none" stroke="url(#lb)" stroke-width="5" stroke-linecap="round"/>
				<circle class="lets__pt" cx="8" cy="62" r="6" fill="#1d5cff"/>
				<circle class="lets__pt lets__pt--r" cx="312" cy="62" r="6" fill="#00d2ff"/>
			</svg>
		</div>
	</div>
</section>
