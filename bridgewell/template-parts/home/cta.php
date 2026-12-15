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
		<div class="cta__copy">
			<h2>Have a project in mind?</h2>
			<p>Tell us what you need. We'll come back with a clear plan and a fair price.</p>
		</div>
		<div class="cta__actions">
			<a class="btn btn--white" href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>">Get a free quote <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<a class="btn btn--outline-light" href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>">Chat on WhatsApp</a>
		</div>
	</div>
</section>
