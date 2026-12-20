<?php
/**
 * Render callback for surmag/single-meta block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();
if ( ! $post_id ) {
	return '';
}

$cat          = surmag_get_primary_category( $post_id );
$date         = surmag_format_jalali_date( $post_id, 'full' );
$reading_time = surmag_get_reading_time( $post_id );
$views        = surmag_get_post_views( $post_id );
$source       = get_post_meta( $post_id, '_surmag_source', true );
$author_id    = get_post_field( 'post_author', $post_id );
$author_name  = get_the_author_meta( 'display_name', $author_id );
$author_url   = get_author_posts_url( $author_id );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-single-meta-bar' ) ); ?>>
	<?php if ( $cat ) : ?>
		<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="surmag-pill" style="margin-bottom:0;">
			<?php echo esc_html( $cat->name ); ?>
		</a>
	<?php endif; ?>
	<span>نویسنده: <a href="<?php echo esc_url( $author_url ); ?>"><strong><?php echo esc_html( $author_name ); ?></strong></a></span>
	<span>•</span>
	<span><?php echo esc_html( $date ); ?></span>
	<span>•</span>
	<span><?php echo esc_html( $reading_time ); ?></span>
	<?php if ( null !== $views ) : ?>
		<span>•</span>
		<span><?php echo esc_html( surmag_fa_digits( $views ) ); ?> بازدید</span>
	<?php endif; ?>
	<?php if ( $source ) : ?>
		<span>•</span>
		<span>منبع: <?php echo esc_html( $source ); ?></span>
	<?php endif; ?>
</div>
