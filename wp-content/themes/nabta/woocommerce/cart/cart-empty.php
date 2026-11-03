<?php
/**
 * Empty cart page: steps + heading, then the theme empty state. The .wc-empty-cart-message wrapper is kept because
 * cart.js swaps the whole .woocommerce block for it when the last item is removed.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

/*
 * @hooked woocommerce_output_all_notices - 5
 * (wc_empty_cart_message is replaced by the empty state below; see inc/woocommerce-cart.php)
 */
do_action( 'woocommerce_cart_is_empty' );

nabta_cart_page_head();

$shop_url  = wc_get_page_id( 'shop' ) > 0 ? apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) : home_url( '/' );
$deals_url = wc_get_page_id( 'shop' ) > 0 ? add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) : '';
?>
<div class="wc-empty-cart-message">
	<div class="empty-state cart-empty-state">
		<?php echo nabta_icon( 'bag', array( 'size' => 56 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<h2><?php esc_html_e( 'Your cart is empty', 'nabta' ); ?></h2>
		<p><?php esc_html_e( 'Browse the store and add what you like; it will show up here.', 'nabta' ); ?></p>
		<div class="cart-empty-state__actions">
			<a class="button button--primary wc-backward" href="<?php echo esc_url( $shop_url ); ?>">
				<?php
				/**
				 * Filter "Return To Shop" text.
				 *
				 * @since 4.6.0
				 * @param string $default_text Default text.
				 */
				echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Start shopping', 'nabta' ) ) );
				?>
			</a>
			<?php if ( '' !== $deals_url ) : ?>
				<a class="button button--ghost" href="<?php echo esc_url( $deals_url ); ?>"><?php echo nabta_icon( 'tag', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'View deals', 'nabta' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>
