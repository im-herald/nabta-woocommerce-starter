<?php
/**
 * Plugin Name: Nabta Core
 * Plugin URI:  https://example.test/nabta
 * Description: Site functionality for the نَبْضة electronics storefront starter: brand settings, Egyptian localisation, commerce rules, homepage sections, translations, setup and export commands. Keeps business behaviour independent of the active theme.
 * Version:     1.0.0
 * Author:      Nabta starter
 * License:     GPL-2.0-or-later
 * Text Domain: nabta-core
 * Domain Path: /languages
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * WC requires at least: 9.0
 * WC tested up to: 11.2
 */

defined( 'ABSPATH' ) || exit;

define( 'NABTA_CORE_VERSION', '1.0.0' );
define( 'NABTA_CORE_FILE', __FILE__ );
define( 'NABTA_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'NABTA_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once NABTA_CORE_DIR . 'includes/class-nabta-brand.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-i18n.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-localization.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-commerce.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-search.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-account.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-contact.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-shortcodes.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-woochat.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-setup.php';
require_once NABTA_CORE_DIR . 'includes/class-nabta-export.php';

// HPOS / WooCommerce feature compatibility declarations.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, false );
		}
	}
);

/**
 * Boot the plugin once all plugins are loaded.
 */
function nabta_core_boot(): void {
	Nabta_I18n::init();
	Nabta_Localization::init();
	Nabta_Commerce::init();
	Nabta_Search::init();
	Nabta_Account::init();
	Nabta_Contact::init();
	Nabta_Shortcodes::init();
	Nabta_WooChat::init();

	if ( is_admin() ) {
		require_once NABTA_CORE_DIR . 'admin/class-nabta-admin.php';
		Nabta_Admin::init();
	}
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		require_once NABTA_CORE_DIR . 'includes/class-nabta-cli.php';
		WP_CLI::add_command( 'nabta', 'Nabta_CLI' );
	}
}
add_action( 'plugins_loaded', 'nabta_core_boot', 5 );

/**
 * Activation: seed defaults without overwriting an existing configuration.
 */
register_activation_hook(
	__FILE__,
	static function () {
		if ( false === get_option( Nabta_Brand::OPTION ) ) {
			add_option( Nabta_Brand::OPTION, Nabta_Brand::defaults(), '', false );
		}
		add_option( 'nabta_core_version', NABTA_CORE_VERSION, '', false );
		flush_rewrite_rules();
	}
);

/**
 * Admin notice when WooCommerce is missing: the plugin still loads brand settings but commerce rules do nothing.
 */
add_action(
	'admin_notices',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Nabta Core: WooCommerce is not active. Brand settings work, but shop rules, shortcodes and the setup command need WooCommerce.', 'nabta-core' ) . '</p></div>';
		}
	}
);
