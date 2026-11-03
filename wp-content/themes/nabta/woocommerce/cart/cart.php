<?php
/**
 * Cart page: item list column and sticky summary column. Every hook/filter of the WooCommerce template is kept, as
 * are the markup contracts cart.js relies on (.woocommerce-cart-form, .woocommerce-cart-form__contents, .cart_item,
 * .product-remove > a, input.qty, button[name="update_cart"]).
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

nabta_cart_page_head();
?>
<div class="nabta-cart">
<form class="woocommerce-cart-form nabta-cart__form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
	<?php do_action( 'woocommerce_before_cart_table' ); ?>

	<ul class="woocommerce-cart-form__contents cart-list">
		<?php do_action( 'woocommerce_before_cart_contents' ); ?>

		<?php
		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			/**
			 * Filter whether this cart item is visible in the cart.
			 *
			 * @since 2.1.0
			 * @param bool   $visible       Whether the cart item is visible. Default true.
			 * @param array  $cart_item     The cart item data.
			 * @param string $cart_item_key The cart item key.
			 */
			$visible = apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key );

			if ( $_product instanceof WC_Product && $_product->exists() && $cart_item['quantity'] > 0 && $visible ) {
				$cart_item_name = WC()->cart->get_item_product_name( $cart_item, $_product );

				/**
				 * Filter the product name.
				 *
				 * @since 2.1.0
				 * @param string $product_name  Name of the product in the cart.
				 * @param array  $cart_item     The product in the cart.
				 * @param string $cart_item_key Key for the product in the cart.
				 */
				$product_name      = apply_filters( 'woocommerce_cart_item_name', $cart_item_name, $cart_item, $cart_item_key );
				$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				$cats              = get_the_terms( (int) $product_id, 'product_cat' );
				$cat               = $cats && ! is_wp_error( $cats ) ? $cats[0] : null;
				$in_stock          = $_product->is_in_stock();
				$row_class         = apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key );
				?>
				<li class="woocommerce-cart-form__cart-item cart-item <?php echo esc_attr( $row_class ); ?><?php echo $in_stock ? '' : ' cart-item--out'; ?>" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>">

					<div class="product-thumbnail cart-item__thumb">
						<?php
						/**
						 * Filter the product thumbnail displayed in the WooCommerce cart.
						 *
						 * @param string $thumbnail     The HTML for the product image.
						 * @param array  $cart_item     The cart item data.
						 * @param string $cart_item_key Unique key for the cart item.
						 *
						 * @since 2.1.0
						 */
						$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_gallery_thumbnail' ), $cart_item, $cart_item_key );

						if ( ! $product_permalink ) {
							echo $thumbnail; // PHPCS: XSS ok.
						} else {
							printf( '<a href="%s" tabindex="-1" aria-hidden="true">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
						}
						?>
					</div>

					<div class="cart-item__body">
						<div class="cart-item__main">
							<div class="product-name cart-item__info" data-title="<?php esc_attr_e( 'Product', 'woocommerce' ); ?>">
								<?php if ( $cat ) : ?>
									<a class="chip cart-item__cat" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
								<?php endif; ?>
								<h3 class="cart-item__title">
								<?php
								if ( ! $product_permalink ) {
									echo wp_kses_post( $product_name );
								} else {
									/**
									 * This filter is documented above.
									 *
									 * @since 2.1.0
									 */
									echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $cart_item_name ), $cart_item, $cart_item_key ) );
								}
								?>
								</h3>
								<?php
								do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

								// Meta data (variation attributes, item data).
								// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								echo wc_get_formatted_cart_item_data( $cart_item, false, $cart_item_name );

								// Backorder notification.
								if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
									echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'nabta' ) . '</p>', $product_id ) );
								}

								if ( ! $in_stock ) {
									echo nabta_stock_badge( $_product, 'cart-item__stock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}
								?>
							</div>

							<div class="product-price cart-item__price" data-title="<?php esc_attr_e( 'Price', 'woocommerce' ); ?>">
								<span class="cart-item__label"><?php esc_html_e( 'Unit price', 'nabta' ); ?></span>
								<span class="price"><?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok. ?></span>
							</div>
						</div>

						<div class="cart-item__row">
							<div class="product-remove cart-item__remove">
								<?php
								echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									'woocommerce_cart_item_remove_link',
									sprintf(
										'<a role="button" href="%s" class="remove icon-btn" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
										esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
										/* translators: %s is the product name */
										esc_attr( sprintf( __( 'Remove %s from cart', 'nabta' ), wp_strip_all_tags( $product_name ) ) ),
										esc_attr( $product_id ),
										esc_attr( $_product->get_sku() ),
										nabta_icon( 'trash', array( 'size' => 18 ) )
									),
									$cart_item_key
								);
								?>
							</div>

							<div class="product-quantity cart-item__qty" data-title="<?php esc_attr_e( 'Quantity', 'woocommerce' ); ?>">
								<?php
								if ( $_product->is_sold_individually() ) {
									$min_quantity = 1;
									$max_quantity = 1;
								} else {
									$min_quantity = 1; // 0 is still accepted by WooCommerce (typing 0 removes); the stepper stops at 1 and the trash button removes.
									$max_quantity = $_product->get_max_purchase_quantity();
								}

								$product_quantity = woocommerce_quantity_input(
									array(
										'input_id'     => 'cart-qty-' . $cart_item_key,
										'input_name'   => "cart[{$cart_item_key}][qty]",
										'input_value'  => $cart_item['quantity'],
										'max_value'    => $max_quantity,
										'min_value'    => $min_quantity,
										'product_name' => $product_name,
									),
									$_product,
									false
								);

								echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // PHPCS: XSS ok.
								?>
							</div>

							<div class="product-subtotal cart-item__total" data-title="<?php esc_attr_e( 'Subtotal', 'woocommerce' ); ?>">
								<span class="cart-item__label"><?php esc_html_e( 'Line total', 'nabta' ); ?></span>
								<span class="price"><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok. ?></span>
							</div>
						</div>
					</div>
				</li>
				<?php
			}
		}
		?>

		<?php do_action( 'woocommerce_cart_contents' ); ?>
	</ul>

	<div class="cart-list__actions">
		<?php if ( wc_coupons_enabled() ) : ?>
			<div class="coupon cart-list__coupon-hook"><?php do_action( 'woocommerce_cart_coupon' ); ?></div>
		<?php endif; ?>

		<button type="submit" class="button button--ghost button--sm cart-list__update" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'nabta' ); ?>"><?php echo nabta_icon( 'refresh', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Update cart', 'nabta' ); ?></button>

		<?php do_action( 'woocommerce_cart_actions' ); ?>

		<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
	</div>

	<?php do_action( 'woocommerce_after_cart_contents' ); ?>
	<?php do_action( 'woocommerce_after_cart_table' ); ?>
</form>

<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

<aside class="nabta-cart__aside">
	<div class="nabta-cart__sticky">
		<?php woocommerce_output_all_notices(); ?>
		<div class="cart-collaterals">
			<?php
			/**
			 * Cart collaterals hook.
			 *
			 * @hooked woocommerce_cart_totals - 10
			 */
			do_action( 'woocommerce_cart_collaterals' );
			?>
		</div>
	</div>
</aside>
</div>

<?php nabta_cart_empty_dialog(); ?>

<?php do_action( 'woocommerce_after_cart' ); ?>
