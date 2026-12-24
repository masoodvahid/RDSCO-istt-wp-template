<?php
/**
 * Template Name: ISTT - تمام‌عرض بدون عنوان
 * Template Post Type: page
 *
 * مناسب صفحه اصلی و صفحه‌هایی که عنوان H1 داخل محتوای خودشان است.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="content" class="istt-main istt-main--landing">
		<div class="istt-content"><?php the_content(); ?></div>
	</main>
	<?php
endwhile;

get_footer();
