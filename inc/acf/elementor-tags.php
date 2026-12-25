<?php
/**
 * جایگزین تگ‌های پویای acf-text و acf-image المنتور پرو که با خاموش شدن ACF ثبت نمی‌شوند.
 * نام تگ‌ها و قالب کنترل key («کلید:نام») همان است تا قالب‌های فعلی بدون ویرایش کار کنند.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

/** گزینه‌های کنترل key برای نوع‌های داده‌شده. */
function istt_tag_options( array $types ): array {
	$groups = array();
	foreach ( istt_field_groups() as $group ) {
		$prefix  = empty( $group['post_types'] ) ? 'options' : '';
		$options = array();
		foreach ( $group['fields'] as $name => $field ) {
			if ( in_array( $field['type'], $types, true ) ) {
				$options[ ( $prefix ? $prefix : $field['key'] ) . ':' . $name ] = $field['label'];
			}
		}
		if ( $options ) {
			$groups[] = array(
				'label'   => $group['title'],
				'options' => $options,
			);
		}
	}

	return $groups;
}

/** مقدار فیلد انتخاب‌شده؛ مثل المنتور پرو در آیتم حلقه از نوشته جاری و در بقیه از صفحه جاری. */
function istt_tag_value( $key ) {
	list( $source, $name ) = array_pad( explode( ':', (string) $key, 2 ), 2, '' );

	$field = istt_find_field( $name );
	if ( ! $field ) {
		return '';
	}
	if ( 'options' === $source ) {
		return istt_field_value( $name, $field, 0 );
	}

	$document = \Elementor\Plugin::$instance->documents->get_current();
	$object   = $document && 'loop-item' === $document::get_type() ? null : get_queried_object();
	if ( $object && ! $object instanceof WP_Post ) {
		return '';
	}
	$post_id = $object ? $object->ID : (int) get_the_ID();

	// پیش‌نمایش روی نسخه رونوشت باز می‌شود، ولی مقدار فیلدها روی خود نوشته است.
	$parent = $post_id ? wp_is_post_revision( $post_id ) : 0;

	return $post_id ? istt_field_value( $name, $field, $parent ? $parent : $post_id ) : '';
}

class ISTT_Field_Text_Tag extends \Elementor\Core\DynamicTags\Tag {

	public function get_name() {
		return 'acf-text';
	}

	public function get_title() {
		return esc_html__( 'فیلد متنی سایت', 'istt' );
	}

	public function get_group() {
		return 'acf';
	}

	public function get_categories() {
		return array( \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY, \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY );
	}

	public function get_panel_template_setting_key() {
		return 'key';
	}

	protected function register_controls() {
		$this->add_control(
			'key',
			array(
				'label'  => esc_html__( 'فیلد', 'istt' ),
				'type'   => \Elementor\Controls_Manager::SELECT,
				'groups' => istt_tag_options( array( 'text', 'textarea', 'number', 'email', 'select', 'radio' ) ),
			)
		);
	}

	public function render() {
		$value = istt_tag_value( $this->get_settings( 'key' ) );
		echo is_scalar( $value ) ? wp_kses_post( (string) $value ) : '';
	}
}

class ISTT_Field_Image_Tag extends \Elementor\Core\DynamicTags\Data_Tag {

	public function get_name() {
		return 'acf-image';
	}

	public function get_title() {
		return esc_html__( 'فیلد تصویر سایت', 'istt' );
	}

	public function get_group() {
		return 'acf';
	}

	public function get_categories() {
		return array( \Elementor\Modules\DynamicTags\Module::IMAGE_CATEGORY );
	}

	public function get_panel_template_setting_key() {
		return 'key';
	}

	protected function register_controls() {
		$this->add_control(
			'key',
			array(
				'label'  => esc_html__( 'فیلد', 'istt' ),
				'type'   => \Elementor\Controls_Manager::SELECT,
				'groups' => istt_tag_options( array( 'image' ) ),
			)
		);
		$this->add_control(
			'fallback',
			array(
				'label' => esc_html__( 'تصویر جایگزین', 'istt' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);
	}

	public function get_value( array $options = array() ) {
		$id  = istt_attachment_id( istt_tag_value( $this->get_settings( 'key' ) ) );
		$url = $id ? wp_get_attachment_url( $id ) : '';
		if ( $url ) {
			return array(
				'id'  => $id,
				'url' => $url,
			);
		}

		$fallback = $this->get_settings( 'fallback' );

		return array(
			'id'  => $fallback['id'] ?? null,
			'url' => $fallback['url'] ?? '',
		);
	}
}
