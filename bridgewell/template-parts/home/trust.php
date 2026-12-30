<?php
/**
 * Invitation to review us on Trustpilot. No rating is shown until there are real reviews.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tp = bw_trustpilot();
if ( ! $tp ) {
	return;
}
?>
<section class="trust" aria-label="Reviews">
	<div class="container">
		<div class="trust__card">
			<div class="trust__copy">
				<h2 class="trust__title">Loved working with us?</h2>
				<p class="trust__sub">Share your experience on Trustpilot.</p>
			</div>
			<a class="trust__brand" href="<?php echo esc_url( $tp['profile'] ); ?>" target="_blank" rel="noopener" aria-label="Bridgewell Digital on Trustpilot">
				<?php echo bw_trustpilot_star( 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="trust__word">Trustpilot</span>
			</a>
			<span class="trust__rule" aria-hidden="true"></span>
			<a class="btn btn--primary trust__btn" href="<?php echo esc_url( $tp['evaluate'] ); ?>" target="_blank" rel="noopener">Leave us a review</a>
		</div>
	</div>
</section>
