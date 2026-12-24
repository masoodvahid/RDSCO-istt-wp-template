<?php
/**
 * نوشته، همراه فیلدهای ACF موجود (روتیتر، زیرتیتر، تصویر هدر، گالری و پیوست‌ها).
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$istt_pretitle = istt_field( 'istt_pretitle' );
	$istt_subtitle = istt_field( 'istt_subtitle' );
	$istt_header   = istt_attachment_id( istt_field( 'istt_header_image' ) );
	$istt_image    = $istt_header ? $istt_header : (int) get_post_thumbnail_id();
	$istt_gallery  = array_filter( array_map( 'istt_attachment_id', (array) istt_field( 'istt_gallery' ) ) );
	$istt_files    = array_filter( (array) istt_field( 'istt_attachments' ), 'is_array' );
	?>
	<main id="content" class="istt-main">
		<article <?php post_class(); ?>>
			<header class="istt-page-header istt-container istt-container--narrow">
				<?php if ( $istt_pretitle ) : ?>
					<p class="istt-pretitle"><?php echo esc_html( $istt_pretitle ); ?></p>
				<?php endif; ?>
				<?php the_title( '<h1>', '</h1>' ); ?>
				<?php if ( $istt_subtitle ) : ?>
					<p class="istt-page-header__intro"><?php echo esc_html( $istt_subtitle ); ?></p>
				<?php endif; ?>
				<p class="istt-meta">
					<time datetime="<?php echo esc_attr( get_post_time( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<?php the_category( '، ' ); ?>
				</p>
			</header>

			<?php if ( $istt_image ) : ?>
				<figure class="istt-featured istt-container istt-container--narrow"><?php echo wp_get_attachment_image( $istt_image, 'large', false, array( 'loading' => 'eager' ) ); ?></figure>
			<?php endif; ?>

			<div class="istt-content"><?php the_content(); ?></div>

			<?php if ( $istt_gallery ) : ?>
				<section class="istt-container istt-container--narrow" aria-label="<?php esc_attr_e( 'گالری تصاویر', 'istt' ); ?>">
					<ul class="istt-gallery">
						<?php foreach ( $istt_gallery as $istt_id ) : ?>
							<li><a href="<?php echo esc_url( (string) wp_get_attachment_image_url( $istt_id, 'full' ) ); ?>"><?php echo wp_get_attachment_image( $istt_id, 'medium_large' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php if ( $istt_files ) : ?>
				<section class="istt-container istt-container--narrow">
					<h2><?php esc_html_e( 'پیوست‌ها', 'istt' ); ?></h2>
					<ul class="istt-files">
						<?php
						foreach ( $istt_files as $istt_row ) :
							$istt_file = $istt_row['istt_attachment_file'] ?? '';
							$istt_url  = is_string( $istt_file ) && ! is_numeric( $istt_file ) ? $istt_file : (string) wp_get_attachment_url( istt_attachment_id( $istt_file ) );
							if ( ! $istt_url ) {
								continue;
							}
							$istt_title = ! empty( $istt_row['istt_attachment_title'] ) ? $istt_row['istt_attachment_title'] : wp_basename( $istt_url );
							?>
							<li><a href="<?php echo esc_url( $istt_url ); ?>"><?php echo istt_icon( 'file' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $istt_title ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		</article>
	</main>
	<?php
endwhile;

get_footer();
