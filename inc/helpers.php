<?php
/**
 * توابع کمکی نمایش.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

function istt_fa_digits( string $text ): string {
	return strtr( $text, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
}

/** مقدار فیلد ACF؛ اگر ACF فعال نباشد null. */
function istt_field( string $name, $post_id = false ) {
	return function_exists( 'get_field' ) ? get_field( $name, $post_id ) : null;
}

/**
 * ردیف‌های یک Repeater از برگه تنظیمات سایت.
 *
 * مستقیم از جدول options خوانده می‌شود، نه با get_field: روی سایت اصلی get_field در نمایش
 * پیش‌نویس برای این فیلدها خالی برمی‌گشت. قالب ذخیره ACF ثابت است: options_{فیلد} تعداد ردیف‌ها و
 * options_{فیلد}_{ردیف}_{زیرفیلد} مقدار خام (برای تصویر، شناسه پیوست).
 *
 * @param string   $repeater نام فیلد Repeater.
 * @param string[] $fields   نام زیرفیلدها.
 * @return array<int, array<string, mixed>>
 */
function istt_settings_rows( string $repeater, array $fields ): array {
	$prefix = 'options_' . $repeater;
	$count  = (int) get_option( $prefix, 0 );
	$names  = array();

	for ( $i = 0; $i < $count; $i++ ) {
		foreach ( $fields as $field ) {
			$names[ $i ][ $field ] = "{$prefix}_{$i}_{$field}";
		}
	}
	if ( ! $names ) {
		return array();
	}

	// همه مقدارها با یک کوئری خوانده می‌شوند.
	wp_prime_option_caches( array_merge( ...array_map( 'array_values', $names ) ) );

	return array_map( fn( $row ) => array_map( fn( $name ) => get_option( $name, '' ), $row ), $names );
}

/** شناسه پیوست از خروجی ACF؛ فرمت خروجی می‌تواند آرایه، شناسه یا نشانی باشد. */
function istt_attachment_id( $value ): int {
	if ( is_array( $value ) ) {
		$value = $value['ID'] ?? $value['id'] ?? 0;
	}
	if ( is_numeric( $value ) ) {
		return (int) $value;
	}

	return is_string( $value ) && '' !== $value ? attachment_url_to_postid( $value ) : 0;
}

function istt_icon( string $name ): string {
	$paths = array(
		'menu'  => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
		'file'  => '<path d="M14 3H7a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V7zM14 3v4h4"/>',
	);

	// آیکون‌های توپر هدر؛ خودشان fill و stroke را تعیین می‌کنند.
	$solid = array(
		'phone-solid' => '<path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/>',
		'mail-solid'  => '<path fill-rule="evenodd" d="M9 3h11.5A1.5 1.5 0 0 1 22 4.5v9a1.5 1.5 0 0 1-1.5 1.5H17v-4.5A2.5 2.5 0 0 0 14.5 8h-7V4.5A1.5 1.5 0 0 1 9 3zm8 2.5V8h2.5V5.5z"/><path d="M2 11.2V11a1.5 1.5 0 0 1 1.5-1.5h10A1.5 1.5 0 0 1 15 11v.2l-6.5 4.3zM2 13v6.5A1.5 1.5 0 0 0 3.5 21h10a1.5 1.5 0 0 0 1.5-1.5V13l-6.5 4.3z"/>',
		'user-solid'  => '<circle cx="12" cy="7.5" r="4.7"/><path d="M3.5 19.5a6 6 0 0 1 6-6h5a6 6 0 0 1 6 6 1.5 1.5 0 0 1-1.5 1.5H5a1.5 1.5 0 0 1-1.5-1.5z"/>',
		'search-bold' => '<path fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" d="M10.5 4a6.5 6.5 0 1 1 0 13 6.5 6.5 0 0 1 0-13zm4.9 11.4L20.5 20.5"/>',
	);
	if ( isset( $solid[ $name ] ) ) {
		return '<svg class="istt-icon" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false">' . $solid[ $name ] . '</svg>';
	}

	return isset( $paths[ $name ] )
		? '<svg class="istt-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>'
		: '';
}

function istt_logo(): string {
	$id  = (int) get_theme_mod( 'custom_logo' );
	$img = $id ? wp_get_attachment_image( $id, 'full', false, array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) ) : '';

	if ( ! $img ) {
		$img = sprintf(
			'<img src="%s" width="154" height="48" alt="%s">',
			esc_url( get_theme_file_uri( 'assets/images/logo.svg' ) ),
			esc_attr( get_bloginfo( 'name' ) )
		);
	}

	return sprintf( '<a class="istt-logo" href="%s" rel="home">%s</a>', esc_url( home_url( '/' ) ), $img );
}
