<?php
/**
 * SurMag (سورمگ) WordPress Block Theme Bootstrapper
 *
 * @package SurMag
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SURMAG_VERSION', '2.0.0' );
define( 'SURMAG_DIR', get_template_directory() );
define( 'SURMAG_URI', get_template_directory_uri() );

require_once SURMAG_DIR . '/inc/helpers.php';
require_once SURMAG_DIR . '/inc/setup.php';
require_once SURMAG_DIR . '/inc/enqueue.php';
require_once SURMAG_DIR . '/inc/blocks.php';
require_once SURMAG_DIR . '/inc/patterns.php';
require_once SURMAG_DIR . '/inc/forms-handler.php';
require_once SURMAG_DIR . '/inc/setup-content.php';
require_once SURMAG_DIR . '/inc/admin-inbox.php';
require_once SURMAG_DIR . '/inc/admin-page.php';
