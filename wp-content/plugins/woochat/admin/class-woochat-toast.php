<?php
/**
 * Heartbeat handler for toast notifications.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Heartbeat handler for toast notifications.
 *
 * Registers WordPress Heartbeat API filters to deliver real-time
 * agent notifications including unread counts, toasts, typing indicators,
 * and status changes.
 *
 * @package WooCHAT
 */
class WooCHAT_Toast {

	/**
	 * Initialize the class and register hooks.
	 */
	public function __construct() {
		add_filter( 'heartbeat_received', array( $this, 'handle_heartbeat' ), 10, 3 );
		add_filter( 'heartbeat_settings', array( $this, 'set_heartbeat_interval' ) );
	}

	/**
	 * Set the Heartbeat tick interval.
	 *
	 * @param array $settings The Heartbeat settings.
	 * @return array Modified settings.
	 */
	public function set_heartbeat_interval( $settings ) {
		$interval             = woochat_get_setting( 'notifications.heartbeat_interval', 5 );
		$settings['interval'] = absint( $interval );
		return $settings;
	}

	/**
	 * Handle heartbeat data for agent notifications.
	 *
	 * @param array  $response  The heartbeat response.
	 * @param array  $data      The data from the heartbeat request.
	 * @param string $screen_id The current screen ID.
	 * @return array Modified response with WooCHAT data.
	 */
	public function handle_heartbeat( $response, $data, $screen_id ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Required by WP heartbeat_received filter signature
		if ( ! current_user_can( woochat_agent_capability() ) ) {
			return $response;
		}

		WooCHAT_DB::update_agent_presence( get_current_user_id(), 1 );

		$last_checked_at = null;

		if ( isset( $data['woochat'] ) && isset( $data['woochat']['last_checked_at'] ) ) {
			$last_checked_at = sanitize_text_field( $data['woochat']['last_checked_at'] );
		}

		if ( ! $last_checked_at ) {
			$last_checked_at = gmdate( 'Y-m-d H:i:s', strtotime( '-30 seconds' ) );
		}

		$heartbeat_data = WooCHAT_DB::get_heartbeat_data( $last_checked_at );

		$current_session_id = null;
		if ( isset( $data['woochat'] ) && isset( $data['woochat']['current_session_id'] ) ) {
			$current_session_id = absint( $data['woochat']['current_session_id'] );
		}

		$has_activity = (
			$heartbeat_data['unread_total'] > 0 ||
			! empty( $heartbeat_data['toasts'] ) ||
			! empty( $heartbeat_data['typing_sessions'] ) ||
			! empty( $heartbeat_data['status_changes'] ) ||
			! empty( $heartbeat_data['updated_sessions'] )
		);

		if ( ! $has_activity ) {
			$response['woochat'] = null;
			return $response;
		}

		$toasts_out = array();
		foreach ( $heartbeat_data['toasts'] as $toast ) {
			if ( $current_session_id && (int) $toast->session_id === $current_session_id ) {
				continue;
			}
			$toasts_out[] = array(
				'session_id'    => (int) $toast->session_id,
				'customer_name' => esc_html( $toast->customer_name ),
				'preview'       => esc_html( $toast->preview ),
				'message_type'  => esc_html( $toast->message_type ),
				'type'          => 'new_message',
				'timestamp'     => esc_html( $toast->timestamp ),
			);
		}

		$status_changes_out = array();
		foreach ( $heartbeat_data['status_changes'] as $change ) {
			$status_changes_out[] = array(
				'session_id' => (int) $change->session_id,
				'old_status' => esc_html( $change->old_status ),
				'new_status' => esc_html( $change->new_status ),
				'changed_by' => esc_html( $change->changed_by ),
				'timestamp'  => esc_html( $change->timestamp ),
			);
		}

		$updated_sessions_out = array();
		foreach ( $heartbeat_data['updated_sessions'] as $sid => $sdata ) {
			$updated_sessions_out[ (int) $sid ] = array(
				'last_message_preview' => esc_html( $sdata['last_message_preview'] ),
				'last_message_at'      => esc_html( $sdata['last_message_at'] ),
				'status'               => esc_html( $sdata['status'] ),
			);
		}

		$response['woochat'] = array(
			'unread_total'     => (int) $heartbeat_data['unread_total'],
			'sidebar_badge'    => (int) $heartbeat_data['sidebar_badge'],
			'toasts'           => $toasts_out,
			'typing_sessions'  => array_map( 'absint', $heartbeat_data['typing_sessions'] ),
			'status_changes'   => $status_changes_out,
			'updated_sessions' => $updated_sessions_out,
		);

		return $response;
	}
}
