<?php
/**
 * فوتر صفحه‌های قالب جدید.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_contact = array_filter(
	array(
		__( 'تلفن', 'istt' )       => istt_option( 'istt_phone' ),
		__( 'فکس', 'istt' )        => istt_option( 'istt_fax' ),
		__( 'صندوق پستی', 'istt' ) => istt_option( 'istt_postbox' ),
		__( 'نشانی', 'istt' )      => istt_option( 'istt_address' ),
	)
);
$istt_social  = array_filter(
	array(
		__( 'تلگرام', 'istt' )     => istt_option( 'istt_telegram' ),
		__( 'اینستاگرام', 'istt' ) => istt_option( 'istt_instagram' ),
		__( 'ایتا', 'istt' )       => istt_option( 'istt_eitaa' ),
		__( 'آپارات', 'istt' )     => istt_option( 'istt_aparat' ),
	)
);
$istt_map     = istt_option( 'istt_map_url' );
?>
<footer class="istt-footer">
	<div class="istt-footer__inner istt-container">
		<div class="istt-footer__brand">
			<?php echo istt_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $istt_social ) : ?>
				<ul class="istt-footer__social">
					<?php foreach ( $istt_social as $istt_label => $istt_url ) : ?>
						<li><a href="<?php echo esc_url( $istt_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $istt_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'menu-2' ) ) : ?>
			<nav aria-labelledby="istt-footer-links">
				<h2 id="istt-footer-links" class="istt-footer__title"><?php esc_html_e( 'دسترسی‌های ویژه', 'istt' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-2',
						'container'      => false,
						'menu_class'     => 'istt-footer__menu',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<?php if ( $istt_contact ) : ?>
			<div>
				<h2 class="istt-footer__title"><?php esc_html_e( 'راه‌های ارتباطی', 'istt' ); ?></h2>
				<dl class="istt-footer__contact">
					<?php foreach ( $istt_contact as $istt_label => $istt_value ) : ?>
						<div><dt><?php echo esc_html( $istt_label ); ?></dt><dd><bdi><?php echo esc_html( istt_fa_digits( $istt_value ) ); ?></bdi></dd></div>
					<?php endforeach; ?>
				</dl>
				<?php if ( $istt_map ) : ?>
					<a href="<?php echo esc_url( $istt_map ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'مشاهده روی نقشه', 'istt' ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<p class="istt-footer__copy"><?php esc_html_e( 'کلیه حقوق وب‌سایت و محتوای آن متعلق به شهرک علمی و تحقیقاتی اصفهان است.', 'istt' ); ?></p>
</footer>
