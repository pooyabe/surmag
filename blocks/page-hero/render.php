<?php
/**
 * Render callback for surmag/page-hero block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$badge_icon  = ! empty( $attributes['badgeIcon'] ) ? $attributes['badgeIcon'] : 'organization';
$badge_label = isset( $attributes['badgeLabel'] ) ? $attributes['badgeLabel'] : '';
$title       = ! empty( $attributes['title'] ) ? $attributes['title'] : get_the_title();
$subtitle    = isset( $attributes['subtitle'] ) ? $attributes['subtitle'] : '';
$show_crumbs = isset( $attributes['showBreadcrumbs'] ) ? (bool) $attributes['showBreadcrumbs'] : true;
$crumbs      = $show_crumbs ? surmag_get_breadcrumb_items() : array();
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'page-hero alignfull' ) ); ?>>
	<div class="container">
		<?php if ( ! empty( $crumbs ) ) : ?>
			<nav class="breadcrumb" aria-label="مسیر صفحه">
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
		<?php endif; ?>

		<?php if ( $badge_label ) : ?>
			<div class="page-hero-badge">
				<img src="<?php echo esc_url( surmag_get_icon_url( $badge_icon ) ); ?>" alt="" />
				<span><?php echo esc_html( $badge_label ); ?></span>
			</div>
		<?php endif; ?>

		<h1 class="page-title"><?php echo esc_html( $title ); ?></h1>

		<?php if ( $subtitle ) : ?>
			<p class="page-subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
</section>
