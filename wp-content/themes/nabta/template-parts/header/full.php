<?php
/**
 * Full storefront header: announcement, logo, search, actions, category navigation.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

$announce = (bool) nabta_theme_brand( 'announcement_enabled', false ) ? trim( (string) nabta_theme_brand( 'announcement', '' ) ) : '';
$count    = nabta_cart_count();
$wa       = nabta_whatsapp_url();
$phone    = (string) nabta_theme_brand( 'contact_phone', '' );
?>
<?php if ( '' !== $announce ) : ?>
	<div class="announce"><div class="container announce__row"><p class="announce__text"><?php echo esc_html( $announce ); ?></p>
	<?php if ( '' !== $phone && ! nabta_theme_brand( 'demo_mode', false ) ) : ?><a class="announce__phone" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo nabta_icon( 'phone', array( 'size' => 14 ) ); ?><span dir="ltr"><?php echo esc_html( $phone ); ?></span></a><?php endif; ?>
	</div></div>
<?php endif; ?>
<header class="site-header" id="site-header">
	<div class="container site-header__row">
		<button type="button" class="icon-btn site-header__menu" data-nabta-drawer="mobile-menu" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open the menu', 'nabta' ); ?>"><?php echo nabta_icon( 'menu', array( 'size' => 24 ) ); ?></button>
		<?php echo nabta_logo_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<form role="search" method="get" class="site-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-nabta-search>
			<label class="screen-reader-text" for="site-search-input"><?php esc_html_e( 'Search products', 'nabta' ); ?></label>
			<input type="search" id="site-search-input" class="site-search__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search for a phone, laptop, headphones…', 'nabta' ); ?>" autocomplete="off" aria-autocomplete="list" aria-controls="site-search-results" aria-expanded="false" enterkeyhint="search">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" class="site-search__btn" aria-label="<?php esc_attr_e( 'Search', 'nabta' ); ?>"><?php echo nabta_icon( 'search', array( 'size' => 20 ) ); ?></button>
			<button type="button" class="site-search__close icon-btn" data-nabta-search-close aria-label="<?php esc_attr_e( 'Close search', 'nabta' ); ?>"><?php echo nabta_icon( 'close', array( 'size' => 20 ) ); ?></button>
			<div class="site-search__results" id="site-search-results" role="listbox" aria-label="<?php esc_attr_e( 'Suggestions', 'nabta' ); ?>" hidden></div>
		</form>
		<nav class="site-actions" aria-label="<?php esc_attr_e( 'Account and cart', 'nabta' ); ?>">
			<button type="button" class="icon-btn site-actions__search" data-nabta-search-open aria-label="<?php esc_attr_e( 'Search', 'nabta' ); ?>"><?php echo nabta_icon( 'search', array( 'size' => 22 ) ); ?></button>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="site-action" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo nabta_icon( 'user', array( 'size' => 22 ) ); ?><span class="site-action__label"><?php echo is_user_logged_in() ? esc_html__( 'My account', 'nabta' ) : esc_html__( 'Log in', 'nabta' ); ?></span></a>
				<a class="site-action wishlist_products_counter" href="<?php echo esc_url( nabta_wishlist_url() ); ?>"><?php echo nabta_icon( 'heart', array( 'size' => 22 ) ); ?><span class="site-action__label"><?php esc_html_e( 'Wishlist', 'nabta' ); ?></span><?php $wl = nabta_wishlist_count(); ?><span class="cart-count wishlist_products_counter_number<?php echo $wl ? '' : ' cart-count--empty'; ?>" data-count="<?php echo (int) $wl; ?>"><?php echo (int) $wl; ?></span></a>
				<a class="site-action site-action--cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-nabta-drawer="mini-cart" aria-controls="mini-cart" aria-expanded="false"><?php echo nabta_icon( 'cart', array( 'size' => 22 ) ); ?><span class="site-action__label"><?php esc_html_e( 'Cart', 'nabta' ); ?></span><span class="cart-count<?php echo $count ? '' : ' cart-count--empty'; ?>" data-count="<?php echo (int) $count; ?>"><?php echo (int) $count; ?></span></a>
			<?php endif; ?>
		</nav>
	</div>
	<?php nabta_primary_nav(); ?>
</header>
