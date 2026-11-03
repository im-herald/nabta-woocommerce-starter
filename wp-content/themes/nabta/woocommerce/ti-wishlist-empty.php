<?php
/**
 * The Template for displaying empty wishlist.
 *
 * Nabta: the theme's empty-state component with a heart icon and links to the shop and the deals.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/ti-wishlist-empty.php.
 *
 * @version             2.5.2
 * @package           TInvWishlist\Template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$nabta_is_owner = get_current_user_id() === $wishlist['author'];
$nabta_shop_url = apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) );
?>
<div class="tinv-wishlist woocommerce tinv-wishlist-clear wishlist wishlist--empty">
	<?php do_action( 'tinvwl_before_wishlist', $wishlist ); ?>
	<?php if ( function_exists( 'wc_print_notices' ) && isset( WC()->session ) ) {
		wc_print_notices();
	} ?>
	<div class="empty-state empty-state--wishlist">
		<?php echo nabta_icon( 'heart', array( 'size' => 44 ) ); ?>
		<h2 class="cart-empty"><?php echo $nabta_is_owner ? esc_html__( 'Your wishlist is empty', 'nabta' ) : esc_html__( 'This wishlist is empty.', 'nabta' ); ?></h2>
		<?php if ( $nabta_is_owner ) : ?>
			<p><?php esc_html_e( 'Tap the heart on any product to save it here and come back to it later.', 'nabta' ); ?></p>
		<?php endif; ?>

		<?php do_action( 'tinvwl_wishlist_is_empty' ); ?>

		<p class="return-to-shop empty-state__actions">
			<a class="button button--primary wc-backward" href="<?php echo esc_url( $nabta_shop_url ); ?>"><?php echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Browse the store', 'nabta' ) ) ); ?></a>
			<a class="button button--ghost" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'Browse deals', 'nabta' ); ?></a>
		</p>
	</div>
</div>
