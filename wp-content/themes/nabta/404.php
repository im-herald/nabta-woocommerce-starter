<?php
/**
 * Not found.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container site-content">
	<div class="empty-state empty-state--404">
		<p class="empty-state__code" aria-hidden="true">404</p>
		<h1><?php esc_html_e( 'This page does not exist', 'nabta' ); ?></h1>
		<p><?php esc_html_e( 'The link may be old or mistyped. Search for what you need or go back to the store.', 'nabta' ); ?></p>
		<form role="search" method="get" class="empty-state__search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="s-404"><?php esc_html_e( 'Search products', 'nabta' ); ?></label>
			<input type="search" id="s-404" name="s" placeholder="<?php esc_attr_e( 'Search products', 'nabta' ); ?>">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" class="button button--primary"><?php echo nabta_icon( 'search', array( 'size' => 18 ) ); ?><?php esc_html_e( 'Search', 'nabta' ); ?></button>
		</form>
		<p class="empty-state__links">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'nabta' ); ?></a>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'All products', 'nabta' ); ?></a><?php endif; ?>
			<?php if ( '' !== nabta_page_url( 'contact' ) ) : ?><a href="<?php echo esc_url( nabta_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact us', 'nabta' ); ?></a><?php endif; ?>
		</p>
	</div>
</div>
<?php
get_footer();
