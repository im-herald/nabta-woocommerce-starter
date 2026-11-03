<?php
/**
 * Theme supports, menus, image sizes, head cleanup.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		load_theme_textdomain( 'nabta', NABTA_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'custom-logo', array( 'height' => 48, 'width' => 200, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'woocommerce', array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 1200,
			'product_grid'          => array( 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 5, 'default_rows' => 2, 'min_rows' => 1, 'max_rows' => 6 ),
		) );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus(
			array(
				'primary'        => __( 'Primary menu (categories)', 'nabta' ),
				'footer-shop'    => __( 'Footer: shop', 'nabta' ),
				'footer-help'    => __( 'Footer: help', 'nabta' ),
				'footer-account' => __( 'Footer: account', 'nabta' ),
			)
		);
		add_image_size( 'nabta-hero', 1200, 900, false );
		add_image_size( 'nabta-tile', 360, 360, true );

		$GLOBALS['content_width'] = 1320;
	}
);

// Head cleanup: no emoji detection script/styles, no generator tag, no shortlink.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'wp_resource_hints', 2 );
add_filter( 'emoji_svg_url', '__return_false' );

add_filter(
	'body_class',
	static function ( array $classes ): array {
		$classes[] = 'nabta';
		$classes[] = is_rtl() ? 'nabta-rtl' : 'nabta-ltr';
		if ( nabta_is_auth_page() ) {
			$classes[] = 'nabta-auth';
		}
		if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() ) {
			$classes[] = 'nabta-checkout';
		}
		return $classes;
	}
);

// Excerpt wording.
add_filter( 'excerpt_more', static fn() => '…' );
add_filter( 'excerpt_length', static fn() => 28 );

// Search only products when the search comes from the header form.
add_action(
	'pre_get_posts',
	static function ( WP_Query $q ): void {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() && empty( $q->get( 'post_type' ) ) && class_exists( 'WooCommerce' ) ) {
			$q->set( 'post_type', 'product' );
		}
	}
);
