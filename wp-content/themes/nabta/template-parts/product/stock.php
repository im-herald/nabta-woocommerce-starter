<?php
/**
 * Stock badge (honest: in / only N left / out / backorder). For variable products product.js replaces it with the
 * selected variation's availability and restores it on reset.
 *
 * @package Nabta
 *
 * @var array $args {product: WC_Product}
 */

defined( 'ABSPATH' ) || exit;

$product = $args['product'] ?? null;
if ( ! $product instanceof WC_Product ) {
	return;
}
$low = max( 3, (int) get_option( 'woocommerce_notify_low_stock_amount', 3 ) );
?>
<div class="product__stock" data-nabta-stock data-low="<?php echo (int) $low; ?>" data-out="<?php esc_attr_e( 'Out of stock', 'nabta' ); ?>"><?php echo nabta_stock_badge( $product, 'product__stock-badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes. ?></div>
