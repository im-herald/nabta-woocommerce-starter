<?php
/**
 * Arabic-aware product search: shoppers type «نبضة», product names may carry tashkeel («نَبْضة»), alef variants
 * (أ إ آ) and tatweel. Both sides are normalised, so storefront search and the Store API typeahead match.
 * Uses MySQL 8 REGEXP_REPLACE (ICU); on older MySQL/MariaDB the filter leaves WordPress' default search untouched.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Search {

	private static ?bool $supported = null;

	public static function init(): void {
		add_filter( 'posts_search', array( __CLASS__, 'posts_search' ), 20, 2 );
		add_filter( 'posts_clauses', array( __CLASS__, 'store_api_clauses' ), 20, 2 );
	}

	/**
	 * The Store API (typeahead) builds its own `post_title LIKE` clause from the `search` query var;
	 * swap it for the normalised comparison so «نبضة» finds «نَبْضة».
	 */
	public static function store_api_clauses( array $args, WP_Query $q ): array {
		global $wpdb;
		$term = (string) $q->get( 'search' );
		if ( '' === $term || empty( $args['where'] ) || ! preg_match( '/[\x{0600}-\x{06FF}]/u', $term ) || ! self::supported() ) {
			return $args;
		}
		$like = '%' . $wpdb->esc_like( $term ) . '%';
		$orig = function_exists( 'wc_product_sku_enabled' ) && wc_product_sku_enabled()
			? $wpdb->prepare( " AND ( $wpdb->posts.post_title LIKE %s OR wc_product_meta_lookup.sku LIKE %s ) ", $like, $like ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			: $wpdb->prepare( " AND $wpdb->posts.post_title LIKE %s ", $like ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( false === strpos( $args['where'], $orig ) ) {
			return $args;
		}
		$norm = '%' . $wpdb->esc_like( self::normalize( $term ) ) . '%';
		$new  = $wpdb->prepare( ' AND ( ' . self::sql_norm( 'post_title' ) . ' LIKE %s OR ' . self::sql_norm( 'post_excerpt' ) . ' LIKE %s ) ', $norm, $norm ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$args['where'] = str_replace( $orig, $new, $args['where'] );
		return $args;
	}

	/**
	 * Strip diacritics/tatweel and unify alef and yeh forms.
	 */
	public static function normalize( string $s ): string {
		$s = preg_replace( '/[\x{064B}-\x{0652}\x{0670}\x{0640}]/u', '', $s );
		$s = str_replace( array( 'أ', 'إ', 'آ' ), 'ا', (string) $s );
		$s = str_replace( array( 'ى', 'ي' ), 'ي', $s );
		$s = str_replace( 'ة', 'ه', $s );
		$s = str_replace( array( 'ک', 'ك' ), 'ك', $s );
		return trim( (string) preg_replace( '/\s+/u', ' ', $s ) );
	}

	private static function supported(): bool {
		if ( null === self::$supported ) {
			global $wpdb;
			$v = (string) $wpdb->db_server_info();
			self::$supported = ! stripos( $v, 'mariadb' ) && version_compare( preg_replace( '/[^0-9.].*$/', '', $v ), '8.0', '>=' );
		}
		return self::$supported;
	}

	/**
	 * SQL expression that normalises a posts column the same way normalize() does.
	 */
	private static function sql_norm( string $col ): string {
		global $wpdb;
		$strip = "REGEXP_REPLACE({$wpdb->posts}.{$col}, '[\\\\x{064B}-\\\\x{0652}\\\\x{0670}\\\\x{0640}]', '')";
		return "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE({$strip}, 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ى', 'ي'), 'ة', 'ه'), 'ک', 'ك')";
	}

	public static function posts_search( $search, WP_Query $q ) {
		global $wpdb;
		$term = trim( (string) $q->get( 's' ) );
		if ( '' === $term || '' === (string) $search || is_admin() && ! wp_doing_ajax() ) {
			return $search;
		}
		if ( ! preg_match( '/[\x{0600}-\x{06FF}]/u', $term ) || ! self::supported() ) {
			return $search;
		}
		$types = (array) $q->get( 'post_type' );
		if ( $types && ! in_array( 'product', $types, true ) && ! in_array( 'any', $types, true ) ) {
			return $search;
		}
		$words = array_filter( explode( ' ', self::normalize( $term ) ) );
		if ( ! $words ) {
			return $search;
		}
		$clauses = array();
		foreach ( $words as $w ) {
			$like  = '%' . $wpdb->esc_like( $w ) . '%';
			$parts = array();
			foreach ( array( 'post_title', 'post_excerpt', 'post_content' ) as $col ) {
				$parts[] = $wpdb->prepare( self::sql_norm( $col ) . ' LIKE %s', $like ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			}
			$clauses[] = '(' . implode( ' OR ', $parts ) . ')';
		}
		return ' AND (' . implode( ' AND ', $clauses ) . ') ';
	}
}
