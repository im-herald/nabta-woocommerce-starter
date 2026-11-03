<?php
/**
 * Single product page: two-column layout, buy-box order, swatch-ready variation form, buy-now,
 * delivery facts from real configuration, tabs, reviews summary, related products, sticky mobile bar.
 *
 * Markup lives in template-parts/product/*.php; styles in assets/css/product.css; behaviour in assets/js/product.js.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/* ---------- breadcrumb + gallery column ---------- */

add_action( 'woocommerce_before_single_product', 'nabta_breadcrumb', 5 );

remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
add_action( 'woocommerce_before_single_product_summary', 'nabta_product_media_open', 19 );
add_action( 'woocommerce_before_single_product_summary', 'nabta_product_media_close', 21 );

/**
 * Opens the gallery column. Cut-out renders (png/svg/webp/avif) keep their whitespace; photographs fill the stage.
 */
function nabta_product_media_open(): void {
	global $product;
	$classes = array( 'product__media' );
	$mime    = $product instanceof WC_Product && $product->get_image_id() ? (string) get_post_mime_type( $product->get_image_id() ) : '';
	if ( in_array( $mime, array( 'image/png', 'image/svg+xml', 'image/webp', 'image/avif' ), true ) ) {
		$classes[] = 'product__media--contain';
	}
	/* translators: 1: image position 2: total images (thumbnail accessible name) */
	// Outer column spans only the first grid row, so the sticky gallery inside it can never slide over the tabs or related rows.
	echo '<div class="product__media-col"><div class="' . esc_attr( implode( ' ', $classes ) ) . '" data-thumb-label="' . esc_attr__( 'Image %1$d of %2$d', 'nabta' ) . '">';
}

function nabta_product_media_close(): void {
	global $product;
	if ( $product instanceof WC_Product ) {
		echo nabta_illustrative_label( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes.
	}
	echo '</div></div>';
}

/* ---------- buy box order ---------- */

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

add_action( 'woocommerce_single_product_summary', 'nabta_product_title', 5 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 7 );
add_action( 'woocommerce_single_product_summary', 'nabta_product_rating', 8 );
add_action( 'woocommerce_single_product_summary', 'nabta_product_price', 10 );
add_action( 'woocommerce_single_product_summary', 'nabta_product_stock', 12 );
// 30: woocommerce_template_single_add_to_cart (core) renders the cart form; the CTA row is wrapped below.
add_action( 'woocommerce_single_product_summary', 'nabta_product_out_of_stock', 31 );
add_action( 'woocommerce_single_product_summary', 'nabta_product_facts', 35 );
add_action( 'woocommerce_single_product_summary', 'nabta_product_meta', 40 );

/**
 * Renders a buy-box part with the current product.
 */
function nabta_product_part( string $slug ): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	get_template_part( 'template-parts/product/' . $slug, null, array( 'product' => $product ) );
}

function nabta_product_title(): void {
	nabta_product_part( 'title' );
}

/**
 * Rating summary row, only when real reviews exist. The link switches to the reviews tab (handled by wc-single-product).
 */
function nabta_product_rating(): void {
	global $product;
	if ( ! $product instanceof WC_Product || ! wc_review_ratings_enabled() || $product->get_review_count() < 1 ) {
		return;
	}
	echo '<a class="rating-link product__rating woocommerce-review-link" href="#reviews" rel="nofollow">' . nabta_rating_row( $product, false ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes.
}

function nabta_product_price(): void {
	nabta_product_part( 'price' );
}

function nabta_product_stock(): void {
	nabta_product_part( 'stock' );
}

/**
 * Simple product that cannot be bought right now: clear state with the wishlist CTA (core prints no form).
 */
function nabta_product_out_of_stock(): void {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_type( 'simple' ) ) {
		return;
	}
	if ( $product->is_purchasable() && $product->is_in_stock() ) {
		return;
	}
	nabta_product_part( 'out-of-stock' );
}

function nabta_product_facts(): void {
	nabta_product_part( 'facts' );
}

function nabta_product_meta(): void {
	nabta_product_part( 'meta' );
}

// The theme prints its own stock badge in the buy box; drop core's <p class="stock"> for the parent product only.
// Variations keep theirs: it feeds availability_html in the variation JSON that product.js reads.
add_filter(
	'woocommerce_get_stock_html',
	static function ( $html, $product ) {
		if ( $product instanceof WC_Product && ! $product->is_type( 'variation' ) && is_product() && doing_action( 'woocommerce_single_product_summary' ) ) {
			return '';
		}
		return $html;
	},
	10,
	2
);

// TI Wishlist already prints its heart inside the cart form (after the button); the extra summary copy goes.
add_action(
	'wp',
	static function (): void {
		remove_action( 'woocommerce_single_product_summary', 'tinvwl_view_addto_htmlout', 29 );
		remove_action( 'woocommerce_single_product_summary', 'tinvwl_view_addto_htmlout', 31 );
	}
);

/* ---------- CTA row inside the cart form + buy now ---------- */

add_action( 'woocommerce_before_add_to_cart_button', 'nabta_product_cta_open', 5 );
add_action( 'woocommerce_after_add_to_cart_button', 'nabta_product_cta_close', 30 );

function nabta_product_cta_open(): void {
	echo '<div class="product__cta">';
}

/**
 * Closes the CTA row (quantity, add to cart, wishlist heart from TI at priority 20) and adds "buy now":
 * a second submit button whose name is picked up on wp_loaded and redirected to checkout.
 */
function nabta_product_cta_close(): void {
	global $product;
	echo '</div>';
	if ( ! $product instanceof WC_Product || ! $product->is_type( array( 'simple', 'variable' ) ) || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	echo '<button type="submit" name="nabta_buy_now" value="' . (int) $product->get_id() . '" class="button button--ghost button--block product__buynow" data-nabta-buy-now><span>' . esc_html__( 'Buy now', 'nabta' ) . '</span>' . nabta_icon( 'arrow-end', array( 'size' => 18 ) ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- icon helper escapes.
}

// Buy now: the submit button carries the product ID under nabta_buy_now (the core add-to-cart button is not the submitter).
add_action(
	'wp_loaded',
	static function (): void {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- mirrors core's nonce-less ?add-to-cart= contract; the cart write is still validated by WooCommerce.
		if ( isset( $_REQUEST['nabta_buy_now'] ) && ! isset( $_REQUEST['add-to-cart'] ) && is_numeric( wp_unslash( $_REQUEST['nabta_buy_now'] ) ) ) {
			$_REQUEST['add-to-cart'] = absint( wp_unslash( $_REQUEST['nabta_buy_now'] ) );
		}
		// phpcs:enable
	},
	15
);

add_filter(
	'woocommerce_add_to_cart_redirect',
	static function ( $url, $product = null ) {
		if ( ! empty( $_REQUEST['nabta_buy_now'] ) && function_exists( 'wc_get_checkout_url' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return wc_get_checkout_url();
		}
		return $url;
	},
	10,
	2
);

/* ---------- delivery facts from real configuration ---------- */

/**
 * The shipping zone that serves the store's own country (the demo's "مصر" zone). Null when none matches.
 */
function nabta_product_shipping_zone(): ?WC_Shipping_Zone {
	static $zone = null;
	static $done = false;
	if ( $done ) {
		return $zone;
	}
	$done = true;
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return null;
	}
	$base    = wc_get_base_location();
	$package = array(
		'destination' => array(
			'country'   => (string) ( $base['country'] ?? '' ),
			'state'     => (string) ( $base['state'] ?? '' ),
			'postcode'  => '',
			'city'      => '',
			'address'   => '',
			'address_1' => '',
			'address_2' => '',
		),
	);
	$match   = WC_Shipping_Zones::get_zone_matching_package( $package );
	$zone    = $match instanceof WC_Shipping_Zone ? $match : null;
	return $zone;
}

/**
 * Plain-text money (wc_price without markup).
 */
function nabta_product_money( float $amount ): string {
	return trim( wp_strip_all_tags( html_entity_decode( wc_price( $amount ), ENT_QUOTES, 'UTF-8' ) ) );
}

/**
 * One line per enabled shipping method: label + cost, read from the method's own settings. Nothing is assumed.
 *
 * @return array{label:string,value:string}
 */
function nabta_product_shipping_method_line( WC_Shipping_Method $method ): array {
	$label = trim( wp_strip_all_tags( (string) $method->get_title() ) );
	$cost  = (string) $method->get_option( 'cost', '' );
	switch ( $method->id ) {
		case 'free_shipping':
			$requires = (string) $method->get_option( 'requires', '' );
			$min      = (float) $method->get_option( 'min_amount', 0 );
			if ( in_array( $requires, array( 'min_amount', 'either', 'both' ), true ) && $min > 0 ) {
				$amount = nabta_product_money( $min );
				$digits = wc_trim_zeros( number_format( $min, 0, '.', ',' ) );
				if ( false === mb_strpos( $label, $digits ) && false === mb_strpos( $label, $amount ) ) {
					/* translators: %s: minimum order amount */
					$label .= ' (' . sprintf( __( 'For orders over %s', 'nabta' ), $amount ) . ')';
				}
			}
			return array( 'label' => $label, 'value' => __( 'Free', 'nabta' ) );
		case 'local_pickup':
			if ( '' === $cost || ( is_numeric( $cost ) && (float) $cost <= 0 ) ) {
				return array( 'label' => $label, 'value' => __( 'Free', 'nabta' ) );
			}
			// fall through to numeric handling.
		default:
			if ( '' === $cost ) {
				return array( 'label' => $label, 'value' => __( 'Free', 'nabta' ) );
			}
			if ( is_numeric( $cost ) ) {
				return array( 'label' => $label, 'value' => (float) $cost > 0 ? nabta_product_money( (float) $cost ) : __( 'Free', 'nabta' ) );
			}
			return array( 'label' => $label, 'value' => __( 'Calculated at checkout', 'nabta' ) ); // cost formula ([qty], [fee]).
	}
}

/**
 * Rows for the delivery facts box. Every row comes from live configuration: shipping zone methods, enabled
 * gateways, the returns policy page. Never a date, never a promise.
 *
 * @return array<int, array{icon:string,title:string,items?:array,text?:string,url?:string,link?:string}>
 */
function nabta_product_delivery_rows( WC_Product $product ): array {
	$rows = array();

	if ( $product->needs_shipping() ) {
		$zone  = nabta_product_shipping_zone();
		$items = array();
		if ( $zone ) {
			foreach ( $zone->get_shipping_methods( true ) as $method ) {
				if ( $method instanceof WC_Shipping_Method ) {
					$items[] = nabta_product_shipping_method_line( $method );
				}
			}
		}
		$row = array(
			'icon'  => 'truck',
			/* translators: %s: shipping zone name */
			'title' => $zone && $zone->get_id() ? sprintf( __( 'Delivery in %s', 'nabta' ), $zone->get_zone_name() ) : __( 'Shipping', 'nabta' ),
		);
		if ( $items ) {
			$row['items'] = $items;
		} else {
			$row['text'] = __( 'Shipping is calculated at checkout.', 'nabta' );
		}
		$rows[] = $row;
	}

	$gateways = array();
	if ( WC()->payment_gateways() ) {
		foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
			if ( 'yes' === $gateway->enabled ) {
				$gateways[] = array( 'label' => trim( wp_strip_all_tags( (string) $gateway->get_title() ) ), 'value' => '' );
			}
		}
	}
	if ( $gateways ) {
		$rows[] = array(
			'icon'  => 'cash',
			'title' => __( 'Payment', 'nabta' ),
			'items' => $gateways,
		);
	}

	$returns_id = (int) wc_get_page_id( 'refund_returns' );
	if ( $returns_id > 0 && 'publish' === get_post_status( $returns_id ) ) {
		$rows[] = array(
			'icon'  => 'returns',
			'title' => __( 'Returns and exchanges', 'nabta' ),
			'text'  => __( 'Read the returns policy before you buy.', 'nabta' ),
			'url'   => (string) get_permalink( $returns_id ),
			'link'  => __( 'Returns policy', 'nabta' ),
		);
	}

	return (array) apply_filters( 'nabta_product_delivery_rows', $rows, $product );
}

/* ---------- tabs, reviews ---------- */

// Tab titles already name the content; the inner headings would repeat them.
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string' );

add_filter(
	'woocommerce_product_tabs',
	static function ( array $tabs ): array {
		if ( isset( $tabs['reviews'] ) ) {
			$tabs['reviews']['callback'] = 'nabta_product_reviews_tab';
		}
		return $tabs;
	},
	60
);

/**
 * Reviews tab: rating summary (real counts only) above WooCommerce's list and form.
 */
function nabta_product_reviews_tab(): void {
	global $product;
	if ( $product instanceof WC_Product && wc_review_ratings_enabled() && $product->get_review_count() > 0 ) {
		get_template_part( 'template-parts/product/reviews-summary', null, array( 'product' => $product ) );
	}
	comments_template();
}

add_filter(
	'woocommerce_product_review_comment_form_args',
	static function ( array $args ): array {
		$args['class_form']    = 'comment-form nabta-form';
		$args['class_submit']  = 'button button--primary';
		$args['submit_button'] = '<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s</button>';
		return $args;
	}
);

add_filter( 'woocommerce_review_gravatar_size', static fn() => 48 );

/* ---------- related products: shared card, 4-up, section head with "view all" into the product's category ---------- */

add_filter(
	'woocommerce_output_related_products_args',
	static fn( array $args ) => array_merge( $args, array( 'posts_per_page' => 4, 'columns' => 4 ) )
);
add_filter( 'woocommerce_product_related_products_heading', static fn() => __( 'You may also like', 'nabta' ) );

remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
add_action( 'woocommerce_after_single_product_summary', 'nabta_product_related', 20 );

/**
 * The category "view all" points to: the most specific one, the same pick as the breadcrumb.
 */
function nabta_product_primary_category( WC_Product $product ): ?WP_Term {
	$default = (int) get_option( 'default_product_cat' );
	$terms   = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'orderby' => 'parent', 'order' => 'DESC' ) );
	foreach ( (array) $terms as $term ) {
		if ( $term instanceof WP_Term && (int) $term->term_id !== $default ) {
			return $term;
		}
	}
	return null;
}

/**
 * Core's related output with the home sections' head idiom (title + "view all") instead of the bare <h2>.
 * The head prints through woocommerce_before_template_part when the product loop starts, so the template stays core's.
 */
function nabta_product_related(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$title = (string) apply_filters( 'woocommerce_product_related_products_heading', __( 'You may also like', 'nabta' ) );
	$cat   = nabta_product_primary_category( $product );
	$url   = $cat ? get_term_link( $cat ) : '';
	$head  = '<header class="nabta-section__head"><h2 class="nabta-section__title">' . esc_html( $title ) . '</h2>';
	if ( $cat && is_string( $url ) ) {
		/* translators: %s: category name */
		$head .= '<a class="nabta-section__more" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( sprintf( __( 'View all in %s', 'nabta' ), $cat->name ) ) . '">' . esc_html__( 'View all', 'nabta' ) . nabta_icon( 'arrow-end' ) . '</a>';
	}
	$head .= '</header>';
	$print = static function ( $template_name ) use ( $head ): void {
		if ( 'loop/loop-start.php' === $template_name ) {
			echo $head; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building.
		}
	};
	add_filter( 'woocommerce_product_related_products_heading', '__return_empty_string', 99 );
	add_action( 'woocommerce_before_template_part', $print );
	woocommerce_output_related_products();
	remove_action( 'woocommerce_before_template_part', $print );
	remove_filter( 'woocommerce_product_related_products_heading', '__return_empty_string', 99 );
}

/* ---------- data for product.js: the stock rule of nabta_stock_state(), so the badge stays honest after a selection ---------- */

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! wp_script_is( 'nabta-product', 'enqueued' ) ) {
			return;
		}
		$left = array();
		foreach ( array( 0, 1, 2, 3, 11, 100 ) as $n ) {
			/* translators: %d: units left */
			$left[] = _n( 'Only %d left', 'Only %d left', $n, 'nabta' ); // the six plural forms with %d kept; product.js picks one.
		}
		wp_localize_script(
			'nabta-product',
			'nabtaProduct',
			array(
				'stock' => array(
					'low'       => max( 3, (int) get_option( 'woocommerce_notify_low_stock_amount', 3 ) ),
					'inStock'   => __( 'In stock', 'nabta' ),
					'out'       => __( 'Out of stock', 'nabta' ),
					'backorder' => __( 'Available on backorder', 'nabta' ),
					'left'      => $left,
				),
			)
		);
	},
	30
);

/* ---------- sticky mobile buy bar ---------- */

add_action(
	'woocommerce_after_single_product',
	static function (): void {
		global $product;
		if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			return;
		}
		get_template_part( 'template-parts/product/sticky-bar', null, array( 'product' => $product ) );
	},
	20
);
