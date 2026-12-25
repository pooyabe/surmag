<?php
/**
 * Render callback for surmag/post-source block.
 * Displays single source attribution and/or numbered scientific references with
 * backlinks at the end of single posts.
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

$source_title = trim( (string) get_post_meta( $post_id, '_surmag_source', true ) );
$source_url   = trim( (string) get_post_meta( $post_id, '_surmag_source_url', true ) );
$references   = surmag_get_post_references( $post_id );

if ( '' === $source_title && '' === $source_url && empty( $references ) ) {
	return '';
}

$display_title = '' !== $source_title ? $source_title : $source_url;
$valid_url     = ( '' !== $source_url && filter_var( $source_url, FILTER_VALIDATE_URL ) ) ? $source_url : '';
$backlinks     = surmag_citation_backlinks_store( 'get', $post_id );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-post-attribution' ) ); ?>>
	<?php if ( '' !== $source_title || '' !== $source_url ) : ?>
		<div class="surmag-post-source">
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
	<?php endif; ?>

	<?php if ( ! empty( $references ) ) : ?>
		<section class="surmag-references-box" aria-label="منابع و مآخذ مقاله">
			<div class="surmag-references-header">
				<h3 class="surmag-references-title">منابع و مآخذ مقاله</h3>
				<span class="surmag-references-count">
					<?php echo esc_html( surmag_fa_digits( count( $references ) ) ); ?> منبع
				</span>
			</div>
			<ol class="surmag-references-list">
				<?php foreach ( $references as $index => $ref ) : ?>
					<?php
					$num           = $index + 1;
					$num_fa        = surmag_fa_digits( $num );
					$ref_title     = $ref['title'];
					$ref_url       = $ref['url'];
					$ref_note      = $ref['note'];
					$ref_valid_url = ( '' !== $ref_url && filter_var( $ref_url, FILTER_VALIDATE_URL ) ) ? $ref_url : '';
					$ref_display   = '' !== $ref_title ? $ref_title : ( '' !== $ref_valid_url ? $ref_valid_url : $ref_note );
					$ref_backlinks = ( isset( $backlinks[ $num ] ) && is_array( $backlinks[ $num ] ) ) ? $backlinks[ $num ] : array();
					?>
					<li id="surmag-ref-<?php echo (int) $num; ?>" class="surmag-reference-item">
						<span class="surmag-ref-index">[<?php echo esc_html( $num_fa ); ?>]</span>

						<?php if ( 1 === count( $ref_backlinks ) ) : ?>
							<a
								href="#<?php echo esc_attr( $ref_backlinks[0] ); ?>"
								class="surmag-ref-backlink"
								title="بازگشت به محل ارجاع در متن"
								aria-label="بازگشت به محل ارجاع در متن"
							>↑</a>
						<?php elseif ( count( $ref_backlinks ) > 1 ) : ?>
							<span class="surmag-ref-backlinks" aria-label="بازگشت به محل‌های ارجاع در متن">
								<span aria-hidden="true">↑</span>
								<?php
								$occ_links = array();
								foreach ( $ref_backlinks as $occ_idx => $cite_id ) {
									$occ_links[] = sprintf(
										'<a href="#%1$s" class="surmag-ref-backlink-occ" title="بازگشت به ارجاع %2$s در متن">%2$s</a>',
										esc_attr( $cite_id ),
										esc_html( surmag_fa_digits( $occ_idx + 1 ) )
									);
								}
								echo implode( '، ', $occ_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								?>
							</span>
						<?php endif; ?>

						<div class="surmag-reference-body">
							<?php if ( $ref_valid_url ) : ?>
								<a
									href="<?php echo esc_url( $ref_valid_url ); ?>"
									target="_blank"
									rel="nofollow noopener noreferrer"
									class="surmag-reference-link"
								>
									<?php echo esc_html( $ref_display ); ?>
									<span aria-hidden="true">↗</span>
								</a>
							<?php else : ?>
								<span class="surmag-reference-text"><?php echo esc_html( $ref_display ); ?></span>
							<?php endif; ?>

							<?php if ( '' !== $ref_note && $ref_note !== $ref_display ) : ?>
								<span class="surmag-reference-note"> — <?php echo esc_html( $ref_note ); ?></span>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>
</div>
