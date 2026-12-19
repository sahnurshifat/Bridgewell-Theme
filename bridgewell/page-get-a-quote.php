<?php
/**
 * Get a quote: a short step-by-step form (page slug "get-a-quote").
 * Works without JavaScript too: then every question shows on one page.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$picked = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$notice = bw_form_notice();
$bw     = bw_contact();
?>
<section class="quote">
	<div class="container quote__grid">
		<div class="quote__side">
			<h1>Tell us what you need.</h1>
			<p class="quote__lead">Four short questions. We reply with a clear plan and a fixed price, and nothing starts until you agree.</p>
			<ul class="quote__next">
				<li><strong>You send</strong> the form, which takes about two minutes.</li>
				<li><strong>We read</strong> every message ourselves and reply by email or WhatsApp.</li>
				<li><strong>You get</strong> a fixed quote. No pressure, no hidden costs.</li>
			</ul>
			<p class="quote__alt">Prefer to chat? <a href="<?php echo esc_url( $bw['whatsapp_url'] ); ?>">Message us on WhatsApp</a></p>
		</div>

		<form class="qform" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-qform novalidate>
			<?php bw_form_hidden_fields( 'quote' ); ?>

			<div class="qform__bar" aria-hidden="true"><span data-qbar></span></div>
			<p class="qform__count" data-qcount aria-live="polite"></p>

			<?php if ( $notice ) : ?>
				<p class="qform__notice" role="alert"><?php echo esc_html( $notice ); ?></p>
			<?php endif; ?>

			<fieldset class="qs is-current" data-step>
				<legend tabindex="-1">What do you need?</legend>
				<div class="qopts">
					<?php foreach ( bw_service_choices() as $slug => $label ) : ?>
						<label class="qopt">
							<input type="radio" name="bw_service" value="<?php echo esc_attr( $slug ); ?>" required<?php checked( $picked, $slug ); ?>>
							<span class="qopt__icon"><?php echo 'not-sure' === $slug ? '' : bw_service_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="qopt__text"><?php echo esc_html( $label ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<fieldset class="qs" data-step>
				<legend tabindex="-1">What is your budget?</legend>
				<p class="qs__hint">An honest range helps us suggest the right option. Prices are in US dollars.</p>
				<div class="qopts">
					<?php foreach ( bw_budget_options() as $key => $label ) : ?>
						<label class="qopt">
							<input type="radio" name="bw_budget" value="<?php echo esc_attr( $key ); ?>" required>
							<span class="qopt__text"><?php echo esc_html( $label ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<fieldset class="qs" data-step>
				<legend tabindex="-1">Tell us about it.</legend>
				<p class="qs__hint">What is the business, and what should this do for it? Add any links you like.</p>
				<label class="qfield">
					<span class="sr-only">Your project</span>
					<textarea name="bw_message" rows="6" minlength="5" maxlength="4000" required></textarea>
				</label>
			</fieldset>

			<fieldset class="qs" data-step>
				<legend tabindex="-1">Where should we reply?</legend>
				<label class="qfield"><span>Your name</span><input type="text" name="bw_name" autocomplete="name" maxlength="120" required></label>
				<label class="qfield"><span>Email</span><input type="email" name="bw_email" autocomplete="email" required></label>
				<label class="qfield"><span>WhatsApp number (optional)</span><input type="tel" name="bw_whatsapp" autocomplete="tel" maxlength="30"></label>
				<p class="qs__hint">By sending this you agree to our <a href="<?php echo esc_url( bw_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>. We only use your details to reply to you.</p>
			</fieldset>

			<div class="qform__nav">
				<button type="button" class="btn btn--text" data-qback hidden>Back</button>
				<button type="button" class="btn btn--primary" data-qnext>Next</button>
				<button type="submit" class="btn btn--primary" data-qsend>Send my request <?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			</div>
		</form>
	</div>
</section>
<?php
get_footer();
