<?php
/**
 * Site header.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="loader" id="bw-loader" aria-hidden="true"><img alt="" width="480" height="270" decoding="async"></div>
<script>(function(){try{if(!matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('js-motion')}}catch(e){}})();</script>
<script>(function(){try{if(sessionStorage.getItem('bwSeen')||matchMedia('(prefers-reduced-motion: reduce)').matches||document.body.classList.contains('home')===false){return}var d=document.documentElement;d.classList.add('bw-loading');document.querySelector('#bw-loader img').src='<?php echo esc_js( BW_URI . '/assets/img/loader.webp' ); ?>';window.bwLoadStart=Date.now()}catch(e){}})();</script>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'bridgewell' ); ?></a>

<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( BW_URI . '/assets/img/logo-light.webp' ); ?>" alt="Bridgewell Digital" width="176" height="43">
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
			<span class="sr-only"><?php esc_html_e( 'Menu', 'bridgewell' ); ?></span>
			<span class="nav-toggle__bars" aria-hidden="true"></span>
		</button>

		<nav id="primary-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'bridgewell' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'bw_primary_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( bw_url( 'get-a-quote' ) ); ?>"><?php esc_html_e( 'Get a free quote', 'bridgewell' ); ?></a>
		</nav>
	</div>
	<noscript><style>.site-nav{display:block!important;position:static!important;box-shadow:none!important}.nav-toggle{display:none!important}</style></noscript>
</header>

<main id="main">
