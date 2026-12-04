<?php
/**
 * Minimal social/meta tags from brand settings and product data (no SEO plugin assumed; skipped when one prints its own).
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	static function (): void {
		if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) ) {
			return;
		}
		$name  = (string) nabta_theme_brand( 'name', get_bloginfo( 'name' ) );
		$title = wp_get_document_title();
		$desc  = (string) nabta_theme_brand( 'tagline', get_bloginfo( 'description' ) );
		$image = '';
		$type  = 'website';
		if ( function_exists( 'is_product' ) && is_product() ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product ) {
				$type  = 'product';
				$desc  = wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() );
				$desc  = mb_substr( trim( preg_replace( '/\s+/u', ' ', $desc ) ), 0, 160 );
				$image = $product->get_image_id() ? (string) wp_get_attachment_image_url( $product->get_image_id(), 'large' ) : '';
			}
		} elseif ( is_singular() && has_post_thumbnail() ) {
			$image = (string) get_the_post_thumbnail_url( null, 'large' );
			$desc  = has_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : $desc;
		} elseif ( is_tax( 'product_cat' ) ) {
			$term  = get_queried_object();
			$thumb = $term ? (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0;
			$image = $thumb ? (string) wp_get_attachment_image_url( $thumb, 'large' ) : '';
			$desc  = $term && '' !== $term->description ? $term->description : $desc;
		}
		if ( '' === $image ) {
			$logo_id = (int) nabta_theme_brand( 'logo_id', 0 );
			$image   = $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'large' ) : '';
			if ( '' === $image ) {
				$image = NABTA_URI . '/assets/img/site-icon.png';
			}
		}
		$url = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
		echo '<meta property="og:site_name" content="' . esc_attr( $name ) . '">' . "\n";
		echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr( str_replace( '-', '_', get_locale() === 'ar' ? 'ar_EG' : get_locale() ) ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( NABTA_URI . '/assets/img/favicon-32.png' ) . '" sizes="32x32">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( NABTA_URI . '/assets/img/site-icon.png' ) . '">' . "\n";
		}
	},
	3
);
