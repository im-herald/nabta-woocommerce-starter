<?php
/**
 * Order Sidebar Partial (HPOS-safe: wc_get_orders / WC_Order getters only).
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$woochat_session = $conversation_data['session'];
?>
<aside class="woochat-conversation__sidebar">
	<h3><?php esc_html_e( 'Order history', 'woochat' ); ?></h3>
	<div class="woochat-conversation__orders">
		<?php if ( ! empty( $conversation_data['orders'] ) ) : ?>
			<?php foreach ( $conversation_data['orders'] as $order_data ) : ?>
				<?php
				$order_obj = is_a( $order_data, 'WC_Order' ) ? $order_data : wc_get_order( $order_data );
				if ( ! $order_obj ) {
					continue;
				}
				?>
				<div class="woochat-conversation__order">
					<div class="woochat-conversation__order-header" role="button" tabindex="0" aria-expanded="false">
						<span>#<?php echo esc_html( $order_obj->get_order_number() ); ?></span>
						<span><?php echo esc_html( wc_format_datetime( $order_obj->get_date_created() ) ); ?></span>
						<span class="woochat-conversation__order-status"><?php echo esc_html( wc_get_order_status_name( $order_obj->get_status() ) ); ?></span>
						<span><?php echo wp_kses_post( $order_obj->get_formatted_order_total() ); ?></span>
					</div>
					<div class="woochat-conversation__order-details" style="display:none;">
						<?php foreach ( $order_obj->get_items() as $item ) : ?>
							<div class="woochat-conversation__order-item">
								<span><?php echo esc_html( $item->get_name() ); ?></span>
								<span>×<?php echo esc_html( $item->get_quantity() ); ?></span>
							</div>
						<?php endforeach; ?>
						<div class="woochat-conversation__order-item">
							<span><?php esc_html_e( 'Payment', 'woochat' ); ?></span>
							<span><?php echo esc_html( $order_obj->get_payment_method_title() ); ?></span>
						</div>
						<?php if ( $order_obj->get_shipping_method() ) : ?>
							<div class="woochat-conversation__order-item">
								<span><?php esc_html_e( 'Shipping method', 'woochat' ); ?></span>
								<span><?php echo esc_html( $order_obj->get_shipping_method() ); ?></span>
							</div>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $conversation_data['order_cards_enabled'] ) && 'closed' !== $woochat_session->status ) : ?>
						<button type="button" class="button woochat-conversation__btn-send-card" data-order-id="<?php echo esc_attr( $order_obj->get_id() ); ?>">
							<?php esc_html_e( 'Send confirmation card', 'woochat' ); ?>
						</button>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		<?php elseif ( ! $woochat_session->user_id ) : ?>
			<p><?php esc_html_e( 'Order history is unavailable for guest customers.', 'woochat' ); ?></p>
			<?php if ( ! empty( $woochat_session->guest_email ) ) : ?>
				<p>
					<?php
					/* translators: %s: e-mail address */
					echo esc_html( sprintf( __( 'Guest e-mail: %s. Orders placed with this e-mail are matched for confirmation cards.', 'woochat' ), $woochat_session->guest_email ) );
					?>
				</p>
			<?php endif; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No order history available.', 'woochat' ); ?></p>
		<?php endif; ?>
	</div>
</aside>
