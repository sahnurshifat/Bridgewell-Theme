<?php
/**
 * Security hardening that needs no plugin.
 *
 * Cloudflare Turnstile is optional. Put the two keys in wp-config.php (never in the theme):
 *   define( 'BW_TURNSTILE_SITE', '0x...' );
 *   define( 'BW_TURNSTILE_SECRET', '0x...' );
 * Without them everything below still works and the forms use the honeypot, the time trap and the rate limit.
 *
 * @package Bridgewell
 */

defined( 'ABSPATH' ) || exit;

function bw_turnstile_on() {
	return defined( 'BW_TURNSTILE_SITE' ) && defined( 'BW_TURNSTILE_SECRET' ) && BW_TURNSTILE_SITE && BW_TURNSTILE_SECRET;
}

/** The widget. interaction-only keeps it invisible unless Cloudflare needs the visitor to do something. */
function bw_turnstile_widget() {
	if ( ! bw_turnstile_on() ) {
		return;
	}
	static $script = false;
	echo '<div class="cf-turnstile" data-sitekey="' . esc_attr( BW_TURNSTILE_SITE ) . '" data-appearance="interaction-only"></div>';
	if ( ! $script ) {
		$script = true;
		echo '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';
	}
}

/** True when Turnstile is off, when the token checks out, or when Cloudflare cannot be reached (the other traps still apply). */
function bw_turnstile_ok() {
	if ( ! bw_turnstile_on() ) {
		return true;
	}
	$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( '' === $token ) {
		return false;
	}
	$res = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		array(
			'timeout' => 8,
			'body'    => array(
				'secret'   => BW_TURNSTILE_SECRET,
				'response' => $token,
				'remoteip' => function_exists( 'bw_client_ip' ) ? bw_client_ip() : '',
			),
		)
	);
	if ( is_wp_error( $res ) ) {
		return true;
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	return is_array( $body ) && ! empty( $body['success'] );
}

/* ---------- Login: Turnstile on wp-login.php and the panel login ---------- */

add_action( 'login_form', 'bw_turnstile_widget' );
add_filter(
	'login_form_bottom',
	function ( $html ) {
		ob_start();
		bw_turnstile_widget();
		return $html . ob_get_clean();
	}
);
add_filter(
	'authenticate',
	function ( $user ) {
		$is_post = isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'];
		if ( ! bw_turnstile_on() || ! $is_post || empty( $_POST['log'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return $user;
		}
		if ( ! bw_turnstile_ok() ) {
			return new WP_Error( 'bw_captcha', 'Please wait for the security check to finish, then try again.' );
		}
		return $user;
	},
	30
);

/* ---------- Same message for a wrong user and a wrong password ---------- */

add_filter(
	'login_errors',
	function ( $msg ) {
		return 'The username or password is not right. Please try again.';
	}
);

/* ---------- Switch off what a small brochure site does not use ---------- */

add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	function ( $h ) {
		unset( $h['X-Pingback'] );
		return $h;
	}
);

// Stop people listing usernames through ?author=1, author pages or the REST users route.
add_action(
	'template_redirect',
	function () {
		if ( is_author() || ( ! is_admin() && isset( $_GET['author'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);
add_filter(
	'rest_endpoints',
	function ( $e ) {
		if ( ! is_user_logged_in() ) {
			unset( $e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $e;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

// Browser-side safety headers. No CSP on purpose: it would break the editor and the chat without careful testing.
add_filter(
	'wp_headers',
	function ( $h ) {
		$h['X-Content-Type-Options'] = 'nosniff';
		$h['Referrer-Policy']        = 'strict-origin-when-cross-origin';
		$h['Permissions-Policy']     = 'camera=(), microphone=(), geolocation=(), payment=()';
		if ( ! is_admin() ) {
			$h['X-Frame-Options'] = 'SAMEORIGIN';
		}
		return $h;
	}
);

// Lock the file editor in wp-admin if wp-config did not already.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
