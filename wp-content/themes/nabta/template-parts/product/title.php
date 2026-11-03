<?php
/**
 * Buy-box head: product title with the share button at the inline end.
 * Share uses the Web Share API when available (product.js), otherwise app.js copies the link (data-nabta-copy).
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
?>
<div class="product__head">
	<h1 class="product_title entry-title"><?php echo esc_html( $product->get_name() ); ?></h1>
	<button type="button" class="icon-btn product__share" data-nabta-share data-nabta-copy="<?php echo esc_url( $product->get_permalink() ); ?>" data-share-title="<?php echo esc_attr( $product->get_name() ); ?>" aria-label="<?php esc_attr_e( 'Share', 'nabta' ); ?>" title="<?php esc_attr_e( 'Share', 'nabta' ); ?>"><?php echo nabta_icon( 'share', array( 'size' => 20 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
</div>
