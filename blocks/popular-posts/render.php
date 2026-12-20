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

if ( 'comments' === $order_by ) {
	$args['orderby'] = 'comment_count';
	$args['order']   = 'DESC';
	$query           = new WP_Query( $args );
	$posts           = $query->posts;
} elseif ( 'views' === $order_by && function_exists( 'wp_statistics_pages' ) ) {
	$pool_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 30,
		'ignore_sticky_posts' => true,
	);
	$pool  = get_posts( $pool_args );
	usort(
		$pool,
		function ( $a, $b ) {
			$va = (int) surmag_get_post_views( $a->ID );
			$vb = (int) surmag_get_post_views( $b->ID );
			return $vb <=> $va;
		}
	);
	$posts = array_slice( $pool, 0, $count );
} else {
	$query = new WP_Query( $args );
	$posts = $query->posts;
}

if ( empty( $posts ) ) {
	return '';
}
?>
<aside <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-sidebar-box' ) ); ?>>
	<h3 class="surmag-sidebar-title"><?php echo esc_html( $title ); ?></h3>
	<ol class="surmag-popular-list">
		<?php
		$rank = 1;
		foreach ( $posts as $post_item ) :
			$pid   = $post_item->ID;
			$img   = surmag_get_post_image_url( $pid, 'surmag-thumb' );
			$views = surmag_get_post_views( $pid );
			?>
			<li class="surmag-popular-item">
				<span class="surmag-popular-rank"><?php echo esc_html( surmag_fa_digits( sprintf( '%02d', $rank ) ) ); ?></span>
				<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( get_the_title( $pid ) ); ?>" class="surmag-popular-thumb" loading="lazy" />
				</a>
				<div>
					<h4><a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><?php echo esc_html( get_the_title( $pid ) ); ?></a></h4>
					<div class="surmag-popular-meta">
						<span><?php echo esc_html( surmag_get_reading_time( $pid ) ); ?></span>
						<?php if ( null !== $views ) : ?>
							<span> • <?php echo esc_html( surmag_fa_digits( $views ) ); ?> بازدید</span>
						<?php endif; ?>
					</div>
				</div>
			</li>
			<?php
			++$rank;
		endforeach;
		?>
	</ol>
</aside>
