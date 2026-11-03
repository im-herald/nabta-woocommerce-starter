<?php
/**
 * The Template for displaying wishlist if a current user is owner.
 *
 * Nabta: the plugin table becomes a product-card grid (thumbnail, price, name, stock, variation data, add-to-cart,
 * remove). The plugin's JavaScript contract is unchanged: outer div.tinv-wishlist.woocommerce.tinv-wishlist-clear,
 * form[data-tinvwl_sharekey], button[name="tinvwl-remove"], button[name="tinvwl-add-to-cart"], the nonce and
 * per-page fields printed by tinvwl_after_wishlist_table, and div.tinv-lists-nav. Every item filter is applied.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/ti-wishlist.php.
 *
 * @version             2.3.3
 * @package           TInvWishlist\Template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
wp_enqueue_script( 'tinvwl' );

$nabta_show_price = ! empty( $wishlist_table_row['colm_price'] );
$nabta_show_date  = ! empty( $wishlist_table_row['colm_date'] );
$nabta_show_stock = ! empty( $wishlist_table_row['colm_stock'] );
$nabta_show_cart  = ! empty( $wishlist_table_row['add_to_cart'] );
?>
<div class="tinv-wishlist woocommerce tinv-wishlist-clear wishlist">
	<?php do_action( 'tinvwl_before_wishlist', $wishlist ); ?>
	<?php if ( function_exists( 'wc_print_notices' ) && isset( WC()->session ) ) {
		wc_print_notices();
	} ?>
	<?php $form_url = tinv_url_wishlist( $wishlist['share_key'], $wl_paged, true ); ?>
	<form action="<?php echo esc_url( $form_url ); ?>" method="post" autocomplete="off"
		  data-tinvwl_paged="<?php echo esc_attr( (string) $wl_paged ); ?>" data-tinvwl_per_page="<?php echo esc_attr( (string) $wl_per_page ); ?>"
		  data-tinvwl_sharekey="<?php echo esc_attr( (string) $wishlist['share_key'] ); ?>">
		<?php do_action( 'tinvwl_before_wishlist_table', $wishlist ); ?>
		<ul class="products wishlist-grid">
			<?php do_action( 'tinvwl_wishlist_contents_before' ); ?>

			<?php

			global $product, $post;
			// store global product data.
			$_product_tmp = $product;
			// store global post data.
			$_post_tmp = $post;

			foreach ( $products as $wl_product ) {

				if ( empty( $wl_product['data'] ) ) {
					continue;
				}

				// override global product data.
				$product = apply_filters( 'tinvwl_wishlist_item', $wl_product['data'] );
				// override global post data.
				$post = get_post( $product->get_id() );

				unset( $wl_product['data'] );
				if ( $wl_product['quantity'] > 0 && apply_filters( 'tinvwl_wishlist_item_visible', true, $wl_product, $product ) ) {
					$product_url = apply_filters( 'tinvwl_wishlist_item_url', $product->get_permalink(), $wl_product, $product );
					do_action( 'tinvwl_wishlist_row_before', $wl_product, $product );

					$nabta_name  = is_callable( array( $product, 'get_name' ) ) ? $product->get_name() : $product->get_title();
					$nabta_cats  = get_the_terms( $product->get_id(), 'product_cat' );
					$nabta_cat   = $nabta_cats && ! is_wp_error( $nabta_cats ) ? $nabta_cats[0] : null;
					$nabta_class = array( 'product-card', 'wishlist-card' );
					$nabta_mime  = $product->get_image_id() ? (string) get_post_mime_type( $product->get_image_id() ) : '';
					if ( in_array( $nabta_mime, array( 'image/png', 'image/svg+xml', 'image/webp', 'image/avif' ), true ) ) {
						$nabta_class[] = 'product-card--contain';
					}
					if ( $product->is_on_sale() ) {
						$nabta_class[] = 'product-card--sale';
					}
					if ( ! $product->is_in_stock() ) {
						$nabta_class[] = 'product-card--out';
					}
					?>
					<li class="<?php echo esc_attr( apply_filters( 'tinvwl_wishlist_item_class', implode( ' ', $nabta_class ) . ' wishlist_item', $wl_product, $product ) ); ?>">
						<div class="product-card__strip">
							<?php if ( $nabta_cat ) : ?><a class="product-card__cat" href="<?php echo esc_url( get_term_link( $nabta_cat ) ); ?>"><?php echo esc_html( $nabta_cat->name ); ?></a><?php else : ?><span></span><?php endif; ?>
							<?php if ( $nabta_show_stock ) : ?>
								<?php
								$availability = (array) $product->get_availability();
								if ( ! array_key_exists( 'availability', $availability ) ) {
									$availability['availability'] = '';
								}
								if ( ! array_key_exists( 'class', $availability ) ) {
									$availability['class'] = '';
								}
								echo apply_filters( 'tinvwl_wishlist_item_status', nabta_stock_badge( $product, 'product-card__stock' ), $availability['availability'], $wl_product, $product ); // WPCS: xss ok.
								?>
							<?php endif; ?>
						</div>
						<div class="product-card__media">
							<?php
							$thumbnail = apply_filters( 'tinvwl_wishlist_item_thumbnail', $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ), $wl_product, $product );

							if ( ! $product->is_visible() ) {
								echo '<span class="product-card__img">' . $thumbnail . '</span>'; // WPCS: xss ok.
							} else {
								printf( '<a class="product-card__img" href="%s" tabindex="-1" aria-hidden="true">%s</a>', esc_url( $product_url ), $thumbnail ); // WPCS: xss ok.
							}
							?>
							<button type="submit" class="icon-btn icon-btn--surface wishlist-card__remove" name="tinvwl-remove"
									value="<?php echo esc_attr( $wl_product['ID'] ); ?>"
									aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name */ __( 'Remove %s from your wishlist', 'nabta' ), wp_strip_all_tags( $nabta_name ) ) ); ?>"><?php echo nabta_icon( 'trash', array( 'size' => 18 ) ); ?></button>
							<?php echo nabta_illustrative_label( $product, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<div class="product-card__body">
							<?php if ( $nabta_show_price ) : ?>
								<div class="product-card__pricerow">
									<div class="product-card__price price<?php echo $product->is_on_sale() ? ' price--sale' : ''; ?>">
										<?php echo apply_filters( 'tinvwl_wishlist_item_price', $product->get_price_html(), $wl_product, $product ); // WPCS: xss ok. ?>
									</div>
									<?php echo nabta_sale_chip( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							<?php endif; ?>
							<h3 class="product-card__title">
								<?php
								if ( ! $product->is_visible() ) {
									echo apply_filters( 'tinvwl_wishlist_item_name', esc_html( $nabta_name ), $wl_product, $product ); // WPCS: xss ok.
								} else {
									echo apply_filters( 'tinvwl_wishlist_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_url ), esc_html( $nabta_name ) ), $wl_product, $product ); // WPCS: xss ok.
								}
								?>
							</h3>
							<?php echo apply_filters( 'tinvwl_wishlist_item_meta_data', tinv_wishlist_get_item_data( $product, $wl_product ), $wl_product, $product ); // WPCS: xss ok. ?>
							<?php if ( $nabta_show_date ) : ?>
								<p class="wishlist-card__date">
									<?php
									echo apply_filters( 'tinvwl_wishlist_item_date', sprintf( // WPCS: xss ok.
										'<time class="entry-date" datetime="%1$s">%2$s</time>', esc_attr( $wl_product['date'] ), esc_html( mysql2date( get_option( 'date_format' ), $wl_product['date'] ) )
									), $wl_product, $product );
									?>
								</p>
							<?php endif; ?>
							<?php if ( $nabta_show_cart ) : ?>
								<div class="product-card__actions">
									<?php
									if ( apply_filters( 'tinvwl_wishlist_item_action_add_to_cart', $wishlist_table_row['add_to_cart'], $wl_product, $product ) ) {
										$nabta_cart_text = apply_filters( 'tinvwl_wishlist_item_add_to_cart', $wishlist_table_row['text_add_to_cart'], $wl_product, $product );
										?>
										<button class="button button--primary product-card__btn alt" name="tinvwl-add-to-cart"
												value="<?php echo esc_attr( $wl_product['ID'] ); ?>"
												title="<?php echo esc_attr( wp_strip_all_tags( $nabta_cart_text ) ); ?>">
											<?php echo nabta_icon( 'bag', array( 'size' => 18 ) ); ?><span class="tinvwl-txt"><?php echo wp_kses_post( $nabta_cart_text ); ?></span>
										</button>
									<?php } elseif ( apply_filters( 'tinvwl_wishlist_item_action_default_loop_button', $wishlist_table_row['add_to_cart'], $wl_product, $product ) ) {
										woocommerce_template_loop_add_to_cart( array( 'class' => '' ) );
									} ?>
								</div>
							<?php endif; ?>
						</div>
					</li>
					<?php
					do_action( 'tinvwl_wishlist_row_after', $wl_product, $product );
				} // End if().
			} // End foreach().
			// restore global product data.
			$product = $_product_tmp;
			// restore global post data.
			$post = $_post_tmp;
			?>
			<?php do_action( 'tinvwl_wishlist_contents_after' ); ?>
		</ul>
		<div class="wishlist__foot">
			<?php do_action( 'tinvwl_after_wishlist_table', $wishlist ); ?>
			<?php wp_nonce_field( 'tinvwl_wishlist_owner', 'wishlist_nonce' ); ?>
		</div>
	</form>
	<?php do_action( 'tinvwl_after_wishlist', $wishlist ); ?>
	<div class="tinv-lists-nav tinv-wishlist-clear wishlist__nav">
		<?php do_action( 'tinvwl_pagenation_wishlist', $wishlist ); ?>
	</div>
</div>
