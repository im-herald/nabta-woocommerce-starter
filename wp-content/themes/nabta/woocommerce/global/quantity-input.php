<?php
/**
 * Quantity stepper (product page, cart, mini-cart). Renders left-to-right inside: minus, value, plus.
 *
 * @package Nabta
 * @version 9.2.0
 *
 * @var bool   $readonly
 * @var string $type
 * @var string $input_id
 * @var string $input_name
 * @var string $input_value
 * @var string $classes
 * @var string $placeholder
 * @var string $min_value
 * @var string $max_value
 * @var string $step
 * @var string $pattern
 * @var string $inputmode
 * @var string $product_name
 */

defined( 'ABSPATH' ) || exit;

$label = ! empty( $args['product_name'] )
	/* translators: %s: product name */
	? sprintf( esc_html__( 'Quantity of %s', 'nabta' ), wp_strip_all_tags( $args['product_name'] ) )
	: esc_html__( 'Quantity', 'nabta' );

if ( $max_value && $min_value === $max_value ) {
	?>
	<div class="qty qty--fixed">
		<input type="hidden" id="<?php echo esc_attr( $input_id ); ?>" class="qty__input" name="<?php echo esc_attr( $input_name ); ?>" value="<?php echo esc_attr( $min_value ); ?>">
		<span class="qty__value" aria-label="<?php echo esc_attr( $label ); ?>"><?php echo esc_html( $min_value ); ?></span>
	</div>
	<?php
	return;
}
?>
<div class="qty<?php echo $readonly ? ' qty--readonly' : ''; ?>" data-nabta-qty dir="ltr">
	<?php if ( ! $readonly ) : ?>
		<button type="button" class="qty__btn" data-qty="dec" aria-label="<?php esc_attr_e( 'Decrease quantity', 'nabta' ); ?>"><?php echo nabta_icon( 'minus', array( 'size' => 16 ) ); ?></button>
	<?php endif; ?>
	<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_html( $label ); ?></label>
	<input
		type="<?php echo esc_attr( 'number' === $type ? 'text' : $type ); ?>"<?php /* text + inputmode: Chrome formats type=number with locale digits regardless of lang */ ?>
		<?php echo $readonly ? 'readonly' : ''; ?>
		id="<?php echo esc_attr( $input_id ); ?>"
		class="qty__input input-text <?php echo esc_attr( join( ' ', (array) $classes ) ); ?>"
		name="<?php echo esc_attr( $input_name ); ?>"
		value="<?php echo esc_attr( $input_value ); ?>"
		<?php if ( ! $readonly ) : ?>
			title="<?php echo esc_attr_x( 'Qty', 'Product quantity input tooltip', 'nabta' ); ?>"
			size="4"
			min="<?php echo esc_attr( $min_value ); ?>"
			max="<?php echo esc_attr( 0 < $max_value ? $max_value : '' ); ?>"
			<?php if ( ! $readonly && '' !== $step ) : ?>step="<?php echo esc_attr( $step ); ?>"<?php endif; ?>
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			inputmode="<?php echo esc_attr( $inputmode ?: 'numeric' ); ?>"
			pattern="[0-9]*"
			dir="ltr"
			autocomplete="off"
		<?php endif; ?>
	>
	<?php if ( ! $readonly ) : ?>
		<button type="button" class="qty__btn" data-qty="inc" aria-label="<?php esc_attr_e( 'Increase quantity', 'nabta' ); ?>"><?php echo nabta_icon( 'plus', array( 'size' => 16 ) ); ?></button>
	<?php endif; ?>
</div>
