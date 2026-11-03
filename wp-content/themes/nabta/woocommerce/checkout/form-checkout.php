<?php
/**
 * Checkout form: page head (steps, title, back link), login reminder, then ONE form.checkout laid out as two columns:
 * the form column (delivery details, shipping address, shipping-method cards, payment tiles, terms) and the sticky
 * summary column (review table, coupon, place-order button). Every hook of the WooCommerce template is kept.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

$nabta_order_button_text = apply_filters( 'woocommerce_order_button_text', __( 'Place order', 'woocommerce' ) );
$nabta_needs_shipping    = WC()->cart->needs_shipping() && WC()->cart->show_shipping();
?>
<header class="checkout-head">
	<?php nabta_checkout_steps( 2 ); ?>
	<div class="checkout-head__row">
		<h1 class="page-title checkout-head__title"><?php esc_html_e( 'Complete your order', 'nabta' ); ?></h1>
		<a class="checkout-head__back" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo nabta_icon( 'arrow-start', array( 'size' => 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Back to cart', 'nabta' ); ?></a>
	</div>
</header>

<?php woocommerce_checkout_login_form(); ?>

<form name="checkout" method="post" class="checkout woocommerce-checkout nabta-checkout__form" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">

	<div class="nabta-checkout__main">

		<a class="checkout-peek" href="#order_review_heading">
			<span><?php esc_html_e( 'Order total', 'nabta' ); ?></span>
			<strong data-nabta-total><?php echo wp_kses_post( WC()->cart->get_total() ); ?></strong>
		</a>

		<?php if ( $checkout->get_checkout_fields() ) : ?>

			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

			<div class="col2-set" id="customer_details">
				<div class="col-1">
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
				</div>

				<div class="col-2">
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</div>
			</div>

			<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

		<?php endif; ?>

		<?php if ( $nabta_needs_shipping ) : ?>
			<section class="checkout-section checkout-section--shipping" aria-labelledby="nabta-shipping-title">
				<h2 class="checkout-section__title" id="nabta-shipping-title"><?php echo nabta_icon( 'truck' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Shipping method', 'nabta' ); ?></h2>
				<?php echo nabta_checkout_shipping_methods_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?>
			</section>
		<?php endif; ?>

		<section class="checkout-section checkout-section--payment" aria-labelledby="nabta-payment-title">
			<h2 class="checkout-section__title" id="nabta-payment-title"><?php echo nabta_icon( 'wallet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Payment method', 'nabta' ); ?></h2>
			<p class="checkout-section__hint"><?php esc_html_e( 'Choose how you want to pay.', 'nabta' ); ?></p>
			<?php woocommerce_checkout_payment(); ?>
		</section>

		<div class="checkout-section checkout-section--terms">
			<?php wc_get_template( 'checkout/terms.php' ); ?>
		</div>

	</div>

	<aside class="nabta-checkout__aside">
		<div class="checkout-summary">

			<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

			<div class="checkout-summary__head">
				<h2 id="order_review_heading" class="checkout-summary__title"><?php esc_html_e( 'Order summary', 'nabta' ); ?></h2>
				<a class="checkout-summary__edit" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo nabta_icon( 'cart', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Edit cart', 'nabta' ); ?></a>
			</div>

			<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action( 'woocommerce_checkout_order_review' ); ?>
			</div>

			<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

			<?php nabta_coupon_block( 'checkout' ); ?>

			<div class="nabta-place-order">
				<?php do_action( 'woocommerce_review_order_before_submit' ); ?>

				<?php echo apply_filters( 'woocommerce_order_button_html', '<button type="submit" class="button alt' . esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ) . '" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $nabta_order_button_text ) . '" data-value="' . esc_attr( $nabta_order_button_text ) . '">' . esc_html( $nabta_order_button_text ) . '</button>' ); // @codingStandardsIgnoreLine ?>

				<?php do_action( 'woocommerce_review_order_after_submit' ); ?>
			</div>

		</div>
	</aside>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
