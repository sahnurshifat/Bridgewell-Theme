<?php
/**
 * Central business details and content lists.
 * Change contact details in Appearance > Customize > Business details.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The six services. Slugs match the service page URLs.
 *
 * @return array[]
 */
function bw_services() {
	return array(
		array(
			'slug'  => 'website-development',
			'title' => 'Custom Website Development',
			'desc'  => 'Fast, mobile-friendly websites built from scratch, not squeezed into a template.',
			'icon'  => 'code',
		),
		array(
			'slug'  => 'ui-ux-design',
			'title' => 'UI/UX and Web Design',
			'desc'  => 'Clear, good-looking designs that make it easy for visitors to say yes.',
			'icon'  => 'layout',
		),
		array(
			'slug'  => 'business-portfolio',
			'title' => 'Business Portfolio and Link-in-Bio Pages',
			'desc'  => 'One neat page that holds your links, your work and your contact details.',
			'icon'  => 'card',
		),
		array(
			'slug'  => 'seo',
			'title' => 'SEO',
			'desc'  => 'Get found on Google by the people who are already looking for you.',
			'icon'  => 'search',
		),
		array(
			'slug'  => 'social-media-marketing',
			'title' => 'Social Media Marketing',
			'desc'  => 'Steady posting and campaigns that sound like you, written for real people.',
			'icon'  => 'megaphone',
		),
		array(
			'slug'  => 'branding-design',
			'title' => 'Branding and Graphic Design',
			'desc'  => 'Logos, colours and social graphics that make you look like one brand.',
			'icon'  => 'pencil',
		),
	);
}

/**
 * Contact details, editable in the Customizer.
 *
 * @return array
 */
/**
 * Values saved on the Bridgewell > Site info admin screen (empty array until saved).
 */
function bw_site_opt( $key, $default = '' ) {
	$o = get_option( 'bw_site', array() );
	return ( is_array( $o ) && isset( $o[ $key ] ) && '' !== $o[ $key ] ) ? $o[ $key ] : $default;
}

function bw_contact() {
	$whatsapp_display = bw_site_opt( 'whatsapp', get_theme_mod( 'bw_whatsapp', '+880 1410 408542' ) );
	$whatsapp_digits  = preg_replace( '/\D+/', '', $whatsapp_display );
	$email            = sanitize_email( bw_site_opt( 'email', get_theme_mod( 'bw_email', 'hello@bridgewelldigital.com' ) ) );

	return array(
		'email'            => $email,
		'whatsapp_display' => $whatsapp_display,
		'whatsapp_url'     => 'https://wa.me/' . $whatsapp_digits . '?text=' . rawurlencode( "Hi Bridgewell Digital, I'd like to talk about a project." ),
		'location'         => bw_site_opt( 'location', 'Dhaka, Bangladesh' ),
	);
}

/**
 * Default About text. Used on the homepage until the text is changed in
 * Appearance > Customize > Business details.
 *
 * @return string
 */
function bw_default_about_text() {
	return "Bridgewell Digital started with a simple belief: a good website should feel like a handshake, not a hurdle. We are a small Dhaka studio that builds websites, brands and online growth for businesses around the world. You will always talk to the people doing the work, get honest advice in plain English, and see a clear plan and price before we start. We only call a project finished when you are proud to put your name on it.";
}

function bw_founder() {
	return array(
		'name'  => 'Shanur Alam Shifat',
		'title' => 'Founder',
	);
}

/**
 * Link to one of the site's pages by path, e.g. bw_url( 'about' ).
 *
 * @param string $path Page path without slashes.
 * @return string
 */
function bw_url( $path = '' ) {
	return home_url( '/' . trim( $path, '/' ) . ( '' === trim( $path, '/' ) ? '' : '/' ) );
}

/**
 * Social links shown in the footer. WhatsApp always shows; the others
 * appear only once a URL is entered in Customizer > Business details.
 */
function bw_social_links() {
	$bw    = bw_contact();
	$links = array(
		'whatsapp' => array( 'label' => 'WhatsApp', 'url' => $bw['whatsapp_url'] ),
	);
	$nets  = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'x'         => 'X',
	);
	foreach ( $nets as $key => $label ) {
		$url = bw_site_opt( $key, get_theme_mod( 'bw_social_' . $key, bw_default_social( $key ) ) );
		if ( $url ) {
			$links[ $key ] = array( 'label' => $label, 'url' => $url );
		}
	}
	return $links;
}

function bw_default_social( $key ) {
	$defaults = array(
		'facebook'  => 'https://www.facebook.com/bridgewell.digital',
		'instagram' => 'https://www.instagram.com/bridgewell_digital/',
		'x'         => 'https://x.com/Bridgewelldigi',
	);
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Founder photo: the Customizer upload if set, otherwise the bundled photo.
 */
function bw_founder_photo( $class = 'about__img', $eager = false ) {
	$id = (int) bw_site_opt( 'about_photo', 0 );
	if ( ! $id ) {
		$id = (int) get_theme_mod( 'bw_about_photo', 0 );
	}
	if ( $id ) {
		$html = wp_get_attachment_image( $id, 'large', false, array( 'class' => $class, 'loading' => $eager ? 'eager' : 'lazy', 'decoding' => 'async' ) );
		if ( $html ) {
			return $html;
		}
	}
	return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( get_template_directory_uri() . '/assets/img/founder.webp' ) . '" alt="' . esc_attr( 'Shanur Alam Shifat, Founder of Bridgewell Digital' ) . '" width="1400" height="1024" loading="' . ( $eager ? 'eager' : 'lazy' ) . '" decoding="async">';
}

/**
 * Availability line. Status and text come from Bridgewell > Site info.
 *
 * @return array{status:string,text:string}
 */
function bw_availability() {
	$status = bw_site_opt( 'availability', 'open' );
	$texts  = array(
		'open'   => 'Taking new projects',
		'busy'   => 'Fully booked, taking enquiries for later',
		'closed' => '',
	);
	$status = isset( $texts[ $status ] ) ? $status : 'open';
	return array(
		'status' => $status,
		'text'   => bw_site_opt( 'availability_text', $texts[ $status ] ),
	);
}

/**
 * Reading time in minutes for the current post.
 */
function bw_reading_time( $post_id = 0 ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}
