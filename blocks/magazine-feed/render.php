<?php
/**
 * Render callback for surmag/magazine-feed block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heading      = ! empty( $attributes['heading'] ) ? $attributes['heading'] : 'تازه‌ترین مطالب و مقالات';
$cat_slug     = ! empty( $attributes['categorySlug'] ) ? sanitize_text_field( $attributes['categorySlug'] ) : '';
$per_page     = ! empty( $attributes['perPage'] ) ? min( 18, max( 2, absint( $attributes['perPage'] ) ) ) : 6;
$layout       = ! empty( $attributes['layout'] ) && 'grid' === $attributes['layout'] ? 'grid' : 'list';
$show_filter  = isset( $attributes['showFilter'] ) ? (bool) $attributes['showFilter'] : true;
$show_archive  = isset( $attributes['showArchiveButton'] ) ? (bool) $attributes['showArchiveButton'] : true;
$archive_label = ! empty( $attributes['archiveButtonText'] ) ? $attributes['archiveButtonText'] : '';
$archive_url   = ! empty( $attributes['archiveUrl'] ) ? $attributes['archiveUrl'] : '';

if ( empty( $archive_url ) ) {
	if ( $cat_slug ) {
		$cat_term = get_category_by_slug( $cat_slug );
		if ( $cat_term && ! is_wp_error( $cat_term ) ) {
			$archive_url = get_category_link( $cat_term->term_id );
		}
	}

	if ( empty( $archive_url ) ) {
		$posts_page_id = ( 'page' === get_option( 'show_on_front' ) ) ? absint( get_option( 'page_for_posts' ) ) : 0;
		if ( $posts_page_id > 0 && get_post( $posts_page_id ) ) {
			$archive_url = get_permalink( $posts_page_id );
		} else {
			$mag_page    = get_page_by_path( 'magazine' );
			$archive_url = ( $mag_page instanceof WP_Post ) ? get_permalink( $mag_page->ID ) : home_url( '/?s=' );
		}
	}
}

if ( empty( $archive_label ) ) {
	if ( 'tutorials' === $cat_slug ) {
		$archive_label = 'مشاهده همه آموزش‌ها ←';
	} elseif ( $cat_slug ) {
		$archive_label = 'مشاهده همه مطالب این بخش ←';
	} else {
		$archive_label = 'مشاهده آرشیو کامل مطالب ←';
	}
}

$args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $per_page,
	'ignore_sticky_posts' => true,
);

if ( $cat_slug ) {
	$args['category_name'] = $cat_slug;
}

$query = new WP_Query( $args );

$filter_cats = get_categories(
	array(
		'hide_empty' => true,
		'number'     => 7,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);
?>
<div
	<?php
	echo get_block_wrapper_attributes(
		array(
			'class'        => 'surmag-feed-block',
			'data-per-page' => (string) $per_page,
			'data-layout'   => $layout,
		)
	);
	?>
>
	<div class="surmag-feed-header">
		<h2 class="surmag-feed-heading"><?php echo esc_html( $heading ); ?></h2>

		<?php if ( $show_filter && ! empty( $filter_cats ) ) : ?>
			<div class="surmag-filter-tabs" role="tablist" aria-label="فیلتر دسته‌بندی مطالب">
				<button
					type="button"
					class="surmag-filter-tab <?php echo '' === $cat_slug ? 'is-active' : ''; ?>"
					data-category="all"
					role="tab"
					aria-selected="<?php echo '' === $cat_slug ? 'true' : 'false'; ?>"
				>
					همه
				</button>
				<?php
				foreach ( $filter_cats as $term ) :
					if ( 'uncategorized' === $term->slug ) {
						continue;
					}
					$is_active = ( $cat_slug === $term->slug );
					?>
					<button
						type="button"
						class="surmag-filter-tab <?php echo $is_active ? 'is-active' : ''; ?>"
						data-category="<?php echo esc_attr( $term->slug ); ?>"
						role="tab"
						aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
					>
						<?php echo esc_html( $term->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="surmag-feed-list <?php echo 'grid' === $layout ? 'is-grid' : ''; ?>">
		<?php
		if ( $query->have_posts() ) :
			while ( $query->have_posts() ) :
				$query->the_post();
				echo surmag_render_feed_card_html( get_the_ID(), $layout ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			endwhile;
			wp_reset_postdata();
		else :
			?>
			<div class="surmag-sidebar-box">
				<p>مطلبی برای نمایش یافت نشد. می‌توانید از پیشخوان وردپرس نوشته‌های جدید اضافه کنید.</p>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $show_archive ) : ?>
		<div class="surmag-feed-footer">
			<a href="<?php echo esc_url( $archive_url ); ?>" class="btn btn-outline">
				<?php echo esc_html( $archive_label ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>
