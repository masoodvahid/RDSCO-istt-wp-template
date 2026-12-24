<?php
/**
 * صفحه ۴۰۴.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="istt-main istt-container istt-404">
	<h1><?php esc_html_e( 'صفحه پیدا نشد', 'istt' ); ?></h1>
	<p><?php esc_html_e( 'ممکن است نشانی تغییر کرده یا صفحه حذف شده باشد. از جستجو کمک بگیرید.', 'istt' ); ?></p>
	<?php get_search_form(); ?>
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به صفحه اصلی', 'istt' ); ?></a></p>
</main>
<?php
get_footer();
