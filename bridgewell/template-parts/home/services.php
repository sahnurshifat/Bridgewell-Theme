<?php
/**
 * Homepage services: an accordion where one service opens at a time.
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
				<div class="acc__item<?php echo 0 === $i ? ' is-open' : ''; ?>">
					<h3 class="acc__head">
						<button type="button" class="acc__btn" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="acc-<?php echo (int) $i; ?>">
							<span class="acc__icon"><?php echo bw_service_icon( $service['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="acc__title"><?php echo esc_html( $service['title'] ); ?></span>
						</button>
					</h3>
					<div class="acc__body" id="acc-<?php echo (int) $i; ?>">
						<div class="acc__inner">
							<p class="acc__big"><?php echo esc_html( $service['title'] ); ?></p>
							<p class="acc__text"><?php echo esc_html( $service['desc'] ); ?></p>
							<a class="btn btn--primary btn--sm" href="<?php echo esc_url( bw_url( 'services/' . $service['slug'] ) ); ?>">See details <?php echo bw_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
