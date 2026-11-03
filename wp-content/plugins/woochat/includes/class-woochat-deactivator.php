<?php
/**
 * Fired during plugin deactivation.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fired during plugin deactivation.
 *
 * @package WooCHAT
 */
class WooCHAT_Deactivator {

	/**
	 * Deactivate the plugin.
	 */
	public static function deactivate() {
		self::cleanup_transients();
	}

	/**
	 * Clean up WooCHAT transients on deactivation.
	 */
	private static function cleanup_transients() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$transients = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s",
				'_transient_woochat_rate_limit_%',
				'_transient_woochat_typing_%',
				'_transient_woochat_heartbeat_%'
			)
		);

		foreach ( $transients as $transient ) {
			$key = str_replace( '_transient_', '', $transient );
			delete_transient( $key );
		}
	}
}
