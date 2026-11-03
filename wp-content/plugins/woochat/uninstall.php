<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-woochat-db.php';

WooCHAT_DB::uninstall();

delete_option( 'woochat_db_version' );
delete_option( 'woochat_settings' );
