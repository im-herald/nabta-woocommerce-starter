<?php
/**
 * Commerce rules that belong to the business, not the theme: coupons toggle, products per page,
 * on-sale catalogue filter, illustrative-product meta, demo-mode wording, button texts, loop image size.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Commerce {

	public const META_ILLUSTRATIVE = '_nabta_illustrative';

	public static function init(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		add_filter( 'woocommerce_coupons_enabled', array( __CLASS__, 'coupons_enabled' ) );
		add_filter( 'loop_shop_per_page', array( __CLASS__, 'per_page' ), 20 );
		add_filter( 'woocommerce_product_query', array( __CLASS__, 'on_sale_query' ) );
		add_filter( 'query_vars', array( __CLASS__, 'query_vars' ) );
		add_filter( 'woocommerce_product_add_to_cart_text', array( __CLASS__, 'loop_button_text' ), 10, 2 );
		add_filter( 'woocommerce_product_single_add_to_cart_text', array( __CLASS__, 'single_button_text' ), 10, 2 );
		add_filter( 'woocommerce_order_button_text', array( __CLASS__, 'order_button_text' ) );
		add_filter( 'woocommerce_get_availability_text', array( __CLASS__, 'availability_text' ), 10, 2 );
		add_filter( 'woocommerce_sale_flash', array( __CLASS__, 'sale_flash' ), 10, 3 );
		add_filter( 'woocommerce_format_sale_price', array( __CLASS__, 'format_sale_price' ), 10, 3 );
		add_action( 'woocommerce_product_options_advanced', array( __CLASS__, 'illustrative_field' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save_illustrative' ) );
		add_filter( 'woocommerce_breadcrumb_defaults', array( __CLASS__, 'breadcrumb_defaults' ) );
		add_filter( 'woocommerce_breadcrumb_home_url', static fn() => home_url( '/' ) );
		add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'checkout_fields' ), 50 );
		add_filter( 'woocommerce_billing_fields', array( __CLASS__, 'billing_fields' ), 50 );
		add_action( 'woocommerce_after_save_address_validation', array( __CLASS__, 'validate_address_phone' ), 10, 2 );
		add_filter( 'woocommerce_order_received_verify_known_shoppers', '__return_false' );
		add_filter( 'woocommerce_cart_item_name', array( __CLASS__, 'cart_item_name' ), 10, 3 );
	}

	/* ---------- settings-driven rules ---------- */

	public static function coupons_enabled( $enabled ) {
		return $enabled && (bool) nabta_brand( 'coupons', true );
	}

	public static function per_page( $n ) {
		return (int) nabta_brand( 'products_per_page', 8 );
	}

	public static function query_vars( array $vars ): array {
		$vars[] = 'on_sale';
		return $vars;
	}

	/**
	 * ?on_sale=1 on shop/category/search pages restricts the loop to on-sale products.
	 */
	public static function on_sale_query( WP_Query $q ): void {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}
		if ( '1' === (string) $q->get( 'on_sale' ) || '1' === (string) ( $_GET['on_sale'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$ids = wc_get_product_ids_on_sale();
			$q->set( 'post__in', $ids ? array_map( 'intval', $ids ) : array( 0 ) );
		}
	}

	/* ---------- wording ---------- */

	public static function loop_button_text( $text, $product ) {
		if ( ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			return __( 'Out of stock', 'nabta-core' );
		}
		return $product->is_type( 'variable' ) ? __( 'Choose options', 'nabta-core' ) : __( 'Add to cart', 'nabta-core' );
	}

	public static function single_button_text( $text, $product ) {
		return __( 'Add to cart', 'nabta-core' );
	}

	public static function order_button_text( $text ) {
		return __( 'Confirm order', 'nabta-core' );
	}

	/**
	 * Honest stock wording: "In stock", "Only N left" (when managing stock and N <= low threshold), "Out of stock".
	 */
	public static function availability_text( $text, $product ) {
		if ( ! $product->is_in_stock() ) {
			return __( 'Out of stock', 'nabta-core' );
		}
		if ( $product->managing_stock() && null !== $product->get_stock_quantity() ) {
			$qty = (int) $product->get_stock_quantity();
			$low = (int) get_option( 'woocommerce_notify_low_stock_amount', 2 );
			if ( $qty <= max( $low, 5 ) ) {
				/* translators: %d: units left */
				return sprintf( _n( 'Only %d left', 'Only %d left', $qty, 'nabta-core' ), $qty );
			}
		}
		if ( $product->is_on_backorder() ) {
			return __( 'Available on backorder', 'nabta-core' );
		}
		return __( 'In stock', 'nabta-core' );
	}

	/**
	 * Sale badge carries the computed percentage (or "up to" for variable products). Never a static number.
	 */
	public static function sale_flash( $html, $post, $product ) {
		$pct = self::sale_percent( $product );
		if ( null === $pct ) {
			return '<span class="onsale">' . esc_html__( 'Sale', 'nabta-core' ) . '</span>';
		}
		$label = $product->is_type( 'variable' )
			/* translators: %d: percentage */
			? sprintf( __( 'Up to %d%% off', 'nabta-core' ), $pct )
			/* translators: %d: percentage */
			: sprintf( __( '%d%% off', 'nabta-core' ), $pct );
		return '<span class="onsale" data-percent="' . esc_attr( (string) $pct ) . '">' . esc_html( $label ) . '</span>';
	}

	/**
	 * Highest integer discount percentage across simple/variation prices, or null when it cannot be computed.
	 */
	public static function sale_percent( WC_Product $product ): ?int {
		$pairs = array();
		if ( $product->is_type( 'variable' ) ) {
			foreach ( $product->get_available_variations( 'objects' ) as $v ) {
				if ( $v->is_on_sale() ) {
					$pairs[] = array( (float) $v->get_regular_price(), (float) $v->get_sale_price() );
				}
			}
		} elseif ( $product->is_on_sale() ) {
			$pairs[] = array( (float) $product->get_regular_price(), (float) $product->get_sale_price() );
		}
		$best = null;
		foreach ( $pairs as [ $reg, $sale ] ) {
			if ( $reg > 0 && $sale < $reg ) {
				$best = max( (int) $best, (int) round( ( $reg - $sale ) / $reg * 100 ) );
			}
		}
		return $best;
	}

	/**
	 * Sale price markup: sale first, struck regular second (reading order matters for RTL and screen readers).
	 */
	public static function format_sale_price( $price, $regular, $sale ) {
		return '<ins aria-hidden="false">' . ( is_numeric( $sale ) ? wc_price( $sale ) : $sale ) . '</ins> <del aria-hidden="true">' . ( is_numeric( $regular ) ? wc_price( $regular ) : $regular ) . '</del>';
	}

	/* ---------- illustrative product meta ---------- */

	public static function is_illustrative( $product ): bool {
		$product = $product instanceof WC_Product ? $product : wc_get_product( $product );
		if ( ! $product ) {
			return false;
		}
		$id = $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id();
		return 'yes' === get_post_meta( $id, self::META_ILLUSTRATIVE, true );
	}

	public static function illustrative_label( $product ): string {
		if ( ! self::is_illustrative( $product ) ) {
			return '';
		}
		$product = $product instanceof WC_Product ? $product : wc_get_product( $product );
		return $product && $product->is_type( 'variable' )
			? __( 'Illustrative photo; it does not show the selected colour', 'nabta-core' )
			: __( 'Illustrative photo', 'nabta-core' );
	}

	public static function illustrative_field(): void {
		woocommerce_wp_checkbox(
			array(
				'id'          => self::META_ILLUSTRATIVE,
				'label'       => __( 'Illustrative photo', 'nabta-core' ),
				'description' => __( 'Show a label telling customers that the photo is illustrative (demo content).', 'nabta-core' ),
			)
		);
	}

	public static function save_illustrative( WC_Product $product ): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$product->update_meta_data( self::META_ILLUSTRATIVE, isset( $_POST[ self::META_ILLUSTRATIVE ] ) ? 'yes' : 'no' );
	}

	/* ---------- misc ---------- */

	public static function breadcrumb_defaults( array $args ): array {
		$args['delimiter']   = '';
		$args['wrap_before'] = '<nav class="nabta-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'nabta-core' ) . '"><ol>';
		$args['wrap_after']  = '</ol></nav>';
		$args['before']      = '<li>';
		$args['after']       = '</li>';
		$args['home']        = __( 'Home', 'nabta-core' );
		return $args;
	}

	/**
	 * Checkout field order and wording for an Egyptian address: phone required, postcode optional, company hidden.
	 */
	public static function checkout_fields( array $fields ): array {
		foreach ( array( 'billing', 'shipping' ) as $group ) {
			if ( isset( $fields[ $group ][ $group . '_company' ] ) ) {
				unset( $fields[ $group ][ $group . '_company' ] );
			}
			if ( isset( $fields[ $group ][ $group . '_postcode' ] ) ) {
				$fields[ $group ][ $group . '_postcode' ]['required'] = false;
			}
			if ( isset( $fields[ $group ][ $group . '_address_1' ] ) ) {
				$fields[ $group ][ $group . '_address_1' ]['placeholder'] = __( 'Street name and building number', 'nabta-core' );
			}
			if ( isset( $fields[ $group ][ $group . '_address_2' ] ) ) {
				$fields[ $group ][ $group . '_address_2' ]['placeholder'] = __( 'Floor, apartment, landmark (optional)', 'nabta-core' );
			}
		}
		if ( isset( $fields['billing']['billing_phone'] ) ) {
			$fields['billing']['billing_phone']['required']    = true;
			$fields['billing']['billing_phone']['placeholder'] = '01xxxxxxxxx';
			$fields['billing']['billing_phone']['priority']    = 25;
		}
		if ( isset( $fields['order']['order_comments'] ) ) {
			$fields['order']['order_comments']['placeholder'] = __( 'Delivery notes, e.g. preferred time or how to find the address', 'nabta-core' );
		}
		return $fields;
	}

	public static function cart_item_name( $name, $cart_item, $key ) {
		return $name;
	}

	/**
	 * My Account address form uses the billing-field set (not checkout fields): phone required there too.
	 */
	public static function billing_fields( array $fields ): array {
		if ( isset( $fields['billing_phone'] ) ) {
			$fields['billing_phone']['required']    = true;
			$fields['billing_phone']['placeholder'] = '01xxxxxxxxx';
		}
		return $fields;
	}

	public static function validate_address_phone( $user_id, $load_address ): void {
		if ( 'billing' !== $load_address || ! nabta_brand( 'eg_only', true ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verified woocommerce-edit-address-nonce.
		$phone = isset( $_POST['billing_phone'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['billing_phone'] ) ) : '';
		if ( '' !== $phone && ! Nabta_Localization::is_valid_phone( $phone ) ) {
			wc_add_notice( __( 'Enter an Egyptian mobile number (11 digits starting with 010, 011, 012 or 015).', 'nabta-core' ), 'error' );
		}
	}
}
