<?php
/**
 * انتهای سند؛ فوتر جدید یا فوتر المنتور.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

if ( istt_is_native() ) {
	get_template_part( 'template-parts/site-footer' );
} elseif ( function_exists( 'elementor_theme_do_location' ) ) {
	elementor_theme_do_location( 'footer' );
}

wp_footer();
?>
</body>
</html>
