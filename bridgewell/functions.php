<?php
/**
 * Bridgewell theme bootstrap.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BW_VERSION', '0.20.0' );
define( 'BW_DIR', get_template_directory() );
define( 'BW_URI', get_template_directory_uri() );

require_once BW_DIR . '/inc/config.php';
require_once BW_DIR . '/inc/icons.php';
require_once BW_DIR . '/inc/brand-icons.php';
require_once BW_DIR . '/inc/projects.php';
require_once BW_DIR . '/inc/service-content.php';
require_once BW_DIR . '/inc/service-art.php';
require_once BW_DIR . '/inc/security.php';
require_once BW_DIR . '/inc/seo.php';
require_once BW_DIR . '/inc/consent.php';
require_once BW_DIR . '/inc/tools.php';
require_once BW_DIR . '/inc/email.php';
require_once BW_DIR . '/inc/leads.php';
require_once BW_DIR . '/inc/faq-content.php';
require_once BW_DIR . '/inc/legal-content.php';
require_once BW_DIR . '/inc/admin.php';
require_once BW_DIR . '/inc/panel.php';
require_once BW_DIR . '/inc/panel-posts.php';
require_once BW_DIR . '/inc/panel-projects.php';
require_once BW_DIR . '/inc/setup.php';
require_once BW_DIR . '/inc/customizer.php';
