<?php
/**
 * REST API typing indicator endpoint handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API typing indicator endpoint handler.
 *
 * Handles GET /sessions/{id}/typing.
 *
 * @package WooCHAT
 */
class WooCHAT_REST_Typing {

	/**
	 * Register routes.
	 */
	public function run() {
		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/typing',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_typing_state' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Get typing state for a session.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_typing_state( $request ) {
		if ( ! woochat_get_setting( 'features.typing_indicators_enabled', 1 ) ) {
			return new WP_Error(
				'woochat_feature_disabled',
				__( 'This feature is disabled.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		$id    = absint( $request['id'] );
		$nonce = $request->get_header( 'x-wp-nonce' );

		if ( ! woochat_verify_nonce( $nonce ) ) {
			return new WP_Error(
				'woochat_invalid_nonce',
				__( 'Invalid nonce.', 'woochat' ),
				array( 'status' => 401 )
			);
		}

		$session_model = new WooCHAT_Session();
		$session       = $session_model->get_session_by_id( $id );

		if ( ! $session ) {
			return new WP_Error(
				'woochat_session_not_found',
				__( 'Session not found.', 'woochat' ),
				array( 'status' => 404 )
			);
		}

		$user_id = is_user_logged_in() ? get_current_user_id() : null;
		$token   = $request->get_param( 'session_token' );

		if ( ! $session_model->validate_session_ownership( $session, $user_id, $token ) ) {
			return new WP_Error(
				'woochat_unauthorized',
				__( 'Unauthorized.', 'woochat' ),
				array( 'status' => 403 )
			);
		}

		$customer_typing = (bool) get_transient( 'woochat_typing_' . $id . '_customer' );
		$agent_typing    = (bool) get_transient( 'woochat_typing_' . $id . '_agent' );

		$data = array(
			'session_id'      => $id,
			'customer_typing' => $customer_typing,
			'agent_typing'    => $agent_typing,
		);

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => $data,
			)
		);
	}
}
