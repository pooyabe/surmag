<?php
/**
 * Render callback for surmag/editorial-banner block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow     = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : 'مرجع ملی اطلاعات مکانی';
$title       = isset( $attributes['title'] ) ? $attributes['title'] : 'سازمان نقشه‌برداری کشور';
$description = isset( $attributes['description'] ) ? $attributes['description'] : '';
$button_text = isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : 'مشاهده جزئیات ←';
$button_url  = ! empty( $attributes['buttonUrl'] ) ? $attributes['buttonUrl'] : surmag_get_page_url( 'organization', home_url( '/organization/' ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'organization-banner reveal' ) ); ?>>
	<div>
		<?php if ( $eyebrow ) : ?>
			<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<?php if ( $title ) : ?>
			<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( $description ) : ?>
			<p><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $button_text ) : ?>
		<a href="<?php echo esc_url( $button_url ); ?>" class="btn btn-accent">
			<?php echo esc_html( $button_text ); ?>
		</a>
	<?php endif; ?>
</div>
