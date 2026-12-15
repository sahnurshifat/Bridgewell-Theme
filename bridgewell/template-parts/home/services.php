<?php
/**
 * Homepage services grid.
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
			<p class="eyebrow">What we do</p>
			<h2>Six ways we can help your business grow.</h2>
			<p class="section__lead">Pick one, or combine them. Every project starts with a free chat about what you actually need.</p>
		</div>

		<div class="cards">
			<?php foreach ( bw_services() as $service ) : ?>
				<a class="card" href="<?php echo esc_url( bw_url( 'services/' . $service['slug'] ) ); ?>">
					<span class="card__icon"><?php echo bw_service_icon( $service['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="card__title"><?php echo esc_html( $service['title'] ); ?></h3>
					<p class="card__text"><?php echo esc_html( $service['desc'] ); ?></p>
					<span class="card__more">Learn more <?php echo bw_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
