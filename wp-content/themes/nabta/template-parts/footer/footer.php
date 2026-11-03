<?php
/**
 * Footer: about + contact, three menus, social, payment facts, copyright.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

$name   = (string) nabta_theme_brand( 'name', get_bloginfo( 'name' ) );
$about  = (string) nabta_theme_brand( 'footer_about', '' );
$phone  = (string) nabta_theme_brand( 'contact_phone', '' );
$email  = (string) nabta_theme_brand( 'contact_email', '' );
$addr   = (string) nabta_theme_brand( 'address', '' );
$hours  = (string) nabta_theme_brand( 'hours', '' );
$copy   = (string) nabta_theme_brand( 'copyright', '' );
$social = nabta_social_links();
$minimal = nabta_is_auth_page();

// Payment facts from the gateways that are really enabled.
$gateways = array();
if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
	foreach ( WC()->payment_gateways()->get_available_payment_gateways() as $g ) {
		$gateways[] = $g->get_title();
	}
}
?>
<footer class="site-footer<?php echo $minimal ? ' site-footer--minimal' : ''; ?>">
	<?php if ( ! $minimal ) : ?>
	<div class="container site-footer__grid">
		<div class="site-footer__col site-footer__col--about">
			<?php echo nabta_logo_html( 'site-logo site-logo--footer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( '' !== $about ) : ?><p class="site-footer__about"><?php echo esc_html( $about ); ?></p><?php endif; ?>
			<ul class="site-footer__contact">
				<?php if ( '' !== $phone ) : ?><li><?php echo nabta_icon( 'phone', array( 'size' => 16 ) ); ?><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>" dir="ltr"><?php echo esc_html( $phone ); ?></a><?php if ( nabta_theme_brand( 'demo_mode', false ) ) : ?> <span class="footer-contact__demo">(<?php esc_html_e( 'demo number', 'nabta' ); ?>)</span><?php endif; ?></li><?php endif; ?>
				<?php if ( is_email( $email ) ) : ?><li><?php echo nabta_icon( 'mail', array( 'size' => 16 ) ); ?><a href="mailto:<?php echo esc_attr( $email ); ?>" dir="ltr"><?php echo esc_html( $email ); ?></a></li><?php endif; ?>
				<?php if ( '' !== $addr ) : ?><li><?php echo nabta_icon( 'pin', array( 'size' => 16 ) ); ?><span><?php echo esc_html( $addr ); ?></span></li><?php endif; ?>
				<?php if ( '' !== $hours ) : ?><li><?php echo nabta_icon( 'clock', array( 'size' => 16 ) ); ?><span><?php echo esc_html( $hours ); ?></span></li><?php endif; ?>
			</ul>
			<?php echo $social; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<?php
		foreach ( array( 'footer-shop' => __( 'Shop', 'nabta' ), 'footer-help' => __( 'Help', 'nabta' ), 'footer-account' => __( 'My account', 'nabta' ) ) as $loc => $title ) :
			if ( ! has_nav_menu( $loc ) ) {
				continue;
			}
			$fid = 'footer-nav-' . $loc;
			?>
			<nav class="site-footer__col site-footer__nav" aria-labelledby="<?php echo esc_attr( $fid ); ?>">
				<h2 class="site-footer__title" id="<?php echo esc_attr( $fid ); ?>"><?php echo esc_html( $title ); ?></h2>
				<?php wp_nav_menu( array( 'theme_location' => $loc, 'container' => false, 'menu_class' => 'site-footer__links', 'depth' => 1, 'fallback_cb' => false ) ); ?>
			</nav>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<div class="container site-footer__bottom">
		<?php if ( $gateways ) : ?>
			<p class="site-footer__pay"><?php echo nabta_icon( 'cash', array( 'size' => 16 ) ); ?><?php
			/* translators: %s: list of enabled payment methods */
			echo esc_html( sprintf( __( 'Payment: %s', 'nabta' ), implode( '، ', $gateways ) ) );
			?></p>
		<?php endif; ?>
		<p class="site-footer__copy"><?php echo esc_html( '' !== $copy ? $copy : sprintf( /* translators: 1: year, 2: store name */ __( '© %1$s %2$s. All rights reserved.', 'nabta' ), wp_date( 'Y' ), $name ) ); ?></p>
		<?php if ( (bool) nabta_theme_brand( 'demo_mode', false ) ) : ?>
			<p class="site-footer__demo"><?php echo nabta_icon( 'info', array( 'size' => 14 ) ); ?><?php echo esc_html( (string) nabta_theme_brand( 'demo_notice', '' ) ); ?></p>
		<?php endif; ?>
	</div>
</footer>
