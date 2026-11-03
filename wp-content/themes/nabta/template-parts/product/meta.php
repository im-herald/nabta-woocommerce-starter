<?php
/**
 * Compact meta line: category links, brand link, SKU (only when set; never "N/A").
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
$cats  = wc_get_product_category_list( $product->get_id(), ', ', '', '' );
$cats  = is_string( $cats ) ? $cats : '';
$brand = '';
if ( taxonomy_exists( 'product_brand' ) ) {
	$list  = get_the_term_list( $product->get_id(), 'product_brand', '', ', ', '' );
	$brand = is_string( $list ) ? $list : '';
}
$sku = wc_product_sku_enabled() ? (string) $product->get_sku() : '';
if ( '' === $cats && '' === $brand && '' === $sku ) {
	return;
}
?>
<dl class="product__meta">
	<?php if ( '' !== $cats ) : ?>
		<div class="product__meta-item"><dt><?php esc_html_e( 'Category', 'nabta' ); ?></dt><dd><?php echo wp_kses_post( $cats ); ?></dd></div>
	<?php endif; ?>
	<?php if ( '' !== $brand ) : ?>
		<div class="product__meta-item"><dt><?php esc_html_e( 'Brand', 'nabta' ); ?></dt><dd><?php echo wp_kses_post( $brand ); ?></dd></div>
	<?php endif; ?>
	<?php if ( '' !== $sku ) : ?>
		<div class="product__meta-item"><dt><?php esc_html_e( 'SKU', 'nabta' ); ?></dt><dd><span class="sku" dir="ltr"><?php echo esc_html( $sku ); ?></span></dd></div>
	<?php endif; ?>
</dl>
