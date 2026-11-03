<?php
/**
 * Single conversation detail page.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Single conversation detail page.
 *
 * @package WooCHAT
 */
class WooCHAT_Conversation {

	/**
	 * Prepared page data.
	 *
	 * @var array
	 */
	private $data;

	/**
	 * Initialize the class.
	 */
	public function __construct() {
	}

	/**
	 * Prepare page data for the conversation view.
	 *
	 * @return array The conversation data.
	 */
	public function prepare_page() {
		if ( ! current_user_can( woochat_agent_capability() ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'woochat' ) );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- URL parameter for page routing, sanitized with absint().
		$session_id = isset( $_GET['session'] ) ? absint( $_GET['session'] ) : 0;

		if ( ! $session_id ) {
			wp_safe_redirect( admin_url( 'admin.php?page=woochat-inbox' ) );
			exit;
		}

		$session = WooCHAT_DB::get_session_by_id( $session_id );

		if ( ! $session ) {
			wp_safe_redirect( admin_url( 'admin.php?page=woochat-inbox&error=session_not_found' ) );
			exit;
		}

		$agents                = WooCHAT_DB::get_agents_for_assign();
		$order_history_enabled = (bool) woochat_get_setting( 'features.order_history_enabled', 1 ) && woochat_is_woocommerce_active();
		$order_cards_enabled   = (bool) woochat_get_setting( 'features.order_confirmation_enabled', 1 ) && woochat_is_woocommerce_active();

		$orders = array();
		if ( $order_history_enabled && $session->user_id ) {
			$orders = wc_get_orders(
				array(
					'customer_id' => $session->user_id,
					'limit'       => 10,
					'orderby'     => 'date',
					'order'       => 'DESC',
				)
			);
		}

		$customer_name  = $session->guest_name;
		$customer_email = $session->guest_email;
		if ( $session->user_id ) {
			$user = get_userdata( $session->user_id );
			if ( $user ) {
				$customer_name  = $user->display_name;
				$customer_email = $user->user_email;
			}
		}
		if ( '' === (string) $customer_name ) {
			$customer_name = __( 'Guest', 'woochat' );
		}

		// Page / product context attached to the customer's first message.
		$context = array();
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$first_meta = $wpdb->get_var(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT metadata FROM ' . $wpdb->prefix . "chat_messages WHERE session_id = %d AND sender_type = 'customer' AND metadata IS NOT NULL ORDER BY id ASC LIMIT 1",
				$session_id
			)
		);
		if ( $first_meta ) {
			$decoded = json_decode( $first_meta, true );
			if ( is_array( $decoded ) ) {
				$context = array_intersect_key( $decoded, array_flip( array( 'page_url', 'page_title', 'product_id', 'product_name' ) ) );
			}
		}

		$this->data = array(
			'session_id'            => $session_id,
			'session'               => $session,
			'customer_name'         => $customer_name,
			'customer_email'        => $customer_email,
			'context'               => $context,
			'orders'                => $orders,
			'order_history_enabled' => $order_history_enabled,
			'order_cards_enabled'   => $order_cards_enabled,
			'agents'                => $agents,
			'current_agent_id'      => $session->agent_id,
		);

		return $this->data;
	}

	/**
	 * Get all prepared data for the view template.
	 *
	 * @return array The conversation data.
	 */
	public function get_data() {
		return $this->data;
	}
}
