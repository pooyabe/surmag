<?php
/**
 * Title: پاورقی مجله‌ای ۴ ستونه سورمگ
 * Slug: surmag/footer-magazine
 * Categories: footer
 * Inserter: no
 */

$opts          = function_exists( 'surmag_get_options' ) ? surmag_get_options() : array();
$year          = function_exists( 'surmag_format_jalali_date' ) ? surmag_format_jalali_date( null, 'year' ) : '۱۴۰۵';
$site_name     = get_bloginfo( 'name' ) ?: 'سورمگ';
$news_cat      = get_category_by_slug( 'news' );
$tutorials_cat = get_category_by_slug( 'tutorials' );
$reports_cat   = get_category_by_slug( 'special-report' );

$news_url      = $news_cat ? get_category_link( $news_cat->term_id ) : home_url( '/category/news/' );
$tutorials_url = $tutorials_cat ? get_category_link( $tutorials_cat->term_id ) : home_url( '/category/tutorials/' );
$reports_url   = $reports_cat ? get_category_link( $reports_cat->term_id ) : home_url( '/category/special-report/' );

$fields_url       = surmag_get_page_url( 'fields', home_url( '/fields/' ) );
$hydrography_url  = surmag_get_page_url( 'fields/hydrography', home_url( '/fields/hydrography/' ) );
$geodesy_url      = surmag_get_page_url( 'fields/geodesy', home_url( '/fields/geodesy/' ) );
$photo_url        = surmag_get_page_url( 'fields/photogrammetry', home_url( '/fields/photogrammetry/' ) );
$rs_url           = surmag_get_page_url( 'fields/remote-sensing', home_url( '/fields/remote-sensing/' ) );
$gis_url          = surmag_get_page_url( 'fields/gis', home_url( '/fields/gis/' ) );
$org_url          = surmag_get_page_url( 'organization', home_url( '/organization/' ) );
$about_url        = surmag_get_page_url( 'about', home_url( '/about/' ) );
$submit_url       = surmag_get_page_url( 'submit-article', home_url( '/submit-article/' ) );
$contact_url      = surmag_get_page_url( 'contact', home_url( '/contact/' ) );
?>
<!-- wp:group {"className":"site-footer","layout":{"type":"default"}} -->
<div class="wp-block-group site-footer">
	<!-- wp:group {"className":"surmag-footer-newsletter-band","layout":{"type":"default"}} -->
	<div class="wp-block-group surmag-footer-newsletter-band">
		<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
		<div class="wp-block-group container">
			<!-- wp:surmag/newsletter-box {"variant":"footer","title":"خبرنامه هفتگی تحریریه سورمگ","description":"جدیدترین اخبار ژئوماتیک، آموزش‌های نرم‌افزاری QGIS و InSAR و فراخوان‌های تخصصی را در ایمیل خود دریافت کنید.","buttonLabel":"عضویت در خبرنامه"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"container surmag-footer-main","layout":{"type":"default"}} -->
	<div class="wp-block-group container surmag-footer-main">
		<!-- wp:columns {"className":"surmag-footer-columns"} -->
		<div class="wp-block-columns surmag-footer-columns">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:group {"className":"surmag-footer-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
				<div class="wp-block-group surmag-footer-brand">
					<!-- wp:site-logo {"width":44,"shouldSyncIcon":true} /-->
					<!-- wp:group {"className":"surmag-brand-titles","layout":{"type":"default"}} -->
					<div class="wp-block-group surmag-brand-titles">
						<!-- wp:site-title {"level":0,"isLink":true} /-->
						<!-- wp:site-tagline /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->

				<!-- wp:paragraph {"className":"footer-description"} -->
				<p class="footer-description">رسانه تخصصی خبری، آموزشی و تحلیلی حوزه نقشه‌برداری، ژئوماتیک، داده‌های مکانی و علوم زمین. تمام بخش‌های این پاورقی از ویرایشگر سایت قابل ویرایش است.</p>
				<!-- /wp:paragraph -->

				<!-- wp:html -->
				<div class="surmag-social-pills">
					<a href="<?php echo esc_url( ! empty( $opts['telegram_url'] ) ? $opts['telegram_url'] : '#' ); ?>" class="surmag-social-pill">تلگرام</a>
					<a href="<?php echo esc_url( ! empty( $opts['linkedin_url'] ) ? $opts['linkedin_url'] : '#' ); ?>" class="surmag-social-pill">لینکدین</a>
					<a href="<?php echo esc_url( ! empty( $opts['instagram_url'] ) ? $opts['instagram_url'] : '#' ); ?>" class="surmag-social-pill">اینستاگرام</a>
					<a href="<?php echo esc_url( get_bloginfo( 'rss2_url' ) ); ?>" class="surmag-social-pill">خوراک RSS</a>
				</div>
				<!-- /wp:html -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3,"className":"footer-title"} -->
				<h3 class="wp-block-heading footer-title">سرویس‌های مجله</h3>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"footer-links"} -->
				<ul class="wp-block-list footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">صفحه اول مجله</a></li>
					<li><a href="<?php echo esc_url( $news_url ); ?>">اخبار و رویدادها</a></li>
					<li><a href="<?php echo esc_url( $tutorials_url ); ?>">آموزش و راهنمای فنی</a></li>
					<li><a href="<?php echo esc_url( $reports_url ); ?>">تحلیل و پرونده ویژه</a></li>
					<li><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>">جستجو در آرشیو</a></li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3,"className":"footer-title"} -->
				<h3 class="wp-block-heading footer-title">گرایش‌های تخصصی</h3>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"footer-links"} -->
				<ul class="wp-block-list footer-links">
					<li><a href="<?php echo esc_url( $hydrography_url ); ?>">هیدروگرافی</a></li>
					<li><a href="<?php echo esc_url( $geodesy_url ); ?>">ژئودزی</a></li>
					<li><a href="<?php echo esc_url( $photo_url ); ?>">فتوگرامتری</a></li>
					<li><a href="<?php echo esc_url( $rs_url ); ?>">سنجش از دور</a></li>
					<li><a href="<?php echo esc_url( $gis_url ); ?>">سیستم اطلاعات مکانی (GIS)</a></li>
					<li><a href="<?php echo esc_url( $fields_url ); ?>">مقایسه همه گرایش‌ها</a></li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3,"className":"footer-title"} -->
				<h3 class="wp-block-heading footer-title">تحریریه و همکاری</h3>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"footer-links"} -->
				<ul class="wp-block-list footer-links">
					<li><a href="<?php echo esc_url( $org_url ); ?>">معرفی سازمان نقشه‌برداری</a></li>
					<li><a href="<?php echo esc_url( $about_url ); ?>">درباره تحریریه سورمگ</a></li>
					<li><a href="<?php echo esc_url( $submit_url ); ?>">ارسال مقاله و یادداشت</a></li>
					<li><a href="<?php echo esc_url( $contact_url ); ?>">ارتباط با ما</a></li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
	<div class="wp-block-group container">
		<!-- wp:html -->
		<div class="footer-bottom">
			<span>© <?php echo esc_html( $year ); ?> مجله تخصصی <strong><?php echo esc_html( $site_name ); ?></strong> — تمامی حقوق برای تحریریه محفوظ است.</span>
			<span>انتشار با هدف ترویج دانش نقشه‌برداری، ژئوماتیک و اطلاعات مکانی</span>
			<a href="#top" class="surmag-back-to-top">بازگشت به بالا ↑</a>
		</div>
		<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
