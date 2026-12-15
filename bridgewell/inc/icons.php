<?php
/**
 * Inline SVG icons (stroke style, inherit text colour).
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name Icon name.
 * @param int    $size Width and height in px.
 * @return string Safe SVG markup (static strings only).
 */
function bw_icon( $name, $size = 24 ) {
	$paths = array(
		'code'      => '<polyline points="8 6 3 12 8 18"/><polyline points="16 6 21 12 16 18"/><line x1="14" y1="4" x2="10" y2="20"/>',
		'layout'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="9" x2="9" y2="20"/>',
		'card'      => '<rect x="5" y="3" width="14" height="18" rx="3"/><circle cx="12" cy="9" r="2"/><line x1="8.5" y1="14" x2="15.5" y2="14"/><line x1="8.5" y1="17.5" x2="15.5" y2="17.5"/>',
		'search'    => '<circle cx="11" cy="11" r="6.5"/><line x1="20" y1="20" x2="15.8" y2="15.8"/>',
		'megaphone' => '<path d="M3 11v2a1 1 0 0 0 1 1h3l8 4V6L7 10H4a1 1 0 0 0-1 1z"/><path d="M18.5 9a4 4 0 0 1 0 6"/><path d="M7 14l1.2 5h2.3l-1-4.6"/>',
		'pencil'    => '<path d="M4 20l1-4L16.5 4.5a2 2 0 0 1 3 3L8 19z"/><line x1="14" y1="7" x2="17" y2="10"/>',
		'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c3 3 3 15 0 18"/><path d="M12 3c-3 3-3 15 0 18"/>',
		'pin'       => '<path d="M12 21s-6.5-6-6.5-11a6.5 6.5 0 0 1 13 0c0 5-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'chat'      => '<path d="M4 5h16v11H9l-5 4z"/>',
		'arrow'     => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$size = (int) $size;

	return '<svg class="icon icon--' . $name . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}
