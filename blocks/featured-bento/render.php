<?php
/**
 * Render callback for surmag/featured-bento block (Zoomit-inspired top showcase).
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$only_featured = isset( $attributes['onlyFeatured'] ) ? (bool) $attributes['onlyFeatured'] : true;
$cat_slug      = ! empty( $attributes['categorySlug'] ) ? sanitize_text_field( $attributes['categorySlug'] ) : '';
$show_excerpt  = isset( $attributes['showExcerpt'] ) ? (bool) $attributes['showExcerpt'] : true;

$args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'ignore_sticky_posts' => true,
);

if ( $cat_slug ) {
	$args['category_name'] = $cat_slug;
}

if ( $only_featured ) {
	$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		array(
			'key'   => '_surmag_featured',
			'value' => '1',
		),
	);
}

$query = new WP_Query( $args );

// Fallback to latest 4 posts if fewer than 2 featured posts are marked.
if ( $query->post_count < 2 ) {
	unset( $args['meta_query'] );
	$query = new WP_Query( $args );
}

if ( ! $query->have_posts() ) {
	return '<div class="container"><p>هنوز مطلبی منتشر نشده است.</p></div>';
}

$posts = $query->posts;
$lead  = array_shift( $posts );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-bento-section' ) ); ?>>
	<div class="container">
		<div class="surmag-bento-grid">
			<?php
			if ( $lead ) :
				$lead_id   = $lead->ID;
				$lead_cat  = surmag_get_primary_category( $lead_id );
				$lead_img  = surmag_get_post_image_url( $lead_id, 'surmag-hero' );
				$lead_date = surmag_format_jalali_date( $lead_id, 'full' );
				$lead_read = surmag_get_reading_time( $lead_id );
				$lead_auth = get_the_author_meta( 'display_name', $lead->post_author );
				?>
				<article class="surmag-bento-lead">
					<img
						src="<?php echo esc_url( $lead_img ); ?>"
						alt="<?php echo esc_attr( get_the_title( $lead_id ) ); ?>"
						class="surmag-bento-lead-img"
					/>
					<div class="surmag-bento-lead-content">
						<?php if ( $lead_cat ) : ?>
							<a href="<?php echo esc_url( get_category_link( $lead_cat->term_id ) ); ?>" class="surmag-pill">
								<?php echo esc_html( $lead_cat->name ); ?>
							</a>
						<?php endif; ?>
						<h2 class="surmag-bento-lead-title">
							<a href="<?php echo esc_url( get_permalink( $lead_id ) ); ?>">
								<?php echo esc_html( get_the_title( $lead_id ) ); ?>
							</a>
						</h2>
						<?php if ( $show_excerpt ) : ?>
							<p class="surmag-bento-lead-excerpt">
								<?php echo esc_html( wp_trim_words( get_the_excerpt( $lead_id ), 26, '...' ) ); ?>
							</p>
						<?php endif; ?>
						<div class="surmag-meta-row">
							<span><?php echo esc_html( $lead_auth ); ?></span>
							<span>•</span>
							<span><?php echo esc_html( $lead_date ); ?></span>
							<span>•</span>
							<span><?php echo esc_html( $lead_read ); ?></span>
						</div>
					</div>
				</article>
			<?php endif; ?>

			<div class="surmag-bento-side">
				<?php
				foreach ( $posts as $item ) :
					$pid  = $item->ID;
					$pcat = surmag_get_primary_category( $pid );
					$pimg = surmag_get_post_image_url( $pid, 'surmag-thumb' );
					?>
					<article class="surmag-bento-side-card">
						<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>">
							<img
								src="<?php echo esc_url( $pimg ); ?>"
								alt="<?php echo esc_attr( get_the_title( $pid ) ); ?>"
								class="surmag-bento-side-thumb"
								loading="lazy"
							/>
						</a>
						<div>
							<?php if ( $pcat ) : ?>
								<a href="<?php echo esc_url( get_category_link( $pcat->term_id ) ); ?>" class="article-category">
									<?php echo esc_html( $pcat->name ); ?>
								</a>
							<?php endif; ?>
							<h3 class="surmag-bento-side-title">
								<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>">
									<?php echo esc_html( get_the_title( $pid ) ); ?>
								</a>
							</h3>
							<div class="surmag-bento-side-meta">
								<span><?php echo esc_html( surmag_format_jalali_date( $pid, 'full' ) ); ?></span>
								<span>•</span>
								<span><?php echo esc_html( surmag_get_reading_time( $pid ) ); ?></span>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
