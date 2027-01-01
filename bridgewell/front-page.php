<?php
/**
 * Homepage.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/services' );
get_template_part( 'template-parts/home/band' );
get_template_part( 'template-parts/home/process' );
get_template_part( 'template-parts/home/reach' );
get_template_part( 'template-parts/home/about' );
get_template_part( 'template-parts/home/trust' );
get_template_part( 'template-parts/home/cta' );

get_footer();
