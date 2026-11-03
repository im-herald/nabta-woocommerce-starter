<?php
/**
 * Price block: core price html (sale = <ins> first, struck <del> second) plus the computed discount chip and
 * the sale end date. product.js swaps the content per variation and restores it on reset.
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
$on_sale = $product->is_on_sale();
$chip    = $on_sale ? nabta_sale_chip( $product ) : '';
$ends    = $on_sale ? nabta_sale_ends( $product ) : '';
?>
<div class="product__pricing">
	<div class="product__price price<?php echo $on_sale ? ' price--sale' : ''; ?>" data-nabta-price><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
	<div class="product__deal" data-nabta-deal data-off="<?php echo esc_attr__( '%d%% off', 'nabta' ); ?>"<?php echo ( '' === $chip && '' === $ends ) ? ' hidden' : ''; ?>>
		<?php echo '' !== $chip ? $chip : '<span class="sale-chip" hidden></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes. ?>
		<?php echo $ends; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes. ?>
	</div>
</div>
