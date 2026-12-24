<?php
/**
 * ابتدای سند؛ هدر جدید یا هدر المنتور.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'پرش به محتوا', 'istt' ); ?></a>

<?php
if ( istt_is_native() ) {
	get_template_part( 'template-parts/site-header' );
} elseif ( function_exists( 'elementor_theme_do_location' ) ) {
	elementor_theme_do_location( 'header' );
}
