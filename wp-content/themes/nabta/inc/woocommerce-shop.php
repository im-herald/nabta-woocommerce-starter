<?php
/**
 * Shop, category and product-search archives.
 *
 * Page head, toolbar (result count, sort), filter rail with honest facet counts, the same rail as a
 * mobile sheet, applied-filter chips, category tiles on the landing page and the no-results state.
 * Every filter is one of WooCommerce's own GET query vars (min_price, max_price, filter_stock_status,
 * filter_<attribute> + query_type_<attribute>, product_brand, product_cat; on_sale comes from
 * nabta-core), so what the grid shows is always the main query's result and every URL is shareable.
 * Arabic search normalisation lives in nabta-core (Nabta_Search).
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/* ---------- query var aliases ---------- */

/**
 * WooCommerce reads attribute filters as filter_<attribute> (filter_storage). Links written with the
 * taxonomy name (filter_pa_storage) are accepted too, before WooCommerce parses the request.
 */
add_action(
	'init',
	static function (): void {
		if ( is_admin() || empty( $_GET ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		foreach ( array_keys( $_GET ) as $key ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! is_string( $key ) || ! preg_match( '/^(filter|query_type)_pa_([a-z0-9_-]+)$/', $key, $m ) ) {
				continue;
			}
			$canonical = $m[1] . '_' . $m[2];
			if ( ! isset( $_GET[ $canonical ] ) && taxonomy_exists( wc_attribute_taxonomy_name( $m[2] ) ) && is_string( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$_GET[ $canonical ] = $_GET[ $key ]; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- sanitised later by WooCommerce.
			}
		}
	},
	20 // after WooCommerce registers attribute taxonomies (init 5), before the request is parsed.
);

/* ---------- conditions and context ---------- */

/**
 * Shop page, product taxonomy archive or product search: the pages this layer owns.
 */
function nabta_is_shop_archive(): bool {
	if ( is_admin() || ! did_action( 'wp' ) ) {
		return false;
	}
	if ( is_search() ) {
		return 'product' === get_query_var( 'post_type' ) || is_post_type_archive( 'product' );
	}
	return is_shop() || is_product_taxonomy();
}

/**
 * Where we are and what the page is about.
 *
 * type: shop | category | search | term (brand or tag archive).
 * term: the product category in play (the archive itself, or product_cat passed as a filter).
 * cat_is_filter: the category arrived as a query arg (search + category), so it gets a chip.
 *
 * @return array{type:string,term:?WP_Term,page_term:?WP_Term,search:string,base_url:string,title:string,cat_is_filter:bool}
 */
function nabta_shop_context(): array {
	static $ctx = null;
	if ( is_array( $ctx ) ) {
		return $ctx;
	}
	$search = is_search() ? trim( wp_strip_all_tags( (string) get_query_var( 's' ) ) ) : '';
	$term   = null;
	$slug   = (string) get_query_var( 'product_cat' );
	if ( '' !== $slug ) {
		$parts = explode( '/', trim( $slug, '/' ) );
		$found = get_term_by( 'slug', end( $parts ), 'product_cat' );
		$term  = $found instanceof WP_Term ? $found : null;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only catalogue filter.
	$cat_is_filter = $term && ( isset( $_GET['product_cat'] ) || '' !== $search );
	$page_term     = null;
	$queried       = get_queried_object();
	if ( $queried instanceof WP_Term && in_array( $queried->taxonomy, array( 'product_brand', 'product_tag' ), true ) && ! isset( $_GET[ $queried->taxonomy ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$page_term = $queried;
	}
	if ( '' !== $search ) {
		$type = 'search';
	} elseif ( $page_term ) {
		$type = 'term';
	} elseif ( $term && ! $cat_is_filter ) {
		$type = 'category';
	} else {
		$type = 'shop';
	}
	switch ( $type ) {
		case 'search':
			$base = home_url( '/' );
			/* translators: %s: search query */
			$title = sprintf( __( 'Search results for: %s', 'nabta' ), $search );
			break;
		case 'term':
			$base  = get_term_link( $page_term );
			$title = $page_term->name;
			break;
		case 'category':
			$base  = get_term_link( $term );
			$title = $term->name;
			break;
		default:
			$base  = wc_get_page_permalink( 'shop' );
			$title = __( 'All products', 'nabta' );
	}
	$ctx = array(
		'type'          => $type,
		'term'          => $term,
		'page_term'     => $page_term,
		'search'        => $search,
		'base_url'      => is_string( $base ) ? $base : wc_get_page_permalink( 'shop' ),
		'title'         => $title,
		'cat_is_filter' => (bool) $cat_is_filter,
	);
	return $ctx;
}

/**
 * Active filters, read from WooCommerce's query vars.
 *
 * @return array{min_price:?float,max_price:?float,stock:bool,on_sale:bool,brands:string[],attributes:array<string,array{terms:string[],query_type:string}>,category:?string,orderby:string}
 */
function nabta_shop_filters(): array {
	static $filters = null;
	if ( is_array( $filters ) ) {
		return $filters;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only catalogue filters.
	$get = wp_unslash( $_GET );
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
	$num = static fn( $v ): ?float => isset( $v ) && is_string( $v ) && is_numeric( $v ) ? (float) $v : null;
	$ctx = nabta_shop_context();

	$brands = array();
	if ( isset( $get['product_brand'] ) && is_string( $get['product_brand'] ) ) {
		$brands = array_values( array_unique( array_filter( array_map( 'sanitize_title', explode( ',', $get['product_brand'] ) ) ) ) );
	}
	$attributes = array();
	foreach ( WC_Query::get_layered_nav_chosen_attributes() as $tax => $data ) {
		$attributes[ $tax ] = array(
			'terms'      => array_values( array_unique( (array) $data['terms'] ) ),
			'query_type' => 'or' === $data['query_type'] ? 'or' : 'and',
		);
	}
	$stock = false;
	if ( isset( $get['filter_stock_status'] ) && is_string( $get['filter_stock_status'] ) ) {
		$stock = in_array( 'instock', array_map( 'trim', explode( ',', $get['filter_stock_status'] ) ), true );
	}
	$min = $num( $get['min_price'] ?? null );
	$max = $num( $get['max_price'] ?? null );
	if ( null !== $min && null !== $max && $min > $max ) {
		[ $min, $max ] = array( $max, $min );
	}
	$filters = array(
		'min_price'  => $min,
		'max_price'  => $max,
		'stock'      => $stock,
		'on_sale'    => '1' === (string) ( $get['on_sale'] ?? '' ),
		'brands'     => $brands,
		'attributes' => $attributes,
		'category'   => $ctx['cat_is_filter'] && $ctx['term'] ? $ctx['term']->slug : null,
		'orderby'    => isset( $get['orderby'] ) && is_string( $get['orderby'] ) ? wc_clean( $get['orderby'] ) : '',
	);
	return $filters;
}

function nabta_shop_has_filters( ?array $f = null ): bool {
	$f = $f ?? nabta_shop_filters();
	return null !== $f['min_price'] || null !== $f['max_price'] || $f['stock'] || $f['on_sale'] || $f['brands'] || $f['attributes'] || $f['category'];
}

/**
 * Empty filter set (keeps nothing but the sort).
 */
function nabta_shop_empty_filters(): array {
	return array(
		'min_price'  => null,
		'max_price'  => null,
		'stock'      => false,
		'on_sale'    => false,
		'brands'     => array(),
		'attributes' => array(),
		'category'   => null,
		'orderby'    => nabta_shop_filters()['orderby'],
	);
}

/**
 * URL for a filter set on top of a base (default: the current context). Always page 1.
 */
function nabta_shop_build_url( array $f, string $base = '' ): string {
	$ctx  = nabta_shop_context();
	$base = '' !== $base ? $base : $ctx['base_url'];
	$args = array();
	if ( 'search' === $ctx['type'] ) {
		$args['s']         = rawurlencode( $ctx['search'] );
		$args['post_type'] = 'product';
	}
	if ( ! empty( $f['category'] ) ) {
		$args['product_cat'] = $f['category'];
	}
	foreach ( array( 'min_price', 'max_price' ) as $k ) {
		if ( isset( $f[ $k ] ) && null !== $f[ $k ] ) {
			$args[ $k ] = (string) ( floor( $f[ $k ] ) === (float) $f[ $k ] ? (int) $f[ $k ] : $f[ $k ] );
		}
	}
	if ( ! empty( $f['stock'] ) ) {
		$args['filter_stock_status'] = 'instock';
	}
	if ( ! empty( $f['on_sale'] ) ) {
		$args['on_sale'] = '1';
	}
	if ( ! empty( $f['brands'] ) ) {
		$args['product_brand'] = implode( ',', $f['brands'] );
	}
	foreach ( (array) ( $f['attributes'] ?? array() ) as $tax => $data ) {
		if ( empty( $data['terms'] ) ) {
			continue;
		}
		$name                           = wc_attribute_taxonomy_slug( $tax );
		$args[ 'filter_' . $name ]      = implode( ',', $data['terms'] );
		$args[ 'query_type_' . $name ]  = 'and' === ( $data['query_type'] ?? 'or' ) ? 'and' : 'or';
	}
	if ( ! empty( $f['orderby'] ) ) {
		$args['orderby'] = $f['orderby'];
	}
	return $args ? add_query_arg( $args, $base ) : $base;
}

function nabta_shop_reset_url(): string {
	return nabta_shop_build_url( nabta_shop_empty_filters() );
}

/**
 * Link for a category inside the rail: the term archive (plus the active filters), or, inside a search,
 * the same search narrowed by product_cat. Null means "all categories".
 */
function nabta_shop_category_url( ?WP_Term $term ): string {
	$ctx = nabta_shop_context();
	$f   = nabta_shop_filters();
	if ( 'search' === $ctx['type'] ) {
		$f['category'] = $term ? $term->slug : null;
		return nabta_shop_build_url( $f );
	}
	$f['category'] = null;
	$base          = $term ? get_term_link( $term ) : wc_get_page_permalink( 'shop' );
	return nabta_shop_build_url( $f, is_string( $base ) ? $base : '' );
}

/**
 * Human price for chips and labels: "1,000 ج.م" as plain text.
 */
function nabta_shop_price_text( float $amount ): string {
	return trim( html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Slider step for a price range: about 200 stops, rounded to 1 / 2 / 5 × 10ⁿ so one arrow press moves a readable amount
 * (31,700 EGP → 200; 2,000 → 10; 300 → 2). The rail snaps its bounds outwards to this step so both ends stay reachable.
 */
function nabta_shop_price_step( float $range ): int {
	$raw = $range / 200;
	if ( $raw <= 1 ) {
		return 1;
	}
	$magnitude = 10 ** (int) floor( log10( $raw ) );
	$unit      = $raw / $magnitude; // 1 … 10
	$nice      = $unit < 1.5 ? 1 : ( $unit < 3.5 ? 2 : ( $unit < 7.5 ? 5 : 10 ) );
	return (int) round( $nice * $magnitude );
}

/**
 * Applied-filter chips: label + the URL that removes just that filter.
 *
 * @return array<int,array{label:string,url:string}>
 */
function nabta_shop_chips(): array {
	$f     = nabta_shop_filters();
	$chips = array();
	if ( $f['category'] ) {
		$t = get_term_by( 'slug', $f['category'], 'product_cat' );
		if ( $t instanceof WP_Term ) {
			/* translators: %s: category name */
			$chips[] = array( 'label' => sprintf( __( 'Category: %s', 'nabta' ), $t->name ), 'url' => nabta_shop_build_url( array_merge( $f, array( 'category' => null ) ) ) );
		}
	}
	if ( null !== $f['min_price'] || null !== $f['max_price'] ) {
		if ( null !== $f['min_price'] && null !== $f['max_price'] ) {
			/* translators: 1: minimum price 2: maximum price */
			$range = sprintf( __( '%1$s to %2$s', 'nabta' ), nabta_shop_price_text( $f['min_price'] ), nabta_shop_price_text( $f['max_price'] ) );
		} elseif ( null !== $f['min_price'] ) {
			/* translators: %s: minimum price */
			$range = sprintf( __( 'From %s', 'nabta' ), nabta_shop_price_text( $f['min_price'] ) );
		} else {
			/* translators: %s: maximum price */
			$range = sprintf( __( 'Up to %s', 'nabta' ), nabta_shop_price_text( $f['max_price'] ) );
		}
		/* translators: %s: price range */
		$chips[] = array( 'label' => sprintf( __( 'Price: %s', 'nabta' ), $range ), 'url' => nabta_shop_build_url( array_merge( $f, array( 'min_price' => null, 'max_price' => null ) ) ) );
	}
	if ( $f['stock'] ) {
		$chips[] = array( 'label' => __( 'In stock only', 'nabta' ), 'url' => nabta_shop_build_url( array_merge( $f, array( 'stock' => false ) ) ) );
	}
	if ( $f['on_sale'] ) {
		$chips[] = array( 'label' => __( 'On sale only', 'nabta' ), 'url' => nabta_shop_build_url( array_merge( $f, array( 'on_sale' => false ) ) ) );
	}
	foreach ( $f['brands'] as $slug ) {
		$t       = get_term_by( 'slug', $slug, 'product_brand' );
		$rest    = array_values( array_diff( $f['brands'], array( $slug ) ) );
		$chips[] = array( 'label' => $t instanceof WP_Term ? $t->name : $slug, 'url' => nabta_shop_build_url( array_merge( $f, array( 'brands' => $rest ) ) ) );
	}
	foreach ( $f['attributes'] as $tax => $data ) {
		foreach ( $data['terms'] as $slug ) {
			$t    = get_term_by( 'slug', $slug, $tax );
			$rest = array_values( array_diff( $data['terms'], array( $slug ) ) );
			$attr = $f['attributes'];
			if ( $rest ) {
				$attr[ $tax ]['terms'] = $rest;
			} else {
				unset( $attr[ $tax ] );
			}
			$chips[] = array(
				'label' => wc_attribute_label( $tax ) . ': ' . ( $t instanceof WP_Term ? $t->name : $slug ),
				'url'   => nabta_shop_build_url( array_merge( $f, array( 'attributes' => $attr ) ) ),
			);
		}
	}
	return $chips;
}

function nabta_shop_total(): int {
	return isset( $GLOBALS['wp_query'] ) ? (int) $GLOBALS['wp_query']->found_posts : 0;
}

/* ---------- facet engine: honest counts from the products of this context ---------- */

/**
 * Product IDs of the context (category ignored, no facet filters): what the main query would list
 * before any filter. Visibility rules mirror WC_Query::get_tax_query().
 *
 * @return int[]
 */
function nabta_shop_root_ids( array $ctx ): array {
	$vis  = wc_get_product_visibility_term_ids();
	$hide = array( 'search' === $ctx['type'] ? ( $vis['exclude-from-search'] ?? 0 ) : ( $vis['exclude-from-catalog'] ?? 0 ) );
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$hide[] = $vis['outofstock'] ?? 0;
	}
	$tax_query = array(
		array(
			'taxonomy' => 'product_visibility',
			'field'    => 'term_taxonomy_id',
			'terms'    => array_values( array_filter( array_map( 'intval', $hide ) ) ),
			'operator' => 'NOT IN',
		),
	);
	if ( 'term' === $ctx['type'] && $ctx['page_term'] ) {
		$tax_query[] = array(
			'taxonomy' => $ctx['page_term']->taxonomy,
			'field'    => 'term_id',
			'terms'    => array( (int) $ctx['page_term']->term_id ),
		);
	}
	$args = array(
		'post_type'              => 'product',
		'post_status'            => 'publish',
		'fields'                 => 'ids',
		'posts_per_page'         => -1,
		'no_found_rows'          => true,
		'ignore_sticky_posts'    => true,
		'orderby'                => 'ID',
		'order'                  => 'ASC',
		'tax_query'              => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	);
	if ( 'search' === $ctx['type'] ) {
		$args['s'] = $ctx['search'];
	}
	$q = new WP_Query( $args );
	return array_map( 'intval', (array) $q->posts );
}

/**
 * Sort attribute terms by their numeric size when they look like "128GB" / "1TB", else naturally.
 *
 * @param WP_Term[] $terms Terms.
 * @return WP_Term[]
 */
function nabta_shop_sort_terms( array $terms ): array {
	$units = array( 'MB' => 1, 'GB' => 1024, 'TB' => 1024 * 1024 );
	$value = static function ( WP_Term $t ) use ( $units ): ?float {
		if ( preg_match( '/^\s*(\d+(?:\.\d+)?)\s*(MB|GB|TB)\s*$/i', $t->name, $m ) ) {
			return (float) $m[1] * $units[ strtoupper( $m[2] ) ];
		}
		return null;
	};
	usort(
		$terms,
		static function ( WP_Term $a, WP_Term $b ) use ( $value ): int {
			$va = $value( $a );
			$vb = $value( $b );
			if ( null !== $va && null !== $vb ) {
				return $va <=> $vb;
			}
			$oa = (int) ( $a->menu_order_value ?? 0 );
			$ob = (int) ( $b->menu_order_value ?? 0 );
			if ( $oa !== $ob ) {
				return $oa <=> $ob;
			}
			return strnatcasecmp( $a->name, $b->name );
		}
	);
	return $terms;
}

/**
 * Counts for every facet, each computed with all active filters except its own (so a choice never
 * hides its siblings), plus the price bounds. One pass over the context's products; cached per request.
 *
 * @return array{root_total:int,total:int,categories:array<int,int>,price:array{min:?float,max:?float},stock:int,on_sale:int,brands:array<int,int>,attributes:array<string,array<int,int>>,attribute_taxonomies:string[]}
 */
function nabta_shop_facets(): array {
	static $cache = null;
	if ( is_array( $cache ) ) {
		return $cache;
	}
	global $wpdb;
	$ctx = nabta_shop_context();
	$f   = nabta_shop_filters();

	$attr_taxes = array();
	foreach ( wc_get_attribute_taxonomies() as $a ) {
		$tax = wc_attribute_taxonomy_name( $a->attribute_name );
		if ( taxonomy_exists( $tax ) ) {
			$attr_taxes[] = $tax;
		}
	}
	$has_brands = taxonomy_exists( 'product_brand' );
	$cache      = array(
		'root_total'           => 0,
		'total'                => 0,
		'categories'           => array(),
		'price'                => array( 'min' => null, 'max' => null ),
		'stock'                => 0,
		'on_sale'              => 0,
		'brands'               => array(),
		'attributes'           => array_fill_keys( $attr_taxes, array() ),
		'attribute_taxonomies' => $attr_taxes,
	);

	$ids = nabta_shop_root_ids( $ctx );
	if ( ! $ids ) {
		return $cache;
	}

	$in   = implode( ',', array_map( 'absint', $ids ) );
	$rows = $wpdb->get_results( "SELECT product_id, min_price, max_price, stock_status FROM {$wpdb->wc_product_meta_lookup} WHERE product_id IN ({$in})", OBJECT_K ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery -- integer list built above.
	$sale = array_flip( array_map( 'intval', (array) wc_get_product_ids_on_sale() ) );
	$taxes = array_merge( array( 'product_cat' ), $has_brands ? array( 'product_brand' ) : array(), $attr_taxes );
	$rels  = wp_get_object_terms( $ids, $taxes, array( 'fields' => 'all_with_object_id' ) );

	$products = array();
	foreach ( $ids as $id ) {
		$row             = $rows[ $id ] ?? null;
		$products[ $id ] = array(
			'min'   => $row ? (float) $row->min_price : 0.0,
			'max'   => $row ? (float) $row->max_price : 0.0,
			'stock' => $row ? (string) $row->stock_status : 'instock',
			'sale'  => isset( $sale[ $id ] ),
			'terms' => array(),
		);
	}
	if ( ! is_wp_error( $rels ) ) {
		foreach ( $rels as $t ) {
			$pid = (int) $t->object_id;
			if ( ! isset( $products[ $pid ] ) ) {
				continue;
			}
			$products[ $pid ]['terms'][ $t->taxonomy ][ (int) $t->term_id ] = true;
			if ( 'product_cat' === $t->taxonomy ) {
				foreach ( get_ancestors( (int) $t->term_id, 'product_cat', 'taxonomy' ) as $anc ) {
					$products[ $pid ]['terms']['product_cat'][ (int) $anc ] = true;
				}
			}
		}
	}

	// Selected slugs to term IDs.
	$cat_id    = $ctx['term'] ? (int) $ctx['term']->term_id : 0;
	$brand_ids = array();
	foreach ( $f['brands'] as $slug ) {
		$t = $has_brands ? get_term_by( 'slug', $slug, 'product_brand' ) : false;
		if ( $t instanceof WP_Term ) {
			$brand_ids[ (int) $t->term_id ] = true;
		}
	}
	$attr_sel = array();
	foreach ( $f['attributes'] as $tax => $data ) {
		$sel = array();
		foreach ( $data['terms'] as $slug ) {
			$t = get_term_by( 'slug', $slug, $tax );
			if ( $t instanceof WP_Term ) {
				$sel[ (int) $t->term_id ] = true;
			}
		}
		if ( $sel ) {
			$attr_sel[ $tax ] = array( 'ids' => $sel, 'type' => $data['query_type'] );
		}
	}

	$lo = null;
	$hi = null;
	foreach ( $products as $p ) {
		$m             = array();
		$m['category'] = ! $cat_id || isset( $p['terms']['product_cat'][ $cat_id ] );
		$m['price']    = ! ( null !== $f['max_price'] && $f['max_price'] < $p['min'] ) && ! ( null !== $f['min_price'] && $f['min_price'] > $p['max'] );
		$m['stock']    = ! $f['stock'] || 'instock' === $p['stock'];
		$m['sale']     = ! $f['on_sale'] || $p['sale'];
		$m['brands']   = ! $brand_ids || (bool) array_intersect_key( $brand_ids, $p['terms']['product_brand'] ?? array() );
		foreach ( $attr_taxes as $tax ) {
			if ( empty( $attr_sel[ $tax ] ) ) {
				$m[ $tax ] = true;
				continue;
			}
			$hits      = count( array_intersect_key( $attr_sel[ $tax ]['ids'], $p['terms'][ $tax ] ?? array() ) );
			$m[ $tax ] = 'and' === $attr_sel[ $tax ]['type'] ? $hits === count( $attr_sel[ $tax ]['ids'] ) : $hits > 0;
		}
		$all_but = static function ( string $skip ) use ( $m ): bool {
			foreach ( $m as $k => $ok ) {
				if ( $k !== $skip && ! $ok ) {
					return false;
				}
			}
			return true;
		};
		if ( ! in_array( false, $m, true ) ) {
			++$cache['total'];
		}
		if ( $all_but( 'category' ) ) {
			++$cache['root_total'];
			foreach ( array_keys( $p['terms']['product_cat'] ?? array() ) as $tid ) {
				$cache['categories'][ $tid ] = ( $cache['categories'][ $tid ] ?? 0 ) + 1;
			}
		}
		if ( $all_but( 'price' ) ) {
			$lo = null === $lo ? $p['min'] : min( $lo, $p['min'] );
			$hi = null === $hi ? $p['max'] : max( $hi, $p['max'] );
		}
		if ( 'instock' === $p['stock'] && $all_but( 'stock' ) ) {
			++$cache['stock'];
		}
		if ( $p['sale'] && $all_but( 'sale' ) ) {
			++$cache['on_sale'];
		}
		if ( $has_brands && $all_but( 'brands' ) ) {
			foreach ( array_keys( $p['terms']['product_brand'] ?? array() ) as $tid ) {
				$cache['brands'][ $tid ] = ( $cache['brands'][ $tid ] ?? 0 ) + 1;
			}
		}
		foreach ( $attr_taxes as $tax ) {
			if ( $all_but( $tax ) ) {
				foreach ( array_keys( $p['terms'][ $tax ] ?? array() ) as $tid ) {
					$cache['attributes'][ $tax ][ $tid ] = ( $cache['attributes'][ $tax ][ $tid ] ?? 0 ) + 1;
				}
			}
		}
	}
	$cache['price'] = array( 'min' => $lo, 'max' => $hi );
	return $cache;
}

/**
 * Terms of a taxonomy worth listing: counted in this context or currently selected.
 *
 * @param string   $taxonomy Taxonomy.
 * @param int[]    $counts   term_id => count.
 * @param string[] $selected Selected slugs.
 * @return WP_Term[]
 */
function nabta_shop_facet_terms( string $taxonomy, array $counts, array $selected = array() ): array {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'orderby'    => 'menu_order',
		)
	);
	if ( ! is_array( $terms ) ) {
		return array();
	}
	$keep = array();
	foreach ( $terms as $i => $t ) {
		$t->menu_order_value = $i; // keeps WooCommerce's menu order as the tiebreaker.
		if ( ! empty( $counts[ $t->term_id ] ) || in_array( $t->slug, $selected, true ) ) {
			$keep[] = $t;
		}
	}
	return nabta_shop_sort_terms( $keep );
}

/* ---------- page assembly ---------- */

remove_action( 'woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_no_products_found', 'wc_no_products_found', 10 );

add_action( 'woocommerce_shop_loop_header', 'nabta_shop_header', 10 );
add_action( 'woocommerce_no_products_found', 'nabta_shop_no_products', 10 );
add_action( 'woocommerce_after_main_content', 'nabta_shop_close', 5 );

/**
 * Breadcrumb, page head, category tiles, toolbar, chips, then the two columns (rail + sheet, main).
 */
function nabta_shop_header(): void {
	if ( ! nabta_is_shop_archive() ) {
		return;
	}
	wc_setup_loop();
	$ctx     = nabta_shop_context();
	$filters = nabta_shop_filters();
	$facets  = nabta_shop_facets();
	$chips   = nabta_shop_chips();
	$total   = nabta_shop_total();
	$args    = compact( 'ctx', 'filters', 'facets', 'chips', 'total' );

	// Lets CSS hide the inline rail on small screens only when the sheet (JS) can take over.
	echo '<script>document.documentElement.classList.add("nabta-shop-js");</script>' . "\n";
	nabta_breadcrumb();
	get_template_part( 'template-parts/shop/header', null, $args );

	if ( nabta_shop_show_tiles( $ctx ) ) {
		$parent = 'category' === $ctx['type'] && $ctx['term'] ? (int) $ctx['term']->term_id : 0;
		$tiles  = do_shortcode( '[nabta_categories parent="' . $parent . '" limit="12"]' );
		if ( '' !== trim( $tiles ) ) {
			echo '<div class="shop-tiles" aria-label="' . ( $parent ? esc_attr__( 'Sub-categories', 'nabta' ) : esc_attr__( 'Categories', 'nabta' ) ) . '">' . $tiles . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output.
		}
	}

	get_template_part( 'template-parts/shop/toolbar', null, $args );
	echo '<div class="shop-layout">';
	echo '<aside class="shop-rail" id="shop-rail" aria-labelledby="shop-rail-title">';
	get_template_part( 'template-parts/shop/filters', null, $args );
	echo '</aside>';
	get_template_part( 'template-parts/shop/filter-sheet', null, $args );
	echo '<div class="shop-main" id="shop-main">';
}

function nabta_shop_close(): void {
	if ( ! nabta_is_shop_archive() ) {
		return;
	}
	echo '</div></div>';
}

function nabta_shop_no_products(): void {
	if ( ! nabta_is_shop_archive() ) {
		wc_get_template( 'loop/no-products-found.php' );
		return;
	}
	get_template_part( 'template-parts/shop/no-products', null, array( 'ctx' => nabta_shop_context(), 'filters' => nabta_shop_filters() ) );
}

/**
 * Category tiles: shop landing (top-level) or a category with children; never when filtering or paging.
 */
function nabta_shop_show_tiles( array $ctx ): bool {
	if ( ! in_array( $ctx['type'], array( 'shop', 'category' ), true ) || nabta_shop_has_filters() ) {
		return false;
	}
	return (int) get_query_var( 'paged' ) <= 1;
}

add_filter(
	'body_class',
	static function ( array $classes ): array {
		if ( nabta_is_shop_archive() ) {
			$classes[] = 'nabta-shop-archive';
		}
		return $classes;
	}
);

add_filter( 'woocommerce_is_filtered', static fn( $filtered ) => $filtered || ( nabta_is_shop_archive() && nabta_shop_has_filters() ) );

add_filter( 'woocommerce_page_title', static fn( $title ) => nabta_is_shop_archive() ? nabta_shop_context()['title'] : $title );

/**
 * A brand filter on a category URL makes WordPress treat the brand as the queried object; keep the
 * document title and breadcrumb on the category.
 */
function nabta_shop_hijacked_category(): ?WP_Term {
	if ( ! nabta_is_shop_archive() ) {
		return null;
	}
	$ctx = nabta_shop_context();
	if ( 'category' !== $ctx['type'] || ! $ctx['term'] ) {
		return null;
	}
	$queried = get_queried_object();
	return $queried instanceof WP_Term && $queried->term_id === $ctx['term']->term_id ? null : $ctx['term'];
}

add_filter(
	'document_title_parts',
	static function ( array $parts ): array {
		$term = nabta_shop_hijacked_category();
		if ( $term ) {
			$parts['title'] = $term->name;
		}
		return $parts;
	}
);

add_filter(
	'woocommerce_get_breadcrumb',
	static function ( array $crumbs ): array {
		$term = nabta_shop_hijacked_category();
		if ( ! $term ) {
			return $crumbs;
		}
		$out = array();
		if ( isset( $crumbs[0] ) ) {
			$out[] = $crumbs[0]; // Home.
		}
		$shop_id = wc_get_page_id( 'shop' );
		if ( $shop_id > 0 && (int) get_option( 'page_on_front' ) !== $shop_id ) {
			$out[] = array( get_the_title( $shop_id ), wc_get_page_permalink( 'shop' ) );
		}
		foreach ( array_reverse( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) ) as $anc_id ) {
			$anc = get_term( $anc_id, 'product_cat' );
			if ( $anc instanceof WP_Term ) {
				$out[] = array( $anc->name, get_term_link( $anc ) );
			}
		}
		$out[] = array( $term->name, get_term_link( $term ) );
		return $out;
	},
	10
);

/* ---------- script data ---------- */

/**
 * The six Arabic plural forms of a string, with %d kept, so JavaScript can pick one.
 *
 * @return string[]
 */
function nabta_shop_plural_forms( string $single, string $plural ): array {
	$forms = array();
	foreach ( array( 0, 1, 2, 3, 11, 100 ) as $n ) {
		// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralSingular,WordPress.WP.I18n.NonSingularStringLiteralPlural -- literals passed by the caller.
		$forms[] = _n( $single, $plural, $n, 'nabta' );
	}
	return $forms;
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! wp_script_is( 'nabta-shop', 'enqueued' ) || ! nabta_is_shop_archive() ) {
			return;
		}
		$ctx = nabta_shop_context();
		wp_localize_script(
			'nabta-shop',
			'nabtaShop',
			array(
				'countUrl'  => esc_url_raw( rest_url( 'wc/store/v1/products' ) ),
				'context'   => array(
					'search'   => $ctx['search'],
					'category' => 'category' === $ctx['type'] && $ctx['term'] ? $ctx['term']->slug : '',
					'brand'    => 'term' === $ctx['type'] && $ctx['page_term'] && 'product_brand' === $ctx['page_term']->taxonomy ? $ctx['page_term']->slug : '',
					'tag'      => 'term' === $ctx['type'] && $ctx['page_term'] && 'product_tag' === $ctx['page_term']->taxonomy ? $ctx['page_term']->slug : '',
				),
				'minorUnit' => (int) wc_get_price_decimals(),
				'showForms' => nabta_shop_plural_forms( 'Show %d product', 'Show %d products' ),
				'i18n'      => array(
					'apply'    => __( 'Apply filters', 'nabta' ),
					'updating' => __( 'Updating results…', 'nabta' ),
					'more'     => __( 'Show more', 'nabta' ),
					'less'     => __( 'Show less', 'nabta' ),
				),
			)
		);
	},
	30
);

