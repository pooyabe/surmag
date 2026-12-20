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
	$nav_id = wp_unique_id( 'surmag-nav-' );
	?>
	<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-classic-nav', 'aria-label' => 'منوی اصلی' ) ); ?>>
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

		<div class="surmag-nav-drawer" id="<?php echo esc_attr( $nav_id ); ?>">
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
			?>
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
