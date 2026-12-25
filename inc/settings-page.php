<?php
/**
 * صفحه «نمایش ← تنظیمات قالب».
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

const ISTT_SETTINGS_PAGE = 'istt-theme';

add_action(
	'admin_menu',
	function () {
		$hook = add_theme_page(
			__( 'تنظیمات قالب', 'istt' ),
			__( 'تنظیمات قالب', 'istt' ),
			'istt_manage_theme',
			ISTT_SETTINGS_PAGE,
			'istt_render_settings_page'
		);

		add_action(
			'admin_enqueue_scripts',
			function ( $current ) use ( $hook ) {
				if ( ! $hook || $current !== $hook ) {
					return;
				}
				wp_enqueue_media();
				wp_enqueue_style( 'istt-settings', get_theme_file_uri( 'assets/css/settings.css' ), array(), ISTT_VERSION );
				wp_enqueue_script( 'istt-settings', get_theme_file_uri( 'assets/js/settings.js' ), array( 'media-editor' ), ISTT_VERSION, array( 'in_footer' => true ) );
			}
		);
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			ISTT_SETTINGS,
			ISTT_SETTINGS,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'istt_sanitize_settings',
			)
		);
	}
);

// ذخیره هم همان مجوز نمایش صفحه را می‌خواهد، نه manage_options پیش‌فرض وردپرس.
add_filter( 'option_page_capability_' . ISTT_SETTINGS, fn() => 'istt_manage_theme' );

/** فقط فیلدهای شناخته‌شده ذخیره می‌شوند؛ فیلدی که در فرم نیامده مقدار فعلی خود را نگه می‌دارد. */
function istt_sanitize_settings( $input ): array {
	$input = is_array( $input ) ? $input : array();
	$clean = array();

	foreach ( istt_settings_fields() as $id => $field ) {
		$value = $input[ $id ] ?? istt_option( $id );
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		$clean[ $id ] = match ( $field['type'] ) {
			'bool'          => $value ? '1' : '0',
			'image', 'menu' => (string) absint( $value ),
			'url'           => sanitize_url( $value ),
			default         => sanitize_text_field( $value ),
		};
	}

	return $clean;
}

// هدر و فوتر در همه صفحه‌های کش‌شده هستند؛ اگر LiteSpeed فعال نباشد این خط اثری ندارد.
foreach ( array( 'add_option_', 'update_option_' ) as $istt_hook ) {
	add_action( $istt_hook . ISTT_SETTINGS, fn() => do_action( 'litespeed_purge_all' ) );
}
unset( $istt_hook );

function istt_render_settings_page(): void {
	$tabs = istt_settings_tabs();
	?>
	<div class="wrap istt-settings">
		<h1><?php esc_html_e( 'تنظیمات قالب', 'istt' ); ?></h1>
		<?php settings_errors(); ?>
		<p><?php esc_html_e( 'این تنظیمات فقط روی صفحه‌هایی اثر دارد که با قالب جدید نمایش داده می‌شوند. هدر و فوتر صفحه‌های المنتوری تغییر نمی‌کند.', 'istt' ); ?></p>

		<nav class="nav-tab-wrapper" hidden>
			<?php foreach ( $tabs as $slug => $tab ) : ?>
				<a class="nav-tab" href="#<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $tab['title'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<form action="options.php" method="post">
			<?php settings_fields( ISTT_SETTINGS ); ?>
			<?php foreach ( $tabs as $slug => $tab ) : ?>
				<section data-tab="<?php echo esc_attr( $slug ); ?>">
					<h2 class="istt-settings__tab-title"><?php echo esc_html( $tab['title'] ); ?></h2>
					<?php if ( ! empty( $tab['help'] ) ) : ?>
						<p><?php echo esc_html( $tab['help'] ); ?></p>
					<?php endif; ?>
					<?php foreach ( $tab['groups'] as $title => $fields ) : ?>
						<div class="istt-settings__group">
							<h3><?php echo esc_html( $title ); ?></h3>
							<table class="form-table" role="presentation">
								<?php array_walk( $fields, fn( $field, $id ) => istt_render_settings_row( $id, $field ) ); ?>
							</table>
						</div>
					<?php endforeach; ?>
				</section>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function istt_render_settings_row( string $id, array $field ): void {
	$bool = 'bool' === $field['type'];
	?>
	<tr>
		<th scope="row">
			<?php if ( $bool ) : ?>
				<?php echo esc_html( $field['label'] ); ?>
			<?php else : ?>
				<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
			<?php endif; ?>
		</th>
		<td>
			<?php
			if ( $bool || ! empty( $field['toggle'] ) ) {
				istt_render_settings_checkbox( $bool ? $id : $id . '_show', $field['label'] );
			}
			if ( ! $bool ) {
				istt_render_settings_input( $id, $field );
			}
			?>
			<?php if ( ! empty( $field['help'] ) ) : ?>
				<p class="description"><?php echo esc_html( $field['help'] ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

function istt_render_settings_checkbox( string $id, string $label ): void {
	$name = ISTT_SETTINGS . '[' . $id . ']';
	?>
	<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
	<label class="istt-settings__toggle">
		<input type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( istt_option( $id ), '1' ); ?>>
		<?php esc_html_e( 'نمایش', 'istt' ); ?>
		<span class="screen-reader-text"><?php echo esc_html( $label ); ?></span>
	</label>
	<?php
}

function istt_render_settings_input( string $id, array $field ): void {
	$name  = ISTT_SETTINGS . '[' . $id . ']';
	$value = istt_option( $id );

	if ( 'image' === $field['type'] ) {
		$default = istt_option_image( $id );
		?>
		<div class="istt-settings__image" data-image>
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
			<img src="<?php echo esc_url( $default ); ?>" alt="" <?php echo $default ? '' : 'hidden'; ?>>
			<p>
				<button type="button" class="button" id="<?php echo esc_attr( $id ); ?>" data-pick><?php esc_html_e( 'انتخاب تصویر', 'istt' ); ?></button>
				<button type="button" class="button-link" data-reset <?php echo (int) $value ? '' : 'hidden'; ?>><?php esc_html_e( 'بازگشت به پیش‌فرض', 'istt' ); ?></button>
			</p>
		</div>
		<?php
		return;
	}

	if ( 'menu' === $field['type'] ) {
		$locations = get_nav_menu_locations();
		$assigned  = wp_get_nav_menu_object( $locations[ $field['location'] ] ?? 0 );
		?>
		<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
			<option value="0">
				<?php
				/* translators: %s: menu name */
				echo esc_html( sprintf( __( 'پیش‌فرض (%s)', 'istt' ), $assigned ? $assigned->name : __( 'منویی تعیین نشده', 'istt' ) ) );
				?>
			</option>
			<?php foreach ( wp_get_nav_menus() as $menu ) : ?>
				<option value="<?php echo esc_attr( $menu->term_id ); ?>" <?php selected( (int) $value, $menu->term_id ); ?>><?php echo esc_html( $menu->name ); ?></option>
			<?php endforeach; ?>
		</select>
		<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'ویرایش گزینه‌های منو', 'istt' ); ?></a>
		<?php
		return;
	}

	// نوع url عمداً با type=text می‌آید؛ مرورگر نشانی‌هایی مثل /search/ و #login-popup را در type=url رد می‌کند.
	printf(
		'<input type="text" class="regular-text" id="%s" name="%s" value="%s"%s>',
		esc_attr( $id ),
		esc_attr( $name ),
		esc_attr( $value ),
		'url' === $field['type'] ? ' dir="ltr" inputmode="url" placeholder="https://"' : ''
	);
}
