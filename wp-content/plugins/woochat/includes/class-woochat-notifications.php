<?php
/**
 * Notifications handler: e-mail alert for customer messages while the team is offline.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Notifications handler.
 *
 * Attached to the pipeline hook `woochat_after_message_save`. Sends one e-mail
 * per session per `availability.unanswered_alert_delay` minutes to the
 * configured recipients when a customer writes while no agent is online.
 *
 * @package WooCHAT
 */
class WooCHAT_Notifications {

	/**
	 * Register hooks.
	 */
	public function __construct() {
		add_action( 'woochat_after_message_save', array( $this, 'maybe_alert_offline' ), 10, 1 );
	}

	/**
	 * Recipients list (comma separated setting, falls back to the admin e-mail).
	 *
	 * @return array
	 */
	public static function recipients() {
		$raw  = (string) woochat_get_setting( 'availability.alert_email_recipients', '' );
		$list = array_filter( array_map( 'sanitize_email', array_map( 'trim', explode( ',', $raw ) ) ) );
		if ( empty( $list ) ) {
			$admin = sanitize_email( get_option( 'admin_email' ) );
			$list  = $admin ? array( $admin ) : array();
		}
		/**
		 * Filter the offline-alert recipients.
		 *
		 * @param array $list E-mail addresses.
		 */
		return apply_filters( 'woochat_alert_recipients', array_values( $list ) );
	}

	/**
	 * Send the offline alert when appropriate.
	 *
	 * @param array $message_data Pipeline data (with message_id).
	 */
	public function maybe_alert_offline( $message_data ) {
		if ( ! woochat_get_setting( 'notifications.email_notifications_enabled', 1 ) ) {
			return;
		}
		if ( empty( $message_data['message_id'] ) || 'customer' !== ( $message_data['sender_type'] ?? '' ) ) {
			return;
		}
		if ( WooCHAT_Presence::team_online() ) {
			return;
		}

		$session_id = absint( $message_data['session_id'] ?? 0 );
		if ( ! $session_id ) {
			return;
		}

		$delay_min = max( 1, (int) woochat_get_setting( 'availability.unanswered_alert_delay', 15 ) );
		$key       = 'woochat_alert_sent_' . $session_id;
		if ( get_transient( $key ) ) {
			return;
		}

		$recipients = self::recipients();
		if ( empty( $recipients ) ) {
			return;
		}

		$session = WooCHAT_DB::get_session_by_id( $session_id );
		$name    = '';
		if ( $session ) {
			if ( $session->user_id ) {
				$user = get_userdata( $session->user_id );
				$name = $user ? $user->display_name : '';
			} else {
				$name = (string) $session->guest_name;
			}
		}
		if ( '' === $name ) {
			$name = __( 'Guest', 'woochat' );
		}

		$content = wp_strip_all_tags( (string) ( $message_data['content'] ?? '' ) );
		$link    = admin_url( 'admin.php?page=woochat-conversations&session=' . $session_id );

		/* translators: 1: store name, 2: customer name */
		$subject = sprintf( __( '[%1$s] New chat message from %2$s while support is offline', 'woochat' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name );
		$body    = sprintf(
			/* translators: 1: customer name, 2: message text, 3: admin link */
			__( "%1\$s wrote while no agent was online:\n\n%2\$s\n\nReply here: %3\$s", 'woochat' ),
			$name,
			$content,
			$link
		);

		set_transient( $key, 1, $delay_min * MINUTE_IN_SECONDS );
		wp_mail( $recipients, $subject, $body );
	}
}
