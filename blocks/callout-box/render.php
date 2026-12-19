<?php
/**
 * Render callback for surmag/callout-box block (supports InnerBlocks).
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = isset( $attributes['title'] ) ? $attributes['title'] : '';
$tone  = isset( $attributes['tone'] ) ? sanitize_key( $attributes['tone'] ) : 'default';

$tone_class = 'callout-box';
if ( 'warning' === $tone ) {
	$tone_class .= ' is-warning';
} elseif ( 'primary' === $tone ) {
	$tone_class .= ' is-primary';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $tone_class ) ); ?>>
	<?php if ( $title ) : ?>
		<h3><?php echo esc_html( $title ); ?></h3>
	<?php endif; ?>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
