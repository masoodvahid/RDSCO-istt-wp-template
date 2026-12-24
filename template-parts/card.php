<?php
/**
 * کارت نوشته در آرشیو و جستجو.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;
?>
<article <?php post_class( 'istt-post-card' ); ?>>
	<a class="istt-post-card__link" href="<?php the_permalink(); ?>">
		<div class="istt-post-card__media<?php echo has_post_thumbnail() ? '' : ' is-empty'; ?>">
			<?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?>
		</div>
		<div class="istt-post-card__body">
			<h2 class="istt-post-card__title"><?php the_title(); ?></h2>
			<?php if ( has_excerpt() ) : ?>
				<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_post_time( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</div>
	</a>
</article>
