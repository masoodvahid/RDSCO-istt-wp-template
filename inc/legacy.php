<?php
/**
 * همزیستی با صفحه‌های المنتوری.
 *
 * این فایل رفتار Hello Elementor را برای صفحه‌های قدیمی حفظ می‌کند. بعد از حذف
 * المنتور، همین فایل و legacy.php را می‌توان بدون اثر جانبی پاک کرد.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

const ISTT_LEGACY_THEME = 'hello-elementor';

/** تنظیم «غیرفعال‌سازی» در صفحه تنظیمات Hello؛ مقدار ذخیره‌شده رشته true است. */
function istt_hello_disabled( string $setting ): bool {
	return 'true' === get_option( 'hello_elementor_settings_' . $setting );
}

// مثل Hello: هدر و فوتر را خود قالب صدا می‌زند، نه المنتور پرو.
add_action(
	'elementor/theme/register_locations',
	function ( $manager ) {
		$manager->register_all_core_location();
	}
);

// استایل‌های Hello از پوشه خودش، پس تا پایان مهاجرت Hello باید نصب بماند.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( istt_is_native() ) {
			return;
		}

		// بلوک‌های این قالب در صفحه‌های قدیمی استفاده نمی‌شوند.
		wp_dequeue_style( 'istt-stats-style' );
		wp_dequeue_style( 'istt-slider-style' );

		$hello = wp_get_theme( ISTT_LEGACY_THEME );
		if ( ! $hello->exists() ) {
			return;
		}

		$styles = array(
			'hello-elementor'               => array( 'reset.css', 'hello_style' ),
			'hello-elementor-theme-style'   => array( 'theme.css', 'hello_theme' ),
			'hello-elementor-header-footer' => array( 'header-footer.css', 'header_footer' ),
		);
		foreach ( $styles as $handle => list( $file, $setting ) ) {
			if ( ! istt_hello_disabled( $setting ) && is_readable( $hello->get_stylesheet_directory() . '/assets/css/' . $file ) ) {
				wp_enqueue_style( $handle, $hello->get_stylesheet_directory_uri() . '/assets/css/' . $file, array(), $hello->get( 'Version' ) );
			}
		}

		// Hello استایل پایه و کیت المنتور را در صفحه‌های غیرالمنتوری هم بارگذاری می‌کند.
		if ( did_action( 'elementor/loaded' ) && isset( \Elementor\Plugin::$instance->kits_manager ) && method_exists( \Elementor\Plugin::$instance->kits_manager, 'frontend_before_enqueue_styles' ) ) {
			\Elementor\Plugin::$instance->kits_manager->frontend_before_enqueue_styles();
		}
	}
);

add_action(
	'wp_head',
	function () {
		$post = is_singular() ? get_queried_object() : null;
		if ( $post instanceof WP_Post && $post->post_excerpt && ! istt_is_native() && ! istt_hello_disabled( 'description_meta_tag' ) ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) );
		}
	}
);

// کلاس‌هایی که CSS سفارشی سایت ممکن است به آن‌ها تکیه کرده باشد.
add_filter(
	'body_class',
	function ( $classes ) {
		if ( istt_is_native() ) {
			return $classes;
		}

		return array_merge( $classes, array( 'wp-theme-hello-elementor', 'hello-elementor-default' ) );
	}
);

// لوگو و «CSS اضافی» در وردپرس به ازای هر قالب جدا ذخیره می‌شوند؛ مقدار قبلی را می‌خوانیم.
add_filter(
	'theme_mod_custom_logo',
	function ( $logo ) {
		if ( $logo ) {
			return $logo;
		}
		$mods = get_option( 'theme_mods_' . ISTT_LEGACY_THEME );

		return is_array( $mods ) && ! empty( $mods['custom_logo'] ) ? (int) $mods['custom_logo'] : $logo;
	}
);

add_filter(
	'wp_get_custom_css',
	function ( $css, $stylesheet ) {
		if ( is_admin() || is_customize_preview() || ISTT_LEGACY_THEME === $stylesheet || ! did_action( 'wp' ) || istt_is_native() ) {
			return $css;
		}
		$legacy = wp_get_custom_css_post( ISTT_LEGACY_THEME );

		return $legacy ? $legacy->post_content . "\n" . $css : $css;
	},
	10,
	2
);
