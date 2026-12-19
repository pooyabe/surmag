<?php
/**
 * Title: سربرگ مجله سورمگ
 * Slug: surmag/header-magazine
 * Categories: header
 * Inserter: no
 */

$submit_url = function_exists( 'surmag_get_page_url' )
	? surmag_get_page_url( 'submit-article', home_url( '/submit-article/' ) )
	: home_url( '/submit-article/' );
?>
<!-- wp:group {"className":"site-header","layout":{"type":"default"}} -->
<div class="wp-block-group site-header">
	<!-- wp:group {"className":"container header-inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group container header-inner">
		<!-- wp:group {"className":"surmag-header-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group surmag-header-brand">
			<!-- wp:site-logo {"width":46,"shouldSyncIcon":true} /-->
			<!-- wp:group {"className":"surmag-brand-titles","layout":{"type":"default"}} -->
			<div class="wp-block-group surmag-brand-titles">
				<!-- wp:site-title {"level":0,"isLink":true} /-->
				<!-- wp:site-tagline /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"surmag-header-nav","layout":{"type":"default"}} -->
		<div class="wp-block-group surmag-header-nav">
			<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"surmag-header-actions","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group surmag-header-actions">
			<!-- wp:search {"label":"جستجو","showLabel":false,"placeholder":"جستجو در مطالب...","buttonText":"جستجو","className":"surmag-header-search"} /-->
			<!-- wp:buttons {"className":"surmag-header-cta"} -->
			<div class="wp-block-buttons surmag-header-cta">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $submit_url ); ?>">ارسال مقاله</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
