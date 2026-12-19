<?php
/**
 * Render callback for surmag/fields-grid block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$columns = ! empty( $attributes['columns'] ) && 2 === (int) $attributes['columns'] ? 2 : 3;
$items   = ! empty( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();

if ( empty( $items ) ) {
	$items = array(
		array(
			'number'      => '01 / HYDROGRAPHY',
			'title'       => 'هیدروگرافی',
			'description' => 'شناخت و اندازه‌گیری عوارض زیر آب',
			'imageUrl'    => SURMAG_URI . '/assets/images/fields/hydrography.jpg',
			'link'        => surmag_get_page_url( 'fields/hydrography', home_url( '/fields/hydrography/' ) ),
		),
		array(
			'number'      => '02 / GEODESY',
			'title'       => 'ژئودزی',
			'description' => 'مطالعه شکل، ابعاد و میدان گرانش زمین',
			'imageUrl'    => SURMAG_URI . '/assets/images/fields/geodesy.jpg',
			'link'        => surmag_get_page_url( 'fields/geodesy', home_url( '/fields/geodesy/' ) ),
		),
		array(
			'number'      => '03 / PHOTOGRAMMETRY',
			'title'       => 'فتوگرامتری',
			'description' => 'استخراج اطلاعات مکانی و سه‌بعدی از تصاویر',
			'imageUrl'    => SURMAG_URI . '/assets/images/fields/photogrammetry.jpg',
			'link'        => surmag_get_page_url( 'fields/photogrammetry', home_url( '/fields/photogrammetry/' ) ),
		),
		array(
			'number'      => '04 / REMOTE SENSING',
			'title'       => 'سنجش از دور',
			'description' => 'مشاهده و تحلیل زمین از فاصله دور و مدار ماهواره‌ها',
			'imageUrl'    => SURMAG_URI . '/assets/images/fields/remote-sensing.jpg',
			'link'        => surmag_get_page_url( 'fields/remote-sensing', home_url( '/fields/remote-sensing/' ) ),
		),
		array(
			'number'      => '05 / GIS',
			'title'       => 'سیستم اطلاعات مکانی',
			'description' => 'مدیریت، تحلیل و نمایش هوشمند داده‌های مکانی',
			'imageUrl'    => SURMAG_URI . '/assets/images/fields/gis.jpg',
			'link'        => surmag_get_page_url( 'fields/gis', home_url( '/fields/gis/' ) ),
		),
	);
}

$grid_class = 2 === $columns ? 'grid grid-2' : 'grid grid-3';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $grid_class ) ); ?>>
	<?php
	foreach ( $items as $item ) :
		$title   = isset( $item['title'] ) ? $item['title'] : '';
		$number  = isset( $item['number'] ) ? $item['number'] : '';
		$desc    = isset( $item['description'] ) ? $item['description'] : '';
		$img_id  = isset( $item['imageId'] ) ? absint( $item['imageId'] ) : 0;
		$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : ( isset( $item['imageUrl'] ) ? $item['imageUrl'] : SURMAG_URI . '/assets/images/hero/hero-main.jpg' );
		$link    = ! empty( $item['link'] ) ? $item['link'] : '#';
		?>
		<a href="<?php echo esc_url( $link ); ?>" class="field-card reveal">
			<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" />
			<div class="field-card-content">
				<?php if ( $number ) : ?>
					<div class="field-card-number"><?php echo esc_html( $number ); ?></div>
				<?php endif; ?>
				<h3><?php echo esc_html( $title ); ?></h3>
				<?php if ( $desc ) : ?>
					<p><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
			</div>
		</a>
	<?php endforeach; ?>
</div>
