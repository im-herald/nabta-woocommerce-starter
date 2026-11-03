<?php
/**
 * My Account presentation hooks: auth shell (logged-out login / registration / lost password),
 * account navigation icons, order status badges, endpoint housekeeping and the wishlist page assets.
 *
 * Templates live in woocommerce/myaccount/* and woocommerce/ti-*.php; styles in assets/css/account.css
 * and assets/css/wishlist.css; behaviour in assets/js/account.js.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

/* ---------- auth shell (brand panel + form column) ---------- */

/**
 * Open the split auth card. $args: variant (login|lost|reset|sent).
 */
function nabta_auth_shell_open( array $args = array() ): void {
	get_template_part( 'template-parts/account/auth-shell', 'start', $args );
}

function nabta_auth_shell_close(): void {
	get_template_part( 'template-parts/account/auth-shell', 'end' );
}

/**
 * Registration tab is active on ?action=register, on #register deep links (JS) and after a failed registration POST.
 */
function nabta_auth_register_active(): bool {
	if ( 'yes' !== get_option( 'woocommerce_enable_myaccount_registration' ) ) {
		return false;
	}
	// phpcs:disable WordPress.Security.NonceVerification -- read-only UI state; WooCommerce verifies the form nonces.
	if ( isset( $_POST['register'] ) ) {
		return true;
	}
	return isset( $_GET['action'] ) && 'register' === sanitize_key( wp_unslash( (string) $_GET['action'] ) );
	// phpcs:enable
}

// Notices are printed inside the form column by the auth templates, not above the card.
add_action(
	'init',
	static function (): void {
		remove_action( 'woocommerce_before_customer_login_form', 'woocommerce_output_all_notices', 10 );
		remove_action( 'woocommerce_before_lost_password_form', 'woocommerce_output_all_notices', 10 );
		remove_action( 'woocommerce_before_reset_password_form', 'woocommerce_output_all_notices', 10 );
	},
	20
);

/* ---------- navigation ---------- */

/**
 * Icon name for an account endpoint (falls back to a generic chevron).
 */
function nabta_account_nav_icon( string $endpoint ): string {
	$map = array(
		'dashboard'           => 'grid',
		'orders'              => 'package',
		'downloads'           => 'file',
		'edit-address'        => 'pin',
		'payment-methods'     => 'card',
		'edit-account'        => 'settings',
		'wishlist'            => 'heart',
		'stock-notifications' => 'bell',
		'customer-logout'     => 'logout',
	);
	return $map[ $endpoint ] ?? 'chevron-end';
}

// No gateway stores payment tokens (cash on delivery only): never show the endpoint, even if a gateway adds it later.
add_filter(
	'woocommerce_account_menu_items',
	static function ( array $items ): array {
		unset( $items['payment-methods'] );
		return $items;
	},
	20
);

/**
 * Title shown above the account content for the current endpoint.
 */
function nabta_account_page_title(): string {
	$endpoint = function_exists( 'WC' ) && WC()->query ? (string) WC()->query->get_current_endpoint() : '';
	if ( '' === $endpoint || 'dashboard' === $endpoint ) {
		return __( 'My account', 'nabta' );
	}
	$title = WC()->query->get_endpoint_title( $endpoint );
	return '' !== $title ? $title : __( 'My account', 'nabta' );
}

/* ---------- orders ---------- */

/**
 * Order status as a tinted badge. Tone is derived from the status, wording from WooCommerce.
 */
function nabta_order_status_badge( WC_Order $order ): string {
	$status = $order->get_status();
	$tones  = array(
		'completed'  => 'ok',
		'processing' => 'info',
		'on-hold'    => 'warn',
		'pending'    => 'warn',
		'cancelled'  => 'muted',
		'refunded'   => 'muted',
		'failed'     => 'danger',
		'draft'      => 'muted',
	);
	$tone = $tones[ $status ] ?? 'muted';
	return '<span class="order-status order-status--' . esc_attr( $status ) . ' order-status--tone-' . esc_attr( $tone ) . '"><span class="order-status__dot" aria-hidden="true"></span>' . esc_html( wc_get_order_status_name( $status ) ) . '</span>';
}

/* ---------- edit address: back link ---------- */

add_action(
	'woocommerce_before_edit_account_address_form',
	static function (): void {
		global $wp;
		$load = isset( $wp->query_vars['edit-address'] ) ? wc_edit_address_i18n( sanitize_title( (string) $wp->query_vars['edit-address'] ), true ) : '';
		if ( '' === $load ) {
			return;
		}
		echo '<a class="account__back" href="' . esc_url( wc_get_endpoint_url( 'edit-address' ) ) . '">' . nabta_icon( 'arrow-start', array( 'size' => 16 ) ) . esc_html__( 'Back to addresses', 'nabta' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- icon helper escapes.
	},
	5
);

/* ---------- wishlist page assets ---------- */

/**
 * The TI Wishlist page template is replaced by the theme's grid, so the plugin's unlayered stylesheet
 * (and its icon webfont) leaves on that page only; feedback dialogs are replaced by the theme toast in account.js.
 */
function nabta_is_wishlist_page(): bool {
	return isset( $GLOBALS['post'] ) && $GLOBALS['post'] instanceof WP_Post && has_shortcode( (string) $GLOBALS['post']->post_content, 'ti_wishlistsview' );
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$is_account  = function_exists( 'is_account_page' ) && is_account_page();
		$is_wishlist = nabta_is_wishlist_page();
		if ( ! $is_account && ! $is_wishlist ) {
			return;
		}
		if ( $is_wishlist ) {
			foreach ( array( 'tinvwl', 'tinvwl-theme', 'tinvwl-webfont', 'tinvwl-webfont-font' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
			if ( ! wp_script_is( 'nabta-account', 'enqueued' ) && file_exists( NABTA_DIR . '/assets/js/account.js' ) ) {
				wp_enqueue_script( 'nabta-account', NABTA_URI . '/assets/js/account.js', array( 'nabta-app' ), nabta_asset_ver( 'js/account.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			}
		}
		if ( wp_script_is( 'nabta-account', 'enqueued' ) ) {
			wp_localize_script(
				'nabta-account',
				'nabtaAccount',
				array(
					// Registration pre-check in account.js mirrors Nabta_Localization::is_valid_phone(); the server validates again.
					'phonePattern' => '^01[0125][0-9]{8}$',
					'i18n'         => array(
						'wishlistRemoved' => __( 'Removed from your wishlist', 'nabta' ),
						'wishlistAdded'   => __( 'Added to your wishlist', 'nabta' ),
						'cartAdded'       => __( 'Added to your cart', 'nabta' ),
						'error'           => __( 'Something went wrong. Please try again.', 'nabta' ),
						'viewCart'        => __( 'View cart', 'nabta' ),
						/* translators: %s: field label */
						'required'        => __( '%s is a required field.', 'nabta' ),
						'email'           => __( 'Enter a valid e-mail address.', 'nabta' ),
						'phone'           => __( 'Enter an Egyptian mobile number (11 digits starting with 010, 011, 012 or 015).', 'nabta' ),
					),
				)
			);
		}
	},
	30
);
