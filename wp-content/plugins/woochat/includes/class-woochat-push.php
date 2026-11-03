<?php
/**
 * Push notifications handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Push notifications handler.
 *
 * Manages browser push notification subscriptions.
 *
 * @package WooCHAT
 */
class WooCHAT_Push {

	/**
	 * Subscribe a push notification endpoint.
	 *
	 * @param int    $session_id The session ID.
	 * @param int    $user_id    The user ID (null for guests).
	 * @param string $endpoint   The push endpoint URL.
	 * @param string $p256dh     The public key.
	 * @param string $auth       The auth secret.
	 * @return int|WP_Error The subscription ID, or WP_Error on failure.
	 */
	public function subscribe( $session_id, $user_id, $endpoint, $p256dh, $auth ) {
		if ( ! filter_var( $endpoint, FILTER_VALIDATE_URL ) || 0 !== strpos( $endpoint, 'https' ) ) {
			return new WP_Error( 'woochat_invalid_field', __( 'Invalid field value.', 'woochat' ) );
		}

		if ( empty( $p256dh ) ) {
			return new WP_Error( 'woochat_missing_required_field', __( 'Missing required field.', 'woochat' ) );
		}

		if ( empty( $auth ) || strlen( $auth ) > 255 ) {
			return new WP_Error( 'woochat_invalid_field', __( 'Invalid field value.', 'woochat' ) );
		}

		$data = array(
			'session_id' => absint( $session_id ),
			'user_id'    => $user_id ? absint( $user_id ) : null,
			'endpoint'   => esc_url_raw( $endpoint ),
			'p256dh'     => sanitize_text_field( $p256dh ),
			'auth'       => sanitize_text_field( $auth ),
		);

		return WooCHAT_DB::insert_push_subscription( $data );
	}

	/**
	 * Get push subscriptions for a session.
	 *
	 * @param int $session_id The session ID.
	 * @return array Array of subscription objects.
	 */
	public function get_subscriptions( $session_id ) {
		return WooCHAT_DB::get_push_subscriptions_by_session( $session_id );
	}

	/**
	 * Invalidate (delete) a push subscription by endpoint.
	 *
	 * @param string $endpoint The push endpoint URL.
	 * @return bool True on success.
	 */
	public function invalidate_subscription( $endpoint ) {
		return WooCHAT_DB::expire_push_subscription( $endpoint );
	}
}
