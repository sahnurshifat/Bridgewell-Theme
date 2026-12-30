<?php
/**
 * Leads: quote and contact forms, storage in the dashboard, email alerts.
 *
 * Every form posts to admin-post.php (action=bw_lead). Leads are saved as a
 * private "Lead" post type, then an email goes to the address set in
 * Customizer > Business details.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Data lists used by the forms ---------- */

function bw_budget_options() {
	return array(
		'under-300'   => 'Under $300',
		'300-1000'    => '$300 to $1,000',
		'1000-3000'   => '$1,000 to $3,000',
		'3000-plus'   => '$3,000 or more',
		'not-sure'    => 'Not sure yet',
	);
}

function bw_service_choices() {
	$out = array();
	foreach ( bw_services() as $s ) {
		$out[ $s['slug'] ] = $s['title'];
	}
	$out['not-sure'] = 'Not sure yet';
	return $out;
}

/* ---------- Post type ---------- */

add_action(
	'init',
	function () {
		register_post_type(
			'bw_lead',
			array(
				'labels'              => array(
					'name'          => 'Leads',
					'singular_name' => 'Lead',
					'menu_name'     => 'Leads',
					'all_items'     => 'All leads',
					'edit_item'     => 'Lead details',
					'search_items'  => 'Search leads',
					'not_found'     => 'No leads yet.',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'menu_position'       => 25,
				'menu_icon'           => 'dashicons-email-alt',
				'supports'            => array( 'title' ),
				'capability_type'     => 'post',
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
				'exclude_from_search' => true,
			)
		);
	}
);

/* ---------- Admin list columns ---------- */

add_filter(
	'manage_bw_lead_posts_columns',
	function () {
		return array(
			'cb'      => '<input type="checkbox">',
			'title'   => 'Name',
			'bw_what' => 'Wants',
			'bw_bud'  => 'Budget',
			'bw_mail' => 'Email',
			'bw_stat' => 'Status',
			'date'    => 'Received',
		);
	}
);

add_action(
	'manage_bw_lead_posts_custom_column',
	function ( $col, $id ) {
		$map = array(
			'bw_what' => '_bw_service',
			'bw_bud'  => '_bw_budget',
			'bw_mail' => '_bw_email',
			'bw_stat' => '_bw_status',
		);
		if ( isset( $map[ $col ] ) ) {
			$v = get_post_meta( $id, $map[ $col ], true );
			echo esc_html( $v ? $v : 'New' );
		}
	},
	10,
	2
);

/* ---------- Admin details box ---------- */

add_action(
	'add_meta_boxes_bw_lead',
	function () {
		add_meta_box(
			'bw_lead_details',
			'What they sent',
			function ( $post ) {
				$rows = array(
					'Name'      => '_bw_name',
					'Email'     => '_bw_email',
					'WhatsApp'  => '_bw_whatsapp',
					'Wants'     => '_bw_service',
					'Budget'    => '_bw_budget',
					'From form' => '_bw_form',
					'Page'      => '_bw_page',
				);
				echo '<table class="form-table"><tbody>';
				foreach ( $rows as $label => $key ) {
					printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( get_post_meta( $post->ID, $key, true ) ) );
				}
				printf( '<tr><th>Message</th><td>%s</td></tr>', nl2br( esc_html( get_post_meta( $post->ID, '_bw_message', true ) ) ) );
				$status = get_post_meta( $post->ID, '_bw_status', true );
				$status = $status ? $status : 'New';
				echo '<tr><th>Status</th><td><select name="bw_status">';
				foreach ( array( 'New', 'Contacted', 'Quoted', 'Won', 'Lost' ) as $s ) {
					printf( '<option%s>%s</option>', selected( $status, $s, false ), esc_html( $s ) );
				}
				echo '</select></td></tr></tbody></table>';
				wp_nonce_field( 'bw_lead_status', 'bw_status_nonce' );
			},
			'bw_lead',
			'normal',
			'high'
		);
	}
);

add_action(
	'save_post_bw_lead',
	function ( $post_id ) {
		if ( ! isset( $_POST['bw_status_nonce'], $_POST['bw_status'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bw_status_nonce'] ) ), 'bw_lead_status' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$allowed = array( 'New', 'Contacted', 'Quoted', 'Won', 'Lost' );
		$val     = sanitize_text_field( wp_unslash( $_POST['bw_status'] ) );
		if ( in_array( $val, $allowed, true ) ) {
			update_post_meta( $post_id, '_bw_status', $val );
		}
	}
);

/* ---------- Form handler ---------- */

add_action( 'admin_post_nopriv_bw_lead', 'bw_handle_lead' );
add_action( 'admin_post_bw_lead', 'bw_handle_lead' );

function bw_lead_redirect( $url, $flag = '' ) {
	// The chat sends bw_ajax and wants a plain answer, not a redirect.
	if ( ! empty( $_POST['bw_ajax'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_send_json( array( 'ok' => '' === $flag, 'flag' => $flag ) );
	}
	if ( $flag ) {
		$url = add_query_arg( 'bw', $flag, $url );
	}
	wp_safe_redirect( $url );
	exit;
}

function bw_client_ip() {
	$ip = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : ( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' );
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '0.0.0.0';
}

function bw_handle_lead() {
	$form = 'quote';
	if ( isset( $_POST['bw_form'] ) && in_array( $_POST['bw_form'], array( 'contact', 'chat' ), true ) ) {
		$form = $_POST['bw_form'];
	}
	$back = 'quote' === $form ? bw_url( 'get-a-quote' ) : bw_url( 'contact' );

	if ( ! isset( $_POST['bw_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bw_nonce'] ) ), 'bw_lead' ) ) {
		bw_lead_redirect( $back, 'expired' );
	}

	// Honeypot: bots fill the hidden field. Pretend it worked.
	if ( ! empty( $_POST['bw_website'] ) ) {
		bw_lead_redirect( bw_url( 'thank-you' ) );
	}

	// Cloudflare Turnstile (quote and contact forms, only when keys are set in wp-config.php).
	if ( 'chat' !== $form && function_exists( 'bw_turnstile_ok' ) && ! bw_turnstile_ok() ) {
		bw_lead_redirect( $back, 'captcha' );
	}

	// Too fast to be a person.
	$started = isset( $_POST['bw_t'] ) ? (int) $_POST['bw_t'] : 0;
	if ( $started && ( time() - $started ) < 3 ) {
		bw_lead_redirect( $back, 'error' );
	}

	// Five messages an hour per visitor is plenty.
	$key   = 'bw_rl_' . md5( bw_client_ip() );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		bw_lead_redirect( $back, 'slow' );
	}

	$name     = isset( $_POST['bw_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bw_name'] ) ) : '';
	$email    = isset( $_POST['bw_email'] ) ? sanitize_email( wp_unslash( $_POST['bw_email'] ) ) : '';
	$whatsapp = isset( $_POST['bw_whatsapp'] ) ? preg_replace( '/[^0-9+\s\-()]/', '', wp_unslash( $_POST['bw_whatsapp'] ) ) : '';
	$message  = isset( $_POST['bw_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bw_message'] ) ) : '';
	$svc_key  = isset( $_POST['bw_service'] ) ? sanitize_key( wp_unslash( $_POST['bw_service'] ) ) : '';
	$bud_key  = isset( $_POST['bw_budget'] ) ? sanitize_key( wp_unslash( $_POST['bw_budget'] ) ) : '';

	$services = bw_service_choices();
	$budgets  = bw_budget_options();
	$service  = isset( $services[ $svc_key ] ) ? $services[ $svc_key ] : '';
	$budget   = isset( $budgets[ $bud_key ] ) ? $budgets[ $bud_key ] : '';

	$name     = mb_substr( $name, 0, 120 );
	$whatsapp = mb_substr( trim( $whatsapp ), 0, 30 );
	$message  = mb_substr( $message, 0, 4000 );

	if ( '' === $name || ! is_email( $email ) || mb_strlen( $message ) < 5 ) {
		bw_lead_redirect( $back, 'error' );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$title   = $name . ( $service ? ' - ' . $service : '' );
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'bw_lead',
			'post_status' => 'publish',
			'post_title'  => $title,
		),
		true
	);

	if ( ! is_wp_error( $post_id ) ) {
		$meta = array(
			'_bw_name'     => $name,
			'_bw_email'    => $email,
			'_bw_whatsapp' => $whatsapp,
			'_bw_service'  => $service,
			'_bw_budget'   => $budget,
			'_bw_message'  => $message,
			'_bw_form'     => $form,
			'_bw_page'     => $back,
			'_bw_status'   => 'New',
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $post_id, $k, $v );
		}
	}

	$to      = bw_contact()['email'];
	$subject = ( 'quote' === $form ? 'New quote request: ' : ( 'chat' === $form ? 'New chat enquiry: ' : 'New message: ' ) ) . $title;
	$body    = "Name: $name\nEmail: $email\nWhatsApp: " . ( $whatsapp ? $whatsapp : '-' ) . "\nWants: " . ( $service ? $service : '-' ) . "\nBudget: " . ( $budget ? $budget : '-' ) . "\n\nMessage:\n$message\n\n--\nSent from the " . $form . " form on " . home_url( '/' ) . "\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	wp_mail( $to, wp_specialchars_decode( $subject ), $body, $headers );

	bw_lead_autoreply( $name, $email, $service );

	bw_lead_redirect( bw_url( 'thank-you' ) );
}

/**
 * Automatic "thanks, we got it" email to the person who wrote to us.
 * On by default. Turn it off or add a line of your own in Bridgewell > Site info.
 * It never repeats what the visitor typed, so the form cannot be used to send text to other people.
 */
function bw_lead_autoreply( $name, $email, $service ) {
	$o = get_option( 'bw_site', array() );
	if ( is_array( $o ) && array_key_exists( 'auto_reply', $o ) && ! $o['auto_reply'] ) {
		return;
	}
	$c = bw_contact();
	if ( ! is_email( $email ) || strtolower( $email ) === strtolower( $c['email'] ) ) {
		return;
	}
	$first = trim( strtok( $name, ' ' ) );
	$first = $first ? $first : 'there';
	$when  = bw_site_opt( 'response_time', '' );
	$when  = $when ? $when : 'as soon as we can';
	$extra = bw_site_opt( 'auto_reply_note', '' );

	$subject = 'Thanks for reaching out to Bridgewell Digital';
	$lines   = array(
		'Hi ' . $first . ',',
		'Thank you for getting in touch. We have your message' . ( $service ? ' about ' . $service : '' ) . ' and a real person (not a robot) will read it and reply ' . $when . '.',
	);
	if ( $extra ) {
		$lines[] = $extra;
	}
	$lines[] = 'If it is urgent, message us on WhatsApp: ' . $c['whatsapp_display'] . ' (' . $c['whatsapp_url'] . ')';
	$lines[] = 'Talk soon,';
	$lines[] = 'Shanur Alam Shifat' . "\n" . 'Founder, Bridgewell Digital' . "\n" . home_url( '/' );
	$lines[] = 'You are receiving this because this email address was used on a form at ' . home_url( '/' ) . '. If that was not you, you can ignore this email.';

	$html = '<div style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#051336;max-width:560px">';
	foreach ( $lines as $i => $l ) {
		$small = ( $i === count( $lines ) - 1 );
		$html .= '<p style="margin:0 0 14px;' . ( $small ? 'font-size:12px;color:#6b7694;' : '' ) . '">' . nl2br( esc_html( $l ) ) . '</p>';
	}
	$html .= '</div>';

	$h = array(
		'Content-Type: text/html; charset=UTF-8',
		'Reply-To: Bridgewell Digital <' . $c['email'] . '>',
		'Auto-Submitted: auto-replied',
	);
	wp_mail( $email, $subject, $html, $h );
}

/* ---------- Mail: from our own address, optional SMTP via wp-config.php ---------- */

add_filter(
	'wp_mail_from',
	function () {
		return bw_contact()['email'];
	}
);
add_filter(
	'wp_mail_from_name',
	function () {
		return 'Bridgewell Digital';
	}
);

/**
 * Add these lines to wp-config.php (above "That's all") to send through the
 * Hostinger mailbox instead of PHP mail:
 *
 *   define( 'BW_SMTP_HOST', 'smtp.hostinger.com' );
 *   define( 'BW_SMTP_PORT', 465 );
 *   define( 'BW_SMTP_USER', 'hello@bridgewelldigital.com' );
 *   define( 'BW_SMTP_PASS', 'the mailbox password' );
 */
add_action(
	'phpmailer_init',
	function ( $mailer ) {
		if ( ! defined( 'BW_SMTP_HOST' ) || ! defined( 'BW_SMTP_USER' ) || ! defined( 'BW_SMTP_PASS' ) ) {
			return;
		}
		$port               = defined( 'BW_SMTP_PORT' ) ? (int) BW_SMTP_PORT : 465;
		$mailer->isSMTP();
		$mailer->Host       = BW_SMTP_HOST;
		$mailer->Port       = $port;
		$mailer->SMTPAuth   = true;
		$mailer->Username   = BW_SMTP_USER;
		$mailer->Password   = BW_SMTP_PASS;
		$mailer->SMTPSecure = 465 === $port ? 'ssl' : 'tls';
		$mailer->From       = BW_SMTP_USER;
	}
);

/* ---------- Small helpers for the page templates ---------- */

function bw_form_notice() {
	$flag = isset( $_GET['bw'] ) ? sanitize_key( wp_unslash( $_GET['bw'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$msgs = array(
		'error'   => 'Something is missing or looks wrong. Please check your name, email and message and try again.',
		'captcha' => 'The security check did not finish. Please wait a moment and send it again, or message us on WhatsApp.',
		'expired' => 'This page was open for too long. Please send it again.',
		'slow'    => 'You have sent a few messages already. Please message us on WhatsApp instead.',
	);
	return isset( $msgs[ $flag ] ) ? $msgs[ $flag ] : '';
}

function bw_form_hidden_fields( $form ) {
	echo '<input type="hidden" name="action" value="bw_lead">';
	echo '<input type="hidden" name="bw_form" value="' . esc_attr( $form ) . '">';
	echo '<input type="hidden" name="bw_t" value="' . esc_attr( time() ) . '">';
	wp_nonce_field( 'bw_lead', 'bw_nonce' );
	if ( 'chat' !== $form && function_exists( 'bw_turnstile_widget' ) ) {
		bw_turnstile_widget();
	}
	echo '<div class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="bw_website" tabindex="-1" autocomplete="off"></label></div>';
}


/* Fresh nonce for the chat form, so cached pages cannot make it expire. */
function bw_chat_nonce() {
	nocache_headers();
	wp_send_json(
		array(
			'nonce' => wp_create_nonce( 'bw_lead' ),
			't'     => time() - 5,
		)
	);
}
add_action( 'wp_ajax_nopriv_bw_chat_nonce', 'bw_chat_nonce' );
add_action( 'wp_ajax_bw_chat_nonce', 'bw_chat_nonce' );
