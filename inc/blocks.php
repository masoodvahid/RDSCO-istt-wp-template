<?php
/**
 * بلوک‌های پویای قالب. داده هر دو از برگه تنظیمات فعلی سایت (istt_settings) خوانده می‌شود
 * تا در دوره مهاجرت، صفحه‌های قدیمی و جدید یک منبع داشته باشند.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		wp_register_script(
			'istt-blocks-editor',
			get_theme_file_uri( 'assets/js/blocks-editor.js' ),
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-server-side-render', 'wp-components' ),
			ISTT_VERSION,
			true
		);
		wp_localize_script( 'istt-blocks-editor', 'isttBlocks', array( 'settingsUrl' => admin_url( 'admin.php?page=istt_settings' ) ) );

		register_block_type( get_theme_file_path( 'blocks/stats' ) );
		register_block_type( get_theme_file_path( 'blocks/slider' ) );

		// روتیتر خبر (فیلد istt_pretitle) برای پاراگراف‌های داخل Query Loop.
		register_block_bindings_source(
			'istt/pretitle',
			array(
				'label'              => __( 'روتیتر خبر', 'istt' ),
				'uses_context'       => array( 'postId' ),
				'get_value_callback' => fn( $args, $block ) => esc_html( (string) get_post_meta( (int) ( $block->context['postId'] ?? 0 ), 'istt_pretitle', true ) ),
			)
		);
	}
);

/** پیام خالی بودن فقط در پیش‌نمایش ویرایشگر دیده می‌شود، نه در سایت. */
function istt_block_empty( string $message ): string {
	return defined( 'REST_REQUEST' ) && REST_REQUEST ? '<p class="istt-block-empty">' . esc_html( $message ) . '</p>' : '';
}
