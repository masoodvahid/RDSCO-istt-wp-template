<?php
/**
 * فعال‌سازی گوتنبرگ فقط برای برگه‌های قالب جدید.
 *
 * افزونه Classic Editor روی سایت گوتنبرگ را برای همه بسته است. تنظیم آن دست نمی‌خورد؛
 * فقط محتوایی که قالب ISTT دارد با گوتنبرگ باز می‌شود و اخبار مثل قبل ویرایش می‌شوند.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'use_block_editor_for_post',
	function ( $use, $post ) {
		return $post instanceof WP_Post && '' !== istt_assigned_template( $post->ID ) ? true : $use;
	},
	1000,
	2
);

// «افزودن برگه» از همان ابتدا قالب جدید می‌گیرد، وگرنه قالب «همه برگه‌ها»ی المنتور آن را می‌پوشاند.
add_action(
	'wp_insert_post',
	function ( $post_id, $post, $update ) {
		if ( ! $update && 'page' === $post->post_type && 'auto-draft' === $post->post_status ) {
			update_post_meta( $post_id, '_wp_page_template', 'page-templates/istt-page.php' );
		}
	},
	10,
	3
);
