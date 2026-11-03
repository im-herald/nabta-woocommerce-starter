<?php
/**
 * Filter form: categories (links with counts), price range, availability, brands, attribute facets.
 * One form; on small screens shop.js moves it into the filter sheet. Every count is computed from the
 * products of this context with every other active filter applied (see nabta_shop_facets()).
 *
 * @package Nabta
 *
 * @var array $args {ctx, filters, facets, chips, total}
 */

defined( 'ABSPATH' ) || exit;

$ctx         = $args['ctx'];
$f           = $args['filters'];
$facets      = $args['facets'];
$has_filters = nabta_shop_has_filters( $f );
$rendered    = 0;

/* ----- categories ----- */
$cat_counts    = (array) $facets['categories'];
$current_cat   = $ctx['term'] ? (int) $ctx['term']->term_id : 0;
$cat_ancestors = $current_cat ? array_map( 'intval', get_ancestors( $current_cat, 'product_cat', 'taxonomy' ) ) : array();
$top_cats      = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'parent'     => 0,
		'orderby'    => 'menu_order',
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
$render_cat = static function ( WP_Term $t, int $depth ) use ( &$render_cat, $cat_counts, $current_cat, $cat_ancestors ): string {
	$count      = (int) ( $cat_counts[ $t->term_id ] ?? 0 );
	$is_current = (int) $t->term_id === $current_cat;
	$is_open    = $is_current || in_array( (int) $t->term_id, $cat_ancestors, true );
	if ( ! $count && ! $is_open ) {
		return '';
	}
	$html = '<li><a class="shop-facet__link" href="' . esc_url( nabta_shop_category_url( $t ) ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>';
	$html .= '<span class="shop-facet__name">' . esc_html( $t->name ) . '</span><span class="shop-count">' . (int) $count . '</span></a>';
	if ( $is_open && $depth < 2 ) {
		$children = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'parent' => (int) $t->term_id, 'orderby' => 'menu_order' ) );
		$inner    = '';
		if ( is_array( $children ) ) {
			foreach ( $children as $child ) {
				$inner .= $render_cat( $child, $depth + 1 );
			}
		}
		if ( '' !== $inner ) {
			$html .= '<ul class="shop-facet__sub">' . $inner . '</ul>';
		}
	}
	return $html . '</li>';
};
$cat_items = '';
if ( is_array( $top_cats ) ) {
	foreach ( $top_cats as $t ) {
		$cat_items .= $render_cat( $t, 0 );
	}
}

/* ----- price: the slider step grows with the range (about 200 stops) and the bounds snap outwards to it ----- */
$price_lo  = $facets['price']['min'];
$price_hi  = $facets['price']['max'];
$has_price = null !== $price_lo && null !== $price_hi;
$step      = $has_price ? nabta_shop_price_step( (float) $price_hi - (float) $price_lo ) : 1;
$bound_lo  = $has_price ? (int) ( floor( (float) $price_lo / $step ) * $step ) : 0;
$bound_hi  = $has_price ? (int) ( ceil( (float) $price_hi / $step ) * $step ) : 0;
$val_lo    = null !== $f['min_price'] ? (int) max( $bound_lo, min( $bound_hi, floor( $f['min_price'] ) ) ) : $bound_lo;
$val_hi    = null !== $f['max_price'] ? (int) max( $bound_lo, min( $bound_hi, ceil( $f['max_price'] ) ) ) : $bound_hi;

/* ----- checkbox row ----- */
$check = static function ( string $name, string $value, string $label, int $count, bool $checked ): string {
	return '<li><label class="shop-check"><input type="checkbox" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . checked( $checked, true, false ) . '>'
		. '<span class="shop-check__label">' . esc_html( $label ) . '</span><span class="shop-count">' . (int) $count . '</span></label></li>';
};
?>
<div class="shop-rail__head">
	<h2 class="shop-rail__title" id="shop-rail-title"><?php esc_html_e( 'Filters', 'nabta' ); ?></h2>
	<?php if ( $has_filters ) : ?>
		<a class="shop-rail__reset" href="<?php echo esc_url( nabta_shop_reset_url() ); ?>"><?php esc_html_e( 'Reset', 'nabta' ); ?></a>
	<?php endif; ?>
</div>
<form class="shop-filters" id="shop-filters" method="get" action="<?php echo esc_url( $ctx['base_url'] ); ?>" data-nabta-filters>
	<?php if ( 'search' === $ctx['type'] ) : ?>
		<input type="hidden" name="s" value="<?php echo esc_attr( $ctx['search'] ); ?>">
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<?php if ( ! empty( $f['category'] ) ) : ?>
		<input type="hidden" name="product_cat" value="<?php echo esc_attr( $f['category'] ); ?>">
	<?php endif; ?>
	<?php if ( ! empty( $f['orderby'] ) ) : ?>
		<input type="hidden" name="orderby" value="<?php echo esc_attr( $f['orderby'] ); ?>">
	<?php endif; ?>

	<?php if ( '' !== $cat_items ) : ?>
		<?php ++$rendered; ?>
		<details class="shop-facet" open>
			<summary class="shop-facet__head"><span><?php esc_html_e( 'Categories', 'nabta' ); ?></span></summary>
			<div class="shop-facet__body">
				<ul class="shop-facet__list">
					<li><a class="shop-facet__link" href="<?php echo esc_url( nabta_shop_category_url( null ) ); ?>"<?php echo $current_cat ? '' : ' aria-current="page"'; ?>><span class="shop-facet__name"><?php esc_html_e( 'All products', 'nabta' ); ?></span><span class="shop-count"><?php echo (int) $facets['root_total']; ?></span></a></li>
					<?php echo $cat_items; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building. ?>
				</ul>
			</div>
		</details>
	<?php endif; ?>

	<?php if ( $has_price ) : ?>
		<?php ++$rendered; ?>
		<details class="shop-facet" open>
			<summary class="shop-facet__head"><span><?php esc_html_e( 'Price', 'nabta' ); ?></span></summary>
			<div class="shop-facet__body shop-price" data-shop-price>
				<div class="shop-price__inputs">
					<label class="shop-price__field">
						<span><?php esc_html_e( 'Minimum price', 'nabta' ); ?></span>
						<?php // lang="en" dir="ltr": number fields render their digits in the input's language, and the store's digits stay Western (D9). ?>
						<input class="input-text" type="text" name="min_price" lang="en" dir="ltr" inputmode="numeric" pattern="[0-9]*" step="1" min="<?php echo (int) $bound_lo; ?>" max="<?php echo (int) $bound_hi; ?>" value="<?php echo (int) $val_lo; ?>" data-bound="<?php echo (int) $bound_lo; ?>">
					</label>
					<label class="shop-price__field">
						<span><?php esc_html_e( 'Maximum price', 'nabta' ); ?></span>
						<input class="input-text" type="text" name="max_price" lang="en" dir="ltr" inputmode="numeric" pattern="[0-9]*" step="1" min="<?php echo (int) $bound_lo; ?>" max="<?php echo (int) $bound_hi; ?>" value="<?php echo (int) $val_hi; ?>" data-bound="<?php echo (int) $bound_hi; ?>">
					</label>
				</div>
				<?php if ( $bound_hi > $bound_lo ) : ?>
					<div class="shop-range" data-shop-range dir="ltr" hidden>
						<div class="shop-range__fill" aria-hidden="true"></div>
						<input type="range" class="shop-range__input" data-range="min" min="<?php echo (int) $bound_lo; ?>" max="<?php echo (int) $bound_hi; ?>" step="<?php echo (int) $step; ?>" value="<?php echo (int) $val_lo; ?>" aria-label="<?php esc_attr_e( 'Minimum price', 'nabta' ); ?>">
						<input type="range" class="shop-range__input" data-range="max" min="<?php echo (int) $bound_lo; ?>" max="<?php echo (int) $bound_hi; ?>" step="<?php echo (int) $step; ?>" value="<?php echo (int) $val_hi; ?>" aria-label="<?php esc_attr_e( 'Maximum price', 'nabta' ); ?>">
					</div>
				<?php endif; ?>
			</div>
		</details>
	<?php endif; ?>

	<?php
	$stock_rows = '';
	if ( $facets['stock'] > 0 || $f['stock'] ) {
		$stock_rows .= $check( 'filter_stock_status', 'instock', __( 'In stock only', 'nabta' ), (int) $facets['stock'], (bool) $f['stock'] );
	}
	if ( $facets['on_sale'] > 0 || $f['on_sale'] ) {
		$stock_rows .= $check( 'on_sale', '1', __( 'On sale only', 'nabta' ), (int) $facets['on_sale'], (bool) $f['on_sale'] );
	}
	if ( '' !== $stock_rows ) :
		++$rendered;
		?>
		<details class="shop-facet" open>
			<summary class="shop-facet__head"><span><?php esc_html_e( 'Availability', 'nabta' ); ?></span></summary>
			<div class="shop-facet__body">
				<ul class="shop-facet__list"><?php echo $stock_rows; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building. ?></ul>
			</div>
		</details>
	<?php endif; ?>

	<?php
	$brand_terms = array();
	if ( taxonomy_exists( 'product_brand' ) && ! ( 'term' === $ctx['type'] && $ctx['page_term'] && 'product_brand' === $ctx['page_term']->taxonomy ) ) {
		$brand_terms = nabta_shop_facet_terms( 'product_brand', (array) $facets['brands'], $f['brands'] );
	}
	if ( $brand_terms ) :
		++$rendered;
		?>
		<details class="shop-facet" open>
			<summary class="shop-facet__head"><span><?php esc_html_e( 'Brand', 'nabta' ); ?></span></summary>
			<div class="shop-facet__body">
				<ul class="shop-facet__list" data-collapsible="6">
					<?php foreach ( $brand_terms as $t ) : ?>
						<?php echo $check( 'product_brand', $t->slug, $t->name, (int) ( $facets['brands'][ $t->term_id ] ?? 0 ), in_array( $t->slug, $f['brands'], true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building. ?>
					<?php endforeach; ?>
				</ul>
			</div>
		</details>
	<?php endif; ?>

	<?php foreach ( (array) $facets['attribute_taxonomies'] as $tax ) : ?>
		<?php
		$selected = $f['attributes'][ $tax ]['terms'] ?? array();
		$terms    = nabta_shop_facet_terms( $tax, (array) ( $facets['attributes'][ $tax ] ?? array() ), $selected );
		if ( ! $terms ) {
			continue;
		}
		++$rendered;
		$name = wc_attribute_taxonomy_slug( $tax );
		?>
		<details class="shop-facet" open>
			<summary class="shop-facet__head"><span><?php echo esc_html( wc_attribute_label( $tax ) ); ?></span></summary>
			<div class="shop-facet__body">
				<ul class="shop-facet__list" data-collapsible="6">
					<?php foreach ( $terms as $t ) : ?>
						<?php echo $check( 'filter_' . $name, $t->slug, $t->name, (int) ( $facets['attributes'][ $tax ][ $t->term_id ] ?? 0 ), in_array( $t->slug, $selected, true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building. ?>
					<?php endforeach; ?>
				</ul>
				<input type="hidden" name="query_type_<?php echo esc_attr( $name ); ?>" value="or" data-query-type-for="filter_<?php echo esc_attr( $name ); ?>">
			</div>
		</details>
	<?php endforeach; ?>

	<?php if ( 0 === $rendered ) : ?>
		<p class="shop-rail__empty"><?php esc_html_e( 'No filters available', 'nabta' ); ?></p>
	<?php else : ?>
		<div class="shop-filters__actions">
			<button type="submit" class="button button--soft button--block"><?php esc_html_e( 'Apply', 'nabta' ); ?></button>
		</div>
	<?php endif; ?>
</form>
