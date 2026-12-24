<?php
/**
 * به‌روزرسانی قالب از Releaseهای گیت‌هاب با سازوکار خود وردپرس (هدر Update URI).
 *
 * برای ریپوی خصوصی این ثابت را در wp-config.php بگذارید (دسترسی فقط‌خواندنی Contents):
 *     define( 'ISTT_GITHUB_TOKEN', 'github_pat_...' );
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

const ISTT_GITHUB_REPO = 'masoodvahid/RDSCO-istt-wp-template';

function istt_github_headers( string $accept ): array {
	$headers = array( 'Accept' => $accept );
	if ( defined( 'ISTT_GITHUB_TOKEN' ) && ISTT_GITHUB_TOKEN ) {
		$headers['Authorization'] = 'Bearer ' . ISTT_GITHUB_TOKEN;
	}

	return $headers;
}

/**
 * آخرین Release، با کش شش‌ساعته. خطا هم یک ساعت کش می‌شود تا پیشخوان کند نشود.
 *
 * @return array{version:string,url:string,package:string}|null
 */
function istt_latest_release(): ?array {
	$cached = get_site_transient( 'istt_latest_release' );
	if ( is_array( $cached ) ) {
		return $cached ? $cached : null;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . ISTT_GITHUB_REPO . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => istt_github_headers( 'application/vnd.github+json' ),
		)
	);
	$body     = 200 === wp_remote_retrieve_response_code( $response ) ? json_decode( wp_remote_retrieve_body( $response ), true ) : null;
	$release  = array();

	foreach ( $body['assets'] ?? array() as $asset ) {
		if ( 'istt.zip' === $asset['name'] ) {
			$release = array(
				'version' => ltrim( $body['tag_name'], 'v' ),
				'url'     => $body['html_url'],
				'package' => $asset['url'],
			);
		}
	}

	set_site_transient( 'istt_latest_release', $release, $release ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );

	return $release ? $release : null;
}

// «بررسی دوباره» در صفحه به‌روزرسانی‌ها باید کش را دور بزند.
add_action(
	'load-update-core.php',
	function () {
		if ( isset( $_GET['force-check'] ) && current_user_can( 'update_themes' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			delete_site_transient( 'istt_latest_release' );
		}
	},
	1
);

add_filter(
	'update_themes_github.com',
	function ( $update, $theme_data, $stylesheet ) {
		if ( get_template() !== $stylesheet || 'https://github.com/' . ISTT_GITHUB_REPO !== untrailingslashit( $theme_data['UpdateURI'] ) ) {
			return $update;
		}

		$release = istt_latest_release();
		if ( ! $release ) {
			return $update;
		}

		return array(
			'theme'   => $stylesheet,
			'version' => $release['version'],
			'url'     => $release['url'],
			'package' => $release['package'],
		);
	},
	10,
	3
);

/**
 * دانلود فایل Release. گیت‌هاب به نشانی امضاشده و موقت هدایت می‌کند؛ توکن فقط به
 * api.github.com فرستاده می‌شود و همراه تغییر مسیر به میزبان دیگری نمی‌رود.
 */
add_filter(
	'upgrader_pre_download',
	function ( $reply, $package ) {
		if ( ! is_string( $package ) || ! str_starts_with( $package, 'https://api.github.com/repos/' . ISTT_GITHUB_REPO . '/releases/assets/' ) ) {
			return $reply;
		}

		$response = wp_remote_get(
			$package,
			array(
				'timeout'     => 20,
				'redirection' => 0,
				'headers'     => istt_github_headers( 'application/octet-stream' ),
			)
		);
		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$location = wp_remote_retrieve_header( $response, 'location' );
		if ( ! $location ) {
			return new WP_Error( 'istt_update_download', __( 'دانلود نسخه جدید قالب از گیت‌هاب ممکن نشد.', 'istt' ) );
		}

		return download_url( $location, 300 );
	},
	10,
	2
);

/** اگر پوشه نصب نام دیگری دارد (مثلاً کلون مستقیم ریپو)، نسخه جدید باید در همان پوشه بنشیند. */
add_filter(
	'upgrader_source_selection',
	function ( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		if ( is_wp_error( $source ) || get_template() !== ( $hook_extra['theme'] ?? '' ) || basename( $source ) === get_template() ) {
			return $source;
		}

		$target = trailingslashit( $remote_source ) . get_template() . '/';

		return $wp_filesystem->move( $source, $target ) ? $target : new WP_Error( 'istt_update_rename', __( 'تغییر نام پوشه قالب ممکن نشد.', 'istt' ) );
	},
	10,
	4
);
