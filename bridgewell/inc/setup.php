<?php
/**
 * Theme setup, assets, menus and small performance clean-ups.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
		);

		register_nav_menus(
			array(
				'primary' => __( 'Primary menu', 'bridgewell' ),
				'footer'  => __( 'Footer menu', 'bridgewell' ),
			)
		);

		add_image_size( 'bw-card', 800, 500, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = BW_DIR . '/assets/css/main.css';
		$js  = BW_DIR . '/assets/js/main.js';

		wp_enqueue_style( 'bridgewell', BW_URI . '/assets/css/main.css', array(), file_exists( $css ) ? filemtime( $css ) : BW_VERSION );
		wp_enqueue_script(
			'bridgewell',
			BW_URI . '/assets/js/main.js',
			array(),
			file_exists( $js ) ? filemtime( $js ) : BW_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		$chatjs = BW_DIR . '/assets/js/chat.js';
		wp_enqueue_script(
			'bridgewell-chat',
			BW_URI . '/assets/js/chat.js',
			array(),
			file_exists( $chatjs ) ? filemtime( $chatjs ) : BW_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		// The homepage is plain PHP markup, so skip the block editor styles there.
		if ( is_front_page() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	100
);

/**
 * Preload the two fonts used above the fold, set the browser colour,
 * and provide a favicon until a Site Icon is chosen in the Customizer.
 */
add_action(
	'wp_head',
	function () {
		$fonts = BW_URI . '/assets/fonts/';

		echo '<link rel="preload" href="' . esc_url( $fonts . 'montserrat-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		echo '<link rel="preload" href="' . esc_url( $fonts . 'nunito-sans-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		if ( is_page( 'thank-you' ) || is_page( 'panel' ) ) {
			echo '<meta name="robots" content="noindex,nofollow">' . "\n";
		}
		echo '<meta name="theme-color" content="#051336">' . "\n";

		if ( ! has_site_icon() ) {
			$img = BW_URI . '/assets/img/';
			echo '<link rel="icon" href="' . esc_url( $img . 'favicon.ico' ) . '" sizes="48x48">' . "\n";
			echo '<link rel="icon" href="' . esc_url( $img . 'favicon-32.png' ) . '" type="image/png" sizes="32x32">' . "\n";
			echo '<link rel="icon" href="' . esc_url( $img . 'favicon-192.png' ) . '" type="image/png" sizes="192x192">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'favicon-180.png' ) . '">' . "\n";
		}
	},
	1
);

// Remove emoji scripts, the oEmbed script and a few head tags nobody needs.
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	}
);

add_action(
	'wp_footer',
	function () {
		wp_dequeue_script( 'wp-embed' );
	}
);

/**
 * Fallback menu, used until menus are created in Appearance > Menus.
 * Marks the current page and lists the six services under "Services".
 */
function bw_primary_menu_fallback() {
	$request = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$items   = array(
		'home'      => array( 'Home', '' ),
		'about'     => array( 'About', 'about' ),
		'services'  => array( 'Services', 'services' ),
		'portfolio' => array( 'Portfolio', 'portfolio' ),
		'pricing'   => array( 'Pricing', 'pricing' ),
		'blog'      => array( 'Blog', 'blog' ),
		'contact'   => array( 'Contact', 'contact' ),
	);

	echo '<ul id="menu-primary" class="menu">';
	foreach ( $items as $key => $item ) {
		list( $label, $path ) = $item;
		$is_current           = ( '' === $path ) ? ( '' === $request ) : ( 0 === strpos( $request, $path ) );
		$classes              = 'menu-item' . ( $is_current ? ' current-menu-item' : '' ) . ( 'services' === $key ? ' menu-item-has-children' : '' );

		echo '<li class="' . esc_attr( $classes ) . '"><a href="' . esc_url( bw_url( $path ) ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';

		if ( 'services' === $key ) {
			echo '<ul class="sub-menu">';
			foreach ( bw_services() as $service ) {
				echo '<li class="menu-item"><a href="' . esc_url( bw_url( 'services/' . $service['slug'] ) ) . '">' . esc_html( $service['title'] ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}
