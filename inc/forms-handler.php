<?php
/**
 * Contact Form, Newsletter Subscription, and Magazine Feed AJAX Handlers + Storage CPTs.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register private Admin CPTs for Contact Messages and Newsletter Subscribers.
 */
function surmag_register_storage_cpts() {
	register_post_type(
		'surmag_message',
		array(
			'labels'       => array(
				'name'          => 'پیام‌های تماس',
				'singular_name' => 'پیام تماس',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => false,
			'supports'     => array( 'title', 'editor' ),
		)
	);

	register_post_type(
		'surmag_subscriber',
		array(
			'labels'       => array(
				'name'          => 'اعضای خبرنامه',
				'singular_name' => 'عضو خبرنامه',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => false,
			'supports'     => array( 'title' ),
		)
	);
}
add_action( 'init', 'surmag_register_storage_cpts' );

/**
 * Handle AJAX Contact Form Submission.
 */
function surmag_handle_contact_submission() {
	check_ajax_referer( 'surmag_ajax_nonce', 'nonce' );

	$fullname     = isset( $_POST['fullname'] ) ? sanitize_text_field( wp_unslash( $_POST['fullname'] ) ) : '';
	$email        = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject      = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message      = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$recipient    = isset( $_POST['recipient'] ) ? sanitize_email( wp_unslash( $_POST['recipient'] ) ) : '';
	$source_title = isset( $_POST['source_title'] ) ? sanitize_text_field( wp_unslash( $_POST['source_title'] ) ) : '';
	$source_url   = isset( $_POST['source_url'] ) ? esc_url_raw( wp_unslash( $_POST['source_url'] ) ) : '';

	if ( '' === $source_url ) {
		$referer = wp_get_referer();
		if ( $referer ) {
			$source_url = esc_url_raw( $referer );
		}
	}

	if ( '' === $source_title && '' !== $source_url ) {
		$source_post_id = url_to_postid( $source_url );
		if ( $source_post_id ) {
			$source_title = get_the_title( $source_post_id );
		}
	}

	if ( empty( $fullname ) || empty( $email ) || empty( $subject ) || empty( $message ) ) {
		wp_send_json_error(
			array( 'message' => 'لطفاً تمامی فیلدهای ضروری فرم را تکمیل کنید.' ),
			400
		);
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error(
			array( 'message' => 'نشانی ایمیل واردشده معتبر نیست.' ),
			400
		);
	}

	$options = surmag_get_options();
	$to      = is_email( $recipient ) ? $recipient : ( is_email( $options['contact_email'] ) ? $options['contact_email'] : get_option( 'admin_email' ) );

	$post_content = sprintf(
		"فرستنده: %s\nایمیل: %s\nموضوع: %s\n\nمتن پیام:\n%s",
		$fullname,
		$email,
		$subject,
		$message
	);

	$message_id = wp_insert_post(
		array(
			'post_type'    => 'surmag_message',
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s — %s', $subject, $fullname ),
			'post_content' => $post_content,
		)
	);

	if ( $message_id && ! is_wp_error( $message_id ) ) {
		update_post_meta( $message_id, '_surmag_msg_name', $fullname );
		update_post_meta( $message_id, '_surmag_msg_email', $email );
		update_post_meta( $message_id, '_surmag_msg_subject', $subject );
		update_post_meta( $message_id, '_surmag_msg_body', $message );
		update_post_meta( $message_id, '_surmag_msg_recipient', $to );
		update_post_meta( $message_id, '_surmag_msg_source_title', $source_title );
		update_post_meta( $message_id, '_surmag_msg_source_url', $source_url );
		update_post_meta( $message_id, '_surmag_msg_status', 'new' );
		update_post_meta( $message_id, '_surmag_msg_direction', 'inbound' );
		update_post_meta( $message_id, '_surmag_msg_replies', array() );
	}

	if ( is_email( $to ) ) {
		$mail_subject = sprintf( '[%s] پیام جدید: %s', get_bloginfo( 'name' ) ?: 'سورمگ', $subject );
		$clean_name   = str_replace( array( "\r", "\n" ), '', $fullname );
		$clean_email  = str_replace( array( "\r", "\n" ), '', $email );
		$headers      = array(
			'Content-Type: text/plain; charset=UTF-8',
			sprintf( 'Reply-To: %s <%s>', $clean_name, $clean_email ),
		);

		$mail_body = $post_content;
		if ( '' !== $source_title || '' !== $source_url ) {
			$mail_body .= "\n\nصفحه مبدأ: " . trim( $source_title . ( $source_url ? ' (' . $source_url . ')' : '' ) );
		}
		if ( $message_id && ! is_wp_error( $message_id ) ) {
			$inbox_link = admin_url( 'admin.php?page=surmag-inbox&message_id=' . (int) $message_id );
			$mail_body .= "\n\n---\nبرای مدیریت و ارسال پاسخ مستقیم از طرف ایمیل سایت وارد لینک زیر شوید:\n" . $inbox_link;
		}

		wp_mail( $to, $mail_subject, $mail_body, $headers );
	}

	wp_send_json_success(
		array(
			'message' => sprintf(
				'سپاسگزاریم %s عزیز؛ پیام شما با موضوع «%s» با موفقیت ثبت شد و توسط تحریریه %s بررسی می‌شود.',
				esc_html( $fullname ),
				esc_html( $subject ),
				esc_html( get_bloginfo( 'name' ) ?: 'سورمگ' )
			),
		)
	);
}
add_action( 'wp_ajax_surmag_submit_contact', 'surmag_handle_contact_submission' );
add_action( 'wp_ajax_nopriv_surmag_submit_contact', 'surmag_handle_contact_submission' );

/**
 * Handle AJAX Newsletter Subscription.
 */
function surmag_handle_newsletter_subscription() {
	check_ajax_referer( 'surmag_ajax_nonce', 'nonce' );

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( empty( $email ) || ! is_email( $email ) ) {
		wp_send_json_error(
			array( 'message' => 'لطفاً یک نشانی ایمیل معتبر وارد کنید.' ),
			400
		);
	}

	$existing = get_posts(
		array(
			'post_type'      => 'surmag_subscriber',
			'title'          => $email,
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		wp_send_json_success(
			array( 'message' => 'ایمیل شما پیش‌تر در خبرنامه سورمگ ثبت شده است.' )
		);
	}

	wp_insert_post(
		array(
			'post_type'   => 'surmag_subscriber',
			'post_status' => 'publish',
			'post_title'  => $email,
		)
	);

	wp_send_json_success(
		array( 'message' => 'عضویت شما در خبرنامه تخصصی سورمگ با موفقیت انجام شد.' )
	);
}
add_action( 'wp_ajax_surmag_subscribe_newsletter', 'surmag_handle_newsletter_subscription' );
add_action( 'wp_ajax_nopriv_surmag_subscribe_newsletter', 'surmag_handle_newsletter_subscription' );

/**
 * Handle AJAX category tab filtering in the Magazine Feed block.
 */
function surmag_handle_filter_posts() {
	check_ajax_referer( 'surmag_ajax_nonce', 'nonce' );

	$category_slug = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';
	$per_page      = isset( $_POST['perPage'] ) ? min( 18, max( 2, absint( $_POST['perPage'] ) ) ) : 6;
	$layout        = isset( $_POST['layout'] ) ? sanitize_key( wp_unslash( $_POST['layout'] ) ) : 'list';

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'ignore_sticky_posts' => true,
	);

	if ( ! empty( $category_slug ) && 'all' !== $category_slug ) {
		$args['category_name'] = $category_slug;
	}

	$query = new WP_Query( $args );

	ob_start();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			echo surmag_render_feed_card_html( get_the_ID(), $layout ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		wp_reset_postdata();
	} else {
		echo '<div class="surmag-empty-state"><p>مطلبی در این دسته‌بندی یافت نشد.</p></div>';
	}
	$html = ob_get_clean();

	wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_surmag_filter_posts', 'surmag_handle_filter_posts' );
add_action( 'wp_ajax_nopriv_surmag_filter_posts', 'surmag_handle_filter_posts' );

/**
 * Render one editorial feed card HTML (shared by magazine-feed block and AJAX filter).
 *
 * @param int    $post_id Post ID.
 * @param string $layout  'list' or 'grid'.
 * @return string
 */
function surmag_render_feed_card_html( $post_id, $layout = 'list' ) {
	$permalink    = get_permalink( $post_id );
	$title        = get_the_title( $post_id );
	$excerpt      = wp_trim_words( get_the_excerpt( $post_id ), 24, '...' );
	$image_url    = surmag_get_post_image_url( $post_id, 'surmag-card' );
	$cat          = surmag_get_primary_category( $post_id );
	$date         = surmag_format_jalali_date( $post_id, 'full' );
	$reading_time = surmag_get_reading_time( $post_id );
	$author_id    = get_post_field( 'post_author', $post_id );
	$author_name  = get_the_author_meta( 'display_name', $author_id );
	$difficulty   = get_post_meta( $post_id, '_surmag_difficulty', true );

	$card_class = 'grid' === $layout ? 'article-card surmag-feed-card is-grid' : 'surmag-feed-item';

	ob_start();
	?>
	<article class="<?php echo esc_attr( $card_class ); ?>">
		<a href="<?php echo esc_url( $permalink ); ?>" class="surmag-feed-thumb-wrap">
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $title ); ?>"
				class="surmag-feed-thumb"
				loading="lazy"
			/>
			<?php if ( $difficulty ) : ?>
				<span class="surmag-badge-level"><?php echo esc_html( $difficulty ); ?></span>
			<?php endif; ?>
		</a>
		<div class="surmag-feed-body">
			<div class="surmag-feed-kicker">
				<?php if ( $cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="article-category">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endif; ?>
				<span class="surmag-feed-dot" aria-hidden="true">•</span>
				<span class="surmag-feed-reading"><?php echo esc_html( $reading_time ); ?></span>
			</div>
			<h3 class="surmag-feed-title">
				<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
			</h3>
			<p class="surmag-feed-excerpt"><?php echo esc_html( $excerpt ); ?></p>
			<div class="surmag-feed-meta">
				<span class="surmag-feed-author"><?php echo esc_html( $author_name ); ?></span>
				<span class="surmag-feed-date"><?php echo esc_html( $date ); ?></span>
			</div>
		</div>
	</article>
	<?php
	return ob_get_clean();
}
