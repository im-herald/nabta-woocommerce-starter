<?php
/**
 * Navigation: primary category bar with click-to-open text mega panels, mobile menu, footer menus.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

/**
 * Walker that adds a mega panel under product-category items at depth 0.
 */
class Nabta_Mega_Walker extends Walker_Nav_Menu {

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = array_filter( (array) $item->classes );
		$classes[] = 'site-nav__item';
		$is_cat  = 0 === $depth && 'taxonomy' === $item->type && 'product_cat' === $item->object;
		$term    = $is_cat ? get_term( (int) $item->object_id, 'product_cat' ) : null;
		$panel   = $term && ! is_wp_error( $term ) ? nabta_mega_panel( $term ) : '';
		if ( $panel ) {
			$classes[] = 'site-nav__item--mega';
		}
		$current = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true );
		$output .= '<li class="' . esc_attr( implode( ' ', array_unique( $classes ) ) ) . '">';
		if ( $panel ) {
			$pid     = 'mega-' . (int) $item->ID;
			$output .= '<a class="site-nav__link" href="' . esc_url( $item->url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $item->title ) . '</a>';
			$output .= '<button type="button" class="site-nav__toggle" aria-expanded="false" aria-controls="' . esc_attr( $pid ) . '" aria-label="' . esc_attr( sprintf( /* translators: %s: category */ __( 'Open the %s menu', 'nabta' ), $item->title ) ) . '">' . nabta_icon( 'chevron-down', array( 'size' => 16 ) ) . '</button>';
			$output .= '<div class="mega" id="' . esc_attr( $pid ) . '" hidden>' . $panel . '</div>';
		} else {
			$output .= '<a class="site-nav__link" href="' . esc_url( $item->url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $item->title ) . '</a>';
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Mega panel content for a category: sub-categories or key attributes, top products, brands, "view all".
 */
function nabta_mega_panel( WP_Term $term ): string {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}
	$key = 'nabta_mega_' . $term->term_id;
	$cached = get_transient( $key );
	if ( is_string( $cached ) ) {
		return $cached;
	}
	$children = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true ) );
	$products = wc_get_products( array( 'limit' => 3, 'status' => 'publish', 'visibility' => 'catalog', 'category' => array( $term->slug ), 'orderby' => 'date', 'order' => 'DESC' ) );
	$ids      = wc_get_products( array( 'limit' => 50, 'status' => 'publish', 'category' => array( $term->slug ), 'return' => 'ids' ) );
	$brands   = taxonomy_exists( 'product_brand' ) && $ids ? wp_get_object_terms( array_map( 'intval', $ids ), 'product_brand' ) : array();
	$brands   = is_array( $brands ) ? array_unique( array_filter( $brands, static fn( $b ) => $b instanceof WP_Term ), SORT_REGULAR ) : array();

	$html  = '<div class="mega__inner">';
	$html .= '<div class="mega__col mega__col--links"><h3 class="mega__title">' . esc_html( $term->name ) . '</h3>';
	if ( '' !== $term->description ) {
		$html .= '<p class="mega__desc">' . esc_html( $term->description ) . '</p>';
	}
	$html .= '<ul class="mega__links">';
	if ( $children && ! is_wp_error( $children ) ) {
		foreach ( $children as $c ) {
			$html .= '<li><a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( $c->name ) . '</a></li>';
		}
	}
	$html .= '<li><a href="' . esc_url( add_query_arg( 'on_sale', '1', get_term_link( $term ) ) ) . '">' . esc_html__( 'Deals in this category', 'nabta' ) . '</a></li>';
	$html .= '<li><a href="' . esc_url( add_query_arg( 'orderby', 'date', get_term_link( $term ) ) ) . '">' . esc_html__( 'New arrivals', 'nabta' ) . '</a></li>';
	$html .= '<li><a href="' . esc_url( add_query_arg( 'orderby', 'price', get_term_link( $term ) ) ) . '">' . esc_html__( 'Lowest price first', 'nabta' ) . '</a></li>';
	$html .= '</ul>';
	if ( $brands ) {
		$html .= '<h4 class="mega__subtitle">' . esc_html__( 'Brands', 'nabta' ) . '</h4><ul class="mega__brands">';
		foreach ( array_slice( $brands, 0, 8 ) as $b ) {
			$html .= '<li><a href="' . esc_url( add_query_arg( 'product_brand', $b->slug, get_term_link( $term ) ) ) . '">' . esc_html( $b->name ) . '</a></li>';
		}
		$html .= '</ul>';
	}
	$html .= '<a class="mega__all" href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( sprintf( /* translators: %s: category */ __( 'All %s', 'nabta' ), $term->name ) ) . nabta_icon( 'arrow-end', array( 'size' => 16 ) ) . '</a></div>';

	if ( $products ) {
		$html .= '<div class="mega__col mega__col--products"><h4 class="mega__subtitle">' . esc_html__( 'Latest', 'nabta' ) . '</h4><ul class="mega__products">';
		foreach ( $products as $p ) {
			$html .= '<li><a class="mega__product" href="' . esc_url( $p->get_permalink() ) . '">' . $p->get_image( 'woocommerce_gallery_thumbnail', array( 'loading' => 'lazy' ) ) . '<span class="mega__product-name">' . esc_html( $p->get_name() ) . '</span><span class="mega__product-price price">' . wp_kses_post( $p->get_price_html() ) . '</span></a></li>';
		}
		$html .= '</ul></div>';
	}
	$html .= '</div>';
	set_transient( $key, $html, HOUR_IN_SECONDS );
	return $html;
}

// Mega panels change with products/terms: clear caches on writes.
foreach ( array( 'save_post_product', 'edited_product_cat', 'created_product_cat', 'delete_product_cat', 'woocommerce_product_set_stock', 'woocommerce_variation_set_stock', 'set_object_terms', 'nabta_brand_updated' ) as $hook ) {
	add_action(
		$hook,
		static function (): void {
			global $wpdb;
			$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_nabta_mega_%' OR option_name LIKE '_transient_timeout_nabta_mega_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
	);
}

/**
 * Primary navigation bar. Falls back to the category list when no menu is assigned.
 */
function nabta_primary_nav(): void {
	echo '<nav class="site-nav" aria-label="' . esc_attr__( 'Categories', 'nabta' ) . '"><div class="container site-nav__row">';
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-nav__list',
				'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				'depth'          => 1,
				'walker'         => new Nabta_Mega_Walker(),
				'fallback_cb'    => false,
			)
		);
	} else {
		nabta_category_fallback_list( 'site-nav__list' );
	}
	echo '</div></nav>';
}

function nabta_category_fallback_list( string $class ): void {
	echo '<ul class="' . esc_attr( $class ) . '">';
	echo '<li class="site-nav__item"><a class="site-nav__link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'nabta' ) . '</a></li>';
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) ) as $t ) {
			echo '<li class="site-nav__item"><a class="site-nav__link" href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a></li>';
		}
		echo '<li class="site-nav__item"><a class="site-nav__link" href="' . esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ) . '">' . esc_html__( 'Deals', 'nabta' ) . '</a></li>';
		echo '<li class="site-nav__item"><a class="site-nav__link" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'All products', 'nabta' ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Mobile menu contents: categories (with thumbnails), deals, pages, account links.
 */
function nabta_mobile_menu(): void {
	echo '<ul class="mobile-menu__cats">';
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) ) as $t ) {
			$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
			echo '<li><a href="' . esc_url( get_term_link( $t ) ) . '">' . ( $thumb ? wp_get_attachment_image( $thumb, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : nabta_icon( 'tag' ) ) . '<span>' . esc_html( $t->name ) . '</span>' . nabta_icon( 'chevron-end', array( 'size' => 16, 'class' => 'mobile-menu__chev' ) ) . '</a></li>';
		}
		echo '<li><a href="' . esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ) . '">' . nabta_icon( 'percent' ) . '<span>' . esc_html__( 'Deals', 'nabta' ) . '</span>' . nabta_icon( 'chevron-end', array( 'size' => 16, 'class' => 'mobile-menu__chev' ) ) . '</a></li>';
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . nabta_icon( 'grid' ) . '<span>' . esc_html__( 'All products', 'nabta' ) . '</span>' . nabta_icon( 'chevron-end', array( 'size' => 16, 'class' => 'mobile-menu__chev' ) ) . '</a></li>';
	}
	echo '</ul>';
	if ( has_nav_menu( 'footer-help' ) ) {
		echo '<h3 class="mobile-menu__title">' . esc_html__( 'Help', 'nabta' ) . '</h3>';
		wp_nav_menu( array( 'theme_location' => 'footer-help', 'container' => false, 'menu_class' => 'mobile-menu__links', 'depth' => 1, 'fallback_cb' => false ) );
	}
}
