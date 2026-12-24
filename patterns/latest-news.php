<?php
/**
 * Title: تازه‌ترین اخبار
 * Slug: istt/latest-news
 * Categories: istt
 * Description: سه خبر آخر از دسته اخبار.
 */

defined( 'ABSPATH' ) || exit;

$istt_news = get_category_by_slug( 'news' );
$istt_tax  = $istt_news ? '"taxQuery":{"category":[' . (int) $istt_news->term_id . ']},' : '';
?>
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"className":"is-style-istt-section"} -->
<h2 class="wp-block-heading is-style-istt-section">تازه‌ترین اخبار</h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude",<?php echo $istt_tax; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<!-- wp:group {"className":"is-style-istt-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-istt-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","sizeSlug":"medium_large"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date {"textColor":"istt-muted","fontSize":"istt-sm"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/c/news/' ) ); ?>">همه اخبار</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
