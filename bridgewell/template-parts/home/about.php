<?php
/**
 * Homepage About teaser. Text and photo come from Appearance > Customize > Business details.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about_text  = get_theme_mod( 'bw_about_text', bw_default_about_text() );
$about_photo = (int) get_theme_mod( 'bw_about_photo', 0 );
?>
<section class="section" id="about">
	<div class="container about">
		<div class="about__photo">
			<?php if ( $about_photo ) : ?>
				<?php
				echo wp_get_attachment_image(
					$about_photo,
					'large',
					false,
					array(
						'class'    => 'about__img',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			<?php else : ?>
				<div class="about__placeholder">
					<img src="<?php echo esc_url( BW_URI . '/assets/img/favicon-192.png' ); ?>" alt="" width="72" height="72" loading="lazy">
					<p class="about__hint">Your photo goes here</p>
				</div>
			<?php endif; ?>
		</div>

		<div class="about__copy">
			<p class="eyebrow">About us</p>
			<h2>A Dhaka studio that talks to you like a person.</h2>
			<p><?php echo esc_html( $about_text ); ?></p>
			<?php $founder = bw_founder(); ?>
			<p class="about__sign"><span class="about__name"><?php echo esc_html( $founder['name'] ); ?></span> <span class="about__role">&middot; <?php echo esc_html( $founder['title'] ); ?>, Bridgewell Digital</span></p>
			<p><a class="link-arrow" href="<?php echo esc_url( bw_url( 'about' ) ); ?>">More about us <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
		</div>
	</div>
</section>
