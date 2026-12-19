<?php
/**
 * Render callback for surmag/news-ticker block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$label    = ! empty( $attributes['label'] ) ? $attributes['label'] : 'تازه‌های سورمگ';
$cat_slug = ! empty( $attributes['categorySlug'] ) ? sanitize_text_field( $attributes['categorySlug'] ) : '';
$count    = ! empty( $attributes['count'] ) ? min( 10, max( 1, absint( $attributes['count'] ) ) ) : 5;

$args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $count,
	'ignore_sticky_posts' => true,
);

if ( $cat_slug ) {
	$args['category_name'] = $cat_slug;
}

$query = new WP_Query( $args );
if ( ! $query->have_posts() ) {
	return '';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-ticker-wrap' ) ); ?>>
	<div class="container surmag-ticker-inner">
		<span class="surmag-ticker-label">
			<span class="surmag-ticker-dot" aria-hidden="true"></span>
			<?php echo esc_html( $label ); ?>
		</span>
		<ul class="surmag-ticker-list">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$cat = surmag_get_primary_category( get_the_ID() );
				?>
				<li class="surmag-ticker-item">
					<?php if ( $cat ) : ?>
						<span class="surmag-ticker-cat">[<?php echo esc_html( $cat->name ); ?>]</span>
					<?php endif; ?>
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</li>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</ul>
	</div>
</div>
