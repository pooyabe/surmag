<?php
/**
 * Render callback for surmag/post-source block.
 * Displays source attribution (with optional link) at the end of single posts.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id    = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();
if ( ! $post_id ) {
	return '';
}

$source_title = trim( (string) get_post_meta( $post_id, '_surmag_source', true ) );
$source_url   = trim( (string) get_post_meta( $post_id, '_surmag_source_url', true ) );

if ( '' === $source_title && '' === $source_url ) {
	return '';
}

$display_title = '' !== $source_title ? $source_title : $source_url;
$valid_url     = ( '' !== $source_url && filter_var( $source_url, FILTER_VALIDATE_URL ) ) ? $source_url : '';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-post-source' ) ); ?>>
	<span class="surmag-post-source-label">منبع نوشته :</span>
	<?php if ( $valid_url ) : ?>
		<a
			href="<?php echo esc_url( $valid_url ); ?>"
			target="_blank"
			rel="nofollow noopener noreferrer"
			class="surmag-post-source-link"
		>
			<?php echo esc_html( $display_title ); ?>
			<span aria-hidden="true">↗</span>
		</a>
	<?php else : ?>
		<span class="surmag-post-source-text"><?php echo esc_html( $display_title ); ?></span>
	<?php endif; ?>
</div>
