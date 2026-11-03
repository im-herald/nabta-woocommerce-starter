<?php
/**
 * Listing toolbar: filters button (small screens), WooCommerce result count, sort; then applied-filter chips.
 *
 * @package Nabta
 *
 * @var array $args {ctx, filters, facets, chips, total}
 */

defined( 'ABSPATH' ) || exit;

$chips    = (array) $args['chips'];
$total    = (int) $args['total'];
$per_page = (int) wc_get_loop_prop( 'per_page' );
$active   = count( $chips );
?>
<div class="shop-toolbar" data-nabta-toolbar>
	<button type="button" class="button button--ghost shop-toolbar__filters" data-nabta-drawer="shop-sheet" aria-controls="shop-sheet" aria-expanded="false">
		<?php echo nabta_icon( 'filter', array( 'size' => 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span><?php esc_html_e( 'Filters', 'nabta' ); ?></span>
		<?php if ( $active ) : ?>
			<span class="shop-toolbar__badge" aria-hidden="true"><?php echo (int) $active; ?></span>
			<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %d: number of active filters */ _n( '%d active filter', '%d active filters', $active, 'nabta' ), $active ) ); ?></span>
		<?php endif; ?>
	</button>
	<?php
	if ( $per_page > 0 && $total > $per_page ) {
		woocommerce_result_count();
	}
	?>
	<div class="shop-toolbar__sort">
		<?php woocommerce_catalog_ordering( array( 'useLabel' => true ) ); ?>
	</div>
</div>
<?php if ( $chips ) : ?>
	<nav class="shop-chips" aria-label="<?php esc_attr_e( 'Active filters', 'nabta' ); ?>">
		<ul class="shop-chips__list">
			<?php foreach ( $chips as $chip ) : ?>
				<li>
					<a class="chip-link shop-chip" href="<?php echo esc_url( $chip['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: filter label */ __( 'Remove filter: %s', 'nabta' ), $chip['label'] ) ); ?>">
						<span><?php echo esc_html( $chip['label'] ); ?></span>
						<?php echo nabta_icon( 'close', array( 'size' => 14, 'class' => 'shop-chip__x' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</li>
			<?php endforeach; ?>
			<li><a class="shop-chips__reset" href="<?php echo esc_url( nabta_shop_reset_url() ); ?>"><?php esc_html_e( 'Reset all', 'nabta' ); ?></a></li>
		</ul>
	</nav>
<?php endif; ?>
