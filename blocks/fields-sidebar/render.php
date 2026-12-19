<?php
/**
 * Render callback for surmag/fields-sidebar block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = ! empty( $attributes['title'] ) ? $attributes['title'] : 'شاخه‌های علم نقشه‌برداری';

$links = array(
	array(
		'label' => 'هیدروگرافی',
		'icon'  => 'hydrography',
		'url'   => surmag_get_page_url( 'fields/hydrography', home_url( '/fields/hydrography/' ) ),
	),
	array(
		'label' => 'ژئودزی',
		'icon'  => 'geodesy',
		'url'   => surmag_get_page_url( 'fields/geodesy', home_url( '/fields/geodesy/' ) ),
	),
	array(
		'label' => 'فتوگرامتری',
		'icon'  => 'photogrammetry',
		'url'   => surmag_get_page_url( 'fields/photogrammetry', home_url( '/fields/photogrammetry/' ) ),
	),
	array(
		'label' => 'سنجش از دور',
		'icon'  => 'remote-sensing',
		'url'   => surmag_get_page_url( 'fields/remote-sensing', home_url( '/fields/remote-sensing/' ) ),
	),
	array(
		'label' => 'سیستم اطلاعات مکانی (GIS)',
		'icon'  => 'gis',
		'url'   => surmag_get_page_url( 'fields/gis', home_url( '/fields/gis/' ) ),
	),
	array(
		'label' => 'معرفی سازمان نقشه‌برداری',
		'icon'  => 'organization',
		'url'   => surmag_get_page_url( 'organization', home_url( '/organization/' ) ),
	),
);
?>
<aside <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-sidebar-box' ) ); ?>>
	<h3 class="surmag-sidebar-title"><?php echo esc_html( $title ); ?></h3>
	<div class="surmag-fields-mini">
		<?php foreach ( $links as $item ) : ?>
			<a href="<?php echo esc_url( $item['url'] ); ?>" class="surmag-fields-mini-link">
				<span class="surmag-fields-mini-left">
					<img src="<?php echo esc_url( surmag_get_icon_url( $item['icon'] ) ); ?>" alt="" />
					<span><?php echo esc_html( $item['label'] ); ?></span>
				</span>
				<span aria-hidden="true">←</span>
			</a>
		<?php endforeach; ?>
	</div>
</aside>
