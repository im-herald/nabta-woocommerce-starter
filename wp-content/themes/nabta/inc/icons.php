<?php
/**
 * Inline SVG sprite (Lucide subset + brand glyphs) and the icon helper.
 * Directional icons use logical names (start/end) and flip automatically for LTR sites.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the sprite once, right after <body>.
 */
function nabta_print_sprite(): void {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	$file = NABTA_DIR . '/assets/icons/sprite.svg';
	if ( file_exists( $file ) ) {
		echo file_get_contents( $file ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped,WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- generated, trusted theme asset.
	}
}
add_action( 'wp_body_open', 'nabta_print_sprite', 1 );

/**
 * Icon markup. $args: size (px), class, label (adds role=img + aria-label; otherwise decorative), brand (bool).
 */
function nabta_icon( string $name, array $args = array() ): string {
	$size  = (int) ( $args['size'] ?? 20 );
	$class = trim( 'icon ' . ( $args['class'] ?? '' ) );
	$label = (string) ( $args['label'] ?? '' );
	$brand = ! empty( $args['brand'] ) || in_array( $name, array( 'whatsapp', 'facebook', 'instagram', 'x', 'tiktok', 'youtube' ), true );
	if ( ! is_rtl() ) {
		$swap = array( 'chevron-start' => 'chevron-end', 'chevron-end' => 'chevron-start', 'arrow-start' => 'arrow-end', 'arrow-end' => 'arrow-start' );
		$name = $swap[ $name ] ?? $name;
	}
	$id   = ( $brand ? 'b-' : 'i-' ) . sanitize_key( $name );
	$attr = ' class="' . esc_attr( $class . ( $brand ? ' icon--brand' : '' ) ) . '" width="' . $size . '" height="' . $size . '"';
	$attr .= '' !== $label ? ' role="img" aria-label="' . esc_attr( $label ) . '"' : ' aria-hidden="true" focusable="false"';
	return '<svg' . $attr . '><use href="#' . esc_attr( $id ) . '"></use></svg>';
}

// Let nabta-core shortcodes render icons through the theme.
add_filter( 'nabta_icon_html', static fn( $html, $name, $args ) => nabta_icon( (string) $name, (array) $args ), 10, 3 );
