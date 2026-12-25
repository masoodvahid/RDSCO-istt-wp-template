<?php
/**
 * تنظیمات قالب: تعریف فیلدها و خواندن مقدارها. صفحه مدیریت آن در inc/settings-page.php است.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

const ISTT_SETTINGS = 'istt_theme_settings';

/**
 * همه فیلدها به شکل تب => گروه => فیلد.
 *
 * نوع فیلد: text، url، bool، image (شناسه پیوست) و menu (شناسه فهرست).
 * فیلدی که toggle دارد یک تنظیم «نمایش» هم با نام {شناسه}_show می‌سازد که پیش‌فرض آن روشن است.
 */
function istt_settings_tabs(): array {
	return array(
		'header'    => array(
			'title'  => __( 'هدر', 'istt' ),
			'groups' => array(
				__( 'لوگو و منو', 'istt' )      => array(
					'istt_logo'        => array(
						'label'    => __( 'لوگو', 'istt' ),
						'type'     => 'image',
						'fallback' => 'logo',
						'help'     => __( 'اگر انتخاب نشود، لوگوی اصلی سایت نمایش داده می‌شود.', 'istt' ),
					),
					'istt_header_menu' => array(
						'label'    => __( 'منوی اصلی', 'istt' ),
						'type'     => 'menu',
						'location' => 'menu-1',
					),
				),
				__( 'تاریخ و ساعت', 'istt' )    => array(
					'istt_clock' => array(
						'label'   => __( 'تاریخ و ساعت', 'istt' ),
						'type'    => 'bool',
						'default' => '1',
					),
				),
				__( 'آیکون‌ها', 'istt' )         => array(
					'istt_contacts_url' => array(
						'label'   => __( 'تلفن (ارتباط با شهرک)', 'istt' ),
						'type'    => 'url',
						'default' => '/contacts/',
						'toggle'  => true,
					),
					'istt_contact_url'  => array(
						'label'   => __( 'نامه (تماس با ما)', 'istt' ),
						'type'    => 'url',
						'default' => '/تماس-با-ما/',
						'toggle'  => true,
					),
					'istt_login_url'    => array(
						'label'   => __( 'کاربر (ورود)', 'istt' ),
						'type'    => 'url',
						'default' => '#login-popup',
						'toggle'  => true,
					),
					'istt_search_url'   => array(
						'label'   => __( 'ذره‌بین (جستجو)', 'istt' ),
						'type'    => 'url',
						'default' => '/search/',
						'toggle'  => true,
						'help'    => __( 'اگر لینک خالی باشد، فرم جستجو داخل هدر باز می‌شود.', 'istt' ),
					),
				),
				__( 'دکمه رنگی', 'istt' )       => array(
					'istt_desk_url'   => array(
						'label'   => __( 'لینک دکمه', 'istt' ),
						'type'    => 'url',
						'default' => '/میز-خدمت/',
						'toggle'  => true,
					),
					'istt_desk_label' => array(
						'label'   => __( 'متن دکمه', 'istt' ),
						'type'    => 'text',
						'default' => __( 'میز خدمت', 'istt' ),
					),
				),
			),
		),
		'footer'    => array(
			'title'  => __( 'فوتر', 'istt' ),
			'groups' => array(
				__( 'تصویر بالای فوتر', 'istt' )       => array(
					'istt_skyline' => array(
						'label'    => __( 'طرح شهر', 'istt' ),
						'type'     => 'image',
						'fallback' => '2026/07/Asset-21@150x-1536x242.png',
						'toggle'   => true,
						'help'     => __( 'در عرض صفحه تکرار می‌شود. بهترین اندازه: ۲۲۰۰ در ۳۴۶ پیکسل با پس‌زمینه شفاف.', 'istt' ),
					),
				),
				__( 'ستون اول: منو', 'istt' )          => array(
					'istt_footer_menu_title' => array(
						'label'   => __( 'عنوان', 'istt' ),
						'type'    => 'text',
						'default' => __( 'دسترسی‌های ویژه', 'istt' ),
					),
					'istt_footer_menu'       => array(
						'label'    => __( 'منو', 'istt' ),
						'type'     => 'menu',
						'location' => 'menu-2',
					),
				),
				__( 'ستون دوم: راه‌های ارتباطی', 'istt' ) => array(
					'istt_contact_title' => array(
						'label'   => __( 'عنوان', 'istt' ),
						'type'    => 'text',
						'default' => __( 'راه‌های ارتباطی', 'istt' ),
					),
					'istt_phone'         => array(
						'label'   => __( 'تلفن', 'istt' ),
						'type'    => 'text',
						'default' => '031-33865355',
					),
					'istt_fax'           => array(
						'label'   => __( 'فکس', 'istt' ),
						'type'    => 'text',
						'default' => '031-33865355',
					),
					'istt_postbox'       => array(
						'label'   => __( 'صندوق پستی', 'istt' ),
						'type'    => 'text',
						'default' => '81748-44686',
					),
					'istt_address'       => array(
						'label'   => __( 'نشانی', 'istt' ),
						'type'    => 'text',
						'default' => __( 'اصفهان بلوار دانشگاه صنعتی اصفهان', 'istt' ),
						'help'    => __( 'هر مورد خالی باشد نمایش داده نمی‌شود.', 'istt' ),
					),
					'istt_visits'        => array(
						'label'   => __( 'آمار بازدید سایت', 'istt' ),
						'type'    => 'bool',
						'default' => '1',
						'help'    => __( 'عددها از افزونه WP Statistics خوانده می‌شوند.', 'istt' ),
					),
				),
				__( 'ستون سوم: نقشه', 'istt' )         => array(
					'istt_map_image' => array(
						'label'    => __( 'تصویر نقشه', 'istt' ),
						'type'     => 'image',
						'fallback' => '2026/07/نقشه-شهرک-نشان-768x572.png',
						'toggle'   => true,
					),
					'istt_map_url'   => array(
						'label'   => __( 'لینک نقشه', 'istt' ),
						'type'    => 'url',
						'default' => 'https://nshn.ir/11_boYQUVxT_nT',
					),
				),
				__( 'نوار پایین', 'istt' )              => array(
					'istt_copyright' => array(
						'label'   => __( 'متن حقوق سایت', 'istt' ),
						'type'    => 'text',
						'default' => __( 'کلیه حقوق وب سایت و محتوای آن متعلق به شهرک علمی و تحقیقاتی اصفهان است', 'istt' ),
					),
					'istt_eitaa'     => array(
						'label'  => __( 'ایتا', 'istt' ),
						'type'   => 'url',
						'toggle' => true,
					),
					'istt_telegram'  => array(
						'label'  => __( 'تلگرام', 'istt' ),
						'type'   => 'url',
						'toggle' => true,
					),
					'istt_instagram' => array(
						'label'  => __( 'اینستاگرام', 'istt' ),
						'type'   => 'url',
						'toggle' => true,
					),
					'istt_aparat'    => array(
						'label'  => __( 'آپارات', 'istt' ),
						'type'   => 'url',
						'toggle' => true,
						'help'   => __( 'تا وقتی لینک یک شبکه خالی است، آیکون آن مثل فوتر فعلی بدون لینک نمایش داده می‌شود.', 'istt' ),
					),
				),
			),
		),
		'migration' => array(
			'title'  => __( 'انتقال از المنتور', 'istt' ),
			'help'   => __( 'هر بخش را که روشن کنید، بلافاصله برای همه بازدیدکننده‌ها با قالب جدید نمایش داده می‌شود. با خاموش کردن، نمایش المنتوری برمی‌گردد. برگه‌ها این‌جا نیستند؛ قالب هر برگه از ویرایشگر خودش انتخاب می‌شود.', 'istt' ),
			'groups' => array(
				__( 'بخش‌هایی که با قالب جدید نمایش داده شوند', 'istt' ) => array(
					'istt_native_posts'    => array(
						'label' => __( 'نوشته‌ها (اخبار، شرکت‌ها، خدمات و...)', 'istt' ),
						'type'  => 'bool',
					),
					'istt_native_archives' => array(
						'label' => __( 'آرشیو دسته‌ها', 'istt' ),
						'type'  => 'bool',
					),
					'istt_native_search'   => array(
						'label' => __( 'نتایج جستجو', 'istt' ),
						'type'  => 'bool',
					),
					'istt_native_404'      => array(
						'label' => __( 'صفحه ۴۰۴', 'istt' ),
						'type'  => 'bool',
					),
				),
			),
		),
	);
}

/** فهرست تخت فیلدها، همراه با تنظیم‌های «نمایش». */
function istt_settings_fields(): array {
	static $fields = null;

	if ( null === $fields ) {
		$fields = array();
		foreach ( istt_settings_tabs() as $tab ) {
			foreach ( array_merge( ...array_values( $tab['groups'] ) ) as $id => $field ) {
				$fields[ $id ] = $field;
				if ( ! empty( $field['toggle'] ) ) {
					$fields[ $id . '_show' ] = array(
						'type'    => 'bool',
						'default' => '1',
					);
				}
			}
		}
	}

	return $fields;
}

/**
 * مقدار یک تنظیم. اگر هنوز ذخیره نشده باشد، مقداری که نسخه‌های قبلی قالب در «سفارشی‌سازی»
 * ذخیره کرده‌اند و بعد از آن پیش‌فرض برمی‌گردد.
 */
function istt_option( string $id ): string {
	$saved = get_option( ISTT_SETTINGS );

	if ( is_array( $saved ) && isset( $saved[ $id ] ) ) {
		return (string) $saved[ $id ];
	}

	return (string) get_theme_mod( $id, istt_settings_fields()[ $id ]['default'] ?? '' );
}

/** آیا موردی که کلید «نمایش» دارد روشن است. */
function istt_shown( string $id ): bool {
	return (bool) istt_option( $id . '_show' );
}

/** لینک یک تنظیم؛ نشانی‌هایی که با / شروع می‌شوند نسبت به همین سایت‌اند. */
function istt_option_url( string $id ): string {
	$url = istt_option( $id );

	return preg_match( '#^/(?!/)#', $url ) ? home_url( $url ) : $url;
}

/** نشانی تصویر یک تنظیم؛ اگر انتخاب نشده باشد، فایل پیش‌فرض در رسانه‌های سایت. */
function istt_option_image( string $id, string $size = 'full' ): string {
	$url = wp_get_attachment_image_url( (int) istt_option( $id ), $size );
	if ( $url ) {
		return $url;
	}

	$file = istt_settings_fields()[ $id ]['fallback'] ?? '';
	if ( 'logo' === $file ) {
		$url = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), $size );

		return $url ? $url : get_theme_file_uri( 'assets/images/logo.svg' );
	}

	$uploads = wp_get_upload_dir();

	return $file && is_readable( $uploads['basedir'] . '/' . $file ) ? $uploads['baseurl'] . '/' . $file : '';
}

/**
 * فقط نقش «مدیر کل» به تنظیمات قالب دسترسی دارد؛ نقش دیگری که manage_options گرفته باشد هم نه.
 */
add_filter(
	'map_meta_cap',
	function ( $caps, $cap, $user_id ) {
		if ( 'istt_manage_theme' !== $cap ) {
			return $caps;
		}
		$user    = get_userdata( $user_id );
		$allowed = $user && ( in_array( 'administrator', $user->roles, true ) || ( is_multisite() && is_super_admin( $user_id ) ) );

		return array( $allowed ? 'manage_options' : 'do_not_allow' );
	},
	10,
	3
);
