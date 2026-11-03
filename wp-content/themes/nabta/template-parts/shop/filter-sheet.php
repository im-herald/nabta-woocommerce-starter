<?php
/**
 * Mobile filter sheet: the drawer component; shop.js moves the one filter form into its body on small
 * screens. Footer: apply (shows the result count) and reset.
 *
 * @package Nabta
 *
 * @var array $args {ctx, filters, facets, chips, total}
 */

defined( 'ABSPATH' ) || exit;

$total = (int) $args['total'];
?>
<dialog class="drawer drawer--start shop-sheet" id="shop-sheet" aria-labelledby="shop-sheet-title" data-nabta-dialog>
	<div class="drawer__panel">
		<header class="drawer__head">
			<h2 class="drawer__title" id="shop-sheet-title"><?php esc_html_e( 'Filter products', 'nabta' ); ?></h2>
			<button type="button" class="icon-btn drawer__close" data-nabta-close aria-label="<?php esc_attr_e( 'Close', 'nabta' ); ?>"><?php echo nabta_icon( 'close', array( 'size' => 22 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</header>
		<div class="drawer__body shop-sheet__body" data-shop-sheet-body></div>
		<footer class="shop-sheet__foot">
			<button type="submit" class="button button--primary shop-sheet__apply" form="shop-filters" data-shop-apply><span data-shop-apply-text aria-live="polite"><?php echo esc_html( sprintf( /* translators: %d: number of products */ _n( 'Show %d product', 'Show %d products', $total, 'nabta' ), $total ) ); ?></span></button>
			<a class="button button--ghost" href="<?php echo esc_url( nabta_shop_reset_url() ); ?>"><?php esc_html_e( 'Reset', 'nabta' ); ?></a>
		</footer>
	</div>
</dialog>
