<?php
/**
 * Render callback for surmag/breadcrumbs block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tone   = isset( $attributes['tone'] ) && 'light' === $attributes['tone'] ? 'light' : 'dark';
$crumbs = surmag_get_breadcrumb_items();
$class  = 'light' === $tone ? 'breadcrumb' : 'breadcrumb breadcrumb-dark';
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => $class, 'aria-label' => 'مسیر صفحه' ) ); ?>>
	<?php
	$last_index = count( $crumbs ) - 1;
	foreach ( $crumbs as $index => $crumb ) :
		if ( $index > 0 ) {
			echo '<span aria-hidden="true">/</span>';
		}
		if ( ! empty( $crumb['url'] ) && $index < $last_index ) :
			?>
			<a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a>
		<?php else : ?>
			<span><?php echo esc_html( $crumb['label'] ); ?></span>
			<?php
		endif;
	endforeach;
	?>
</nav>
