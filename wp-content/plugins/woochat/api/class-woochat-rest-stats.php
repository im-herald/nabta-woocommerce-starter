<?php
/**
 * REST API dashboard stats endpoint handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API dashboard stats endpoint handler.
 *
 * @package WooCHAT
 */
class WooCHAT_REST_Stats {

	/**
	 * Register routes.
	 */
	public function run() {
		register_rest_route(
			'woochat/v1',
			'/dashboard/stats',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_stats' ),
				'permission_callback' => function () {
					return current_user_can( woochat_agent_capability() );
				},
			)
		);
	}

	/**
	 * Constructor.
	 */
	public function __construct() {
	}

	/**
	 * Get dashboard statistics.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_stats( $request ) {
		$nonce = $request->get_header( 'x-wp-nonce' );

		if ( ! woochat_verify_nonce( $nonce ) ) {
			return new WP_Error(
				'woochat_invalid_nonce',
				__( 'Invalid nonce.', 'woochat' ),
				array( 'status' => 401 )
			);
		}

		if ( ! current_user_can( woochat_agent_capability() ) ) {
			return new WP_Error(
				'woochat_forbidden',
				__( 'You do not have permission to access this resource.', 'woochat' ),
				array( 'status' => 403 )
			);
		}

		$stats = WooCHAT_DB::get_session_stats();

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => $stats,
			)
		);
	}
}
