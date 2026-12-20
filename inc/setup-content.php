<?php
/**
 * Idempotent starter content importer for SurMag:
 * - Sets default Site Title ("سورمگ") & Tagline if still default
 * - Imports theme logo & default images into Media Library
 * - Creates magazine categories and sample articles (News, Tutorials, Analyses)
 * - Creates real editable WordPress Pages (Organization, Fields + 5 Subpages, About, Submit, Contact)
 * - Creates default Navigation menu for Gutenberg Site Editor
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper to create a single Gutenberg image block pointing to an imported attachment ID + URL.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $fallback_url  Fallback asset URL.
 * @param string $alt           Alt text.
 * @param string $class_name    Optional extra class.
 * @return string
 */
function surmag_build_image_block( $attachment_id, $fallback_url, $alt, $class_name = '' ) {
	$url = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'full' ) : $fallback_url;
	if ( ! $url ) {
		$url = $fallback_url;
	}

	$attrs = array(
		'sizeSlug'        => 'full',
		'linkDestination' => 'none',
	);
	if ( $attachment_id ) {
		$attrs['id'] = (int) $attachment_id;
	}
	if ( $class_name ) {
		$attrs['className'] = $class_name;
	}

	$wp_img_class = $attachment_id ? ' class="wp-image-' . (int) $attachment_id . '"' : '';
	$fig_classes  = trim( 'wp-block-image size-full ' . $class_name );

	return sprintf(
		"<!-- wp:image %s -->\n<figure class=\"%s\"><img src=\"%s\" alt=\"%s\"%s/></figure>\n<!-- /wp:image -->\n\n",
		wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE ),
		esc_attr( $fig_classes ),
		esc_url( $url ),
		esc_attr( $alt ),
		$wp_img_class
	);
}

/**
 * Import default theme images into WordPress Media Library idempotently.
 *
 * @return array<string, int> Map of logical key => attachment ID.
 */
function surmag_import_starter_media() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$saved = get_option( 'surmag_starter_media', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$files = array(
		'logo'                 => array( 'path' => 'assets/images/logo/logo.png', 'title' => 'لوگوی پیش‌فرض سورمگ' ),
		'hero'                 => array( 'path' => 'assets/images/hero/hero-main.jpg', 'title' => 'تصویر شاخص مجله سورمگ' ),
		'organization'         => array( 'path' => 'assets/images/organization/organization-main.jpg', 'title' => 'سازمان نقشه‌برداری و تولید داده‌های مکانی' ),
		'about_team'           => array( 'path' => 'assets/images/general/about-team.jpg', 'title' => 'تیم تحریریه و پژوهشگران نقشه‌برداری سورمگ' ),
		'field_hydrography'    => array( 'path' => 'assets/images/fields/hydrography.jpg', 'title' => 'گرایش هیدروگرافی' ),
		'field_geodesy'        => array( 'path' => 'assets/images/fields/geodesy.jpg', 'title' => 'گرایش ژئودزی' ),
		'field_photogrammetry' => array( 'path' => 'assets/images/fields/photogrammetry.jpg', 'title' => 'گرایش فتوگرامتری' ),
		'field_remote_sensing' => array( 'path' => 'assets/images/fields/remote-sensing.jpg', 'title' => 'گرایش سنجش از دور' ),
		'field_gis'            => array( 'path' => 'assets/images/fields/gis.jpg', 'title' => 'گرایش سیستم اطلاعات مکانی GIS' ),
	);

	foreach ( $files as $key => $info ) {
		if ( ! empty( $saved[ $key ] ) && get_post( (int) $saved[ $key ] ) ) {
			continue;
		}

		$source_file = SURMAG_DIR . '/' . $info['path'];
		if ( ! file_exists( $source_file ) ) {
			continue;
		}

		$filename = 'surmag-' . $key . '-' . basename( $source_file );
		$contents = file_get_contents( $source_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( false === $contents ) {
			continue;
		}

		$upload = wp_upload_bits( $filename, null, $contents );
		if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
			continue;
		}

		$wp_filetype = wp_check_filetype( $upload['file'], null );
		$attachment  = array(
			'post_mime_type' => $wp_filetype['type'] ? $wp_filetype['type'] : 'image/jpeg',
			'post_title'     => $info['title'],
			'post_content'   => '',
			'post_status'    => 'inherit',
		);

		$attach_id = wp_insert_attachment( $attachment, $upload['file'] );
		if ( ! is_wp_error( $attach_id ) && $attach_id ) {
			$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
			wp_update_attachment_metadata( $attach_id, $attach_data );
			$saved[ $key ] = (int) $attach_id;
		}
	}

	update_option( 'surmag_starter_media', $saved );

	if ( ! get_theme_mod( 'custom_logo' ) && ! empty( $saved['logo'] ) ) {
		set_theme_mod( 'custom_logo', (int) $saved['logo'] );
	}

	return $saved;
}

/**
 * Create Magazine Categories idempotently.
 *
 * @return array<string, int> Map of category slug => term_id.
 */
function surmag_create_starter_categories() {
	$cats = array(
		'news'           => array(
			'name'        => 'اخبار و رویدادها',
			'description' => 'تازه‌ترین اخبار فناوری‌های مکانی، همایش‌ها و اطلاعیه‌های حوزه نقشه‌برداری.',
		),
		'tutorials'      => array(
			'name'        => 'آموزش و راهنما',
			'description' => 'آموزش‌های گام‌به‌گام نرم‌افزارها، پردازش داده‌های میدانی و استانداردهای اجرایی.',
		),
		'geodesy'        => array(
			'name'        => 'ژئودزی',
			'description' => 'شبکه‌های GNSS، ژئوئید، ترازیابی دقیق و ژئودینامیک.',
		),
		'hydrography'    => array(
			'name'        => 'هیدروگرافی',
			'description' => 'عمق‌سنجی صوتی، نقشه‌های دریانوردی ENC و مهندسی سواحل.',
		),
		'photogrammetry' => array(
			'name'        => 'فتوگرامتری',
			'description' => 'فتوگرامتری پهپادی، ارتوفتو، ابر نقاط و بازسازی سه‌بعدی.',
		),
		'remote-sensing' => array(
			'name'        => 'سنجش از دور',
			'description' => 'تحلیل تصاویر ماهواره‌ای، رادار SAR، پایش فرونشست و یادگیری ماشین.',
		),
		'gis'            => array(
			'name'        => 'سیستم اطلاعات مکانی (GIS)',
			'description' => 'پایگاه‌داده مکانی PostGIS، تحلیل شبکه و سامانه‌های WebGIS.',
		),
		'special-report' => array(
			'name'        => 'تحلیل و پرونده ویژه',
			'description' => 'گزارش‌های تحلیلی، معرفی تجهیزات و پرونده‌های تخصصی صنعت ژئوماتیک.',
		),
	);

	$term_ids = array();
	foreach ( $cats as $slug => $data ) {
		$existing = get_term_by( 'slug', $slug, 'category' );
		if ( $existing && ! is_wp_error( $existing ) ) {
			$term_ids[ $slug ] = (int) $existing->term_id;
			continue;
		}

		$inserted = wp_insert_term(
			$data['name'],
			'category',
			array(
				'slug'        => $slug,
				'description' => $data['description'],
			)
		);

		if ( ! is_wp_error( $inserted ) && ! empty( $inserted['term_id'] ) ) {
			$term_ids[ $slug ] = (int) $inserted['term_id'];
		}
	}

	return $term_ids;
}

/**
 * Create sample magazine posts if none of our starter posts exist yet.
 *
 * @param array<string, int> $media Media IDs.
 * @param array<string, int> $terms Category IDs.
 */
function surmag_create_starter_posts( $media, $terms ) {
	$posts = array(
		array(
			'slug'       => 'gnss-cors-national-geodesy-accuracy',
			'title'      => 'تحول شبکه‌های دائمی GNSS و نقش ایستگاه‌های CORS در دقت سانتی‌متری پروژه‌های عمرانی',
			'excerpt'    => 'نگاهی به ساختار شبکه‌های تعیین موقعیت آنی (NRTK)، چالش‌های هم‌ترازی با ژئوئید ملی و کاربرد آن در پروژه‌های بزرگراهی و کاداستر.',
			'cats'       => array( 'geodesy', 'special-report' ),
			'media_key'  => 'field_geodesy',
			'featured'   => true,
			'views'      => 1420,
			'reading'    => '۶',
			'difficulty' => 'گزارش تخصصی',
			'tools'      => 'GNSS RTK, Bernese, TBC',
			'template'   => 'single-editorial-longform',
			'content'    => "<!-- wp:paragraph -->\n<p>تعیین موقعیت آنی با دقت سانتی‌متری دیگر یک فناوری آزمایشگاهی نیست؛ شبکه‌های ایستگاه‌های دائمی GNSS (یا CORS) امروزه ستون فقرات پروژه‌های عمرانی، حدنگاری و پایش سازه‌ها به شمار می‌روند.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>چرا شبکه ایستگاه‌های دائمی جایگزین روش‌های سنتی می‌شود؟</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>در برداشت‌های سنتی، استقرار گیرنده مبنا روی یک نقطه معلوم و انتقال مختصات به ایستگاه‌های پروژه نیازمند زمان و نیروی انسانی بالا بود. با شبکه یکپارچه ایستگاه‌های مرجع، تصحیحات فاز حامل از طریق پروتکل NTRIP به‌صورت برخط به روور منتقل می‌شود و خطاهای یونوسفری و تروپوسفری مدل‌سازی می‌گردند.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:surmag/callout-box {\"title\":\"نکته کلیدی در تبدیل ارتفاع\"} -->\n<div class=\"wp-block-surmag-callout-box callout-box\"><h3>نکته کلیدی در تبدیل ارتفاع</h3><!-- wp:paragraph -->\n<p>دقت افقی در روش NRTK به‌سادگی به ۱ تا ۲ سانتی‌متر می‌رسد، اما برای رسیدن به ارتفاع دقیق مهندسی (اورتومتریک) حتماً باید از مدل جدایی ژئوئید محلی کالیبره‌شده استفاده شود.</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:surmag/callout-box -->",
		),
		array(
			'slug'       => 'insar-land-subsidence-monitoring-guide',
			'title'      => 'آموزش کاربردی پایش فرونشست زمین با تصاویر راداری Sentinel-1 و تکنیک InSAR',
			'excerpt'    => 'گام‌به‌گام دانلود داده‌های راداری، هم‌ثبت‌سازی تصاویر، تولید اینترفرگرام و استخراج نقشه نرخ جابه‌جایی میلی‌متری دشت‌ها.',
			'cats'       => array( 'remote-sensing', 'tutorials' ),
			'media_key'  => 'field_remote_sensing',
			'featured'   => true,
			'views'      => 1890,
			'reading'    => '۹',
			'difficulty' => 'متوسط',
			'tools'      => 'ESA SNAP, Sentinel-1, QGIS',
			'template'   => 'single-tutorial',
			'content'    => "<!-- wp:surmag/tutorial-meta {\"difficulty\":\"متوسط\",\"duration\":\"۹ دقیقه مطالعه\",\"tools\":\"ESA SNAP، QGIS، تصاویر Sentinel-1 SLC\",\"prerequisite\":\"آشنایی مقدماتی با سنجش از دور\"} /-->\n\n<!-- wp:paragraph -->\n<p>تداخل‌سنجی راداری دهانه مصنوعی (InSAR) یکی از دقیق‌ترین ابزارهای سنجش از دور برای اندازه‌گیری تغییر شکل پوسته زمین و پدیده فرونشست در دشت‌های کشور است.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>گام اول: انتخاب زوج تصویر مناسب</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>برای تولید اینترفرگرام باکیفیت باید تصاویری با خط مبنای عمودی مناسب و کمترین پوشش برف یا تغییرات شدید پوشش گیاهی انتخاب کنید تا همدوسی (Coherence) فاز حفظ شود.</p>\n<!-- /wp:paragraph -->",
		),
		array(
			'slug'       => 'uav-photogrammetry-rtk-gcp-best-practices',
			'title'      => 'پهپادهای RTK در برابر نقاط کنترل زمینی (GCP)؛ کدام روش دقت نقشه‌برداری هوایی را تضمین می‌کند؟',
			'excerpt'    => 'مقایسه فنی دقت افقی و ارتفاعی پروژه‌های فتوگرامتری پهپادی در حالات بدون نقطه کنترل، با ۱ GCP و شبکه کامل نقاط کنترل.',
			'cats'       => array( 'photogrammetry', 'tutorials' ),
			'media_key'  => 'field_photogrammetry',
			'featured'   => true,
			'views'      => 1180,
			'reading'    => '۷',
			'difficulty' => 'مقدماتی',
			'tools'      => 'Agisoft Metashape, Pix4D, UAV RTK',
			'template'   => 'single-tutorial',
			'content'    => "<!-- wp:surmag/tutorial-meta {\"difficulty\":\"مقدماتی\",\"duration\":\"۷ دقیقه مطالعه\",\"tools\":\"پهپاد RTK، Agisoft Metashape، گیرنده GNSS\",\"prerequisite\":\"آشنایی با طراحی پرواز\"} /-->\n\n<!-- wp:paragraph -->\n<p>بسیاری از مجریان پروژه‌های پهپادی گمان می‌کنند وجود ماژول RTK روی پرنده به‌معنای حذف کامل نقاط کنترل زمینی است؛ اما نتایج پروژه‌های واقعی نشان می‌دهد کالیبراسیون فاصله کانونی دوربین همچنان به حداقل نقاط چک نیاز دارد.</p>\n<!-- /wp:paragraph -->",
		),
		array(
			'slug'       => 'multibeam-hydrography-port-dredging-news',
			'title'      => 'گزارش تخصصی: نقش عمق‌سنجی مولتی‌بیم در توسعه ایمن بنادر و مدیریت لایروبی آبراه‌ها',
			'excerpt'    => 'بررسی استاندارد IHO S-44 و نحوه تلفیق داده‌های صوتی چندپرتو با حسگرهای حرکتی IMU برای مدل‌سازی بستر بنادر تجاری.',
			'cats'       => array( 'hydrography', 'news' ),
			'media_key'  => 'field_hydrography',
			'featured'   => true,
			'views'      => 940,
			'reading'    => '۵',
			'difficulty' => 'گزارش تخصصی',
			'tools'      => 'MBES, Side-Scan Sonar, HYPACK',
			'template'   => 'single-news',
			'content'    => "<!-- wp:paragraph -->\n<p>در پروژه‌های توسعه بنادر و کانال‌های کشتیرانی، کوچک‌ترین خطا در محاسبه عمق بستر می‌تواند میلیون‌ها تومان اختلاف در حجم لایروبی یا خطرات جدی برای ایمنی شناورها ایجاد کند.</p>\n<!-- /wp:paragraph -->",
		),
		array(
			'slug'       => 'postgis-webgis-smart-city-architecture',
			'title'      => 'معماری پایگاه‌داده مکانی PostGIS و انتشار نقشه‌های تعاملی در سامانه‌های WebGIS شهری',
			'excerpt'    => 'چگونه با ترکیب PostgreSQL/PostGIS، GeoServer و کتابخانه‌های نقشه تحت وب، داشبورد مدیریت زیرساخت شهری بسازیم؟',
			'cats'       => array( 'gis', 'tutorials' ),
			'media_key'  => 'field_gis',
			'featured'   => false,
			'views'      => 1310,
			'reading'    => '۸',
			'difficulty' => 'پیشرفته',
			'tools'      => 'PostgreSQL, PostGIS, GeoServer, Leaflet',
			'template'   => 'single-tutorial',
			'content'    => "<!-- wp:surmag/tutorial-meta {\"difficulty\":\"پیشرفته\",\"duration\":\"۸ دقیقه مطالعه\",\"tools\":\"PostGIS، GeoServer، QGIS، Leaflet\",\"prerequisite\":\"آشنایی با SQL و لایه‌های برداری\"} /-->\n\n<!-- wp:paragraph -->\n<p>قلب هر سامانه WebGIS مدرن، یک پایگاه‌داده مکانی بهینه با نمایه‌گذاری فضایی (Spatial Indexing / GIST) است که بتواند پرس‌وجوهای همجواری و تحلیل شبکه را در چند میلی‌ثانیه پاسخ دهد.</p>\n<!-- /wp:paragraph -->",
		),
		array(
			'slug'       => 'nsdi-spatial-data-standards-report',
			'title'      => 'زیرساخت ملی داده مکانی (NSDI)؛ گامی برای پایان دادن به جزیره‌ای بودن نقشه‌ها و داده‌ها',
			'excerpt'    => 'چرا استانداردسازی فراداده‌ها و سرویس‌های اشتراک‌گذاری WMS/WFS از دوباره‌کاری در پروژه‌های عمرانی کشور جلوگیری می‌کند؟',
			'cats'       => array( 'news', 'gis', 'special-report' ),
			'media_key'  => 'organization',
			'featured'   => false,
			'views'      => 820,
			'reading'    => '۵',
			'difficulty' => 'گزارش تخصصی',
			'tools'      => 'OGC WMS/WFS, ISO 19115, NSDI',
			'template'   => 'single-news',
			'content'    => "<!-- wp:paragraph -->\n<p>تولید داده‌های مکانی هزینه‌بر است. زیرساخت ملی داده مکانی (NSDI) بستری استاندارد فراهم می‌کند تا دستگاه‌های اجرایی، مهندسان مشاور و پژوهشگران به آخرین لایه‌های پایه معتبر دسترسی برخط داشته باشند.</p>\n<!-- /wp:paragraph -->",
		),
		array(
			'slug'       => 'lidar-vs-photogrammetry-forest-corridor',
			'title'      => 'مقایسه LiDAR هوایی و فتوگرامتری پهپادی در پروژه‌های خطی و مناطق پوشیده از درخت',
			'excerpt'    => 'بررسی تفاوت قابلیت نفوذ پالس لیزر در تاج پوشش گیاهی در مقایسه با الگوریتم‌های تطبیق تصویر SfM.',
			'cats'       => array( 'photogrammetry', 'remote-sensing' ),
			'media_key'  => 'hero',
			'featured'   => false,
			'views'      => 760,
			'reading'    => '۶',
			'difficulty' => 'متوسط',
			'tools'      => 'UAV LiDAR, CloudCompare, LAStools',
			'template'   => 'single',
			'content'    => "<!-- wp:paragraph -->\n<p>در مناطق جنگلی و دره‌های پرشیب که سطح زمین زیر شاخ‌وبرگ درختان پنهان شده، فتوگرامتری تنها مدل سطح تاج پوشش (DSM) را ثبت می‌کند، در حالی که سامانه LiDAR چندبازگشتی قادر به استخراج زمین واقعی (DTM) است.</p>\n<!-- /wp:paragraph -->",
		),
		array(
			'slug'       => 'surveying-engineering-career-roadmap',
			'title'      => 'نقشه راه ورود به بازار کار مهندسی نقشه‌برداری؛ از برداشت میدانی تا تحلیل داده‌های فضایی',
			'excerpt'    => 'مهارت‌های نرم‌افزاری، تجهیزات کلیدی و فرصت‌های شغلی پیش روی دانشجویان گرایش‌های پنج‌گانه ژئوماتیک.',
			'cats'       => array( 'tutorials', 'special-report' ),
			'media_key'  => 'about_team',
			'featured'   => false,
			'views'      => 1560,
			'reading'    => '۷',
			'difficulty' => 'مقدماتی',
			'tools'      => 'AutoCAD Civil 3D, QGIS, Python',
			'template'   => 'single-editorial-longform',
			'content'    => "<!-- wp:paragraph -->\n<p>ترکیب تسلط بر ابزارهای برداشت میدانی (توتال‌استیشن، GNSS، پهپاد) با مهارت‌های پردازش داده و برنامه‌نویسی مکانی (Python و PostGIS)، مهندسان نقشه‌بردار امروز را به متخصصان پرمتقاضی صنعت زیرساخت و فناوری تبدیل کرده است.</p>\n<!-- /wp:paragraph -->",
		),
	);

	foreach ( $posts as $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'post' );
		if ( $existing ) {
			continue;
		}

		$cat_ids = array();
		foreach ( $item['cats'] as $cat_slug ) {
			if ( ! empty( $terms[ $cat_slug ] ) ) {
				$cat_ids[] = $terms[ $cat_slug ];
			}
		}

		$post_id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $item['title'],
				'post_name'     => $item['slug'],
				'post_excerpt'  => $item['excerpt'],
				'post_content'  => $item['content'],
				'post_category' => $cat_ids,
			)
		);

		if ( ! is_wp_error( $post_id ) && $post_id ) {
			if ( ! empty( $media[ $item['media_key'] ] ) ) {
				set_post_thumbnail( $post_id, (int) $media[ $item['media_key'] ] );
			}
			update_post_meta( $post_id, '_surmag_featured', (bool) $item['featured'] );
			update_post_meta( $post_id, '_surmag_views', (int) $item['views'] );
			update_post_meta( $post_id, '_surmag_reading_time', $item['reading'] );
			update_post_meta( $post_id, '_surmag_difficulty', $item['difficulty'] );
			update_post_meta( $post_id, '_surmag_tools', $item['tools'] );
			if ( ! empty( $item['template'] ) && 'single' !== $item['template'] ) {
				update_post_meta( $post_id, '_wp_page_template', $item['template'] );
			}
		}
	}
}

/**
 * Helper to create an editable WordPress Page if slug doesn't exist yet.
 *
 * @param array $args Page specification.
 * @return int Page ID.
 */
function surmag_ensure_page( $args ) {
	$path = ! empty( $args['parent_slug'] ) ? $args['parent_slug'] . '/' . $args['slug'] : $args['slug'];
	$existing = get_page_by_path( $path );
	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$parent_id = 0;
	if ( ! empty( $args['parent_id'] ) ) {
		$parent_id = (int) $args['parent_id'];
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $args['title'],
			'post_name'    => $args['slug'],
			'post_parent'  => $parent_id,
			'post_content' => $args['content'],
			'menu_order'   => isset( $args['menu_order'] ) ? (int) $args['menu_order'] : 0,
		)
	);

	if ( ! is_wp_error( $page_id ) && $page_id ) {
		if ( ! empty( $args['template'] ) ) {
			update_post_meta( $page_id, '_wp_page_template', $args['template'] );
		}
		if ( ! empty( $args['thumbnail_id'] ) ) {
			set_post_thumbnail( $page_id, (int) $args['thumbnail_id'] );
		}
	}

	return (int) $page_id;
}

/**
 * Build Gutenberg block markup for a Surveying Field detail page.
 *
 * @param array $spec Field specification.
 * @return string
 */
function surmag_build_field_page_content( $spec ) {
	$hero_block = sprintf(
		"<!-- wp:surmag/page-hero %s /-->\n\n",
		wp_json_encode(
			array(
				'badgeIcon'  => $spec['icon'],
				'badgeLabel' => $spec['badge'],
				'title'      => $spec['hero_title'],
				'subtitle'   => $spec['hero_subtitle'],
			),
			JSON_UNESCAPED_UNICODE
		)
	);

	$img_block = surmag_build_image_block( $spec['image_id'], $spec['fallback_img'], $spec['hero_title'], 'surmag-rounded-xl' );

	$tags_html = '';
	foreach ( $spec['tags'] as $tag ) {
		$tags_html .= '<span class="tag">' . esc_html( $tag ) . '</span>';
	}

	$intro_split = "<!-- wp:group {\"className\":\"surmag-page-container\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group surmag-page-container\">\n"
		. "<!-- wp:columns {\"verticalAlignment\":\"center\",\"style\":{\"spacing\":{\"blockGap\":{\"left\":\"40px\",\"top\":\"30px\"}}}} -->\n<div class=\"wp-block-columns are-vertically-aligned-center\">\n"
		. "<!-- wp:column -->\n<div class=\"wp-block-column\">\n"
		. "<!-- wp:paragraph {\"className\":\"eyebrow\"} --><p class=\"eyebrow\">معرفی گرایش</p><!-- /wp:paragraph -->\n"
		. "<!-- wp:heading {\"level\":2} --><h2>" . esc_html( $spec['intro_heading'] ) . "</h2><!-- /wp:heading -->\n"
		. "<!-- wp:paragraph --><p>" . esc_html( $spec['intro_text'] ) . "</p><!-- /wp:paragraph -->\n"
		. "<!-- wp:html --><div class=\"tag-list\">" . $tags_html . "</div><!-- /wp:html -->\n"
		. "</div>\n<!-- /wp:column -->\n"
		. "<!-- wp:column -->\n<div class=\"wp-block-column\">\n" . $img_block . "</div>\n<!-- /wp:column -->\n"
		. "</div>\n<!-- /wp:columns -->\n\n"
		. "<!-- wp:separator {\"className\":\"divider\"} --><hr class=\"wp-block-separator has-alpha-channel-opacity divider\"/><!-- /wp:separator -->\n\n"
		. "<!-- wp:heading {\"level\":2} --><h2>" . esc_html( $spec['section_heading'] ) . "</h2><!-- /wp:heading -->\n"
		. "<!-- wp:paragraph --><p>" . esc_html( $spec['section_p1'] ) . "</p><!-- /wp:paragraph -->\n"
		. "<!-- wp:paragraph --><p>" . esc_html( $spec['section_p2'] ) . "</p><!-- /wp:paragraph -->\n\n"
		. sprintf(
			"<!-- wp:surmag/callout-box %s -->\n<div class=\"wp-block-surmag-callout-box callout-box\"><h3>%s</h3><!-- wp:paragraph --><p>%s</p><!-- /wp:paragraph --></div>\n<!-- /wp:surmag/callout-box -->\n\n",
			wp_json_encode( array( 'title' => $spec['callout_title'] ), JSON_UNESCAPED_UNICODE ),
			esc_html( $spec['callout_title'] ),
			esc_html( $spec['callout_text'] )
		)
		. "<!-- wp:heading {\"level\":2} --><h2>کاربردهای کلیدی و بازار کار</h2><!-- /wp:heading -->\n"
		. sprintf(
			"<!-- wp:surmag/info-cards %s /-->\n\n",
			wp_json_encode(
				array(
					'columns' => 2,
					'items'   => $spec['apps'],
				),
				JSON_UNESCAPED_UNICODE
			)
		)
		. "</div>\n<!-- /wp:group -->";

	return $hero_block . $intro_split;
}

/**
 * Create all editable WordPress Pages for SurMag.
 *
 * @param array<string, int> $media Media IDs.
 * @return array<string, int> Map of page slug => ID.
 */
function surmag_create_starter_pages( $media ) {
	$pages = array();

	// 1. Organization Page.
	$org_img = surmag_build_image_block(
		! empty( $media['organization'] ) ? $media['organization'] : 0,
		SURMAG_URI . '/assets/images/organization/organization-main.jpg',
		'سازمان نقشه‌برداری کشور و تولید داده‌های مکانی',
		'content-image'
	);

	$org_content = sprintf(
		"<!-- wp:surmag/page-hero %s /-->\n\n",
		wp_json_encode(
			array(
				'badgeIcon'  => 'organization',
				'badgeLabel' => 'مرجع ملی اطلاعات مکانی',
				'title'      => 'سازمان نقشه‌برداری کشور',
				'subtitle'   => 'نهاد تخصصی و حاکمیتی متولی ایجاد شبکه‌های مبنای ژئودزی، تولید نقشه‌های پایه ملی، تدوین استانداردهای مکانی و راهبری زیرساخت ملی داده مکانی.',
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "<!-- wp:group {\"className\":\"surmag-page-container\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group surmag-page-container\">\n"
	. sprintf(
		"<!-- wp:surmag/stat-cards %s /-->\n\n",
		wp_json_encode(
			array(
				'items' => array(
					array( 'value' => '۱:۲۵۰۰۰', 'label' => 'پوشش نقشه توپوگرافی پایه ملی' ),
					array( 'value' => 'NSDI', 'label' => 'زیرساخت یکپارچه داده مکانی' ),
					array( 'value' => 'GNSS', 'label' => 'شبکه ایستگاه‌های دائمی تعیین موقعیت' ),
					array( 'value' => '۵+', 'label' => 'حوزه تخصصی علم ژئوماتیک' ),
				),
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "<!-- wp:paragraph {\"className\":\"eyebrow\"} --><p class=\"eyebrow\">تاریخچه و جایگاه</p><!-- /wp:paragraph -->\n"
	. "<!-- wp:heading {\"level\":2} --><h2>ستون فقرات اطلاعات مکانی در توسعه ملی</h2><!-- /wp:heading -->\n"
	. "<!-- wp:paragraph --><p>سازمان نقشه‌برداری کشور به عنوان مرجع رسمی اطلاعات مکانی و کارتوگرافی، مسئولیت خطیر ایجاد هماهنگی در اندازه‌گیری‌های سرزمینی را بر عهده دارد. پیش از اجرای هر طرح بزرگ عمرانی—از احداث بزرگراه‌ها، سدها و خطوط ریلی گرفته تا مدیریت منابع آب و برنامه‌ریزی شهری—نیاز به یک چارچوب مختصاتی واحد و نقشه‌های پایه معتبر وجود دارد.</p><!-- /wp:paragraph -->\n\n"
	. $org_img
	. "<!-- wp:paragraph --><p>این سازمان با تکیه بر متخصصان گرایش‌های ژئودزی، فتوگرامتری، هیدروگرافی، سنجش از دور و GIS، داده‌های مکانی کشور را از حالت جزیره‌ای خارج کرده و در بستر استاندارد زیرساخت ملی داده مکانی (NSDI) در اختیار دستگاه‌های اجرایی، پژوهشگران و مهندسان قرار می‌دهد.</p><!-- /wp:paragraph -->\n\n"
	. "<!-- wp:separator {\"className\":\"divider\"} --><hr class=\"wp-block-separator has-alpha-channel-opacity divider\"/><!-- /wp:separator -->\n\n"
	. "<!-- wp:paragraph {\"className\":\"eyebrow\"} --><p class=\"eyebrow\">مأموریت‌ها و وظایف کلیدی</p><!-- /wp:paragraph -->\n"
	. "<!-- wp:heading {\"level\":2} --><h2>محورهای اصلی فعالیت سازمان</h2><!-- /wp:heading -->\n\n"
	. sprintf(
		"<!-- wp:surmag/info-cards %s /-->\n\n",
		wp_json_encode(
			array(
				'columns' => 3,
				'items'   => array(
					array(
						'icon'        => 'geodesy',
						'title'       => 'شبکه‌های ژئودزی و ترازیابی',
						'description' => 'ایجاد، نگهداری و به‌روزرسانی شبکه‌های ژئودتیک کشوری، ترازیابی دقیق و ایستگاه‌های دائمی GNSS و ثقل‌سنجی.',
					),
					array(
						'icon'        => 'photogrammetry',
						'title'       => 'عکسبرداری هوایی و نقشه‌های پایه',
						'description' => 'پروازهای عکسبرداری هوایی، تولید ارتوفتو، مدل‌های رقومی ارتفاع (DEM) و نقشه‌های توپوگرافی در مقیاس‌های ملی.',
					),
					array(
						'icon'        => 'hydrography',
						'title'       => 'هیدروگرافی و نقشه‌های دریایی',
						'description' => 'عمق‌سنجی سواحل و آبراه‌های کشور، پایش ایستگاه‌های جزر و مد و تهیه نقشه‌های دریانوردی استاندارد.',
					),
					array(
						'icon'        => 'remote-sensing',
						'title'       => 'پایش تغییرات و سنجش از دور',
						'description' => 'استفاده از تصاویر ماهواره‌ای و تداخل‌سنجی راداری برای رصد فرونشست زمین، تغییرات پوشش گیاهی و بلایای طبیعی.',
					),
					array(
						'icon'        => 'gis',
						'title'       => 'زیرساخت داده مکانی (NSDI)',
						'description' => 'ایجاد درگاه ملی اطلاعات مکانی، تبادل برخط لایه‌های جغرافیایی و جلوگیری از دوباره‌کاری در تولید داده‌ها.',
					),
					array(
						'icon'        => 'organization',
						'title'       => 'تدوین ضوابط و نظارت فنی',
						'description' => 'تدوین استانداردها، دستورالعمل‌های اجرایی، کالیبراسیون تجهیزات نقشه‌برداری و نظارت کیفی بر پروژه‌های ملی.',
					),
				),
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. sprintf(
		"<!-- wp:surmag/editorial-banner %s /-->\n",
		wp_json_encode(
			array(
				'eyebrow'     => 'همکاری و ارتباط',
				'title'       => 'ارتباط با سازمان و تحریریه سورمگ',
				'description' => 'برای طرح پرسش‌های تخصصی، دریافت راهنمایی درباره گرایش‌های دانشگاهی و بازار کار، یا ارسال مقالات دانشجویی و پژوهشی با ما در تماس باشید.',
				'buttonText'  => 'اطلاعات تماس و ارسال پیام ←',
				'buttonUrl'   => home_url( '/contact/' ),
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "</div>\n<!-- /wp:group -->";

	$pages['organization'] = surmag_ensure_page(
		array(
			'slug'         => 'organization',
			'title'        => 'معرفی سازمان',
			'template'     => 'page-full-hero',
			'content'      => $org_content,
			'thumbnail_id' => ! empty( $media['organization'] ) ? $media['organization'] : 0,
			'menu_order'   => 20,
		)
	);

	// 2. Fields Parent Page.
	$fields_content = sprintf(
		"<!-- wp:surmag/page-hero %s /-->\n\n",
		wp_json_encode(
			array(
				'badgeIcon'  => 'geodesy',
				'badgeLabel' => 'پنج شاخه اصلی ژئوماتیک',
				'title'      => 'گرایش‌های تخصصی مهندسی نقشه‌برداری',
				'subtitle'   => 'علم نقشه‌برداری (ژئوماتیک) در دنیای امروز مجموعه‌ای به هم پیوسته از دانش‌های اندازه‌گیری زمین، تصویربرداری هوایی و ماهواره‌ای، ناوبری و تحلیل داده‌های مکانی است.',
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "<!-- wp:group {\"className\":\"surmag-page-container\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group surmag-page-container\">\n"
	. "<!-- wp:paragraph {\"className\":\"eyebrow\"} --><p class=\"eyebrow\">مسیرهای تخصصی</p><!-- /wp:paragraph -->\n"
	. "<!-- wp:heading {\"level\":2} --><h2>با پنج گرایش اصلی نقشه‌برداری آشنا شوید</h2><!-- /wp:heading -->\n"
	. "<!-- wp:paragraph --><p>برای مطالعه مفاهیم پایه، تجهیزات، کاربردها و آینده شغلی هر گرایش روی کارت مربوطه کلیک کنید. تمام کارت‌ها و متن‌های این صفحه از ویرایشگر گوتنبرگ قابل ویرایش هستند.</p><!-- /wp:paragraph -->\n\n"
	. "<!-- wp:surmag/fields-grid /-->\n\n"
	. "<!-- wp:separator {\"className\":\"divider\"} --><hr class=\"wp-block-separator has-alpha-channel-opacity divider\"/><!-- /wp:separator -->\n\n"
	. "<!-- wp:paragraph {\"className\":\"eyebrow\"} --><p class=\"eyebrow\">مقایسه تخصصی</p><!-- /wp:paragraph -->\n"
	. "<!-- wp:heading {\"level\":2} --><h2>نگاه اجمالی به تفاوت گرایش‌ها</h2><!-- /wp:heading -->\n"
	. "<!-- wp:table {\"className\":\"surmag-data-table\"} --><figure class=\"wp-block-table surmag-data-table\"><table><thead><tr><th>گرایش</th><th>تمرکز اصلی</th><th>ابزار و فناوری کلیدی</th><th>کاربرد نمونه</th></tr></thead><tbody>"
	. "<tr><td><strong>هیدروگرافی</strong></td><td>اندازه‌گیری پهنه‌های آبی و بستر دریا</td><td>عمق‌سنج مولتی‌بیم، سونار، تیدگج، GNSS</td><td>ایمنی دریانوردی، بنادر و خطوط لوله دریایی</td></tr>"
	. "<tr><td><strong>ژئودزی</strong></td><td>شکل زمین، میدان ثقل و چارچوب‌های مرجع</td><td>گیرنده‌های GNSS، ثقل‌سنج، ترازیاب دقیق</td><td>پایش جابه‌جایی پوسته، کالیبراسیون شبکه‌های ملی</td></tr>"
	. "<tr><td><strong>فتوگرامتری</strong></td><td>بازسازی سه‌بعدی از تصاویر همپوشان</td><td>دوربین متریک، پهپاد (UAV)، اسکنر لیزری</td><td>ارتوفتو، نقشه توپوگرافی، مستندسازی آثار تاریخی</td></tr>"
	. "<tr><td><strong>سنجش از دور</strong></td><td>استخراج اطلاعات فیزیکی زمین از راه دور</td><td>تصاویر اپتیکی، رادار SAR، پردازش طیفی</td><td>پایش فرونشست، کشاورزی دقیق، مدیریت بحران</td></tr>"
	. "<tr><td><strong>GIS</strong></td><td>ذخیره‌سازی، تحلیل و مصورسازی داده‌های مکانی</td><td>پایگاه‌داده مکانی، WebGIS، تحلیل شبکه</td><td>شهر هوشمند، مسیریابی، مکان‌یابی زیرساخت‌ها</td></tr>"
	. "</tbody></table></figure><!-- /wp:table -->\n\n"
	. "<!-- wp:separator {\"className\":\"divider\"} --><hr class=\"wp-block-separator has-alpha-channel-opacity divider\"/><!-- /wp:separator -->\n\n"
	. "<!-- wp:surmag/magazine-feed {\"heading\":\"مطالب و مقالات مرتبط با گرایش‌ها\",\"perPage\":6,\"layout\":\"grid\",\"showFilter\":true} /-->\n"
	. "</div>\n<!-- /wp:group -->";

	$fields_page_id = surmag_ensure_page(
		array(
			'slug'       => 'fields',
			'title'      => 'گرایش‌ها',
			'template'   => 'page-full-hero',
			'content'    => $fields_content,
			'menu_order' => 10,
		)
	);
	$pages['fields'] = $fields_page_id;

	// 3. Five Surveying Field Child Pages.
	$field_specs = array(
		'hydrography' => array(
			'title'           => 'هیدروگرافی',
			'menu_order'      => 1,
			'icon'            => 'hydrography',
			'badge'           => 'گرایش ۰۱ — HYDROGRAPHY',
			'hero_title'      => 'هیدروگرافی؛ مهندسی نقشه‌برداری در اعماق آب‌ها',
			'hero_subtitle'   => 'علم اندازه‌گیری و توصیف ویژگی‌های فیزیکی اقیانوس‌ها، دریاها، مناطق ساحلی، دریاچه‌ها و رودخانه‌ها و پیش‌بینی تغییرات آن‌ها در طول زمان.',
			'intro_heading'   => 'چشمِ مهندسی در زیر سطح آب',
			'intro_text'      => 'بیش از ۷۰ درصد سطح کره زمین را آب‌ها پوشانده‌اند؛ با این حال، شناخت دقیق توپوگرافی بستر دریاها بسیار پیچیده‌تر از نقشه‌برداری در خشکی است، زیرا امواج نور و سیگنال‌های ماهواره‌ای در آب نفوذ زیادی ندارند. هیدروگرافی با بهره‌گیری از فناوری‌های صوتی (آکوستیک) و ناوبری دقیق، امکان ترسیم مدل سه‌بعدی بستر دریا و تضمین ایمنی تردد دریایی را فراهم می‌کند.',
			'image_id'        => ! empty( $media['field_hydrography'] ) ? $media['field_hydrography'] : 0,
			'fallback_img'    => SURMAG_URI . '/assets/images/fields/hydrography.jpg',
			'tags'            => array( 'عمق‌سنجی صوتی', 'نقشه‌های الکترونیکی ENC', 'سونار اسکن جانبی', 'مدیریت سواحل' ),
			'section_heading' => 'مبانی و تجهیزات اندازه‌گیری در هیدروگرافی',
			'section_p1'      => 'در عملیات هیدروگرافی مدرن، هم‌زمان باید دو مؤلفه با دقت بالا اندازه‌گیری شوند: موقعیت افقی شناور و عمق آب تا بستر. تعیین موقعیت شناور از طریق سامانه‌های تعیین موقعیت ماهواره‌ای دقیق (GNSS / RTK) و حسگرهای حرکتی (IMU) انجام می‌شود تا خطاهای ناشی از حرکت امواج (Roll، Pitch و Heave) به‌طور کامل اصلاح شوند.',
			'section_p2'      => 'برای اندازه‌گیری عمق و شناسایی عوارض زیر آب، از عمق‌سنج‌های تک‌پرتو، عمق‌سنج‌های چندپرتو (Multi-Beam Echo Sounder) که نوار وسیعی از بستر را با تراکم نقطه بالا اسکن می‌کنند، و سونارهای اسکن جانبی برای کشف موانع و کابل‌های زیردریایی استفاده می‌شود.',
			'callout_title'   => 'استاندارد جهانی S-44 سازمان IHO',
			'callout_text'    => 'تمامی عملیات‌های هیدروگرافی در سطح بین‌المللی بر پایه استانداردهای سازمان هیدروگرافی بین‌المللی (IHO) و با رده‌های دقت مشخص (مانند Special Order برای آبراه‌های حساس و بنادر) انجام و کنترل کیفی می‌شوند.',
			'apps'            => array(
				array( 'icon' => 'hydrography', 'title' => 'تولید نقشه‌های دریانوردی (ENC)', 'description' => 'تهیه نقشه‌های کاغذی و الکترونیکی برای هدایت ایمن کشتی‌ها در تنگه‌ها، کانال‌ها و اسکله‌ها.' ),
				array( 'icon' => 'organization', 'title' => 'پروژه‌های لایروبی و مهندسی بنادر', 'description' => 'محاسبه دقیق حجم لایروبی، کنترل دیواره اسکله‌ها، موج‌شکن‌ها و توسعه زیرساخت‌های بندری.' ),
				array( 'icon' => 'geodesy', 'title' => 'صنایع فراساحلی (Offshore)', 'description' => 'مسیریابی و بازرسی خطوط لوله نفت و گاز، کابل‌های مخابراتی زیردریایی و سکوهای دریایی.' ),
				array( 'icon' => 'remote-sensing', 'title' => 'مطالعات محیط زیست و هیدرولوژی', 'description' => 'پایش رسوب‌گذاری مخازن سدها، بررسی تغییرات خط ساحل و مدیریت مناطق حفاظت‌شده دریایی.' ),
			),
		),
		'geodesy' => array(
			'title'           => 'ژئودزی',
			'menu_order'      => 2,
			'icon'            => 'geodesy',
			'badge'           => 'گرایش ۰۲ — GEODESY',
			'hero_title'      => 'ژئودزی؛ بنیان ریاضی و فیزیکی شناخت زمین',
			'hero_subtitle'   => 'علم تعیین شکل، ابعاد و میدان گرانش زمین و تغییرات زمانی آن‌ها در چارچوب‌های مرجع دقیق جهانی.',
			'intro_heading'   => 'ستون فقرات تمام نقشه‌های دقیق',
			'intro_text'      => 'هر پروژه‌ای که به مختصات دقیق نیاز داشته باشد—از احداث تونل‌های طولانی و سدها تا ناوبری هواپیماها و پایش حرکت صفحات تکتونیکی—بر پایه دستاوردهای ژئودزی بنا شده است. زمین نه کاملاً کروی است و نه ساکن؛ ژئودزی سطوح مرجعی مانند بیضوی (Ellipsoid) و ژئوئید (Geoid) را تعریف می‌کند.',
			'image_id'        => ! empty( $media['field_geodesy'] ) ? $media['field_geodesy'] : 0,
			'fallback_img'    => SURMAG_URI . '/assets/images/fields/geodesy.jpg',
			'tags'            => array( 'شبکه‌های GNSS و CORS', 'ژئوئید و ترازیابی دقیق', 'ژئودینامیک و زلزله', 'چارچوب مرجع ITRF' ),
			'section_heading' => 'شاخه‌های اصلی در ژئودزی نوین',
			'section_p1'      => 'ژئودزی را در سه حوزه بررسی می‌کنند: ژئودزی هندسی برای تعیین موقعیت و سرشکن‌سازی شبکه‌ها؛ ژئودزی فیزیکی برای مطالعه میدان گرانش و تعیین مدل دقیق ژئوئید؛ و ژئودزی فضایی که از GNSS، VLBI و SLR برای اندازه‌گیری در مقیاس قاره‌ای و جهانی بهره می‌گیرد.',
			'section_p2'      => 'ایجاد شبکه‌های ایستگاه‌های دائمی GNSS امکان تعیین موقعیت آنی با دقت سانتی‌متری (RTK / NRTK) را در اختیار مهندسان نقشه‌بردار، پروژه‌های عمرانی و حتی کشاورزی هوشمند قرار داده است.',
			'callout_title'   => 'تفاوت ارتفاع بیضوی و ارتفاع اورتومتریک',
			'callout_text'    => 'گیرنده‌های ماهواره‌ای ارتفاع نقطه را نسبت به سطح ریاضی بیضوی (h) محاسبه می‌کنند، در حالی که آب بر اساس گرانش و نسبت به ژئوئید جریان می‌یابد (ارتفاع اورتومتریک H). مدل‌سازی دقیق جدایی ژئوئید (N = h - H) یکی از مأموریت‌های کلیدی ژئودزی است.',
			'apps'            => array(
				array( 'icon' => 'geodesy', 'title' => 'ایجاد شبکه‌های مبنای ملی', 'description' => 'تأسیس و نگهداری ایستگاه‌های ژئودتیک درجه یک و دو و شبکه‌های ترازیابی دقیق سراسری.' ),
				array( 'icon' => 'remote-sensing', 'title' => 'پایش ژئودینامیک و رفتار گسل‌ها', 'description' => 'اندازه‌گیری جابه‌جایی‌های میلی‌متری پوسته زمین برای ارزیابی خطر لرزه‌ای و تنش گسل‌ها.' ),
				array( 'icon' => 'organization', 'title' => 'ژئودزی مهندسی و کنترل سازه‌ها', 'description' => 'پایش تغییر شکل سدهای بتنی و خاکی، پل‌های بزرگ، برج‌ها و تراز ریل راه‌آهن سریع‌السیر.' ),
				array( 'icon' => 'gis', 'title' => 'ثقل‌سنجی و مطالعات ژئوفیزیکی', 'description' => 'اندازه‌گیری میدان گرانش زمینی و ماهواره‌ای برای مدل‌سازی توده‌های آب زیرزمینی و ژئوئید ملی.' ),
			),
		),
		'photogrammetry' => array(
			'title'           => 'فتوگرامتری',
			'menu_order'      => 3,
			'icon'            => 'photogrammetry',
			'badge'           => 'گرایش ۰۳ — PHOTOGRAMMETRY',
			'hero_title'      => 'فتوگرامتری؛ بازسازی سه‌بعدی جهان از دل تصاویر',
			'hero_subtitle'   => 'هنر، علم و فناوری استخراج اطلاعات هندسی دقیق و مدل‌های سه‌بعدی از عوارض فیزیکی زمین با استفاده از تصاویر همپوشان هوایی، پهپادی و زمینی.',
			'intro_heading'   => 'وقتی عکس‌ها به نقشه مهندسی تبدیل می‌شوند',
			'intro_text'      => 'ایده اصلی فتوگرامتری الهام‌گرفته از دید دوچشمی انسان است: اگر از یک عارضه از دو یا چند زاویه مختلف با همپوشانی مناسب تصویربرداری شود، می‌توان موقعیت سه‌بعدی هر نقطه را با مثلث‌بندی فضایی بازسازی کرد. امروزه تلفیق فتوگرامتری با بینایی ماشین (SfM)، پهپادهای RTK و اسکنرهای لیزری سرعت تولید نقشه را متحول کرده است.',
			'image_id'        => ! empty( $media['field_photogrammetry'] ) ? $media['field_photogrammetry'] : 0,
			'fallback_img'    => SURMAG_URI . '/assets/images/fields/photogrammetry.jpg',
			'tags'            => array( 'فتوگرامتری پهپادی (UAV)', 'تولید ارتوفتوموزاییک', 'ابر نقاط متراکم', 'مدل‌سازی سه‌بعدی شهرها' ),
			'section_heading' => 'فرآیند تولید محصول در فتوگرامتری دیجیتال',
			'section_p1'      => 'یک پروژه فتوگرامتری با طراحی دقیق پرواز (Flight Planning)، تعیین وضوح زمینی تصویر (GSD) و همپوشانی طولی و عرضی آغاز می‌شود. پس از تصویربرداری و برداشت نقاط کنترل زمینی (GCP)، مثلث‌بندی هوایی اجرا می‌گردد.',
			'section_p2'      => 'در ادامه با الگوریتم‌های تطبیق تصویر متراکم، ابر نقاط، مدل سطحی رقومی (DSM)، مدل زمین رقومی (DTM) و ارتوفتوی بدون اعوجاج با مقیاس یکنواخت نقشه تولید می‌شوند.',
			'callout_title'   => 'فتوگرامتری برد کوتاه (Close-Range)',
			'callout_text'    => 'در کنار تصویربرداری هوایی، فتوگرامتری برد کوتاه برای اندازه‌گیری دقیق اشیاء صنعتی، نمای ساختمان‌های تاریخی، دفرماسیون سازه‌ها و مستندسازی آثار باستانی با دقت زیر میلی‌متر کاربرد گسترده دارد.',
			'apps'            => array(
				array( 'icon' => 'photogrammetry', 'title' => 'تولید نقشه‌های توپوگرافی و کاداستر', 'description' => 'ترسیم سریع نقشه‌های مقیاس بزرگ ۱:۵۰۰ تا ۱:۲۰۰۰ برای پروژه‌های شهری و حدنگاری اراضی.' ),
				array( 'icon' => 'geodesy', 'title' => 'محاسبه احجام عملیات خاکی و معادن', 'description' => 'برآورد دقیق حجم برداشت یا دپو در معادن روباز و پروژه‌های راهسازی با پروازهای دوره‌ای پهپاد.' ),
				array( 'icon' => 'organization', 'title' => 'مستندسازی میراث فرهنگی و معماری', 'description' => 'ساخت مدل‌های سه‌بعدی واقعی (Reality Mesh) از بناهای تاریخی برای مرمت و حفاظت دیجیتال.' ),
				array( 'icon' => 'gis', 'title' => 'مدل‌های سه‌بعدی شهری و دوقلوی دیجیتال', 'description' => 'تولید مدل‌های سه‌بعدی ساختمان‌ها (LoD1 تا LoD3) به‌عنوان لایه پایه شهرهای هوشمند.' ),
			),
		),
		'remote-sensing' => array(
			'title'           => 'سنجش از دور',
			'menu_order'      => 4,
			'icon'            => 'remote-sensing',
			'badge'           => 'گرایش ۰۴ — REMOTE SENSING',
			'hero_title'      => 'سنجش از دور؛ رصد هوشمند سیاره زمین از مدار',
			'hero_subtitle'   => 'علم و هنر دریافت اطلاعات درباره عوارض و پدیده‌های سطح زمین بدون تماس فیزیکی مستقیم، از طریق ثبت و تحلیل انرژی الکترومغناطیسی.',
			'intro_heading'   => 'فراتر از دید چشم انسان',
			'intro_text'      => 'چشم انسان تنها بخش کوچکی از طیف الکترومغناطیس را می‌بیند، اما سنجنده‌های ماهواره‌ای در باندهای مادون‌قرمز نزدیک، حرارتی و مایکروویو نیز تصویربرداری می‌کنند. هر پدیده طبیعی امضای طیفی منحصر‌به‌فردی دارد و سنجش از دور با تحلیل سری‌های زمانی ماهواره‌ای، نبض تغییرات زمین را پایش می‌کند.',
			'image_id'        => ! empty( $media['field_remote_sensing'] ) ? $media['field_remote_sensing'] : 0,
			'fallback_img'    => SURMAG_URI . '/assets/images/fields/remote-sensing.jpg',
			'tags'            => array( 'تصاویر چندطیفی و فراطیفی', 'رادار دهانه مصنوعی (SAR)', 'پایش فرونشست (InSAR)', 'یادگیری ماشین در تصاویر' ),
			'section_heading' => 'سنجنده‌های غیرفعال در برابر سنجنده‌های فعال',
			'section_p1'      => 'سنجنده‌های غیرفعال مانند ماهواره‌های لندست و سنتینل-۲ نور بازتابی خورشید یا تابش حرارتی زمین را ثبت می‌کنند و برای بررسی پوشش گیاهی (NDVI)، کاربری اراضی و کشف معادن بسیار ارزشمندند.',
			'section_p2'      => 'در مقابل، سنجنده‌های فعال همچون رادار دهانه مصنوعی (SAR) و LiDAR خودشان موج ارسال کرده و بازگشت آن را دریافت می‌کنند؛ امواج راداری از ابرها عبور می‌کنند و با تکنیک InSAR فرونشست دشت‌ها را با دقت میلی‌متری تشخیص می‌دهند.',
			'callout_title'   => 'هم‌افزایی سنجش از دور و هوش مصنوعی',
			'callout_text'    => 'امروزه حجم عظیم داده‌های رایگان ماهواره‌ای در پلتفرم‌های پردازش ابری با شبکه‌های عصبی عمیق تحلیل می‌شود تا تغییرات شهری، خشکسالی، آتش‌سوزی جنگل‌ها و خسارت سیلاب‌ها به‌صورت خودکار شناسایی شوند.',
			'apps'            => array(
				array( 'icon' => 'remote-sensing', 'title' => 'کشاورزی دقیق و امنیت غذایی', 'description' => 'برآورد سلامت محصولات، تنش آبی مزارع، سطح زیر کشت و پیش‌بینی عملکرد برداشت با شاخص‌های طیفی.' ),
				array( 'icon' => 'geodesy', 'title' => 'پایش فرونشست و مخاطرات طبیعی', 'description' => 'تشخیص مناطق درگیر فرونشست، رانش زمین، گسترش آتش‌سوزی‌ها و پهنه سیل‌گرفته پس از بحران.' ),
				array( 'icon' => 'photogrammetry', 'title' => 'اکتشافات زمین‌شناسی و معادن', 'description' => 'شناسایی دگرسانی‌های کانی‌سازی و ساختارهای گسلی با داده‌های فراطیفی و راداری.' ),
				array( 'icon' => 'gis', 'title' => 'مطالعات اقلیمی و جزایر حرارتی', 'description' => 'اندازه‌گیری دمای سطح زمین، تغییرات تالاب‌ها، ذوب یخچال‌ها و پایش بیابان‌زایی در مقیاس ملی.' ),
			),
		),
		'gis' => array(
			'title'           => 'سیستم اطلاعات مکانی (GIS)',
			'menu_order'      => 5,
			'icon'            => 'gis',
			'badge'           => 'گرایش ۰۵ — GIS',
			'hero_title'      => 'سیستم اطلاعات مکانی؛ هوش مکانی در خدمت تصمیم‌سازی',
			'hero_subtitle'   => 'چارچوبی یکپارچه برای گردآوری، ذخیره‌سازی، تحلیل، مدیریت و نمایش داده‌های وابسته به مکان که به پرسش کلیدی «کجا و چرا؟» پاسخ می‌دهد.',
			'intro_heading'   => 'پیوند داده‌های توصیفی با موقعیت جغرافیایی',
			'intro_text'      => 'بخش بزرگی از داده‌های جهان واقعی—از شبکه آب و برق تا آمار جمعیت، مسیرهای حمل‌ونقل و پلاک‌های ثبتی—دارای مؤلفه مکانی هستند. GIS این اطلاعات را در قالب لایه‌های موضوعی روی یک نقشه پایه منظم می‌کند تا الگوهای جغرافیایی و بهترین گزینه‌ها برای برنامه‌ریزی کشف شوند.',
			'image_id'        => ! empty( $media['field_gis'] ) ? $media['field_gis'] : 0,
			'fallback_img'    => SURMAG_URI . '/assets/images/fields/gis.jpg',
			'tags'            => array( 'پایگاه‌داده مکانی PostGIS', 'تحلیل شبکه و مسیریابی', 'سامانه‌های WebGIS', 'زیرساخت داده مکانی SDI' ),
			'section_heading' => 'ساختار داده‌ها و تحلیل‌های مکانی',
			'section_p1'      => 'در GIS جهان واقعی معمولاً با دو مدل نمایش داده می‌شود: داده برداری (Vector) برای عوارض گسسته (نقطه، خط، چندضلعی) و داده رستری (Raster) برای پدیده‌های پیوسته مانند ارتفاع، شیب و بارش.',
			'section_p2'      => 'قدرت واقعی GIS در ترکیب این لایه‌ها با جداول توصیفی در پایگاه‌های داده مکانی و اجرای تحلیل‌های هم‌پوشانی، حریم‌گیری، مسیریابی بهینه و انتشار نقشه‌های تعاملی در مرورگر وب (WebGIS) است.',
			'callout_title'   => 'نقش برنامه‌نویسی و توسعه وب در GIS نوین',
			'callout_text'    => 'متخصصان امروزی GIS علاوه بر کار با نرم‌افزارهای تحلیلی، با فناوری‌های وب، پایگاه‌داده‌های مکانی مانند PostgreSQL/PostGIS و زبان Python برای خودکارسازی تحلیل‌ها سروکار دارند.',
			'apps'            => array(
				array( 'icon' => 'gis', 'title' => 'مدیریت شهری و شهر هوشمند', 'description' => 'مدیریت املاک، طرح‌های تفصیلی، پایش ترافیک و برنامه‌ریزی خدمات شهری روی پلتفرم یکپارچه مکانی.' ),
				array( 'icon' => 'organization', 'title' => 'شبکه‌های تأسیسات و زیرساخت', 'description' => 'مدیریت دارایی‌های مکانی شبکه‌های آب، فاضلاب، برق، گاز و مخابرات و عیب‌یابی سریع حوادث.' ),
				array( 'icon' => 'remote-sensing', 'title' => 'مدیریت بحران و پدافند غیرعامل', 'description' => 'مکان‌یابی مراکز امدادی، تحلیل مناطق آسیب‌پذیر زلزله و سیل و طراحی مسیرهای تخلیه اضطراری.' ),
				array( 'icon' => 'location', 'title' => 'حمل‌ونقل، لجستیک و تجارت مکانی', 'description' => 'بهینه‌سازی ناوگان توزیع، تحلیل بازار و انتخاب بهترین مکان برای احداث مراکز خدماتی و تجاری.' ),
			),
		),
	);

	foreach ( $field_specs as $slug => $spec ) {
		$pages[ $slug ] = surmag_ensure_page(
			array(
				'slug'         => $slug,
				'parent_slug'  => 'fields',
				'parent_id'    => $fields_page_id,
				'title'        => $spec['title'],
				'template'     => 'page-full-hero',
				'content'      => surmag_build_field_page_content( $spec ),
				'thumbnail_id' => $spec['image_id'],
				'menu_order'   => $spec['menu_order'],
			)
		);
	}

	// 4. About SurMag Page.
	$team_img = surmag_build_image_block(
		! empty( $media['about_team'] ) ? $media['about_team'] : 0,
		SURMAG_URI . '/assets/images/general/about-team.jpg',
		'تیم تحریریه و پژوهشگران مجله تخصصی سورمگ',
		'surmag-rounded-xl'
	);

	$about_content = sprintf(
		"<!-- wp:surmag/page-hero %s /-->\n\n",
		wp_json_encode(
			array(
				'badgeIcon'  => 'organization',
				'badgeLabel' => 'درباره رسانه تخصصی سورمگ',
				'title'      => 'سورمگ (SurMag)؛ مرجع خبری و آموزشی نقشه‌برداری',
				'subtitle'   => 'روایت دقیق علم نقشه‌برداری، فناوری‌های نوین ژئوماتیک، آموزش‌های کاربردی و معرفی ساختارهای حرفه‌ای مهندسی زمین در ایران و جهان.',
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "<!-- wp:group {\"className\":\"surmag-page-container\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group surmag-page-container\">\n"
	. "<!-- wp:columns {\"verticalAlignment\":\"center\",\"style\":{\"spacing\":{\"blockGap\":{\"left\":\"40px\",\"top\":\"30px\"}}}} -->\n<div class=\"wp-block-columns are-vertically-aligned-center\">\n"
	. "<!-- wp:column -->\n<div class=\"wp-block-column\">\n"
	. "<!-- wp:paragraph {\"className\":\"eyebrow\"} --><p class=\"eyebrow\">چشم‌انداز تحریریه</p><!-- /wp:paragraph -->\n"
	. "<!-- wp:heading {\"level\":2} --><h2>پیوند میان پژوهش دانشگاهی و اجرای میدانی</h2><!-- /wp:heading -->\n"
	. "<!-- wp:paragraph --><p>مجله سورمگ با هدف ایجاد یک رسانه معتبر فارسی‌زبان در حوزه مهندسی نقشه‌برداری، ژئودزی، هیدروگرافی، فتوگرامتری، سنجش از دور و سیستم اطلاعات مکانی (GIS) راه‌اندازی شده است.</p><!-- /wp:paragraph -->\n"
	. "<!-- wp:paragraph --><p>در سورمگ تلاش می‌کنیم تازه‌ترین اخبار فناوری‌های مکانی، راهنماهای نرم‌افزاری، تحلیل استانداردها و مسیرهای شغلی را با زبانی شفاف و دقیق منتشر کنیم.</p><!-- /wp:paragraph -->\n"
	. "</div>\n<!-- /wp:column -->\n"
	. "<!-- wp:column -->\n<div class=\"wp-block-column\">\n" . $team_img . "</div>\n<!-- /wp:column -->\n"
	. "</div>\n<!-- /wp:columns -->\n\n"
	. sprintf(
		"<!-- wp:surmag/editorial-banner %s /-->\n",
		wp_json_encode(
			array(
				'eyebrow'     => 'همکاری علمی',
				'title'       => 'مقاله یا تجربه میدانی خود را در سورمگ منتشر کنید',
				'description' => 'دانشجویان، پژوهشگران و مهندسان نقشه‌برداری می‌توانند یادداشت‌های تخصصی، معرفی ابزارها و تجربه‌های پروژه‌ای خود را برای بررسی در تحریریه ارسال کنند.',
				'buttonText'  => 'راهنمای ارسال مقاله ←',
				'buttonUrl'   => home_url( '/submit-article/' ),
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "</div>\n<!-- /wp:group -->";

	$pages['about'] = surmag_ensure_page(
		array(
			'slug'         => 'about',
			'title'        => 'درباره سورمگ',
			'template'     => 'page-full-hero',
			'content'      => $about_content,
			'thumbnail_id' => ! empty( $media['about_team'] ) ? $media['about_team'] : 0,
			'menu_order'   => 30,
		)
	);

	// 5. Submit Article Page.
	$submit_content = sprintf(
		"<!-- wp:surmag/page-hero %s /-->\n\n",
		wp_json_encode(
			array(
				'badgeIcon'  => 'photogrammetry',
				'badgeLabel' => 'فراخوان نویسندگان و پژوهشگران',
				'title'      => 'ارسال مقاله و یادداشت تخصصی به تحریریه سورمگ',
				'subtitle'   => 'تجربه‌های عملی، آموزش‌های نرم‌افزاری، گزارش پروژه‌های میدانی و ترجمه‌های علمی خود را با جامعه مهندسان نقشه‌بردار به اشتراک بگذارید.',
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "<!-- wp:group {\"className\":\"surmag-page-container\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group surmag-page-container\">\n"
	. sprintf(
		"<!-- wp:surmag/info-cards %s /-->\n\n",
		wp_json_encode(
			array(
				'columns' => 3,
				'items'   => array(
					array(
						'icon'        => 'gis',
						'title'       => 'آموزش‌های نرم‌افزاری',
						'description' => 'راهنماهای گام‌به‌گام کار با QGIS، Civil 3D، SNAP، Metashape، PostGIS و پایتون مکانی.',
					),
					array(
						'icon'        => 'geodesy',
						'title'       => 'تجربه پروژه‌های میدانی',
						'description' => 'چالش‌ها و راهکارهای اجرایی در برداشت‌های GNSS، توتال‌استیشن، پهپاد و هیدروگرافی.',
					),
					array(
						'icon'        => 'remote-sensing',
						'title'       => 'مرور مقالات و فناوری‌های نو',
						'description' => 'معرفی سنجنده‌های جدید، هوش مصنوعی مکانی (GeoAI) و استانداردهای بین‌المللی.',
					),
				),
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "<!-- wp:separator {\"className\":\"divider\"} --><hr class=\"wp-block-separator has-alpha-channel-opacity divider\"/><!-- /wp:separator -->\n\n"
	. "<!-- wp:surmag/contact-form {\"heading\":\"فرم ارسال طرح مقاله یا یادداشت\",\"description\":\"عنوان پیشنهادی، گرایش مرتبط و خلاصه‌ای از مقاله خود را برای تحریریه ارسال کنید.\"} /-->\n"
	. "</div>\n<!-- /wp:group -->";

	$pages['submit-article'] = surmag_ensure_page(
		array(
			'slug'       => 'submit-article',
			'title'      => 'ارسال مقاله',
			'template'   => 'page-full-hero',
			'content'    => $submit_content,
			'menu_order' => 40,
		)
	);

	// 6. Contact Page.
	$opts = surmag_get_options();
	$contact_content = sprintf(
		"<!-- wp:surmag/page-hero %s /-->\n\n",
		wp_json_encode(
			array(
				'badgeIcon'  => 'email',
				'badgeLabel' => 'ارتباط مستقیم',
				'title'      => 'ارتباط با سازمان و تحریریه سورمگ',
				'subtitle'   => 'پرسش‌های علمی، پیشنهادهای همکاری، ارسال یادداشت‌های تخصصی و پیام‌های خود را از طریق راه‌های زیر با ما در میان بگذارید.',
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "<!-- wp:group {\"className\":\"surmag-page-container\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group surmag-page-container\">\n"
	. "<!-- wp:columns {\"style\":{\"spacing\":{\"blockGap\":{\"left\":\"36px\",\"top\":\"30px\"}}}} -->\n<div class=\"wp-block-columns\">\n"
	. "<!-- wp:column {\"width\":\"42%\"} -->\n<div class=\"wp-block-column\" style=\"flex-basis:42%\">\n"
	. sprintf(
		"<!-- wp:surmag/info-cards %s /-->\n",
		wp_json_encode(
			array(
				'columns' => 1,
				'items'   => array(
					array(
						'icon'        => 'location',
						'title'       => 'نشانی تحریریه و ستاد',
						'description' => $opts['address_text'],
					),
					array(
						'icon'        => 'phone',
						'title'       => 'تلفن تماس',
						'description' => $opts['phone_text'],
					),
					array(
						'icon'        => 'email',
						'title'       => 'پست الکترونیک',
						'description' => $opts['contact_email'],
					),
					array(
						'icon'        => 'clock',
						'title'       => 'ساعات پاسخگویی',
						'description' => $opts['hours_text'],
					),
				),
			),
			JSON_UNESCAPED_UNICODE
		)
	)
	. "</div>\n<!-- /wp:column -->\n"
	. "<!-- wp:column {\"width\":\"58%\"} -->\n<div class=\"wp-block-column\" style=\"flex-basis:58%\">\n"
	. "<!-- wp:surmag/contact-form /-->\n"
	. "</div>\n<!-- /wp:column -->\n"
	. "</div>\n<!-- /wp:columns -->\n"
	. "</div>\n<!-- /wp:group -->";

	$pages['contact'] = surmag_ensure_page(
		array(
			'slug'       => 'contact',
			'title'      => 'ارتباط با ما',
			'template'   => 'page-full-hero',
			'content'    => $contact_content,
			'menu_order' => 50,
		)
	);

	// 7. Full Magazine Archive Page.
	$pages['magazine'] = surmag_ensure_page(
		array(
			'slug'       => 'magazine',
			'title'      => 'آرشیو کامل مطالب مجله',
			'template'   => 'page-sidebar',
			'content'    => "<!-- wp:surmag/magazine-feed {\"heading\":\"تمامی مطالب، اخبار و آموزش‌های سورمگ\",\"perPage\":18,\"layout\":\"list\",\"showFilter\":true,\"showArchiveButton\":false} /-->",
			'menu_order' => 60,
		)
	);

	return $pages;
}

/**
 * Helper to create one classic WordPress nav menu if missing, populate items, and attach to a theme location.
 *
 * @param string $location  Theme menu location slug.
 * @param string $menu_name Human-readable menu name in WP Admin -> Appearance -> Menus.
 * @param array  $items     List of menu item specs (supports 'children' array for 1-level submenus).
 */
function surmag_ensure_classic_menu( $location, $menu_name, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}

	if ( ! empty( $locations[ $location ] ) && is_nav_menu( (int) $locations[ $location ] ) ) {
		return;
	}

	$existing = wp_get_nav_menu_object( $menu_name );
	if ( $existing && ! is_wp_error( $existing ) ) {
		$menu_id = (int) $existing->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			return;
		}

		foreach ( $items as $item ) {
			$parent_item_id = wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item['title'],
					'menu-item-url'    => $item['url'],
					'menu-item-status' => 'publish',
					'menu-item-type'   => 'custom',
				)
			);

			if ( ! empty( $item['children'] ) && ! is_wp_error( $parent_item_id ) && $parent_item_id ) {
				foreach ( $item['children'] as $child ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $child['title'],
							'menu-item-url'       => $child['url'],
							'menu-item-parent-id' => (int) $parent_item_id,
							'menu-item-status'    => 'publish',
							'menu-item-type'      => 'custom',
						)
					);
				}
			}
		}
	}

	$locations[ $location ] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Create all 4 editable WordPress classic menus (Header + 3 Footer columns).
 *
 * @param array<string, int> $pages Optional page IDs.
 * @param array<string, int> $terms Optional category IDs.
 */
function surmag_create_classic_menus( $pages = array(), $terms = array() ) {
	$news_term      = ! empty( $terms['news'] ) ? get_term( $terms['news'], 'category' ) : get_category_by_slug( 'news' );
	$tutorials_term = ! empty( $terms['tutorials'] ) ? get_term( $terms['tutorials'], 'category' ) : get_category_by_slug( 'tutorials' );
	$reports_term   = ! empty( $terms['special-report'] ) ? get_term( $terms['special-report'], 'category' ) : get_category_by_slug( 'special-report' );

	$news_url      = ( $news_term && ! is_wp_error( $news_term ) ) ? get_category_link( $news_term->term_id ) : home_url( '/category/news/' );
	$tutorials_url = ( $tutorials_term && ! is_wp_error( $tutorials_term ) ) ? get_category_link( $tutorials_term->term_id ) : home_url( '/category/tutorials/' );
	$reports_url   = ( $reports_term && ! is_wp_error( $reports_term ) ) ? get_category_link( $reports_term->term_id ) : home_url( '/category/special-report/' );

	$fields_url      = ! empty( $pages['fields'] ) ? get_permalink( $pages['fields'] ) : surmag_get_page_url( 'fields', home_url( '/fields/' ) );
	$hydrography_url = ! empty( $pages['hydrography'] ) ? get_permalink( $pages['hydrography'] ) : surmag_get_page_url( 'fields/hydrography', home_url( '/fields/hydrography/' ) );
	$geodesy_url     = ! empty( $pages['geodesy'] ) ? get_permalink( $pages['geodesy'] ) : surmag_get_page_url( 'fields/geodesy', home_url( '/fields/geodesy/' ) );
	$photo_url       = ! empty( $pages['photogrammetry'] ) ? get_permalink( $pages['photogrammetry'] ) : surmag_get_page_url( 'fields/photogrammetry', home_url( '/fields/photogrammetry/' ) );
	$rs_url          = ! empty( $pages['remote-sensing'] ) ? get_permalink( $pages['remote-sensing'] ) : surmag_get_page_url( 'fields/remote-sensing', home_url( '/fields/remote-sensing/' ) );
	$gis_url         = ! empty( $pages['gis'] ) ? get_permalink( $pages['gis'] ) : surmag_get_page_url( 'fields/gis', home_url( '/fields/gis/' ) );
	$org_url         = ! empty( $pages['organization'] ) ? get_permalink( $pages['organization'] ) : surmag_get_page_url( 'organization', home_url( '/organization/' ) );
	$about_url       = ! empty( $pages['about'] ) ? get_permalink( $pages['about'] ) : surmag_get_page_url( 'about', home_url( '/about/' ) );
	$submit_url      = ! empty( $pages['submit-article'] ) ? get_permalink( $pages['submit-article'] ) : surmag_get_page_url( 'submit-article', home_url( '/submit-article/' ) );
	$contact_url     = ! empty( $pages['contact'] ) ? get_permalink( $pages['contact'] ) : surmag_get_page_url( 'contact', home_url( '/contact/' ) );

	surmag_ensure_classic_menu(
		'primary',
		'منوی اصلی سورمگ',
		array(
			array( 'title' => 'صفحه اصلی', 'url' => home_url( '/' ) ),
			array( 'title' => 'اخبار و رویدادها', 'url' => $news_url ),
			array( 'title' => 'آموزش و راهنما', 'url' => $tutorials_url ),
			array(
				'title'    => 'گرایش‌ها',
				'url'      => $fields_url,
				'children' => array(
					array( 'title' => 'هیدروگرافی', 'url' => $hydrography_url ),
					array( 'title' => 'ژئودزی', 'url' => $geodesy_url ),
					array( 'title' => 'فتوگرامتری', 'url' => $photo_url ),
					array( 'title' => 'سنجش از دور', 'url' => $rs_url ),
					array( 'title' => 'سیستم اطلاعات مکانی (GIS)', 'url' => $gis_url ),
				),
			),
			array( 'title' => 'معرفی سازمان', 'url' => $org_url ),
			array( 'title' => 'درباره سورمگ', 'url' => $about_url ),
			array( 'title' => 'ارتباط با ما', 'url' => $contact_url ),
		)
	);

	surmag_ensure_classic_menu(
		'footer-sections',
		'فوتر: بخش‌های مجله',
		array(
			array( 'title' => 'صفحه اول مجله', 'url' => home_url( '/' ) ),
			array( 'title' => 'اخبار و رویدادها', 'url' => $news_url ),
			array( 'title' => 'آموزش و راهنمای فنی', 'url' => $tutorials_url ),
			array( 'title' => 'تحلیل و پرونده ویژه', 'url' => $reports_url ),
			array( 'title' => 'جستجو در آرشیو', 'url' => home_url( '/?s=' ) ),
		)
	);

	surmag_ensure_classic_menu(
		'footer-fields',
		'فوتر: گرایش‌های تخصصی',
		array(
			array( 'title' => 'هیدروگرافی', 'url' => $hydrography_url ),
			array( 'title' => 'ژئودزی', 'url' => $geodesy_url ),
			array( 'title' => 'فتوگرامتری', 'url' => $photo_url ),
			array( 'title' => 'سنجش از دور', 'url' => $rs_url ),
			array( 'title' => 'سیستم اطلاعات مکانی (GIS)', 'url' => $gis_url ),
			array( 'title' => 'مقایسه همه گرایش‌ها', 'url' => $fields_url ),
		)
	);

	surmag_ensure_classic_menu(
		'footer-editorial',
		'فوتر: تحریریه و همکاری',
		array(
			array( 'title' => 'معرفی سازمان نقشه‌برداری', 'url' => $org_url ),
			array( 'title' => 'درباره تحریریه سورمگ', 'url' => $about_url ),
			array( 'title' => 'ارسال مقاله و یادداشت', 'url' => $submit_url ),
			array( 'title' => 'ارتباط با ما', 'url' => $contact_url ),
		)
	);
}

/**
 * Create a default FSE wp_navigation post so the header navigation works out of the box
 * and remains editable in WordPress Site Editor.
 *
 * @param array<string, int> $pages Page IDs.
 * @param array<string, int> $terms Category IDs.
 */
function surmag_create_starter_navigation( $pages, $terms ) {
	surmag_create_classic_menus( $pages, $terms );

	$existing_nav = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing_nav ) ) {
		return;
	}

	$news_url      = ! empty( $terms['news'] ) ? get_category_link( $terms['news'] ) : home_url( '/category/news/' );
	$tutorials_url = ! empty( $terms['tutorials'] ) ? get_category_link( $terms['tutorials'] ) : home_url( '/category/tutorials/' );
	$fields_url    = ! empty( $pages['fields'] ) ? get_permalink( $pages['fields'] ) : home_url( '/fields/' );
	$org_url       = ! empty( $pages['organization'] ) ? get_permalink( $pages['organization'] ) : home_url( '/organization/' );
	$about_url     = ! empty( $pages['about'] ) ? get_permalink( $pages['about'] ) : home_url( '/about/' );
	$contact_url   = ! empty( $pages['contact'] ) ? get_permalink( $pages['contact'] ) : home_url( '/contact/' );

	$sub_items = '';
	$field_map = array(
		'hydrography'    => 'هیدروگرافی',
		'geodesy'        => 'ژئودزی',
		'photogrammetry' => 'فتوگرامتری',
		'remote-sensing' => 'سنجش از دور',
		'gis'            => 'سیستم اطلاعات مکانی (GIS)',
	);
	foreach ( $field_map as $slug => $label ) {
		$url = ! empty( $pages[ $slug ] ) ? get_permalink( $pages[ $slug ] ) : home_url( '/fields/' . $slug . '/' );
		$sub_items .= sprintf(
			'<!-- wp:navigation-link {"label":"%s","url":"%s","kind":"custom"} /-->',
			esc_attr( $label ),
			esc_url( $url )
		);
	}

	$nav_content = sprintf(
		'<!-- wp:navigation-link {"label":"صفحه اصلی","url":"%s","kind":"custom"} /-->'
		. '<!-- wp:navigation-link {"label":"اخبار و رویدادها","url":"%s","kind":"custom"} /-->'
		. '<!-- wp:navigation-link {"label":"آموزش و راهنما","url":"%s","kind":"custom"} /-->'
		. '<!-- wp:navigation-submenu {"label":"گرایش‌ها","url":"%s","kind":"custom"} -->%s<!-- /wp:navigation-submenu -->'
		. '<!-- wp:navigation-link {"label":"معرفی سازمان","url":"%s","kind":"custom"} /-->'
		. '<!-- wp:navigation-link {"label":"درباره سورمگ","url":"%s","kind":"custom"} /-->'
		. '<!-- wp:navigation-link {"label":"ارتباط با ما","url":"%s","kind":"custom"} /-->',
		esc_url( home_url( '/' ) ),
		esc_url( $news_url ),
		esc_url( $tutorials_url ),
		esc_url( $fields_url ),
		$sub_items,
		esc_url( $org_url ),
		esc_url( $about_url ),
		esc_url( $contact_url )
	);

	wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'منوی اصلی سورمگ',
			'post_name'    => 'surmag-primary-navigation',
			'post_content' => $nav_content,
		)
	);
}

/**
 * Ensure classic menus are seeded once on already-activated sites as well.
 */
function surmag_maybe_seed_classic_menus() {
	if ( ! get_option( 'surmag_magazine_page_v1' ) ) {
		surmag_ensure_page(
			array(
				'slug'       => 'magazine',
				'title'      => 'آرشیو کامل مطالب مجله',
				'template'   => 'page-sidebar',
				'content'    => "<!-- wp:surmag/magazine-feed {\"heading\":\"تمامی مطالب، اخبار و آموزش‌های سورمگ\",\"perPage\":18,\"layout\":\"list\",\"showFilter\":true,\"showArchiveButton\":false} /-->",
				'menu_order' => 60,
			)
		);
		update_option( 'surmag_magazine_page_v1', '1' );
	}

	if ( get_option( 'surmag_classic_menus_v1' ) ) {
		return;
	}

	surmag_create_classic_menus();
	update_option( 'surmag_classic_menus_v1', '1' );
}
add_action( 'init', 'surmag_maybe_seed_classic_menus', 20 );

/**
 * Run complete idempotent starter setup (site identity, media, categories, posts, pages, nav).
 *
 * @param bool $force Whether to re-run even if already initialized once.
 */
function surmag_run_starter_setup( $force = false ) {
	if ( ! $force && get_option( 'surmag_starter_initialized' ) ) {
		return;
	}

	$current_name = trim( (string) get_option( 'blogname' ) );
	$default_names = array( '', 'My Blog', 'WordPress', 'وبلاگ من', 'نقشه‌نگار' );
	if ( in_array( $current_name, $default_names, true ) ) {
		update_option( 'blogname', 'سورمگ' );
	}

	$current_desc = trim( (string) get_option( 'blogdescription' ) );
	$default_descs = array( '', 'Just another WordPress site', 'یک سایت وردپرسی دیگر', 'مجله تخصصی نقشه‌برداری' );
	if ( in_array( $current_desc, $default_descs, true ) ) {
		update_option( 'blogdescription', 'مجله تخصصی نقشه‌برداری و علوم مکانی' );
	}

	$media = surmag_import_starter_media();
	$terms = surmag_create_starter_categories();
	surmag_create_starter_posts( $media, $terms );
	$pages = surmag_create_starter_pages( $media );
	surmag_create_starter_navigation( $pages, $terms );

	update_option( 'surmag_starter_initialized', '1' );
}
add_action( 'after_switch_theme', function () {
	surmag_run_starter_setup( false );
} );
