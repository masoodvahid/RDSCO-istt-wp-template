<?php
/**
 * Title: صفحه اصلی کامل
 * Slug: istt/page-home
 * Categories: istt
 * Description: چیدمان صفحه اصلی سایت؛ با قالب «ISTT - تمام‌عرض بدون عنوان» استفاده شود. تصویرها بعد از درج انتخاب می‌شوند.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */

defined( 'ABSPATH' ) || exit;

$istt_news = get_category_by_slug( 'news' );
?>
<!-- wp:istt/slider {"pageTitle":true} /-->

<!-- wp:group {"metadata":{"name":"آمار"},"align":"full","className":"istt-home-stats","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull istt-home-stats"><!-- wp:image {"sizeSlug":"medium_large","linkDestination":"none"} -->
<figure class="wp-block-image size-medium_large"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:istt/stats {"className":"is-style-istt-orbit"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"حمایت و خدمات"},"align":"wide","className":"istt-home-services","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide istt-home-services"><!-- wp:paragraph {"className":"istt-eyebrow","fontSize":"istt-sm"} -->
<p class="istt-eyebrow has-istt-sm-font-size">Support and services</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"is-style-istt-section"} -->
<h2 class="wp-block-heading is-style-istt-section">حمایت و خدمات</h2>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"75%"} -->
<div class="wp-block-column" style="flex-basis:75%"><!-- wp:group {"className":"istt-service-cards","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"8rem"}} -->
<div class="wp-block-group istt-service-cards"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/c/services/' ) ); ?>"><img alt="خدمات عمومی"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/c/services/' ) ); ?>"><img alt="فنی و تخصصی"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/c/services/' ) ); ?>"><img alt="مالی و تسهیلات"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/c/services/' ) ); ?>"><img alt="حمایت های قانونی"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">خدمات پربازدید</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"istt-quick-links"} -->
<ul class="wp-block-list istt-quick-links"><!-- wp:list-item -->
<li>بازدید از شهرک</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>فن نانو</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>شعب</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>پرسش های متداول</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>پارک های علم و فناوری</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>مراکز تجاری و اقتصادی</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"شبکه‌ها و اخبار"},"align":"full","className":"istt-home-pattern","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull istt-home-pattern"><!-- wp:group {"metadata":{"name":"شبکه‌های تخصصی"},"className":"istt-home-networks","layout":{"type":"default"}} -->
<div class="wp-block-group istt-home-networks"><!-- wp:paragraph {"className":"istt-eyebrow","fontSize":"istt-sm"} -->
<p class="istt-eyebrow has-istt-sm-font-size">Introduction to Specialized Networks</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"is-style-istt-section"} -->
<h2 class="wp-block-heading is-style-istt-section">معرفی شبکه‌های تخصصی | محصولات</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"istt-networks","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group istt-networks"><!-- wp:group {"className":"istt-network","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"istt-network__copy","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network__copy"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">ساخت و تولید</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>راهکارهای ساخت و تولید با تمرکز بر کیفیت، سرعت و هماهنگی کامل میان طراحی، تامین و اجرای پروژه ارائه می‌شوند.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"istt-network","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"istt-network__copy","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network__copy"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">الکترونیک</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>طراحی و توسعه سامانه‌های الکترونیکی برای پروژه‌های صنعتی، از نمونه‌سازی اولیه تا تولید و کنترل کیفیت نهایی انجام می‌شود.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"istt-network","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"istt-network__copy","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network__copy"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">مخابرات</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>راهکارهای ارتباطی پایدار برای توسعه زیرساخت شبکه، انتقال داده و پشتیبانی از سامانه‌های مخابراتی طراحی و اجرا می‌شوند.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"istt-network","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"istt-network__copy","layout":{"type":"default"}} -->
<div class="wp-block-group istt-network__copy"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">ابزار دقیق</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>تجهیزات اندازه‌گیری و کنترل دقیق برای افزایش ایمنی، کاهش خطا و پایش بهتر فرایندهای صنعتی تامین و پیاده‌سازی می‌شوند.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"اخبار"},"className":"istt-home-news","layout":{"type":"default"}} -->
<div class="wp-block-group istt-home-news"><!-- wp:paragraph {"className":"istt-eyebrow","fontSize":"istt-sm"} -->
<p class="istt-eyebrow has-istt-sm-font-size">News and Multimedia</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"is-style-istt-section"} -->
<h2 class="wp-block-heading is-style-istt-section">اخبار و چند رسانه‌ای</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"istt-news-panel","layout":{"type":"default"}} -->
<div class="wp-block-group istt-news-panel"><!-- wp:query {"queryId":1,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"taxQuery":{"include":{"category":[<?php echo (int) ( $istt_news->term_id ?? 0 ); ?>]}}},"className":"istt-news-carousel"} -->
<div class="wp-block-query istt-news-carousel"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"large"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"istt/pretitle"}}},"className":"istt-pretitle"} -->
<p class="istt-pretitle"></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":45} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"textColor":"istt-muted","fontSize":"istt-sm"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"taxQuery":{"include":{"category":[<?php echo (int) ( $istt_news->term_id ?? 0 ); ?>]}}},"className":"istt-news-tiles"} -->
<div class="wp-block-query istt-news-tiles"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<!-- wp:post-featured-image {"aspectRatio":"16/10","sizeSlug":"medium_large"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"textColor":"istt-white","fontSize":"istt-sm"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
