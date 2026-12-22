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
?>
<section class="section" id="about">
	<div class="container about">
		<div class="about__photo">
			<?php echo bw_founder_photo(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>

		<div class="about__copy">
			<h2>A Dhaka studio that talks to you like a person.</h2>
			<p><?php echo esc_html( $about_text ); ?></p>
			<?php $founder = bw_founder(); ?>
			<p class="about__sign"><span class="about__name"><?php echo esc_html( $founder['name'] ); ?></span> <span class="about__role">&middot; <?php echo esc_html( $founder['title'] ); ?>, Bridgewell Digital</span></p>
			<p><a class="link-arrow" href="<?php echo esc_url( bw_url( 'about' ) ); ?>">More about us <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
		</div>
	</div>
</section>
