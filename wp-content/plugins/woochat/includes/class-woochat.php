<?php
/**
 * The core plugin class.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The core plugin class.
 *
 * @package WooCHAT
 */
class WooCHAT {

	/**
	 * The single instance of the class.
	 *
	 * @var WooCHAT|null
	 */
	private static $instance = null;

	/**
	 * Whether WooCommerce is active.
	 *
	 * @var bool
	 */
	private $woocommerce_active = true;

	/**
	 * The message pipeline instance.
	 *
	 * @var WooCHAT_Pipeline
	 */
	private $pipeline;

	/**
	 * Get the single instance.
	 *
	 * @return WooCHAT The single instance.
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->woocommerce_check();
		$this->set_locale();
		$this->init();
	}

	/**
	 * Prevent cloning.
	 */
	private function __clone() {}

	/**
	 * Prevent unserializing.
	 *
	 * @throws \LogicException When unserializing is attempted.
	 */
	public function __wakeup() {
		throw new \LogicException( 'Cannot unserialize a singleton.' );
	}

	/**
	 * Load required dependencies.
	 */
	private function load_dependencies() {
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-db.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-pipeline.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-i18n.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-license.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-helpers.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-rate-limiter.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-session.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-message.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-status.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-push.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-presence.php';
		require_once WOOCHAT_PLUGIN_PATH . 'includes/class-woochat-notifications.php';
		require_once WOOCHAT_PLUGIN_PATH . 'admin/class-woochat-admin.php';
		require_once WOOCHAT_PLUGIN_PATH . 'admin/class-woochat-settings.php';
		require_once WOOCHAT_PLUGIN_PATH . 'admin/class-woochat-inbox.php';
		require_once WOOCHAT_PLUGIN_PATH . 'admin/class-woochat-conversation.php';
		require_once WOOCHAT_PLUGIN_PATH . 'admin/class-woochat-toast.php';
		require_once WOOCHAT_PLUGIN_PATH . 'api/class-woochat-rest-controller.php';
		require_once WOOCHAT_PLUGIN_PATH . 'api/class-woochat-rest-sessions.php';
		require_once WOOCHAT_PLUGIN_PATH . 'api/class-woochat-rest-messages.php';
		require_once WOOCHAT_PLUGIN_PATH . 'api/class-woochat-rest-agents.php';
		require_once WOOCHAT_PLUGIN_PATH . 'api/class-woochat-rest-typing.php';
		require_once WOOCHAT_PLUGIN_PATH . 'api/class-woochat-rest-push.php';
		require_once WOOCHAT_PLUGIN_PATH . 'api/class-woochat-rest-stats.php';
		require_once WOOCHAT_PLUGIN_PATH . 'public/class-woochat-public.php';
	}

	/**
	 * Check if WooCommerce is active.
	 */
	public function woocommerce_check() {
		if ( ! woochat_is_woocommerce_active() ) {
			$this->woocommerce_active = false;
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_woocommerce' ) );
		}
	}

	/**
	 * Admin notice for missing WooCommerce.
	 */
	public function admin_notice_missing_woocommerce() {
		echo '<div class="notice notice-warning"><p>';
		esc_html_e( 'WooCHAT requires WooCommerce to be active.', 'woochat' );
		echo '</p></div>';
	}

	/**
	 * Set the locale.
	 */
	private function set_locale() {
		$i18n = new WooCHAT_I18n();
		$i18n->load_plugin_textdomain();
	}

	/**
	 * Initialize the plugin.
	 */
	private function init() {
		$this->pipeline = new WooCHAT_Pipeline();

		new WooCHAT_Session();
		new WooCHAT_Notifications();

		$settings = new WooCHAT_Settings();
		$settings->run();

		$admin = new WooCHAT_Admin( $settings );
		$admin->run();

		new WooCHAT_Public();

		$woochat_toast = new WooCHAT_Toast();

		$rest = new WooCHAT_REST_Controller();
		$rest->run();

		$stats_rest = new WooCHAT_REST_Stats();
		add_action( 'rest_api_init', array( $stats_rest, 'run' ) );

		add_action( 'admin_init', array( 'WooCHAT_DB', 'admin_init_check' ) );
	}
}
