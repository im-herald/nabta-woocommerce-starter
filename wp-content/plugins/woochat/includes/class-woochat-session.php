<?php
/**
 * Session model.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Session model.
 *
 * Handles session creation, retrieval, validation, and merging.
 *
 * @package WooCHAT
 */
class WooCHAT_Session {

	/**
	 * Initialize hooks.
	 */
	public function __construct() {
		add_action( 'wp_login', array( $this, 'merge_guest_on_login' ), 10, 2 );
	}

	/**
	 * Merge guest sessions when a user logs in, then clear the guest cookie.
	 *
	 * @param string  $user_login The user login name.
	 * @param WP_User $user       The user object.
	 */
	public function merge_guest_on_login( $user_login, $user ) {
		$token = woochat_get_cookie_token();
		if ( '' === $token ) {
			return;
		}

		$session = $this->get_session_by_token( $token );
		if ( $session && ( ! $session->user_id || (int) $session->user_id !== (int) $user->ID ) && ! user_can( $user, woochat_agent_capability() ) ) {
			$this->merge_guest_to_user( $token, $user->ID );
		}

		woochat_clear_guest_cookie();
	}

	/**
	 * Create a guest session.
	 *
	 * @param string $guest_name  Optional guest name.
	 * @param string $guest_email Optional guest email.
	 * @return array|WP_Error Array with 'session_id' and 'session_token', or WP_Error on failure.
	 */
	public function create_guest_session( $guest_name = '', $guest_email = '' ) {
		$token = woochat_generate_token();

		$data = array(
			'session_token' => $token,
			'status'        => 'open',
			'channel'       => 'widget',
			'guest_name'    => sanitize_text_field( $guest_name ),
			'guest_email'   => sanitize_email( $guest_email ),
		);

		$session_id = WooCHAT_DB::create_session( $data );

		if ( ! $session_id ) {
			return new WP_Error( 'woochat_session_create_failed', __( 'Failed to create session.', 'woochat' ), array( 'status' => 500 ) );
		}

		return array(
			'session_id'    => $session_id,
			'session_token' => $token,
		);
	}

	/**
	 * Create a session for a logged-in user.
	 *
	 * @param int $user_id User ID.
	 * @return int|WP_Error Session ID.
	 */
	public function create_user_session( $user_id ) {
		$session_id = WooCHAT_DB::create_session(
			array(
				'user_id' => absint( $user_id ),
				'status'  => 'open',
				'channel' => 'widget',
			)
		);
		if ( ! $session_id ) {
			return new WP_Error( 'woochat_session_create_failed', __( 'Failed to create session.', 'woochat' ), array( 'status' => 500 ) );
		}
		return (int) $session_id;
	}

	/**
	 * Get a session by token.
	 *
	 * @param string $token The session token.
	 * @return object|null Session object or null.
	 */
	public function get_session_by_token( $token ) {
		if ( '' === (string) $token ) {
			return null;
		}
		return WooCHAT_DB::get_session_by_token( $token );
	}

	/**
	 * Get a session by ID.
	 *
	 * @param int $id The session ID.
	 * @return object|null Session object or null.
	 */
	public function get_session_by_id( $id ) {
		return WooCHAT_DB::get_session_by_id( $id );
	}

	/**
	 * The logged-in user's most recent non-closed session, if any.
	 *
	 * @param int $user_id User ID.
	 * @return object|null
	 */
	public function get_active_session_for_user( $user_id ) {
		foreach ( WooCHAT_DB::get_sessions_by_user( $user_id ) as $session ) {
			if ( in_array( $session->status, array( 'open', 'pending_close', 'waiting_for_customer' ), true ) ) {
				return $session;
			}
		}
		return null;
	}

	/**
	 * Validate that the requesting user owns the session.
	 *
	 * @param object      $session The session object.
	 * @param int|null    $user_id The current user ID (null for guests).
	 * @param string|null $token   The session token (for guests).
	 * @return bool True if ownership is validated.
	 */
	public function validate_session_ownership( $session, $user_id = null, $token = null ) {
		if ( ! $session ) {
			return false;
		}

		if ( $user_id && absint( $session->user_id ) === absint( $user_id ) ) {
			return true;
		}

		if ( $token && ! empty( $session->session_token ) && hash_equals( (string) $session->session_token, (string) $token ) ) {
			return true;
		}

		if ( $user_id && user_can( $user_id, woochat_agent_capability() ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Merge a guest session into a logged-in user.
	 *
	 * @param string $token  The guest session token.
	 * @param int    $user_id The user ID to assign.
	 * @return bool True on success.
	 */
	public function merge_guest_to_user( $token, $user_id ) {
		return WooCHAT_DB::update_session_user( $token, $user_id );
	}
}
