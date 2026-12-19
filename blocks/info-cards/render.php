<?php
/**
 * Render callback for surmag/info-cards block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$columns = isset( $attributes['columns'] ) ? (int) $attributes['columns'] : 3;
$items   = ! empty( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();

if ( empty( $items ) ) {
	return '';
}

$grid_class = 'grid';
if ( 2 === $columns ) {
	$grid_class .= ' grid-2';
} elseif ( 3 === $columns ) {
	$grid_class .= ' grid-3';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $grid_class ) ); ?>>
	<?php
	foreach ( $items as $item ) :
		$icon  = ! empty( $item['icon'] ) ? $item['icon'] : 'organization';
		$title = isset( $item['title'] ) ? $item['title'] : '';
		$desc  = isset( $item['description'] ) ? $item['description'] : '';
		?>
		<article class="info-card reveal">
			<div class="info-card-icon">
				<img src="<?php echo esc_url( surmag_get_icon_url( $icon ) ); ?>" alt="" />
			</div>
			<h3><?php echo esc_html( $title ); ?></h3>
			<p><?php echo esc_html( $desc ); ?></p>
		</article>
	<?php endforeach; ?>
</div>
