<?php
/**
 * راه‌اندازی قالب ISTT.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

define( 'ISTT_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require get_theme_file_path( 'inc/setup.php' );
require get_theme_file_path( 'inc/context.php' );
require get_theme_file_path( 'inc/legacy.php' );
require get_theme_file_path( 'inc/assets.php' );
require get_theme_file_path( 'inc/settings.php' );
require get_theme_file_path( 'inc/settings-page.php' );
require get_theme_file_path( 'inc/fields.php' );
require get_theme_file_path( 'inc/fields-admin.php' );
require get_theme_file_path( 'inc/acf-compat.php' );
require get_theme_file_path( 'inc/editor.php' );
require get_theme_file_path( 'inc/helpers.php' );
require get_theme_file_path( 'inc/blocks.php' );
require get_theme_file_path( 'inc/updater.php' );
