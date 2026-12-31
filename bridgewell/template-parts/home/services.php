<?php
/**
 * Homepage services: a colourful accordion. The open panel plays that service's little animation.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section" id="services">
	<div class="container">
		<div class="section__head">
			<h2>Six ways we can help your business grow.</h2>
			<p class="section__lead">Pick one, or combine them. Every project starts with a free chat about what you actually need.</p>
		</div>

		<div class="acc" data-acc>
			<?php foreach ( bw_services() as $i => $service ) : ?>
				<div class="acc__item acc__item--<?php echo (int) ( $i + 1 ); ?><?php echo 0 === $i ? ' is-open' : ''; ?>">
					<h3 class="acc__head">
						<button type="button" class="acc__btn" aria-label="<?php echo esc_attr( $service['title'] ); ?>" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="acc-<?php echo (int) $i; ?>">
							<span class="acc__icon"><?php echo bw_service_icon( $service['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="acc__title"><?php echo esc_html( $service['title'] ); ?></span>
						</button>
					</h3>
					<div class="acc__body" id="acc-<?php echo (int) $i; ?>">
						<div class="acc__inner">
							<p class="acc__big"><?php echo esc_html( $service['title'] ); ?></p>
							<p class="acc__text"><?php echo esc_html( $service['desc'] ); ?></p>
							<a class="btn btn--white btn--sm" href="<?php echo esc_url( bw_url( 'services/' . $service['slug'] ) ); ?>">See details <?php echo bw_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						</div>
						<div class="acc__art" aria-hidden="true"><div class="svc-art"><?php echo bw_service_art( $service['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
