<?php
/**
 * View Order
 *
 * Shows the details of a particular order on the account page.
 *
 * Nabta: a summary card (number, date, status badge, total, payment method) replaces the status sentence; the
 * sentence filter is still applied and printed only when something customises it. Notes and the
 * woocommerce_view_order action (order details table, order-again) are unchanged.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/view-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.6.0
 */

defined( 'ABSPATH' ) || exit;

$notes = $order->get_customer_order_notes();

$nabta_default_sentence = sprintf(
	/* translators: 1: order number 2: order date 3: order status */
	esc_html__( 'Order #%1$s was placed on %2$s and is currently %3$s.', 'nabta' ),
	'<mark class="order-number">' . $order->get_order_number() . '</mark>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'<mark class="order-date">' . wc_format_datetime( $order->get_date_created() ) . '</mark>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'<mark class="order-status">' . wc_get_order_status_name( $order->get_status() ) . '</mark>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
);
/**
 * Filter to modify order details status text.
 *
 * @param string $order_status The order status text.
 *
 * @since 10.1.0
 */
$nabta_sentence = apply_filters( 'woocommerce_order_details_status', $nabta_default_sentence, $order );
?>
<a class="account__back" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php echo nabta_icon( 'arrow-start', array( 'size' => 16 ) ); ?><?php esc_html_e( 'Back to orders', 'nabta' ); ?></a>

<div class="order-view">
	<dl class="order-view__facts">
		<div class="order-view__fact">
			<dt><?php esc_html_e( 'Order number', 'nabta' ); ?></dt>
			<dd class="order-view__num"><?php echo esc_html( '#' . $order->get_order_number() ); ?></dd>
		</div>
		<div class="order-view__fact">
			<dt><?php esc_html_e( 'Date', 'nabta' ); ?></dt>
			<dd><time datetime="<?php echo esc_attr( $order->get_date_created() ? $order->get_date_created()->date( 'c' ) : '' ); ?>"><?php echo esc_html( $order->get_date_created() ? wc_format_datetime( $order->get_date_created() ) : '' ); ?></time></dd>
		</div>
		<div class="order-view__fact">
			<dt><?php esc_html_e( 'Status', 'nabta' ); ?></dt>
			<dd><?php echo nabta_order_status_badge( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
		</div>
		<div class="order-view__fact">
			<dt><?php esc_html_e( 'Total', 'nabta' ); ?></dt>
			<dd class="price"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></dd>
		</div>
		<?php if ( $order->get_payment_method_title() ) : ?>
			<div class="order-view__fact">
				<dt><?php esc_html_e( 'Payment method', 'nabta' ); ?></dt>
				<dd><?php echo esc_html( $order->get_payment_method_title() ); ?></dd>
			</div>
		<?php endif; ?>
	</dl>
	<?php if ( $nabta_sentence !== $nabta_default_sentence ) : ?>
		<p class="order-view__lead"><?php echo wp_kses_post( $nabta_sentence ); ?></p>
	<?php endif; ?>
</div>

<?php if ( $notes ) : ?>
	<h2 class="order-view__subtitle"><?php esc_html_e( 'Order updates', 'nabta' ); ?></h2>
	<ol class="woocommerce-OrderUpdates commentlist notes order-notes">
		<?php foreach ( $notes as $note ) : ?>
		<li class="woocommerce-OrderUpdate comment note">
			<div class="woocommerce-OrderUpdate-inner comment_container">
				<div class="woocommerce-OrderUpdate-text comment-text">
					<p class="woocommerce-OrderUpdate-meta meta"><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $note->comment_date ) ) ); ?></p>
					<div class="woocommerce-OrderUpdate-description description">
						<?php echo wp_kses_post( wpautop( wptexturize( $note->comment_content ) ) ); ?>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>
		</li>
		<?php endforeach; ?>
	</ol>
<?php endif; ?>

<?php do_action( 'woocommerce_view_order', $order_id ); ?>
