<?php
/**
 * برگه با عنوان.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="content" class="istt-main">
		<header class="istt-page-header istt-container"><?php the_title( '<h1>', '</h1>' ); ?></header>
		<div class="istt-content"><?php the_content(); ?></div>
	</main>
	<?php
endwhile;

get_footer();
