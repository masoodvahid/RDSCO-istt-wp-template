<?php
/**
 * خروجی بلوک آمار از فیلد istt_statistics.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_rows = array_filter(
	(array) istt_field( 'istt_statistics', 'option' ),
	fn( $row ) => is_array( $row ) && '' !== (string) ( $row['value'] ?? '' )
);

if ( ! $istt_rows ) {
	echo istt_block_empty( __( 'آماری در «تنظیمات سایت» ثبت نشده است.', 'istt' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
?>
<ul <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $istt_rows as $istt_row ) : ?>
		<li>
			<strong><?php echo esc_html( is_numeric( $istt_row['value'] ) ? istt_fa_digits( number_format( (float) $istt_row['value'], 0, '', '٬' ) ) : $istt_row['value'] ); ?></strong>
			<span class="wp-block-istt-stats__unit"><?php echo esc_html( $istt_row['unit'] ?? '' ); ?></span>
			<span class="wp-block-istt-stats__title"><?php echo esc_html( $istt_row['title'] ?? '' ); ?></span>
		</li>
	<?php endforeach; ?>
</ul>
