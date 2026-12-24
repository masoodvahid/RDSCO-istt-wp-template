<?php
/**
 * نمایش درخواست‌هایی که هنوز با المنتور مدیریت می‌شوند؛ معادل index.php در Hello Elementor.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

get_header();

$istt_location = is_singular() || is_404() ? 'single' : 'archive';

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( $istt_location ) ) :
	?>
	<main id="content" class="site-main">
		<?php if ( is_404() || ! have_posts() ) : ?>
			<div class="page-header"><h1 class="entry-title"><?php esc_html_e( 'صفحه پیدا نشد.', 'istt' ); ?></h1></div>
			<div class="page-content"><p><?php esc_html_e( 'چیزی در اینجا پیدا نشد.', 'istt' ); ?></p></div>
		<?php elseif ( is_singular() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				if ( apply_filters( 'hello_elementor_page_title', ! istt_hello_disabled( 'page_title' ) ) ) {
					the_title( '<div class="page-header"><h1 class="entry-title">', '</h1></div>' );
				}
				?>
				<div class="page-content"><?php the_content(); ?></div>
			<?php endwhile; ?>
		<?php else : ?>
			<div class="page-header"><h1 class="entry-title"><?php echo wp_kses_post( is_archive() ? get_the_archive_title() : get_bloginfo( 'name' ) ); ?></h1></div>
			<div class="page-content">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="post">
						<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_post_thumbnail( 'large' ); ?>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php endif; ?>
	</main>
	<?php
endif;

get_footer();
