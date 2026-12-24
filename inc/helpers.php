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
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A15 15 0 0 1 4 5a1 1 0 0 1 1-1z"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'chevron'   => '<path d="m6 9 6 6 6-6"/>',
		'file'      => '<path d="M14 3H7a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V7zM14 3v4h4"/>',
	);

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
