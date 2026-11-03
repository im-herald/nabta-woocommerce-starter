<?php
/**
 * Cart page hooks: page head with the step indicator, summary wiring, proceed button, cross-sells placement,
 * nonce-checked "empty the cart" action, shared coupon block and shipping-rate price helper.
 *
 * Markup contracts kept for WooCommerce's cart.js: .woocommerce-cart-form, .woocommerce-cart-form__contents,
 * .cart_item, .product-remove > a, input.qty, button[name="update_cart"], .cart_totals, .woocommerce-notices-wrapper
 * (the first one on the page receives AJAX notices) and .wc-empty-cart-message inside the empty template.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

/* ---------- hook rearrangement ---------- */

// Notices print inside the summary column (cart/cart.php) so coupon feedback lands next to the coupon field.
remove_action( 'woocommerce_before_cart', 'woocommerce_output_all_notices', 10 );
// The empty-cart template renders the theme empty state itself (it keeps the .wc-empty-cart-message contract).
remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
// Cross-sells go under the two columns, never inside the summary.
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
add_action( 'woocommerce_after_cart', 'woocommerce_cross_sell_display', 5 );
add_filter( 'woocommerce_cross_sells_columns', static fn() => 4 );
// Proceed button in the theme vocabulary (+ a quiet "continue shopping" link).
remove_action( 'woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20 );
add_action( 'woocommerce_proceed_to_checkout', 'nabta_cart_proceed_button', 20 );

/**
 * The cart page already shows the items, so WooCommerce's "“X” has been added to your cart. [View cart]" notices
 * (queued by non-AJAX add-to-cart links and printed on the next page) are dropped before wc_print_notices() runs.
 * They are recognised by their "wc-forward" button (View cart / Continue shopping); every other success notice
 * (removed + undo, coupon applied, cart emptied) is kept.
 */
add_action(
	'template_redirect',
	static function (): void {
		if ( ! function_exists( 'is_cart' ) || ! is_cart() || ! function_exists( 'wc_get_notices' ) || ! WC()->session ) {
			return;
		}
		$success = wc_get_notices( 'success' );
		if ( empty( $success ) || ! is_array( $success ) ) {
			return;
		}
		$kept = array_values(
			array_filter(
				$success,
				static function ( $notice ): bool {
					$html = is_array( $notice ) ? (string) ( $notice['notice'] ?? '' ) : (string) $notice;
					return false === strpos( $html, 'wc-forward' );
				}
			)
		);
		if ( count( $kept ) !== count( $success ) ) {
			$all            = wc_get_notices();
			$all['success'] = $kept;
			wc_set_notices( $all );
		}
	},
	20
);

/* ---------- page head ---------- */

/**
 * Item-count chip; also a cart fragment so the H1 stays in sync after AJAX updates. An empty cart keeps the element
 * (it is the fragment target) but hides it: "no items" beside the title says nothing the empty state does not.
 */
function nabta_cart_count_chip(): string {
	$count = nabta_cart_count();
	if ( $count < 1 ) {
		return '<span class="chip cart-head__count" hidden></span>';
	}
	/* translators: %d: number of items in the cart */
	return '<span class="chip cart-head__count">' . esc_html( sprintf( _n( '%d item', '%d items', $count, 'nabta' ), $count ) ) . '</span>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	static function ( array $fragments ): array {
		$fragments['.cart-head__count'] = nabta_cart_count_chip();
		return $fragments;
	},
	20
);

/**
 * Steps + H1 + count (+ "empty the cart" when there is something to empty). Used by cart.php and cart-empty.php.
 */
function nabta_cart_page_head(): void {
	$count = nabta_cart_count();
	nabta_checkout_steps( 1 );
	echo '<header class="page-head cart-head">';
	echo '<h1 class="page-title cart-head__title">' . esc_html__( 'Cart', 'nabta' ) . ' ' . nabta_cart_count_chip() . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper.
	if ( $count > 0 ) {
		echo '<button type="button" class="cart-head__empty" data-nabta-drawer="nabta-empty-cart" aria-controls="nabta-empty-cart" aria-expanded="false">' . nabta_icon( 'trash', array( 'size' => 16 ) ) . esc_html__( 'Empty the cart', 'nabta' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</header>';
}

/* ---------- proceed button ---------- */

function nabta_cart_proceed_button(): void {
	echo '<a href="' . esc_url( wc_get_checkout_url() ) . '" class="checkout-button button button--primary button--block button--lg wc-forward">' . esc_html__( 'Proceed to checkout', 'nabta' ) . nabta_icon( 'arrow-end', array( 'size' => 18 ) ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '" class="button button--ghost button--block cart-summary__continue">' . esc_html__( 'Continue shopping', 'nabta' ) . '</a>';
}

/* ---------- empty the cart (nonce-checked GET, like WooCommerce's own remove/undo links) ---------- */

function nabta_cart_empty_url(): string {
	return wp_nonce_url( add_query_arg( 'nabta_empty_cart', '1', wc_get_cart_url() ), 'nabta-empty-cart' );
}

add_action(
	'template_redirect',
	static function (): void {
		if ( empty( $_GET['nabta_empty_cart'] ) || ! function_exists( 'WC' ) || ! WC()->cart ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- verified below.
			return;
		}
		$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( wp_verify_nonce( $nonce, 'nabta-empty-cart' ) ) {
			WC()->cart->empty_cart();
			wc_add_notice( __( 'Your cart was emptied.', 'nabta' ), 'notice' );
		}
		wp_safe_redirect( wc_get_cart_url() );
		exit;
	}
);

/**
 * Confirmation dialog (the shared drawer component, centred by cart.css). Opened by the head button via app.js.
 */
function nabta_cart_empty_dialog(): void {
	?>
	<dialog class="drawer nabta-confirm" id="nabta-empty-cart" aria-labelledby="nabta-empty-cart-title" data-nabta-dialog>
		<div class="drawer__panel">
			<div class="nabta-confirm__body">
				<h2 class="drawer__title" id="nabta-empty-cart-title"><?php esc_html_e( 'Remove all items from your cart?', 'nabta' ); ?></h2>
				<p><?php esc_html_e( 'This cannot be undone, but you can add the products again from the store.', 'nabta' ); ?></p>
				<div class="nabta-confirm__actions">
					<button type="button" class="button button--ghost" data-nabta-close><?php esc_html_e( 'Cancel', 'nabta' ); ?></button>
					<a class="button button--danger" href="<?php echo esc_url( nabta_cart_empty_url() ); ?>"><?php echo nabta_icon( 'trash', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Yes, empty the cart', 'nabta' ); ?></a>
				</div>
			</div>
		</div>
	</dialog>
	<?php
}

/* ---------- shared helpers (cart + checkout) ---------- */

/**
 * Coupon field inside the summary. Not a <form>: cart.js / checkout.js (theme) post to wc-ajax apply_coupon with the
 * WooCommerce nonce and then ask WooCommerce to re-render, so it can live inside the checkout form.
 */
function nabta_coupon_block( string $context ): void {
	if ( ! wc_coupons_enabled() ) {
		return;
	}
	$id = 'nabta-coupon-' . sanitize_key( $context );
	?>
	<div class="nabta-coupon" data-nabta-coupon="<?php echo esc_attr( $context ); ?>">
		<label class="nabta-coupon__label" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Have a coupon?', 'nabta' ); ?></label>
		<div class="nabta-coupon__row">
			<input type="text" id="<?php echo esc_attr( $id ); ?>" class="input-text nabta-coupon__input" data-nabta-coupon-code placeholder="<?php esc_attr_e( 'Coupon code', 'nabta' ); ?>" autocomplete="off" autocapitalize="characters" spellcheck="false" dir="ltr">
			<button type="button" class="button button--dark nabta-coupon__btn" data-nabta-coupon-apply><?php esc_html_e( 'Apply', 'nabta' ); ?></button>
		</div>
		<div class="nabta-coupon__msg" data-nabta-coupon-msg aria-live="polite"></div>
	</div>
	<?php
}

/**
 * Price of a shipping rate as shown in the radio cards: the real cost, or "Free" when it costs nothing.
 */
function nabta_shipping_rate_price( WC_Shipping_Rate $method ): string {
	$cost = (float) $method->cost;
	if ( $cost <= 0 ) {
		return esc_html__( 'Free', 'nabta' );
	}
	$amount = WC()->cart->display_prices_including_tax() ? $cost + (float) $method->get_shipping_tax() : $cost;
	return wc_price( $amount );
}

/* ---------- JS strings ---------- */

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( wp_script_is( 'nabta-cart', 'enqueued' ) ) {
			wp_localize_script(
				'nabta-cart',
				'nabtaCart',
				array(
					'undo'        => __( 'Undo', 'nabta' ),
					'couponEmpty' => __( 'Enter a coupon code first.', 'nabta' ),
					'couponError' => __( 'Could not apply the coupon. Please try again.', 'nabta' ),
				)
			);
		}
	},
	30
);
