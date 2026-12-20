<?php
/**
 * Render callback for surmag/tutorial-meta block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$difficulty   = ! empty( $attributes['difficulty'] ) ? $attributes['difficulty'] : ( get_post_meta( get_the_ID(), '_surmag_difficulty', true ) ?: 'عمومی' );
$raw_duration = ! empty( $attributes['duration'] ) ? $attributes['duration'] : surmag_get_reading_time( get_the_ID() );
$duration     = trim( preg_replace( '/^زمان مطالعه:\s*/u', '', $raw_duration ) );
$tools        = ! empty( $attributes['tools'] ) ? $attributes['tools'] : ( get_post_meta( get_the_ID(), '_surmag_tools', true ) ?: '—' );
$prerequisite = ! empty( $attributes['prerequisite'] ) ? $attributes['prerequisite'] : 'ندارد';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-tutorial-meta-box' ) ); ?>>
	<div class="surmag-tutorial-meta-item">
		<strong>سطح آموزش</strong>
		<span><?php echo esc_html( $difficulty ); ?></span>
	</div>
	<div class="surmag-tutorial-meta-item">
		<strong>زمان مطالعه</strong>
		<span><?php echo esc_html( $duration ); ?></span>
	</div>
	<div class="surmag-tutorial-meta-item">
		<strong>نرم‌افزار / ابزارها</strong>
		<span><?php echo esc_html( $tools ); ?></span>
	</div>
	<div class="surmag-tutorial-meta-item">
		<strong>پیش‌نیاز</strong>
		<span><?php echo esc_html( $prerequisite ); ?></span>
	</div>
</div>
