<?php
/**
 * Theme setup, supports, post meta, editorial metaboxes, and core block enhancements.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Initialize core theme features.
 */
function surmag_theme_setup() {
	load_theme_textdomain( 'surmag', SURMAG_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'menus' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 128,
			'width'       => 128,
			'flex-height' => true,
			'flex-width'  => true,
			'unlink-homepage-logo' => false,
		)
	);

	add_editor_style(
		array(
			'assets/css/fonts.css',
			'assets/css/main.css',
			'assets/css/editor.css',
		)
	);

	add_image_size( 'surmag-hero', 1200, 675, true );
	add_image_size( 'surmag-card', 720, 450, true );
	add_image_size( 'surmag-thumb', 240, 160, true );

	register_nav_menus(
		array(
			'primary'          => 'منوی اصلی بالای صفحه',
			'footer-sections'  => 'فوتر: بخش‌های مجله',
			'footer-fields'    => 'فوتر: گرایش‌های تخصصی',
			'footer-editorial' => 'فوتر: تحریریه و ارتباط',
		)
	);
}
add_action( 'after_setup_theme', 'surmag_theme_setup' );

/**
 * Register SurMag post meta fields and expose them to REST/Gutenberg.
 */
function surmag_register_post_meta() {
	$meta_fields = array(
		'_surmag_reading_time' => array(
			'type'    => 'string',
			'default' => '',
		),
		'_surmag_difficulty'   => array(
			'type'    => 'string',
			'default' => '',
		),
		'_surmag_tools'        => array(
			'type'    => 'string',
			'default' => '',
		),
		'_surmag_source'       => array(
			'type'    => 'string',
			'default' => '',
		),
		'_surmag_source_url'   => array(
			'type'    => 'string',
			'default' => '',
		),
		'_surmag_featured'     => array(
			'type'    => 'boolean',
			'default' => false,
		),
	);

	foreach ( $meta_fields as $key => $config ) {
		register_post_meta(
			'post',
			$key,
			array(
				'type'              => $config['type'],
				'single'            => true,
				'default'           => $config['default'],
				'show_in_rest'      => true,
				'sanitize_callback' => 'boolean' === $config['type']
					? 'rest_sanitize_boolean'
					: ( '_surmag_source_url' === $key
						? 'esc_url_raw'
						: ( 'integer' === $config['type'] ? 'absint' : 'sanitize_text_field' ) ),
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'surmag_register_post_meta' );

/**
 * Provide default SurMag SVG logo whenever core/site-logo has no custom_logo uploaded.
 * Allows seamless manual replacement via Site Editor or Customizer at any time.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block array.
 * @return string
 */
function surmag_fallback_site_logo( $block_content, $block ) {
	if ( '' !== trim( $block_content ) ) {
		return $block_content;
	}

	$width = isset( $block['attrs']['width'] ) ? absint( $block['attrs']['width'] ) : 46;
	$width = $width > 0 ? $width : 46;

	$logo_url  = esc_url( SURMAG_URI . '/assets/images/logo/logo.svg' );
	$home_url  = esc_url( home_url( '/' ) );
	$site_name = esc_attr( get_bloginfo( 'name' ) ?: 'سورمگ' );

	return sprintf(
		'<div class="wp-block-site-logo surmag-default-logo"><a href="%1$s" class="custom-logo-link" rel="home"><img width="%2$d" height="%2$d" src="%3$s" class="custom-logo" alt="%4$s" decoding="async" /></a></div>',
		$home_url,
		$width,
		$logo_url,
		$site_name
	);
}
add_filter( 'render_block_core/site-logo', 'surmag_fallback_site_logo', 10, 2 );

/**
 * Allow administrators to upload SVG logos cleanly if desired.
 *
 * @param array $mimes Allowed MIME types.
 * @return array
 */
function surmag_allow_svg_for_admins( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'surmag_allow_svg_for_admins' );

/**
 * Add an Editorial Metadata box to standard Posts in WP Admin/Block Editor.
 */
function surmag_add_editorial_metabox() {
	add_meta_box(
		'surmag_editorial_meta',
		'مشخصات تحریریه سورمگ (ویژه مجله، خبر و آموزش)',
		'surmag_render_editorial_metabox',
		'post',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'surmag_add_editorial_metabox' );

/**
 * Render Editorial Meta Box fields.
 *
 * @param WP_Post $post Current post object.
 */
function surmag_render_editorial_metabox( $post ) {
	wp_nonce_field( 'surmag_editorial_meta_save', 'surmag_editorial_meta_nonce' );

	$reading_time = get_post_meta( $post->ID, '_surmag_reading_time', true );
	$difficulty   = get_post_meta( $post->ID, '_surmag_difficulty', true );
	$tools        = get_post_meta( $post->ID, '_surmag_tools', true );
	$source       = get_post_meta( $post->ID, '_surmag_source', true );
	$source_url   = get_post_meta( $post->ID, '_surmag_source_url', true );
	$featured     = (bool) get_post_meta( $post->ID, '_surmag_featured', true );
	?>
	<p>
		<label style="display:flex;align-items:center;gap:6px;font-weight:600;">
			<input type="checkbox" name="surmag_featured" value="1" <?php checked( $featured ); ?> />
			نمایش در ویترین سردبیری بالای صفحه
		</label>
	</p>
	<p>
		<label for="surmag_reading_time"><strong>زمان مطالعه (دقیقه):</strong></label>
		<input type="text" id="surmag_reading_time" name="surmag_reading_time" class="widefat" value="<?php echo esc_attr( $reading_time ); ?>" placeholder="خالی = محاسبه خودکار" />
	</p>
	<p>
		<label for="surmag_difficulty"><strong>سطح مطلب / آموزش:</strong></label>
		<select id="surmag_difficulty" name="surmag_difficulty" class="widefat">
			<option value="">انتخاب نشده</option>
			<option value="مقدماتی" <?php selected( $difficulty, 'مقدماتی' ); ?>>مقدماتی</option>
			<option value="متوسط" <?php selected( $difficulty, 'متوسط' ); ?>>متوسط</option>
			<option value="پیشرفته" <?php selected( $difficulty, 'پیشرفته' ); ?>>پیشرفته</option>
			<option value="گزارش تخصصی" <?php selected( $difficulty, 'گزارش تخصصی' ); ?>>گزارش تخصصی</option>
		</select>
	</p>
	<p>
		<label for="surmag_tools"><strong>نرم‌افزار / تجهیزات مرتبط:</strong></label>
		<input type="text" id="surmag_tools" name="surmag_tools" class="widefat" value="<?php echo esc_attr( $tools ); ?>" placeholder="مثال: QGIS، Civil 3D، GNSS RTK" />
	</p>
	<p>
		<label for="surmag_source"><strong>عنوان منبع خبر یا نوشته:</strong></label>
		<input type="text" id="surmag_source" name="surmag_source" class="widefat" value="<?php echo esc_attr( $source ); ?>" placeholder="مثال: سازمان نقشه‌برداری کشور" />
	</p>
	<p>
		<label for="surmag_source_url"><strong>لینک منبع (اختیاری):</strong></label>
		<input type="url" id="surmag_source_url" name="surmag_source_url" class="widefat" dir="ltr" value="<?php echo esc_attr( $source_url ); ?>" placeholder="https://example.com/article" />
	</p>
	<?php
}

/**
 * Save Editorial Meta Box values.
 *
 * @param int $post_id Post ID.
 */
function surmag_save_editorial_metabox( $post_id ) {
	if ( ! isset( $_POST['surmag_editorial_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['surmag_editorial_meta_nonce'] ) ), 'surmag_editorial_meta_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'surmag_reading_time' => '_surmag_reading_time',
		'surmag_difficulty'   => '_surmag_difficulty',
		'surmag_tools'        => '_surmag_tools',
		'surmag_source'       => '_surmag_source',
	);

	foreach ( $text_fields as $input_name => $meta_key ) {
		$value = isset( $_POST[ $input_name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $input_name ] ) ) : '';
		update_post_meta( $post_id, $meta_key, $value );
	}

	$source_url = isset( $_POST['surmag_source_url'] ) ? esc_url_raw( wp_unslash( $_POST['surmag_source_url'] ) ) : '';
	update_post_meta( $post_id, '_surmag_source_url', $source_url );

	$featured = ! empty( $_POST['surmag_featured'] );
	update_post_meta( $post_id, '_surmag_featured', $featured );
}
add_action( 'save_post_post', 'surmag_save_editorial_metabox' );

/**
 * Add body classes for RTL and template context.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function surmag_body_classes( $classes ) {
	$classes[] = 'surmag-theme';
	if ( is_rtl() ) {
		$classes[] = 'rtl';
	}
	return $classes;
}
add_filter( 'body_class', 'surmag_body_classes' );
