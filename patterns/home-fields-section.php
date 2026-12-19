<?php
/**
 * Title: بخش شاخه‌های تخصصی نقشه‌برداری (صفحه اصلی)
 * Slug: surmag/home-fields-section
 * Categories: surmag-magazine, surmag-pages
 */

$fields_url = function_exists( 'surmag_get_page_url' )
	? surmag_get_page_url( 'fields', home_url( '/fields/' ) )
	: home_url( '/fields/' );
?>
<!-- wp:group {"className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group section">
	<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
	<div class="wp-block-group container">
		<!-- wp:group {"className":"section-header reveal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group section-header reveal">
			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"eyebrow"} -->
				<p class="eyebrow">شاخه‌های تخصصی</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2,"className":"section-title"} -->
				<h2 class="wp-block-heading section-title">دنیای گرایش‌های نقشه‌برداری</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"section-description"} -->
				<p class="section-description">با پنج حوزه مهم و کاربردی علم نقشه‌برداری، تجهیزات و مسیرهای تخصصی هر شاخه آشنا شوید.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $fields_url ); ?>">مشاهده و مقایسه همه گرایش‌ها ←</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:surmag/fields-grid /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
