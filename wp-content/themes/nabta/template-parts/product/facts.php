<?php
/**
 * Delivery facts box. Rows are computed by nabta_product_delivery_rows() from the live shipping zone, the enabled
 * payment gateways and the published returns page; nothing here is static copy.
 *
 * @package Nabta
 *
 * @var array $args {product: WC_Product}
 */

defined( 'ABSPATH' ) || exit;

$product = $args['product'] ?? null;
if ( ! $product instanceof WC_Product ) {
	return;
}
$rows = nabta_product_delivery_rows( $product );
if ( ! $rows ) {
	return;
}
?>
<ul class="product__facts" aria-label="<?php esc_attr_e( 'Delivery and payment', 'nabta' ); ?>">
	<?php foreach ( $rows as $row ) : ?>
		<li class="product__fact">
			<?php echo nabta_icon( (string) ( $row['icon'] ?? 'info' ), array( 'size' => 22, 'class' => 'product__fact-icon' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div class="product__fact-body">
				<strong class="product__fact-title"><?php echo esc_html( (string) ( $row['title'] ?? '' ) ); ?></strong>
				<?php if ( ! empty( $row['items'] ) ) : ?>
					<ul class="product__fact-list">
						<?php foreach ( (array) $row['items'] as $item ) : ?>
							<li><span><?php echo esc_html( (string) ( $item['label'] ?? '' ) ); ?></span><?php if ( '' !== (string) ( $item['value'] ?? '' ) ) : ?><b><?php echo esc_html( (string) $item['value'] ); ?></b><?php endif; ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( ! empty( $row['text'] ) ) : ?>
					<span class="product__fact-text"><?php echo esc_html( (string) $row['text'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $row['url'] ) ) : ?>
					<a class="product__fact-link" href="<?php echo esc_url( (string) $row['url'] ); ?>"><?php echo esc_html( (string) ( $row['link'] ?? $row['title'] ) ); ?><?php echo nabta_icon( 'chevron-end', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ul>
