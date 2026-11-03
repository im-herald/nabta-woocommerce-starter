<?php
/**
 * Shipping methods in the cart summary, as radio cards (name at the start, real price at the end). Inputs keep
 * WooCommerce's names/ids/classes so cart.js posts the chosen method; the WooCommerce calculator stays underneath.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

$formatted_destination    = isset( $formatted_destination ) ? $formatted_destination : WC()->countries->get_formatted_address( $package['destination'], ', ' );
$has_calculated_shipping  = ! empty( $has_calculated_shipping );
$show_shipping_calculator = ! empty( $show_shipping_calculator );
$calculator_text          = '';
$nabta_single             = ! empty( $available_methods ) && is_array( $available_methods ) && 1 === count( $available_methods );
?>
<tr class="woocommerce-shipping-totals shipping">
	<th><?php echo wp_kses_post( $package_name ); ?></th>
	<td data-title="<?php echo esc_attr( $package_name ); ?>">
		<?php if ( ! empty( $available_methods ) && is_array( $available_methods ) ) : ?>
			<ul id="shipping_method" class="woocommerce-shipping-methods ship-cards">
				<?php foreach ( $available_methods as $method ) : ?>
					<?php
					$nabta_input_id = sprintf( 'shipping_method_%1$d_%2$s', (int) $index, sanitize_title( $method->id ) );
					$nabta_selected = $nabta_single || $method->id === $chosen_method;
					?>
					<li class="ship-card<?php echo $nabta_single ? ' ship-card--single' : ''; ?><?php echo $nabta_selected ? ' is-selected' : ''; ?>">
						<?php
						if ( ! $nabta_single ) {
							printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="%2$s" value="%3$s" class="shipping_method ship-card__input" %4$s />', (int) $index, esc_attr( $nabta_input_id ), esc_attr( $method->id ), checked( $method->id, $chosen_method, false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attribute values are escaped above.
						} else {
							printf( '<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="%2$s" value="%3$s" class="shipping_method" />', (int) $index, esc_attr( $nabta_input_id ), esc_attr( $method->id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attribute values are escaped above.
						}
						?>
						<label for="<?php echo esc_attr( $nabta_input_id ); ?>" class="ship-card__label">
							<span class="ship-card__radio" aria-hidden="true"></span>
							<span class="ship-card__name"><?php echo esc_html( $method->get_label() ); ?></span>
							<span class="ship-card__price"><?php echo wp_kses_post( nabta_shipping_rate_price( $method ) ); ?></span>
						</label>
						<?php do_action( 'woocommerce_after_shipping_rate', $method, $index ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( is_cart() ) : ?>
				<p class="woocommerce-shipping-destination ship-dest">
					<?php
					if ( $formatted_destination ) {
						echo nabta_icon( 'pin', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						/* translators: %s: shipping destination */
						printf( esc_html__( 'Shipping to: %s', 'nabta' ), '<strong>' . esc_html( $formatted_destination ) . '</strong>' );
						$calculator_text = esc_html__( 'Change address', 'nabta' );
					} else {
						echo wp_kses_post( apply_filters( 'woocommerce_shipping_estimate_html', __( 'Shipping options will be updated during checkout.', 'nabta' ) ) );
					}
					?>
				</p>
			<?php endif; ?>
			<?php
		elseif ( ! $has_calculated_shipping || ! $formatted_destination ) :
			if ( is_cart() && 'no' === get_option( 'woocommerce_enable_shipping_calc' ) ) {
				echo '<p class="ship-dest">' . wp_kses_post( apply_filters( 'woocommerce_shipping_not_enabled_on_cart_html', __( 'Shipping costs are calculated at checkout.', 'nabta' ) ) ) . '</p>';
			} else {
				echo '<p class="ship-dest">' . wp_kses_post( apply_filters( 'woocommerce_shipping_may_be_available_html', __( 'Enter your governorate to see shipping options.', 'nabta' ) ) ) . '</p>';
			}
		elseif ( ! is_cart() ) :
			echo '<p class="ship-dest">' . wp_kses_post( apply_filters( 'woocommerce_no_shipping_available_html', __( 'No shipping method is available for this address. Check the address or contact us.', 'nabta' ) ) ) . '</p>';
		else :
			echo '<p class="ship-dest">' . wp_kses_post(
				/**
				 * Provides a means of overriding the default 'no shipping available' HTML string.
				 *
				 * @since 3.0.0
				 *
				 * @param string $html                  HTML message.
				 * @param string $formatted_destination The formatted shipping destination.
				 */
				apply_filters(
					'woocommerce_cart_no_shipping_available_html',
					/* translators: %s: shipping destination */
					sprintf( esc_html__( 'No shipping options were found for %s.', 'nabta' ) . ' ', '<strong>' . esc_html( $formatted_destination ) . '</strong>' ),
					$formatted_destination
				)
			) . '</p>';
			$calculator_text = esc_html__( 'Enter a different address', 'nabta' );
		endif;
		?>

		<?php if ( $show_package_details ) : ?>
			<?php echo '<p class="woocommerce-shipping-contents"><small>' . esc_html( $package_details ) . '</small></p>'; ?>
		<?php endif; ?>

		<?php if ( $show_shipping_calculator ) : ?>
			<?php woocommerce_shipping_calculator( $calculator_text ); ?>
		<?php endif; ?>
	</td>
</tr>
