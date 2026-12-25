<?php
/**
 * هدر صفحه‌های قالب جدید.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_desk   = istt_option( 'istt_desk_url' );
$istt_search = istt_option( 'istt_search_url' );
$istt_links  = array(
	array( istt_option( 'istt_contacts_url' ), __( 'ارتباط با شهرک', 'istt' ), 'phone-solid' ),
	array( istt_option( 'istt_contact_url' ), __( 'تماس با ما', 'istt' ), 'mail-solid' ),
	array( istt_option( 'istt_login_url' ), __( 'ورود', 'istt' ), 'user-solid' ),
	array( $istt_search, __( 'جستجو', 'istt' ), 'search-bold' ),
);
?>
<header class="istt-header">
	<div class="istt-header__inner istt-container">
		<?php echo istt_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<button class="istt-nav-toggle" type="button" aria-expanded="false" aria-controls="istt-nav">
			<?php echo istt_icon( 'menu' ) . istt_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'منو', 'istt' ); ?></span>
		</button>

		<nav id="istt-nav" class="istt-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'istt' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-1',
					'container'      => false,
					'menu_class'     => 'istt-menu',
					'depth'          => 2,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="istt-side">
			<span class="istt-clock" data-istt-clock></span>
			<div class="istt-actions">
				<?php foreach ( $istt_links as list( $istt_url, $istt_label, $istt_name ) ) : ?>
					<?php if ( $istt_url ) : ?>
						<a class="istt-action" href="<?php echo esc_url( $istt_url ); ?>" aria-label="<?php echo esc_attr( $istt_label ); ?>"><?php echo istt_icon( $istt_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
				<?php if ( ! $istt_search ) : ?>
					<details class="istt-search">
						<summary class="istt-action" aria-label="<?php esc_attr_e( 'جستجو', 'istt' ); ?>"><?php echo istt_icon( 'search-bold' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
						<div class="istt-search__panel"><?php get_search_form(); ?></div>
					</details>
				<?php endif; ?>
				<?php if ( $istt_desk ) : ?>
					<a class="istt-desk" href="<?php echo esc_url( $istt_desk ); ?>"><?php esc_html_e( 'میز خدمت', 'istt' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>
