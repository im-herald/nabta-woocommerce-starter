<?php
/**
 * Styles (cascade layers), fonts, scripts.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

function nabta_asset_ver( string $rel ): string {
	$file = NABTA_DIR . '/assets/' . $rel;
	return file_exists( $file ) ? NABTA_VERSION . '.' . filemtime( $file ) : NABTA_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		// Global layers, in order.
		$layers = array( 'tokens', 'base', 'components', 'layout' );
		$prev   = array();
		foreach ( $layers as $l ) {
			wp_enqueue_style( 'nabta-' . $l, NABTA_URI . '/assets/css/' . $l . '.css', $prev, nabta_asset_ver( 'css/' . $l . '.css' ) );
			$prev = array( 'nabta-' . $l );
		}
		wp_add_inline_style( 'nabta-tokens', nabta_brand_css() );

		// Page layers.
		$page = null;
		if ( is_front_page() ) {
			$page = 'home';
		} elseif ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) ) ) {
			$page = 'shop';
		} elseif ( function_exists( 'is_product' ) && is_product() ) {
			$page = 'product';
		} elseif ( function_exists( 'is_cart' ) && is_cart() ) {
			$page = 'cart';
		} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
			$page = 'checkout';
		} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
			$page = 'account';
		} else {
			$page = 'content';
		}
		if ( file_exists( NABTA_DIR . '/assets/css/' . $page . '.css' ) ) {
			wp_enqueue_style( 'nabta-' . $page, NABTA_URI . '/assets/css/' . $page . '.css', array( 'nabta-layout' ), nabta_asset_ver( 'css/' . $page . '.css' ) );
		}
		// Wishlist pages reuse the account layer plus their own.
		if ( ( isset( $GLOBALS['post'] ) && $GLOBALS['post'] instanceof WP_Post && has_shortcode( $GLOBALS['post']->post_content, 'ti_wishlistsview' ) ) && file_exists( NABTA_DIR . '/assets/css/wishlist.css' ) ) {
			wp_enqueue_style( 'nabta-wishlist', NABTA_URI . '/assets/css/wishlist.css', array( 'nabta-layout' ), nabta_asset_ver( 'css/wishlist.css' ) );
		}
		if ( class_exists( 'WooCHAT' ) && file_exists( NABTA_DIR . '/assets/css/woochat.css' ) ) {
			wp_enqueue_style( 'nabta-woochat', NABTA_URI . '/assets/css/woochat.css', array( 'nabta-layout' ), nabta_asset_ver( 'css/woochat.css' ) );
		}

		// Scripts: core app, then page modules. All deferred; jQuery only for WooCommerce events.
		wp_enqueue_script( 'nabta-app', NABTA_URI . '/assets/js/app.js', array( 'jquery' ), nabta_asset_ver( 'js/app.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'nabta-app',
			'nabtaConfig',
			array(
				'restUrl'     => esc_url_raw( rest_url( 'wc/store/v1/' ) ),
				'ajaxUrl'     => function_exists( 'WC_AJAX' ) || class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( '%%endpoint%%' ) : '',
				'cartUrl'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
				'checkoutUrl' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
				'shopUrl'     => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ),
				'cartNonce'   => wp_create_nonce( 'woocommerce-cart' ),
				'rtl'         => is_rtl(),
				'currency'    => function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '',
				'i18n'        => array(
					'added'        => __( 'Added to your cart', 'nabta' ),
					'addError'     => __( 'Could not add this product. Please try again.', 'nabta' ),
					'viewCart'     => __( 'View cart', 'nabta' ),
					'noResults'    => __( 'No matching products', 'nabta' ),
					'searching'    => __( 'Searching…', 'nabta' ),
					'results'      => __( 'Products', 'nabta' ),
					'viewAll'      => __( 'Show all results', 'nabta' ),
					'days'         => __( 'd', 'nabta' ),
					'hours'        => __( 'h', 'nabta' ),
					'minutes'      => __( 'm', 'nabta' ),
					'seconds'      => __( 's', 'nabta' ),
					'ended'        => __( 'Offer ended', 'nabta' ),
					'removed'      => __( 'Removed from your cart', 'nabta' ),
					'updating'     => __( 'Updating…', 'nabta' ),
					'copied'       => __( 'Link copied', 'nabta' ),
				),
			)
		);
		if ( function_exists( 'is_product' ) && is_product() && file_exists( NABTA_DIR . '/assets/js/product.js' ) ) {
			wp_enqueue_script( 'nabta-product', NABTA_URI . '/assets/js/product.js', array( 'nabta-app', 'wc-add-to-cart-variation' ), nabta_asset_ver( 'js/product.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			wp_localize_script( 'nabta-product', 'nabtaSwatches', (array) nabta_theme_brand( 'swatches', array() ) );
		}
		if ( 'shop' === $page && file_exists( NABTA_DIR . '/assets/js/shop.js' ) ) {
			wp_enqueue_script( 'nabta-shop', NABTA_URI . '/assets/js/shop.js', array( 'nabta-app' ), nabta_asset_ver( 'js/shop.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
		if ( 'cart' === $page && file_exists( NABTA_DIR . '/assets/js/cart.js' ) ) {
			wp_enqueue_script( 'nabta-cart', NABTA_URI . '/assets/js/cart.js', array( 'nabta-app', 'wc-cart' ), nabta_asset_ver( 'js/cart.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
		if ( 'checkout' === $page && file_exists( NABTA_DIR . '/assets/js/checkout.js' ) ) {
			wp_enqueue_script( 'nabta-checkout', NABTA_URI . '/assets/js/checkout.js', array( 'nabta-app', 'wc-checkout' ), nabta_asset_ver( 'js/checkout.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
		if ( 'content' === $page && file_exists( NABTA_DIR . '/assets/js/content.js' ) ) {
			wp_enqueue_script( 'nabta-content', NABTA_URI . '/assets/js/content.js', array( 'nabta-app' ), nabta_asset_ver( 'js/content.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			wp_localize_script(
				'nabta-content',
				'nabtaContent',
				array(
					'i18n' => array(
						'onThisPage' => __( 'On this page', 'nabta' ),
						'tocLabel'   => __( 'Table of contents', 'nabta' ),
						'name'       => __( 'Enter your name.', 'nabta' ),
						'email'      => __( 'Enter a valid e-mail address.', 'nabta' ),
						'phone'      => __( 'Enter an Egyptian mobile number (11 digits starting with 010, 011, 012 or 015).', 'nabta' ),
						'message'    => __( 'Write a message of at least 10 characters.', 'nabta' ),
					),
				)
			);
		}
		if ( 'account' === $page && file_exists( NABTA_DIR . '/assets/js/account.js' ) ) {
			wp_enqueue_script( 'nabta-account', NABTA_URI . '/assets/js/account.js', array( 'nabta-app' ), nabta_asset_ver( 'js/account.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
		// Header cart count and drawer rely on fragments on every page.
		if ( wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
			wp_enqueue_script( 'wc-cart-fragments' );
		}
	},
	20
);

// Preload the text font (the display font loads with swap).
add_action(
	'wp_head',
	static function (): void {
		echo '<link rel="preload" href="' . esc_url( NABTA_URI . '/assets/fonts/Mada-wght.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		echo '<link rel="preload" href="' . esc_url( NABTA_URI . '/assets/fonts/Alexandria-wght.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		echo '<meta name="theme-color" content="' . esc_attr( (string) nabta_theme_brand( 'color_primary', '#1446a0' ) ) . '">' . "\n";
	},
	2
);

// The theme owns all storefront CSS: drop WooCommerce's three default stylesheets.
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Theme-wide script that must not run under reduced motion is handled in CSS; here only the jQuery scroll speed.
add_action(
	'wp_footer',
	static function (): void {
		echo '<script>if(window.matchMedia&&window.matchMedia("(prefers-reduced-motion: reduce)").matches&&window.jQuery){jQuery.fx.off=true;}</script>' . "\n";
	},
	5
);

// Cart page only: no password field and a single allowed country, so WooCommerce's password strength meter
// (loads zxcvbn.min.js, ~400 KB gzip) and selectWoo (~22 KB gzip + select2.css) are dead weight. Checkout keeps both.
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
			return;
		}
		wp_dequeue_script( 'wc-password-strength-meter' );
		wp_dequeue_script( 'selectWoo' );
		wp_dequeue_style( 'select2' );
	},
	30
);
