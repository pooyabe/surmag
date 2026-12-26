<?php
/**
 * SurMag Admin Email Inbox, Message Management, and Direct SMTP Reply System.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get unread contact message count for admin menu badges.
 *
 * @return int
 */
function surmag_get_unread_messages_count() {
	$query = new WP_Query(
		array(
			'post_type'      => 'surmag_message',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_surmag_msg_status',
			'meta_value'     => 'new',
		)
	);

	return (int) $query->found_posts;
}

/**
 * Compute status counts across all published surmag_message entries.
 *
 * @return array{all:int, new:int, read:int, replied:int, outbound:int, archived:int}
 */
function surmag_get_inbox_counts() {
	$counts = array(
		'all'      => 0,
		'new'      => 0,
		'read'     => 0,
		'replied'  => 0,
		'outbound' => 0,
		'archived' => 0,
	);

	$ids = get_posts(
		array(
			'post_type'      => 'surmag_message',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	foreach ( $ids as $post_id ) {
		$status    = (string) get_post_meta( $post_id, '_surmag_msg_status', true );
		$direction = (string) get_post_meta( $post_id, '_surmag_msg_direction', true );

		if ( '' === $status ) {
			$replies = get_post_meta( $post_id, '_surmag_msg_replies', true );
			$status  = ( is_array( $replies ) && ! empty( $replies ) ) ? 'replied' : 'read';
		}

		if ( 'archived' === $status ) {
			++$counts['archived'];
			continue;
		}

		++$counts['all'];

		if ( 'outbound' === $direction ) {
			++$counts['outbound'];
		} elseif ( isset( $counts[ $status ] ) ) {
			++$counts[ $status ];
		}
	}

	return $counts;
}

/**
 * Get localized Persian label for a message status.
 *
 * @param string $status    Message status ('new', 'read', 'replied', 'archived').
 * @param string $direction Message direction ('inbound', 'outbound').
 * @return string
 */
function surmag_get_message_status_label( $status, $direction = 'inbound' ) {
	if ( 'outbound' === $direction && 'archived' !== $status ) {
		return 'ایمیل ارسالی';
	}

	$labels = array(
		'new'      => 'خوانده‌نشده',
		'read'     => 'خوانده‌شده',
		'replied'  => 'پاسخ‌داده‌شده',
		'archived' => 'بایگانی‌شده',
	);

	return isset( $labels[ $status ] ) ? $labels[ $status ] : 'خوانده‌شده';
}

/**
 * Strip line breaks from email header values to prevent header injection.
 *
 * @param string $value Raw header component.
 * @return string
 */
function surmag_sanitize_mail_header_value( $value ) {
	return trim( str_replace( array( "\r", "\n" ), '', (string) $value ) );
}

/**
 * Build responsive RTL HTML email body for SurMag replies and outbound messages.
 *
 * @param array $args {
 *     @type string     $subject        Email subject.
 *     @type string     $body           Plain text reply body.
 *     @type string     $from_name      Sender display name.
 *     @type string     $from_email     Sender email address.
 *     @type array|null $quoted_message Optional original message data ('name', 'date', 'body').
 * }
 * @return string
 */
function surmag_build_html_email( $args ) {
	$site_name  = get_bloginfo( 'name' ) ?: 'سورمگ';
	$home_url   = home_url( '/' );
	$from_name  = isset( $args['from_name'] ) ? $args['from_name'] : $site_name;
	$from_email = isset( $args['from_email'] ) ? $args['from_email'] : '';
	$body_html  = wpautop( make_clickable( esc_html( (string) $args['body'] ) ) );
	$quoted     = isset( $args['quoted_message'] ) && is_array( $args['quoted_message'] ) ? $args['quoted_message'] : null;

	ob_start();
	?>
	<!DOCTYPE html>
	<html dir="rtl" lang="fa">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	</head>
	<body style="margin:0;padding:24px 12px;background-color:#f3f0e9;font-family:Tahoma,Arial,sans-serif;color:#263238;direction:rtl;text-align:right;">
		<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:640px;margin:0 auto;background-color:#ffffff;border:1px solid #dedbd2;border-radius:10px;overflow:hidden;">
			<tr>
				<td style="background-color:#172c35;padding:18px 24px;border-bottom:3px solid #c5a46d;">
					<div style="font-size:18px;font-weight:bold;color:#ffffff;line-height:1.4;"><?php echo esc_html( $site_name ); ?></div>
					<div style="font-size:12px;color:#dfc79e;margin-top:4px;">پاسخ رسمی از سامانه ارتباطی و تحریریه</div>
				</td>
			</tr>
			<tr>
				<td style="padding:24px;font-size:14px;line-height:1.9;color:#263238;">
					<?php echo $body_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

					<?php if ( $quoted && '' !== trim( (string) $quoted['body'] ) ) : ?>
						<div style="margin-top:24px;padding:14px 16px;background-color:#f8f6f0;border-right:3px solid #c5a46d;border-radius:6px;font-size:12.5px;color:#556064;line-height:1.8;">
							<div style="font-weight:bold;color:#172c35;margin-bottom:6px;">
								در پاسخ به پیام <?php echo esc_html( $quoted['name'] ); ?>
								<?php if ( ! empty( $quoted['date'] ) ) : ?>
									(<?php echo esc_html( $quoted['date'] ); ?>)
								<?php endif; ?>
							</div>
							<div style="white-space:pre-wrap;"><?php echo esc_html( $quoted['body'] ); ?></div>
						</div>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<td style="background-color:#faf8f3;padding:14px 24px;border-top:1px solid #eae7df;font-size:12px;color:#66716e;line-height:1.7;">
					<div>ارسال‌شده توسط <strong style="color:#172c35;"><?php echo esc_html( $from_name ); ?></strong></div>
					<div>
						<a href="<?php echo esc_url( $home_url ); ?>" style="color:#9c7842;text-decoration:none;"><?php echo esc_html( wp_parse_url( $home_url, PHP_URL_HOST ) ?: $home_url ); ?></a>
						<?php if ( $from_email ) : ?>
							&nbsp;|&nbsp;
							<span dir="ltr"><?php echo esc_html( $from_email ); ?></span>
						<?php endif; ?>
					</div>
				</td>
			</tr>
		</table>
	</body>
	</html>
	<?php
	return ob_get_clean();
}

/**
 * Send an email through WordPress / WP Mail SMTP using the configured domain sender.
 *
 * @param array $args {
 *     @type string     $to_email       Recipient email.
 *     @type string     $to_name        Recipient name.
 *     @type string     $subject        Email subject.
 *     @type string     $body           Message body.
 *     @type array|null $quoted_message Optional quoted original message.
 *     @type bool       $bcc_admin      Whether to BCC admin notification email.
 * }
 * @return array{success:bool, error:string, from_email:string, from_name:string}
 */
function surmag_send_inbox_email( $args ) {
	$sender    = surmag_get_reply_sender_config();
	$to_email  = isset( $args['to_email'] ) ? sanitize_email( $args['to_email'] ) : '';
	$to_name   = isset( $args['to_name'] ) ? surmag_sanitize_mail_header_value( sanitize_text_field( $args['to_name'] ) ) : '';
	$subject   = isset( $args['subject'] ) ? surmag_sanitize_mail_header_value( sanitize_text_field( $args['subject'] ) ) : '';
	$body      = isset( $args['body'] ) ? trim( (string) $args['body'] ) : '';
	$bcc_admin = ! empty( $args['bcc_admin'] );

	if ( ! is_email( $to_email ) ) {
		return array(
			'success'    => false,
			'error'      => 'نشانی ایمیل گیرنده معتبر نیست.',
			'from_email' => $sender['from_email'],
			'from_name'  => $sender['from_name'],
		);
	}

	if ( '' === $subject || '' === $body ) {
		return array(
			'success'    => false,
			'error'      => 'موضوع و متن ایمیل نمی‌تواند خالی باشد.',
			'from_email' => $sender['from_email'],
			'from_name'  => $sender['from_name'],
		);
	}

	$from_name  = surmag_sanitize_mail_header_value( $sender['from_name'] );
	$from_email = surmag_sanitize_mail_header_value( $sender['from_email'] );

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
	);

	if ( is_email( $from_email ) ) {
		$formatted_from = '' !== $from_name ? sprintf( '%s <%s>', $from_name, $from_email ) : $from_email;
		$headers[]      = 'From: ' . $formatted_from;
		$headers[]      = 'Reply-To: ' . $formatted_from;
	}

	if ( $bcc_admin && is_email( $sender['admin_notify_email'] ) && strtolower( $sender['admin_notify_email'] ) !== strtolower( $to_email ) ) {
		$headers[] = 'Bcc: ' . surmag_sanitize_mail_header_value( $sender['admin_notify_email'] );
	}

	$to_header = ( '' !== $to_name ) ? sprintf( '%s <%s>', $to_name, $to_email ) : $to_email;
	$html      = surmag_build_html_email(
		array(
			'subject'        => $subject,
			'body'           => $body,
			'from_name'      => $from_name,
			'from_email'     => $from_email,
			'quoted_message' => isset( $args['quoted_message'] ) ? $args['quoted_message'] : null,
		)
	);

	$mail_error    = '';
	$error_capture = function ( $wp_error ) use ( &$mail_error ) {
		if ( is_wp_error( $wp_error ) ) {
			$mail_error = $wp_error->get_error_message();
		}
	};

	add_action( 'wp_mail_failed', $error_capture );
	$sent = wp_mail( $to_header, $subject, $html, $headers );
	remove_action( 'wp_mail_failed', $error_capture );

	if ( ! $sent && '' === $mail_error ) {
		$mail_error = 'ارسال ایمیل از طریق سرور یا افزونه SMTP با خطا مواجه شد. تنظیمات WP Mail SMTP را بررسی کنید.';
	}

	return array(
		'success'    => (bool) $sent,
		'error'      => $mail_error,
		'from_email' => $from_email,
		'from_name'  => $from_name,
	);
}

/**
 * Render one reply entry HTML in the admin inbox conversation thread.
 *
 * @param array $reply Reply record array.
 * @return string
 */
function surmag_render_inbox_reply_item( $reply ) {
	$sender_name = isset( $reply['sender_name'] ) ? $reply['sender_name'] : 'مدیر سایت';
	$from_email  = isset( $reply['from_email'] ) ? $reply['from_email'] : '';
	$to_email    = isset( $reply['to_email'] ) ? $reply['to_email'] : '';
	$subject     = isset( $reply['subject'] ) ? $reply['subject'] : '';
	$body        = isset( $reply['body'] ) ? $reply['body'] : '';
	$sent_ts     = isset( $reply['sent_ts'] ) ? (int) $reply['sent_ts'] : time();
	$date_label  = surmag_format_jalali_datetime( $sent_ts );

	ob_start();
	?>
	<div class="surmag-reply-card">
		<div class="surmag-reply-card-head">
			<div class="surmag-reply-card-meta">
				<strong><?php echo esc_html( $sender_name ); ?></strong>
				<?php if ( $from_email ) : ?>
					<span class="surmag-reply-from" dir="ltr">&lt;<?php echo esc_html( $from_email ); ?>&gt;</span>
				<?php endif; ?>
				<?php if ( $to_email ) : ?>
					<span class="surmag-reply-arrow">←</span>
					<span class="surmag-reply-to" dir="ltr"><?php echo esc_html( $to_email ); ?></span>
				<?php endif; ?>
			</div>
			<div class="surmag-reply-card-date">
				<span class="surmag-status-pill is-replied">ارسال‌شده</span>
				<span><?php echo esc_html( $date_label ); ?></span>
			</div>
		</div>
		<?php if ( $subject ) : ?>
			<div class="surmag-reply-card-subject">موضوع: <?php echo esc_html( $subject ); ?></div>
		<?php endif; ?>
		<div class="surmag-reply-card-body"><?php echo esc_html( $body ); ?></div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * AJAX Handler: Send a direct email reply to a contact message submission.
 */
function surmag_ajax_inbox_send_reply() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'شما دسترسی لازم برای انجام این عملیات را ندارید.' ), 403 );
	}

	check_ajax_referer( 'surmag_inbox_nonce', 'nonce' );

	$message_id    = isset( $_POST['message_id'] ) ? absint( $_POST['message_id'] ) : 0;
	$reply_subject = isset( $_POST['reply_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['reply_subject'] ) ) : '';
	$reply_body    = isset( $_POST['reply_body'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reply_body'] ) ) : '';
	$include_quote = ! empty( $_POST['include_quote'] );
	$bcc_admin     = ! empty( $_POST['bcc_admin'] );

	$msg = surmag_get_message_data( $message_id );
	if ( ! $msg ) {
		wp_send_json_error( array( 'message' => 'پیام موردنظر یافت نشد.' ), 404 );
	}

	if ( ! is_email( $msg['email'] ) ) {
		wp_send_json_error( array( 'message' => 'ایمیل معتبری برای فرستنده این پیام ثبت نشده است.' ), 400 );
	}

	if ( '' === trim( $reply_subject ) || '' === trim( $reply_body ) ) {
		wp_send_json_error( array( 'message' => 'لطفاً موضوع و متن پاسخ را وارد کنید.' ), 400 );
	}

	$quoted = null;
	if ( $include_quote ) {
		$quoted = array(
			'name' => $msg['name'],
			'date' => surmag_format_jalali_datetime( $msg['created_ts'] ),
			'body' => $msg['body'],
		);
	}

	$send_result = surmag_send_inbox_email(
		array(
			'to_email'       => $msg['email'],
			'to_name'        => $msg['name'],
			'subject'        => $reply_subject,
			'body'           => $reply_body,
			'quoted_message' => $quoted,
			'bcc_admin'      => $bcc_admin,
		)
	);

	if ( ! $send_result['success'] ) {
		wp_send_json_error( array( 'message' => $send_result['error'] ), 500 );
	}

	$current_user = wp_get_current_user();
	$now_ts       = time();
	$reply_entry  = array(
		'id'          => uniqid( 'reply_', true ),
		'sent_ts'     => $now_ts,
		'sender_id'   => (int) $current_user->ID,
		'sender_name' => $current_user->display_name ? $current_user->display_name : 'مدیر سایت',
		'from_email'  => $send_result['from_email'],
		'to_email'    => $msg['email'],
		'subject'     => $reply_subject,
		'body'        => $reply_body,
	);

	$replies   = $msg['replies'];
	$replies[] = $reply_entry;

	update_post_meta( $message_id, '_surmag_msg_replies', $replies );
	update_post_meta( $message_id, '_surmag_msg_status', 'replied' );
	update_post_meta( $message_id, '_surmag_msg_last_reply_at', $now_ts );

	wp_send_json_success(
		array(
			'message'      => sprintf( 'پاسخ شما با موفقیت از طریق %s به %s ارسال شد.', $send_result['from_email'], $msg['email'] ),
			'replyHtml'    => surmag_render_inbox_reply_item( $reply_entry ),
			'replyCount'   => count( $replies ),
			'status'       => 'replied',
			'statusLabel'  => surmag_get_message_status_label( 'replied', $msg['direction'] ),
			'counts'       => surmag_get_inbox_counts(),
		)
	);
}
add_action( 'wp_ajax_surmag_inbox_send_reply', 'surmag_ajax_inbox_send_reply' );

/**
 * AJAX Handler: Compose and send a standalone email from the site email address.
 */
function surmag_ajax_inbox_compose_email() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'شما دسترسی لازم برای انجام این عملیات را ندارید.' ), 403 );
	}

	check_ajax_referer( 'surmag_inbox_nonce', 'nonce' );

	$to_email  = isset( $_POST['to_email'] ) ? sanitize_email( wp_unslash( $_POST['to_email'] ) ) : '';
	$to_name   = isset( $_POST['to_name'] ) ? sanitize_text_field( wp_unslash( $_POST['to_name'] ) ) : '';
	$subject   = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$body      = isset( $_POST['body'] ) ? sanitize_textarea_field( wp_unslash( $_POST['body'] ) ) : '';
	$bcc_admin = ! empty( $_POST['bcc_admin'] );

	if ( ! is_email( $to_email ) ) {
		wp_send_json_error( array( 'message' => 'لطفاً یک نشانی ایمیل معتبر وارد کنید.' ), 400 );
	}

	if ( '' === trim( $subject ) || '' === trim( $body ) ) {
		wp_send_json_error( array( 'message' => 'موضوع و متن ایمیل الزامی است.' ), 400 );
	}

	$send_result = surmag_send_inbox_email(
		array(
			'to_email'  => $to_email,
			'to_name'   => $to_name,
			'subject'   => $subject,
			'body'      => $body,
			'bcc_admin' => $bcc_admin,
		)
	);

	if ( ! $send_result['success'] ) {
		wp_send_json_error( array( 'message' => $send_result['error'] ), 500 );
	}

	$display_name = '' !== $to_name ? $to_name : $to_email;
	$post_content = sprintf(
		"گیرنده: %s\nایمیل: %s\nموضوع: %s\n\nمتن پیام:\n%s",
		$display_name,
		$to_email,
		$subject,
		$body
	);

	$new_id = wp_insert_post(
		array(
			'post_type'    => 'surmag_message',
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s — %s', $subject, $display_name ),
			'post_content' => $post_content,
		)
	);

	if ( $new_id && ! is_wp_error( $new_id ) ) {
		$now_ts = time();

		update_post_meta( $new_id, '_surmag_msg_name', $display_name );
		update_post_meta( $new_id, '_surmag_msg_email', $to_email );
		update_post_meta( $new_id, '_surmag_msg_subject', $subject );
		update_post_meta( $new_id, '_surmag_msg_body', $body );
		update_post_meta( $new_id, '_surmag_msg_recipient', $send_result['from_email'] );
		update_post_meta( $new_id, '_surmag_msg_source_title', 'ارسال مستقیم از پیشخوان' );
		update_post_meta( $new_id, '_surmag_msg_status', 'replied' );
		update_post_meta( $new_id, '_surmag_msg_direction', 'outbound' );
		update_post_meta( $new_id, '_surmag_msg_last_reply_at', $now_ts );
		update_post_meta( $new_id, '_surmag_msg_replies', array() );
	}

	wp_send_json_success(
		array(
			'message'     => sprintf( 'ایمیل با موفقیت از طرف %s به %s ارسال شد.', $send_result['from_email'], $to_email ),
			'redirectUrl' => $new_id && ! is_wp_error( $new_id )
				? admin_url( 'admin.php?page=surmag-inbox&status=outbound&message_id=' . (int) $new_id )
				: admin_url( 'admin.php?page=surmag-inbox&status=outbound' ),
		)
	);
}
add_action( 'wp_ajax_surmag_inbox_compose_email', 'surmag_ajax_inbox_compose_email' );

/**
 * AJAX Handler: Update message status (read, unread, archive, unarchive, delete).
 */
function surmag_ajax_inbox_update_status() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'شما دسترسی لازم برای انجام این عملیات را ندارید.' ), 403 );
	}

	check_ajax_referer( 'surmag_inbox_nonce', 'nonce' );

	$message_id  = isset( $_POST['message_id'] ) ? absint( $_POST['message_id'] ) : 0;
	$action_type = isset( $_POST['action_type'] ) ? sanitize_key( wp_unslash( $_POST['action_type'] ) ) : '';

	$msg = surmag_get_message_data( $message_id );
	if ( ! $msg ) {
		wp_send_json_error( array( 'message' => 'پیام موردنظر یافت نشد.' ), 404 );
	}

	if ( 'delete' === $action_type ) {
		wp_trash_post( $message_id );
		wp_send_json_success(
			array(
				'deleted' => true,
				'message' => 'پیام با موفقیت به زباله‌دان منتقل شد.',
				'counts'  => surmag_get_inbox_counts(),
			)
		);
	}

	$new_status = $msg['status'];
	if ( 'mark_unread' === $action_type ) {
		$new_status = 'new';
	} elseif ( 'mark_read' === $action_type ) {
		$new_status = ! empty( $msg['replies'] ) ? 'replied' : 'read';
	} elseif ( 'archive' === $action_type ) {
		$new_status = 'archived';
	} elseif ( 'unarchive' === $action_type ) {
		$new_status = ! empty( $msg['replies'] ) ? 'replied' : 'read';
	} else {
		wp_send_json_error( array( 'message' => 'عملیات نامعتبر است.' ), 400 );
	}

	update_post_meta( $message_id, '_surmag_msg_status', $new_status );

	wp_send_json_success(
		array(
			'deleted'     => false,
			'status'      => $new_status,
			'statusLabel' => surmag_get_message_status_label( $new_status, $msg['direction'] ),
			'counts'      => surmag_get_inbox_counts(),
		)
	);
}
add_action( 'wp_ajax_surmag_inbox_update_status', 'surmag_ajax_inbox_update_status' );

/**
 * Query filtered surmag_message posts for the inbox list.
 *
 * @param array $args Filter arguments ('status', 'search', 'paged', 'per_page').
 * @return WP_Query
 */
function surmag_query_inbox_messages( $args ) {
	$status   = isset( $args['status'] ) ? sanitize_key( $args['status'] ) : 'all';
	$search   = isset( $args['search'] ) ? sanitize_text_field( $args['search'] ) : '';
	$paged    = isset( $args['paged'] ) ? max( 1, absint( $args['paged'] ) ) : 1;
	$per_page = isset( $args['per_page'] ) ? max( 5, absint( $args['per_page'] ) ) : 15;

	$query_args = array(
		'post_type'      => 'surmag_message',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( '' !== $search ) {
		$query_args['s'] = $search;
	}

	$meta_query = array();

	if ( 'archived' === $status ) {
		$meta_query[] = array(
			'key'   => '_surmag_msg_status',
			'value' => 'archived',
		);
	} else {
		$meta_query[] = array(
			'relation' => 'OR',
			array(
				'key'     => '_surmag_msg_status',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => '_surmag_msg_status',
				'value'   => 'archived',
				'compare' => '!=',
			),
		);

		if ( 'new' === $status ) {
			$meta_query[] = array(
				'key'   => '_surmag_msg_status',
				'value' => 'new',
			);
		} elseif ( 'read' === $status ) {
			$meta_query[] = array(
				'relation' => 'AND',
				array(
					'relation' => 'OR',
					array(
						'key'     => '_surmag_msg_direction',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_surmag_msg_direction',
						'value'   => 'outbound',
						'compare' => '!=',
					),
				),
				array(
					'relation' => 'OR',
					array(
						'key'     => '_surmag_msg_status',
						'value'   => 'read',
					),
					array(
						'key'     => '_surmag_msg_status',
						'compare' => 'NOT EXISTS',
					),
				),
			);
		} elseif ( 'replied' === $status ) {
			$meta_query[] = array(
				'relation' => 'AND',
				array(
					'key'   => '_surmag_msg_status',
					'value' => 'replied',
				),
				array(
					'relation' => 'OR',
					array(
						'key'     => '_surmag_msg_direction',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_surmag_msg_direction',
						'value'   => 'outbound',
						'compare' => '!=',
					),
				),
			);
		} elseif ( 'outbound' === $status ) {
			$meta_query[] = array(
				'key'   => '_surmag_msg_direction',
				'value' => 'outbound',
			);
		}
	}

	if ( ! empty( $meta_query ) ) {
		$query_args['meta_query'] = $meta_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	}

	return new WP_Query( $query_args );
}

/**
 * Render the SurMag Email Inbox & Contact Management Admin Page.
 */
function surmag_render_inbox_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$status      = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$search      = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$paged       = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$explicit_select = isset( $_GET['message_id'] ) && absint( $_GET['message_id'] ) > 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$selected_id     = $explicit_select ? absint( $_GET['message_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$allowed_tabs = array( 'all', 'new', 'read', 'replied', 'outbound', 'archived' );
	if ( ! in_array( $status, $allowed_tabs, true ) ) {
		$status = 'all';
	}

	$list_query = surmag_query_inbox_messages(
		array(
			'status'   => $status,
			'search'   => $search,
			'paged'    => $paged,
			'per_page' => 15,
		)
	);

	$messages = array();
	if ( $list_query->have_posts() ) {
		foreach ( $list_query->posts as $post_obj ) {
			$item = surmag_get_message_data( $post_obj->ID );
			if ( $item ) {
				$messages[] = $item;
			}
		}
	}

	if ( ! $selected_id && ! empty( $messages ) ) {
		$selected_id = $messages[0]['id'];
	}

	$selected_msg = $selected_id ? surmag_get_message_data( $selected_id ) : null;

	// Automatically mark unread messages as read when explicitly opened.
	if ( $explicit_select && $selected_msg && 'new' === $selected_msg['status'] ) {
		update_post_meta( $selected_msg['id'], '_surmag_msg_status', 'read' );
		$selected_msg['status'] = 'read';
		foreach ( $messages as &$msg_row ) {
			if ( $msg_row['id'] === $selected_msg['id'] ) {
				$msg_row['status'] = 'read';
			}
		}
		unset( $msg_row );
	}

	$counts        = surmag_get_inbox_counts();
	$sender_config = surmag_get_reply_sender_config();
	$base_url      = admin_url( 'admin.php?page=surmag-inbox' );

	$tabs = array(
		'all'      => 'همه پیام‌ها',
		'new'      => 'خوانده‌نشده',
		'read'     => 'خوانده‌شده',
		'replied'  => 'پاسخ‌داده‌شده',
		'outbound' => 'ارسالی‌ها',
		'archived' => 'بایگانی',
	);
	?>
	<div class="wrap surmag-inbox-wrap" dir="rtl">
		<div class="surmag-inbox-header">
			<div class="surmag-inbox-title-area">
				<h1>صندوق پیام‌ها و ارتباط ایمیلی سورمگ</h1>
				<p class="surmag-inbox-subtitle">
					مشاهده، مدیریت و پاسخ‌گویی مستقیم به فرم‌های «ارتباط با ما» و «ارسال مقاله» با ایمیل رسمی دامنه
				</p>
			</div>
			<div class="surmag-inbox-header-actions">
				<div class="surmag-sender-badge" title="نشانی ارسال پاسخ‌ها">
					<span class="dashicons dashicons-email-alt"></span>
					<span>ارسال با: <strong dir="ltr"><?php echo esc_html( $sender_config['from_email'] ); ?></strong></span>
					<?php if ( $sender_config['smtp_detected'] ) : ?>
						<span class="surmag-smtp-pill">WP Mail SMTP فعال</span>
					<?php endif; ?>
				</div>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=surmag-settings#surmag-mail-settings' ) ); ?>" class="button">تنظیمات ایمیل</a>
				<button type="button" class="button button-primary surmag-open-compose-btn" id="surmag-open-compose">
					+ ارسال ایمیل جدید
				</button>
			</div>
		</div>

		<div class="surmag-inbox-toolbar">
			<nav class="surmag-inbox-tabs" aria-label="فیلتر وضعیت پیام‌ها">
				<?php
				foreach ( $tabs as $tab_key => $tab_label ) :
					$tab_url   = add_query_arg(
						array(
							'status' => $tab_key,
							's'      => '' !== $search ? $search : false,
						),
						$base_url
					);
					$is_active = ( $status === $tab_key );
					$tab_count = isset( $counts[ $tab_key ] ) ? (int) $counts[ $tab_key ] : 0;
					?>
					<a
						href="<?php echo esc_url( $tab_url ); ?>"
						class="surmag-inbox-tab <?php echo $is_active ? 'is-active' : ''; ?>"
						data-tab-key="<?php echo esc_attr( $tab_key ); ?>"
					>
						<span><?php echo esc_html( $tab_label ); ?></span>
						<span class="surmag-tab-count <?php echo ( 'new' === $tab_key && $tab_count > 0 ) ? 'has-unread' : ''; ?>" data-count-key="<?php echo esc_attr( $tab_key ); ?>">
							<?php echo esc_html( surmag_fa_digits( $tab_count ) ); ?>
						</span>
					</a>
				<?php endforeach; ?>
			</nav>

			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="surmag-inbox-search">
				<input type="hidden" name="page" value="surmag-inbox" />
				<input type="hidden" name="status" value="<?php echo esc_attr( $status ); ?>" />
				<input
					type="search"
					name="s"
					value="<?php echo esc_attr( $search ); ?>"
					placeholder="جستجو در نام، ایمیل، موضوع یا متن پیام..."
					class="regular-text"
				/>
				<button type="submit" class="button">جستجو</button>
				<?php if ( '' !== $search ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'status', $status, $base_url ) ); ?>" class="button">پاک کردن</a>
				<?php endif; ?>
			</form>
		</div>

		<div class="surmag-inbox-layout">
			<!-- Messages List Column -->
			<aside class="surmag-inbox-list-pane" aria-label="فهرست پیام‌ها">
				<?php if ( empty( $messages ) ) : ?>
					<div class="surmag-inbox-empty">
						<span class="dashicons dashicons-email"></span>
						<p>پیامی در این بخش یافت نشد.</p>
					</div>
				<?php else : ?>
					<div class="surmag-message-list">
						<?php
						foreach ( $messages as $item ) :
							$is_selected = ( $selected_msg && $selected_msg['id'] === $item['id'] );
							$row_url     = add_query_arg(
								array(
									'status'     => $status,
									's'          => '' !== $search ? $search : false,
									'paged'      => $paged > 1 ? $paged : false,
									'message_id' => $item['id'],
								),
								$base_url
							);
							$row_classes = array( 'surmag-message-row' );
							if ( $is_selected ) {
								$row_classes[] = 'is-selected';
							}
							if ( 'new' === $item['status'] ) {
								$row_classes[] = 'is-unread';
							}
							if ( 'outbound' === $item['direction'] ) {
								$row_classes[] = 'is-outbound';
							}
							$reply_count = count( $item['replies'] );
							$excerpt     = wp_trim_words( preg_replace( '/\s+/u', ' ', (string) $item['body'] ), 14, '...' );
							?>
							<a
								href="<?php echo esc_url( $row_url ); ?>"
								class="<?php echo esc_attr( implode( ' ', $row_classes ) ); ?>"
								data-message-id="<?php echo esc_attr( (string) $item['id'] ); ?>"
							>
								<div class="surmag-row-top">
									<span class="surmag-row-sender">
										<?php if ( 'new' === $item['status'] ) : ?>
											<span class="surmag-unread-dot" aria-label="خوانده‌نشده"></span>
										<?php endif; ?>
										<?php echo esc_html( $item['name'] ); ?>
									</span>
									<span class="surmag-row-date"><?php echo esc_html( surmag_format_jalali_datetime( $item['created_ts'] ) ); ?></span>
								</div>
								<div class="surmag-row-subject"><?php echo esc_html( $item['subject'] ); ?></div>
								<?php if ( '' !== $excerpt ) : ?>
									<div class="surmag-row-excerpt"><?php echo esc_html( $excerpt ); ?></div>
								<?php endif; ?>
								<div class="surmag-row-bottom">
									<span class="surmag-status-pill is-<?php echo esc_attr( 'outbound' === $item['direction'] && 'archived' !== $item['status'] ? 'outbound' : $item['status'] ); ?>">
										<?php echo esc_html( surmag_get_message_status_label( $item['status'], $item['direction'] ) ); ?>
									</span>
									<?php if ( $item['source_title'] ) : ?>
										<span class="surmag-source-chip"><?php echo esc_html( $item['source_title'] ); ?></span>
									<?php endif; ?>
									<?php if ( $reply_count > 0 && 'inbound' === $item['direction'] ) : ?>
										<span class="surmag-reply-count-chip"><?php echo esc_html( surmag_fa_digits( $reply_count ) ); ?> پاسخ</span>
									<?php endif; ?>
								</div>
							</a>
						<?php endforeach; ?>
					</div>

					<?php if ( $list_query->max_num_pages > 1 ) : ?>
						<div class="surmag-inbox-pagination">
							<?php
							echo wp_kses_post(
								paginate_links(
									array(
										'base'      => add_query_arg( 'paged', '%#%' ),
										'format'    => '',
										'current'   => $paged,
										'total'     => (int) $list_query->max_num_pages,
										'prev_text' => '‹ قبلی',
										'next_text' => 'بعدی ›',
									)
								)
							);
							?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</aside>

			<!-- Message Detail & Direct Reply Composer Column -->
			<main class="surmag-inbox-detail-pane" aria-label="جزئیات پیام و ارسال پاسخ">
				<?php if ( ! $selected_msg ) : ?>
					<div class="surmag-inbox-empty is-detail">
						<span class="dashicons dashicons-format-chat"></span>
						<h2>پیامی برای نمایش انتخاب نشده است</h2>
						<p>از فهرست سمت راست یک پیام را انتخاب کنید یا با دکمه «ارسال ایمیل جدید» پیام مستقیمی از نشانی سایت بفرستید.</p>
					</div>
				<?php else : ?>
					<div class="surmag-detail-card" data-message-id="<?php echo esc_attr( (string) $selected_msg['id'] ); ?>">
						<div class="surmag-detail-header">
							<div class="surmag-detail-title-wrap">
								<div class="surmag-detail-badges">
									<span class="surmag-status-pill is-<?php echo esc_attr( 'outbound' === $selected_msg['direction'] && 'archived' !== $selected_msg['status'] ? 'outbound' : $selected_msg['status'] ); ?>" id="surmag-detail-status-pill">
										<?php echo esc_html( surmag_get_message_status_label( $selected_msg['status'], $selected_msg['direction'] ) ); ?>
									</span>
									<?php if ( $selected_msg['source_title'] ) : ?>
										<span class="surmag-source-chip">
											فرم صفحه:
											<?php if ( $selected_msg['source_url'] ) : ?>
												<a href="<?php echo esc_url( $selected_msg['source_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $selected_msg['source_title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $selected_msg['source_title'] ); ?>
											<?php endif; ?>
										</span>
									<?php endif; ?>
								</div>
								<h2 class="surmag-detail-subject"><?php echo esc_html( $selected_msg['subject'] ); ?></h2>
							</div>

							<div class="surmag-detail-actions">
								<?php if ( 'inbound' === $selected_msg['direction'] ) : ?>
									<button
										type="button"
										class="button surmag-status-action-btn"
										data-action-type="mark_unread"
										data-message-id="<?php echo esc_attr( (string) $selected_msg['id'] ); ?>"
									>
										علامت به‌عنوان خوانده‌نشده
									</button>
								<?php endif; ?>
								<?php if ( 'archived' === $selected_msg['status'] ) : ?>
									<button
										type="button"
										class="button surmag-status-action-btn"
										data-action-type="unarchive"
										data-message-id="<?php echo esc_attr( (string) $selected_msg['id'] ); ?>"
									>
										بازگردانی از بایگانی
									</button>
								<?php else : ?>
									<button
										type="button"
										class="button surmag-status-action-btn"
										data-action-type="archive"
										data-message-id="<?php echo esc_attr( (string) $selected_msg['id'] ); ?>"
									>
										بایگانی
									</button>
								<?php endif; ?>
								<button
									type="button"
									class="button surmag-delete-msg-btn surmag-status-action-btn"
									data-action-type="delete"
									data-message-id="<?php echo esc_attr( (string) $selected_msg['id'] ); ?>"
								>
									حذف
								</button>
							</div>
						</div>

						<div class="surmag-sender-info-grid">
							<div>
								<span class="surmag-meta-label"><?php echo 'outbound' === $selected_msg['direction'] ? 'گیرنده:' : 'فرستنده:'; ?></span>
								<strong><?php echo esc_html( $selected_msg['name'] ); ?></strong>
							</div>
							<div>
								<span class="surmag-meta-label">ایمیل:</span>
								<?php if ( $selected_msg['email'] ) : ?>
									<code dir="ltr" class="surmag-email-chip"><?php echo esc_html( $selected_msg['email'] ); ?></code>
									<button type="button" class="button-link surmag-copy-email-btn" data-copy-email="<?php echo esc_attr( $selected_msg['email'] ); ?>">کپی</button>
								<?php else : ?>
									<span>ثبت نشده</span>
								<?php endif; ?>
							</div>
							<div>
								<span class="surmag-meta-label">تاریخ ثبت:</span>
								<span><?php echo esc_html( surmag_format_jalali_datetime( $selected_msg['created_ts'] ) ); ?></span>
							</div>
							<?php if ( $selected_msg['recipient'] ) : ?>
								<div>
									<span class="surmag-meta-label"><?php echo 'outbound' === $selected_msg['direction'] ? 'ارسال‌شده از:' : 'اعلان به:'; ?></span>
									<span dir="ltr"><?php echo esc_html( $selected_msg['recipient'] ); ?></span>
								</div>
							<?php endif; ?>
						</div>

						<div class="surmag-original-message-box">
							<div class="surmag-box-caption">
								<?php echo 'outbound' === $selected_msg['direction'] ? 'متن ایمیل ارسالی' : 'متن پیام ثبت‌شده در فرم'; ?>
							</div>
							<div class="surmag-message-body-text"><?php echo esc_html( $selected_msg['body'] ); ?></div>
						</div>

						<!-- Sent Replies Thread -->
						<div class="surmag-replies-thread" id="surmag-replies-thread" <?php echo empty( $selected_msg['replies'] ) ? 'style="display:none;"' : ''; ?>>
							<div class="surmag-box-caption">
								تاریخچه پاسخ‌های ارسالی (<span id="surmag-thread-count"><?php echo esc_html( surmag_fa_digits( count( $selected_msg['replies'] ) ) ); ?></span>)
							</div>
							<div class="surmag-replies-list" id="surmag-replies-list">
								<?php
								foreach ( $selected_msg['replies'] as $reply_item ) {
									echo surmag_render_inbox_reply_item( $reply_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}
								?>
							</div>
						</div>

						<!-- Direct Email Reply Form -->
						<?php if ( is_email( $selected_msg['email'] ) ) : ?>
							<div class="surmag-reply-composer">
								<div class="surmag-composer-header">
									<h3>ارسال پاسخ ایمیلی مستقیم</h3>
									<div class="surmag-composer-route">
										<span>از طرف: <strong dir="ltr"><?php echo esc_html( $sender_config['from_name'] . ' <' . $sender_config['from_email'] . '>' ); ?></strong></span>
										<span>به: <strong dir="ltr"><?php echo esc_html( $selected_msg['email'] ); ?></strong></span>
									</div>
								</div>

								<div class="surmag-quick-templates">
									<span>پاسخ آماده:</span>
									<button
										type="button"
										class="button button-small surmag-quick-tpl-btn"
										data-tpl-text="<?php echo esc_attr( sprintf( "سلام %s عزیز،\n\nپیام شما با موفقیت دریافت شد و توسط تیم تحریریه سورمگ در دست بررسی است. نتیجه در اسرع وقت به اطلاع شما خواهد رسید.\n\nبا احترام\nتحریریه سورمگ", $selected_msg['name'] ) ); ?>"
									>
										تأیید دریافت پیام
									</button>
									<button
										type="button"
										class="button button-small surmag-quick-tpl-btn"
										data-tpl-text="<?php echo esc_attr( sprintf( "سلام %s عزیز،\n\nاز ارسال طرح و پیشنهاد مقاله شما برای مجله سورمگ سپاسگزاریم. لطفاً در صورت امکان سرفصل‌های پیشنهادی یا فایل پیش‌نویس مقاله خود را در پاسخ به همین ایمیل برای بررسی نهایی تحریریه ارسال فرمایید.\n\nبا احترام\nتحریریه سورمگ", $selected_msg['name'] ) ); ?>"
									>
										دعوت به ارسال فایل مقاله
									</button>
									<button
										type="button"
										class="button button-small surmag-quick-tpl-btn"
										data-tpl-text="<?php echo esc_attr( sprintf( "سلام %s عزیز،\n\nبرای بررسی دقیق‌تر درخواست شما، لطفاً جزئیات تکمیلی را در پاسخ به همین ایمیل برای ما ارسال فرمایید.\n\nبا احترام\nتحریریه سورمگ", $selected_msg['name'] ) ); ?>"
									>
										درخواست اطلاعات تکمیلی
									</button>
								</div>

								<form id="surmag-reply-form" class="surmag-reply-form">
									<input type="hidden" name="message_id" value="<?php echo esc_attr( (string) $selected_msg['id'] ); ?>" />

									<div class="surmag-form-row">
										<label for="surmag-reply-subject">موضوع ایمیل پاسخ:</label>
										<input
											type="text"
											id="surmag-reply-subject"
											name="reply_subject"
											class="large-text"
											value="<?php echo esc_attr( 'پاسخ: ' . $selected_msg['subject'] ); ?>"
											required
										/>
									</div>

									<div class="surmag-form-row">
										<label for="surmag-reply-body">متن پاسخ:</label>
										<textarea
											id="surmag-reply-body"
											name="reply_body"
											rows="7"
											class="large-text"
											placeholder="پاسخ خود را بنویسید... این پیام مستقیم از نشانی <?php echo esc_attr( $sender_config['from_email'] ); ?> ارسال می‌شود."
											required
										></textarea>
									</div>

									<div class="surmag-reply-options">
										<label>
											<input type="checkbox" name="include_quote" value="1" checked />
											درج متن پیام اصلی کاربر در انتهای ایمیل
										</label>
										<label>
											<input type="checkbox" name="bcc_admin" value="1" <?php checked( $sender_config['bcc_admin'] ); ?> />
											ارسال رونوشت مخفی (BCC) به ایمیل مدیریت (<span dir="ltr"><?php echo esc_html( $sender_config['admin_notify_email'] ); ?></span>)
										</label>
									</div>

									<div class="surmag-reply-submit-bar">
										<button type="submit" class="button button-primary button-large" id="surmag-reply-submit-btn">
											ارسال پاسخ از طرف <?php echo esc_html( $sender_config['from_email'] ); ?>
										</button>
										<span class="spinner" id="surmag-reply-spinner"></span>
									</div>

									<div class="surmag-admin-feedback" id="surmag-reply-feedback" role="status" aria-live="polite"></div>
								</form>
							</div>
						<?php else : ?>
							<div class="notice notice-warning inline" style="margin:16px 0 0;">
								<p>برای این پیام ایمیل معتبری ثبت نشده است، بنابراین امکان ارسال پاسخ ایمیلی وجود ندارد.</p>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</main>
		</div>
	</div>

	<!-- Compose New Standalone Email Modal -->
	<div class="surmag-compose-modal" id="surmag-compose-modal" hidden aria-hidden="true">
		<div class="surmag-compose-backdrop" data-close-compose></div>
		<div class="surmag-compose-dialog" role="dialog" aria-modal="true" aria-labelledby="surmag-compose-title">
			<div class="surmag-compose-dialog-head">
				<h2 id="surmag-compose-title">ارسال ایمیل جدید از طرف <?php echo esc_html( $sender_config['from_email'] ); ?></h2>
				<button type="button" class="button-link surmag-compose-close" data-close-compose aria-label="بستن">×</button>
			</div>
			<form id="surmag-compose-form" class="surmag-reply-form">
				<div class="surmag-compose-grid">
					<div class="surmag-form-row">
						<label for="surmag-compose-to-email">ایمیل گیرنده:</label>
						<input type="email" id="surmag-compose-to-email" name="to_email" class="regular-text" dir="ltr" placeholder="recipient@example.com" required />
					</div>
					<div class="surmag-form-row">
						<label for="surmag-compose-to-name">نام گیرنده (اختیاری):</label>
						<input type="text" id="surmag-compose-to-name" name="to_name" class="regular-text" placeholder="مثال: دکتر احمدی" />
					</div>
				</div>
				<div class="surmag-form-row">
					<label for="surmag-compose-subject">موضوع ایمیل:</label>
					<input type="text" id="surmag-compose-subject" name="subject" class="large-text" placeholder="موضوع پیام..." required />
				</div>
				<div class="surmag-form-row">
					<label for="surmag-compose-body">متن ایمیل:</label>
					<textarea id="surmag-compose-body" name="body" rows="7" class="large-text" placeholder="متن ایمیل را بنویسید..." required></textarea>
				</div>
				<div class="surmag-reply-options">
					<label>
						<input type="checkbox" name="bcc_admin" value="1" <?php checked( $sender_config['bcc_admin'] ); ?> />
						ارسال رونوشت مخفی (BCC) به ایمیل مدیریت (<span dir="ltr"><?php echo esc_html( $sender_config['admin_notify_email'] ); ?></span>)
					</label>
				</div>
				<div class="surmag-reply-submit-bar">
					<button type="submit" class="button button-primary" id="surmag-compose-submit-btn">
						ارسال ایمیل از طرف <?php echo esc_html( $sender_config['from_email'] ); ?>
					</button>
					<button type="button" class="button" data-close-compose>انصراف</button>
					<span class="spinner" id="surmag-compose-spinner"></span>
				</div>
				<div class="surmag-admin-feedback" id="surmag-compose-feedback" role="status" aria-live="polite"></div>
			</form>
		</div>
	</div>
	<?php
}
