<?php
/**
 * Render callback for surmag/stat-cards block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = ! empty( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();
if ( empty( $items ) ) {
	return '';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'grid grid-4' ) ); ?>>
	<?php foreach ( $items as $item ) : ?>
		<div class="stat-card reveal">
			<div class="stat-value"><?php echo esc_html( isset( $item['value'] ) ? $item['value'] : '' ); ?></div>
			<div class="stat-label"><?php echo esc_html( isset( $item['label'] ) ? $item['label'] : '' ); ?></div>
		</div>
	<?php endforeach; ?>
</div>
