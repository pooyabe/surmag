<?php
/**
 * Render callback for surmag/related-posts block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();
$title   = ! empty( $attributes['title'] ) ? $attributes['title'] : 'مطالب مرتبط پیشنهادی';
$count   = ! empty( $attributes['count'] ) ? min( 6, max( 1, absint( $attributes['count'] ) ) ) : 3;

$cats    = $post_id ? wp_get_post_categories( $post_id ) : array();
$args    = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $count,
	'post__not_in'        => $post_id ? array( $post_id ) : array(),
	'ignore_sticky_posts' => true,
);

if ( ! empty( $cats ) ) {
	$args['category__in'] = $cats;
}

$query = new WP_Query( $args );
if ( ! $query->have_posts() ) {
	unset( $args['category__in'] );
	$query = new WP_Query( $args );
}

if ( ! $query->have_posts() ) {
	return '';
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-related-wrap' ) ); ?> style="margin-top:32px;">
	<div class="surmag-feed-header">
		<h3 class="surmag-feed-heading"><?php echo esc_html( $title ); ?></h3>
	</div>
	<div class="surmag-feed-list is-grid">
		<?php
		while ( $query->have_posts() ) :
			$query->the_post();
			echo surmag_render_feed_card_html( get_the_ID(), 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
