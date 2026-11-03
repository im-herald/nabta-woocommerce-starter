<?php
/**
 * Small template helpers.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

function nabta_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? (string) get_permalink( $page ) : '';
}

function nabta_cart_count(): int {
	return function_exists( 'WC' ) && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Items in the visitor's wishlist (guest or logged in), from TI Wishlist's own counter. 0 when the plugin is absent.
 */
function nabta_wishlist_count(): int {
	if ( ! class_exists( 'TInvWL_Public_WishlistCounter' ) ) {
		return 0;
	}
	try {
		return max( 0, (int) TInvWL_Public_WishlistCounter::instance()->counter() );
	} catch ( Throwable $e ) {
		return 0;
	}
}

function nabta_wishlist_url(): string {
	if ( function_exists( 'tinv_url_wishlist_default' ) ) {
		$url = tinv_url_wishlist_default();
		if ( $url ) {
			return (string) $url;
		}
	}
	return nabta_page_url( 'wishlist' ) ?: home_url( '/wishlist/' );
}

/**
 * Logged-out My Account page (login/registration/lost password) gets a minimal shell.
 */
function nabta_is_auth_page(): bool {
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
		return false;
	}
	return ! is_user_logged_in() || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'lost-password' ) );
}

function nabta_whatsapp_url(): string {
	$n = preg_replace( '/[^0-9]/', '', (string) nabta_theme_brand( 'whatsapp', '' ) );
	return $n ? 'https://wa.me/' . $n : '';
}

/**
 * Stock state for a product: in | low | out | backorder, plus the honest label.
 *
 * @return array{state:string,label:string}
 */
function nabta_stock_state( WC_Product $product ): array {
	if ( ! $product->is_in_stock() ) {
		return array( 'state' => 'out', 'label' => __( 'Out of stock', 'nabta' ) );
	}
	if ( $product->is_on_backorder() ) {
		return array( 'state' => 'backorder', 'label' => __( 'Available on backorder', 'nabta' ) );
	}
	if ( $product->managing_stock() && null !== $product->get_stock_quantity() && (int) $product->get_stock_quantity() <= max( 3, (int) get_option( 'woocommerce_notify_low_stock_amount', 3 ) ) ) {
		/* translators: %d: units left */
		return array( 'state' => 'low', 'label' => sprintf( _n( 'Only %d left', 'Only %d left', (int) $product->get_stock_quantity(), 'nabta' ), (int) $product->get_stock_quantity() ) );
	}
	return array( 'state' => 'in', 'label' => __( 'In stock', 'nabta' ) );
}

function nabta_stock_badge( WC_Product $product, string $class = '' ): string {
	$s = nabta_stock_state( $product );
	return '<span class="stock-badge stock-badge--' . esc_attr( $s['state'] ) . ' ' . esc_attr( $class ) . '"><span class="stock-badge__dot" aria-hidden="true"></span>' . esc_html( $s['label'] ) . '</span>';
}

function nabta_illustrative_label( WC_Product $product, bool $short = false ): string {
	if ( ! class_exists( 'Nabta_Commerce' ) || ! Nabta_Commerce::is_illustrative( $product ) ) {
		return '';
	}
	$text = $short ? __( 'Illustrative photo', 'nabta' ) : Nabta_Commerce::illustrative_label( $product );
	return '<span class="illustrative-chip">' . nabta_icon( 'image', array( 'size' => 14 ) ) . esc_html( $text ) . '</span>';
}

/**
 * Discount percentage chip (computed, never static).
 */
function nabta_sale_chip( WC_Product $product ): string {
	if ( ! $product->is_on_sale() || ! class_exists( 'Nabta_Commerce' ) ) {
		return '';
	}
	$pct = Nabta_Commerce::sale_percent( $product );
	if ( null === $pct ) {
		return '';
	}
	$text = $product->is_type( 'variable' )
		/* translators: %d: percentage */
		? sprintf( __( 'Up to %d%% off', 'nabta' ), $pct )
		/* translators: %d: percentage */
		: sprintf( __( '%d%% off', 'nabta' ), $pct );
	return '<span class="sale-chip">' . esc_html( $text ) . '</span>';
}

/**
 * Compact "ends in" text for a sale end date (full countdown widgets use JS; this is the SSR fallback).
 */
function nabta_sale_ends( WC_Product $product ): string {
	$to = $product->get_date_on_sale_to();
	if ( ! $to ) {
		return '';
	}
	$diff = $to->getTimestamp() - time();
	if ( $diff <= 0 ) {
		return '';
	}
	$days = (int) floor( $diff / DAY_IN_SECONDS );
	/* translators: %d: days */
	$text = $days >= 1 ? sprintf( _n( 'Ends in %d day', 'Ends in %d days', $days, 'nabta' ), $days ) : __( 'Ends today', 'nabta' );
	return '<time class="sale-ends" datetime="' . esc_attr( $to->date( 'c' ) ) . '" data-nabta-ends>' . nabta_icon( 'clock', array( 'size' => 14 ) ) . esc_html( $text ) . '</time>';
}

/**
 * Rating summary row shown only when there are reviews.
 */
function nabta_rating_row( WC_Product $product, bool $link = true ): string {
	if ( ! wc_review_ratings_enabled() || $product->get_review_count() < 1 ) {
		return '';
	}
	$count = $product->get_review_count();
	$html  = '<span class="rating"><span class="rating__stars" aria-hidden="true">' . nabta_icon( 'star', array( 'size' => 14, 'class' => 'rating__star' ) ) . '</span><span class="rating__avg">' . esc_html( number_format_i18n( (float) $product->get_average_rating(), 1 ) ) . '</span>';
	/* translators: %d: review count */
	$html .= '<span class="rating__count">(' . esc_html( sprintf( _n( '%d review', '%d reviews', $count, 'nabta' ), $count ) ) . ')</span></span>';
	return $link ? '<a class="rating-link" href="' . esc_url( $product->get_permalink() . '#reviews' ) . '">' . $html . '</a>' : $html;
}

/**
 * A notice box in the theme's vocabulary.
 */
function nabta_notice( string $type, string $text, bool $echo = true ): string {
	$icon = array( 'success' => 'check-circle', 'error' => 'alert', 'info' => 'info', 'warning' => 'alert' )[ $type ] ?? 'info';
	$html = '<div class="notice-box notice-box--' . esc_attr( $type ) . '" role="' . ( 'error' === $type ? 'alert' : 'status' ) . '">' . nabta_icon( $icon ) . '<p>' . wp_kses_post( $text ) . '</p></div>';
	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above.
	}
	return $html;
}

/**
 * Breadcrumb (WooCommerce's, re-wrapped by nabta-core) or a minimal one for plain pages.
 */
function nabta_breadcrumb(): void {
	if ( is_front_page() ) {
		return;
	}
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb();
		return;
	}
	echo '<nav class="nabta-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'nabta' ) . '"><ol><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'nabta' ) . '</a></li><li aria-current="page">' . esc_html( get_the_title() ) . '</li></ol></nav>';
}

/**
 * Checkout step indicator (cart → checkout → confirmation).
 */
function nabta_checkout_steps( int $current ): void {
	$steps = array( __( 'Cart', 'nabta' ), __( 'Checkout', 'nabta' ), __( 'Confirmation', 'nabta' ) );
	echo '<ol class="steps" aria-label="' . esc_attr__( 'Checkout progress', 'nabta' ) . '">';
	foreach ( $steps as $i => $label ) {
		$n     = $i + 1;
		$state = $n < $current ? 'done' : ( $n === $current ? 'current' : 'todo' );
		echo '<li class="steps__item steps__item--' . esc_attr( $state ) . '"' . ( 'current' === $state ? ' aria-current="step"' : '' ) . '><span class="steps__num">' . ( 'done' === $state ? nabta_icon( 'check', array( 'size' => 14 ) ) : esc_html( (string) $n ) ) . '</span><span class="steps__label">' . esc_html( $label ) . '</span></li>';
	}
	echo '</ol>';
}

/**
 * Social links from brand settings (only those set).
 */
function nabta_social_links(): string {
	$nets = array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'tiktok' => 'TikTok', 'youtube' => 'YouTube' );
	$html = '';
	foreach ( $nets as $key => $label ) {
		$url = (string) nabta_theme_brand( 'social.' . $key, '' );
		if ( '' !== $url ) {
			$html .= '<li><a href="' . esc_url( $url ) . '" rel="noopener" target="_blank" aria-label="' . esc_attr( $label ) . '">' . nabta_icon( $key, array( 'size' => 18 ) ) . '</a></li>';
		}
	}
	$wa = nabta_whatsapp_url();
	if ( '' !== $wa ) {
		$html .= '<li><a href="' . esc_url( $wa ) . '" rel="noopener" target="_blank" aria-label="WhatsApp">' . nabta_icon( 'whatsapp', array( 'size' => 18 ) ) . '</a></li>';
	}
	return $html ? '<ul class="social">' . $html . '</ul>' : '';
}
