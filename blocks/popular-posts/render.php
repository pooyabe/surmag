<?php
/**
 * Render callback for surmag/popular-posts block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title    = ! empty( $attributes['title'] ) ? $attributes['title'] : 'پربازدیدترین‌های سورمگ';
$count    = ! empty( $attributes['count'] ) ? min( 10, max( 1, absint( $attributes['count'] ) ) ) : 5;
$order_by = ! empty( $attributes['orderBy'] ) ? $attributes['orderBy'] : 'views';

$args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $count,
	'ignore_sticky_posts' => true,
);

if ( 'views' === $order_by ) {
	$args['meta_key'] = '_surmag_views'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	$args['orderby']  = 'meta_value_num';
	$args['order']    = 'DESC';
} elseif ( 'comments' === $order_by ) {
	$args['orderby'] = 'comment_count';
	$args['order']   = 'DESC';
}

$query = new WP_Query( $args );
if ( ! $query->have_posts() ) {
	unset( $args['meta_key'] );
	$args['orderby'] = 'date';
	$query           = new WP_Query( $args );
}

if ( ! $query->have_posts() ) {
	return '';
}
?>
<aside <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-sidebar-box' ) ); ?>>
	<h3 class="surmag-sidebar-title"><?php echo esc_html( $title ); ?></h3>
	<ol class="surmag-popular-list">
		<?php
		$rank = 1;
		while ( $query->have_posts() ) :
			$query->the_post();
			$pid   = get_the_ID();
			$img   = surmag_get_post_image_url( $pid, 'surmag-thumb' );
			$views = surmag_get_post_views( $pid );
			?>
			<li class="surmag-popular-item">
				<span class="surmag-popular-rank"><?php echo esc_html( surmag_fa_digits( sprintf( '%02d', $rank ) ) ); ?></span>
				<a href="<?php the_permalink(); ?>">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="surmag-popular-thumb" loading="lazy" />
				</a>
				<div>
					<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
					<div class="surmag-popular-meta">
						<span><?php echo esc_html( surmag_get_reading_time( $pid ) ); ?></span>
						<?php if ( $views > 0 ) : ?>
							<span> • <?php echo esc_html( surmag_fa_digits( $views ) ); ?> بازدید</span>
						<?php endif; ?>
					</div>
				</div>
			</li>
			<?php
			++$rank;
		endwhile;
		wp_reset_postdata();
		?>
	</ol>
</aside>
