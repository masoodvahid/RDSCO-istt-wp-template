<?php
/**
 * فوتر صفحه‌های قالب جدید.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_menu_title    = istt_option( 'istt_footer_menu_title' );
$istt_contact_title = istt_option( 'istt_contact_title' );

$istt_skyline = istt_shown( 'istt_skyline' ) ? istt_option_image( 'istt_skyline', '1536x1536' ) : '';
$istt_menu    = istt_nav_menu( 'istt_footer_menu', 'menu-2', 'istt-footer__menu', 1 );
$istt_contact = array_filter(
	array(
		__( 'تلفن', 'istt' )       => istt_option( 'istt_phone' ),
		__( 'فکس', 'istt' )        => istt_option( 'istt_fax' ),
		__( 'صندوق پستی', 'istt' ) => istt_option( 'istt_postbox' ),
	)
);
$istt_address = istt_option( 'istt_address' );
$istt_visits  = istt_option( 'istt_visits' ) && shortcode_exists( 'wpstatistics' );
$istt_map     = istt_shown( 'istt_map_image' ) ? istt_option_image( 'istt_map_image', 'medium_large' ) : '';
$istt_map_url = istt_option_url( 'istt_map_url' );
$istt_social  = array_filter(
	array(
		'eitaa'     => __( 'ایتا', 'istt' ),
		'telegram'  => __( 'تلگرام', 'istt' ),
		'instagram' => __( 'اینستاگرام', 'istt' ),
		'aparat'    => __( 'آپارات', 'istt' ),
	),
	fn( $istt_name ) => istt_shown( 'istt_' . $istt_name ),
	ARRAY_FILTER_USE_KEY
);
?>
<footer class="istt-footer">
	<?php if ( $istt_skyline ) : ?>
		<div class="istt-footer__skyline" style="background-image: url('<?php echo esc_url( $istt_skyline ); ?>')"></div>
	<?php endif; ?>

	<div class="istt-footer__main">
		<div class="istt-footer__cols istt-container">
			<?php if ( $istt_menu ) : ?>
				<nav aria-label="<?php esc_attr_e( 'منوی فوتر', 'istt' ); ?>">
					<?php if ( $istt_menu_title ) : ?>
						<h2 class="istt-footer__title"><?php echo esc_html( $istt_menu_title ); ?></h2>
					<?php endif; ?>
					<?php echo $istt_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</nav>
			<?php endif; ?>

			<?php if ( $istt_contact || $istt_address || $istt_visits ) : ?>
				<div>
					<?php if ( $istt_contact_title ) : ?>
						<h2 class="istt-footer__title"><?php echo esc_html( $istt_contact_title ); ?></h2>
					<?php endif; ?>
					<div class="istt-footer__contact">
						<?php foreach ( $istt_contact as $istt_label => $istt_value ) : ?>
							<p><?php echo esc_html( $istt_label ); ?>: <bdi><?php echo esc_html( istt_fa_digits( $istt_value ) ); ?></bdi></p>
						<?php endforeach; ?>
						<?php if ( $istt_address ) : ?>
							<p><?php echo esc_html( istt_fa_digits( $istt_address ) ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( $istt_visits ) : ?>
						<ul class="istt-footer__visits">
							<li><?php esc_html_e( 'بازدید', 'istt' ); ?> <strong><?php echo esc_html( do_shortcode( '[wpstatistics stat=visits time=total format=i18n]' ) ); ?></strong></li>
							<li><?php esc_html_e( 'بازدیدکننده', 'istt' ); ?> <strong><?php echo esc_html( do_shortcode( '[wpstatistics stat=visitors time=total format=i18n]' ) ); ?></strong></li>
							<li class="istt-footer__online"><?php esc_html_e( 'آنلاین', 'istt' ); ?> <strong><?php echo esc_html( do_shortcode( '[wpstatistics stat=usersonline format=i18n]' ) ); ?></strong></li>
						</ul>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $istt_map ) : ?>
				<div class="istt-footer__map">
					<?php if ( $istt_map_url ) : ?>
						<a href="<?php echo esc_url( $istt_map_url ); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url( $istt_map ); ?>" alt="<?php esc_attr_e( 'موقعیت شهرک روی نقشه', 'istt' ); ?>" loading="lazy"></a>
					<?php else : ?>
						<img src="<?php echo esc_url( $istt_map ); ?>" alt="<?php esc_attr_e( 'موقعیت شهرک روی نقشه', 'istt' ); ?>" loading="lazy">
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="istt-footer__bar">
		<div class="istt-container">
			<p><?php echo esc_html( istt_option( 'istt_copyright' ) ); ?></p>
			<?php if ( $istt_social ) : ?>
				<ul class="istt-footer__social">
					<?php foreach ( $istt_social as $istt_name => $istt_label ) : ?>
						<li>
							<?php if ( istt_option( 'istt_' . $istt_name ) ) : ?>
								<a href="<?php echo esc_url( istt_option_url( 'istt_' . $istt_name ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $istt_label ); ?>"><?php echo istt_icon( $istt_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<?php else : ?>
								<span><?php echo istt_icon( $istt_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>
