<?php
/**
 * Message pipeline processing.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Message pipeline processing.
 *
 * @package WooCHAT
 */
class WooCHAT_Pipeline {

	/**
	 * Initialize the class.
	 */
	public function __construct() {
	}

	/**
	 * Process a message through the pipeline.
	 *
	 * @param array $message_data The message data.
	 * @return array The processed message data with message_id populated.
	 */
	public function process( $message_data ) {
		do_action( 'woochat_before_message_save', $message_data );

		$message_id = WooCHAT_DB::insert_message( $message_data );

		$message_data['message_id'] = $message_id;

		do_action( 'woochat_after_message_save', $message_data );

		do_action( 'woochat_before_message_deliver', $message_data );

		do_action( 'woochat_after_message_deliver', $message_data );

		return $message_data;
	}
}
