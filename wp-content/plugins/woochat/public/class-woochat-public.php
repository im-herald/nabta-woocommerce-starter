<?php
/**
 * The public-facing functionality of the plugin.
 *
 * Enqueues widget assets, localizes script data, and injects widget HTML.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The public-facing functionality of the plugin.
 *
 * Enqueues widget CSS/JS, localizes the woochatData object, handles
 * conditional display rules and outputs the widget container via wp_footer.
 *
 * The guest token is never created on a page view: the widget asks for a
 * session through REST on first open/send, and the REST layer sets the
 * httpOnly cookie. The token is never printed into the page HTML.
 *
 * @package WooCHAT
 */
class WooCHAT_Public {

	/**
	 * The widget instance.
	 *
	 * @var WooCHAT_Widget
	 */
	private $widget;

	/**
	 * The resolved widget view state.
	 *
	 * @var string|null
	 */
	private $widget_state = null;

	/**
	 * Whether the guest name/email prompt should be displayed.
	 *
	 * @var bool
	 */
	private $show_guest_prompt = false;

	/**
	 * Whether the guest name/email prompt setting is enabled.
	 *
	 * @var bool
	 */
	private $guest_prompt_enabled = false;

	/**
	 * Initialize the class and register hooks.
	 */
	public function __construct() {
		require_once WOOCHAT_PLUGIN_PATH . 'public/class-woochat-widget.php';
		$this->widget = new WooCHAT_Widget();

		add_action( 'init', array( $this, 'maybe_serve_service_worker' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ) );
		add_action( 'wp_footer', array( $this, 'maybe_render_widget' ) );
	}

	/**
	 * Enqueue public-facing assets and localize script data.
	 */
	public function enqueue_public_assets() {
		if ( is_admin() || ! $this->should_display_widget() ) {
			return;
		}

		wp_enqueue_style(
			'woochat-widget',
			WOOCHAT_PLUGIN_URL . 'public/assets/css/woochat-widget.css',
			array(),
			WOOCHAT_VERSION
		);

		if ( woochat_is_rtl() ) {
			wp_enqueue_style(
				'woochat-widget-rtl',
				WOOCHAT_PLUGIN_URL . 'public/assets/css/woochat-widget-rtl.css',
				array( 'woochat-widget' ),
				WOOCHAT_VERSION
			);
		}

		wp_add_inline_style( 'woochat-widget', $this->inline_css_vars() );

		wp_enqueue_script(
			'woochat-widget',
			WOOCHAT_PLUGIN_URL . 'public/assets/js/woochat-widget.js',
			array(),
			WOOCHAT_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		$this->localize_widget_data();
	}

	/**
	 * CSS custom properties derived from settings (brand colour), filterable
	 * so a theme or site plugin can map the widget to its own tokens.
	 *
	 * @return string
	 */
	private function inline_css_vars() {
		$vars  = array();
		$color = sanitize_hex_color( (string) woochat_get_setting( 'widget.brand_color', '' ) );
		if ( $color ) {
			$vars['--woochat-accent']       = $color;
			$vars['--woochat-accent-hover'] = $color;
		}

		/**
		 * Filter the CSS custom properties printed for the widget.
		 *
		 * @param array $vars Map of custom property => value.
		 */
		$vars = (array) apply_filters( 'woochat_widget_css_vars', $vars );

		$css = '';
		foreach ( $vars as $name => $value ) {
			$name  = preg_replace( '/[^a-z0-9\-]/i', '', (string) $name );
			$value = preg_replace( '/[^a-z0-9#%(),.\s\-]/i', '', (string) $value );
			if ( '' !== $name && '' !== $value ) {
				$css .= $name . ':' . $value . ';';
			}
		}
		return '' !== $css ? ':root{' . $css . '}' : '';
	}

	/**
	 * Localize script data for the widget.
	 */
	private function localize_widget_data() {
		$push_enabled = (bool) woochat_get_setting( 'features.push_notifications_enabled', 0 );
		$position     = woochat_get_setting( 'widget.position', 'bottom-right' );
		if ( ! in_array( $position, array( 'bottom-right', 'bottom-left' ), true ) ) {
			$position = 'bottom-right';
		}

		$file_max_size_mb  = max( 1, absint( woochat_get_setting( 'features.file_max_size_mb', 2 ) ) );
		$allowed_types_raw = (string) woochat_get_setting( 'features.file_allowed_types', 'jpg,jpeg,png,gif,webp,pdf' );
		$allowed_exts      = array_values( array_filter( array_map( 'strtolower', array_map( 'trim', explode( ',', $allowed_types_raw ) ) ) ) );
		$mime_types        = array();
		foreach ( $allowed_exts as $ext ) {
			$mime = $this->get_mime_type( $ext );
			if ( $mime && ! in_array( $mime, $mime_types, true ) ) {
				$mime_types[] = $mime;
			}
		}

		$this->widget_state         = $this->resolve_session_state();
		$this->guest_prompt_enabled = (bool) woochat_get_setting( 'features.guest_prompt_enabled', 1 );
		$this->show_guest_prompt    = $this->guest_prompt_enabled && ! is_user_logged_in() && 'empty_input' === $this->widget_state;

		$presence = WooCHAT_Presence::status();
		$title    = (string) woochat_get_setting( 'widget.title', '' );
		if ( '' === trim( $title ) ) {
			$title = __( 'Live support', 'woochat' );
		}
		$avatar_id  = absint( woochat_get_setting( 'widget.avatar_attachment_id', 0 ) );
		$avatar_url = $avatar_id ? (string) wp_get_attachment_image_url( $avatar_id, 'thumbnail' ) : '';

		$context = array(
			'page_url'   => esc_url_raw( $this->current_url() ),
			'page_title' => wp_strip_all_tags( wp_get_document_title() ),
		);
		if ( function_exists( 'is_product' ) && is_product() ) {
			$context['product_id']   = (int) get_queried_object_id();
			$context['product_name'] = get_the_title( $context['product_id'] );
		}

		$locale = str_replace( '_', '-', get_locale() );

		$widget_data = array(
			'restUrl'                  => esc_url_raw( rest_url( 'woochat/v1/' ) ),
			'nonce'                    => wp_create_nonce( 'wp_rest' ),
			'isLoggedIn'               => is_user_logged_in(),
			'isAgent'                  => woochat_current_user_is_agent(),
			'vapidPublicKey'           => $push_enabled ? $this->get_vapid_public_key() : '',
			'pushSwUrl'                => esc_url_raw( home_url( '/woochat-push-sw.js' ) ),
			'pollInterval'             => 4000,
			'idlePollInterval'         => 20000,
			'inactivityTimeout'        => 10 * MINUTE_IN_SECONDS * 1000,
			'requestTimeout'           => 15000,
			'uploadMaxSize'            => $file_max_size_mb * 1024 * 1024,
			'allowedTypes'             => $mime_types,
			'allowedExtensions'        => $allowed_exts,
			'widgetPosition'           => $position,
			'rtl'                      => woochat_is_rtl(),
			'locale'                   => $locale . '-u-nu-latn',
			'initialView'              => $this->widget_state,
			'agentOnline'              => (bool) $presence['team_online'],
			'pushNotificationsEnabled' => $push_enabled,
			'chatRatingEnabled'        => (bool) woochat_get_setting( 'features.chat_rating_enabled', 1 ),
			'guestNamePromptEnabled'   => $this->guest_prompt_enabled,
			'fileUploadsEnabled'       => (bool) woochat_get_setting( 'features.file_uploads_enabled', 1 ),
			'typingEnabled'            => (bool) woochat_get_setting( 'features.typing_indicators_enabled', 1 ),
			'readReceiptsEnabled'      => (bool) woochat_get_setting( 'features.read_receipts_enabled', 1 ),
			'title'                    => $title,
			'avatarUrl'                => $avatar_url,
			'context'                  => $context,
			'strings'                  => array(
				'onlineGreeting'     => WooCHAT_Presence::greeting(),
				'offlineMessage'     => WooCHAT_Presence::offline_message(),
				'typeMessage'        => __( 'Write your message…', 'woochat' ),
				'send'               => __( 'Send', 'woochat' ),
				'weAreOnline'        => __( 'We are online', 'woochat' ),
				'weAreOffline'       => __( 'We are offline', 'woochat' ),
				'supportIsTyping'    => __( 'Support is typing…', 'woochat' ),
				'read'               => __( 'Read', 'woochat' ),
				'sent'               => __( 'Sent', 'woochat' ),
				'sending'            => __( 'Sending…', 'woochat' ),
				'markAsResolved'     => __( 'Mark as resolved', 'woochat' ),
				'reopenChat'         => __( 'Reopen chat', 'woochat' ),
				'confirmClose'       => __( 'Confirm close', 'woochat' ),
				'rateChat'           => __( 'Rate your experience', 'woochat' ),
				'thumbsUp'           => __( 'Good', 'woochat' ),
				'thumbsDown'         => __( 'Needs work', 'woochat' ),
				'thankYou'           => __( 'Thank you for your feedback.', 'woochat' ),
				'guestPromptHeading' => __( 'Before we start', 'woochat' ),
				'guestPromptIntro'   => __( 'Tell us your name so we can address you properly. You can skip this.', 'woochat' ),
				'guestNameLabel'     => __( 'Your name', 'woochat' ),
				'guestEmailLabel'    => __( 'Your email (optional)', 'woochat' ),
				'skip'               => __( 'Skip', 'woochat' ),
				'continue'           => __( 'Continue', 'woochat' ),
				'uploadFile'         => __( 'Attach a file', 'woochat' ),
				'fileTooLarge'       => __( 'The file is too large.', 'woochat' ),
				'invalidFileType'    => __( 'This file type is not allowed.', 'woochat' ),
				'retry'              => __( 'Retry', 'woochat' ),
				'loadError'          => __( 'Could not load the chat. Tap to retry.', 'woochat' ),
				'somethingWentWrong' => __( 'Something went wrong. Please try again.', 'woochat' ),
				'rateLimited'        => __( 'You are sending messages too quickly. Please wait a moment.', 'woochat' ),
				'newMessages'        => __( 'New messages', 'woochat' ),
				'openChat'           => __( 'Chat with support', 'woochat' ),
				'closeChat'          => __( 'Close chat', 'woochat' ),
				'chatMessages'       => __( 'Chat messages', 'woochat' ),
				'typeYourMessage'    => __( 'Type your message', 'woochat' ),
				'panelTitle'         => $title,
				'pendingClose'       => __( 'Pending close', 'woochat' ),
				'waitingForCustomer' => __( 'Waiting for your reply', 'woochat' ),
				'closed'             => __( 'Closed', 'woochat' ),
				'open'               => __( 'Open', 'woochat' ),
				'emptyTitle'         => __( 'How can we help?', 'woochat' ),
				'emptyText'          => __( 'Send us a message and we will reply here. Your conversation stays on this device.', 'woochat' ),
				'historyTitle'       => __( 'Previous conversations', 'woochat' ),
				'startNew'           => __( 'Start a new conversation', 'woochat' ),
				'conversation'       => __( 'Conversation', 'woochat' ),
				'you'                => __( 'You', 'woochat' ),
				'support'            => __( 'Support', 'woochat' ),
				'orderCardTitle'     => __( 'Is this your order?', 'woochat' ),
				'orderNumber'        => __( 'Order', 'woochat' ),
				'orderDate'          => __( 'Date', 'woochat' ),
				'orderTotal'         => __( 'Total', 'woochat' ),
				'orderStatus'        => __( 'Status', 'woochat' ),
				'orderItems'         => __( 'Items', 'woochat' ),
				'orderYes'           => __( 'Yes, this is my order', 'woochat' ),
				'orderNo'            => __( 'Not my order', 'woochat' ),
				'orderConfirmed'     => __( 'You confirmed this order.', 'woochat' ),
				'orderRejected'      => __( 'You said this is not your order.', 'woochat' ),
				'unreadMessages'     => __( 'Unread messages', 'woochat' ),
				'unreadCount'        => $this->unread_count_forms(),
				'closedNotice'       => __( 'This conversation is closed. You can reopen it any time.', 'woochat' ),
				'attachment'         => __( 'Attachment', 'woochat' ),
				'poweredBy'          => '',
			),
		);

		/**
		 * Filter the data passed to the widget script.
		 *
		 * @param array $widget_data Localized data.
		 */
		$widget_data = (array) apply_filters( 'woochat_widget_data', $widget_data );

		// JSON (not wp_localize_script) so booleans and integers keep their types.
		wp_add_inline_script( 'woochat-widget', 'var woochatData = ' . wp_json_encode( $widget_data, JSON_UNESCAPED_SLASHES ) . ';', 'before' );
	}

	/**
	 * Plural forms of "%d unread messages", one per CLDR plural category.
	 *
	 * The unread count is only known in the browser, so _n() is evaluated here
	 * for a representative count of each category (0, 1, 2, 3, 11, 100) and
	 * the widget script picks the category for the live count with
	 * Intl.PluralRules. The `%d` placeholder is left for the script to fill.
	 *
	 * @return array<string,string> zero|one|two|few|many|other => template
	 */
	private function unread_count_forms() {
		$samples = array(
			'zero'  => 0,
			'one'   => 1,
			'two'   => 2,
			'few'   => 3,
			'many'  => 11,
			'other' => 100,
		);
		$forms   = array();
		foreach ( $samples as $category => $count ) {
			/* translators: %d: number of unread chat messages (read out on the launcher button) */
			$forms[ $category ] = _n( '%d unread message', '%d unread messages', $count, 'woochat' );
		}
		return $forms;
	}

	/**
	 * Current request URL.
	 *
	 * @return string
	 */
	private function current_url() {
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised by esc_url_raw by the caller.
		return home_url( $uri );
	}

	/**
	 * Determine whether the widget should be displayed on the current page.
	 *
	 * @return bool Whether to display the widget.
	 */
	private function should_display_widget() {
		if ( ! (bool) woochat_get_setting( 'general.plugin_enabled', 1 ) || ! (bool) woochat_get_setting( 'widget.section_enabled', 1 ) ) {
			return false;
		}

		$show_on    = woochat_get_setting( 'display.show_on', 'all' );
		$is_product = function_exists( 'is_product' ) && is_product();
		$display    = true;

		if ( 'all' === $show_on ) {
			$exclude_ids = woochat_get_setting( 'display.exclude_page_ids', array() );
			if ( is_array( $exclude_ids ) && ! empty( $exclude_ids ) ) {
				$current_id = get_queried_object_id();
				if ( $current_id && in_array( (int) $current_id, array_map( 'absint', $exclude_ids ), true ) ) {
					$display = false;
				}
			}
		} elseif ( 'products' === $show_on ) {
			$display = $is_product;
		} elseif ( 'specific_categories' === $show_on ) {
			$display      = false;
			$category_ids = woochat_get_setting( 'display.category_ids', array() );
			if ( $is_product && is_array( $category_ids ) && ! empty( $category_ids ) ) {
				$category_ids = array_map( 'absint', $category_ids );
				$product_cats = get_the_terms( get_queried_object_id(), 'product_cat' );
				if ( $product_cats && ! is_wp_error( $product_cats ) ) {
					foreach ( $product_cats as $cat ) {
						if ( in_array( (int) $cat->term_id, $category_ids, true ) ) {
							$display = true;
							break;
						}
					}
				}
			}
		}

		/**
		 * Filter whether the widget renders on the current request.
		 *
		 * @param bool $display Decision.
		 */
		return (bool) apply_filters( 'woochat_display_widget', $display );
	}

	/**
	 * Get the VAPID public key for push notifications.
	 *
	 * @return string The VAPID public key, or empty string if push is disabled.
	 */
	private function get_vapid_public_key() {
		$key = get_option( 'woochat_vapid_public_key', '' );
		return empty( $key ) ? '' : (string) $key;
	}

	/**
	 * Map a file extension to its MIME type.
	 *
	 * @param string $ext File extension without dot.
	 * @return string|null MIME type or null if unknown.
	 */
	private function get_mime_type( $ext ) {
		$map = array(
			'jpg'  => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'png'  => 'image/png',
			'gif'  => 'image/gif',
			'webp' => 'image/webp',
			'pdf'  => 'application/pdf',
			'doc'  => 'application/msword',
			'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'xls'  => 'application/vnd.ms-excel',
			'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'txt'  => 'text/plain',
			'zip'  => 'application/zip',
		);

		return isset( $map[ $ext ] ) ? $map[ $ext ] : null;
	}

	/**
	 * Intercept requests for the service worker file and serve it from the root URL.
	 */
	public function maybe_serve_service_worker() {
		if ( is_admin() || ! isset( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- URL path comparison only, not stored or output.
		$request_uri  = wp_unslash( $_SERVER['REQUEST_URI'] );
		$request_path = wp_parse_url( $request_uri, PHP_URL_PATH );
		$sw_path      = wp_parse_url( home_url( '/woochat-push-sw.js' ), PHP_URL_PATH );

		if ( $request_path === $sw_path ) {
			$this->serve_service_worker();
		}
	}

	/**
	 * Serve the service worker file with appropriate headers.
	 */
	private function serve_service_worker() {
		$sw_file = WOOCHAT_PLUGIN_PATH . 'public/assets/js/woochat-push-sw.js';

		if ( ! file_exists( $sw_file ) ) {
			wp_die( esc_html__( 'Service worker not found.', 'woochat' ), '', array( 'response' => 404 ) );
		}

		header( 'Content-Type: application/javascript; charset=utf-8' );
		header( 'Service-Worker-Allowed: /' );
		header( 'Cache-Control: no-cache' );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Serving static JS file.
		readfile( $sw_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- readfile is appropriate for serving local files.

		exit;
	}

	/**
	 * Conditionally render the widget in the footer.
	 */
	public function maybe_render_widget() {
		if ( is_admin() || ! $this->should_display_widget() ) {
			return;
		}

		$widget_state = null !== $this->widget_state ? $this->widget_state : $this->resolve_session_state();
		$position     = woochat_get_setting( 'widget.position', 'bottom-right' );
		$this->widget->render_widget( $widget_state, $this->show_guest_prompt, $this->guest_prompt_enabled, $position, woochat_is_rtl() );
	}

	/**
	 * Resolve the initial widget view state for the current visitor (read-only;
	 * never creates sessions or cookies).
	 *
	 * @return string 'active_chat', 'history_list', or 'empty_input'.
	 */
	private function resolve_session_state() {
		$session_model = new WooCHAT_Session();

		if ( is_user_logged_in() ) {
			$user_id = get_current_user_id();
			if ( $session_model->get_active_session_for_user( $user_id ) ) {
				return 'active_chat';
			}
			$sessions = WooCHAT_DB::get_sessions_by_user( $user_id );
			return ! empty( $sessions ) ? 'history_list' : 'empty_input';
		}

		$token = woochat_get_cookie_token();
		if ( '' !== $token ) {
			$session = $session_model->get_session_by_token( $token );
			if ( $session ) {
				return 'active_chat';
			}
		}

		return 'empty_input';
	}
}
