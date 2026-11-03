<?php
/**
 * Mobile sticky buy bar (hidden until the CTA row scrolls out; product.js toggles it). Sits above the bottom nav.
 * Its button re-uses the real add-to-cart button, so variation selection and validation stay with WooCommerce.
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
<div class="product-sticky" data-nabta-sticky hidden>
	<div class="container product-sticky__row">
		<?php echo $product->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'product-sticky__thumb', 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="product-sticky__info">
			<span class="product-sticky__name"><?php echo esc_html( $product->get_name() ); ?></span>
			<span class="product-sticky__price price<?php echo $product->is_on_sale() ? ' price--sale' : ''; ?>" data-nabta-sticky-price><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		</div>
		<button type="button" class="button button--primary product-sticky__btn" data-nabta-sticky-add data-needs="<?php esc_attr_e( 'Choose the options first', 'nabta' ); ?>"><?php echo nabta_icon( 'bag', array( 'size' => 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $product->single_add_to_cart_text() ); ?></span></button>
	</div>
</div>
