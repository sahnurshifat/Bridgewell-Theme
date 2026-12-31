<?php
/**
 * Big type band: the headline letters play the hero video.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="band" aria-labelledby="band-title">
	<div class="ribbon" aria-hidden="true"><div class="ribbon__move" data-parallax><img class="ribbon__img" src="<?php echo esc_url( BW_URI . '/assets/img/ribbon.webp' ); ?>" alt="" width="1100" height="901" loading="lazy" decoding="async"></div></div>
	<div class="container band__grid">
		<div class="vtext">
			<video class="vtext__video" data-vplay muted loop playsinline preload="none" aria-hidden="true" tabindex="-1">
				<source src="<?php echo esc_url( BW_URI . '/assets/img/hero.webm' ); ?>" type="video/webm">
				<source src="<?php echo esc_url( BW_URI . '/assets/img/hero.mp4' ); ?>" type="video/mp4">
			</video>
			<h2 class="vtext__text" id="band-title">Built by hand, not by template.</h2>
		</div>
		<div class="band__side">
			<p class="band__sub">Every site we make starts from a blank page and your business, never from a pre-made layout.</p>
			<a class="link-arrow" href="<?php echo esc_url( bw_url( 'about' ) ); ?>">How we work <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>
</section>
<section class="tools" aria-label="Tools we build with">
	<p class="tools__label">The tools we build with</p>
	<div class="tools__track">
		<?php for ( $dup = 0; $dup < 2; $dup++ ) : ?>
			<ul class="tools__list"<?php echo $dup ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( bw_tools() as $tool ) : ?>
					<li class="tool" style="--c:<?php echo esc_attr( $tool['color'] ); ?>">
						<?php if ( ! empty( $tool['path'] ) ) : ?>
							<svg class="tool__logo" viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path fill="currentColor" d="<?php echo esc_attr( $tool['path'] ); ?>"/></svg>
						<?php else : ?>
							<span class="tool__badge" aria-hidden="true"><?php echo esc_html( $tool['badge'] ); ?></span>
						<?php endif; ?>
						<span class="tool__name"><?php echo esc_html( $tool['name'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</section>
