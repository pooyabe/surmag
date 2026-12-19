<?php
/**
 * Block Patterns category registration for SurMag.
 * Individual patterns live in /patterns/*.php and are auto-discovered by WordPress.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register SurMag pattern categories.
 */
function surmag_register_pattern_categories() {
	register_block_pattern_category(
		'surmag-magazine',
		array(
			'label' => 'سورمگ: بخش‌های مجله و صفحه اصلی',
		)
	);

	register_block_pattern_category(
		'surmag-pages',
		array(
			'label' => 'سورمگ: قالب‌های آماده برگه‌ها',
		)
	);

	register_block_pattern_category(
		'surmag-articles',
		array(
			'label' => 'سورمگ: المان‌های داخل مقاله و آموزش',
		)
	);
}
add_action( 'init', 'surmag_register_pattern_categories' );
