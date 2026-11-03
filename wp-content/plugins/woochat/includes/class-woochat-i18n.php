<?php
/**
 * Internationalization functionality.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Internationalization functionality.
 *
 * @package WooCHAT
 */
class WooCHAT_I18n {

	/**
	 * Load the plugin text domain for translation.
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'woochat',
			false,
			dirname( WOOCHAT_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}
