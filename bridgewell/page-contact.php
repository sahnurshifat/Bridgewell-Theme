<?php
/**
 * Contact page (page slug "contact").
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$bw     = bw_contact();
$notice = bw_form_notice();
?>
<section class="quote contact">
	<div class="container quote__grid">
		<div class="quote__side">
			<h1>Say hello.</h1>
			<p class="quote__lead">A question, an idea or just a hello. Write to us and a real person will reply, usually within one working day.</p>
			<ul class="contact__list">
				<li><?php echo bw_icon( 'chat', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><a href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>">WhatsApp: <?php echo esc_html( $bw['whatsapp_display'] ); ?></a></span></li>
				<li><?php echo bw_icon( 'mail', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><a href="mailto:<?php echo esc_attr( $bw['email'] ); ?>"><?php echo esc_html( $bw['email'] ); ?></a></span></li>
				<li><?php echo bw_icon( 'pin', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $bw['location'] ); ?> (UTC+6), working with clients worldwide</span></li>
			</ul>
			<p class="quote__alt">Planning a project? <a href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>">Get a quote</a> instead and we will price it.</p>
		</div>

		<form class="qform" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php bw_form_hidden_fields( 'contact' ); ?>
			<?php if ( $notice ) : ?>
				<p class="qform__notice" role="alert"><?php echo esc_html( $notice ); ?></p>
			<?php endif; ?>
			<label class="qfield"><span>Your name</span><input type="text" name="bw_name" autocomplete="name" maxlength="120" required></label>
			<label class="qfield"><span>Email</span><input type="email" name="bw_email" autocomplete="email" required></label>
			<label class="qfield"><span>WhatsApp number (optional)</span><input type="tel" name="bw_whatsapp" autocomplete="tel" maxlength="30"></label>
			<label class="qfield"><span>Message</span><textarea name="bw_message" rows="6" minlength="5" maxlength="4000" required></textarea></label>
			<p class="qs__hint">By sending this you agree to our <a href="<?php echo esc_url( bw_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>.</p>
			<button type="submit" class="btn btn--primary">Send message <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</form>
	</div>
</section>
<?php
get_footer();
