<?php
/**
 * Enqueue front-end and editor stylesheets and scripts.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end CSS and JS.
 */
function surmag_enqueue_frontend_assets() {
	wp_enqueue_style(
		'surmag-fonts',
		SURMAG_URI . '/assets/css/fonts.css',
		array(),
		SURMAG_VERSION
	);

	wp_enqueue_style(
		'surmag-main',
		SURMAG_URI . '/assets/css/main.css',
		array( 'surmag-fonts' ),
		SURMAG_VERSION
	);

	wp_enqueue_style(
		'surmag-style',
		get_stylesheet_uri(),
		array( 'surmag-main' ),
		SURMAG_VERSION
	);

	if ( is_rtl() ) {
		wp_enqueue_style(
			'surmag-rtl',
			SURMAG_URI . '/rtl.css',
			array( 'surmag-style' ),
			SURMAG_VERSION
		);
	}

	wp_enqueue_script(
		'surmag-main-js',
		SURMAG_URI . '/assets/js/main.js',
		array(),
		SURMAG_VERSION,
		true
	);

	wp_localize_script(
		'surmag-main-js',
		'surmagData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'surmag_ajax_nonce' ),
			'homeUrl' => home_url( '/' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'surmag_enqueue_frontend_assets' );

/**
 * Ensure block editor canvas and Site Editor always load Vazir fonts cleanly.
 */
function surmag_enqueue_editor_assets() {
	wp_enqueue_style(
		'surmag-fonts-editor',
		SURMAG_URI . '/assets/css/fonts.css',
		array(),
		SURMAG_VERSION
	);
}
add_action( 'enqueue_block_editor_assets', 'surmag_enqueue_editor_assets' );

/**
 * Enqueue editorial metabox assets on post edit screens.
 *
 * @param string $hook Current admin page hook suffix.
 */
function surmag_enqueue_admin_assets( $hook ) {
	if ( false !== strpos( (string) $hook, 'surmag-inbox' ) ) {
		wp_enqueue_style(
			'surmag-fonts-admin',
			SURMAG_URI . '/assets/css/fonts.css',
			array(),
			SURMAG_VERSION
		);

		wp_enqueue_style(
			'surmag-admin-inbox',
			SURMAG_URI . '/assets/css/admin-inbox.css',
			array( 'surmag-fonts-admin' ),
			SURMAG_VERSION
		);

		wp_enqueue_script(
			'surmag-admin-inbox',
			SURMAG_URI . '/assets/js/admin-inbox.js',
			array(),
			SURMAG_VERSION,
			true
		);

		wp_localize_script(
			'surmag-admin-inbox',
			'surmagInboxData',
			array(
				'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'surmag_inbox_nonce' ),
				'inboxUrl'   => admin_url( 'admin.php?page=surmag-inbox' ),
			)
		);
		return;
	}

	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'post' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_style(
		'surmag-admin-metabox',
		SURMAG_URI . '/assets/css/admin-metabox.css',
		array(),
		SURMAG_VERSION
	);

	wp_enqueue_script(
		'surmag-admin-metabox',
		SURMAG_URI . '/assets/js/admin-metabox.js',
		array(),
		SURMAG_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'surmag_enqueue_admin_assets' );
