<?php
/**
 * Cookie consent + Google Analytics 4.
 *
 * Nothing shows and nothing loads until a GA4 ID is set in wp-config.php:
 *   define( 'BW_GA4_ID', 'G-XXXXXXXXXX' );
 * Then a small banner asks once. GA4 loads only after "Accept", and never for logged-in staff.
 *
 * @package Bridgewell
 */

defined( 'ABSPATH' ) || exit;

function bw_ga4_id() {
	$id = defined( 'BW_GA4_ID' ) ? trim( (string) BW_GA4_ID ) : '';
	return preg_match( '/^G-[A-Z0-9]{6,14}$/', $id ) ? $id : '';
}

function bw_consent_active() {
	return '' !== bw_ga4_id() && ! is_user_logged_in();
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! bw_consent_active() ) {
			return;
		}
		$f = BW_DIR . '/assets/js/consent.js';
		wp_enqueue_script(
			'bridgewell-consent',
			BW_URI . '/assets/js/consent.js',
			array(),
			file_exists( $f ) ? filemtime( $f ) : BW_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script( 'bridgewell-consent', 'bwConsent', array( 'ga' => bw_ga4_id() ) );
	}
);

add_action(
	'wp_footer',
	function () {
		if ( ! bw_consent_active() ) {
			return;
		}
		?>
		<div class="cookie" id="bw-cookie" role="dialog" aria-label="Cookie choice" hidden>
			<p class="cookie__text">We would like to use Google Analytics to count visits, so we can see which pages help people. It stays off unless you accept. <a href="<?php echo esc_url( bw_url( 'cookie-policy' ) ); ?>">Cookie Policy</a></p>
			<div class="cookie__btns">
				<button type="button" class="btn btn--text" data-consent="no">No thanks</button>
				<button type="button" class="btn btn--primary" data-consent="yes">Accept</button>
			</div>
		</div>
		<?php
	},
	5
);

/** Footer link that lets people change their mind. */
function bw_cookie_settings_link() {
	if ( bw_consent_active() ) {
		echo '<li><button type="button" class="linkbtn" data-consent-open>Cookie settings</button></li>';
	}
}
