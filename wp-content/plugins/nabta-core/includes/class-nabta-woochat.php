<?php
/**
 * WooChat bridge: feeds brand values into the support widget through the plugin copy's filters, so a rebrand
 * never touches WooChat files. Everything here is skipped when WooChat is not active.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_WooChat {

	public static function init(): void {
		if ( ! class_exists( 'WooCHAT' ) && ! defined( 'WOOCHAT_VERSION' ) ) {
			return;
		}
		add_filter( 'woochat_widget_data', array( __CLASS__, 'widget_data' ) );
		add_filter( 'woochat_widget_css_vars', array( __CLASS__, 'css_vars' ) );
	}

	public static function widget_data( array $data ): array {
		$name = (string) nabta_brand( 'name', get_bloginfo( 'name' ) );
		/* translators: %s: store name */
		$data['title'] = sprintf( __( '%s support', 'nabta-core' ), $name );
		if ( isset( $data['strings'] ) && is_array( $data['strings'] ) ) {
			$data['strings']['panelTitle'] = $data['title'];
		}
		return $data;
	}

	public static function css_vars( array $vars ): array {
		$vars['--woochat-accent'] = (string) nabta_brand( 'color_primary', '#1446a0' );
		return $vars;
	}

	/**
	 * Demo settings applied by `wp nabta setup --demo` (idempotent: values are set, nothing else is touched).
	 *
	 * @return string[] log lines
	 */
	public static function apply_demo_settings(): array {
		$log = array();
		if ( ! class_exists( 'WooCHAT_Activator' ) || ! class_exists( 'WooCHAT_DB' ) || ! method_exists( 'WooCHAT_Activator', 'get_default_settings' ) ) {
			$log[] = 'woochat: plugin not active, skipped';
			return $log;
		}
		$s = get_option( 'woochat_settings', array() );
		$s = array_replace_recursive( WooCHAT_Activator::get_default_settings(), is_array( $s ) ? $s : array() );
		$name = (string) nabta_brand( 'name' );
		$s['widget']['title']           = sprintf( '%s — الدعم', $name );
		$s['widget']['online_greeting'] = sprintf( 'أهلاً بك في %s. اسألنا أي شيء وفريقنا يرد عليك هنا.', $name );
		$s['widget']['offline_message'] = 'فريق الدعم غير متاح الآن. اترك رسالتك وسنرد عليك خلال ساعات العمل.';
		$s['widget']['position']        = 'bottom-left';
		$s['widget']['brand_color']     = (string) nabta_brand( 'color_primary', '#1446a0' );
		$s['widget']['force_rtl']       = 'auto';
		$s['availability']['manual_status']          = 'schedule';
		$s['availability']['unanswered_alert_delay'] = 15;
		$s['availability']['alert_email_recipients'] = is_email( (string) nabta_brand( 'contact_email', '' ) ) ? (string) nabta_brand( 'contact_email' ) : (string) get_option( 'admin_email' );
		foreach ( array( 'saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday' ) as $day ) {
			$s['availability']['business_hours'][ $day ] = array( 'enabled' => 1, 'open' => '10:00', 'close' => '22:00' );
		}
		$s['availability']['business_hours']['friday'] = array( 'enabled' => 0, 'open' => '00:00', 'close' => '00:00' );
		$s['features'] = array_merge( (array) ( $s['features'] ?? array() ), array( 'file_uploads_enabled' => 1, 'file_max_size_mb' => 2, 'file_allowed_types' => 'jpg,jpeg,png,gif,webp,pdf', 'push_notifications_enabled' => 0, 'typing_indicators_enabled' => 1, 'read_receipts_enabled' => 1, 'chat_rating_enabled' => 1, 'quick_replies_enabled' => 1, 'guest_prompt_enabled' => 1, 'order_history_enabled' => 1, 'order_confirmation_enabled' => 1 ) );
		$s['notifications']['email_notifications_enabled'] = 1;
		$s['notifications']['heartbeat_interval']          = 15;
		$s['display']['show_on'] = 'all';
		$s['ai']['ai_enabled']   = 0;
		$s['ai']['api_key']      = '';
		update_option( 'woochat_settings', $s, 'yes' );
		$log[] = 'woochat settings: applied (Arabic texts, schedule Sat–Thu 10–22, push/AI off)';
		global $wpdb;
		$table = $wpdb->prefix . 'chat_quick_replies';
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table && 0 === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ) && method_exists( 'WooCHAT_DB', 'insert_quick_reply' ) ) { // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			WooCHAT_DB::insert_quick_reply( 'ترحيب', sprintf( 'أهلاً بك في %s. كيف يمكننا مساعدتك اليوم؟', $name ), 1 );
			WooCHAT_DB::insert_quick_reply( 'رقم الطلب', 'من فضلك أرسل لنا رقم الطلب (تجده في رسالة التأكيد) حتى نتابع حالته معك.', 1 );
			WooCHAT_DB::insert_quick_reply( 'الدفع عند الاستلام', 'الدفع يتم نقداً عند استلام الطلب من المندوب، والشحن يُحسب حسب المحافظة عند إتمام الطلب.', 1 );
			$log[] = 'woochat quick replies: 3 seeded';
		}
		return $log;
	}
}
