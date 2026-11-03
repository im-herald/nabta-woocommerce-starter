<?php
/**
 * Off-canvas menu for small screens.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
?>
<dialog class="drawer drawer--start" id="mobile-menu" aria-labelledby="mobile-menu-title" data-nabta-dialog>
	<div class="drawer__panel">
		<header class="drawer__head">
			<h2 class="drawer__title" id="mobile-menu-title"><?php esc_html_e( 'Browse', 'nabta' ); ?></h2>
			<button type="button" class="icon-btn drawer__close" data-nabta-close aria-label="<?php esc_attr_e( 'Close', 'nabta' ); ?>"><?php echo nabta_icon( 'close', array( 'size' => 22 ) ); ?></button>
		</header>
		<div class="drawer__body mobile-menu">
			<?php nabta_mobile_menu(); ?>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<ul class="mobile-menu__account">
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo nabta_icon( 'user' ); ?><span><?php echo is_user_logged_in() ? esc_html__( 'My account', 'nabta' ) : esc_html__( 'Log in or register', 'nabta' ); ?></span></a></li>
					<li><a href="<?php echo esc_url( nabta_wishlist_url() ); ?>"><?php echo nabta_icon( 'heart' ); ?><span><?php esc_html_e( 'Wishlist', 'nabta' ); ?></span></a></li>
					<?php if ( '' !== nabta_page_url( 'order-tracking' ) ) : ?><li><a href="<?php echo esc_url( nabta_page_url( 'order-tracking' ) ); ?>"><?php echo nabta_icon( 'package' ); ?><span><?php esc_html_e( 'Track your order', 'nabta' ); ?></span></a></li><?php endif; ?>
					<?php if ( '' !== nabta_whatsapp_url() ) : ?><li><a href="<?php echo esc_url( nabta_whatsapp_url() ); ?>" rel="noopener" target="_blank"><?php echo nabta_icon( 'whatsapp' ); ?><span>WhatsApp</span></a></li><?php endif; ?>
					<?php if ( '' !== (string) nabta_theme_brand( 'contact_phone', '' ) ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', (string) nabta_theme_brand( 'contact_phone', '' ) ) ); ?>"><?php echo nabta_icon( 'phone' ); ?><span dir="ltr"><?php echo esc_html( (string) nabta_theme_brand( 'contact_phone', '' ) ); ?></span></a></li><?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</dialog>
