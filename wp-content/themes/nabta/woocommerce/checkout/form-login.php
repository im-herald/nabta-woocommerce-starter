<?php
/**
 * Checkout login reminder: a native disclosure ("Have an account? Log in") holding the WooCommerce login form.
 * Opens automatically after a failed login attempt. Rendered above form.checkout by checkout/form-checkout.php.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.0.0
 */

defined( 'ABSPATH' ) || exit;

$registration_at_checkout   = WC_Checkout::instance()->is_registration_enabled();
$login_reminder_at_checkout = 'yes' === get_option( 'woocommerce_enable_checkout_login_reminder' );

if ( is_user_logged_in() || ! $login_reminder_at_checkout ) {
	return;
}

// Always show the form after a login attempt.
$show_form = isset( $_POST['login'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
?>
<details class="checkout-login"<?php echo $show_form ? ' open' : ''; ?> data-nabta-login>
	<summary class="checkout-login__summary">
		<?php echo nabta_icon( 'user', array( 'size' => 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span><?php echo wp_kses_post( apply_filters( 'woocommerce_checkout_login_message', esc_html__( 'Have an account? Log in', 'nabta' ) ) ); ?></span>
		<?php echo nabta_icon( 'chevron-down', array( 'size' => 18, 'class' => 'checkout-login__chev' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</summary>
	<div class="checkout-login__body">
		<?php if ( $registration_at_checkout ) : ?>
			<p class="checkout-login__hint"><?php esc_html_e( 'Log in to use your saved address and follow your orders from your account. New here? Just continue below.', 'nabta' ); ?></p>
		<?php endif; ?>
		<?php
		woocommerce_login_form(
			array(
				'message'  => '',
				'redirect' => wc_get_checkout_url(),
				'hidden'   => false,
			)
		);
		?>
	</div>
</details>
