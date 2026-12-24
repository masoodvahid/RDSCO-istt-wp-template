<?php
/**
 * آرشیو دسته‌ها و نتایج جستجو.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="istt-main istt-container">
	<header class="istt-page-header">
		<?php if ( is_search() ) : ?>
			<h1>
				<?php
				/* translators: %s: عبارت جستجو */
				echo esc_html( sprintf( __( 'نتایج جستجو برای «%s»', 'istt' ), get_search_query( false ) ) );
				?>
			</h1>
			<?php get_search_form(); ?>
		<?php elseif ( is_category() || is_tag() || is_tax() ) : ?>
			<h1><?php single_term_title(); ?></h1>
			<?php the_archive_description( '<div class="istt-page-header__intro">', '</div>' ); ?>
		<?php elseif ( is_archive() ) : ?>
			<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		<?php else : ?>
			<h1><?php esc_html_e( 'نوشته‌ها', 'istt' ); ?></h1>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="istt-post-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card' );
			}
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'قبلی', 'istt' ),
				'next_text' => __( 'بعدی', 'istt' ),
			)
		);
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'موردی پیدا نشد.', 'istt' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
