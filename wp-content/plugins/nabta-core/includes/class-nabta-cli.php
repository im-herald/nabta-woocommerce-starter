<?php
/**
 * WP-CLI commands: wp nabta setup | status | export | import | brand
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_CLI {

	/**
	 * Configure the site idempotently.
	 *
	 * ## OPTIONS
	 *
	 * [--demo]
	 * : Also create demo catalogue data, coupons, test customers and demo brand slides.
	 *
	 * [--only=<steps>]
	 * : Comma-separated step keys to run (languages,store,shipping,pages,menus,catalog,coupons,customers,brand).
	 *
	 * [--skip=<steps>]
	 * : Comma-separated step keys to skip.
	 *
	 * [--brand=<file>]
	 * : Import this brand JSON before running the steps.
	 *
	 * [--activate]
	 * : Activate the nabta theme after setup.
	 *
	 * [--dry-run]
	 * : Print what would change without writing.
	 *
	 * [--force]
	 * : Rewrite the setup pages (about, policies, FAQ, tracking, homepage) even if they were edited since setup wrote them.
	 *
	 * ## EXAMPLES
	 *
	 *     wp nabta setup --demo
	 *     wp nabta setup --brand=brand.json --activate
	 *
	 * @when after_wp_load
	 */
	public function setup( array $args, array $assoc ): void {
		if ( ! empty( $assoc['brand'] ) ) {
			$json = file_get_contents( (string) $assoc['brand'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$r    = false === $json ? new WP_Error( 'read', 'cannot read brand file' ) : Nabta_Brand::import_json( $json );
			if ( is_wp_error( $r ) ) {
				WP_CLI::error( $r->get_error_message() );
			}
			WP_CLI::log( 'brand: imported from ' . $assoc['brand'] );
		}
		$opts = array(
			'demo' => isset( $assoc['demo'] ),
			'only' => isset( $assoc['only'] ) ? array_map( 'trim', explode( ',', (string) $assoc['only'] ) ) : array(),
			'skip' => isset( $assoc['skip'] ) ? array_map( 'trim', explode( ',', (string) $assoc['skip'] ) ) : array(),
			'dry'  => isset( $assoc['dry-run'] ),
			'force' => isset( $assoc['force'] ),
		);
		foreach ( Nabta_Setup::run( $opts ) as $line ) {
			WP_CLI::log( $line );
		}
		if ( isset( $assoc['activate'] ) && ! $opts['dry'] ) {
			$theme = wp_get_theme( 'nabta' );
			if ( $theme->exists() ) {
				switch_theme( 'nabta' );
				WP_CLI::log( 'theme: nabta activated' );
			}
		}
		WP_CLI::success( $opts['dry'] ? 'Dry run complete.' : 'Setup complete.' );
	}

	/**
	 * Print a short status of the configuration.
	 *
	 * @when after_wp_load
	 */
	public function status( array $args, array $assoc ): void {
		$b = Nabta_Brand::all();
		$rows = array(
			array( 'brand name', $b['name'] ),
			array( 'primary / accent', $b['color_primary'] . ' / ' . $b['color_accent'] ),
			array( 'demo mode', $b['demo_mode'] ? 'yes' : 'no' ),
			array( 'WPLANG', (string) get_option( 'WPLANG' ) ),
			array( 'timezone', (string) get_option( 'timezone_string' ) ),
			array( 'theme', (string) get_option( 'stylesheet' ) ),
			array( 'currency', get_option( 'woocommerce_currency' ) . ' (' . get_option( 'woocommerce_currency_pos' ) . ', ' . get_option( 'woocommerce_price_num_decimals' ) . ' decimals)' ),
			array( 'shipping zones', (string) count( WC_Shipping_Zones::get_zones() ) ),
			array( 'coupons', (string) count( get_posts( array( 'post_type' => 'shop_coupon', 'numberposts' => -1, 'post_status' => 'publish' ) ) ) ),
			array( 'products', (string) wp_count_posts( 'product' )->publish ),
			array( 'registration', get_option( 'woocommerce_enable_myaccount_registration' ) ),
		);
		WP_CLI\Utils\format_items( 'table', array_map( static fn( $r ) => array( 'setting' => $r[0], 'value' => $r[1] ), $rows ), array( 'setting', 'value' ) );
	}

	/**
	 * Export a sanitised client pack (brand, settings, pages, menus, catalogue; no orders, customers or secrets).
	 *
	 * ## OPTIONS
	 *
	 * [--out=<dir>]
	 * : Target directory (created). Default: wp-content/uploads/../nabta-export-<date> outside the web root is recommended.
	 *
	 * [--with-media]
	 * : Copy product and brand image files into the pack.
	 *
	 * @when after_wp_load
	 */
	public function export( array $args, array $assoc ): void {
		$out = (string) ( $assoc['out'] ?? ( dirname( ABSPATH ) . '/nabta-export-' . gmdate( 'Ymd-His' ) ) );
		$r   = Nabta_Export::run( $out, isset( $assoc['with-media'] ) );
		if ( is_wp_error( $r ) ) {
			WP_CLI::error( $r->get_error_message() );
		}
		foreach ( $r as $line ) {
			WP_CLI::log( $line );
		}
		WP_CLI::success( 'Export written to ' . $out );
	}

	/**
	 * Import a pack produced by `wp nabta export` (upserts by slug; never deletes).
	 *
	 * ## OPTIONS
	 *
	 * --from=<dir>
	 * : Pack directory.
	 *
	 * @when after_wp_load
	 */
	public function import( array $args, array $assoc ): void {
		$r = Nabta_Export::import( (string) $assoc['from'] );
		if ( is_wp_error( $r ) ) {
			WP_CLI::error( $r->get_error_message() );
		}
		foreach ( $r as $line ) {
			WP_CLI::log( $line );
		}
		WP_CLI::success( 'Import complete.' );
	}

	/**
	 * Brand helpers.
	 *
	 * ## OPTIONS
	 *
	 * <action>
	 * : export | import | reset
	 *
	 * [<file>]
	 * : JSON path for export/import.
	 *
	 * @when after_wp_load
	 */
	public function brand( array $args, array $assoc ): void {
		$action = $args[0] ?? '';
		$file   = $args[1] ?? '';
		if ( 'export' === $action ) {
			$json = Nabta_Brand::export_json();
			if ( '' !== $file ) {
				file_put_contents( $file, $json ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
				WP_CLI::success( 'Brand written to ' . $file );
			} else {
				WP_CLI::line( $json );
			}
			return;
		}
		if ( 'import' === $action ) {
			$json = '' !== $file ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$r    = Nabta_Brand::import_json( (string) $json );
			if ( is_wp_error( $r ) ) {
				WP_CLI::error( $r->get_error_message() );
			}
			WP_CLI::success( 'Brand imported: ' . $r['name'] );
			return;
		}
		if ( 'reset' === $action ) {
			Nabta_Brand::reset();
			WP_CLI::success( 'Brand reset to defaults.' );
			return;
		}
		WP_CLI::error( 'Unknown action. Use export, import or reset.' );
	}
}
