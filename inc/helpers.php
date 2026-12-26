<?php
/**
 * Helper utilities for SurMag theme: Jalali dates, Persian digits, reading time,
 * view counters, breadcrumbs, and safe default asset fallbacks.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Convert Western/Arabic-Indic numerals to Persian digits.
 *
 * @param string|int|float $input Value to convert.
 * @return string
 */
function surmag_fa_digits( $input ) {
	$western = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$arabic  = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );

	$str = str_replace( $western, $persian, (string) $input );
	return str_replace( $arabic, $persian, $str );
}

/**
 * Convert Persian/Arabic numerals to Western ASCII digits.
 *
 * @param string|int|float $input Value to normalize.
 * @return string
 */
function surmag_en_digits( $input ) {
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	$arabic  = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$western = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );

	$str = str_replace( $persian, $western, (string) $input );
	return str_replace( $arabic, $western, $str );
}

/**
 * Pure-PHP Gregorian to Jalali (Shamsi) conversion.
 *
 * @param int $g_y Gregorian year.
 * @param int $g_m Gregorian month.
 * @param int $g_d Gregorian day.
 * @return array{0:int,1:int,2:int} [jy, jm, jd]
 */
function surmag_gregorian_to_jalali( $g_y, $g_m, $g_d ) {
	$g_days_in_month = array( 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31 );
	$j_days_in_month = array( 31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29 );

	$gy = (int) $g_y - 1600;
	$gm = (int) $g_m - 1;
	$gd = (int) $g_d - 1;

	$g_day_no = 365 * $gy + (int) floor( ( $gy + 3 ) / 4 ) - (int) floor( ( $gy + 99 ) / 100 ) + (int) floor( ( $gy + 399 ) / 400 );

	for ( $i = 0; $i < $gm; ++$i ) {
		$g_day_no += $g_days_in_month[ $i ];
	}

	if ( $gm > 1 && ( ( $gy % 4 === 0 && $gy % 100 !== 0 ) || ( $gy % 400 === 0 ) ) ) {
		++$g_day_no;
	}

	$g_day_no += $gd;
	$j_day_no  = $g_day_no - 79;
	$j_np      = (int) floor( $j_day_no / 12053 );
	$j_day_no %= 12053;

	$jy        = 979 + 33 * $j_np + 4 * (int) floor( $j_day_no / 1461 );
	$j_day_no %= 1461;

	if ( $j_day_no >= 366 ) {
		$jy       += (int) floor( ( $j_day_no - 1 ) / 365 );
		$j_day_no  = ( $j_day_no - 1 ) % 365;
	}

	for ( $i = 0; $i < 11 && $j_day_no >= $j_days_in_month[ $i ]; ++$i ) {
		$j_day_no -= $j_days_in_month[ $i ];
	}

	$jm = $i + 1;
	$jd = $j_day_no + 1;

	return array( $jy, $jm, $jd );
}

/**
 * Format a post date or timestamp in Jalali (Shamsi) with Persian month names.
 *
 * @param int|null $post_id Optional post ID.
 * @param string   $style   'full' (۲۹ آذر ۱۴۰۵) or 'numeric' (۱۴۰۵/۰۹/۲۹) or 'year' (۱۴۰۵).
 * @return string
 */
function surmag_format_jalali_date( $post_id = null, $style = 'full' ) {
	$timestamp = $post_id ? get_post_timestamp( $post_id ) : current_time( 'timestamp' );
	if ( ! $timestamp ) {
		$timestamp = time();
	}

	$g_y = (int) gmdate( 'Y', $timestamp );
	$g_m = (int) gmdate( 'm', $timestamp );
	$g_d = (int) gmdate( 'd', $timestamp );

	list( $j_y, $j_m, $j_d ) = surmag_gregorian_to_jalali( $g_y, $g_m, $g_d );

	$months = array(
		1  => 'فروردین',
		2  => 'اردیبهشت',
		3  => 'خرداد',
		4  => 'تیر',
		5  => 'مرداد',
		6  => 'شهریور',
		7  => 'مهر',
		8  => 'آبان',
		9  => 'آذر',
		10 => 'دی',
		11 => 'بهمن',
		12 => 'اسفند',
	);

	if ( 'year' === $style ) {
		return surmag_fa_digits( $j_y );
	}

	if ( 'numeric' === $style ) {
		return surmag_fa_digits( sprintf( '%04d/%02d/%02d', $j_y, $j_m, $j_d ) );
	}

	$month_name = isset( $months[ $j_m ] ) ? $months[ $j_m ] : '';
	return surmag_fa_digits( $j_d ) . ' ' . $month_name . ' ' . surmag_fa_digits( $j_y );
}

/**
 * Estimate or fetch post reading time in Persian ("زمان مطالعه: n دقیقه").
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function surmag_get_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id ) {
		return 'زمان مطالعه: ۳ دقیقه';
	}

	$custom = trim( (string) get_post_meta( $post_id, '_surmag_reading_time', true ) );
	if ( '' !== $custom ) {
		$normalized = trim( surmag_en_digits( $custom ) );
		if ( is_numeric( $normalized ) || preg_match( '/^(\d+)/', $normalized, $matches ) ) {
			$minutes = is_numeric( $normalized ) ? (int) $normalized : (int) $matches[1];
			return 'زمان مطالعه: ' . surmag_fa_digits( max( 1, $minutes ) ) . ' دقیقه';
		}

		$formatted = surmag_fa_digits( $custom );
		return ( false !== strpos( $formatted, 'زمان مطالعه' ) ) ? $formatted : 'زمان مطالعه: ' . $formatted;
	}

	$content    = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
	$word_count = count( preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY ) );
	$minutes    = max( 1, (int) ceil( $word_count / 190 ) );

	return 'زمان مطالعه: ' . surmag_fa_digits( $minutes ) . ' دقیقه';
}

/**
 * Retrieve real post view count from WP Statistics plugin when active.
 * Returns null if WP Statistics is not installed/active so callers can omit view count.
 *
 * @param int|null $post_id Post ID.
 * @return int|null
 */
function surmag_get_post_views( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	if ( ! $post_id || ! function_exists( 'wp_statistics_pages' ) ) {
		return null;
	}

	$permalink = get_permalink( $post_id );
	$uri       = $permalink ? wp_make_link_relative( $permalink ) : '';
	$views     = wp_statistics_pages( 'total', $uri, $post_id );

	return max( 0, (int) $views );
}

/**
 * Get the primary category term for a post.
 *
 * @param int|null $post_id Post ID.
 * @return WP_Term|null
 */
function surmag_get_primary_category( $post_id = null ) {
	$post_id    = $post_id ? $post_id : get_the_ID();
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return null;
	}

	foreach ( $categories as $cat ) {
		if ( 'uncategorized' !== $cat->slug ) {
			return $cat;
		}
	}

	return $categories[0];
}

/**
 * Resolve a post thumbnail URL with smart category-aware fallback to SurMag assets.
 *
 * @param int|null $post_id  Post ID.
 * @param string   $size     WordPress image size.
 * @return string
 */
function surmag_get_post_image_url( $post_id = null, $size = 'large' ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $url ) {
			return $url;
		}
	}

	$cat = surmag_get_primary_category( $post_id );
	$map = array(
		'geodesy'        => 'assets/images/articles/geodesy.jpg',
		'hydrography'    => 'assets/images/articles/hydrography.jpg',
		'photogrammetry' => 'assets/images/articles/photogrammetry.jpg',
		'remote-sensing' => 'assets/images/articles/remote-sensing.jpg',
		'gis'            => 'assets/images/articles/gis.jpg',
		'organization'   => 'assets/images/articles/organization.jpg',
	);

	if ( $cat && isset( $map[ $cat->slug ] ) ) {
		return SURMAG_URI . '/' . $map[ $cat->slug ];
	}

	return SURMAG_URI . '/assets/images/hero/hero-main.jpg';
}

/**
 * Resolve a theme icon SVG URL safely.
 *
 * @param string $slug Icon slug.
 * @return string
 */
function surmag_get_icon_url( $slug ) {
	$allowed = array(
		'clock',
		'email',
		'geodesy',
		'gis',
		'hydrography',
		'location',
		'organization',
		'phone',
		'photogrammetry',
		'remote-sensing',
	);

	$clean = sanitize_key( $slug );
	if ( ! in_array( $clean, $allowed, true ) ) {
		$clean = 'organization';
	}

	return SURMAG_URI . '/assets/icons/' . $clean . '.svg';
}

/**
 * Resolve default image URL from theme assets or attachment ID.
 *
 * @param int    $media_id      Optional WordPress attachment ID.
 * @param string $fallback_path Relative path inside theme directory.
 * @return string
 */
function surmag_resolve_media_url( $media_id = 0, $fallback_path = 'assets/images/hero/hero-main.jpg' ) {
	if ( $media_id ) {
		$url = wp_get_attachment_image_url( (int) $media_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	return SURMAG_URI . '/' . ltrim( $fallback_path, '/' );
}

/**
 * Find permalink for a starter page by slug (supports nested child paths like 'fields/geodesy').
 *
 * @param string $path     Page path.
 * @param string $fallback Fallback URL.
 * @return string
 */
function surmag_get_page_url( $path, $fallback = '' ) {
	$page = get_page_by_path( $path );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return $fallback ? $fallback : home_url( '/' );
}

/**
 * Get site logo URL (custom uploaded logo or default SurMag SVG logo).
 *
 * @return string
 */
function surmag_get_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$url = wp_get_attachment_image_url( (int) $custom_logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	return SURMAG_URI . '/assets/images/logo/logo.svg';
}

/**
 * Generate structured breadcrumb items for current WordPress request.
 *
 * @return array<int, array{label:string, url:string}>
 */
function surmag_get_breadcrumb_items() {
	$items = array(
		array(
			'label' => 'صفحه اصلی',
			'url'   => home_url( '/' ),
		),
	);

	if ( is_front_page() ) {
		return $items;
	}

	if ( is_home() ) {
		$items[] = array(
			'label' => 'مجله و تازه‌ها',
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular( 'post' ) ) {
		$cat = surmag_get_primary_category( get_the_ID() );
		if ( $cat ) {
			$items[] = array(
				'label' => $cat->name,
				'url'   => get_category_link( $cat->term_id ),
			);
		}
		$items[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && isset( $term->name ) ) {
			$items[] = array(
				'label' => $term->name,
				'url'   => '',
			);
		}
		return $items;
	}

	if ( is_author() ) {
		$items[] = array(
			'label' => 'نویسنده: ' . get_the_author(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			'label' => 'جستجو: ' . get_search_query(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_404() ) {
		$items[] = array(
			'label' => 'صفحه یافت نشد (۴۰۴)',
			'url'   => '',
		);
		return $items;
	}

	$items[] = array(
		'label' => wp_get_document_title(),
		'url'   => '',
	);

	return $items;
}

/**
 * Get theme options with sensible defaults.
 *
 * @return array
 */
function surmag_get_options() {
	$defaults = array(
		'contact_email'    => get_option( 'admin_email' ),
		'reply_from_email' => '',
		'reply_from_name'  => '',
		'reply_bcc_admin'  => false,
		'telegram_url'     => '#',
		'linkedin_url'     => '#',
		'instagram_url'    => '#',
		'aparat_url'       => '#',
		'address_text'     => 'تهران، میدان آزادی، بزرگراه شهید لشگری، خیابان معراج، ساختمان مرکزی',
		'phone_text'       => '+98 21 6607 1000 — داخلی تحریریه: ۲۴۵',
		'hours_text'       => 'شنبه تا چهارشنبه، ساعت ۰۸:۰۰ الی ۱۶:۰۰',
	);

	$saved = get_option( 'surmag_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Format a Unix timestamp in Jalali date & time (local WordPress timezone) with Persian digits.
 *
 * @param int $timestamp Unix timestamp.
 * @return string
 */
function surmag_format_jalali_datetime( $timestamp ) {
	$timestamp = $timestamp ? (int) $timestamp : time();

	$g_y  = (int) wp_date( 'Y', $timestamp );
	$g_m  = (int) wp_date( 'm', $timestamp );
	$g_d  = (int) wp_date( 'd', $timestamp );
	$time = wp_date( 'H:i', $timestamp );

	list( $j_y, $j_m, $j_d ) = surmag_gregorian_to_jalali( $g_y, $g_m, $g_d );

	$months = array(
		1  => 'فروردین',
		2  => 'اردیبهشت',
		3  => 'خرداد',
		4  => 'تیر',
		5  => 'مرداد',
		6  => 'شهریور',
		7  => 'مهر',
		8  => 'آبان',
		9  => 'آذر',
		10 => 'دی',
		11 => 'بهمن',
		12 => 'اسفند',
	);

	$month_name = isset( $months[ $j_m ] ) ? $months[ $j_m ] : '';
	return surmag_fa_digits( $j_d ) . ' ' . $month_name . ' ' . surmag_fa_digits( $j_y ) . ' — ' . surmag_fa_digits( $time );
}

/**
 * Resolve sender configuration for admin replies (auto-detecting WP Mail SMTP if configured).
 *
 * @return array{from_email:string, from_name:string, bcc_admin:bool, admin_notify_email:string, smtp_detected:bool, smtp_from_email:string}
 */
function surmag_get_reply_sender_config() {
	$opts            = surmag_get_options();
	$smtp_opts       = get_option( 'wp_mail_smtp', array() );
	$smtp_from_email = '';
	$smtp_from_name  = '';

	if ( is_array( $smtp_opts ) && isset( $smtp_opts['mail'] ) && is_array( $smtp_opts['mail'] ) ) {
		if ( ! empty( $smtp_opts['mail']['from_email'] ) && is_email( $smtp_opts['mail']['from_email'] ) ) {
			$smtp_from_email = sanitize_email( $smtp_opts['mail']['from_email'] );
		}
		if ( ! empty( $smtp_opts['mail']['from_name'] ) ) {
			$smtp_from_name = sanitize_text_field( (string) $smtp_opts['mail']['from_name'] );
		}
	}

	$from_email = '';
	if ( ! empty( $opts['reply_from_email'] ) && is_email( $opts['reply_from_email'] ) ) {
		$from_email = sanitize_email( $opts['reply_from_email'] );
	} elseif ( '' !== $smtp_from_email ) {
		$from_email = $smtp_from_email;
	} else {
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		if ( $host ) {
			$host      = preg_replace( '/^www\./i', '', $host );
			$candidate = 'admin@' . $host;
			if ( is_email( $candidate ) ) {
				$from_email = $candidate;
			}
		}
	}

	if ( '' === $from_email ) {
		$from_email = sanitize_email( get_option( 'admin_email' ) );
	}

	$from_name = '';
	if ( ! empty( $opts['reply_from_name'] ) ) {
		$from_name = sanitize_text_field( (string) $opts['reply_from_name'] );
	} elseif ( '' !== $smtp_from_name ) {
		$from_name = $smtp_from_name;
	} else {
		$from_name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'تحریریه سورمگ';
	}

	$admin_notify = is_email( $opts['contact_email'] ) ? sanitize_email( $opts['contact_email'] ) : sanitize_email( get_option( 'admin_email' ) );

	return array(
		'from_email'         => $from_email,
		'from_name'          => $from_name,
		'bcc_admin'          => ! empty( $opts['reply_bcc_admin'] ),
		'admin_notify_email' => $admin_notify,
		'smtp_detected'      => '' !== $smtp_from_email,
		'smtp_from_email'    => $smtp_from_email,
	);
}

/**
 * Parse legacy plain-text post_content of a surmag_message post into structured fields.
 *
 * @param string $content Raw post content.
 * @return array{name:string, email:string, subject:string, body:string}
 */
function surmag_parse_legacy_message_content( $content ) {
	$result = array(
		'name'    => '',
		'email'   => '',
		'subject' => '',
		'body'    => trim( (string) $content ),
	);

	$normalized = str_replace( array( "\r\n", "\r" ), "\n", (string) $content );

	if ( preg_match( '/^فرستنده:\s*(.+)$/mu', $normalized, $m ) ) {
		$result['name'] = trim( $m[1] );
	}
	if ( preg_match( '/^ایمیل:\s*(.+)$/mu', $normalized, $m ) ) {
		$result['email'] = sanitize_email( trim( $m[1] ) );
	}
	if ( preg_match( '/^موضوع:\s*(.+)$/mu', $normalized, $m ) ) {
		$result['subject'] = trim( $m[1] );
	}
	if ( preg_match( '/متن پیام:\n([\s\S]+)$/u', $normalized, $m ) ) {
		$result['body'] = trim( $m[1] );
	}

	return $result;
}

/**
 * Retrieve normalized structured data for a surmag_message post (including legacy fallback).
 *
 * @param int $post_id Message post ID.
 * @return array|null
 */
function surmag_get_message_data( $post_id ) {
	$post = get_post( absint( $post_id ) );
	if ( ! $post || 'surmag_message' !== $post->post_type || 'publish' !== $post->post_status ) {
		return null;
	}

	$name         = (string) get_post_meta( $post->ID, '_surmag_msg_name', true );
	$email        = (string) get_post_meta( $post->ID, '_surmag_msg_email', true );
	$subject      = (string) get_post_meta( $post->ID, '_surmag_msg_subject', true );
	$body         = (string) get_post_meta( $post->ID, '_surmag_msg_body', true );
	$source_title = (string) get_post_meta( $post->ID, '_surmag_msg_source_title', true );
	$source_url   = (string) get_post_meta( $post->ID, '_surmag_msg_source_url', true );
	$recipient    = (string) get_post_meta( $post->ID, '_surmag_msg_recipient', true );
	$status       = (string) get_post_meta( $post->ID, '_surmag_msg_status', true );
	$direction    = (string) get_post_meta( $post->ID, '_surmag_msg_direction', true );
	$replies      = get_post_meta( $post->ID, '_surmag_msg_replies', true );

	if ( '' === $email || '' === $body || '' === $name ) {
		$parsed = surmag_parse_legacy_message_content( $post->post_content );
		if ( '' === $name && '' !== $parsed['name'] ) {
			$name = $parsed['name'];
		}
		if ( '' === $email && '' !== $parsed['email'] ) {
			$email = $parsed['email'];
		}
		if ( '' === $subject && '' !== $parsed['subject'] ) {
			$subject = $parsed['subject'];
		}
		if ( '' === $body && '' !== $parsed['body'] ) {
			$body = $parsed['body'];
		}
	}

	if ( '' === $subject ) {
		$subject = (string) $post->post_title;
	}

	if ( ! is_array( $replies ) ) {
		$replies = array();
	}

	$allowed_statuses = array( 'new', 'read', 'replied', 'archived' );
	if ( ! in_array( $status, $allowed_statuses, true ) ) {
		$status = ! empty( $replies ) ? 'replied' : 'read';
	}

	if ( 'outbound' !== $direction ) {
		$direction = 'inbound';
	}

	$created_ts = (int) get_post_timestamp( $post->ID );
	if ( ! $created_ts ) {
		$created_ts = time();
	}

	return array(
		'id'            => (int) $post->ID,
		'title'         => (string) $post->post_title,
		'name'          => '' !== $name ? $name : 'کاربر سایت',
		'email'         => sanitize_email( $email ),
		'subject'       => $subject,
		'body'          => $body,
		'source_title'  => $source_title,
		'source_url'    => $source_url,
		'recipient'     => sanitize_email( $recipient ),
		'status'        => $status,
		'direction'     => $direction,
		'replies'       => array_values( $replies ),
		'created_ts'    => $created_ts,
		'last_reply_ts' => (int) get_post_meta( $post->ID, '_surmag_msg_last_reply_at', true ),
	);
}

/**
 * Sanitize an array of scientific/editorial reference entries.
 *
 * @param mixed $raw Raw references array.
 * @return array<int, array{title:string, url:string, note:string}>
 */
function surmag_sanitize_references( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$clean = array();
	foreach ( $raw as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$title = isset( $item['title'] ) ? trim( sanitize_textarea_field( (string) $item['title'] ) ) : '';
		$url   = isset( $item['url'] ) ? trim( esc_url_raw( (string) $item['url'] ) ) : '';
		$note  = isset( $item['note'] ) ? trim( sanitize_text_field( (string) $item['note'] ) ) : '';

		if ( '' === $title && '' === $url && '' === $note ) {
			continue;
		}

		$clean[] = array(
			'title' => $title,
			'url'   => $url,
			'note'  => $note,
		);
	}

	return array_values( $clean );
}

/**
 * Retrieve normalized reference entries for a post.
 *
 * @param int|null $post_id Post ID.
 * @return array<int, array{title:string, url:string, note:string}>
 */
function surmag_get_post_references( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : absint( get_the_ID() );
	if ( ! $post_id ) {
		return array();
	}

	return surmag_sanitize_references( get_post_meta( $post_id, '_surmag_references', true ) );
}

/**
 * Manage per-post inline citation backlinks across the_content and post-source block.
 *
 * @param string   $action  'reset', 'record', or 'get'.
 * @param int      $post_id Post ID.
 * @param int|null $ref_num 1-based reference index (only for 'record').
 * @return mixed
 */
function surmag_citation_backlinks_store( $action, $post_id, $ref_num = null ) {
	static $store = array();

	$post_id = absint( $post_id );
	if ( ! $post_id ) {
		return 'get' === $action ? array() : '';
	}

	if ( 'reset' === $action ) {
		$store[ $post_id ] = array();
		return array();
	}

	if ( 'record' === $action && $ref_num ) {
		$ref_num = absint( $ref_num );
		if ( ! isset( $store[ $post_id ][ $ref_num ] ) ) {
			$store[ $post_id ][ $ref_num ] = array();
		}
		$occ     = count( $store[ $post_id ][ $ref_num ] ) + 1;
		$cite_id = 'surmag-cite-' . $ref_num . '-' . $occ;

		$store[ $post_id ][ $ref_num ][] = $cite_id;
		return $cite_id;
	}

	return isset( $store[ $post_id ] ) ? $store[ $post_id ] : array();
}

/**
 * Parse a citation specification (e.g. "1", "۱، ۲", "1-3", "id=\"1\"") into 1-based indices.
 *
 * @param string $spec      Raw citation specification string.
 * @param int    $max_index Maximum valid reference index.
 * @return array<int, int>
 */
function surmag_parse_citation_numbers( $spec, $max_index ) {
	$max_index = (int) $max_index;
	if ( $max_index < 1 ) {
		return array();
	}

	$normalized = surmag_en_digits( (string) $spec );
	$normalized = preg_replace( '/\b(?:id|ids|n)\s*=\s*/i', '', $normalized );
	$normalized = preg_replace( '/(\d)\s*[-–—]\s*(\d)/u', '$1-$2', $normalized );
	$normalized = str_replace( array( '"', "'", '،', ';', '؛', '|' ), ',', $normalized );

	$parts  = preg_split( '/[\s,]+/', trim( $normalized ), -1, PREG_SPLIT_NO_EMPTY );
	$result = array();

	foreach ( $parts as $part ) {
		if ( preg_match( '/^(\d+)-(\d+)$/', $part, $range ) ) {
			$start = (int) $range[1];
			$end   = (int) $range[2];
			if ( $start > 0 && $end >= $start && ( $end - $start ) <= 25 ) {
				for ( $n = $start; $n <= $end; $n++ ) {
					if ( $n >= 1 && $n <= $max_index && ! in_array( $n, $result, true ) ) {
						$result[] = $n;
					}
				}
			}
		} elseif ( preg_match( '/^\d+$/', $part ) ) {
			$n = (int) $part;
			if ( $n >= 1 && $n <= $max_index && ! in_array( $n, $result, true ) ) {
				$result[] = $n;
			}
		}
	}

	return $result;
}

/**
 * Render HTML superscript citation link(s) for valid 1-based reference indices.
 *
 * @param int   $post_id    Post ID.
 * @param array $nums       Valid 1-based reference indices.
 * @param array $references Post references list.
 * @return string
 */
function surmag_render_citation_sup( $post_id, $nums, $references ) {
	if ( empty( $nums ) ) {
		return '';
	}

	$links = array();
	foreach ( $nums as $num ) {
		$ref = isset( $references[ $num - 1 ] ) ? $references[ $num - 1 ] : null;
		if ( ! $ref ) {
			continue;
		}

		$cite_id   = surmag_citation_backlinks_store( 'record', $post_id, $num );
		$ref_title = '' !== $ref['title'] ? $ref['title'] : ( '' !== $ref['url'] ? $ref['url'] : $ref['note'] );
		$tooltip   = trim( wp_strip_all_tags( $ref_title ) );

		if ( function_exists( 'mb_strlen' ) && mb_strlen( $tooltip, 'UTF-8' ) > 140 ) {
			$tooltip = mb_substr( $tooltip, 0, 137, 'UTF-8' ) . '…';
		}

		$num_fa     = surmag_fa_digits( $num );
		$aria_label = '' !== $tooltip
			? sprintf( 'ارجاع به منبع %s: %s', $num_fa, $tooltip )
			: sprintf( 'ارجاع به منبع %s', $num_fa );

		$links[] = sprintf(
			'<a href="#surmag-ref-%1$d" id="%2$s" class="surmag-citation-link" title="%3$s" aria-label="%4$s">%5$s</a>',
			$num,
			esc_attr( $cite_id ),
			esc_attr( $tooltip ),
			esc_attr( $aria_label ),
			esc_html( $num_fa )
		);
	}

	if ( empty( $links ) ) {
		return '';
	}

	return '<sup class="surmag-citation">[' . implode( '، ', $links ) . ']</sup>';
}

/**
 * Replace inline [ref ...] markers inside post content with anchored citation links.
 *
 * @param string $content Post content HTML.
 * @return string
 */
function surmag_replace_inline_citations( $content ) {
	if ( is_admin() || '' === trim( (string) $content ) || false === stripos( $content, '[ref' ) ) {
		return $content;
	}

	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return $content;
	}

	surmag_citation_backlinks_store( 'reset', $post_id );

	$references = surmag_get_post_references( $post_id );
	if ( empty( $references ) ) {
		return $content;
	}

	$max_index  = count( $references );
	$tokens     = wp_html_split( $content );
	$skip_depth = 0;

	foreach ( $tokens as $i => $token ) {
		if ( 1 === $i % 2 ) {
			if ( preg_match( '/^<(pre|code|script|style|textarea)\b/i', $token ) && ! preg_match( '/\/>$/', $token ) ) {
				++$skip_depth;
			} elseif ( preg_match( '/^<\/(pre|code|script|style|textarea)\b/i', $token ) ) {
				$skip_depth = max( 0, $skip_depth - 1 );
			}
			continue;
		}

		if ( 0 !== $skip_depth || false === stripos( $token, '[ref' ) ) {
			continue;
		}

		$tokens[ $i ] = preg_replace_callback(
			'/\[ref\s+([^\]]+)\]/iu',
			function ( $matches ) use ( $post_id, $references, $max_index ) {
				$nums = surmag_parse_citation_numbers( $matches[1], $max_index );
				if ( empty( $nums ) ) {
					return $matches[0];
				}
				return surmag_render_citation_sup( $post_id, $nums, $references );
			},
			$token
		);
	}

	return implode( '', $tokens );
}
add_filter( 'the_content', 'surmag_replace_inline_citations', 10 );

/**
 * Fallback shortcode for [ref ...] and automatic stripping in wp_trim_excerpt().
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function surmag_ref_shortcode( $atts ) {
	$post_id    = get_the_ID();
	$references = surmag_get_post_references( $post_id );
	if ( ! $post_id || empty( $references ) ) {
		return '';
	}

	$spec = is_array( $atts ) ? implode( ' ', array_map( 'strval', $atts ) ) : (string) $atts;
	$nums = surmag_parse_citation_numbers( $spec, count( $references ) );

	return surmag_render_citation_sup( $post_id, $nums, $references );
}
add_shortcode( 'ref', 'surmag_ref_shortcode' );
