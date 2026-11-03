<?php
/**
 * Fired during plugin activation.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fired during plugin activation.
 *
 * @package WooCHAT
 */
class WooCHAT_Activator {

	/**
	 * Activate the plugin.
	 */
	public static function activate() {
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-db.php';
		WooCHAT_DB::install();
		add_option( 'woochat_settings', self::get_default_settings(), '', 'yes' );
	}

	/**
	 * Get the default settings array.
	 *
	 * @return array The default settings array.
	 */
	public static function get_default_settings() {
		return array(
			'general'       => array(
				'plugin_enabled'  => 1,
				'license_key'     => '',
				'locale_override' => '',
				'section_enabled' => 1,
			),
			'widget'        => array(
				'section_enabled'      => 1,
				'position'             => is_rtl() ? 'bottom-left' : 'bottom-right',
				'brand_color'          => '#2271b1',
				'online_greeting'      => __( 'Ask us anything, we are here to help.', 'woochat' ),
				'offline_message'      => __( 'We are offline right now. Leave a message and we will reply soon.', 'woochat' ),
				'avatar_attachment_id' => 0,
				'title'                => __( 'Live support', 'woochat' ),
				'force_rtl'            => 'auto',
			),
			'availability'  => array(
				'section_enabled'        => 1,
				'manual_status'          => 'schedule',
				'business_hours'         => array(
					'monday'    => array(
						'enabled' => 1,
						'open'    => '09:00',
						'close'   => '17:00',
					),
					'tuesday'   => array(
						'enabled' => 1,
						'open'    => '09:00',
						'close'   => '17:00',
					),
					'wednesday' => array(
						'enabled' => 1,
						'open'    => '09:00',
						'close'   => '17:00',
					),
					'thursday'  => array(
						'enabled' => 1,
						'open'    => '09:00',
						'close'   => '17:00',
					),
					'friday'    => array(
						'enabled' => 1,
						'open'    => '09:00',
						'close'   => '17:00',
					),
					'saturday'  => array(
						'enabled' => 0,
						'open'    => '00:00',
						'close'   => '00:00',
					),
					'sunday'    => array(
						'enabled' => 0,
						'open'    => '00:00',
						'close'   => '00:00',
					),
				),
				'unanswered_alert_delay' => 15,
				'alert_email_recipients' => '',
			),
			'features'      => array(
				'section_enabled'            => 1,
				'file_uploads_enabled'       => 1,
				'file_max_size_mb'           => 2,
				'file_allowed_types'         => 'jpg,jpeg,png,gif,webp,pdf',
				'typing_indicators_enabled'  => 1,
				'read_receipts_enabled'      => 1,
				'chat_rating_enabled'        => 1,
				'quick_replies_enabled'      => 1,
				'guest_prompt_enabled'       => 1,
				'push_notifications_enabled' => 0,
				'order_history_enabled'      => 1,
				'order_confirmation_enabled' => 1,
			),
			'notifications' => array(
				'section_enabled'             => 1,
				'email_notifications_enabled' => 1,
				'heartbeat_interval'          => 15,
			),
			'cleanup'       => array(
				'section_enabled'        => 1,
				'auto_cleanup_enabled'   => 1,
				'inactivity_threshold'   => 90,
				'digest_day'             => 0,
				'digest_time'            => '09:00',
				'auto_delete_grace_days' => 30,
			),
			'display'       => array(
				'section_enabled'  => 1,
				'show_on'          => 'all',
				'category_ids'     => array(),
				'exclude_page_ids' => array(),
			),
			'ai'            => array(
				'section_enabled'     => 0,
				'ai_enabled'          => 0,
				'api_key'             => '',
				'api_base_url'        => 'https://api.openai.com/v1',
				'model_name'          => 'gpt-4o',
				'mode_a_agent_assist' => 0,
				'mode_b_auto_reply'   => 0,
				'auto_reply_when'     => 'offline',
				'ai_query_wc_data'    => 0,
				'system_prompt'       => '',
			),
			'license'       => array(
				'section_enabled' => 1,
				'license_key'     => '',
				'status'          => 'not_entered',
			),
		);
	}
}
