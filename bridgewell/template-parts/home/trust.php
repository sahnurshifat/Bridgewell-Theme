<?php
/**
 * A small, honest invitation to review us on Trustpilot. No rating is shown until there are real reviews.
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
	<div class="container trust__inner">
		<p class="trust__note">Worked with us? Tell the next business how it really went.</p>
		<svg class="trust__arrow" viewBox="0 0 120 50" aria-hidden="true"><path d="M4 8 C 40 -4, 82 6, 100 36" fill="none" stroke="#1d5cff" stroke-width="2.5" stroke-linecap="round"/><path d="M88 34 L101 38 L103 24" fill="none" stroke="#1d5cff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
		<a class="trust__btn" href="<?php echo esc_url( $tp['evaluate'] ); ?>" target="_blank" rel="noopener"><?php echo bw_trustpilot_star( 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> Write a review on Trustpilot</a>
	</div>
</section>
