<?php
/**
 * One payment method as a selectable tile: radio (visually hidden, still keyboard-reachable), icon, title,
 * gateway icon when it has one, and the gateway's description/fields box underneath (checkout.js toggles it).
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nabta_icons   = array( 'cod' => 'cash', 'bacs' => 'wallet', 'cheque' => 'file' );
$nabta_icon    = $nabta_icons[ $gateway->id ] ?? 'card';
$nabta_gw_icon = $gateway->get_icon();
?>
<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?> pay-tile<?php echo $gateway->chosen ? ' is-selected' : ''; ?>">
	<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio pay-tile__input" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" />

	<label for="payment_method_<?php echo esc_attr( $gateway->id ); ?>" class="pay-tile__label">
		<span class="pay-tile__icon"><?php echo nabta_icon( $nabta_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<span class="pay-tile__title"><?php echo $gateway->get_title(); /* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The base gateway title is sanitized; the public filter intentionally allows HTML. */ ?></span>
		<?php if ( $nabta_gw_icon ) : ?>
			<span class="pay-tile__brand"><?php echo $nabta_gw_icon; /* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The base icon attributes are escaped; the public filter intentionally allows HTML. */ ?></span>
		<?php endif; ?>
		<span class="pay-tile__radio" aria-hidden="true"></span>
	</label>
	<?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
		<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?> pay-tile__box" <?php if ( ! $gateway->chosen ) : /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>style="display:none;"<?php endif; /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>>
			<?php $gateway->payment_fields(); ?>
		</div>
	<?php endif; ?>
</li>
