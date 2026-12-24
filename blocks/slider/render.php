<?php
/**
 * خروجی بلوک اسلایدر از فیلد istt_slider.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

$istt_slides = array();
foreach ( (array) istt_field( 'istt_slider', 'option' ) as $istt_row ) {
	if ( ! is_array( $istt_row ) ) {
		continue;
	}
	$istt_status = $istt_row['slider_status'] ?? '';
	$istt_status = is_array( $istt_status ) ? ( $istt_status['value'] ?? '' ) : $istt_status;
	$istt_image  = istt_attachment_id( $istt_row['slider_image'] ?? 0 );

	if ( $istt_image && ! in_array( strtolower( trim( (string) $istt_status ) ), array( '0', 'غیرفعال', 'غیر فعال', 'inactive', 'deactive', 'disabled', 'disable', 'false', 'off', 'no' ), true ) ) {
		$istt_slides[] = array( 'image' => $istt_image ) + $istt_row;
	}
}

if ( ! $istt_slides ) {
	echo istt_block_empty( __( 'اسلاید فعالی در «تنظیمات سایت» ثبت نشده است.', 'istt' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$istt_many = count( $istt_slides ) > 1;
?>
<section <?php echo get_block_wrapper_attributes( array( 'aria-roledescription' => 'carousel', 'aria-label' => __( 'اسلایدر', 'istt' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="wp-block-istt-slider__track"<?php echo $istt_many ? ' tabindex="0"' : ''; ?>>
		<?php
		foreach ( $istt_slides as $istt_index => $istt_slide ) :
			$istt_tag    = empty( $istt_slide['slider_link'] ) ? 'div' : 'a';
			$istt_mobile = istt_attachment_id( $istt_slide['slider_image_mobile'] ?? 0 );
			$istt_srcset = $istt_mobile ? wp_get_attachment_image_url( $istt_mobile, 'large' ) : '';
			?>
			<<?php echo esc_attr( $istt_tag ); ?> class="wp-block-istt-slider__slide"<?php echo 'a' === $istt_tag ? ' href="' . esc_url( $istt_slide['slider_link'] ) . '"' : ''; ?>>
				<picture>
					<?php if ( $istt_srcset ) : ?>
						<source media="(max-width: 600px)" srcset="<?php echo esc_url( $istt_srcset ); ?>">
					<?php endif; ?>
					<?php
					echo wp_get_attachment_image(
						$istt_slide['image'],
						'full',
						false,
						array(
							'loading'       => $istt_index ? 'lazy' : 'eager',
							'fetchpriority' => $istt_index ? 'auto' : 'high',
							'sizes'         => '(max-width: 1240px) 100vw, 1200px',
						)
					);
					?>
				</picture>
				<?php if ( ! empty( $istt_slide['slider_title'] ) || ! empty( $istt_slide['slider_subtitle'] ) ) : ?>
					<span class="wp-block-istt-slider__text">
						<?php if ( ! empty( $istt_slide['slider_subtitle'] ) ) : ?>
							<span class="wp-block-istt-slider__subtitle"><?php echo esc_html( $istt_slide['slider_subtitle'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $istt_slide['slider_title'] ) ) : ?>
							<strong><?php echo esc_html( $istt_slide['slider_title'] ); ?></strong>
						<?php endif; ?>
					</span>
				<?php endif; ?>
			</<?php echo esc_attr( $istt_tag ); ?>>
		<?php endforeach; ?>
	</div>
	<?php if ( $istt_many ) : ?>
		<div class="wp-block-istt-slider__nav" hidden>
			<button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'اسلاید قبلی', 'istt' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
			<button type="button" data-step="1" aria-label="<?php esc_attr_e( 'اسلاید بعدی', 'istt' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
		</div>
	<?php endif; ?>
</section>
