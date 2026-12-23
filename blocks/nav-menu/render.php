<?php
/**
 * Render callback for surmag/nav-menu block.
 * Connects Gutenberg header/footer template parts directly to WordPress
 * Appearance -> Menus (nav_menu_locations).
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$allowed_locations = array( 'primary', 'footer-sections', 'footer-fields', 'footer-editorial' );
$location          = ! empty( $attributes['location'] ) ? sanitize_key( $attributes['location'] ) : 'primary';

if ( ! in_array( $location, $allowed_locations, true ) ) {
	$location = 'primary';
}

if ( 'primary' === $location ) :
	$nav_id        = wp_unique_id( 'surmag-nav-' );
	$search_bar_id = wp_unique_id( 'surmag-mobile-search-' );

	$render_mobile_search = static function ( $input_id ) {
		?>
		<form role="search" method="get" class="surmag-mobile-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>">جستجو در مطالب</label>
			<div class="surmag-mobile-search-inner">
				<input
					id="<?php echo esc_attr( $input_id ); ?>"
					type="search"
					class="surmag-mobile-search-input"
					placeholder="جستجو در مطالب..."
					value="<?php echo esc_attr( get_search_query() ); ?>"
					name="s"
					required
				/>
				<button type="submit" class="surmag-mobile-search-submit">جستجو</button>
			</div>
		</form>
		<?php
	};
	?>
	<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-classic-nav', 'aria-label' => 'منوی اصلی' ) ); ?>>
		<div class="surmag-nav-controls">
			<button
				type="button"
				class="surmag-mobile-search-toggle"
				aria-label="جستجو در مطالب"
				aria-expanded="false"
				aria-controls="<?php echo esc_attr( $search_bar_id ); ?>"
			>
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="11" cy="11" r="7"></circle>
					<line x1="20" y1="20" x2="16.2" y2="16.2"></line>
				</svg>
			</button>

			<button
				type="button"
				class="menu-toggle"
				aria-label="باز کردن منو"
				aria-expanded="false"
				aria-controls="<?php echo esc_attr( $nav_id ); ?>"
			>
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>

		<div class="surmag-mobile-search-bar" id="<?php echo esc_attr( $search_bar_id ); ?>">
			<div class="container">
				<?php $render_mobile_search( $search_bar_id . '-input' ); ?>
			</div>
		</div>

		<div class="surmag-nav-drawer" id="<?php echo esc_attr( $nav_id ); ?>">
			<div class="surmag-drawer-search">
				<?php $render_mobile_search( $nav_id . '-search' ); ?>
			</div>
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'surmag-nav-list',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} else {
				?>
				<ul class="surmag-nav-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">صفحه اصلی</a></li>
					<li><a href="<?php echo esc_url( surmag_get_page_url( 'fields', home_url( '/fields/' ) ) ); ?>">گرایش‌ها</a></li>
					<li><a href="<?php echo esc_url( surmag_get_page_url( 'organization', home_url( '/organization/' ) ) ); ?>">معرفی سازمان</a></li>
					<li><a href="<?php echo esc_url( surmag_get_page_url( 'about', home_url( '/about/' ) ) ); ?>">درباره سورمگ</a></li>
					<li><a href="<?php echo esc_url( surmag_get_page_url( 'contact', home_url( '/contact/' ) ) ); ?>">ارتباط با ما</a></li>
				</ul>
				<?php
			}

			$submit_url = function_exists( 'surmag_get_page_url' )
				? surmag_get_page_url( 'submit-article', home_url( '/submit-article/' ) )
				: home_url( '/submit-article/' );
			?>
			<div class="surmag-drawer-cta">
				<a class="surmag-drawer-cta-link" href="<?php echo esc_url( $submit_url ); ?>">ارسال مقاله</a>
			</div>
		</div>
	</nav>
	<?php
else :
	$labels = array(
		'footer-sections'  => 'سرویس‌های مجله',
		'footer-fields'    => 'گرایش‌های تخصصی',
		'footer-editorial' => 'تحریریه و همکاری',
	);
	$aria   = isset( $labels[ $location ] ) ? $labels[ $location ] : 'فهرست پاورقی';
	?>
	<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-footer-nav', 'aria-label' => $aria ) ); ?>>
		<?php
		if ( has_nav_menu( $location ) ) {
			wp_nav_menu(
				array(
					'theme_location' => $location,
					'container'      => false,
					'menu_class'     => 'footer-links',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
		} elseif ( is_user_logged_in() && current_user_can( 'edit_theme_options' ) ) {
			?>
			<ul class="footer-links">
				<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>">تنظیم فهرست در پیشخوان ←</a></li>
			</ul>
			<?php
		}
		?>
	</nav>
	<?php
endif;
