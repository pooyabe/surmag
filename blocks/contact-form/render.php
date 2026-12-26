<?php
/**
 * Render callback for surmag/contact-form block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow      = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : 'ارسال پیام';
$heading      = isset( $attributes['heading'] ) ? $attributes['heading'] : 'فرم ارتباط مستقیم';
$description  = isset( $attributes['description'] ) ? $attributes['description'] : '';
$recipient    = isset( $attributes['recipientEmail'] ) ? sanitize_email( $attributes['recipientEmail'] ) : '';
$source_title = is_singular() ? get_the_title() : '';
$source_url   = is_singular() ? get_permalink() : '';
$uid          = wp_unique_id( 'surmag-cf-' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'contact-form-box' ) ); ?>>
	<?php if ( $eyebrow ) : ?>
		<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
	<?php endif; ?>
	<?php if ( $heading ) : ?>
		<h2><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>
	<?php if ( $description ) : ?>
		<p style="color:var(--color-text-light);font-size:var(--font-size-sm);"><?php echo esc_html( $description ); ?></p>
	<?php endif; ?>

	<form class="surmag-contact-form" novalidate>
		<?php if ( $recipient ) : ?>
			<input type="hidden" name="recipient" value="<?php echo esc_attr( $recipient ); ?>" />
		<?php endif; ?>
		<?php if ( $source_title ) : ?>
			<input type="hidden" name="source_title" value="<?php echo esc_attr( $source_title ); ?>" />
		<?php endif; ?>
		<?php if ( $source_url ) : ?>
			<input type="hidden" name="source_url" value="<?php echo esc_url( $source_url ); ?>" />
		<?php endif; ?>

		<div class="form-grid">
			<div class="form-group">
				<label for="<?php echo esc_attr( $uid . '-name' ); ?>">نام و نام خانوادگی</label>
				<input type="text" id="<?php echo esc_attr( $uid . '-name' ); ?>" name="fullname" class="form-control" placeholder="مثال: سارا محمدی" required />
			</div>

			<div class="form-group">
				<label for="<?php echo esc_attr( $uid . '-email' ); ?>">ایمیل</label>
				<input type="email" id="<?php echo esc_attr( $uid . '-email' ); ?>" name="email" class="form-control" placeholder="name@example.com" dir="ltr" required />
			</div>

			<div class="form-group full-width">
				<label for="<?php echo esc_attr( $uid . '-subject' ); ?>">موضوع پیام</label>
				<select id="<?php echo esc_attr( $uid . '-subject' ); ?>" name="subject" class="form-control" required>
					<option value="">انتخاب موضوع...</option>
					<option value="ارسال مقاله یا یادداشت تخصصی">ارسال مقاله یا یادداشت تخصصی</option>
					<option value="مشاوره گرایش‌های نقشه‌برداری">مشاوره گرایش‌های نقشه‌برداری</option>
					<option value="استعلام خدمات و داده‌های مکانی">استعلام خدمات و داده‌های مکانی</option>
					<option value="پیشنهاد یا انتقاد درباره مجله سورمگ">پیشنهاد یا انتقاد درباره مجله سورمگ</option>
				</select>
			</div>

			<div class="form-group full-width">
				<label for="<?php echo esc_attr( $uid . '-msg' ); ?>">متن پیام</label>
				<textarea id="<?php echo esc_attr( $uid . '-msg' ); ?>" name="message" class="form-control" placeholder="پیام خود را اینجا بنویسید..." required></textarea>
			</div>

			<div class="form-group full-width">
				<button type="submit" class="btn btn-primary" style="width:fit-content;">
					ارسال پیام ←
				</button>
			</div>
		</div>

		<div class="form-feedback" role="status" aria-live="polite"></div>
	</form>
</div>
