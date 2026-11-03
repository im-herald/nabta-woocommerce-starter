<?php
/**
 * The Template for displaying social buttons.
 *
 * Nabta: same classes the plugin's script relies on (.social-buttons .social.social-{network}); icons come from the
 * theme sprite instead of the plugin webfont.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/ti-wishlist-social.php.
 *
 * @version             1.21.5
 * @package           TInvWishlist\Template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$nabta_icons = array(
	'facebook'  => 'facebook',
	'twitter'   => 'x',
	'pinterest' => 'share',
	'whatsapp'  => 'whatsapp',
	'email'     => 'mail',
	'clipboard' => 'copy',
);
?>
<div class="social-buttons wishlist__share">
	<?php if ( ! empty( $share_on ) ) : ?>
		<span class="wishlist__share-label"><?php echo wp_kses_post( $share_on ); ?></span>
	<?php endif; ?>
	<ul class="social">
		<?php foreach ( $social as $social_name => $social_url ) : ?>
			<li><a href="<?php echo esc_url( $social_url ); ?>"
				   class="social social-<?php echo esc_attr( $social_name ) . ' ' . esc_attr( (string) tinv_get_option( 'social', 'icon_style' ) ); ?>"
				   title="<?php echo esc_attr( (string) ( $social_titles[ $social_name ] ?? '' ) ); ?>"
				   aria-label="<?php echo esc_attr( (string) ( $social_titles[ $social_name ] ?? $social_name ) ); ?>"><?php echo nabta_icon( $nabta_icons[ $social_name ] ?? 'share', array( 'size' => 18 ) ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</div>
