<?php
/**
 * Plugin Name: WooCHAT — Live Support
 * Description: Live chat support widget for WooCommerce stores
 * Version: 1.0.1
 * Author: WooCHAT
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Requires Plugins: woocommerce
 * WC requires at least: 9.0
 * WC tested up to: 11.2
 * Text Domain: woochat
 * Domain Path: /languages
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WOOCHAT_VERSION', '1.0.1' );
define( 'WOOCHAT_DB_VERSION', '1.0.0' );
define( 'WOOCHAT_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'WOOCHAT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WOOCHAT_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'WOOCHAT_LICENSE_STATUS', 'free' );

require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-activator.php';
require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-deactivator.php';
require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat.php';

// WooCommerce feature compatibility: orders are only read through wc_get_order(s) (HPOS-safe).
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

register_activation_hook( WOOCHAT_PLUGIN_BASENAME, array( 'WooCHAT_Activator', 'activate' ) );
register_deactivation_hook( WOOCHAT_PLUGIN_BASENAME, array( 'WooCHAT_Deactivator', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'WooCHAT', 'instance' ) );
