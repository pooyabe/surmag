<?php
/**
 * Title: بخش بنر معرفی سازمان نقشه‌برداری
 * Slug: surmag/home-organization-spotlight
 * Categories: surmag-magazine, surmag-pages
 */

$org_url = function_exists( 'surmag_get_page_url' )
	? surmag_get_page_url( 'organization', home_url( '/organization/' ) )
	: home_url( '/organization/' );
?>
<!-- wp:group {"className":"section","layout":{"type":"default"}} -->
<div class="wp-block-group section">
	<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
	<div class="wp-block-group container">
		<!-- wp:surmag/editorial-banner {"eyebrow":"مرجع ملی اطلاعات مکانی","title":"سازمان نقشه‌برداری کشور","description":"آشنایی با مأموریت‌ها، وظایف، شبکه‌های مبنای ژئودزی و نقش سازمان نقشه‌برداری کشور در تولید و مدیریت اطلاعات مکانی (NSDI).","buttonText":"آشنایی با سازمان ←","buttonUrl":"<?php echo esc_url( $org_url ); ?>"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
