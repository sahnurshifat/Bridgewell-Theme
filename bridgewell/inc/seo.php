<?php
/**
 * Built-in SEO basics. Every part switches itself off when Rank Math or Yoast is active,
 * so the two never print the same tag twice.
 *
 * @package Bridgewell
 */

defined( 'ABSPATH' ) || exit;

function bw_seo_fallback_on() {
	return ! ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) );
}

/** Page descriptions by page slug. Service pages use the service text from bw_services(). */
function bw_seo_descriptions() {
	return array(
		'home'             => 'Bridgewell Digital is a Dhaka studio building fast, custom websites, brands and online growth for businesses around the world. Plain English, fair prices.',
		'about'            => 'Meet Bridgewell Digital, a small Dhaka studio. You talk to the people doing the work and get a clear plan and price before we start.',
		'portfolio'        => 'Demo builds from Bridgewell Digital: websites, portfolio pages and brand work made to show how we design and build.',
		'pricing'          => 'Starting prices for websites, UI/UX design, portfolio pages, SEO, social media and branding from Bridgewell Digital. Final price confirmed in writing.',
		'faq'              => 'Answers to common questions about working with Bridgewell Digital: process, payment, revisions, hosting and support.',
		'contact'          => 'Talk to Bridgewell Digital by WhatsApp, email or the contact form. We reply in plain English.',
		'get-a-quote'      => 'Tell us what you need in four short steps and get a clear scope and price for your website, design, SEO or branding project.',
		'services'         => 'Websites, UI/UX design, portfolio pages, SEO, social media and branding from one small studio.',
		'blog'             => 'Plain-English guides on websites, SEO and getting more from your online presence, from Bridgewell Digital.',
		'privacy-policy'   => 'How Bridgewell Digital collects, uses and protects your personal information.',
		'terms-of-service' => 'The terms for working with Bridgewell Digital.',
		'cookie-policy'    => 'How Bridgewell Digital uses cookies and how you can control them.',
	);
}

function bw_seo_current_description() {
	$map = bw_seo_descriptions();
	if ( is_front_page() ) {
		return $map['home'];
	}
	if ( is_home() ) {
		return $map['blog'];
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $map[ $slug ] ) ) {
			return $map[ $slug ];
		}
		foreach ( bw_services() as $s ) {
			if ( $s['slug'] === $slug ) {
				return $s['desc'] . ' From Bridgewell Digital, Dhaka.';
			}
		}
	}
	return '';
}

function bw_seo_current_url() {
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return get_permalink( (int) get_option( 'page_for_posts' ) );
	}
	return home_url( '/' );
}

/* ---------- Description, canonical, Open Graph, Twitter ---------- */

add_action(
	'wp_head',
	function () {
		if ( ! bw_seo_fallback_on() || is_404() || is_search() ) {
			return;
		}
		$desc = bw_seo_current_description();
		if ( is_singular( 'post' ) ) {
			// Posts: the panel's own description logic (panel-posts.php) handles the tag.
			$desc = '';
		}
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		$url   = bw_seo_current_url();
		$title = wp_get_document_title();
		$img   = BW_URI . '/assets/img/og-default.jpg';
		if ( is_singular() && has_post_thumbnail() ) {
			$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' );
			$img   = $thumb ? $thumb : $img;
		}
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:site_name" content="Bridgewell Digital">' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		if ( $desc ) {
			echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	2
);

/* ---------- Organization and WebSite data on the home page ---------- */

add_action(
	'wp_head',
	function () {
		if ( ! bw_seo_fallback_on() || ! is_front_page() ) {
			return;
		}
		$c     = bw_contact();
		$same  = array();
		foreach ( bw_social_links() as $key => $l ) {
			if ( 'whatsapp' !== $key && ! empty( $l['url'] ) ) {
				$same[] = $l['url'];
			}
		}
		$tp = function_exists( 'bw_trustpilot' ) ? bw_trustpilot() : array();
		if ( $tp ) {
			$same[] = $tp['profile'];
		}
		$data = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				array(
					'@type'     => 'ProfessionalService',
					'@id'       => home_url( '/#org' ),
					'name'      => 'Bridgewell Digital',
					'url'       => home_url( '/' ),
					'logo'      => BW_URI . '/assets/img/logo-light.png',
					'image'     => BW_URI . '/assets/img/og-default.jpg',
					'email'     => $c['email'],
					'founder'   => array( '@type' => 'Person', 'name' => 'Shanur Alam Shifat' ),
					'address'   => array( '@type' => 'PostalAddress', 'addressLocality' => 'Dhaka', 'addressCountry' => 'BD' ),
					'areaServed' => 'Worldwide',
					'sameAs'    => $same,
				),
				array(
					'@type'     => 'WebSite',
					'@id'       => home_url( '/#site' ),
					'url'       => home_url( '/' ),
					'name'      => 'Bridgewell Digital',
					'publisher' => array( '@id' => home_url( '/#org' ) ),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	},
	3
);

/* ---------- Never index search results, the thank-you page or the panel ---------- */

add_action(
	'wp_head',
	function () {
		if ( bw_seo_fallback_on() && ( is_search() || is_404() ) ) {
			echo '<meta name="robots" content="noindex,follow">' . "\n";
		}
	},
	1
);

/* ---------- robots.txt: keep crawlers out of the private areas ---------- */

add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( ! $public ) {
			return $output;
		}
		$extra  = "Disallow: /panel/\nDisallow: /thank-you/\nDisallow: /?s=\nDisallow: /search/\n";
		$output = preg_replace( '/(User-agent: \*\s*\n)/', '$1' . $extra, $output, 1 );
		return $output . "\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
	},
	10,
	2
);
