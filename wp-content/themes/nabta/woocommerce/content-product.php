<?php
/**
 * Product card used by every loop (shop, category, search, homepage sections, related, wishlist).
 * Structure follows the owner's card references: category/stock strip, image with heart, price row with
 * computed discount chip, title, add-to-cart. On-sale products add the sale band on top.
 *
 * @package Nabta
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}

$on_sale  = $product->is_on_sale();
$cats     = get_the_terms( $product->get_id(), 'product_cat' );
$cat      = $cats && ! is_wp_error( $cats ) ? $cats[0] : null;
$gallery  = count( $product->get_gallery_image_ids() );
$link     = $product->get_permalink();
$classes  = array( 'product-card' );
$mime     = $product->get_image_id() ? (string) get_post_mime_type( $product->get_image_id() ) : '';
if ( in_array( $mime, array( 'image/png', 'image/svg+xml', 'image/webp', 'image/avif' ), true ) ) {
	$classes[] = 'product-card--contain'; // cut-out renders keep their whitespace; photographs fill the square
}
if ( $on_sale ) {
	$classes[] = 'product-card--sale';
}
if ( ! $product->is_in_stock() ) {
	$classes[] = 'product-card--out';
}
?>
<li <?php wc_product_class( $classes, $product ); ?>>
	<?php if ( $on_sale ) : ?>
		<div class="product-card__band">
			<span class="product-card__band-label"><?php echo wp_strip_all_tags( nabta_sale_chip( $product ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php echo nabta_sale_ends( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php endif; ?>
	<div class="product-card__strip">
		<?php if ( $cat ) : ?><a class="product-card__cat" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php else : ?><span></span><?php endif; ?>
		<?php echo nabta_stock_badge( $product, 'product-card__stock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<div class="product-card__media">
		<a class="product-card__img" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			// First row of an archive loads eagerly (above the fold); everything else stays lazy. Home sections keep lazy (the hero owns LCP).
			$eager = ( is_shop() || is_product_taxonomy() || is_search() ) && (int) wc_get_loop_prop( 'loop', 0 ) <= 4;
			echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => $eager ? 'eager' : 'lazy', 'sizes' => '(min-width: 1024px) 300px, 45vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</a>
		<?php if ( shortcode_exists( 'ti_wishlists_addtowishlist' ) ) : ?>
			<div class="product-card__wish"><?php echo do_shortcode( '[ti_wishlists_addtowishlist loop="yes" product_id="' . (int) $product->get_id() . '"]' ); ?></div>
		<?php endif; ?>
		<?php if ( $gallery > 0 ) : ?><span class="product-card__count" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: number of photos */ _n( '%d photo', '%d photos', $gallery + 1, 'nabta' ), $gallery + 1 ) ); ?>"><?php echo nabta_icon( 'image', array( 'size' => 12 ) ); ?>1 / <?php echo (int) ( $gallery + 1 ); ?></span><?php endif; ?>
		<?php echo nabta_illustrative_label( $product, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<div class="product-card__body">
		<div class="product-card__pricerow">
			<div class="product-card__price price<?php echo $on_sale ? ' price--sale' : ''; ?>"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			<?php // The discount is stated once, in the sale band above the image (M11/m3: no second chip that clips on 2-up cards). ?>
		</div>
		<h3 class="product-card__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<?php echo nabta_rating_row( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="product-card__actions">
			<?php woocommerce_template_loop_add_to_cart(); // default classes keep add_to_cart_button/ajax_add_to_cart so the mini-cart opens ?>
		</div>
	</div>
</li>
