<?php
/**
 * Thank you page (page slug "thank-you"). Not indexed.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$bw = bw_contact();
?>
<section class="quote thanks">
	<div class="container">
		<h1>Thank you. We have it.</h1>
		<p class="quote__lead">Your message reached us. We read every one ourselves and will reply by email or WhatsApp, usually within one working day.</p>
		<p>In a hurry? <a href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>">Message us on WhatsApp</a>.</p>
		<div class="hero__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( bw_url( 'portfolio' ) ); ?>">See what we have built</a>
			<a class="btn btn--text" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the homepage</a>
		</div>
	</div>
</section>
<?php
get_footer();
