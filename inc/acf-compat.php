<?php
/**
 * سازگاری با کدهایی که برای ACF نوشته شده‌اند، برای وقتی که ACF غیرفعال است.
 *
 * مصرف‌کننده‌ها: اسنیپت‌های [istt_slider] و [istt_statistics]، افزونه RDSCO (دفتر تلفن و فیلتر آرشیو)
 * و تگ‌های پویای ACF در قالب‌های المنتور. بعد از حذف این‌ها، این فایل و inc/acf هم حذف می‌شود.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

/**
 * توابع جایگزین فقط در درخواست‌هایی تعریف می‌شوند که لازم‌اند. تعریف آن‌ها در صفحه افزونه‌ها، REST،
 * cron یا WP-CLI باعث می‌شد فعال کردن دوباره ACF با خطای «Cannot redeclare get_field()» شکست بخورد.
 */
function istt_load_acf_functions(): void {
	if ( ! class_exists( 'ACF' ) && ! function_exists( 'get_field' ) ) {
		require_once get_theme_file_path( 'inc/acf/functions.php' );
	}
}

add_action( 'template_redirect', 'istt_load_acf_functions', 0 );
add_action( 'load-term.php', 'istt_load_acf_functions' );
add_action( 'load-edit-tags.php', 'istt_load_acf_functions' );
add_action(
	'admin_init',
	function () {
		$action = sanitize_key( $_REQUEST['action'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( wp_doing_ajax() && ! str_contains( $action, 'plugin' ) ) {
			istt_load_acf_functions();
		}
	},
	0
);

add_action(
	'elementor/dynamic_tags/register',
	function ( $manager ) {
		if ( class_exists( 'ACF' ) ) {
			return;
		}
		require_once get_theme_file_path( 'inc/acf/elementor-tags.php' );
		$manager->register_group( 'acf', array( 'title' => __( 'فیلدهای سایت', 'istt' ) ) );
		$manager->register( new ISTT_Field_Text_Tag() );
		$manager->register( new ISTT_Field_Image_Tag() );
	}
);

/** فیلدی از همه گروه‌ها با نام یا کلید ACF آن. */
function istt_find_field( string $selector ): ?array {
	foreach ( istt_group_fields( istt_field_groups() ) as $name => $field ) {
		if ( $selector === $name || $selector === $field['key'] ) {
			return array( 'name' => $name ) + $field;
		}
	}

	return null;
}

/** مقدار یک فیلد به شکلی که get_field برمی‌گرداند. */
function istt_format_field( array $field, $value ) {
	switch ( $field['type'] ) {
		case 'repeater':
			foreach ( $value as $i => $row ) {
				foreach ( $row as $sub => $sub_value ) {
					$value[ $i ][ $sub ] = istt_format_field( $field['fields'][ $sub ], $sub_value );
				}
			}
			return $value ? $value : false;

		case 'gallery':
			$images = array_values( array_filter( array_map( 'istt_format_image', array_filter( (array) $value ) ) ) );
			return $images ? $images : false;

		case 'image':
		case 'file':
			$id = istt_attachment_id( $value );
			if ( ! $id ) {
				return false;
			}
			return 'array' === ( $field['return'] ?? 'url' ) ? istt_format_image( $id ) : wp_get_attachment_url( $id );

		default:
			return $value;
	}
}

/** @return array<string, mixed>|false */
function istt_format_image( $value ) {
	$id  = istt_attachment_id( $value );
	$url = $id ? wp_get_attachment_url( $id ) : false;
	if ( ! $url ) {
		return false;
	}

	$meta  = wp_get_attachment_metadata( $id );
	$sizes = array();
	foreach ( get_intermediate_image_sizes() as $size ) {
		$source = wp_get_attachment_image_src( $id, $size );
		if ( $source ) {
			$sizes[ $size ]             = $source[0];
			$sizes[ $size . '-width' ]  = $source[1];
			$sizes[ $size . '-height' ] = $source[2];
		}
	}

	return array(
		'ID'          => $id,
		'id'          => $id,
		'title'       => get_the_title( $id ),
		'filename'    => wp_basename( $url ),
		'url'         => $url,
		'link'        => get_attachment_link( $id ),
		'alt'         => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
		'caption'     => wp_get_attachment_caption( $id ),
		'description' => get_post_field( 'post_content', $id ),
		'mime_type'   => get_post_mime_type( $id ),
		'type'        => 'image',
		'width'       => $meta['width'] ?? 0,
		'height'      => $meta['height'] ?? 0,
		'sizes'       => $sizes,
	);
}
