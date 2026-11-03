<?php
/**
 * Fixed bottom navigation on small screens: home, categories, chat, cart, account.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	return;
}
$count       = nabta_cart_count();
$contact_url = nabta_page_url( 'contact' );
$has_chat    = class_exists( 'WooCHAT' );
$is_home     = is_front_page();
$is_shop     = is_shop() || is_product_taxonomy() || is_product();
$is_cart     = is_cart() || is_checkout();
$is_account  = is_account_page();
?>
<nav class="bottom-nav" aria-label="<?php esc_attr_e( 'Quick navigation', 'nabta' ); ?>">
	<a class="bottom-nav__item<?php echo $is_home ? ' is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo $is_home ? 'aria-current="page"' : ''; ?>><?php echo nabta_icon( 'home', array( 'size' => 22 ) ); ?><span><?php esc_html_e( 'Home', 'nabta' ); ?></span></a>
	<button type="button" class="bottom-nav__item<?php echo $is_shop ? ' is-active' : ''; ?>" data-nabta-drawer="mobile-menu" aria-controls="mobile-menu" aria-expanded="false"><?php echo nabta_icon( 'grid', array( 'size' => 22 ) ); ?><span><?php esc_html_e( 'Shop', 'nabta' ); ?></span></button>
	<?php if ( $has_chat ) : ?>
		<button type="button" class="bottom-nav__item" data-nabta-chat><?php echo nabta_icon( 'chat', array( 'size' => 22 ) ); ?><span><?php esc_html_e( 'Chat', 'nabta' ); ?></span><span class="bottom-nav__dot" data-nabta-chat-unread hidden></span></button>
	<?php elseif ( '' !== $contact_url ) : ?>
		<a class="bottom-nav__item" href="<?php echo esc_url( $contact_url ); ?>"><?php echo nabta_icon( 'chat', array( 'size' => 22 ) ); ?><span><?php esc_html_e( 'Help', 'nabta' ); ?></span></a>
	<?php endif; ?>
	<a class="bottom-nav__item<?php echo $is_cart ? ' is-active' : ''; ?>" href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-nabta-drawer="mini-cart" aria-controls="mini-cart" aria-expanded="false"><?php echo nabta_icon( 'cart', array( 'size' => 22 ) ); ?><span><?php esc_html_e( 'Cart', 'nabta' ); ?></span><span class="cart-count<?php echo $count ? '' : ' cart-count--empty'; ?>" data-count="<?php echo (int) $count; ?>"><?php echo (int) $count; ?></span></a>
	<a class="bottom-nav__item<?php echo $is_account ? ' is-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" <?php echo $is_account ? 'aria-current="page"' : ''; ?>><?php echo nabta_icon( 'user', array( 'size' => 22 ) ); ?><span><?php esc_html_e( 'Account', 'nabta' ); ?></span></a>
</nav>
