<?php
/**
 * نسخه کوچک توابع ACF که کدهای فعلی سایت صدا می‌زنند. شرط بارگذاری در inc/acf-compat.php است.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

/** شناسه نوشته از ورودی ACF؛ صفر یعنی برگه تنظیمات و null یعنی چیزی که اینجا پشتیبانی نمی‌شود. */
function istt_acf_post_id( $post_id ): ?int {
	if ( in_array( $post_id, array( 'option', 'options' ), true ) ) {
		return 0;
	}
	if ( $post_id instanceof WP_Post ) {
		return $post_id->ID;
	}
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	return is_numeric( $post_id ) && $post_id > 0 ? (int) $post_id : null;
}

function get_field( $selector, $post_id = false, $format_value = true, $escape_html = false ) {
	$id    = istt_acf_post_id( $post_id );
	$field = istt_find_field( (string) $selector );
	if ( null === $id || ( $id && ! metadata_exists( 'post', $id, $field['name'] ?? (string) $selector ) ) ) {
		return null;
	}
	if ( ! $field ) {
		return istt_stored( (string) $selector, $id );
	}

	$value = istt_field_value( $field['name'], $field, $id );
	$value = $format_value ? istt_format_field( $field, $value ) : $value;

	return $escape_html && is_string( $value ) ? wp_kses_post( $value ) : $value;
}

function get_field_object( $selector, $post_id = false, $format_value = true, $load_value = true, $escape_html = false ) {
	$field = istt_find_field( (string) $selector );
	if ( ! $field ) {
		return false;
	}

	return array( 'value' => $load_value ? get_field( $selector, $post_id, $format_value, $escape_html ) : null ) + $field;
}

function acf_get_field_groups( $filter = array() ) {
	$groups = array();
	foreach ( istt_field_groups() as $key => $group ) {
		$groups[] = array(
			'ID'     => 0,
			'key'    => $key,
			'title'  => $group['title'],
			'active' => true,
		);
	}

	return $groups;
}

function acf_get_fields( $parent ) {
	$key    = is_array( $parent ) ? ( $parent['key'] ?? '' ) : $parent;
	$fields = array();
	foreach ( istt_field_groups()[ $key ]['fields'] ?? array() as $name => $field ) {
		$fields[] = array( 'name' => $name ) + $field;
	}

	return $fields;
}
