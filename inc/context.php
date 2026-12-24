<?php
/**
 * تشخیص این‌که درخواست فعلی با قالب جدید نمایش داده شود یا با المنتور.
 *
 * قاعده: تا وقتی المنتور فعال است همه‌چیز المنتوری می‌ماند، مگر برگه یا نوشته‌ای که
 * یکی از قالب‌های ISTT را گرفته یا بخشی که در سفارشی‌سازی به قالب جدید سپرده شده است.
 * با غیرفعال شدن المنتور، کل سایت خودکار با قالب جدید نمایش داده می‌شود.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

/**
 * قالب ISTT انتخاب‌شده برای یک نوشته، یا رشته خالی.
 */
function istt_assigned_template( int $post_id ): string {
	$slug = (string) get_post_meta( $post_id, '_wp_page_template', true );

	return in_array( $slug, array( 'page-templates/istt-page.php', 'page-templates/istt-landing.php', 'page-templates/istt-post.php' ), true ) ? $slug : '';
}

function istt_built_with_elementor( int $post_id ): bool {
	return 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * آیا هدر، فوتر و استایل قالب جدید استفاده شود؟ فقط بعد از اجرای کوئری اصلی معتبر است.
 */
function istt_is_native(): bool {
	static $native = null;

	if ( null !== $native ) {
		return $native;
	}

	if ( ! did_action( 'elementor/loaded' ) ) {
		$value = true;
	} elseif ( is_singular() ) {
		$id    = (int) get_queried_object_id();
		$value = '' !== istt_assigned_template( $id )
			|| ( is_singular( 'post' ) && ! istt_built_with_elementor( $id ) && get_theme_mod( 'istt_native_posts', false ) );
	} elseif ( is_search() ) {
		$value = (bool) get_theme_mod( 'istt_native_search', false );
	} elseif ( is_404() ) {
		$value = (bool) get_theme_mod( 'istt_native_404', false );
	} else {
		$value = (bool) get_theme_mod( 'istt_native_archives', false );
	}

	$value = (bool) apply_filters( 'istt_is_native', $value );

	if ( did_action( 'wp' ) ) {
		$native = $value;
	}

	return $value;
}

/**
 * فایل قالب نهایی. اولویت بالا لازم است چون Theme Builder المنتور
 * (مثلاً قالب «همه برگه‌ها») قبل از این، فایل خودش را جایگزین می‌کند.
 */
add_filter(
	'template_include',
	function ( $template ) {
		if ( istt_is_native() ) {
			return istt_native_template();
		}

		// قالب‌های خود المنتور (تمام‌عرض، Canvas و Theme Builder) دست‌نخورده می‌مانند.
		$in_theme = str_starts_with( wp_normalize_path( (string) $template ), wp_normalize_path( get_template_directory() ) . '/' );

		return $in_theme ? get_theme_file_path( 'legacy.php' ) : $template;
	},
	999
);

function istt_native_template(): string {
	if ( is_singular() ) {
		$assigned = istt_assigned_template( (int) get_queried_object_id() );
		$file     = $assigned ? $assigned : ( is_page() ? 'page.php' : 'single.php' );
	} elseif ( is_404() ) {
		$file = '404.php';
	} else {
		$file = 'index.php';
	}

	return get_theme_file_path( $file );
}
