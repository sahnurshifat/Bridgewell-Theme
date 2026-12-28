<?php
/**
 * Site footer.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bw = bw_contact();
?>
</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( BW_URI . '/assets/img/logo-dark.webp' ); ?>" alt="Bridgewell Digital" width="176" height="42" loading="lazy">
			</a>
			<p class="footer-tag"><?php esc_html_e( 'Websites that work as hard as you do.', 'bridgewell' ); ?></p>
			<ul class="footer-contact">
				<li><?php echo bw_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <a href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>"><?php echo esc_html( $bw['whatsapp_display'] ); ?></a></li>
				<li><?php echo bw_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <a href="mailto:<?php echo esc_attr( $bw['email'] ); ?>"><?php echo esc_html( $bw['email'] ); ?></a></li>
				<li><?php echo bw_icon( 'pin', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php echo esc_html( $bw['location'] ); ?><span class="live-time" data-dhaka-time></span></span></li>
			</ul>
			<?php $av = bw_availability(); ?>
			<?php if ( 'closed' !== $av['status'] && $av['text'] ) : ?>
				<p class="avail avail--<?php echo esc_attr( $av['status'] ); ?>"><span class="avail__dot" aria-hidden="true"></span><?php echo esc_html( $av['text'] ); ?></p>
			<?php endif; ?>
			<ul class="social" aria-label="<?php esc_attr_e( 'Social links', 'bridgewell' ); ?>">
				<?php foreach ( bw_social_links() as $key => $link ) : ?>
					<li><a href="<?php echo esc_url( $link['url'] ); ?>" aria-label="<?php echo esc_attr( $link['label'] ); ?>"<?php echo 'whatsapp' === $key ? '' : ' rel="noopener" target="_blank"'; ?>><?php echo bw_social_icon( $key ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Services', 'bridgewell' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Services', 'bridgewell' ); ?></h2>
			<ul>
				<?php foreach ( bw_services() as $service ) : ?>
					<li><a href="<?php echo esc_url( bw_url( 'services/' . $service['slug'] ) ); ?>"><?php echo esc_html( $service['title'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Company', 'bridgewell' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Company', 'bridgewell' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( bw_url( 'about' ) ); ?>">About</a></li>
				<li><a href="<?php echo esc_url( bw_url( 'portfolio' ) ); ?>">Portfolio</a></li>
				<li><a href="<?php echo esc_url( bw_url( 'pricing' ) ); ?>">Pricing</a></li>
				<li><a href="<?php echo esc_url( bw_url( 'faq' ) ); ?>">FAQ</a></li>
				<li><a href="<?php echo esc_url( bw_url( 'blog' ) ); ?>">Blog</a></li>
				<li><a href="<?php echo esc_url( bw_url( 'contact' ) ); ?>">Contact</a></li>
			</ul>
		</nav>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Legal', 'bridgewell' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Legal', 'bridgewell' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( bw_url( 'privacy-policy' ) ); ?>">Privacy Policy</a></li>
				<li><a href="<?php echo esc_url( bw_url( 'terms-of-service' ) ); ?>">Terms of Service</a></li>
				<li><a href="<?php echo esc_url( bw_url( 'cookie-policy' ) ); ?>">Cookie Policy</a></li>
				<?php bw_cookie_settings_link(); ?>
			</ul>
		</nav>
	</div>

	<div class="footer-bottom">
		<div class="container footer-bottom__inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Bridgewell Digital. <?php esc_html_e( 'All rights reserved.', 'bridgewell' ); ?></p>
			<p class="footer-note"><?php esc_html_e( 'Made with care in Dhaka', 'bridgewell' ); ?></p>
		</div>
	</div>
</footer>

<?php get_template_part( "template-parts/chat" ); ?>
<?php wp_footer(); ?>
</body>
</html>
