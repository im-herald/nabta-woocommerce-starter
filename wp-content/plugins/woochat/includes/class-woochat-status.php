<?php
/**
 * Status handler.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Status handler.
 *
 * Manages chat session status transitions with state machine validation.
 *
 * @package WooCHAT
 */
class WooCHAT_Status {

	/**
	 * Valid status transitions.
	 *
	 * Maps from_status => [ to_status => allowed_actors ].
	 * 'both' means customer and agent can both execute.
	 * 'agent' means only agent can execute.
	 * 'agent_or_confirm' means the agent always can, and the customer can only
	 * when the pending request was initiated by the agent (confirmation).
	 *
	 * @var array
	 */
	private static $transitions = array(
		'open'                 => array(
			'pending_close'        => 'both',
			'waiting_for_customer' => 'agent',
			'closed'               => 'agent',
		),
		'pending_close'        => array(
			'closed' => 'agent_or_confirm',
			'open'   => 'agent',
		),
		'waiting_for_customer' => array(
			'open' => 'both',
		),
		'closed'               => array(
			'open' => 'both',
		),
	);

	/**
	 * Check if a status transition is valid.
	 *
	 * @param string   $from       The current status.
	 * @param string   $to         The requested new status.
	 * @param string   $actor      The actor type ('customer' or 'agent').
	 * @param int|null $session_id Session ID (needed for confirmation checks).
	 * @return bool True if the transition is valid.
	 */
	public function is_valid_transition( $from, $to, $actor, $session_id = null ) {
		if ( ! isset( self::$transitions[ $from ][ $to ] ) ) {
			return false;
		}

		$allowed_actor = self::$transitions[ $from ][ $to ];

		if ( 'both' === $allowed_actor || 'agent' === $actor ) {
			return true;
		}

		if ( 'agent_or_confirm' === $allowed_actor && 'customer' === $actor && $session_id ) {
			$last = WooCHAT_DB::get_last_transition( $session_id );
			return $last && 'pending_close' === $last['to'] && 'agent' === $last['actor'];
		}

		return false;
	}

	/**
	 * Execute a status transition.
	 *
	 * @param int    $session_id The session ID.
	 * @param string $new_status The new status.
	 * @param string $actor      The actor type ('customer' or 'agent').
	 * @return array Result array with 'success' and additional info.
	 */
	public function transition( $session_id, $new_status, $actor ) {
		$session = WooCHAT_DB::get_session_by_id( $session_id );

		if ( ! $session ) {
			return array(
				'success' => false,
				'error'   => 'woochat_session_not_found',
			);
		}

		$from = $session->status;

		if ( ! $this->is_valid_transition( $from, $new_status, $actor, $session_id ) ) {
			return array(
				'success' => false,
				'error'   => 'woochat_invalid_status_transition',
			);
		}

		$updated = WooCHAT_DB::update_session_status( $session_id, $new_status );

		if ( ! $updated ) {
			return array(
				'success' => false,
				'error'   => 'woochat_status_update_failed',
			);
		}

		$system_content = $this->get_system_event_content( $from, $new_status, $actor );
		$message_id     = 0;

		if ( $system_content ) {
			$pipeline = new WooCHAT_Pipeline();
			$result   = $pipeline->process(
				array(
					'session_id'  => $session_id,
					'sender_type' => 'system',
					'sender_id'   => null,
					'type'        => 'system_event',
					'content'     => $system_content,
					'metadata'    => wp_json_encode(
						array(
							'transition' => array(
								'from'  => $from,
								'to'    => $new_status,
								'actor' => $actor,
							),
						)
					),
				)
			);
			$message_id = isset( $result['message_id'] ) ? (int) $result['message_id'] : 0;
		}

		/**
		 * Fires after a session status changed.
		 *
		 * @param int    $session_id Session ID.
		 * @param string $from       Previous status.
		 * @param string $new_status New status.
		 * @param string $actor      customer | agent.
		 */
		do_action( 'woochat_status_changed', $session_id, $from, $new_status, $actor );

		return array(
			'success'           => true,
			'previous_status'   => $from,
			'system_message'    => $system_content,
			'system_message_id' => $message_id,
		);
	}

	/**
	 * Get the translatable system event message content for a transition.
	 *
	 * @param string $from  Previous status.
	 * @param string $to    New status.
	 * @param string $actor The actor type.
	 * @return string|null System event content, or null if no message needed.
	 */
	private function get_system_event_content( $from, $to, $actor ) {
		$messages = array(
			'open:pending_close:customer'        => __( 'Customer requested to close this conversation.', 'woochat' ),
			'open:pending_close:agent'           => __( 'Agent requested to close this conversation.', 'woochat' ),
			'open:waiting_for_customer:agent'    => __( 'Agent marked this conversation as waiting for customer.', 'woochat' ),
			'open:closed:agent'                  => __( 'Agent closed this conversation.', 'woochat' ),
			'pending_close:closed:agent'         => __( 'Agent closed this conversation.', 'woochat' ),
			'pending_close:closed:customer'      => __( 'Customer confirmed close request. Conversation is now closed.', 'woochat' ),
			'pending_close:open:agent'           => __( 'Conversation reopened by agent.', 'woochat' ),
			'waiting_for_customer:open:customer' => __( 'Customer replied. Conversation is now open.', 'woochat' ),
			'waiting_for_customer:open:agent'    => __( 'Conversation reopened by agent.', 'woochat' ),
			'closed:open:customer'               => __( 'Conversation reopened by customer.', 'woochat' ),
			'closed:open:agent'                  => __( 'Conversation reopened by agent.', 'woochat' ),
		);

		$key = $from . ':' . $to . ':' . $actor;

		return isset( $messages[ $key ] ) ? $messages[ $key ] : null;
	}
}
