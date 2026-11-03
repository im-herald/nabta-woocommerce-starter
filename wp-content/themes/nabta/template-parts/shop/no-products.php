<?php
/**
 * No products: search miss, over-filtered listing or an empty category. Offers a reset, the whole
 * store and the categories that do have products.
 *
 * @package Nabta
 *
 * @var array $args {ctx, filters}
 */

defined( 'ABSPATH' ) || exit;

$ctx         = $args['ctx'];
$f           = $args['filters'];
$has_filters = nabta_shop_has_filters( $f );
$is_search   = 'search' === $ctx['type'];
$shop_url    = wc_get_page_permalink( 'shop' );
$cats        = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'orderby'    => 'menu_order',
		'number'     => 8,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
if ( $is_search ) {
	$icon  = 'search';
	/* translators: %s: search query */
	$title = sprintf( __( 'We could not find anything for "%s".', 'nabta' ), $ctx['search'] );
	$text  = $has_filters ? __( 'Try removing some filters, or browse a category.', 'nabta' ) : __( 'Check the spelling or try a shorter word.', 'nabta' );
} elseif ( $has_filters ) {
	$icon  = 'filter';
	$title = __( 'No matching products', 'nabta' );
	$text  = __( 'Try removing some filters, or browse a category.', 'nabta' );
} else {
	$icon  = 'package';
	$title = __( 'Nothing here yet', 'nabta' );
	$text  = __( 'This category has no products yet.', 'nabta' );
}
?>
<div class="woocommerce-no-products-found shop-empty">
	<div class="empty-state">
		<?php echo nabta_icon( $icon, array( 'size' => 44 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<h2><?php echo esc_html( $title ); ?></h2>
		<p><?php echo esc_html( $text ); ?></p>
		<?php if ( $is_search ) : ?>
			<form role="search" method="get" class="empty-state__search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="shop-empty-search"><?php esc_html_e( 'Search products', 'nabta' ); ?></label>
				<input type="search" id="shop-empty-search" name="s" value="<?php echo esc_attr( $ctx['search'] ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'nabta' ); ?>">
				<input type="hidden" name="post_type" value="product">
				<button type="submit" class="button button--primary"><?php echo nabta_icon( 'search', array( 'size' => 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Search', 'nabta' ); ?></button>
			</form>
		<?php endif; ?>
		<div class="shop-empty__actions">
			<?php if ( $has_filters ) : ?>
				<a class="button button--primary" href="<?php echo esc_url( nabta_shop_reset_url() ); ?>"><?php esc_html_e( 'Reset filters', 'nabta' ); ?></a>
			<?php endif; ?>
			<a class="button<?php echo $has_filters ? ' button--ghost' : ' button--primary'; ?>" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'All products', 'nabta' ); ?></a>
		</div>
		<?php if ( is_array( $cats ) && $cats ) : ?>
			<p class="shop-empty__cats-title"><?php esc_html_e( 'Browse categories', 'nabta' ); ?></p>
			<ul class="shop-empty__cats">
				<?php foreach ( $cats as $t ) : ?>
					<li><a class="chip-link" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</div>
