<?php
/**
 * Render callback for surmag/newsletter-box block.
 *
 * @package SurMag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title       = isset( $attributes['title'] ) ? $attributes['title'] : 'خبرنامه تخصصی سورمگ';
$description = isset( $attributes['description'] ) ? $attributes['description'] : '';
$btn_label   = ! empty( $attributes['buttonLabel'] ) ? $attributes['buttonLabel'] : 'عضویت';
$variant     = ! empty( $attributes['variant'] ) && 'footer' === $attributes['variant'] ? 'footer' : 'sidebar';
$uid         = wp_unique_id( 'surmag-nl-' );

if ( 'footer' === $variant ) :
	?>
	<div <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-footer-newsletter-grid' ) ); ?>>
		<div>
			<?php if ( $title ) : ?>
				<h3><?php echo esc_html( $title ); ?></h3>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
		<div>
			<form class="surmag-newsletter-form" novalidate>
				<label for="<?php echo esc_attr( $uid ); ?>" class="screen-reader-text">ایمیل برای عضویت در خبرنامه</label>
				<input type="email" id="<?php echo esc_attr( $uid ); ?>" name="email" class="form-control" placeholder="ایمیل خود را وارد کنید (example@mail.com)" dir="ltr" required />
				<button type="submit" class="btn btn-accent"><?php echo esc_html( $btn_label ); ?></button>
			</form>
			<div class="form-feedback" role="status" aria-live="polite"></div>
		</div>
	</div>
	<?php
else :
	?>
	<aside <?php echo get_block_wrapper_attributes( array( 'class' => 'surmag-sidebar-box' ) ); ?>>
		<?php if ( $title ) : ?>
			<h3 class="surmag-sidebar-title"><?php echo esc_html( $title ); ?></h3>
		<?php endif; ?>
		<?php if ( $description ) : ?>
			<p style="font-size:0.84rem;color:var(--color-text-light);margin:0 0 10px;"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
		<form class="surmag-newsletter-form" novalidate>
			<label for="<?php echo esc_attr( $uid ); ?>" class="screen-reader-text">ایمیل</label>
			<input type="email" id="<?php echo esc_attr( $uid ); ?>" name="email" class="form-control" placeholder="you@example.com" dir="ltr" required />
			<button type="submit" class="btn btn-primary"><?php echo esc_html( $btn_label ); ?></button>
		</form>
		<div class="form-feedback" role="status" aria-live="polite"></div>
	</aside>
	<?php
endif;
