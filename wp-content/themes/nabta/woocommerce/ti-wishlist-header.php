<?php
/**
 * The Template for displaying header for wishlist.
 *
 * Nabta: the page already carries the H1 ("Wishlist"), so the owner's own list prints no second heading; a list
 * shared by someone else shows its title. The in-title action hook is kept in both cases.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/ti-wishlist-header.php.
 *
 * @version             2.13.0
 * @package           TInvWishlist\Template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$nabta_is_owner = ! empty( $wishlist['is_owner'] ) || ( isset( $wishlist['author'] ) && get_current_user_id() === (int) $wishlist['author'] );
?>
<div class="tinv-header wishlist__head<?php echo $nabta_is_owner ? ' wishlist__head--owner' : ''; ?>">
	<?php if ( ! $nabta_is_owner ) : ?>
		<h2 class="wishlist__title"><?php echo wp_kses_post( tinvwl_get_wishlist_header_title( $wishlist ) ); ?></h2>
	<?php endif; ?>
	<?php do_action( 'tinvwl_in_title_wishlist', $wishlist ); ?>
</div>
