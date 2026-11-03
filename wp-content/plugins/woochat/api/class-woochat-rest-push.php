<?php
/**
 * REST API push notification endpoint handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API push notification endpoint handler.
 *
 * Handles POST /push/subscribe.
 *
 * @package WooCHAT
 */
class WooCHAT_REST_Push {

	/**
	 * Register routes.
	 */
	public function run() {
		register_rest_route(
			'woochat/v1',
			'/push/subscribe',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'subscribe' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Subscribe to push notifications.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function subscribe( $request ) {
		if ( ! woochat_get_setting( 'features.push_notifications_enabled', 0 ) ) {
			return new WP_Error(
				'woochat_feature_disabled',
				__( 'This feature is disabled.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		$nonce = $request->get_header( 'x-wp-nonce' );

		if ( ! woochat_verify_nonce( $nonce ) ) {
			return new WP_Error(
				'woochat_invalid_nonce',
				__( 'Invalid nonce.', 'woochat' ),
				array( 'status' => 401 )
			);
		}

		$session_id   = absint( $request->get_param( 'session_id' ) );
		$subscription = $request->get_param( 'subscription' );

		if ( ! $subscription || ! is_array( $subscription ) ) {
			return new WP_Error(
				'woochat_missing_required_field',
				__( 'Missing required field.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		$endpoint = isset( $subscription['endpoint'] ) ? $subscription['endpoint'] : '';
		$keys     = isset( $subscription['keys'] ) ? $subscription['keys'] : array();
		$p256dh   = isset( $keys['p256dh'] ) ? $keys['p256dh'] : '';
		$auth_key = isset( $keys['auth'] ) ? $keys['auth'] : '';

		if ( empty( $endpoint ) ) {
			return new WP_Error(
				'woochat_missing_required_field',
				__( 'Missing required field.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		if ( empty( $p256dh ) ) {
			return new WP_Error(
				'woochat_missing_required_field',
				__( 'Missing required field.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		if ( empty( $auth_key ) ) {
			return new WP_Error(
				'woochat_missing_required_field',
				__( 'Missing required field.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		$session_model = new WooCHAT_Session();
		$session       = $session_model->get_session_by_id( $session_id );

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

		$push_model = new WooCHAT_Push();

		$existing_subscriptions = WooCHAT_DB::get_push_subscriptions_by_session( $session_id );
		$is_update              = false;
		foreach ( $existing_subscriptions as $sub ) {
			if ( $sub->endpoint === $endpoint ) {
				$is_update = true;
				break;
			}
		}

		$result = $push_model->subscribe( $session_id, $user_id, $endpoint, $p256dh, $auth_key );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		$status_code = $is_update ? 200 : 201;

		return new WP_REST_Response(
			array(
				'success' => true,
				'data'    => array(
					'subscription_id' => (int) $result,
					'session_id'      => $session_id,
					'user_id'         => $user_id,
					'created_at'      => woochat_now(),
				),
			),
			$status_code
		);
	}
}
