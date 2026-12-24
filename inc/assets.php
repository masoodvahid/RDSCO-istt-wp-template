<?php
/**
 * استایل و اسکریپت صفحه‌های قالب جدید.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! istt_is_native() ) {
			return;
		}
		wp_enqueue_style( 'istt-content', get_theme_file_uri( 'assets/css/content.css' ), array(), ISTT_VERSION );
		wp_enqueue_style( 'istt-sections', get_theme_file_uri( 'assets/css/sections.css' ), array( 'istt-content' ), ISTT_VERSION );
		wp_enqueue_style( 'istt-theme', get_theme_file_uri( 'assets/css/theme.css' ), array( 'istt-content' ), ISTT_VERSION );
		wp_enqueue_script(
			'istt-theme',
			get_theme_file_uri( 'assets/js/theme.js' ),
			array(),
			ISTT_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

/** اسکریپت پنل شبکه‌ها و گردونه خبر فقط در صفحه‌ای می‌آید که یکی از این دو بخش را دارد. */
add_filter(
	'render_block',
	function ( $html, $block ) {
		if ( preg_match( '/\bistt-(networks|news-carousel)(\s|$)/', $block['attrs']['className'] ?? '' ) && istt_is_native() ) {
			wp_enqueue_script(
				'istt-sections',
				get_theme_file_uri( 'assets/js/sections.js' ),
				array(),
				ISTT_VERSION,
				array(
					'strategy'  => 'defer',
					'in_footer' => true,
				)
			);
		}

		return $html;
	},
	10,
	2
);

/**
 * المنتور فایل‌های هدر و فوتر خودش را در همه صفحه‌ها بارگذاری می‌کند.
 * در صفحه‌های گوتنبرگی استفاده نمی‌شوند، مگر این‌که محتوای صفحه المنتوری باشد.
 */
function istt_dequeue_elementor(): void {
	if ( ! istt_is_native() || ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	$post = is_singular() ? get_queried_object() : null;
	$uses = $post instanceof WP_Post
		&& ( istt_built_with_elementor( $post->ID ) || has_shortcode( $post->post_content, 'elementor-template' ) );

	if ( ! apply_filters( 'istt_dequeue_elementor', ! $uses ) ) {
		return;
	}

	foreach ( wp_styles()->queue as $handle ) {
		if ( str_starts_with( $handle, 'elementor-' ) ) {
			wp_dequeue_style( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'istt_dequeue_elementor', 9999 );
add_action( 'wp_footer', 'istt_dequeue_elementor', 1 );

// استایل‌های سراسری کیت المنتور (رنگ لینک، دکمه و...) روی کلاس elementor-kit-N بسته شده‌اند.
add_filter(
	'body_class',
	function ( $classes ) {
		if ( ! istt_is_native() ) {
			return $classes;
		}
		$classes   = array_filter( $classes, fn( $c ) => ! str_starts_with( $c, 'elementor-kit-' ) );
		$classes[] = 'istt';

		return $classes;
	},
	999
);

/**
 * فونت «ابر» تجاری است و در ریپو قرار نمی‌گیرد. اگر فایل آن در رسانه‌های سایت باشد
 * استفاده می‌شود، وگرنه وزیرمتن که همراه قالب است.
 */
add_filter(
	'wp_theme_json_data_theme',
	function ( $theme_json ) {
		$files   = apply_filters(
			'istt_brand_font_files',
			array(
				'400' => '2026/07/AbarMid-Regular.woff2',
				'700' => '2026/07/AbarMid-Bold.woff2',
				'900' => '2026/07/AbarMid-ExtraBold.woff2',
			)
		);
		$uploads = wp_get_upload_dir();
		$faces   = array();

		foreach ( $files as $weight => $file ) {
			if ( is_readable( $uploads['basedir'] . '/' . $file ) ) {
				$faces[] = array(
					'fontFamily'  => 'ISTT Brand', // وردپرس نام همه فایل‌های یک خانواده را یکی می‌کند.
					'fontWeight'  => (string) $weight,
					'fontStyle'   => 'normal',
					'fontDisplay' => 'swap',
					'src'         => array( $uploads['baseurl'] . '/' . $file ),
				);
			}
		}

		if ( ! $faces ) {
			return $theme_json;
		}

		$data     = $theme_json->get_data();
		$families = $data['settings']['typography']['fontFamilies'] ?? array();
		$families = $families['theme'] ?? $families;
		foreach ( $families as &$family ) {
			if ( 'istt-brand' === ( $family['slug'] ?? '' ) ) {
				$family['fontFace'] = $faces;
			}
		}
		unset( $family );

		return $theme_json->update_with(
			array(
				'version'  => 3,
				'settings' => array( 'typography' => array( 'fontFamilies' => $families ) ),
			)
		);
	}
);
