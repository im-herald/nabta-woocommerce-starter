<?php
/**
 * Mini-cart (drawer body). Keeps WooCommerce's hooks and the .remove_from_cart_button contract so
 * add-to-cart.js handles removals; quantity steppers post to the cart form and refresh fragments.
 *
 * @package Nabta
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' );

$cart = WC()->cart;
?>
<?php if ( $cart && ! $cart->is_empty() ) : ?>
	<ul class="woocommerce-mini-cart cart_list product_list_widget mini-cart__list <?php echo esc_attr( $args['list_class'] ?? '' ); ?>">
		<?php
		do_action( 'woocommerce_before_mini_cart_contents' );

		foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				continue;
			}
			$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
			$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_gallery_thumbnail' ), $cart_item, $cart_item_key );
			$product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
			$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
			$max_qty           = $_product->get_max_purchase_quantity();
			?>
			<li class="woocommerce-mini-cart-item mini-cart__item <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?>" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>">
				<a class="mini-cart__thumb" href="<?php echo esc_url( $product_permalink ?: '#' ); ?>" tabindex="-1" aria-hidden="true"><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<div class="mini-cart__info">
					<?php if ( $product_permalink ) : ?>
						<a class="mini-cart__name" href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $product_name ); ?></a>
					<?php else : ?>
						<span class="mini-cart__name"><?php echo wp_kses_post( $product_name ); ?></span>
					<?php endif; ?>
					<?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="mini-cart__row">
						<?php
						woocommerce_quantity_input(
							array(
								'input_id'     => 'mini-qty-' . $cart_item_key,
								'input_name'   => 'cart[' . $cart_item_key . '][qty]',
								'input_value'  => $cart_item['quantity'],
								'max_value'    => $max_qty,
								'min_value'    => '0',
								'product_name' => $product_name,
								'classes'      => array( 'mini-cart__qty' ),
							),
							$_product
						);
						?>
						<span class="mini-cart__price price"><?php echo wp_kses_post( apply_filters( 'woocommerce_widget_cart_item_quantity', $product_price, $cart_item, $cart_item_key ) ); ?></span>
					</div>
				</div>
				<?php
				echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'woocommerce_cart_item_remove_link',
					sprintf(
						'<a href="%s" class="remove remove_from_cart_button mini-cart__remove" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s" data-success_message="%s">%s</a>',
						esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
						/* translators: %s is the product name */
						esc_attr( sprintf( __( 'Remove %s from cart', 'nabta' ), wp_strip_all_tags( $product_name ) ) ),
						esc_attr( $product_id ),
						esc_attr( $cart_item_key ),
						esc_attr( $_product->get_sku() ),
						/* translators: %s is the product name */
						esc_attr( sprintf( __( '%s removed from cart', 'nabta' ), wp_strip_all_tags( $product_name ) ) ),
						nabta_icon( 'trash', array( 'size' => 18 ) )
					),
					$cart_item_key
				);
				?>
			</li>
			<?php
		}

		do_action( 'woocommerce_mini_cart_contents' );
		?>
	</ul>
	<div class="mini-cart__foot">
		<p class="woocommerce-mini-cart__total total mini-cart__total">
			<?php do_action( 'woocommerce_widget_shopping_cart_total' ); ?>
		</p>
		<p class="mini-cart__note"><?php esc_html_e( 'Shipping is calculated at checkout after you choose your governorate.', 'nabta' ); ?></p>
		<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>
		<p class="woocommerce-mini-cart__buttons buttons mini-cart__buttons">
			<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="button button--primary button--block checkout wc-forward"><?php esc_html_e( 'Checkout', 'nabta' ); ?><?php echo nabta_icon( 'arrow-end', array( 'size' => 18 ) ); ?></a>
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="button button--ghost button--block wc-forward"><?php esc_html_e( 'View cart', 'nabta' ); ?></a>
		</p>
		<?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>
	</div>
<?php else : ?>
	<div class="mini-cart__empty empty-state">
		<?php echo nabta_icon( 'bag', array( 'size' => 40 ) ); ?>
		<p class="woocommerce-mini-cart__empty-message"><?php esc_html_e( 'Your cart is empty.', 'nabta' ); ?></p>
		<a class="button button--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" data-nabta-close><?php esc_html_e( 'Start shopping', 'nabta' ); ?></a>
	</div>
<?php endif; ?>
<?php
do_action( 'woocommerce_after_mini_cart' );
