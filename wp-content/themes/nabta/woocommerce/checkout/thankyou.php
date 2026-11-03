<?php
/**
 * Order received: step indicator (all done), a success card with the order facts and next actions, the gateway's
 * instructions (COD: real text from its settings), then WooCommerce's order details and addresses. Failed orders get
 * the same frame with the pay-again actions.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 11.2.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="woocommerce-order nabta-order">

	<?php
	if ( $order ) :

		do_action( 'woocommerce_before_thankyou', $order->get_id() );

		nabta_checkout_steps( 3 );
		?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>

			<?php
			$default_order_failed_text = esc_html__( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce' );

			/**
			 * Filters the message shown when an order has failed.
			 *
			 * @param string   $message The failed order message.
			 * @param WC_Order $order   The failed order.
			 *
			 * @since 11.2.0
			 */
			$order_failed_text = apply_filters( 'woocommerce_thankyou_order_failed_text', $default_order_failed_text, $order );
			$order_failed_text = is_string( $order_failed_text ) ? $order_failed_text : $default_order_failed_text;
			?>

			<section class="order-hero order-hero--failed">
				<?php echo nabta_icon( 'alert', array( 'size' => 44, 'class' => 'order-hero__icon' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<h1 class="order-hero__title"><?php esc_html_e( 'Your order could not be completed', 'nabta' ); ?></h1>
				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php echo wp_kses_post( $order_failed_text ); ?></p>

				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions order-hero__actions">
					<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="button button--primary pay"><?php esc_html_e( 'Pay', 'woocommerce' ); ?></a>
					<?php if ( is_user_logged_in() ) : ?>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="button button--ghost pay"><?php esc_html_e( 'My account', 'nabta' ); ?></a>
					<?php endif; ?>
				</p>
			</section>

		<?php else : ?>

			<section class="order-hero">
				<?php echo nabta_icon( 'check-circle', array( 'size' => 48, 'class' => 'order-hero__icon' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

				<?php wc_get_template( 'checkout/order-received.php', array( 'order' => $order ) ); ?>

				<ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details order-facts">

					<li class="woocommerce-order-overview__order order">
						<span><?php esc_html_e( 'Order number', 'nabta' ); ?></span>
						<strong><?php echo $order->get_order_number(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					</li>

					<li class="woocommerce-order-overview__date date">
						<span><?php esc_html_e( 'Date', 'nabta' ); ?></span>
						<strong><?php echo wc_format_datetime( $order->get_date_created() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					</li>

					<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email() ) : ?>
						<li class="woocommerce-order-overview__email email">
							<span><?php esc_html_e( 'E-mail', 'nabta' ); ?></span>
							<strong dir="ltr"><?php echo $order->get_billing_email(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
						</li>
					<?php endif; ?>

					<li class="woocommerce-order-overview__total total">
						<span><?php esc_html_e( 'Total', 'nabta' ); ?></span>
						<strong><?php echo $order->get_formatted_order_total(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					</li>

					<?php if ( $order->get_payment_method_title() ) : ?>
						<li class="woocommerce-order-overview__payment-method method">
							<span><?php esc_html_e( 'Payment method', 'nabta' ); ?></span>
							<strong><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
						</li>
					<?php endif; ?>

					<?php if ( $order->get_shipping_method() ) : ?>
						<li class="woocommerce-order-overview__shipping-method shipping">
							<span><?php esc_html_e( 'Shipping method', 'nabta' ); ?></span>
							<strong><?php echo esc_html( $order->get_shipping_method() ); ?></strong>
						</li>
					<?php endif; ?>

				</ul>

				<div class="order-hero__actions">
					<?php if ( '' !== nabta_page_url( 'order-tracking' ) ) : ?>
						<a class="button button--primary" href="<?php echo esc_url( nabta_page_url( 'order-tracking' ) ); ?>"><?php echo nabta_icon( 'package', array( 'size' => 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Track your order', 'nabta' ); ?></a>
					<?php endif; ?>
					<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() ) : ?>
						<a class="button button--ghost" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php esc_html_e( 'View order', 'nabta' ); ?></a>
					<?php endif; ?>
					<a class="button button--ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Continue shopping', 'nabta' ); ?></a>
				</div>

				<?php if ( (bool) nabta_theme_brand( 'demo_mode', false ) && '' !== (string) nabta_theme_brand( 'demo_notice', '' ) ) : ?>
					<p class="nabta-demo-notice"><?php echo nabta_icon( 'info', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( (string) nabta_theme_brand( 'demo_notice', '' ) ); ?></p>
				<?php endif; ?>
			</section>

		<?php endif; ?>

		<?php
		ob_start();
		do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() );
		$nabta_instructions = trim( (string) ob_get_clean() );
		if ( '' !== $nabta_instructions ) :
			?>
			<section class="order-box order-box--instructions">
				<h2 class="order-box__title"><?php echo nabta_icon( 'cash' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Payment instructions', 'nabta' ); ?></h2>
				<?php echo $nabta_instructions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- gateway output, escaped by the gateway. ?>
			</section>
		<?php endif; ?>

		<div class="order-columns">
			<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
		</div>

	<?php else : ?>

		<section class="order-hero">
			<?php echo nabta_icon( 'check-circle', array( 'size' => 48, 'class' => 'order-hero__icon' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>
		</section>

	<?php endif; ?>

</div>
