<?php
/**
 * هدر صفحه‌های قالب جدید.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_links  = array(
	'istt_contacts_url' => array( __( 'ارتباط با شهرک', 'istt' ), 'phone-solid' ),
	'istt_contact_url'  => array( __( 'تماس با ما', 'istt' ), 'mail-solid' ),
	'istt_login_url'    => array( __( 'ورود', 'istt' ), 'user-solid' ),
	'istt_search_url'   => array( __( 'جستجو', 'istt' ), 'search-bold' ),
);
$istt_links  = array_filter( $istt_links, fn( $istt_id ) => istt_shown( $istt_id ) && '' !== istt_option( $istt_id ), ARRAY_FILTER_USE_KEY );
$istt_search = istt_shown( 'istt_search_url' ) && '' === istt_option( 'istt_search_url' );
$istt_desk   = istt_shown( 'istt_desk_url' ) && '' !== istt_option( 'istt_desk_label' ) ? istt_option_url( 'istt_desk_url' ) : '';
?>
<header class="istt-header">
	<div class="istt-header__inner istt-container">
		<?php echo istt_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<button class="istt-nav-toggle" type="button" aria-expanded="false" aria-controls="istt-nav">
			<?php echo istt_icon( 'menu' ) . istt_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'منو', 'istt' ); ?></span>
		</button>

		<nav id="istt-nav" class="istt-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'istt' ); ?>">
			<?php echo istt_nav_menu( 'istt_header_menu', 'menu-1', 'istt-menu', 2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</nav>

		<div class="istt-side">
			<?php if ( istt_option( 'istt_clock' ) ) : ?>
				<span class="istt-clock" data-istt-clock></span>
			<?php endif; ?>
			<?php if ( $istt_links || $istt_search || $istt_desk ) : ?>
				<div class="istt-actions">
					<?php foreach ( $istt_links as $istt_id => list( $istt_label, $istt_name ) ) : ?>
						<a class="istt-action" href="<?php echo esc_url( istt_option_url( $istt_id ) ); ?>" aria-label="<?php echo esc_attr( $istt_label ); ?>"><?php echo istt_icon( $istt_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php endforeach; ?>
					<?php if ( $istt_search ) : ?>
						<details class="istt-search">
							<summary class="istt-action" aria-label="<?php esc_attr_e( 'جستجو', 'istt' ); ?>"><?php echo istt_icon( 'search-bold' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
							<div class="istt-search__panel"><?php get_search_form(); ?></div>
						</details>
					<?php endif; ?>
					<?php if ( $istt_desk ) : ?>
						<a class="istt-desk" href="<?php echo esc_url( $istt_desk ); ?>"><?php echo esc_html( istt_option( 'istt_desk_label' ) ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</header>
