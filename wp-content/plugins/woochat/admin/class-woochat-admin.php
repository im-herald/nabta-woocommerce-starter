<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The admin-specific functionality of the plugin.
 *
 * @package WooCHAT
 */
class WooCHAT_Admin {

	/**
	 * The settings instance.
	 *
	 * @var WooCHAT_Settings
	 */
	private $settings;

	/**
	 * The inbox instance.
	 *
	 * @var WooCHAT_Inbox
	 */
	private $inbox;

	/**
	 * The conversation instance.
	 *
	 * @var WooCHAT_Conversation
	 */
	private $conversation;

	/**
	 * Page hook suffixes returned by add_menu_page()/add_submenu_page(), keyed by slug.
	 * Computed at registration so translated menu titles cannot break asset loading.
	 *
	 * @var array
	 */
	private $hooks = array();

	/**
	 * Initialize the class and set its hooks.
	 *
	 * @param WooCHAT_Settings|null $settings The settings instance.
	 */
	public function __construct( ?WooCHAT_Settings $settings = null ) {
		$this->settings = $settings;
	}

	/**
	 * Run the admin functionality.
	 */
	public function run() {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_menu', array( $this, 'add_menu_badge' ), 999 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Add badge container to the WooChat admin menu item.
	 */
	public function add_menu_badge() {
		global $menu;
		if ( empty( $menu ) || ! is_array( $menu ) ) {
			return;
		}
		foreach ( $menu as &$item ) {
			if ( isset( $item[2] ) && 'woochat-inbox' === $item[2] ) {
				$item[0] .= ' <span class="woochat-badge update-plugins" style="display:none"><span class="plugin-count">0</span></span>';
				break;
			}
		}
	}

	/**
	 * Register the admin menu pages.
	 */
	public function register_admin_menu() {
		$cap = woochat_agent_capability();

		$this->hooks['inbox'] = add_menu_page(
			__( 'Live Chat', 'woochat' ),
			__( 'Live Chat', 'woochat' ),
			$cap,
			'woochat-inbox',
			array( $this, 'render_inbox_page' ),
			'dashicons-format-chat',
			56
		);

		add_submenu_page(
			'woochat-inbox',
			__( 'Inbox', 'woochat' ),
			__( 'Inbox', 'woochat' ),
			$cap,
			'woochat-inbox',
			array( $this, 'render_inbox_page' )
		);

		$this->hooks['conversations'] = add_submenu_page(
			'woochat-inbox',
			__( 'Conversations', 'woochat' ),
			__( 'Conversations', 'woochat' ),
			$cap,
			'woochat-conversations',
			array( $this, 'render_conversations_page' )
		);

		$this->hooks['settings'] = add_submenu_page(
			'woochat-inbox',
			__( 'Settings', 'woochat' ),
			__( 'Settings', 'woochat' ),
			$cap,
			'woochat-settings',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Render the inbox page.
	 */
	public function render_inbox_page() {
		$this->inbox = new WooCHAT_Inbox();
		$inbox_data  = $this->inbox->prepare_page();
		require_once WOOCHAT_PLUGIN_PATH . 'admin/views/page-inbox.php';
	}

	/**
	 * Render the conversations page.
	 */
	public function render_conversations_page() {
		$this->conversation = new WooCHAT_Conversation();
		$conversation_data  = $this->conversation->prepare_page();
		require_once WOOCHAT_PLUGIN_PATH . 'admin/views/page-conversation.php';
	}

	/**
	 * Render the settings page.
	 */
	public function render_settings_page() {
		if ( $this->settings ) {
			$this->settings->render_page();
		}
	}

	/**
	 * Whether the given hook is one of the plugin's own screens.
	 *
	 * @param string $hook Current admin page hook suffix.
	 * @return bool
	 */
	private function is_plugin_screen( $hook ) {
		return in_array( $hook, array_filter( array_values( $this->hooks ) ), true );
	}

	/**
	 * Enqueue admin assets.
	 *
	 * Heartbeat (presence + toasts) runs on the plugin screens and the WordPress
	 * dashboard only; the toast styles load wherever the heartbeat script loads.
	 *
	 * @param string $hook The current admin page.
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( ! current_user_can( woochat_agent_capability() ) ) {
			return;
		}

		$plugin_screen = $this->is_plugin_screen( $hook );
		/**
		 * Filter the admin hook suffixes on which the agent heartbeat runs.
		 *
		 * @param array $hooks Hook suffixes.
		 */
		$heartbeat_screens = (array) apply_filters( 'woochat_heartbeat_screens', array_merge( array( 'index.php' ), array_values( $this->hooks ) ) );

		if ( ! $plugin_screen && ! in_array( $hook, $heartbeat_screens, true ) ) {
			return;
		}

		wp_enqueue_style(
			'woochat-admin-css',
			WOOCHAT_PLUGIN_URL . 'admin/assets/css/woochat-admin.css',
			array(),
			WOOCHAT_VERSION
		);

		if ( is_rtl() ) {
			wp_enqueue_style(
				'woochat-admin-rtl-css',
				WOOCHAT_PLUGIN_URL . 'admin/assets/css/woochat-admin-rtl.css',
				array( 'woochat-admin-css' ),
				WOOCHAT_VERSION
			);
		}

		wp_enqueue_script(
			'woochat-heartbeat-js',
			WOOCHAT_PLUGIN_URL . 'admin/assets/js/woochat-heartbeat.js',
			array( 'heartbeat', 'jquery' ),
			WOOCHAT_VERSION,
			true
		);

		wp_localize_script(
			'woochat-heartbeat-js',
			'woochatHeartbeatData',
			array(
				'restUrl'       => esc_url_raw( rest_url( 'woochat/v1/' ) ),
				'nonce'         => wp_create_nonce( 'wp_rest' ),
				'currentUserId' => get_current_user_id(),
				'inboxUrl'      => admin_url( 'admin.php?page=woochat-inbox' ),
				'strings'       => array(
					'newMessage' => __( 'New message', 'woochat' ),
					'view'       => __( 'View', 'woochat' ),
					/* translators: %s: customer name */
					'viewWith'   => __( 'View conversation with %s', 'woochat' ),
					'guest'      => __( 'Guest', 'woochat' ),
					'titleBase'  => __( 'Live Chat', 'woochat' ),
				),
			)
		);

		if ( ! $plugin_screen ) {
			return;
		}

		wp_enqueue_script(
			'woochat-admin-js',
			WOOCHAT_PLUGIN_URL . 'admin/assets/js/woochat-admin.js',
			array( 'heartbeat', 'woochat-heartbeat-js' ),
			WOOCHAT_VERSION,
			true
		);

		$strings = array(
			'searchPlaceholder' => __( 'Search conversations…', 'woochat' ),
			'sortLastActivity'  => __( 'Last activity', 'woochat' ),
			'sortOldest'        => __( 'Oldest first', 'woochat' ),
			'sortUnread'        => __( 'Unread', 'woochat' ),
			'filterAll'         => __( 'All', 'woochat' ),
			'filterOpen'        => __( 'Open', 'woochat' ),
			'filterWaiting'     => __( 'Waiting for customer', 'woochat' ),
			'filterPending'     => __( 'Pending close', 'woochat' ),
			'filterClosed'      => __( 'Closed', 'woochat' ),
			'filterAi'          => __( 'AI-handled', 'woochat' ),
			'noConversations'   => __( 'No conversations found.', 'woochat' ),
			'loadError'         => __( 'Could not load conversations. Retrying…', 'woochat' ),
			'sendError'         => __( 'The message could not be sent.', 'woochat' ),
			'uploadError'       => __( 'The file could not be uploaded. Check the size and type.', 'woochat' ),
			'loadMore'          => __( 'Load older messages', 'woochat' ),
			'internalNote'      => __( 'Internal note', 'woochat' ),
			'noteToggle'        => __( 'Internal note', 'woochat' ),
			'typeReply'         => __( 'Type your reply…', 'woochat' ),
			'send'              => __( 'Send', 'woochat' ),
			'attachFile'        => __( 'Attach file', 'woochat' ),
			'close'             => __( 'Close', 'woochat' ),
			'waitingCustomer'   => __( 'Waiting for customer', 'woochat' ),
			'reopen'            => __( 'Reopen', 'woochat' ),
			'acceptClose'       => __( 'Accept close request', 'woochat' ),
			'assignedTo'        => __( 'Assigned to', 'woochat' ),
			'unassigned'        => __( 'Unassigned', 'woochat' ),
			'assigned'          => __( 'Assignment saved.', 'woochat' ),
			'orderHistory'      => __( 'Order history', 'woochat' ),
			'noOrderHistory'    => __( 'No order history available.', 'woochat' ),
			'noOrderGuest'      => __( 'Order history is unavailable for guest customers.', 'woochat' ),
			'sendOrderCard'     => __( 'Send confirmation card', 'woochat' ),
			'orderCardSent'     => __( 'Confirmation card sent.', 'woochat' ),
			'dismiss'           => __( 'Dismiss', 'woochat' ),
			'customerTyping'    => __( 'Customer is typing…', 'woochat' ),
			'read'              => __( 'Read', 'woochat' ),
			'backToInbox'       => __( 'Back to inbox', 'woochat' ),
			'aiPlaceholder'     => __( 'AI-handled conversations will be available in a future phase.', 'woochat' ),
			'statsOpenChats'    => __( 'Open chats', 'woochat' ),
			'statsAvgResponse'  => __( 'Average first response today', 'woochat' ),
			'statsClosedToday'  => __( 'Closed today', 'woochat' ),
			'statsAgentPerf'    => __( 'Agent performance', 'woochat' ),
			'statsRatings'      => __( 'Ratings', 'woochat' ),
			'justNow'           => __( 'just now', 'woochat' ),
			/* translators: %d: number of minutes */
			'minAgo'            => __( '%d min ago', 'woochat' ),
			/* translators: %d: number of hours */
			'hourAgo'           => __( '%d h ago', 'woochat' ),
			/* translators: %d: number of days */
			'dayAgo'            => __( '%d d ago', 'woochat' ),
			/* translators: 1: minutes, 2: seconds */
			'minSec'            => __( '%1$d min %2$d s', 'woochat' ),
			'fileUpload'        => __( 'File uploaded', 'woochat' ),
			'newMessage'        => __( 'New message', 'woochat' ),
			'view'              => __( 'View', 'woochat' ),
			'guest'             => __( 'Guest', 'woochat' ),
			'agent'             => __( 'Agent', 'woochat' ),
			'you'               => __( 'You', 'woochat' ),
			'order'             => __( 'Order', 'woochat' ),
			'total'             => __( 'Total', 'woochat' ),
			'status'            => __( 'Status', 'woochat' ),
			'cardConfirmed'     => __( 'Customer confirmed this order.', 'woochat' ),
			'cardRejected'      => __( 'Customer said this is not their order.', 'woochat' ),
			'cardPending'       => __( 'Waiting for the customer to confirm.', 'woochat' ),
			/* translators: 1: order number, 2: date, 3: items, 4: total */
			'orderSuggestion'   => __( 'The customer may be asking about order %1$s (%2$s, %3$s, %4$s). Send a confirmation card?', 'woochat' ),
			'thumbsUp'          => __( 'Positive', 'woochat' ),
			'thumbsDown'        => __( 'Negative', 'woochat' ),
			/* translators: %s: customer name */
			'openConversation'  => __( 'Open conversation with %s', 'woochat' ),
			'responseUnder5'    => __( 'under 5 min', 'woochat' ),
			'responseUnder30'   => __( 'under 30 min', 'woochat' ),
			'responseOver30'    => __( 'over 30 min', 'woochat' ),
			'statusLabels'      => array(
				'open'                 => __( 'Open', 'woochat' ),
				'pending_close'        => __( 'Pending close', 'woochat' ),
				'waiting_for_customer' => __( 'Waiting for customer', 'woochat' ),
				'closed'               => __( 'Closed', 'woochat' ),
			),
		);

		wp_localize_script(
			'woochat-admin-js',
			'woochatData',
			array(
				'restUrl'             => esc_url_raw( rest_url( 'woochat/v1/' ) ),
				'nonce'               => wp_create_nonce( 'wp_rest' ),
				'currentUserId'       => get_current_user_id(),
				'currentUserName'     => wp_get_current_user()->display_name,
				'aiEnabled'           => (bool) woochat_get_setting( 'ai.ai_enabled', false ),
				'quickRepliesEnabled' => (bool) woochat_get_setting( 'features.quick_replies_enabled', 1 ),
				'typingEnabled'       => (bool) woochat_get_setting( 'features.typing_indicators_enabled', 1 ),
				'orderCardsEnabled'   => (bool) woochat_get_setting( 'features.order_confirmation_enabled', 1 ) && woochat_is_woocommerce_active(),
				'uploadMaxSize'       => max( 1, absint( woochat_get_setting( 'features.file_max_size_mb', 2 ) ) ) * 1024 * 1024,
				'allowedExtensions'   => array_values( array_filter( array_map( 'trim', explode( ',', (string) woochat_get_setting( 'features.file_allowed_types', 'jpg,jpeg,png,gif,webp,pdf' ) ) ) ) ),
				'strings'             => $strings,
			)
		);

		if ( isset( $this->hooks['settings'] ) && $hook === $this->hooks['settings'] ) {
			wp_enqueue_media();

			wp_enqueue_script(
				'woochat-settings-js',
				WOOCHAT_PLUGIN_URL . 'admin/assets/js/woochat-settings.js',
				array(),
				WOOCHAT_VERSION,
				true
			);

			wp_localize_script(
				'woochat-settings-js',
				'woochatSettingsL10n',
				array(
					'avatarTitle'  => __( 'Select avatar', 'woochat' ),
					'avatarSelect' => __( 'Select', 'woochat' ),
					'removeText'   => __( 'Remove', 'woochat' ),
				)
			);
		}
	}
}
