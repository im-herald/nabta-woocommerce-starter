<?php
/**
 * Mini-cart drawer. Its body is the WooCommerce mini-cart fragment, so adds/removes update it in place.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'woocommerce_mini_cart' ) ) {
	return;
}
?>
<dialog class="drawer drawer--end" id="mini-cart" aria-labelledby="mini-cart-title" data-nabta-dialog>
	<div class="drawer__panel">
		<header class="drawer__head">
			<h2 class="drawer__title" id="mini-cart-title"><?php esc_html_e( 'Your cart', 'nabta' ); ?></h2>
			<button type="button" class="icon-btn drawer__close" data-nabta-close aria-label="<?php esc_attr_e( 'Close', 'nabta' ); ?>"><?php echo nabta_icon( 'close', array( 'size' => 22 ) ); ?></button>
		</header>
		<div class="drawer__body">
			<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
		</div>
	</div>
</dialog>
