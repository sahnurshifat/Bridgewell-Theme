<?php
/**
 * Bridgewell admin screens: Site info, Pricing, Chatbot answers. Plus the chatbot's answer feed.
 * Everything here needs the manage_options capability (administrators).
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Chatbot knowledge: base file + what the owner saved ---------- */

function bw_kb_base() {
	$file = BW_DIR . '/assets/data/chatbot-kb.json';
	$raw  = file_exists( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	$data = json_decode( $raw, true );
	return ( is_array( $data ) && isset( $data['knowledge_base'] ) ) ? $data['knowledge_base'] : array();
}

function bw_kb_key( $question ) {
	return md5( strtolower( trim( $question ) ) );
}

/**
 * The base file with the owner's changes applied.
 */
function bw_kb_merged() {
	$kb = bw_kb_base();
	if ( ! $kb ) {
		return array();
	}
	$answers = get_option( 'bw_chat_answers', array() );
	$answers = is_array( $answers ) ? $answers : array();
	$custom  = get_option( 'bw_chat_custom', array() );
	$custom  = is_array( $custom ) ? $custom : array();
	$prices  = get_option( 'bw_prices', array() );
	$prices  = is_array( $prices ) ? $prices : array();
	$bw      = bw_contact();

	// Business details.
	$kb['business']['email']              = $bw['email'];
	$kb['business']['whatsapp']           = '+' . preg_replace( '/\D+/', '', $bw['whatsapp_display'] );
	$kb['business']['business_location']  = $bw['location'];
	$kb['business']['working_hours']      = bw_site_opt( 'working_hours', '' );
	$kb['business']['response_time']      = bw_site_opt( 'response_time', '' );
	if ( $kb['business']['working_hours'] ) {
		array_unshift( $kb['general_faq'], array( 'question' => 'What are your working hours?', 'answer' => $kb['business']['working_hours'] ) );
	}
	if ( $kb['business']['response_time'] ) {
		array_unshift( $kb['general_faq'], array( 'question' => 'How quickly do you reply?', 'answer' => $kb['business']['response_time'] ) );
	}

	// Slugs for service ids, so prices saved by slug can be applied.
	$id_to_slug = array(
		'custom_website_development'              => 'website-development',
		'ui_ux_and_web_design'                    => 'ui-ux-design',
		'business_portfolio_and_link_in_bio_pages' => 'business-portfolio',
		'seo'                                     => 'seo',
		'social_media_marketing'                  => 'social-media-marketing',
		'branding_and_graphic_design'             => 'branding-design',
	);

	foreach ( $kb['services'] as $i => $svc ) {
		$slug = isset( $id_to_slug[ $svc['id'] ] ) ? $id_to_slug[ $svc['id'] ] : '';
		$old  = (int) $svc['starting_price']['amount'];
		$new  = ( $slug && isset( $prices[ $slug ] ) && (int) $prices[ $slug ] > 0 ) ? (int) $prices[ $slug ] : $old;
		if ( $new !== $old ) {
			$kb['services'][ $i ]['starting_price']['amount']  = $new;
			$kb['services'][ $i ]['starting_price']['display'] = str_replace( '$' . $old, '$' . $new, $svc['starting_price']['display'] );
		}
		foreach ( $svc['questions_and_answers'] as $j => $qa ) {
			$a = $qa['answer'];
			if ( $new !== $old ) {
				$a = str_replace( '$' . $old, '$' . $new, $a );
			}
			$k = bw_kb_key( $qa['question'] );
			if ( isset( $answers[ $k ] ) && '' !== $answers[ $k ] ) {
				$a = $answers[ $k ];
			}
			$kb['services'][ $i ]['questions_and_answers'][ $j ]['answer'] = $a;
		}
	}
	foreach ( $kb['pricing_summary'] as $i => $row ) {
		foreach ( $kb['services'] as $svc ) {
			if ( $svc['name'] === $row['service'] ) {
				$suffix = ( 'monthly' === $svc['starting_price']['billing'] ) ? '/month' : '';
				$kb['pricing_summary'][ $i ]['starting_price'] = '$' . (int) $svc['starting_price']['amount'] . $suffix;
			}
		}
	}
	foreach ( $kb['general_faq'] as $j => $qa ) {
		$k = bw_kb_key( $qa['question'] );
		if ( isset( $answers[ $k ] ) && '' !== $answers[ $k ] ) {
			$kb['general_faq'][ $j ]['answer'] = $answers[ $k ];
		}
	}
	foreach ( $custom as $row ) {
		if ( ! empty( $row['q'] ) && ! empty( $row['a'] ) ) {
			$kb['general_faq'][] = array( 'question' => $row['q'], 'answer' => $row['a'] );
		}
	}
	return array( 'knowledge_base' => $kb );
}

function bw_ajax_kb() {
	header( 'Cache-Control: public, max-age=120' );
	wp_send_json( bw_kb_merged() );
}
add_action( 'wp_ajax_nopriv_bw_kb', 'bw_ajax_kb' );
add_action( 'wp_ajax_bw_kb', 'bw_ajax_kb' );

/* ---------- Menu ---------- */

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Bridgewell', 'Bridgewell', 'manage_options', 'bridgewell', 'bw_screen_site', 'dashicons-admin-generic', 26 );
		add_submenu_page( 'bridgewell', 'Site info', 'Site info', 'manage_options', 'bridgewell', 'bw_screen_site' );
		add_submenu_page( 'bridgewell', 'Pricing', 'Pricing', 'manage_options', 'bridgewell-pricing', 'bw_screen_pricing' );
		add_submenu_page( 'bridgewell', 'Chatbot answers', 'Chatbot answers', 'manage_options', 'bridgewell-chat', 'bw_screen_chat' );
	}
);

add_action(
	'admin_head',
	function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || false === strpos( $screen->id, 'bridgewell' ) ) {
			return;
		}
		echo '<style>
		.bwa{max-width:880px}.bwa h1{color:#051336;font-weight:800}
		.bwa .card{background:#fff;border:1px solid #dbe3f5;border-top:4px solid #1d5cff;border-radius:10px;padding:20px 24px;margin:18px 0}
		.bwa .card h2{margin:0 0 12px;font-size:1.1rem;color:#051336}
		.bwa label{display:block;font-weight:600;margin:12px 0 4px}
		.bwa input[type=text],.bwa input[type=email],.bwa input[type=url],.bwa input[type=number],.bwa textarea,.bwa select{width:100%;max-width:100%}
		.bwa .hint{color:#5a6785;font-size:12px;margin:4px 0 0}
		.bwa .row{display:grid;grid-template-columns:1fr 1fr;gap:0 24px}
		.bwa .price{display:grid;grid-template-columns:1fr 140px;gap:16px;align-items:center;padding:10px 0;border-bottom:1px solid #eef2fb}
		.bwa .qa{padding:12px 0;border-bottom:1px solid #eef2fb}.bwa .qa strong{display:block}
		.bwa .tag{display:inline-block;font-size:11px;padding:1px 8px;border-radius:99px;background:#eaf1ff;color:#1448d1;margin-left:6px}
		.bwa .tag.blank{background:#fff4d6;color:#8a6100}
		.bwa .button-primary{background:#1d5cff;border-color:#1448d1}
		</style>';
	}
);

function bw_admin_saved_notice() {
	if ( isset( $_GET['saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Saved.</p></div>';
	}
}

function bw_admin_guard( $action ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( $action );
}

function bw_admin_back( $page ) {
	// Forms shown inside the Bridgewell panel send bw_back (a URL on this site).
	$back = isset( $_POST['bw_back'] ) ? esc_url_raw( wp_unslash( $_POST['bw_back'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $back && 0 === strpos( $back, home_url( '/' ) ) ) {
		wp_safe_redirect( add_query_arg( 'saved', '1', $back ) );
		exit;
	}
	wp_safe_redirect( admin_url( 'admin.php?page=' . $page . '&saved=1' ) );
	exit;
}

/**
 * Hidden field that sends the visitor back to the panel after saving.
 */
function bw_panel_back_field() {
	if ( ! empty( $GLOBALS['bw_in_panel'] ) ) {
		echo '<input type="hidden" name="bw_back" value="' . esc_url( bw_panel_url( isset( $_GET['v'] ) ? sanitize_key( wp_unslash( $_GET['v'] ) ) : '' ) ) . '">'; // phpcs:ignore WordPress.Security.NonceVerification
	}
}

/* ---------- Site info ---------- */

function bw_screen_site( $panel = false ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o  = get_option( 'bw_site', array() );
	$o  = is_array( $o ) ? $o : array();
	$g  = function ( $k, $d = '' ) use ( $o ) {
		return isset( $o[ $k ] ) ? $o[ $k ] : $d;
	};
	$bw = bw_contact();
	?>
	<div class="<?php echo $panel ? 'wrapin' : 'wrap bwa'; ?>">
		<?php if ( ! $panel ) : ?><h1>Site info</h1><?php endif; ?>
		<?php bw_admin_saved_notice(); ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
			<input type="hidden" name="action" value="bw_save_site">
			<?php wp_nonce_field( 'bw_save_site' ); bw_panel_back_field(); ?>

			<div class="card"><h2>Contact</h2>
				<div class="row">
					<div><label for="bw_whatsapp">WhatsApp number</label><input type="text" id="bw_whatsapp" name="whatsapp" value="<?php echo esc_attr( $g( 'whatsapp' ) ); ?>" placeholder="<?php echo esc_attr( $bw['whatsapp_display'] ); ?>"></div>
					<div><label for="bw_email">Business email</label><input type="email" id="bw_email" name="email" value="<?php echo esc_attr( $g( 'email' ) ); ?>" placeholder="<?php echo esc_attr( $bw['email'] ); ?>"></div>
				</div>
				<label for="bw_location">Location</label><input type="text" id="bw_location" name="location" value="<?php echo esc_attr( $g( 'location' ) ); ?>" placeholder="Dhaka, Bangladesh">
				<p class="hint">Leave a box empty to use the default shown in grey.</p>
			</div>

			<div class="card"><h2>Availability</h2>
				<label for="bw_av">Status</label>
				<select id="bw_av" name="availability">
					<?php foreach ( array( 'open' => 'Taking new projects', 'busy' => 'Fully booked', 'closed' => 'Hide the line' ) as $k => $l ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $g( 'availability', 'open' ), $k ); ?>><?php echo esc_html( $l ); ?></option>
					<?php endforeach; ?>
				</select>
				<label for="bw_avt">Line shown in the footer (optional)</label>
				<input type="text" id="bw_avt" name="availability_text" value="<?php echo esc_attr( $g( 'availability_text' ) ); ?>" maxlength="80" placeholder="Taking new projects">
				<div class="row">
					<div><label for="bw_wh">Working hours (for the chatbot)</label><input type="text" id="bw_wh" name="working_hours" value="<?php echo esc_attr( $g( 'working_hours' ) ); ?>" placeholder="e.g. Sun to Thu, 10am to 7pm Dhaka time"></div>
					<div><label for="bw_rt">Reply time (for the chatbot)</label><input type="text" id="bw_rt" name="response_time" value="<?php echo esc_attr( $g( 'response_time' ) ); ?>" placeholder="e.g. Within one working day"></div>
				</div>
				<p class="hint">If you leave working hours and reply time empty, the chatbot says the team will confirm. Only write what is true.</p>
			</div>

			<div class="card"><h2>Automatic thank-you email</h2>
				<?php $ar = get_option( 'bw_site', array() ); $ar_on = ! ( is_array( $ar ) && array_key_exists( 'auto_reply', $ar ) && ! $ar['auto_reply'] ); ?>
				<label class="check"><input type="checkbox" name="auto_reply" value="1" <?php checked( $ar_on ); ?>> Send a thank-you email to people who use the quote, contact or chat form</label>
				<label for="bw_arn">Extra line to add (optional)</label>
				<textarea id="bw_arn" name="auto_reply_note" rows="3" maxlength="400" placeholder="e.g. While you wait, you can look at our portfolio."><?php echo esc_textarea( $g( 'auto_reply_note' ) ); ?></textarea>
				<p class="hint">The email says we have their message and when to expect a reply (it uses the "Reply time" above). It never repeats what they typed.</p>
			</div>

			<div class="card"><h2>About photo</h2>
				<?php $ap = (int) $g( 'about_photo', 0 ); $apu = $ap ? wp_get_attachment_image_url( $ap, 'medium' ) : ''; ?>
				<?php if ( $apu ) : ?>
					<div class="thumb"><img src="<?php echo esc_url( $apu ); ?>" alt="" style="max-width:220px;height:auto;border-radius:10px"></div>
					<label class="check"><input type="checkbox" name="remove_about_photo" value="1"> Go back to the default photo</label>
				<?php endif; ?>
				<label for="bw_about_photo">Upload a new photo</label>
				<input type="file" id="bw_about_photo" name="about_photo" accept="image/jpeg,image/png,image/webp">
				<p class="hint">Shown on the home page and the About page. A landscape photo, about 1400 x 1000, works best. JPG, PNG or WebP.</p>
			</div>

			<div class="card"><h2>Social links</h2>
				<div class="row">
					<?php foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'linkedin' => 'LinkedIn' ) as $k => $l ) : ?>
						<div><label for="bw_s_<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $l ); ?> link</label><input type="url" id="bw_s_<?php echo esc_attr( $k ); ?>" name="<?php echo esc_attr( $k ); ?>" value="<?php echo esc_attr( $g( $k ) ); ?>" placeholder="<?php echo esc_attr( bw_default_social( $k ) ? bw_default_social( $k ) : 'https://' ); ?>"></div>
					<?php endforeach; ?>
					<?php $tp = bw_trustpilot(); ?>
					<div><label for="bw_s_trustpilot">Trustpilot profile link</label><input type="url" id="bw_s_trustpilot" name="trustpilot" value="<?php echo esc_attr( $tp ? $tp['profile'] : '' ); ?>" placeholder="https://www.trustpilot.com/review/yourdomain.com"><p class="hint">Leave empty to hide every Trustpilot link on the site.</p></div>
				</div>
			</div>
			<p><button type="submit" class="button button-primary">Save site info</button></p>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_bw_save_site',
	function () {
		bw_admin_guard( 'bw_save_site' );
		$in  = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification
		$out = array(
			'whatsapp'          => mb_substr( preg_replace( '/[^0-9+\s\-()]/', '', isset( $in['whatsapp'] ) ? $in['whatsapp'] : '' ), 0, 30 ),
			'email'             => isset( $in['email'] ) ? sanitize_email( $in['email'] ) : '',
			'location'          => isset( $in['location'] ) ? mb_substr( sanitize_text_field( $in['location'] ), 0, 80 ) : '',
			'availability'      => ( isset( $in['availability'] ) && in_array( $in['availability'], array( 'open', 'busy', 'closed' ), true ) ) ? $in['availability'] : 'open',
			'availability_text' => isset( $in['availability_text'] ) ? mb_substr( sanitize_text_field( $in['availability_text'] ), 0, 80 ) : '',
			'working_hours'     => isset( $in['working_hours'] ) ? mb_substr( sanitize_text_field( $in['working_hours'] ), 0, 120 ) : '',
			'response_time'     => isset( $in['response_time'] ) ? mb_substr( sanitize_text_field( $in['response_time'] ), 0, 120 ) : '',
		);
		foreach ( array( 'facebook', 'instagram', 'x', 'linkedin' ) as $k ) {
			$out[ $k ] = isset( $in[ $k ] ) ? esc_url_raw( $in[ $k ] ) : '';
		}
		$out['auto_reply']      = ! empty( $in['auto_reply'] ) ? 1 : 0;
		$out['auto_reply_note'] = isset( $in['auto_reply_note'] ) ? mb_substr( sanitize_textarea_field( $in['auto_reply_note'] ), 0, 400 ) : '';
		$out['trustpilot'] = isset( $in['trustpilot'] ) ? esc_url_raw( $in['trustpilot'] ) : '';
		$old = get_option( 'bw_site', array() );
		$out['about_photo'] = ( is_array( $old ) && ! empty( $old['about_photo'] ) && empty( $in['remove_about_photo'] ) ) ? (int) $old['about_photo'] : 0;
		if ( ! empty( $_FILES['about_photo']['name'] ) && empty( $_FILES['about_photo']['error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$type = wp_check_filetype( sanitize_file_name( $_FILES['about_photo']['name'] ) ); // phpcs:ignore
			if ( $type['ext'] && in_array( $type['ext'], array( 'jpg', 'jpeg', 'png', 'webp' ), true ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				$att = media_handle_upload( 'about_photo', 0 );
				if ( ! is_wp_error( $att ) ) {
					$out['about_photo'] = (int) $att;
				}
			}
		}
		update_option( 'bw_site', $out );
		bw_admin_back( 'bridgewell' );
	}
);

/* ---------- Pricing ---------- */

function bw_screen_pricing( $panel = false ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$saved = get_option( 'bw_prices', array() );
	$saved = is_array( $saved ) ? $saved : array();
	?>
	<div class="<?php echo $panel ? 'wrapin' : 'wrap bwa'; ?>">
		<?php if ( ! $panel ) : ?><h1>Pricing</h1><?php endif; ?>
		<?php bw_admin_saved_notice(); ?>
		<p>Starting prices in US dollars. They update the service pages, the Pricing page and the chatbot together. Leave a box empty to use the default.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="bw_save_prices">
			<?php wp_nonce_field( 'bw_save_prices' ); bw_panel_back_field(); ?>
			<div class="card">
				<?php
				foreach ( bw_services() as $s ) :
					$c       = bw_service_content( $s['slug'] );
					$default = bw_service_default_price( $s['slug'] );
					?>
					<div class="price">
						<div><strong><?php echo esc_html( $s['title'] ); ?></strong><div class="hint">Now showing: <?php echo esc_html( $c['price'] . $c['unit'] ); ?></div></div>
						<div>$ <input type="number" min="1" max="100000" step="1" name="price[<?php echo esc_attr( $s['slug'] ); ?>]" value="<?php echo esc_attr( isset( $saved[ $s['slug'] ] ) ? $saved[ $s['slug'] ] : '' ); ?>" placeholder="<?php echo esc_attr( $default ); ?>" style="width:100px"><?php echo esc_html( $c['unit'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
			<p><button type="submit" class="button button-primary">Save prices</button></p>
		</form>
	</div>
	<?php
}

function bw_service_default_price( $slug ) {
	$c = bw_service_content_raw( $slug );
	return $c ? (int) preg_replace( '/\D+/', '', $c['price'] ) : '';
}

add_action(
	'admin_post_bw_save_prices',
	function () {
		bw_admin_guard( 'bw_save_prices' );
		$in  = isset( $_POST['price'] ) && is_array( $_POST['price'] ) ? wp_unslash( $_POST['price'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
		$out = array();
		foreach ( bw_services() as $s ) {
			$v = isset( $in[ $s['slug'] ] ) ? (int) $in[ $s['slug'] ] : 0;
			if ( $v > 0 && $v <= 100000 ) {
				$out[ $s['slug'] ] = $v;
			}
		}
		update_option( 'bw_prices', $out );
		bw_admin_back( 'bridgewell-pricing' );
	}
);

/* ---------- Chatbot answers ---------- */

function bw_screen_chat( $panel = false ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$base    = bw_kb_base();
	$answers = get_option( 'bw_chat_answers', array() );
	$answers = is_array( $answers ) ? $answers : array();
	$custom  = get_option( 'bw_chat_custom', array() );
	$custom  = is_array( $custom ) ? $custom : array();

	$groups = array();
	foreach ( $base['services'] as $svc ) {
		$groups[ $svc['name'] ] = $svc['questions_and_answers'];
	}
	$groups['General'] = $base['general_faq'];
	?>
	<div class="<?php echo $panel ? 'wrapin' : 'wrap bwa'; ?>">
		<?php if ( ! $panel ) : ?><h1>Chatbot answers</h1><?php endif; ?>
		<?php bw_admin_saved_notice(); ?>
		<p>The chatbot only says what is written here. A question with no answer sends the visitor to the team. Write only what is true, and never promise rankings, sales or fixed delivery dates you cannot keep.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="bw_save_chat">
			<?php wp_nonce_field( 'bw_save_chat' ); bw_panel_back_field(); ?>

			<?php foreach ( $groups as $title => $items ) : ?>
				<div class="card"><h2><?php echo esc_html( $title ); ?></h2>
					<?php
					foreach ( $items as $qa ) :
						$k   = bw_kb_key( $qa['question'] );
						$val = isset( $answers[ $k ] ) ? $answers[ $k ] : $qa['answer'];
						?>
						<div class="qa">
							<strong><?php echo esc_html( $qa['question'] ); ?> <span class="tag <?php echo '' === $val ? 'blank' : ''; ?>"><?php echo '' === $val ? 'team confirms' : 'answered'; ?></span></strong>
							<textarea rows="2" name="ans[<?php echo esc_attr( $k ); ?>]" maxlength="800" placeholder="Empty means: the chatbot says the team will confirm."><?php echo esc_textarea( $val ); ?></textarea>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>

			<div class="card"><h2>Your own questions</h2>
				<p class="hint">Add questions that visitors ask and are not listed above.</p>
				<div id="bw-custom">
					<?php
					$rows = $custom ? $custom : array( array( 'q' => '', 'a' => '' ) );
					foreach ( $rows as $i => $row ) :
						?>
						<div class="qa">
							<input type="text" name="custom[<?php echo (int) $i; ?>][q]" value="<?php echo esc_attr( $row['q'] ); ?>" placeholder="Question" maxlength="200">
							<textarea rows="2" name="custom[<?php echo (int) $i; ?>][a]" placeholder="Answer" maxlength="800"><?php echo esc_textarea( $row['a'] ); ?></textarea>
						</div>
					<?php endforeach; ?>
				</div>
				<p><button type="button" class="button" id="bw-add">Add another question</button></p>
			</div>
			<p><button type="submit" class="button button-primary">Save answers</button></p>
		</form>
	</div>
	<script>
	document.getElementById('bw-add').addEventListener('click', function () {
		var box = document.getElementById('bw-custom'), n = box.children.length, d = document.createElement('div');
		d.className = 'qa';
		d.innerHTML = '<input type="text" name="custom[' + n + '][q]" placeholder="Question" maxlength="200"><textarea rows="2" name="custom[' + n + '][a]" placeholder="Answer" maxlength="800"></textarea>';
		box.appendChild(d);
	});
	</script>
	<?php
}

add_action(
	'admin_post_bw_save_chat',
	function () {
		bw_admin_guard( 'bw_save_chat' );
		$base = bw_kb_base();
		$keys = array();
		$orig = array();
		foreach ( $base['services'] as $svc ) {
			foreach ( $svc['questions_and_answers'] as $qa ) {
				$keys[ bw_kb_key( $qa['question'] ) ] = true;
				$orig[ bw_kb_key( $qa['question'] ) ] = $qa['answer'];
			}
		}
		foreach ( $base['general_faq'] as $qa ) {
			$keys[ bw_kb_key( $qa['question'] ) ] = true;
			$orig[ bw_kb_key( $qa['question'] ) ] = $qa['answer'];
		}
		$in  = isset( $_POST['ans'] ) && is_array( $_POST['ans'] ) ? wp_unslash( $_POST['ans'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
		$out = array();
		foreach ( $in as $k => $v ) {
			$k = sanitize_key( $k );
			$v = trim( sanitize_textarea_field( $v ) );
			if ( isset( $keys[ $k ] ) && '' !== $v && $v !== $orig[ $k ] ) {
				$out[ $k ] = mb_substr( $v, 0, 800 );
			}
		}
		update_option( 'bw_chat_answers', $out );

		$custom = array();
		$cin    = isset( $_POST['custom'] ) && is_array( $_POST['custom'] ) ? wp_unslash( $_POST['custom'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
		foreach ( array_slice( $cin, 0, 40 ) as $row ) {
			$q = isset( $row['q'] ) ? mb_substr( sanitize_text_field( $row['q'] ), 0, 200 ) : '';
			$a = isset( $row['a'] ) ? mb_substr( trim( sanitize_textarea_field( $row['a'] ) ), 0, 800 ) : '';
			if ( '' !== $q && '' !== $a ) {
				$custom[] = array( 'q' => $q, 'a' => $a );
			}
		}
		update_option( 'bw_chat_custom', $custom );
		bw_admin_back( 'bridgewell-chat' );
	}
);
