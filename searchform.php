<?php
/**
 * فرم جستجو.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_id = wp_unique_id( 'istt-search-' );
?>
<form role="search" method="get" class="istt-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $istt_id ); ?>"><?php esc_html_e( 'جستجو در سایت', 'istt' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $istt_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'جستجو در سایت', 'istt' ); ?>" required>
	<button type="submit"><?php esc_html_e( 'جستجو', 'istt' ); ?></button>
</form>
