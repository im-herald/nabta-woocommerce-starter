<?php
/**
 * REST API messages endpoint handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API messages endpoint handler.
 *
 * Handles GET/POST /sessions/{id}/messages, POST /sessions/messages and
 * POST /sessions/{id}/order-card/{message_id}.
 *
 * @package WooCHAT
 */
class WooCHAT_REST_Messages {

	/**
	 * Register routes.
	 */
	public function run() {
		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/messages',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_messages' ),
					'permission_callback' => '__return_true',
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'send_message' ),
					'permission_callback' => '__return_true',
				),
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/messages',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'send_message' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'woochat/v1',
			'/sessions/(?P<id>\d+)/order-card/(?P<message_id>\d+)',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'respond_order_card' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Display names of the agents that authored the given rows.
	 *
	 * @param array $rows Message rows.
	 * @return array user_id => display_name
	 */
	public static function agent_names( $rows ) {
		$ids = array();
		foreach ( $rows as $msg ) {
			if ( 'agent' === $msg->sender_type && $msg->sender_id ) {
				$ids[ (int) $msg->sender_id ] = true;
			}
		}
		$names = array();
		foreach ( array_keys( $ids ) as $aid ) {
			$user          = get_userdata( $aid );
			$names[ $aid ] = $user ? $user->display_name : '';
		}
		return $names;
	}

	/**
	 * Sender name for a message row.
	 *
	 * @param object $msg     Message row.
	 * @param object $session Session row.
	 * @param array  $names   Agent names map.
	 * @return string
	 */
	public static function sender_name( $msg, $session, $names ) {
		if ( 'agent' === $msg->sender_type && $msg->sender_id ) {
			return isset( $names[ (int) $msg->sender_id ] ) ? $names[ (int) $msg->sender_id ] : '';
		}
		if ( 'customer' === $msg->sender_type ) {
			if ( $session && $session->user_id ) {
				$user = get_userdata( $session->user_id );
				return $user ? $user->display_name : '';
			}
			return $session ? (string) $session->guest_name : '';
		}
		return '';
	}

	/**
	 * Get messages for a session.
	 *
	 * Supports `since` (message id) for incremental polling; results are
	 * ascending when `since` or `order=asc` is given, newest-first otherwise.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function get_messages( $request ) {
		if ( ! woochat_verify_nonce( $request->get_header( 'x-wp-nonce' ) ) ) {
			return new WP_Error( 'woochat_invalid_nonce', __( 'Invalid nonce.', 'woochat' ), array( 'status' => 401 ) );
		}

		$session = WooCHAT_REST_Sessions::authorised_session( $request );
		if ( is_wp_error( $session ) ) {
			return $session;
		}

		$id         = (int) $session->id;
		$pagination = woochat_parse_pagination( $request );
		$since      = absint( $request->get_param( 'since' ) );
		$order      = $since || 'asc' === strtolower( (string) $request->get_param( 'order' ) ) ? 'ASC' : 'DESC';
		$is_agent   = woochat_current_user_is_agent();

		$message_model = new WooCHAT_Message();
		$result        = $message_model->get_messages(
			$id,
			$pagination['page'],
			$pagination['per_page'],
			array(
				'order'         => $order,
				'since_id'      => $since,
				'include_notes' => $is_agent,
			)
		);

		$names        = self::agent_names( $result['messages'] );
		$messages_out = array();
		foreach ( $result['messages'] as $msg ) {
			$messages_out[] = woochat_format_message( $msg, self::sender_name( $msg, $session, $names ) );
		}

		$response = rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'session_id'           => $id,
					'session_status'       => $session->status,
					'messages'             => $messages_out,
					'unread_count'         => WooCHAT_DB::get_unread_for_session( $id, $is_agent ? 'customer' : 'agent' ),
					'last_read_message_id' => WooCHAT_DB::get_last_read_message_id( $id, $is_agent ? 'agent' : 'customer' ),
					'pagination'           => array(
						'page'        => $pagination['page'],
						'per_page'    => $pagination['per_page'],
						'total'       => $result['total'],
						'total_pages' => $result['total_pages'],
					),
				),
			)
		);

		$response->header( 'X-WP-Total', $result['total'] );
		$response->header( 'X-WP-TotalPages', $result['total_pages'] );

		return $response;
	}

	/**
	 * Send a message.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function send_message( $request ) {
		if ( ! woochat_verify_nonce( $request->get_header( 'x-wp-nonce' ) ) ) {
			return new WP_Error( 'woochat_invalid_nonce', __( 'Invalid nonce.', 'woochat' ), array( 'status' => 401 ) );
		}

		$session_id = isset( $request['id'] ) ? absint( $request['id'] ) : 0;
		$is_agent   = woochat_current_user_is_agent();

		if ( $is_agent ) {
			$sender_type = 'agent';
			$sender_id   = get_current_user_id();
		} else {
			$sender_type = 'customer';
			$sender_id   = is_user_logged_in() ? get_current_user_id() : null;
		}

		$session_model = new WooCHAT_Session();
		$new_token     = null;
		$auto_created  = false;

		if ( ! $session_id ) {
			// Auto-create (POST /sessions/messages): the caller becomes the owner.
			if ( $is_agent ) {
				return new WP_Error( 'woochat_session_not_found', __( 'Session not found.', 'woochat' ), array( 'status' => 404 ) );
			}
			if ( is_user_logged_in() ) {
				$active = $session_model->get_active_session_for_user( get_current_user_id() );
				if ( $active ) {
					$session_id = (int) $active->id;
				} else {
					$created = $session_model->create_user_session( get_current_user_id() );
					if ( is_wp_error( $created ) ) {
						return $created;
					}
					$session_id   = $created;
					$auto_created = true;
				}
			} else {
				$existing = $session_model->get_session_by_token( (string) $request->get_param( 'session_token' ) );
				if ( $existing ) {
					$session_id = (int) $existing->id;
				} else {
					$limit = new WooCHAT_Rate_Limiter( 10, 10 * MINUTE_IN_SECONDS );
					if ( ! $limit->check( 'create_ip_' . woochat_client_key() ) ) {
						return new WP_Error( 'woochat_rate_limit_exceeded', __( 'You have sent too many messages. Please wait a moment.', 'woochat' ), array( 'status' => 429 ) );
					}
					$result = $session_model->create_guest_session(
						sanitize_text_field( (string) $request->get_param( 'guest_name' ) ),
						sanitize_email( (string) $request->get_param( 'guest_email' ) )
					);
					if ( is_wp_error( $result ) ) {
						return $result;
					}
					$session_id   = (int) $result['session_id'];
					$new_token    = $result['session_token'];
					$auto_created = true;
					woochat_set_guest_cookie( $new_token );
					$request->set_param( 'session_token', $new_token );
				}
			}
		}

		$session = $session_model->get_session_by_id( $session_id );
		if ( ! $session ) {
			return new WP_Error( 'woochat_session_not_found', __( 'Session not found.', 'woochat' ), array( 'status' => 404 ) );
		}

		$user_id = is_user_logged_in() ? get_current_user_id() : null;
		if ( ! $auto_created && ! $session_model->validate_session_ownership( $session, $user_id, $request->get_param( 'session_token' ) ) ) {
			return new WP_Error( 'woochat_unauthorized', __( 'Unauthorized.', 'woochat' ), array( 'status' => 403 ) );
		}

		if ( 'closed' === $session->status ) {
			return new WP_Error( 'woochat_session_closed', __( 'Session is closed.', 'woochat' ), array( 'status' => 400 ) );
		}

		$rate_limiter = new WooCHAT_Rate_Limiter();
		if ( ! $rate_limiter->check( $session_id ) ) {
			return new WP_Error(
				'woochat_rate_limit_exceeded',
				__( 'You have sent too many messages. Please wait a moment.', 'woochat' ),
				array(
					'status'              => 429,
					'retry_after_seconds' => $rate_limiter->get_remaining_seconds( $session_id ),
				)
			);
		}

		$content = (string) $request->get_param( 'content' );
		$type    = sanitize_key( (string) $request->get_param( 'type' ) );
		$files   = $request->get_file_params();
		$file    = null;

		if ( '' === $type ) {
			$type = 'text';
		}

		// An order card is built server-side from metadata.order_id and gets a default
		// caption below, so it is the one type that may arrive with empty content.
		if ( '' === trim( $content ) && empty( $files ) && 'order_card' !== $type ) {
			return new WP_Error( 'woochat_missing_required_field', __( 'Missing required field.', 'woochat' ), array( 'status' => 400 ) );
		}

		if ( ! empty( $files ) ) {
			if ( ! woochat_get_setting( 'features.file_uploads_enabled', 1 ) ) {
				return new WP_Error( 'woochat_feature_disabled', __( 'File uploads are disabled.', 'woochat' ), array( 'status' => 400 ) );
			}
			$file = isset( $files['file'] ) ? $files['file'] : reset( $files );
		}

		// Guest name / e-mail sent with the first message.
		if ( 'customer' === $sender_type && ! $session->user_id ) {
			$guest_name  = sanitize_text_field( (string) $request->get_param( 'guest_name' ) );
			$guest_email = sanitize_email( (string) $request->get_param( 'guest_email' ) );
			if ( '' !== $guest_name || '' !== $guest_email ) {
				WooCHAT_DB::update_guest_details( $session_id, $guest_name, $guest_email );
			}
		}

		// Metadata: customers may attach page context; agents may attach an order card.
		$metadata = null;
		$raw_meta = $request->get_param( 'metadata' );
		if ( is_array( $raw_meta ) ) {
			if ( 'customer' === $sender_type ) {
				$metadata = $raw_meta; // Whitelisted inside WooCHAT_Message::create().
			} elseif ( 'order_card' === $type ) {
				$card = $this->build_order_card( $session, $raw_meta );
				if ( is_wp_error( $card ) ) {
					return $card;
				}
				$metadata = $card;
				if ( '' === trim( $content ) ) {
					$content = __( 'Is this the order you are asking about?', 'woochat' );
				}
			}
		} elseif ( 'order_card' === $type ) {
			return new WP_Error( 'woochat_missing_required_field', __( 'Missing required field.', 'woochat' ), array( 'status' => 400 ) );
		}

		$message_model = new WooCHAT_Message();
		$message_id    = $message_model->create( $session_id, $sender_type, $sender_id, $content, $type, $file, $metadata );

		if ( is_wp_error( $message_id ) ) {
			return $message_id;
		}

		// Auto-assign the replying agent when nobody owns the conversation yet.
		if ( 'agent' === $sender_type && empty( $session->agent_id ) && 'internal_note' !== $type ) {
			WooCHAT_DB::assign_agent( $session_id, $sender_id );
		}

		$row     = WooCHAT_DB::get_message_by_id( $message_id );
		$session = $session_model->get_session_by_id( $session_id );
		$names   = $row ? self::agent_names( array( $row ) ) : array();

		$response_data = array(
			'success' => true,
			'data'    => array(
				'message'        => $row ? woochat_format_message( $row, self::sender_name( $row, $session, $names ) ) : null,
				'session_status' => $session ? $session->status : 'open',
				'session'        => array(
					'id'     => (int) $session_id,
					'status' => $session ? $session->status : 'open',
				),
			),
		);

		if ( $new_token ) {
			$response_data['data']['session']['token'] = $new_token;
		}

		return new WP_REST_Response( $response_data, 201 );
	}

	/**
	 * Build an order-card payload from a WooCommerce order that belongs to the
	 * session's customer. Only real WC_Order facts are included.
	 *
	 * @param object $session Session row.
	 * @param array  $input   Client metadata (only order_id is used).
	 * @return array|WP_Error
	 */
	private function build_order_card( $session, $input ) {
		if ( ! woochat_is_woocommerce_active() || ! woochat_get_setting( 'features.order_confirmation_enabled', 1 ) ) {
			return new WP_Error( 'woochat_feature_disabled', __( 'This feature is disabled.', 'woochat' ), array( 'status' => 400 ) );
		}
		$order_id = absint( $input['order_id'] ?? 0 );
		$order    = $order_id ? wc_get_order( $order_id ) : null;
		if ( ! $order || ! WooCHAT_DB::order_belongs_to_session( $order, $session ) ) {
			return new WP_Error( 'woochat_invalid_field', __( 'That order does not belong to this customer.', 'woochat' ), array( 'status' => 400 ) );
		}
		$card             = WooCHAT_DB::order_summary( $order );
		$card['response'] = null;
		return $card;
	}

	/**
	 * Customer answers an order card: "yes, that is my order" / "no".
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error The response.
	 */
	public function respond_order_card( $request ) {
		if ( ! woochat_verify_nonce( $request->get_header( 'x-wp-nonce' ) ) ) {
			return new WP_Error( 'woochat_invalid_nonce', __( 'Invalid nonce.', 'woochat' ), array( 'status' => 401 ) );
		}

		$session = WooCHAT_REST_Sessions::authorised_session( $request );
		if ( is_wp_error( $session ) ) {
			return $session;
		}
		if ( woochat_current_user_is_agent() ) {
			return new WP_Error( 'woochat_forbidden', __( 'You do not have permission to access this resource.', 'woochat' ), array( 'status' => 403 ) );
		}
		if ( 'closed' === $session->status ) {
			return new WP_Error( 'woochat_session_closed', __( 'Session is closed.', 'woochat' ), array( 'status' => 400 ) );
		}

		$card = WooCHAT_DB::get_message_by_id( absint( $request['message_id'] ) );
		if ( ! $card || (int) $card->session_id !== (int) $session->id || 'order_card' !== $card->type ) {
			return new WP_Error( 'woochat_session_not_found', __( 'Session not found.', 'woochat' ), array( 'status' => 404 ) );
		}

		$meta = json_decode( (string) $card->metadata, true );
		if ( ! is_array( $meta ) ) {
			$meta = array();
		}
		if ( isset( $meta['response'] ) && null !== $meta['response'] ) {
			return new WP_Error( 'woochat_invalid_status_transition', __( 'Invalid status transition.', 'woochat' ), array( 'status' => 400 ) );
		}

		$confirmed        = (bool) $request->get_param( 'confirmed' );
		$meta['response'] = $confirmed ? 'confirmed' : 'rejected';
		WooCHAT_DB::update_message_metadata( $card->id, $meta );

		$number  = isset( $meta['order_number'] ) ? (string) $meta['order_number'] : '';
		$content = $confirmed
			/* translators: %s: order number */
			? sprintf( __( 'Customer confirmed order %s is theirs.', 'woochat' ), $number )
			/* translators: %s: order number */
			: sprintf( __( 'Customer said order %s is not theirs.', 'woochat' ), $number );

		$pipeline = new WooCHAT_Pipeline();
		$result   = $pipeline->process(
			array(
				'session_id'  => (int) $session->id,
				'sender_type' => 'system',
				'sender_id'   => null,
				'type'        => 'system_event',
				'content'     => wp_kses( $content, array() ),
				'metadata'    => wp_json_encode(
					array(
						'order_card' => array(
							'message_id' => (int) $card->id,
							'order_id'   => isset( $meta['order_id'] ) ? (int) $meta['order_id'] : 0,
							'response'   => $meta['response'],
						),
					)
				),
			)
		);

		$row = ! empty( $result['message_id'] ) ? WooCHAT_DB::get_message_by_id( $result['message_id'] ) : null;

		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => array(
					'message_id' => (int) $card->id,
					'response'   => $meta['response'],
					'message'    => $row ? woochat_format_message( $row ) : null,
				),
			)
		);
	}
}
