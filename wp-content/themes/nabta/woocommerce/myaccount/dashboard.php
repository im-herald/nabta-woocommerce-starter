<?php
/**
 * My Account Dashboard
 *
 * Shows the first intro screen on the account dashboard.
 *
 * Nabta: greeting card, quick-link cards built from real account data (order count, saved address, wishlist link)
 * and the latest order. Every core action is kept.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/dashboard.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$nabta_user_id     = get_current_user_id();
$nabta_name        = trim( (string) $current_user->display_name );
$nabta_initial     = function_exists( 'mb_substr' ) ? mb_substr( $nabta_name, 0, 1 ) : substr( $nabta_name, 0, 1 );
$nabta_order_count = (int) wc_get_customer_order_count( $nabta_user_id );
$nabta_last_orders = wc_get_orders( array( 'customer_id' => $nabta_user_id, 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC' ) );
$nabta_last_order  = $nabta_last_orders ? $nabta_last_orders[0] : null;
$nabta_has_address = '' !== (string) wc_get_account_formatted_address( 'billing' );
$nabta_menu        = wc_get_account_menu_items();
$nabta_wishlist    = isset( $nabta_menu['wishlist'] ) ? nabta_wishlist_url() : '';
?>

<div class="dash">
	<div class="dash__hello">
		<span class="dash__avatar" aria-hidden="true"><?php echo esc_html( $nabta_initial ); ?></span>
		<div class="dash__who">
			<p class="dash__greeting"><?php echo esc_html( sprintf( /* translators: %s: user display name */ __( 'Hello, %s', 'nabta' ), $nabta_name ) ); ?></p>
			<p class="dash__email"><bdi><?php echo esc_html( $current_user->user_email ); ?></bdi></p>
		</div>
		<p class="dash__not">
			<?php echo esc_html( sprintf( /* translators: %s: user display name */ __( 'Not %s?', 'nabta' ), $nabta_name ) ); ?>
			<a href="<?php echo esc_url( wc_logout_url() ); ?>"><?php esc_html_e( 'Log out', 'nabta' ); ?></a>
		</p>
	</div>

	<ul class="dash__grid">
		<li>
			<a class="dash__card" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>">
				<span class="dash__icon"><?php echo nabta_icon( 'package', array( 'size' => 22 ) ); ?></span>
				<span class="dash__card-title"><?php esc_html_e( 'Orders', 'nabta' ); ?></span>
				<span class="dash__card-text"><?php echo $nabta_order_count ? esc_html( sprintf( /* translators: %d: number of orders */ _n( '%d order', '%d orders', $nabta_order_count, 'nabta' ), $nabta_order_count ) ) : esc_html__( 'No orders yet', 'nabta' ); ?></span>
			</a>
		</li>
		<li>
			<a class="dash__card" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>">
				<span class="dash__icon"><?php echo nabta_icon( 'pin', array( 'size' => 22 ) ); ?></span>
				<span class="dash__card-title"><?php esc_html_e( 'Addresses', 'nabta' ); ?></span>
				<span class="dash__card-text"><?php echo $nabta_has_address ? esc_html__( 'Billing address saved', 'nabta' ) : esc_html__( 'Add your address', 'nabta' ); ?></span>
			</a>
		</li>
		<li>
			<a class="dash__card" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account' ) ); ?>">
				<span class="dash__icon"><?php echo nabta_icon( 'settings', array( 'size' => 22 ) ); ?></span>
				<span class="dash__card-title"><?php esc_html_e( 'Account details', 'nabta' ); ?></span>
				<span class="dash__card-text"><?php esc_html_e( 'Name, e-mail and password', 'nabta' ); ?></span>
			</a>
		</li>
		<?php if ( '' !== $nabta_wishlist ) : ?>
			<li>
				<a class="dash__card" href="<?php echo esc_url( $nabta_wishlist ); ?>">
					<span class="dash__icon"><?php echo nabta_icon( 'heart', array( 'size' => 22 ) ); ?></span>
					<span class="dash__card-title"><?php esc_html_e( 'Wishlist', 'nabta' ); ?></span>
					<span class="dash__card-text"><?php esc_html_e( 'Saved products', 'nabta' ); ?></span>
				</a>
			</li>
		<?php endif; ?>
		<li>
			<a class="dash__card dash__card--logout" href="<?php echo esc_url( wc_logout_url() ); ?>">
				<span class="dash__icon"><?php echo nabta_icon( 'logout', array( 'size' => 22 ) ); ?></span>
				<span class="dash__card-title"><?php esc_html_e( 'Log out', 'nabta' ); ?></span>
				<span class="dash__card-text"><?php esc_html_e( 'End this session', 'nabta' ); ?></span>
			</a>
		</li>
	</ul>

	<?php if ( $nabta_last_order instanceof WC_Order ) : ?>
		<section class="dash__latest" aria-labelledby="dash-latest-title">
			<div class="dash__latest-head">
				<h2 class="dash__latest-title" id="dash-latest-title"><?php esc_html_e( 'Latest order', 'nabta' ); ?></h2>
				<a class="link-btn" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View all orders', 'nabta' ); ?><?php echo nabta_icon( 'arrow-end', array( 'size' => 16 ) ); ?></a>
			</div>
			<a class="order-row" href="<?php echo esc_url( $nabta_last_order->get_view_order_url() ); ?>">
				<span class="order-row__num"><?php echo esc_html( sprintf( /* translators: %s: order number */ __( 'Order #%s', 'nabta' ), $nabta_last_order->get_order_number() ) ); ?></span>
				<time class="order-row__date" datetime="<?php echo esc_attr( $nabta_last_order->get_date_created() ? $nabta_last_order->get_date_created()->date( 'c' ) : '' ); ?>"><?php echo esc_html( $nabta_last_order->get_date_created() ? wc_format_datetime( $nabta_last_order->get_date_created() ) : '' ); ?></time>
				<?php echo nabta_order_status_badge( $nabta_last_order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="order-row__total price"><?php echo wp_kses_post( $nabta_last_order->get_formatted_order_total() ); ?></span>
				<?php echo nabta_icon( 'chevron-end', array( 'size' => 18, 'class' => 'order-row__chev' ) ); ?>
			</a>
		</section>
	<?php else : ?>
		<section class="dash__latest dash__latest--empty">
			<p><?php esc_html_e( 'You have not placed any orders yet.', 'nabta' ); ?></p>
			<a class="button button--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Start shopping', 'nabta' ); ?></a>
		</section>
	<?php endif; ?>
</div>

<?php
	/**
	 * My Account dashboard.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_dashboard' );

	/**
	 * Deprecated woocommerce_before_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_before_my_account' );

	/**
	 * Deprecated woocommerce_after_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_after_my_account' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
