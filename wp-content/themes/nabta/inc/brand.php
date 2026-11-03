<?php
/**
 * Brand access for templates. Reads nabta-core when present; falls back to WordPress settings so the theme
 * renders sensibly without the plugin (a theme must never store brand data itself).
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

/**
 * Brand value with safe fallbacks.
 */
function nabta_theme_brand( string $key, $fallback = null ) {
	if ( function_exists( 'nabta_brand' ) ) {
		return nabta_brand( $key, $fallback );
	}
	$fallbacks = array(
		'name'                 => get_bloginfo( 'name' ),
		'tagline'              => get_bloginfo( 'description' ),
		'logo_id'              => (int) get_theme_mod( 'custom_logo' ),
		'color_primary'        => '#1446a0',
		'color_primary_ink'    => '#ffffff',
		'color_accent'         => '#d81e3c',
		'color_accent_ink'     => '#ffffff',
		'announcement_enabled' => false,
		'demo_mode'            => false,
		'footer_about'         => get_bloginfo( 'description' ),
	);
	return $fallbacks[ $key ] ?? $fallback;
}

/**
 * CSS custom properties for the brand colours, printed before the token stylesheet.
 */
function nabta_brand_css(): string {
	if ( class_exists( 'Nabta_Brand' ) ) {
		return Nabta_Brand::css_vars();
	}
	return ':root{--brand-primary:#1446a0;--brand-primary-ink:#ffffff;--brand-accent:#d81e3c;--brand-accent-ink:#ffffff;--brand-primary-rgb:20 70 160;--brand-accent-rgb:216 30 60;}';
}

/**
 * Logo: image when set, otherwise a wordmark built from the store name.
 */
function nabta_logo_html( string $class = 'site-logo' ): string {
	$name    = (string) nabta_theme_brand( 'name', get_bloginfo( 'name' ) );
	$logo_id = (int) nabta_theme_brand( 'logo_id', 0 );
	$inner   = $logo_id
		? wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => $class . '__img', 'alt' => $name, 'loading' => 'eager', 'fetchpriority' => 'high' ) )
		: '<span class="' . esc_attr( $class ) . '__word">' . esc_html( $name ) . '<span class="' . esc_attr( $class ) . '__dot" aria-hidden="true"></span></span>';
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="' . esc_attr( sprintf( /* translators: %s: store name */ __( '%s, home page', 'nabta' ), $name ) ) . '">' . $inner . '</a>';
}
