<?php
/**
 * Simple product that cannot be bought right now: no stepper, no CTA; wishlist heart + a way to ask.
 * WooCommerce's back-in-stock form (stock notifications feature) renders on its own hooks when enabled.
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
$contact = nabta_page_url( 'contact' );
?>
<div class="product__oos" role="status">
	<?php echo nabta_icon( 'bell', array( 'size' => 22 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<div class="product__oos-body">
		<strong><?php esc_html_e( 'Currently unavailable', 'nabta' ); ?></strong>
		<p><?php esc_html_e( 'Add it to your wishlist to find it easily when it is back.', 'nabta' ); ?></p>
		<div class="product__oos-actions">
			<?php if ( shortcode_exists( 'ti_wishlists_addtowishlist' ) ) : ?>
				<?php echo do_shortcode( '[ti_wishlists_addtowishlist product_id="' . (int) $product->get_id() . '"]' ); ?>
			<?php endif; ?>
			<?php if ( '' !== $contact ) : ?>
				<a class="button button--ghost" href="<?php echo esc_url( $contact ); ?>"><?php echo nabta_icon( 'chat', array( 'size' => 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Ask us about availability', 'nabta' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>
