<?php
/**
 * هدر صفحه‌های قالب جدید.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_desk     = istt_option( 'istt_desk_url' );
$istt_contacts = istt_option( 'istt_contacts_url' );
$istt_login    = istt_option( 'istt_login_url' );
?>
<header class="istt-header">
	<div class="istt-header__inner istt-container">
		<?php echo istt_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<button class="istt-nav-toggle" type="button" aria-expanded="false" aria-controls="istt-nav">
			<?php echo istt_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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

		<div class="istt-actions">
			<details class="istt-search">
				<summary class="istt-action" aria-label="<?php esc_attr_e( 'جستجو', 'istt' ); ?>"><?php echo istt_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="istt-search__panel"><?php get_search_form(); ?></div>
			</details>
			<?php if ( $istt_contacts ) : ?>
				<a class="istt-action" href="<?php echo esc_url( $istt_contacts ); ?>" aria-label="<?php esc_attr_e( 'ارتباط با شهرک', 'istt' ); ?>"><?php echo istt_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
			<?php if ( $istt_login ) : ?>
				<a class="istt-action" href="<?php echo esc_url( $istt_login ); ?>" aria-label="<?php esc_attr_e( 'ورود', 'istt' ); ?>"><?php echo istt_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
			<?php if ( $istt_desk ) : ?>
				<a class="istt-desk" href="<?php echo esc_url( $istt_desk ); ?>"><?php esc_html_e( 'میز خدمت', 'istt' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>
