<?php
/**
 * Homepage closing call to action.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bw = bw_contact();
?>
<section class="cta">
	<div class="container cta__inner">
		<svg class="cta__star" viewBox="0 0 40 40" width="46" height="46" aria-hidden="true"><path d="M20 2c1.2 9.5 8.5 16.8 18 18-9.5 1.2-16.8 8.5-18 18-1.2-9.5-8.5-16.8-18-18C11.500 18.800 18.800 11.500 20 2z" fill="#fff"/></svg>
		<div class="cta__copy">
			<h2>Have a project in mind?</h2>
			<p>Tell us what you need. We&rsquo;ll come back with a clear plan and a fair price.</p>
		</div>
		<div class="cta__actions">
			<a class="btn btn--white" href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>">Get a free quote <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<a class="btn btn--outline-light" href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>"><?php echo bw_social_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> Chat on WhatsApp</a>
		</div>
	</div>
</section>
