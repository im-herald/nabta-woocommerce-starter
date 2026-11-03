<?php
/**
 * Checkout, order-received and order-pay hooks: Egyptian address field order (server and client agree through the
 * country locale), shipping-method cards rendered in the form column and refreshed as an update_order_review fragment,
 * payment printed in the form column, place-order button classes, JS strings.
 *
 * Nothing here changes what WooCommerce validates or saves; update_checkout keeps working because every input keeps
 * its WooCommerce name/id/class and stays inside form.checkout.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

/* ---------- hook rearrangement ---------- */

// Login reminder and coupon are placed by checkout/form-checkout.php (login above the form, coupon inside the summary).
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
// Payment tiles print in the form column; the review table stays in #order_review.
remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );

/* ---------- Egyptian address: order and two-up pairing ---------- */

/**
 * address-i18n.js re-applies locale priority/class on load, so the pairing lives in the locale (server + client).
 * Rows: first | last, mobile | e-mail, governorate | city, street (wide), address 2 | postcode.
 */
add_filter(
	'woocommerce_get_country_locale',
	static function ( array $locale ): array {
		$eg = isset( $locale['EG'] ) && is_array( $locale['EG'] ) ? $locale['EG'] : array();
		$set = static function ( string $key, array $values ) use ( &$eg ): void {
			$eg[ $key ] = array_merge( isset( $eg[ $key ] ) && is_array( $eg[ $key ] ) ? $eg[ $key ] : array(), $values );
		};
		$set( 'phone', array( 'label' => __( 'Mobile number', 'nabta' ), 'priority' => 25, 'class' => array( 'form-row-first' ) ) );
		$set( 'state', array( 'priority' => 45, 'class' => array( 'form-row-first' ) ) );
		$set( 'city', array( 'priority' => 46, 'class' => array( 'form-row-last' ) ) );
		$set( 'address_1', array( 'priority' => 50, 'class' => array( 'form-row-wide' ) ) );
		$set( 'address_2', array( 'priority' => 60, 'class' => array( 'form-row-first' ) ) );
		$set( 'postcode', array( 'priority' => 65, 'class' => array( 'form-row-last' ) ) );
		$locale['EG'] = $eg;
		return $locale;
	},
	20
);

add_filter(
	'woocommerce_checkout_fields',
	static function ( array $fields ): array {
		if ( isset( $fields['billing']['billing_email'] ) ) {
			$fields['billing']['billing_email']['priority']                       = 26;
			$fields['billing']['billing_email']['class']                          = array( 'form-row-last' );
			$fields['billing']['billing_email']['custom_attributes']['inputmode'] = 'email';
		}
		foreach ( array( 'billing', 'shipping' ) as $g ) {
			if ( isset( $fields[ $g ][ $g . '_phone' ] ) ) {
				// WC_Countries::get_address_fields() hard-sets billing_phone after the locale merge; mirror the locale here.
				$fields[ $g ][ $g . '_phone' ]['label']                          = __( 'Mobile number', 'nabta' );
				$fields[ $g ][ $g . '_phone' ]['priority']                       = 25;
				$fields[ $g ][ $g . '_phone' ]['class']                          = array( 'form-row-first' );
				$fields[ $g ][ $g . '_phone' ]['custom_attributes']['inputmode'] = 'tel';
			}
			if ( isset( $fields[ $g ][ $g . '_address_2' ] ) ) {
				$fields[ $g ][ $g . '_address_2' ]['label_class'] = array(); // visible label, it sits beside the postcode.
			}
			if ( isset( $fields[ $g ][ $g . '_country' ] ) ) {
				// One allowed country: the select is fixed and visually hidden (checkout.css), so keep it out of the tab order.
				$fields[ $g ][ $g . '_country' ]['custom_attributes']['tabindex']    = '-1';
				$fields[ $g ][ $g . '_country' ]['custom_attributes']['aria-hidden'] = 'true';
			}
		}
		if ( isset( $fields['order']['order_comments'] ) ) {
			$fields['order']['order_comments']['custom_attributes']['rows'] = '3';
		}
		return $fields;
	},
	70
);

/* ---------- shipping-method cards (form column) ---------- */

/**
 * Radio cards for every package. Inputs keep WooCommerce's names/ids/classes so checkout.js collects and refreshes
 * them; the wrapper is replaced through the update_order_review fragment below.
 */
function nabta_checkout_shipping_methods_html(): string {
	$packages   = WC()->shipping()->get_packages();
	$chosen_all = (array) WC()->session->get( 'chosen_shipping_methods' );
	ob_start();
	echo '<div class="nabta-shipping-methods" data-nabta-shipping>';
	if ( empty( $packages ) ) {
		echo '<p class="nabta-shipping-methods__note">' . esc_html__( 'Enter your address to see the available shipping methods.', 'nabta' ) . '</p>';
	}
	$first = true;
	foreach ( $packages as $i => $package ) {
		$methods = isset( $package['rates'] ) && is_array( $package['rates'] ) ? $package['rates'] : array();
		$chosen  = isset( $chosen_all[ $i ] ) ? (string) $chosen_all[ $i ] : '';
		if ( count( $packages ) > 1 ) {
			echo '<h3 class="nabta-shipping-methods__pkg">' . wp_kses_post( (string) ( $package['package_name'] ?? '' ) ) . '</h3>';
		}
		if ( empty( $methods ) ) {
			echo '<p class="nabta-shipping-methods__note nabta-shipping-methods__note--empty">' . nabta_icon( 'info', array( 'size' => 16 ) ) . esc_html__( 'No shipping method is available for this address. Check the address or contact us.', 'nabta' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			continue;
		}
		$single = 1 === count( $methods );
		echo '<ul class="woocommerce-shipping-methods ship-cards"' . ( $first ? ' id="shipping_method"' : '' ) . '>';
		foreach ( $methods as $method ) {
			$input_id = sprintf( 'shipping_method_%1$d_%2$s', (int) $i, sanitize_title( $method->id ) );
			$selected = $single || $method->id === $chosen;
			echo '<li class="ship-card' . ( $single ? ' ship-card--single' : '' ) . ( $selected ? ' is-selected' : '' ) . '">';
			if ( $single ) {
				printf( '<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="%2$s" value="%3$s" class="shipping_method" />', (int) $i, esc_attr( $input_id ), esc_attr( $method->id ) );
			} else {
				printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="%2$s" value="%3$s" class="shipping_method ship-card__input" %4$s />', (int) $i, esc_attr( $input_id ), esc_attr( $method->id ), checked( $method->id, $chosen, false ) );
			}
			echo '<label for="' . esc_attr( $input_id ) . '" class="ship-card__label">';
			echo '<span class="ship-card__radio" aria-hidden="true"></span>';
			echo '<span class="ship-card__name">' . esc_html( $method->get_label() ) . '</span>';
			echo '<span class="ship-card__price">' . wp_kses_post( nabta_shipping_rate_price( $method ) ) . '</span>';
			echo '</label>';
			do_action( 'woocommerce_after_shipping_rate', $method, $i );
			echo '</li>';
		}
		echo '</ul>';
		$first = false;
	}
	echo '<p class="nabta-shipping-methods__note">' . esc_html__( 'Delivery time may vary by location and availability.', 'nabta' ) . '</p>';
	echo '</div>';
	return (string) ob_get_clean();
}

add_filter(
	'woocommerce_update_order_review_fragments',
	static function ( array $fragments ): array {
		if ( WC()->cart && WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) {
			$fragments['.nabta-shipping-methods'] = nabta_checkout_shipping_methods_html();
		}
		return $fragments;
	}
);

/**
 * Chosen rate per package for the read-only shipping row in the review table.
 *
 * @return array<int, array{label:string, price:string}>
 */
function nabta_checkout_chosen_shipping(): array {
	$rows       = array();
	$chosen_all = (array) WC()->session->get( 'chosen_shipping_methods' );
	foreach ( WC()->shipping()->get_packages() as $i => $package ) {
		$rates  = isset( $package['rates'] ) && is_array( $package['rates'] ) ? $package['rates'] : array();
		$chosen = isset( $chosen_all[ $i ] ) ? (string) $chosen_all[ $i ] : '';
		if ( '' !== $chosen && isset( $rates[ $chosen ] ) ) {
			$rows[] = array(
				'label' => (string) $rates[ $chosen ]->get_label(),
				'price' => nabta_shipping_rate_price( $rates[ $chosen ] ),
			);
		} else {
			$rows[] = array( 'label' => '', 'price' => '' );
		}
	}
	return $rows;
}

/* ---------- place-order button ---------- */

add_filter(
	'woocommerce_order_button_html',
	static fn( string $html ): string => str_replace( 'class="button alt', 'class="button button--primary button--block button--lg alt', $html )
);

/* ---------- JS strings ---------- */

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( wp_script_is( 'nabta-checkout', 'enqueued' ) ) {
			wp_localize_script(
				'nabta-checkout',
				'nabtaCheckout',
				array(
					'couponEmpty' => __( 'Enter a coupon code first.', 'nabta' ),
					'couponError' => __( 'Could not apply the coupon. Please try again.', 'nabta' ),
				)
			);
		}
	},
	30
);
