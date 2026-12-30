<?php
/**
 * The branded thank-you email. Table layout with inline styles, because email apps ignore most modern CSS.
 *
 * @package Bridgewell
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param array $a first, service, when, extra.
 * @return array html and text.
 */
function bw_email_thanks( $a ) {
	$c      = bw_contact();
	$base   = BW_URI . '/assets/img/email/';
	$home   = home_url( '/' );
	$first  = $a['first'];
	$when   = $a['when'];
	$extra  = ! empty( $a['extra'] ) ? $a['extra'] : '';
	$svc    = ! empty( $a['service'] ) ? $a['service'] : '';
	$socials = array();
	foreach ( bw_social_links() as $k => $l ) {
		if ( 'whatsapp' !== $k && ! empty( $l['url'] ) ) {
			$socials[ $l['label'] ] = $l['url'];
		}
	}
	$steps = array(
		array( 'We read it', 'A real person reads your message. Nothing goes to a robot or a template.' ),
		array( 'We reply', 'You hear back ' . $when . ', with answers or a few questions to understand what you need.' ),
		array( 'We send a plan', 'If it is a project, you get a clear scope and price in writing before anything starts.' ),
	);

	$navy = '#051336';
	$blue = '#1d5cff';
	$ff   = "Montserrat,'Segoe UI',Arial,Helvetica,sans-serif";
	$fb   = "'Nunito Sans','Segoe UI',Arial,Helvetica,sans-serif";

	ob_start();
	?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><meta name="supported-color-schemes" content="light"><title>Thanks for reaching out to Bridgewell Digital</title><style>@media only screen and (max-width:480px){.px{padding-left:22px !important;padding-right:22px !important}.h1{font-size:24px !important}}</style></head>
<body style="margin:0;padding:0;background:#eef2fb;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#eef2fb;">We have your message and a real person will reply <?php echo esc_html( $when ); ?>.</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#eef2fb" style="background:#eef2fb;"><tr><td align="center" style="padding:28px 12px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;">

	<tr><td style="border-radius:18px 18px 0 0;overflow:hidden;" bgcolor="<?php echo $navy; ?>"><a href="<?php echo esc_url( $home ); ?>"><img src="<?php echo esc_url( $base . 'banner.png' ); ?>" width="600" height="200" alt="Bridgewell Digital" style="display:block;width:100%;max-width:600px;height:auto;border:0;"></a></td></tr>

	<tr><td class="px" bgcolor="#ffffff" style="background:#ffffff;padding:40px 40px 10px;font-family:<?php echo $fb; ?>;color:<?php echo $navy; ?>;">
		<h1 class="h1" style="margin:0 0 14px;font-family:<?php echo $ff; ?>;font-size:28px;line-height:1.2;font-weight:800;color:<?php echo $navy; ?>;letter-spacing:-0.5px;">Thanks, <?php echo esc_html( $first ); ?>. We&rsquo;ve got your message.</h1>
		<p style="margin:0 0 18px;font-size:16px;line-height:1.65;color:#33405f;">Thank you for getting in touch with Bridgewell Digital<?php echo $svc ? ' about <strong style="color:' . $navy . ';">' . esc_html( $svc ) . '</strong>' : ''; ?>. A real person will read it and reply <?php echo esc_html( $when ); ?>.</p>
		<?php if ( $extra ) : ?>
			<p style="margin:0 0 18px;font-size:16px;line-height:1.65;color:#33405f;"><?php echo nl2br( esc_html( $extra ) ); ?></p>
		<?php endif; ?>
	</td></tr>

	<tr><td class="px" bgcolor="#ffffff" style="background:#ffffff;padding:6px 40px 8px;font-family:<?php echo $fb; ?>;">
		<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f3f6ff" style="background:#f3f6ff;border-radius:14px;"><tr><td style="padding:22px 24px;">
			<p style="margin:0 0 14px;font-family:<?php echo $ff; ?>;font-size:15px;font-weight:700;color:<?php echo $navy; ?>;">What happens next</p>
			<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
			<?php foreach ( $steps as $i => $s ) : ?>
				<tr>
					<td width="38" valign="top" style="padding:0 0 <?php echo $i < 2 ? '14' : '0'; ?>px;"><table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td width="28" height="28" align="center" valign="middle" bgcolor="<?php echo $blue; ?>" style="background:<?php echo $blue; ?>;border-radius:14px;color:#ffffff;font-family:<?php echo $ff; ?>;font-size:13px;font-weight:700;line-height:28px;"><?php echo (int) ( $i + 1 ); ?></td></tr></table></td>
					<td valign="top" style="padding:0 0 <?php echo $i < 2 ? '14' : '0'; ?>px;font-size:15px;line-height:1.55;color:#33405f;"><strong style="color:<?php echo $navy; ?>;"><?php echo esc_html( $s[0] ); ?>.</strong> <?php echo esc_html( $s[1] ); ?></td>
				</tr>
			<?php endforeach; ?>
			</table>
		</td></tr></table>
	</td></tr>

	<tr><td class="px" bgcolor="#ffffff" style="background:#ffffff;padding:26px 40px 8px;font-family:<?php echo $fb; ?>;">
		<p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#33405f;">In a hurry? Message us on WhatsApp and we will pick it up there.</p>
		<a href="<?php echo esc_url( $c['whatsapp_url'] ); ?>" style="display:inline-block;margin:0 10px 10px 0;padding:14px 26px;background:<?php echo $blue; ?>;border-radius:999px;font-family:<?php echo $ff; ?>;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;">Chat on WhatsApp</a><a href="<?php echo esc_url( bw_url( 'portfolio' ) ); ?>" style="display:inline-block;margin:0 0 10px 0;padding:12px 22px;border:2px solid <?php echo $blue; ?>;border-radius:999px;font-family:<?php echo $ff; ?>;font-size:15px;font-weight:700;color:<?php echo $blue; ?>;text-decoration:none;">See our work</a>
	</td></tr>

	<tr><td class="px" bgcolor="#ffffff" style="background:#ffffff;padding:30px 40px 40px;font-family:<?php echo $fb; ?>;">
		<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e3e9f7;width:100%;"><tr>
			<td width="64" valign="middle" style="padding-top:24px;"><img src="<?php echo esc_url( $base . 'avatar.jpg' ); ?>" width="56" height="56" alt="Shanur Alam Shifat" style="display:block;width:56px;height:56px;border-radius:28px;border:0;"></td>
			<td valign="middle" style="padding-top:24px;font-size:14px;line-height:1.5;color:#33405f;">Talk soon,<br><strong style="font-family:<?php echo $ff; ?>;font-size:16px;color:<?php echo $navy; ?>;">Shanur Alam Shifat</strong><br>Founder, Bridgewell Digital</td>
		</tr></table>
	</td></tr>

	<tr><td bgcolor="<?php echo $navy; ?>" align="center" style="background:<?php echo $navy; ?>;border-radius:0 0 18px 18px;padding:28px 30px;font-family:<?php echo $fb; ?>;">
		<p style="margin:0 0 10px;font-family:<?php echo $ff; ?>;font-size:15px;font-weight:700;color:#ffffff;">Websites that work as hard as you do.</p>
		<p style="margin:0 0 14px;font-size:13px;line-height:1.6;color:#9fb0dc;">
			<a href="<?php echo esc_url( $home ); ?>" style="color:#9fb0dc;text-decoration:underline;">bridgewelldigital.com</a>
			<?php foreach ( $socials as $label => $url ) : ?>
				&nbsp;&middot;&nbsp;<a href="<?php echo esc_url( $url ); ?>" style="color:#9fb0dc;text-decoration:underline;"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</p>
		<p style="margin:0;font-size:12px;line-height:1.6;color:#7083b5;"><?php echo esc_html( $c['location'] ); ?><br>You are getting this because this email address was used on a form at <?php echo esc_html( preg_replace( '#^https?://#', '', untrailingslashit( $home ) ) ); ?>. If that was not you, you can ignore this email.</p>
	</td></tr>

</table>
</td></tr></table>
</body></html>
	<?php
	$html = ob_get_clean();

	$text  = "Hi $first,\n\nThank you for getting in touch with Bridgewell Digital" . ( $svc ? " about $svc" : '' ) . ". A real person will read it and reply $when.\n\n";
	$text .= $extra ? $extra . "\n\n" : '';
	$text .= "What happens next:\n";
	foreach ( $steps as $i => $s ) {
		$text .= ( $i + 1 ) . '. ' . $s[0] . '. ' . $s[1] . "\n";
	}
	$text .= "\nIn a hurry? WhatsApp us: " . $c['whatsapp_display'] . ' ' . $c['whatsapp_url'] . "\nSee our work: " . bw_url( 'portfolio' ) . "\n\nTalk soon,\nShanur Alam Shifat\nFounder, Bridgewell Digital\n" . $home . "\n\nYou are getting this because this email address was used on a form at " . $home . ". If that was not you, you can ignore this email.\n";

	return array( 'html' => $html, 'text' => $text );
}
