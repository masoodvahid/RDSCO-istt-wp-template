<?php
/**
 * فیلدهای محتوا: تعریف، خواندن و ذخیره.
 *
 * قالب ذخیره عمداً همان قالب ACF است تا داده‌های موجود بدون انتقال خوانده شوند و با روشن شدن
 * دوباره ACF هم چیزی از دست نرود:
 * - مقدار ساده در {نام} و کلید فیلد ACF در _{نام}
 * - تصویر و فایل: شناسه پیوست؛ گالری: آرایه شناسه‌ها
 * - Repeater: تعداد ردیف در {نام} و هر زیرفیلد در {نام}_{ردیف}_{زیرفیلد}
 * - برگه تنظیمات: همین نام‌ها در جدول options با پیشوند options_
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

/**
 * گروه‌های فیلد سایت؛ همان گروه‌ها، نام‌ها و کلیدهایی که در ACF تعریف شده بودند.
 *
 * - post_types: گروه روی کدام نوع نوشته دیده شود؛ گروه بدون آن در برگه تنظیمات سایت است.
 * - categories: نامک دسته‌هایی که گروه فقط با انتخاب آن‌ها دیده می‌شود.
 * - key فیلد: شناسه همان فیلد در ACF. در داده‌ها، قالب‌های المنتور و فیلتر آرشیو استفاده شده و نباید عوض شود.
 *
 * @return array<string, array<string, mixed>>
 */
function istt_field_groups(): array {
	static $groups = null;
	if ( null !== $groups ) {
		return $groups;
	}

	$groups = array(
		'group_6a620e5371047' => array(
			'title'      => __( 'آیتم‌های اخبار و اطلاعیه', 'istt' ),
			'post_types' => array( 'post' ),
			'categories' => array( 'news', 'notifs', 'اطلاعیه-ها' ),
			'fields'     => array(
				'istt_pretitle' => istt_field( 'field_6a620e53d2179', 'text', __( 'رو تیتر', 'istt' ) ),
				'istt_subtitle' => istt_field( 'field_6a620e75d217a', 'text', __( 'زیر تیتر', 'istt' ) ),
			),
		),
		'group_6a622c06d60cc' => array(
			'title'      => __( 'آیتم‌های اضافه نوشتار', 'istt' ),
			'post_types' => array( 'post', 'page' ),
			'fields'     => array(
				'istt_header_image' => istt_field( 'field_6aa6a3b58207e', 'image', __( 'تصویر سربرگ', 'istt' ), array( 'return' => 'array' ) ),
				'istt_gallery'      => istt_field( 'field_6a622c07eb237', 'gallery', __( 'گالری تصاویر', 'istt' ) ),
				'istt_attachments'  => istt_field(
					'field_6a622c27eb238',
					'repeater',
					__( 'فایل‌های ضمیمه', 'istt' ),
					array(
						'button' => __( 'افزودن فایل', 'istt' ),
						'fields' => array(
							'istt_attachment_title' => istt_field( 'field_6a622c41eb239', 'text', __( 'عنوان فایل', 'istt' ), array( 'default' => 'دانلود ضمیمه' ) ),
							'istt_attachment_file'  => istt_field( 'field_6a622c5ceb23a', 'file', __( 'فایل ضمیمه', 'istt' ) ),
						),
					)
				),
				'page_sidebar_code' => istt_field( 'field_6aa6c786be694', 'textarea', __( 'بلوک ستون کناری', 'istt' ), array( 'rows' => 8, 'ltr' => true ) ),
			),
		),
		'group_6a9a9c689871c' => array(
			'title'      => __( 'آیتم‌های دفتر تلفن', 'istt' ),
			'post_types' => array( 'post' ),
			'categories' => array( 'contacts' ),
			// بخش‌هایی از ویرایشگر کلاسیک که برای مخاطب لازم نیست.
			'simplify'   => true,
			'note'       => array(
				__( 'نام و نام خانوادگی در عنوان', 'istt' ),
				__( 'سِمَت یا پست سازمانی در چکیده', 'istt' ),
				__( 'تصویر فرد در تصویر شاخص', 'istt' ),
				__( 'در صورت ثبت توضیحات در بخش متن، این توضیحات در صفحه مخصوص به کاربر نمایش داده می‌شود', 'istt' ),
			),
			'fields'     => array(
				'istt_contact_zone'           => istt_field(
					'field_6a9a9c689add9',
					'select',
					__( 'حوزه', 'istt' ),
					array(
						'choices' => istt_field_choices(
							'حوزه ریاست',
							'معاونت مالی، اداری و مدیریت منابع',
							'معاونت اقتصادی و سرمایه‌گذاری',
							'معاونت پشتیبانی فناوری',
							'معاونت توسعه فناوری',
							'سایر'
						),
					)
				),
				'istt_contacts_unit'          => istt_field(
					'field_6a9a9c689ae46',
					'select',
					__( 'واحد سازمانی', 'istt' ),
					array(
						'choices' => istt_field_choices(
							'مدیریت امور اداری',
							'اداره امور عمومی',
							'امور حقوقی و قراردادها',
							'انعقاد و نظارت بر قراردادهای اراضی',
							'دفتر تهران',
							'دفتر معاونت اداری، مالی و مدیریت منابع',
							'گروه فناوری اطلاعات و ارتباطات',
							'مدیریت امور مالی',
							'مدیریت دفتر فنی و نظارت بر طرح‌های عمرانی',
							'سایر'
						),
					)
				),
				'istt_contact_email'          => istt_field( 'field_6a9a9c689ae7d', 'email', __( 'رایانامه', 'istt' ) ),
				'istt_contact_external_phone' => istt_field( 'field_6a9a9c689aeb3', 'number', __( 'شماره تماس مستقیم', 'istt' ), array( 'placeholder' => '310000000' ) ),
				'istt_contact_internal_phone' => istt_field( 'field_6a9a9c689aee9', 'number', __( 'شماره داخلی', 'istt' ) ),
			),
		),
		'group_6aacda6acdc37' => array(
			'title'      => __( 'آیتم‌های شرکت‌ها', 'istt' ),
			'post_types' => array( 'post' ),
			'categories' => array( 'companies' ),
			'fields'     => array(
				'istt_co_english_title' => istt_field( 'field_6aacdbe3e96c0', 'text', __( 'عنوان انگلیسی', 'istt' ) ),
				'istt_co_id'            => istt_field( 'field_6aacda6b36b53', 'text', __( 'شناسه ملی', 'istt' ) ),
				'istt_co_website'       => istt_field( 'field_6aacdaa136b54', 'url', __( 'وب سایت', 'istt' ) ),
				'istt_co_email'         => istt_field( 'field_6aacdac536b55', 'email', __( 'ایمیل', 'istt' ) ),
				'istt_co_phone'         => istt_field( 'field_6aacdad636b56', 'text', __( 'شماره تماس', 'istt' ) ),
				'istt_co_address'       => istt_field( 'field_6aacdae536b57', 'text', __( 'آدرس', 'istt' ) ),
				'istt_co_category'      => istt_field( 'field_6aacdafa36b58', 'text', __( 'حوزه فعالیت', 'istt' ) ),
				'istt_co_innotech'      => istt_field( 'field_6aacdb3c36b59', 'url', __( 'محصولات و خدمات', 'istt' ) ),
				'istt_co_certificate'   => istt_field( 'field_6aacdb4b36b5a', 'textarea', __( 'مجوز فناوری', 'istt' ) ),
			),
		),
		'group_6ab18aeae6999' => array(
			'title'      => __( 'کارگزاران و سرمایه‌گذاران', 'istt' ),
			'post_types' => array( 'post' ),
			'categories' => array( 'brokers' ),
			'fields'     => array(
				'istt_broker_ceo'        => istt_field( 'field_6ab18aec5ce3a', 'text', __( 'مدیرعامل', 'istt' ) ),
				'istt_broker_address'    => istt_field( 'field_6ab18b1a5ce3b', 'text', __( 'آدرس', 'istt' ) ),
				'istt_broker_times'      => istt_field( 'field_6ab18b325ce3c', 'text', __( 'ساعات کار', 'istt' ) ),
				'istt_broker_phone'      => istt_field( 'field_6ab18b605ce3d', 'text', __( 'شماره تلفن', 'istt' ) ),
				'istt_broker_site'       => istt_field( 'field_6ab18b715ce3e', 'url', __( 'سایت', 'istt' ) ),
				'istt_broker_namayande'  => istt_field( 'field_6ab18b935ce3f', 'text', __( 'نماینده', 'istt' ) ),
			),
		),
		'group_6a6200b9d16d6' => array(
			'title'  => __( 'اسلایدر', 'istt' ),
			'fields' => array(
				'istt_slider' => istt_field(
					'field_6a6200ba7f26c',
					'repeater',
					__( 'تنظیمات اسلاید', 'istt' ),
					array(
						'button' => __( 'افزودن اسلاید', 'istt' ),
						'max'    => 6,
						'fields' => array(
							'slider_image'        => istt_field( 'field_6a6200e57f26d', 'image', __( 'تصویر (مناسب PC)', 'istt' ) ),
							'slider_image_mobile' => istt_field( 'field_6a62016b7f271', 'image', __( 'تصویر (مناسب موبایل)', 'istt' ) ),
							'slider_title'        => istt_field( 'field_6a62012e7f26e', 'text', __( 'عنوان', 'istt' ) ),
							'slider_subtitle'     => istt_field( 'field_6a62013c7f26f', 'text', __( 'زیر متن عنوان', 'istt' ) ),
							'slider_link'         => istt_field( 'field_6a6201497f270', 'url', __( 'لینک اسلایدر', 'istt' ) ),
							'slider_status'       => istt_field(
								'field_6a620286b8e38',
								'radio',
								__( 'وضعیت', 'istt' ),
								array(
									'choices' => istt_field_choices( 'فعال', 'غیرفعال' ),
									'default' => 'فعال',
								)
							),
						),
					)
				),
			),
		),
		'group_6a5a177eefd05' => array(
			'title'  => __( 'آمار عملکرد شهرک', 'istt' ),
			'fields' => array(
				'istt_statistics' => istt_field(
					'field_6a5a17a7ced56',
					'repeater',
					__( 'آمار', 'istt' ),
					array(
						'button' => __( 'افزودن', 'istt' ),
						'fields' => array(
							'title' => istt_field( 'field_6a5a17e2ced57', 'text', __( 'عنوان', 'istt' ) ),
							'value' => istt_field( 'field_6a5a1803ced58', 'number', __( 'مقدار', 'istt' ) ),
							'unit'  => istt_field( 'field_6a5a19191bcdd', 'text', __( 'واحد', 'istt' ) ),
						),
					)
				),
			),
		),
	);

	return $groups;
}

function istt_field( string $key, string $type, string $label, array $extra = array() ): array {
	return array(
		'key'   => $key,
		'type'  => $type,
		'label' => $label,
	) + $extra;
}

/** گزینه‌هایی که مقدار ذخیره‌شده و برچسبشان یکی است. */
function istt_field_choices( string ...$choices ): array {
	return array_combine( $choices, $choices );
}

/** گروه‌های یک نوع نوشته؛ بدون نوع نوشته، گروه‌های برگه تنظیمات سایت. */
function istt_field_groups_for( string $post_type = '' ): array {
	return array_filter(
		istt_field_groups(),
		fn( $group ) => $post_type ? in_array( $post_type, $group['post_types'] ?? array(), true ) : empty( $group['post_types'] )
	);
}

/** همه فیلدهای این گروه‌ها با کلیدِ نام. */
function istt_group_fields( array $groups ): array {
	return array_merge( ...array_values( array_column( $groups, 'fields' ) ) );
}

/**
 * مقدار خام یک فیلد. شناسه صفر یعنی برگه تنظیمات سایت. مقدار پیش‌فرض مثل ACF فقط وقتی برمی‌گردد
 * که فیلد هرگز ذخیره نشده باشد، نه وقتی خالی ذخیره شده است.
 *
 * @return mixed
 */
function istt_stored( string $name, int $post_id, string $default = '' ) {
	if ( ! $post_id ) {
		return get_option( 'options_' . $name, $default );
	}

	return '' === $default || metadata_exists( 'post', $post_id, $name ) ? get_post_meta( $post_id, $name, true ) : $default;
}

/** ذخیره مقدار خام و کلید ACF آن. مقدار null هر دو را پاک می‌کند. */
function istt_store( string $name, $value, int $post_id, string $key = '' ): void {
	$pairs = array( $post_id ? $name : 'options_' . $name => $value );
	if ( $key || null === $value ) {
		$pairs[ $post_id ? '_' . $name : '_options_' . $name ] = null === $value ? null : $key;
	}

	foreach ( $pairs as $row => $data ) {
		if ( $post_id ) {
			null === $data ? delete_post_meta( $post_id, $row ) : update_post_meta( $post_id, $row, wp_slash( $data ) );
		} else {
			null === $data ? delete_option( $row ) : update_option( $row, $data, false );
		}
	}
}

/**
 * مقدار یک فیلد؛ Repeater به شکل آرایه‌ای از ردیف‌ها.
 *
 * @return mixed
 */
function istt_field_value( string $name, array $field, int $post_id ) {
	$value = istt_stored( $name, $post_id, $field['default'] ?? '' );

	if ( 'repeater' !== $field['type'] ) {
		return $value;
	}

	$rows = array();
	for ( $i = 0; $i < (int) $value; $i++ ) {
		foreach ( $field['fields'] as $sub => $sub_field ) {
			$rows[ $i ][ $sub ] = istt_field_value( "{$name}_{$i}_{$sub}", $sub_field, $post_id );
		}
	}

	return $rows;
}

/** پاک‌سازی و ذخیره مقداری که از فرم آمده است. */
function istt_save_field( string $name, array $field, $value, int $post_id ): void {
	$key = $field['key'];

	if ( 'repeater' === $field['type'] ) {
		$old  = (int) istt_stored( $name, $post_id );
		$rows = is_array( $value ) ? array_values( array_filter( $value, 'is_array' ) ) : array();
		$rows = array_slice( $rows, 0, max( $old, $field['max'] ?? PHP_INT_MAX ) );

		foreach ( $rows as $i => $row ) {
			foreach ( $field['fields'] as $sub => $sub_field ) {
				istt_save_field( "{$name}_{$i}_{$sub}", $sub_field, $row[ $sub ] ?? '', $post_id );
			}
		}
		for ( $i = count( $rows ); $i < $old; $i++ ) {
			foreach ( $field['fields'] as $sub => $sub_field ) {
				istt_store( "{$name}_{$i}_{$sub}", null, $post_id );
			}
		}
		istt_store( $name, $rows ? (string) count( $rows ) : '', $post_id, $key );
		return;
	}

	if ( 'gallery' === $field['type'] ) {
		$ids = array_filter( array_map( 'absint', (array) $value ) );
		istt_store( $name, $ids ? array_map( 'strval', array_values( $ids ) ) : '', $post_id, $key );
		return;
	}

	$value = is_scalar( $value ) ? trim( (string) $value ) : '';

	// مقداری که کاربر دست نزده بازنویسی نمی‌شود؛ مرورگر فقط پایان خط‌ها را عوض می‌کند.
	$stored = istt_stored( $name, $post_id );
	if ( is_scalar( $stored ) && '' !== $value && str_replace( "\r\n", "\n", trim( (string) $stored ) ) === str_replace( "\r\n", "\n", $value ) ) {
		istt_store( $name, $stored, $post_id, $key );
		return;
	}

	$value = match ( $field['type'] ) {
		'image', 'file' => absint( $value ) ? (string) absint( $value ) : '',
		'url'           => sanitize_url( $value ),
		'email'         => sanitize_text_field( $value ),
		'number'        => sanitize_text_field( istt_latin_digits( $value ) ),
		// مثل خود وردپرس: فقط برای کاربری که مجوز HTML آزاد ندارد فیلتر می‌شود.
		default         => current_user_can( 'unfiltered_html' ) ? $value : wp_kses_post( $value ),
	};
	istt_store( $name, $value, $post_id, $key );
}

function istt_latin_digits( string $text ): string {
	return strtr( $text, array_combine( preg_split( '//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY ), str_split( '01234567890123456789' ) ) );
}
