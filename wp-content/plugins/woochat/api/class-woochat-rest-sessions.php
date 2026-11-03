<?php
/**
 * REST API sessions endpoint handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API sessions endpoint handler.
 *
 * Handles GET/POST /sessions, GET /sessions/{id}/status, POST /sessions/{id}/rating,
 * GET /sessions/list and GET /sessions/{id}/order-suggestion.
 *
 * @package WooCHAT
 */
class WooCHAT_REST_Sessions {

	/**
	 * How many messages the bootstrap payload carries.
	 */
	const BOOTSTRAP_MESSAGES = 50;

	/**
	 * Register routes.
	 */
	public function run() {
		$id_arg = array(
			'id' => array(
				'validate_callback' => function ( $param ) {
					return is_numeric( $param ) && absint( $param ) > 0;
				},
			),
		);

		register_rest_route(
			'woochat/v1',
			'/sessions',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_sessions' ),
					'permission_callback' => '__return_true',
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'create_session' ),
					'permission_callback' => '__return_true',
				),
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/status',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_session_status' ),
				'permission_callback' => '__return_true',
				'args'                => $id_arg,
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/rating',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'rate_session' ),
				'permission_callback' => '__return_true',
				'args'                => $id_arg,
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/list',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_session_list' ),
				'permission_callback' => function () {
					return current_user_can( woochat_agent_capability() );
				},
				'args'                => array(
					'status'   => array(
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
						'default'           => null,
					),
					'search'   => array(
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
						'default'           => null,
					),
					'sort'     => array(
						'type'              => 'string',
						'default'           => 'last_activity',
						'validate_callback' => function ( $param ) {
							return in_array( $param, array( 'last_activity', 'oldest_first', 'unread' ), true );
						},
					),
					'page'     => array(
						'type'    => 'integer',
						'default' => 1,
					),
					'per_page' => array(
						'type'    => 'integer',
						'default' => 20,
						'minimum' => 1,
						'maximum' => 100,
					),
				),
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/order-suggestion',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_order_suggestion' ),
				'permission_callback' => function () {
					return current_user_can( woochat_agent_capability() );
				},
				'args'                => $id_arg,
			)
		);
	}

	/**
	 * Nonce guard shared by the customer routes.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_Error|null
	 */
	private function check_nonce( $request ) {
		if ( ! woochat_verify_nonce( $request->get_header( 'x-wp-nonce' ) ) ) {
			return new WP_Error( 'woochat_invalid_nonce', __( 'Invalid nonce.', 'woochat' ), array( 'status' => 401 ) );
		}
		return null;
	}

	/**
	 * Session summary for the widget.
	 *
	 * @param object $session       Session row.
	 * @param bool   $include_token Include the guest token (guest owner only).
	 * @return array
	 */
	private function session_payload( $session, $include_token = false ) {
		$out = array(
			'id'                => (int) $session->id,
			'status'            => $session->status,
			'guest_name'        => (string) $session->guest_name,
			'guest_email'       => (string) $session->guest_email,
			'rating'            => null === $session->rating ? null : (int) $session->rating,
			'can_confirm_close' => self::can_confirm_close( $session ),
			'created_at'        => woochat_to_iso( $session->created_at ),
			'last_message'      => woochat_to_iso( $session->last_message_at ),
		);
		if ( $include_token && ! empty( $session->session_token ) ) {
			$out['token'] = $session->session_token;
		}
		return $out;
	}

	/**
	 * Whether the customer may confirm a pending close (only when the agent asked for it).
	 *
	 * @param object $session Session row.
	 * @return bool
	 */
	public static function can_confirm_close( $session ) {
		if ( ! $session || 'pending_close' !== $session->status ) {
			return false;
		}
		$last = WooCHAT_DB::get_last_transition( $session->id );
		return $last && 'pending_close' === $last['to'] && 'agent' === $last['actor'];
	}

	/**
	 * Last N messages of a session, ascending, without internal notes.
	 *
	 * @param object $session Session row.
	 * @return array
	 */
	private function bootstrap_messages( $session ) {
		$result = WooCHAT_DB::get_messages_by_session(
			$session->id,
			self::BOOTSTRAP_MESSAGES,
			1,
			array(
				'order'         => 'DESC',
				'include_notes' => false,
			)
		);
		$rows   = array_reverse( $result['messages'] );
		$names  = WooCHAT_REST_Messages::agent_names( $rows );
		$out    = array();
		foreach ( $rows as $msg ) {
			$out[] = woochat_format_message( $msg, WooCHAT_REST_Messages::sender_name( $msg, $session, $names ) );
		}
		return $out;
	}

	/**
	 * Closed sessions of a user as a history list.
	 *
	 * @param array    $sessions        All sessions of the user.
	 * @param int|null $exclude_session Active session id to leave out.
	 * @return array
	 */
	private function history_payload( $sessions, $exclude_session = null ) {
		global $wpdb;
		$history = array();
		foreach ( $sessions as $session ) {
			if ( $exclude_session && (int) $session->id === (int) $exclude_session ) {
				continue;
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$preview = $wpdb->get_var(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					'SELECT content FROM ' . $wpdb->prefix . "chat_messages WHERE session_id = %d AND type IN ('text','file','image') ORDER BY id DESC LIMIT 1",
					(int) $session->id
				)
			);
			$history[] = array(
				'session_id'           => (int) $session->id,
				'status'               => $session->status,
				'last_message_at'      => woochat_to_iso( $session->last_message_at ),
				'last_message_preview' => (string) $preview,
			);
		}
		return $history;
	}

	/**
	 * Get the current visitor's session, its recent messages and the history list.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_sessions( $request ) {
		$err = $this->check_nonce( $request );
		if ( $err ) {
			return $err;
		}

		$session_model = new WooCHAT_Session();
		$presence      = WooCHAT_Presence::status();
		$data          = array(
			'has_unread'      => false,
			'unread_count'    => 0,
			'agent_online'    => (bool) $presence['team_online'],
			'greeting'        => WooCHAT_Presence::greeting(),
			'offline_message' => WooCHAT_Presence::offline_message(),
			'messages'        => array(),
			'history'         => array(),
		);

		if ( is_user_logged_in() ) {
			$user_id  = get_current_user_id();
			$sessions = WooCHAT_DB::get_sessions_by_user( $user_id );
			$active   = $session_model->get_active_session_for_user( $user_id );

			if ( $active ) {
				$data['session']      = $this->session_payload( $active );
				$data['messages']     = $this->bootstrap_messages( $active );
				$data['unread_count'] = WooCHAT_DB::get_unread_for_session( $active->id, 'agent' );
				$data['has_unread']   = $data['unread_count'] > 0;
			}
			$data['history']      = $this->history_payload( $sessions, $active ? $active->id : null );
			$data['chat_history'] = $data['history'];

			return rest_ensure_response(
				array(
					'success' => true,
					'data'    => $data,
				)
			);
		}

		$token   = (string) $request->get_param( 'session_token' );
		$session = $session_model->get_session_by_token( $token );

		if ( $session ) {
			$data['session']      = $this->session_payload( $session, true );
			$data['messages']     = $this->bootstrap_messages( $session );
			$data['unread_count'] = WooCHAT_DB::get_unread_for_session( $session->id, 'agent' );
			$data['has_unread']   = $data['unread_count'] > 0;
		}

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => $data,
			)
		);
	}

	/**
	 * Create or resume a session (lazy: called by the widget on first send).
	 *
	 * Guests: creates a row, sets the httpOnly cookie and returns the token.
	 * Logged-in users: returns the active session or creates one.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function create_session( $request ) {
		$err = $this->check_nonce( $request );
		if ( $err ) {
			return $err;
		}

		$session_model = new WooCHAT_Session();
		$guest_name    = sanitize_text_field( (string) $request->get_param( 'guest_name' ) );
		$guest_email   = sanitize_email( (string) $request->get_param( 'guest_email' ) );

		if ( is_user_logged_in() ) {
			$user_id = get_current_user_id();
			$active  = $session_model->get_active_session_for_user( $user_id );
			$created = false;

			if ( ! $active ) {
				$limit = new WooCHAT_Rate_Limiter( 10, 10 * MINUTE_IN_SECONDS );
				if ( ! $limit->check( 'create_user_' . $user_id ) ) {
					return new WP_Error( 'woochat_rate_limit_exceeded', __( 'You have sent too many messages. Please wait a moment.', 'woochat' ), array( 'status' => 429 ) );
				}
				$new_id = $session_model->create_user_session( $user_id );
				if ( is_wp_error( $new_id ) ) {
					return $new_id;
				}
				$active  = WooCHAT_DB::get_session_by_id( $new_id );
				$created = true;
			}

			return new WP_REST_Response(
				array(
					'success' => true,
					'data'    => array(
						'session'  => $this->session_payload( $active ),
						'messages' => $created ? array() : $this->bootstrap_messages( $active ),
						'created'  => $created,
					),
				),
				$created ? 201 : 200
			);
		}

		$token   = (string) $request->get_param( 'session_token' );
		$session = $session_model->get_session_by_token( $token );

		if ( $session ) {
			if ( '' !== $guest_name || '' !== $guest_email ) {
				WooCHAT_DB::update_guest_details( $session->id, $guest_name, $guest_email );
				$session = WooCHAT_DB::get_session_by_id( $session->id );
			}
			woochat_set_guest_cookie( $session->session_token );
			return rest_ensure_response(
				array(
					'success' => true,
					'data'    => array(
						'session'  => $this->session_payload( $session, true ),
						'messages' => $this->bootstrap_messages( $session ),
						'created'  => false,
					),
				)
			);
		}

		$limit = new WooCHAT_Rate_Limiter( 10, 10 * MINUTE_IN_SECONDS );
		if ( ! $limit->check( 'create_ip_' . woochat_client_key() ) ) {
			return new WP_Error( 'woochat_rate_limit_exceeded', __( 'You have sent too many messages. Please wait a moment.', 'woochat' ), array( 'status' => 429 ) );
		}

		$result = $session_model->create_guest_session( $guest_name, $guest_email );
		if ( is_wp_error( $result ) ) {
			return $result;
		}

		woochat_set_guest_cookie( $result['session_token'] );
		$session = WooCHAT_DB::get_session_by_id( $result['session_id'] );

		return new WP_REST_Response(
			array(
				'success' => true,
				'data'    => array(
					'session'  => $this->session_payload( $session, true ),
					'messages' => array(),
					'created'  => true,
				),
			),
			201
		);
	}

	/**
	 * Resolve and authorise a session for the current requester.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return object|WP_Error Session row.
	 */
	public static function authorised_session( $request ) {
		$id            = absint( $request['id'] );
		$session_model = new WooCHAT_Session();
		$session       = $session_model->get_session_by_id( $id );

		if ( ! $session ) {
			return new WP_Error( 'woochat_session_not_found', __( 'Session not found.', 'woochat' ), array( 'status' => 404 ) );
		}

		$user_id = is_user_logged_in() ? get_current_user_id() : null;
		$token   = $request->get_param( 'session_token' );

		if ( ! $session_model->validate_session_ownership( $session, $user_id, $token ) ) {
			return new WP_Error( 'woochat_unauthorized', __( 'Unauthorized.', 'woochat' ), array( 'status' => 403 ) );
		}

		return $session;
	}

	/**
	 * Get the status of a session (polled by the widget).
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_session_status( $request ) {
		$err = $this->check_nonce( $request );
		if ( $err ) {
			return $err;
		}

		$session = self::authorised_session( $request );
		if ( is_wp_error( $session ) ) {
			return $session;
		}

		$id           = (int) $session->id;
		$typing_agent = (bool) get_transient( 'woochat_typing_' . $id . '_agent' );
		$agent_name   = '';
		if ( $session->agent_id ) {
			$agent_info = get_userdata( $session->agent_id );
			if ( $agent_info ) {
				$agent_name = $agent_info->display_name;
			}
		}

		$unread_count = WooCHAT_DB::get_unread_for_session( $id, 'agent' );
		$presence     = WooCHAT_Presence::status();

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'session_id'           => $id,
					'status'               => $session->status,
					'has_unread'           => $unread_count > 0,
					'unread_count'         => $unread_count,
					'agent_is_typing'      => $typing_agent,
					'agent_name'           => $agent_name,
					'agent_online'         => (bool) $presence['team_online'],
					'last_read_message_id' => WooCHAT_DB::get_last_read_message_id( $id, 'customer' ),
					'rating'               => null === $session->rating ? null : (int) $session->rating,
					'can_confirm_close'    => self::can_confirm_close( $session ),
					'first_response_at'    => woochat_to_iso( $session->first_response_at ),
					'last_message_at'      => woochat_to_iso( $session->last_message_at ),
				),
			)
		);
	}

	/**
	 * Rate a closed session once (customer only).
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function rate_session( $request ) {
		$err = $this->check_nonce( $request );
		if ( $err ) {
			return $err;
		}
		if ( ! woochat_get_setting( 'features.chat_rating_enabled', 1 ) ) {
			return new WP_Error( 'woochat_feature_disabled', __( 'This feature is disabled.', 'woochat' ), array( 'status' => 400 ) );
		}

		$session = self::authorised_session( $request );
		if ( is_wp_error( $session ) ) {
			return $session;
		}
		if ( 'closed' !== $session->status ) {
			return new WP_Error( 'woochat_invalid_status_transition', __( 'Invalid status transition.', 'woochat' ), array( 'status' => 400 ) );
		}

		$rating = $request->get_param( 'rating' );
		if ( null === $rating || ! in_array( (int) $rating, array( 0, 1 ), true ) ) {
			return new WP_Error( 'woochat_invalid_field', __( 'Invalid field value.', 'woochat' ), array( 'status' => 400 ) );
		}

		$saved = WooCHAT_DB::set_session_rating( $session->id, (int) $rating );

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'session_id' => (int) $session->id,
					'rating'     => (int) $rating,
					'saved'      => $saved,
				),
			)
		);
	}

	/**
	 * Get paginated session list for the agent dashboard.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_session_list( $request ) {
		$err = $this->check_nonce( $request );
		if ( $err ) {
			return $err;
		}

		if ( ! current_user_can( woochat_agent_capability() ) ) {
			return new WP_Error( 'woochat_forbidden', __( 'You do not have permission to access this resource.', 'woochat' ), array( 'status' => 403 ) );
		}

		$status   = $request->get_param( 'status' );
		$search   = $request->get_param( 'search' );
		$sort     = $request->get_param( 'sort' );
		$page     = max( 1, absint( $request->get_param( 'page' ) ) );
		$per_page = max( 1, absint( $request->get_param( 'per_page' ) ) );

		$result = WooCHAT_DB::get_all_sessions( compact( 'status', 'search', 'sort', 'page', 'per_page' ) );

		$sessions = array();
		foreach ( $result['sessions'] as $row ) {
			$row->created_at        = woochat_to_iso( $row->created_at );
			$row->updated_at        = woochat_to_iso( $row->updated_at );
			$row->last_message_at   = woochat_to_iso( $row->last_message_at );
			$row->first_response_at = woochat_to_iso( $row->first_response_at );
			$sessions[]             = $row;
		}
		$total = (int) $result['total'];

		$response = rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'sessions'   => $sessions,
					'pagination' => array(
						'page'        => $page,
						'per_page'    => $per_page,
						'total'       => $total,
						'total_pages' => (int) ceil( $total / $per_page ),
					),
				),
			)
		);

		$response->header( 'X-WP-Total', $total );
		$response->header( 'X-WP-TotalPages', (int) ceil( $total / $per_page ) );

		return $response;
	}

	/**
	 * Get order suggestion for a session (scoped to the session's customer).
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_order_suggestion( $request ) {
		$err = $this->check_nonce( $request );
		if ( $err ) {
			return $err;
		}

		if ( ! current_user_can( woochat_agent_capability() ) ) {
			return new WP_Error( 'woochat_forbidden', __( 'You do not have permission to access this resource.', 'woochat' ), array( 'status' => 403 ) );
		}

		$suggestion = null;
		if ( woochat_get_setting( 'features.order_confirmation_enabled', 1 ) ) {
			$suggestion = WooCHAT_DB::get_order_suggestion( absint( $request['id'] ) );
		}

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'suggestion' => $suggestion,
				),
			)
		);
	}
}
