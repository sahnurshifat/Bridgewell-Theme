<?php
/**
 * Hand-designed icons: six services and five social networks.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_service_icons() {
	return array(
		'website-development' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 6.5C3 5.11929 4.11929 4 5.5 4H18.5C19.8807 4 21 5.11929 21 6.5V17.5C21 18.8807 19.8807 20 18.5 20H13.5" stroke="#051336" stroke-width="1.85" stroke-linecap="square"/><path d="M3 9H21" stroke="#051336" stroke-width="1.85"/><path d="M6.5 13L9.5 15.5L6.5 18" stroke="#1D5CFF" stroke-width="2" stroke-linecap="square"/><path d="M11.5 18H16" stroke="#00D2FF" stroke-width="2" stroke-linecap="square"/><rect x="5.5" y="6" width="1.5" height="1.5" fill="#1D5CFF"/><rect x="8.5" y="6" width="1.5" height="1.5" fill="#00D2FF"/></svg>',
		'ui-ux-design' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.5" y="3.5" width="7" height="17" rx="1.5" stroke="#051336" stroke-width="1.85"/><rect x="13.5" y="3.5" width="7" height="8.5" rx="1.5" fill="#1D5CFF" fill-opacity="0.14" stroke="#1D5CFF" stroke-width="1.85"/><path d="M13.5 15.5H20.5V19C20.5 19.8284 19.8284 20.5 19 20.5H13.5V15.5Z" stroke="#051336" stroke-width="1.85"/><path d="M6 7.5H8" stroke="#00D2FF" stroke-width="2" stroke-linecap="square"/></svg>',
		'business-portfolio' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.5 3H16L18.5 5.5V21H5.5V3Z" stroke="#051336" stroke-width="1.85" stroke-linejoin="miter"/><rect x="8.5" y="6.5" width="4" height="4" fill="#1D5CFF"/><path d="M8.5 13.5H15.5" stroke="#1D5CFF" stroke-width="2" stroke-linecap="square"/><path d="M8.5 17H13.5" stroke="#00D2FF" stroke-width="2" stroke-linecap="square"/></svg>',
		'seo' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.5 10.5C17.5 14.366 14.366 17.5 10.5 17.5C6.63401 17.5 3.5 14.366 3.5 10.5C3.5 6.63401 6.63401 3.5 10.5 3.5" stroke="#051336" stroke-width="1.85" stroke-linecap="square"/><path d="M16 16L20.5 20.5" stroke="#051336" stroke-width="2" stroke-linecap="square"/><path d="M8 12.5L11.5 9L14 11L19 5.5" stroke="#1D5CFF" stroke-width="2" stroke-linecap="square"/><path d="M15.5 5.5H19V9" stroke="#00D2FF" stroke-width="2" stroke-linecap="square"/></svg>',
		'social-media-marketing' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="7" cy="17" r="2.5" fill="#1D5CFF"/><path d="M7 11.5C10.0376 11.5 12.5 13.9624 12.5 17" stroke="#00D2FF" stroke-width="2" stroke-linecap="square"/><path d="M7 6.5C12.799 6.5 17.5 11.201 17.5 17" stroke="#1D5CFF" stroke-width="2" stroke-linecap="square"/><path d="M3.5 3.5H20.5V20.5" stroke="#051336" stroke-width="1.85" stroke-linecap="square"/></svg>',
		'branding-design' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 4H13.5C16.5376 4 19 6.46243 19 9.5C19 12.5376 16.5376 15 13.5 15H5V4Z" stroke="#051336" stroke-width="1.85"/><path d="M5 20C5 14.4772 9.47715 10 15 10H19V14.5C19 17.5376 16.5376 20 13.5 20H5Z" fill="#1D5CFF" fill-opacity="0.16" stroke="#1D5CFF" stroke-width="1.85"/><rect x="17.5" y="8.5" width="3" height="3" fill="#00D2FF"/></svg>',
	);
}

function bw_social_icons() {
	return array(
		'whatsapp' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 13.68 3.988 15.246 4.83 16.564L3.75 20.25L7.56 19.198C8.865 20.024 10.412 20.5 12.07 20.5C16.727 20.5 20.5 16.694 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/><path d="M9.2 9.3C9.2 12.3 11.7 14.8 14.7 14.8L15.7 13.5L14 12.4L13.1 13.2C12 12.6 11.4 12 10.8 10.9L11.6 10L10.5 8.3L9.2 9.3Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="miter"/></svg>',
		'facebook' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.5" y="3.5" width="17" height="17" rx="3" stroke="currentColor" stroke-width="1.8"/><path d="M15.25 8H13.75C12.5074 8 11.5 9.00736 11.5 10.25V20.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/><path d="M9.25 13H14.75" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg>',
		'instagram' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.5" y="3.5" width="17" height="17" rx="4" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.6" stroke="currentColor" stroke-width="1.8"/><rect x="16.3" y="6.5" width="1.6" height="1.6" fill="currentColor"/></svg>',
		'linkedin' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.5" y="3.5" width="17" height="17" rx="3" stroke="currentColor" stroke-width="1.8"/><path d="M8.25 11.25V16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/><rect x="7.4" y="7.4" width="1.7" height="1.7" fill="currentColor"/><path d="M11.75 16.5V13.25C11.75 12.0074 12.7574 11 14 11C15.2426 11 16.25 12.0074 16.25 13.25V16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg>',
		'x' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 4.5L10.7 12.8L4.5 19.5H6.3L11.5 13.9L15.7 19.5H19.5L13.1 10.9L18.9 4.5H17.1L12.3 9.7L8.4 4.5H4.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="miter"/></svg>',
	);
}

function bw_service_icon( $slug ) {
	$all = bw_service_icons();
	return isset( $all[ $slug ] ) ? str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" ', $all[ $slug ] ) : '';
}

function bw_social_icon( $key ) {
	$all = bw_social_icons();
	return isset( $all[ $key ] ) ? str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" ', $all[ $key ] ) : '';
}
