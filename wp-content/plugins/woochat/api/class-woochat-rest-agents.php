<?php
/**
 * REST API agents endpoint handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API agents endpoint handler.
 *
 * Handles GET /agents/status, POST /sessions/{id}/typing,
 * POST /sessions/{id}/read, POST /sessions/{id}/status.
 *
 * @package WooCHAT
 */
class WooCHAT_REST_Agents {

	/**
	 * Register routes.
	 */
	public function run() {
		register_rest_route(
			'woochat/v1',
			'/agents/status',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_team_status' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/typing',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'update_typing' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/read',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'mark_read' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/status',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'update_status' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/assign',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'assign_session' ),
				'permission_callback' => function () {
					return current_user_can( woochat_agent_capability() );
				},
			)
		);

		register_rest_route(
			'woochat/v1',
			'/agents/list',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_agent_list' ),
				'permission_callback' => function () {
					return current_user_can( woochat_agent_capability() );
				},
			)
		);

		register_rest_route(
			'woochat/v1',
			'/quick-replies',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_quick_replies' ),
				'permission_callback' => function () {
					return current_user_can( woochat_agent_capability() );
				},
			)
		);
	}

	/**
	 * Get team online/offline status (public endpoint).
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response The response.
	 */
	public function get_team_status( $request ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Required by WP REST API callback signature
		$status = WooCHAT_Presence::status();

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'team_online'           => (bool) $status['team_online'],
					'online_agents'         => (int) $status['online_agents'],
					'status_source'         => $status['status_source'],
					'greeting'              => WooCHAT_Presence::greeting(),
					'offline_message'       => WooCHAT_Presence::offline_message(),
					'business_hours_active' => (bool) $status['business_hours_active'],
				),
			)
		);
	}

	/**
	 * Update typing indicator.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function update_typing( $request ) {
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

		$is_typing = (bool) $request->get_param( 'is_typing' );

		if ( current_user_can( woochat_agent_capability() ) ) {
			$sender_type = 'agent';
		} else {
			$sender_type = 'customer';
		}

		$transient_key = 'woochat_typing_' . $id . '_' . $sender_type;

		if ( $is_typing ) {
			set_transient( $transient_key, 1, 20 ); // outlives the 15 s heartbeat so the indicator is observable
		} else {
			delete_transient( $transient_key );
		}

		$customer_typing = (bool) get_transient( 'woochat_typing_' . $id . '_customer' );
		$agent_typing    = (bool) get_transient( 'woochat_typing_' . $id . '_agent' );

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'session_id'      => $id,
					'customer_typing' => $customer_typing,
					'agent_typing'    => $agent_typing,
				),
			)
		);
	}

	/**
	 * Mark messages as read.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function mark_read( $request ) {
		if ( ! woochat_get_setting( 'features.read_receipts_enabled', 1 ) ) {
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

		if ( woochat_current_user_is_agent() ) {
			$sender_type = 'agent';
		} else {
			$sender_type = 'customer';
		}

		$count = WooCHAT_DB::mark_messages_read( $id, $sender_type, absint( $request->get_param( 'up_to_message_id' ) ) );

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'session_id'           => $id,
					'messages_marked_read' => $count,
					'marked_at'            => woochat_to_iso( woochat_now() ),
				),
			)
		);
	}

	/**
	 * Update session status.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function update_status( $request ) {
		$id         = absint( $request['id'] );
		$nonce      = $request->get_header( 'x-wp-nonce' );
		$new_status = sanitize_text_field( $request->get_param( 'status' ) );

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

		if ( woochat_current_user_is_agent() ) {
			$actor = 'agent';
		} else {
			$actor = 'customer';
		}

		$status_model = new WooCHAT_Status();
		$result       = $status_model->transition( $id, $new_status, $actor );

		if ( ! $result['success'] ) {
			return new WP_Error(
				$result['error'],
				'woochat_invalid_status_transition' === $result['error']
					? __( 'Invalid status transition.', 'woochat' )
					: __( 'Session not found.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		$system_row = ! empty( $result['system_message_id'] ) ? WooCHAT_DB::get_message_by_id( $result['system_message_id'] ) : null;

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'session_id'      => $id,
					'status'          => $new_status,
					'previous_status' => $result['previous_status'],
					'changed_by'      => $actor,
					'system_message'  => $system_row ? woochat_format_message( $system_row ) : array(
						'sender_type' => 'system',
						'type'        => 'system_event',
						'content'     => isset( $result['system_message'] ) ? $result['system_message'] : null,
					),
				),
			)
		);
	}

	/**
	 * Assign an agent to a session.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function assign_session( $request ) {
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

		$session_id = absint( $request['id'] );
		$agent_id   = absint( $request->get_param( 'agent_id' ) );

		if ( ! WooCHAT_DB::get_session_by_id( $session_id ) ) {
			return new WP_Error( 'woochat_session_not_found', __( 'Session not found.', 'woochat' ), array( 'status' => 404 ) );
		}

		// agent_id 0 / null unassigns.
		if ( $agent_id && ! user_can( $agent_id, woochat_agent_capability() ) ) {
			return new WP_Error(
				'woochat_invalid_agent',
				__( 'Invalid agent.', 'woochat' ),
				array( 'status' => 400 )
			);
		}

		WooCHAT_DB::assign_agent( $session_id, $agent_id );

		$agent = $agent_id ? get_userdata( $agent_id ) : null;

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'session_id' => $session_id,
					'agent_id'   => $agent_id,
					'agent_name' => $agent ? $agent->display_name : '',
				),
			)
		);
	}

	/**
	 * Get list of agents for assignment.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_agent_list( $request ) {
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

		$agents = WooCHAT_DB::get_agents_for_assign();

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'agents' => $agents,
				),
			)
		);
	}

	/**
	 * Get quick replies.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_quick_replies( $request ) {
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

		$replies = WooCHAT_DB::get_quick_replies();

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'quick_replies' => $replies,
				),
			)
		);
	}
}
