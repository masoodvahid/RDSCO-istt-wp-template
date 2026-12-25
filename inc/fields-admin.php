<?php
/**
 * فرم ویرایش فیلدها در پیشخوان. تا وقتی ACF فعال است فرم‌های خود ACF کار می‌کنند و این فایل
 * چیزی نشان نمی‌دهد؛ با غیرفعال شدن ACF خودکار جای آن را می‌گیرد.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

const ISTT_SITE_PAGE = 'istt_settings';

function istt_fields_enabled(): bool {
	return ! class_exists( 'ACF' );
}

add_action(
	'add_meta_boxes',
	function ( $post_type ) {
		if ( ! istt_fields_enabled() ) {
			return;
		}
		$groups = istt_field_groups_for( $post_type );
		if ( $groups ) {
			// مثل ACF: جعبه «زمینه‌های دلخواه» همین داده‌ها را خام نشان می‌دهد و با هر ذخیره دوباره می‌نویسد.
			remove_meta_box( 'postcustom', $post_type, 'normal' );
		}
		foreach ( $groups as $key => $group ) {
			add_meta_box( 'istt-' . $key, esc_html( $group['title'] ), fn( $post ) => istt_render_post_group( $group, $post ), $post_type, 'normal', 'high' );
		}
	}
);

add_action(
	'save_post',
	function ( $post_id, $post ) {
		$groups = istt_field_groups_for( $post->post_type );
		if ( $groups && istt_fields_enabled() && ! wp_is_post_autosave( $post_id ) && ! wp_is_post_revision( $post_id ) && current_user_can( 'edit_post', $post_id ) ) {
			istt_save_submitted_fields( istt_group_fields( $groups ), (int) $post_id );
		}
	},
	10,
	2
);

add_action(
	'admin_menu',
	function () {
		if ( istt_fields_enabled() ) {
			// همان عنوان، نشانی، مجوز، آیکون و جای برگه تنظیمات ACF.
			$icon  = '/uploads/2026/07/small-icon.png';
			$title = __( 'شهرک علمی و تحقیقاتی اصفهان', 'istt' );
			add_menu_page( $title, $title, 'edit_posts', ISTT_SITE_PAGE, 'istt_render_site_page', file_exists( WP_CONTENT_DIR . $icon ) ? content_url( $icon ) : 'dashicons-admin-generic', 2 );
		}
	}
);

add_action(
	'admin_post_' . ISTT_SITE_PAGE,
	function () {
		if ( ! istt_fields_enabled() || ! current_user_can( 'edit_posts' ) || ! istt_save_submitted_fields( istt_group_fields( istt_field_groups_for() ), 0 ) ) {
			wp_die( esc_html__( 'اجازه ذخیره این تنظیمات را ندارید.', 'istt' ), 403 );
		}
		do_action( 'litespeed_purge_all' );
		wp_safe_redirect( admin_url( 'admin.php?page=' . ISTT_SITE_PAGE . '&updated=1' ) );
		exit;
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		$editor = 'post' === $screen->base && istt_field_groups_for( $screen->post_type );
		if ( istt_fields_enabled() && ( $editor || 'toplevel_page_' . ISTT_SITE_PAGE === $hook ) ) {
			istt_enqueue_fields();
		}
	}
);

function istt_enqueue_fields(): void {
	wp_enqueue_media();
	wp_enqueue_style( 'istt-fields', get_theme_file_uri( 'assets/css/fields.css' ), array(), ISTT_VERSION );
	wp_enqueue_script( 'istt-fields', get_theme_file_uri( 'assets/js/fields.js' ), array( 'media-editor', 'jquery-ui-sortable' ), ISTT_VERSION, array( 'in_footer' => true ) );
}

/** ذخیره فیلدهای ارسال‌شده؛ بدون nonce معتبر هیچ چیز تغییر نمی‌کند. */
function istt_save_submitted_fields( array $fields, int $post_id ): bool {
	if ( ! wp_verify_nonce( sanitize_key( $_POST['istt_fields_nonce'] ?? '' ), 'istt_fields_' . $post_id ) ) {
		return false;
	}

	$input = (array) wp_unslash( $_POST['istt_fields'] ?? array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- هر فیلد در istt_save_field پاک‌سازی می‌شود.
	foreach ( $fields as $name => $field ) {
		if ( array_key_exists( $name, $input ) ) {
			istt_save_field( $name, $field, $input[ $name ], $post_id );
		}
	}

	return true;
}

function istt_render_site_page(): void {
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'تنظیمات ذخیره شد.', 'istt' ); ?></p></div>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="<?php echo esc_attr( ISTT_SITE_PAGE ); ?>">
			<?php
			wp_nonce_field( 'istt_fields_0', 'istt_fields_nonce', false );
			foreach ( istt_field_groups_for() as $group ) {
				echo '<h2>' . esc_html( $group['title'] ) . '</h2>';
				istt_render_fields( $group['fields'], 0 );
			}
			?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * یک گروه در صفحه ویرایش. گروهی که دسته‌اش انتخاب نشده disabled است، پس ارسال نمی‌شود و مقدارهای
 * ذخیره‌شده‌اش دست نمی‌خورد؛ fields.js با تغییر دسته‌ها آن را نشان می‌دهد یا پنهان می‌کند.
 */
function istt_render_post_group( array $group, WP_Post $post ): void {
	static $nonce = false;
	if ( ! $nonce ) {
		wp_nonce_field( 'istt_fields_' . $post->ID, 'istt_fields_nonce', false );
		$nonce = true;
	}

	$terms = array();
	foreach ( $group['categories'] ?? array() as $slug ) {
		$term = get_category_by_slug( $slug );
		if ( $term ) {
			$terms[] = $term->term_id;
		}
	}
	$limited = isset( $group['categories'] );
	$active  = ! $limited || ( $terms && has_category( $terms, $post ) );

	printf(
		'<fieldset class="istt-group"%s%s%s>',
		$limited ? ' data-categories="' . esc_attr( implode( ',', $terms ) ) . '"' : '',
		empty( $group['simplify'] ) ? '' : ' data-simplify',
		disabled( $active, false, false )
	);
	if ( isset( $group['note'] ) ) {
		echo '<ol class="istt-group__note"><li>' . implode( '</li><li>', array_map( 'esc_html', $group['note'] ) ) . '</li></ol>';
	}
	istt_render_fields( $group['fields'], $post->ID );
	echo '</fieldset>';
}

function istt_render_fields( array $fields, int $post_id ): void {
	echo '<div class="istt-fields">';
	foreach ( $fields as $name => $field ) {
		istt_render_field( "istt_fields[{$name}]", $field, istt_field_value( $name, $field, $post_id ) );
	}
	echo '</div>';
}

/** یک فیلد با برچسب. */
function istt_render_field( string $input, array $field, $value ): void {
	$id    = trim( preg_replace( '/[^a-z0-9_]+/i', '-', $input ), '-' );
	$plain = ! in_array( $field['type'], array( 'repeater', 'gallery', 'image', 'file' ), true );
	?>
	<div class="istt-field istt-field--<?php echo esc_attr( $field['type'] ); ?>">
		<?php if ( $plain ) : ?>
			<label class="istt-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		<?php else : ?>
			<span class="istt-field__label"><?php echo esc_html( $field['label'] ); ?></span>
		<?php endif; ?>
		<?php
		match ( $field['type'] ) {
			'repeater'      => istt_render_repeater( $input, $field, (array) $value ),
			'gallery'       => istt_render_gallery( $input, array_filter( array_map( 'istt_attachment_id', (array) $value ) ) ),
			'image', 'file' => istt_render_media( $input, $field['type'], istt_attachment_id( $value ) ),
			'textarea'      => printf( '<textarea id="%s" name="%s" rows="%d"%s>%s</textarea>', esc_attr( $id ), esc_attr( $input ), (int) ( $field['rows'] ?? 3 ), empty( $field['ltr'] ) ? '' : ' dir="ltr"', esc_textarea( (string) $value ) ),
			'select', 'radio' => istt_render_select( $id, $input, $field, (string) $value ),
			'url', 'email', 'number' => printf( '<input type="text" id="%s" name="%s" value="%s" placeholder="%s" dir="ltr" inputmode="%s">', esc_attr( $id ), esc_attr( $input ), esc_attr( (string) $value ), esc_attr( $field['placeholder'] ?? '' ), 'number' === $field['type'] ? 'decimal' : esc_attr( $field['type'] ) ),
			default         => printf( '<input type="text" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $input ), esc_attr( (string) $value ) ),
		};
		?>
	</div>
	<?php
}

/** مقدار ذخیره‌شده‌ای که در گزینه‌ها نیست هم نگه داشته می‌شود تا با ذخیره نوشته از دست نرود. */
function istt_render_select( string $id, string $input, array $field, string $value ): void {
	$choices = $field['choices'];
	if ( 'select' === $field['type'] || '' === $value ) {
		$choices = array( '' => __( '— انتخاب کنید —', 'istt' ) ) + $choices;
	}
	if ( ! isset( $choices[ $value ] ) ) {
		$choices[ $value ] = $value;
	}
	printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $input ) );
	foreach ( $choices as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $value, (string) $key, false ), esc_html( $label ) );
	}
	echo '</select>';
}

/** انتخاب یک تصویر یا فایل. */
function istt_render_media( string $input, string $type, int $id ): void {
	$url = $id ? ( 'image' === $type ? wp_get_attachment_image_url( $id, 'medium' ) : wp_get_attachment_url( $id ) ) : '';
	?>
	<div class="istt-media" data-istt-media="<?php echo esc_attr( $type ); ?>">
		<input type="hidden" name="<?php echo esc_attr( $input ); ?>" value="<?php echo $id ? esc_attr( (string) $id ) : ''; ?>">
		<?php if ( 'image' === $type ) : ?>
			<img src="<?php echo esc_url( (string) $url ); ?>" alt="" <?php echo $url ? '' : 'hidden'; ?>>
		<?php else : ?>
			<a href="<?php echo esc_url( (string) $url ); ?>" target="_blank" rel="noopener" <?php echo $url ? '' : 'hidden'; ?>><?php echo esc_html( wp_basename( (string) $url ) ); ?></a>
		<?php endif; ?>
		<button type="button" class="button" data-pick><?php echo 'image' === $type ? esc_html__( 'انتخاب تصویر', 'istt' ) : esc_html__( 'انتخاب فایل', 'istt' ); ?></button>
		<button type="button" class="button-link button-link-delete" data-clear <?php echo $id ? '' : 'hidden'; ?>><?php esc_html_e( 'حذف', 'istt' ); ?></button>
	</div>
	<?php
}

function istt_render_gallery( string $input, array $ids ): void {
	$item = function ( int $id = 0 ) use ( $input ) {
		?>
		<li>
			<input type="hidden" name="<?php echo esc_attr( $input ); ?>[]" value="<?php echo $id ? esc_attr( (string) $id ) : ''; ?>">
			<img src="<?php echo $id ? esc_url( (string) wp_get_attachment_image_url( $id, 'thumbnail' ) ) : ''; ?>" alt="">
			<button type="button" class="button-link button-link-delete" data-remove><?php esc_html_e( 'حذف', 'istt' ); ?></button>
		</li>
		<?php
	};
	?>
	<div data-istt-list="gallery">
		<input type="hidden" name="<?php echo esc_attr( $input ); ?>" value="">
		<ul class="istt-gallery-items" data-items><?php array_map( $item, array_values( $ids ) ); ?></ul>
		<template><?php $item(); ?></template>
		<button type="button" class="button" data-add><?php esc_html_e( 'افزودن تصویر', 'istt' ); ?></button>
	</div>
	<?php
}

function istt_render_repeater( string $input, array $field, array $rows ): void {
	$row = function ( string $index, array $values = array() ) use ( $input, $field ) {
		?>
		<div class="istt-row">
			<span class="istt-row__handle dashicons dashicons-move" title="<?php esc_attr_e( 'برای تغییر ترتیب بکشید', 'istt' ); ?>"></span>
			<div class="istt-row__fields">
				<?php
				foreach ( $field['fields'] as $sub => $sub_field ) {
					istt_render_field( "{$input}[{$index}][{$sub}]", $sub_field, $values[ $sub ] ?? $sub_field['default'] ?? '' );
				}
				?>
			</div>
			<button type="button" class="button-link button-link-delete" data-remove><?php esc_html_e( 'حذف ردیف', 'istt' ); ?></button>
		</div>
		<?php
	};
	?>
	<div data-istt-list="repeater" data-max="<?php echo esc_attr( (string) ( $field['max'] ?? '' ) ); ?>">
		<input type="hidden" name="<?php echo esc_attr( $input ); ?>" value="">
		<div data-items>
			<?php
			foreach ( array_values( $rows ) as $i => $values ) {
				$row( (string) $i, $values );
			}
			?>
		</div>
		<template><?php $row( '__i__' ); ?></template>
		<button type="button" class="button" data-add><?php echo esc_html( $field['button'] ); ?></button>
	</div>
	<?php
}
