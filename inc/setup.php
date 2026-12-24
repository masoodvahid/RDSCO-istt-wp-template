<?php
/**
 * امکانات قالب، منوها و الگوها.
 *
 * @package ISTT
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 800;

		// نام جایگاه‌ها عمداً مثل Hello Elementor است تا وردپرس منوهای فعلی را خودش منتقل کند.
		register_nav_menus(
			array(
				'menu-1' => __( 'منوی اصلی (هدر)', 'istt' ),
				'menu-2' => __( 'دسترسی‌های ویژه (فوتر)', 'istt' ),
			)
		);

		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 100,
				'width'       => 350,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/content.css', 'assets/css/sections.css' ) );
		add_post_type_support( 'page', 'excerpt' );
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category( 'istt', array( 'label' => __( 'شهرک علمی و تحقیقاتی', 'istt' ) ) );

		register_block_style(
			'core/heading',
			array(
				'name'  => 'istt-section',
				'label' => __( 'عنوان بخش', 'istt' ),
			)
		);
		register_block_style(
			'core/group',
			array(
				'name'  => 'istt-card',
				'label' => __( 'کارت', 'istt' ),
			)
		);
	}
);
