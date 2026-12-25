<?php
/**
 * Custom Gutenberg Blocks registration for SurMag.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom Gutenberg block category for SurMag.
 *
 * @param array $categories Existing categories.
 * @return array
 */
function surmag_register_block_category( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'surmag',
			'title' => 'بلوک‌های مجله سورمگ',
			'icon'  => 'location-alt',
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'surmag_register_block_category', 10, 1 );

/**
 * Register shared editor script and all blocks inside /blocks/*.
 */
function surmag_register_custom_blocks() {
	wp_register_script(
		'surmag-blocks-editor',
		SURMAG_URI . '/assets/js/blocks-editor.js',
		array(
			'wp-blocks',
			'wp-element',
			'wp-block-editor',
			'wp-components',
			'wp-rich-text',
			'wp-server-side-render',
			'wp-data',
			'wp-i18n',
		),
		SURMAG_VERSION,
		true
	);

	$categories = get_categories(
		array(
			'hide_empty' => false,
		)
	);

	$cat_options = array(
		array(
			'label' => 'همه دسته‌بندی‌ها',
			'value' => '',
		),
	);

	foreach ( $categories as $cat ) {
		if ( 'uncategorized' === $cat->slug ) {
			continue;
		}
		$cat_options[] = array(
			'label' => $cat->name,
			'value' => $cat->slug,
		);
	}

	wp_localize_script(
		'surmag-blocks-editor',
		'surmagEditorData',
		array(
			'themeUri'      => SURMAG_URI,
			'categories'    => $cat_options,
			'defaultImages' => array(
				'hero'           => SURMAG_URI . '/assets/images/hero/hero-main.jpg',
				'organization'   => SURMAG_URI . '/assets/images/organization/organization-main.jpg',
				'aboutTeam'      => SURMAG_URI . '/assets/images/general/about-team.jpg',
				'hydrography'    => SURMAG_URI . '/assets/images/fields/hydrography.jpg',
				'geodesy'        => SURMAG_URI . '/assets/images/fields/geodesy.jpg',
				'photogrammetry' => SURMAG_URI . '/assets/images/fields/photogrammetry.jpg',
				'remoteSensing'  => SURMAG_URI . '/assets/images/fields/remote-sensing.jpg',
				'gis'            => SURMAG_URI . '/assets/images/fields/gis.jpg',
			),
			'iconChoices'   => array(
				array( 'label' => 'سازمان نقشه‌برداری', 'value' => 'organization' ),
				array( 'label' => 'هیدروگرافی', 'value' => 'hydrography' ),
				array( 'label' => 'ژئودزی', 'value' => 'geodesy' ),
				array( 'label' => 'فتوگرامتری', 'value' => 'photogrammetry' ),
				array( 'label' => 'سنجش از دور', 'value' => 'remote-sensing' ),
				array( 'label' => 'سیستم اطلاعات مکانی (GIS)', 'value' => 'gis' ),
				array( 'label' => 'مکان / آدرس', 'value' => 'location' ),
				array( 'label' => 'تلفن', 'value' => 'phone' ),
				array( 'label' => 'ایمیل', 'value' => 'email' ),
				array( 'label' => 'ساعت / زمان', 'value' => 'clock' ),
			),
		)
	);

	$block_dirs = glob( SURMAG_DIR . '/blocks/*', GLOB_ONLYDIR );
	if ( empty( $block_dirs ) ) {
		return;
	}

	foreach ( $block_dirs as $block_dir ) {
		if ( file_exists( $block_dir . '/block.json' ) ) {
			register_block_type( $block_dir );
		}
	}
}
add_action( 'init', 'surmag_register_custom_blocks' );
