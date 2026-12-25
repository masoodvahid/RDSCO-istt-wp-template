<?php
/**
 * تنظیمات قالب: مهاجرت از المنتور، لینک‌های هدر و اطلاعات تماس.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

/** تنظیمات متنی و لینک‌ها؛ مقدار خالی یعنی آن مورد نمایش داده نشود. */
function istt_options(): array {
	return array(
		'istt_desk_url'     => array( __( 'لینک «میز خدمت»', 'istt' ), 'url', home_url( '/میز-خدمت/' ) ),
		'istt_contacts_url' => array( __( 'لینک «ارتباط با شهرک»', 'istt' ), 'url', home_url( '/contacts/' ) ),
		'istt_contact_url'  => array( __( 'لینک «تماس با ما»', 'istt' ), 'url', home_url( '/تماس-با-ما/' ) ),
		'istt_login_url'    => array( __( 'لینک ورود کاربران', 'istt' ), 'url', '#login-popup' ),
		'istt_search_url'   => array( __( 'لینک صفحه جستجو (خالی: فرم جستجو داخل هدر باز می‌شود)', 'istt' ), 'url', home_url( '/search/' ) ),
		'istt_phone'        => array( __( 'تلفن', 'istt' ), 'text', '031-33865355' ),
		'istt_fax'          => array( __( 'فکس', 'istt' ), 'text', '' ),
		'istt_postbox'      => array( __( 'صندوق پستی', 'istt' ), 'text', '81748-44686' ),
		'istt_address'      => array( __( 'نشانی', 'istt' ), 'text', __( 'اصفهان، بلوار دانشگاه صنعتی اصفهان', 'istt' ) ),
		'istt_map_url'      => array( __( 'لینک نقشه', 'istt' ), 'url', 'https://nshn.ir/11_boYQUVxT_nT' ),
		'istt_telegram'     => array( __( 'تلگرام', 'istt' ), 'url', '' ),
		'istt_instagram'    => array( __( 'اینستاگرام', 'istt' ), 'url', '' ),
		'istt_eitaa'        => array( __( 'ایتا', 'istt' ), 'url', '' ),
		'istt_aparat'       => array( __( 'آپارات', 'istt' ), 'url', '' ),
	);
}

function istt_option( string $name ): string {
	return (string) get_theme_mod( $name, istt_options()[ $name ][2] ?? '' );
}

function istt_sanitize_checkbox( $value ): bool {
	return (bool) $value;
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $customize ) {
		$customize->add_panel(
			'istt',
			array(
				'title'    => __( 'تنظیمات قالب ISTT', 'istt' ),
				'priority' => 20,
			)
		);

		$customize->add_section(
			'istt_migration',
			array(
				'title'       => __( 'مهاجرت از المنتور', 'istt' ),
				'panel'       => 'istt',
				'description' => __( 'هر بخش را که تیک بزنید با قالب جدید نمایش داده می‌شود. برداشتن تیک، نمایش المنتوری را برمی‌گرداند. برگه‌ها این‌جا نیستند؛ قالب هر برگه از ویرایشگر خودش انتخاب می‌شود.', 'istt' ),
			)
		);
		$migration = array(
			'istt_native_posts'    => __( 'نوشته‌ها (اخبار، شرکت‌ها، خدمات و...)', 'istt' ),
			'istt_native_archives' => __( 'آرشیو دسته‌ها', 'istt' ),
			'istt_native_search'   => __( 'نتایج جستجو', 'istt' ),
			'istt_native_404'      => __( 'صفحه ۴۰۴', 'istt' ),
		);
		foreach ( $migration as $id => $label ) {
			$customize->add_setting(
				$id,
				array(
					'default'           => false,
					'sanitize_callback' => 'istt_sanitize_checkbox',
				)
			);
			$customize->add_control(
				$id,
				array(
					'label'   => $label,
					'section' => 'istt_migration',
					'type'    => 'checkbox',
				)
			);
		}

		$customize->add_section(
			'istt_info',
			array(
				'title'       => __( 'هدر، تماس و شبکه‌های اجتماعی', 'istt' ),
				'panel'       => 'istt',
				'description' => __( 'هر مورد خالی باشد در سایت نمایش داده نمی‌شود.', 'istt' ),
			)
		);
		foreach ( istt_options() as $id => list( $label, $type, $default ) ) {
			$customize->add_setting(
				$id,
				array(
					'default'           => $default,
					'sanitize_callback' => 'url' === $type ? 'esc_url_raw' : 'sanitize_text_field',
				)
			);
			$customize->add_control(
				$id,
				array(
					'label'   => $label,
					'section' => 'istt_info',
					'type'    => $type,
				)
			);
		}
	}
);
