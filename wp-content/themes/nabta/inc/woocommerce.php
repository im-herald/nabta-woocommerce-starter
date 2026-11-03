<?php
/**
 * WooCommerce presentation hooks: wrappers, loop card, images, fragments, pagination.
 * Page-specific hooks (single product, cart, checkout, account) live in inc/woocommerce-*.php files.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/* ---------- wrappers ---------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

add_action( 'woocommerce_before_main_content', static function (): void { echo '<div class="container site-content">'; }, 10 );
add_action( 'woocommerce_after_main_content', static function (): void { echo '</div>'; }, 10 );

/* ---------- loop card: our template owns the markup, so default hooks go ---------- */

remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

add_filter( 'single_product_archive_thumbnail_size', static fn() => 'woocommerce_thumbnail' );
add_filter( 'woocommerce_product_thumbnails_columns', static fn() => 4 );
add_filter( 'woocommerce_gallery_thumbnail_size', static fn() => array( 160, 160 ) );

/* ---------- loop add-to-cart button: icon + accessible label ---------- */

add_filter(
	'woocommerce_loop_add_to_cart_link',
	static function ( string $html, WC_Product $product, array $args ): string {
		$label = $product->add_to_cart_text();
		$icon  = $product->is_type( 'variable' ) ? 'chevron-end' : ( $product->is_in_stock() ? 'bag' : 'bell' );
		$class = 'button product-card__btn ' . ( ( $product->is_purchasable() && $product->is_in_stock() ) || $product->is_type( 'variable' ) ? 'button--primary' : 'button--ghost' ) . ' ' . ( $args['class'] ?? '' );
		$attrs = isset( $args['attributes'] ) ? wc_implode_html_attributes( $args['attributes'] ) : '';
		return sprintf(
			'<a href="%s" data-quantity="%s" class="%s" %s>%s<span>%s</span></a>',
			esc_url( $product->add_to_cart_url() ),
			esc_attr( $args['quantity'] ?? 1 ),
			esc_attr( $class ),
			$attrs,
			nabta_icon( $icon, array( 'size' => 18 ) ),
			esc_html( $label )
		);
	},
	10,
	3
);

/* ---------- header cart count + drawer fragments ---------- */

add_filter(
	'woocommerce_add_to_cart_fragments',
	static function ( array $fragments ): array {
		$count = nabta_cart_count();
		// Scoped key: the wishlist badge shares .cart-count but belongs to TI Wishlist.
		$fragments['.cart-count:not(.wishlist_products_counter_number)'] = '<span class="cart-count' . ( $count ? '' : ' cart-count--empty' ) . '" data-count="' . (int) $count . '">' . (int) $count . '</span>';
		ob_start();
		woocommerce_mini_cart();
		$fragments['div.widget_shopping_cart_content'] = '<div class="widget_shopping_cart_content">' . ob_get_clean() . '</div>';
		return $fragments;
	}
);

/* ---------- pagination / result count / ordering ---------- */

add_filter(
	'woocommerce_pagination_args',
	static fn( array $args ) => array_merge( $args, array(
		'prev_text' => nabta_icon( 'chevron-start', array( 'size' => 18 ) ) . '<span class="screen-reader-text">' . esc_html__( 'Previous page', 'nabta' ) . '</span>',
		'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'nabta' ) . '</span>' . nabta_icon( 'chevron-end', array( 'size' => 18 ) ),
		'type'      => 'list',
		'end_size'  => 2,
		'mid_size'  => 1,
	) )
);

add_filter(
	'woocommerce_catalog_orderby',
	static fn( array $opts ) => array(
		'menu_order' => __( 'Default sorting', 'nabta' ),
		'popularity' => __( 'Best sellers', 'nabta' ),
		'rating'     => __( 'Top rated', 'nabta' ),
		'date'       => __( 'Newest', 'nabta' ),
		'price'      => __( 'Price: low to high', 'nabta' ),
		'price-desc' => __( 'Price: high to low', 'nabta' ),
	)
);

/* ---------- misc ---------- */

// Product tabs: nothing to add; translated titles come from nabta-core.
// Notices: WooCommerce prints its own wrappers; the theme styles .woocommerce-message/-error/-info.

// Keep "on_sale" and brand filters in pagination links.
add_filter(
	'paginate_links',
	static function ( string $link ): string {
		foreach ( array( 'on_sale', 'product_brand' ) as $var ) {
			if ( isset( $_GET[ $var ] ) && '' !== $_GET[ $var ] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$link = add_query_arg( $var, sanitize_text_field( wp_unslash( (string) $_GET[ $var ] ) ), $link ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			}
		}
		return $link;
	}
);

// Page-specific hook files.
foreach ( array( 'shop', 'product', 'cart', 'checkout', 'account' ) as $part ) {
	$file = NABTA_DIR . '/inc/woocommerce-' . $part . '.php';
	if ( file_exists( $file ) ) {
		require $file;
	}
}
