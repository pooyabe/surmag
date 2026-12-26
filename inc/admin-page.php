<?php
/**
 * SurMag Admin Settings, Starter Content Restoration, and Inbox Viewer.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register SurMag settings page and message/subscriber submenus in WP Admin.
 */
function surmag_register_admin_menus() {
	$unread_count = function_exists( 'surmag_get_unread_messages_count' ) ? surmag_get_unread_messages_count() : 0;
	$badge_html   = $unread_count > 0
		? sprintf(
			' <span class="awaiting-mod count-%1$d"><span class="pending-count">%2$s</span></span>',
			$unread_count,
			esc_html( surmag_fa_digits( $unread_count ) )
		)
		: '';

	add_menu_page(
		'تنظیمات سورمگ',
		'مجله سورمگ' . $badge_html,
		'manage_options',
		'surmag-settings',
		'surmag_render_admin_page',
		'dashicons-location-alt',
		59
	);

	add_submenu_page(
		'surmag-settings',
		'تنظیمات و راه‌اندازی',
		'تنظیمات و راه‌اندازی',
		'manage_options',
		'surmag-settings',
		'surmag_render_admin_page'
	);

	add_submenu_page(
		'surmag-settings',
		'صندوق پیام‌ها و پاسخ ایمیلی',
		'صندوق پیام‌ها و ایمیل' . $badge_html,
		'manage_options',
		'surmag-inbox',
		'surmag_render_inbox_page'
	);

	add_submenu_page(
		'surmag-settings',
		'اعضای خبرنامه',
		'اعضای خبرنامه',
		'manage_options',
		'edit.php?post_type=surmag_subscriber'
	);
}
add_action( 'admin_menu', 'surmag_register_admin_menus' );

/**
 * Handle Admin actions (save options or re-seed missing starter pages/media).
 */
function surmag_handle_admin_actions() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['surmag_save_options_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['surmag_save_options_nonce'] ) ), 'surmag_save_options' ) ) {
		$new_opts = array(
			'contact_email'    => isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '',
			'reply_from_email' => isset( $_POST['reply_from_email'] ) ? sanitize_email( wp_unslash( $_POST['reply_from_email'] ) ) : '',
			'reply_from_name'  => isset( $_POST['reply_from_name'] ) ? sanitize_text_field( wp_unslash( $_POST['reply_from_name'] ) ) : '',
			'reply_bcc_admin'  => ! empty( $_POST['reply_bcc_admin'] ),
			'address_text'     => isset( $_POST['address_text'] ) ? sanitize_text_field( wp_unslash( $_POST['address_text'] ) ) : '',
			'phone_text'       => isset( $_POST['phone_text'] ) ? sanitize_text_field( wp_unslash( $_POST['phone_text'] ) ) : '',
			'hours_text'       => isset( $_POST['hours_text'] ) ? sanitize_text_field( wp_unslash( $_POST['hours_text'] ) ) : '',
			'telegram_url'     => isset( $_POST['telegram_url'] ) ? esc_url_raw( wp_unslash( $_POST['telegram_url'] ) ) : '#',
			'linkedin_url'     => isset( $_POST['linkedin_url'] ) ? esc_url_raw( wp_unslash( $_POST['linkedin_url'] ) ) : '#',
			'instagram_url'    => isset( $_POST['instagram_url'] ) ? esc_url_raw( wp_unslash( $_POST['instagram_url'] ) ) : '#',
			'aparat_url'       => isset( $_POST['aparat_url'] ) ? esc_url_raw( wp_unslash( $_POST['aparat_url'] ) ) : '#',
		);
		update_option( 'surmag_options', $new_opts );
		add_settings_error( 'surmag_messages', 'surmag_saved', 'تنظیمات با موفقیت ذخیره شد.', 'updated' );
	}

	if ( isset( $_POST['surmag_restore_starter_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['surmag_restore_starter_nonce'] ) ), 'surmag_restore_starter' ) ) {
		surmag_run_starter_setup( true );
		add_settings_error( 'surmag_messages', 'surmag_restored', 'برگه‌ها، تصاویر پیش‌فرض، دسته‌بندی‌ها و مطالب نمونه با موفقیت بررسی و بازیابی شدند (برگه‌های موجود بازنویسی نشدند).', 'updated' );
	}
}
add_action( 'admin_init', 'surmag_handle_admin_actions' );

/**
 * Render SurMag Admin Settings Page.
 */
function surmag_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$opts          = surmag_get_options();
	$sender_config = surmag_get_reply_sender_config();
	$media_saved   = get_option( 'surmag_starter_media', array() );
	$msg_count     = wp_count_posts( 'surmag_message' );
	$sub_count     = wp_count_posts( 'surmag_subscriber' );
	$pages_count   = wp_count_posts( 'page' );
	$posts_count   = wp_count_posts( 'post' );
	$unread_count  = function_exists( 'surmag_get_unread_messages_count' ) ? surmag_get_unread_messages_count() : 0;
	?>
	<div class="wrap" dir="rtl" style="font-family: Tahoma, Arial, sans-serif; max-width: 980px;">
		<h1>پوسته مجله تخصصی نقشه‌برداری سورمگ (SurMag)</h1>
		<p class="description">
			این پوسته به‌صورت کامل از ویرایشگر سایت (Full Site Editing) و بلوک‌های گوتنبرگ پشتیبانی می‌کند. تمام بخش‌های صفحه اصلی، هدر، فوتر و برگه‌ها قابل ویرایش و جابه‌جایی دستی هستند.
		</p>

		<?php settings_errors( 'surmag_messages' ); ?>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin:20px 0;">
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px;">
				<strong style="display:block;font-size:20px;color:#172c35;"><?php echo esc_html( surmag_fa_digits( isset( $posts_count->publish ) ? $posts_count->publish : 0 ) ); ?></strong>
				<span>نوشته / مقاله منتشرشده</span>
			</div>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px;">
				<strong style="display:block;font-size:20px;color:#172c35;"><?php echo esc_html( surmag_fa_digits( isset( $pages_count->publish ) ? $pages_count->publish : 0 ) ); ?></strong>
				<span>برگه وردپرس فعال</span>
			</div>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px;">
				<strong style="display:block;font-size:20px;color:#172c35;"><?php echo esc_html( surmag_fa_digits( is_array( $media_saved ) ? count( $media_saved ) : 0 ) ); ?></strong>
				<span>تصویر پیش‌فرض در رسانه</span>
			</div>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px;">
				<strong style="display:block;font-size:20px;color:#172c35;">
					<?php echo esc_html( surmag_fa_digits( isset( $msg_count->publish ) ? $msg_count->publish : 0 ) ); ?>
					<?php if ( $unread_count > 0 ) : ?>
						<span style="font-size:12px;font-weight:normal;color:#9c7842;">(<?php echo esc_html( surmag_fa_digits( $unread_count ) ); ?> جدید)</span>
					<?php endif; ?>
					/ <?php echo esc_html( surmag_fa_digits( isset( $sub_count->publish ) ? $sub_count->publish : 0 ) ); ?>
				</strong>
				<span>پیام تماس / عضو خبرنامه</span>
			</div>
		</div>

		<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:20px;margin-bottom:20px;">
			<h2>دسترسی سریع به بخش‌های مدیریتی و ویرایشگرها</h2>
			<p style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=surmag-inbox' ) ); ?>" class="button button-primary">
					صندوق پیام‌ها و پاسخ ایمیلی<?php echo $unread_count > 0 ? ' (' . esc_html( surmag_fa_digits( $unread_count ) ) . ' خوانده‌نشده)' : ''; ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>" class="button">ورود به ویرایشگر سایت (صفحه اصلی، هدر، فوتر)</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button">مدیریت برگه‌ها (گرایش‌ها، سازمان، تماس)</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>" class="button">مدیریت مطالب مجله</a>
				<a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>" class="button">تغییر نام و شعار سایت</a>
			</p>
		</div>

		<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:20px;margin-bottom:20px;">
			<h2>ایجاد یا بازیابی برگه‌ها و تصاویر پیش‌فرض</h2>
			<p>اگر هنگام نصب اولیه نیاز به ایجاد مجدد برگه‌های گرایش‌ها، معرفی سازمان، تماس با ما، تصاویر پیش‌فرض در رسانه یا مطالب نمونه دارید، دکمه زیر تنها موارد مفقود را ایجاد می‌کند و به برگه‌های ویرایش‌شده شما دست نمی‌زند.</p>
			<form method="post">
				<?php wp_nonce_field( 'surmag_restore_starter', 'surmag_restore_starter_nonce' ); ?>
				<button type="submit" class="button button-secondary">بررسی و ایجاد موارد پیش‌فرض</button>
			</form>
		</div>

		<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:20px;" id="surmag-mail-settings">
			<h2>تنظیمات ارتباطی، ایمیل و شبکه‌های اجتماعی</h2>
			<form method="post">
				<?php wp_nonce_field( 'surmag_save_options', 'surmag_save_options_nonce' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="contact_email">ایمیل دریافت اعلان‌های فرم تماس</label></th>
						<td>
							<input name="contact_email" type="email" id="contact_email" value="<?php echo esc_attr( $opts['contact_email'] ); ?>" class="regular-text" dir="ltr" />
							<p class="description">زمانی که کاربری فرم تماس را ثبت می‌کند، اعلان پیام به این نشانی ایمیل (مثلاً ایمیل شخصی شما) ارسال می‌شود.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="reply_from_email">ایمیل فرستنده پاسخ‌ها (From)</label></th>
						<td>
							<input name="reply_from_email" type="email" id="reply_from_email" value="<?php echo esc_attr( $opts['reply_from_email'] ); ?>" placeholder="<?php echo esc_attr( $sender_config['from_email'] ); ?>" class="regular-text" dir="ltr" />
							<p class="description">
								پاسخ‌هایی که از بخش «صندوق پیام‌ها و ایمیل» ارسال می‌کنید با این نشانی فرستاده می‌شوند.
								<?php if ( $sender_config['smtp_detected'] ) : ?>
									<br />تشخیص خودکار از <strong>WP Mail SMTP</strong>: <code dir="ltr"><?php echo esc_html( $sender_config['smtp_from_email'] ); ?></code> (در صورت خالی بودن این فیلد، به‌صورت خودکار استفاده می‌شود).
								<?php endif; ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="reply_from_name">نام نمایشی فرستنده پاسخ‌ها</label></th>
						<td>
							<input name="reply_from_name" type="text" id="reply_from_name" value="<?php echo esc_attr( $opts['reply_from_name'] ); ?>" placeholder="<?php echo esc_attr( $sender_config['from_name'] ); ?>" class="regular-text" />
							<p class="description">در صورت خالی بودن، نام پیش‌فرض سایت یا تنظیمات WP Mail SMTP استفاده می‌شود.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">رونوشت مخفی (BCC) پیش‌فرض</th>
						<td>
							<label>
								<input name="reply_bcc_admin" type="checkbox" value="1" <?php checked( ! empty( $opts['reply_bcc_admin'] ) ); ?> />
								هنگام پاسخ‌گویی از پیشخوان، یک رونوشت مخفی به‌طور پیش‌فرض به ایمیل اعلان مدیریت ارسال شود.
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="phone_text">شماره تلفن پیش‌فرض</label></th>
						<td><input name="phone_text" type="text" id="phone_text" value="<?php echo esc_attr( $opts['phone_text'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="address_text">نشانی پیش‌فرض</label></th>
						<td><input name="address_text" type="text" id="address_text" value="<?php echo esc_attr( $opts['address_text'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="hours_text">ساعات پاسخگویی</label></th>
						<td><input name="hours_text" type="text" id="hours_text" value="<?php echo esc_attr( $opts['hours_text'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="telegram_url">لینک تلگرام</label></th>
						<td><input name="telegram_url" type="url" id="telegram_url" value="<?php echo esc_attr( $opts['telegram_url'] ); ?>" class="regular-text" dir="ltr" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="linkedin_url">لینک لینکدین</label></th>
						<td><input name="linkedin_url" type="url" id="linkedin_url" value="<?php echo esc_attr( $opts['linkedin_url'] ); ?>" class="regular-text" dir="ltr" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="instagram_url">لینک اینستاگرام</label></th>
						<td><input name="instagram_url" type="url" id="instagram_url" value="<?php echo esc_attr( $opts['instagram_url'] ); ?>" class="regular-text" dir="ltr" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="aparat_url">لینک آپارات</label></th>
						<td><input name="aparat_url" type="url" id="aparat_url" value="<?php echo esc_attr( $opts['aparat_url'] ); ?>" class="regular-text" dir="ltr" /></td>
					</tr>
				</table>
				<?php submit_button( 'ذخیره تنظیمات' ); ?>
			</form>
		</div>
	</div>
	<?php
}
