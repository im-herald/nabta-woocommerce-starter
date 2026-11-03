<?php
/**
 * License handling.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * License handling.
 *
 * @package WooCHAT
 */
class WooCHAT_License {

	/**
	 * Check the plugin license.
	 *
	 * @return array The license status.
	 */
	public static function check_license() {
		return array(
			'valid'  => true,
			'status' => 'active',
			'type'   => 'free',
		);
	}
}
