<?php
/**
 * Website assistant: launcher and panel. Answers come from assets/data/chatbot-kb.json (see assets/js/chat.js).
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bw  = bw_contact();
$img = BW_URI . '/assets/img/';
?>
<div class="chat" data-chat data-kb="<?php echo esc_url( admin_url( 'admin-ajax.php?action=bw_kb&v=' . BW_VERSION ) ); ?>" data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-wave="<?php echo esc_url( $img . 'bot-wave.webp' ); ?>" data-still="<?php echo esc_url( $img . 'bot.webp' ); ?>" data-wa="<?php echo esc_url( $bw['whatsapp_url'] ); ?>" data-email="<?php echo esc_attr( $bw['email'] ); ?>" data-quote="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>" data-portfolio="<?php echo esc_url( bw_url( 'portfolio' ) ); ?>" data-pricing="<?php echo esc_url( bw_url( 'pricing' ) ); ?>">
	<button type="button" class="chat__launch" data-chat-open aria-expanded="false" aria-controls="bw-chat-panel" aria-label="Chat with Bridgewell Digital">
		<img src="<?php echo esc_url( $img . 'bot-sm.webp' ); ?>" alt="" width="48" height="48" decoding="async">
		<span class="chat__launch-text">Ask us</span>
	</button>

	<section class="chat__panel" id="bw-chat-panel" role="dialog" aria-label="Bridgewell Digital assistant" hidden>
		<header class="chat__head">
			<img src="<?php echo esc_url( $img . 'bot-sm.webp' ); ?>" alt="" width="40" height="40" decoding="async">
			<div>
				<strong>Bridgewell assistant</strong>
				<span>Answers from our FAQ. The team replies to the rest.</span>
			</div>
			<button type="button" class="chat__close" data-chat-close aria-label="Close chat">&times;</button>
		</header>

		<div class="chat__log" data-chat-log role="log" aria-live="polite"></div>
		<div class="chat__chips" data-chat-chips></div>

		<form class="chat__lead" data-chat-lead method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" hidden>
			<?php bw_form_hidden_fields( 'chat' ); ?>
			<p class="chat__lead-title">Leave your details and the team will reply by email.</p>
			<p class="chat__err" data-chat-err role="alert" hidden></p>
			<label class="sr-only" for="bw-chat-name">Your name</label>
			<input id="bw-chat-name" type="text" name="bw_name" placeholder="Your name" autocomplete="name" maxlength="120" required>
			<label class="sr-only" for="bw-chat-email">Email</label>
			<input id="bw-chat-email" type="email" name="bw_email" placeholder="Email" autocomplete="email" required>
			<label class="sr-only" for="bw-chat-msg">What do you need?</label>
			<textarea id="bw-chat-msg" name="bw_message" rows="3" placeholder="What do you need?" minlength="5" maxlength="4000" required data-chat-msg></textarea>
			<div class="chat__lead-row">
				<button type="submit" class="btn btn--primary btn--sm">Send</button>
				<button type="button" class="btn btn--text btn--sm" data-chat-lead-cancel>Cancel</button>
			</div>
			<p class="chat__fine">Do not share passwords or card details here. See our <a href="<?php echo esc_url( bw_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>.</p>
		</form>

		<form class="chat__ask" data-chat-form>
			<label class="sr-only" for="bw-chat-input">Your question</label>
			<input id="bw-chat-input" type="text" placeholder="Type your question" autocomplete="off" maxlength="300" data-chat-input>
			<button type="submit" aria-label="Send question"><?php echo bw_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</form>
	</section>
</div>
