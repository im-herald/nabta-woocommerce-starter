<?php
/**
 * Settings page logic and sanitization.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings page logic and sanitization.
 *
 * @package WooCHAT
 */
class WooCHAT_Settings {

	/**
	 * Field type mapping for sanitization dispatch.
	 *
	 * Maps dot-notation field keys to their expected types.
	 *
	 * @var array
	 */
	private static $field_types = array(
		'general.plugin_enabled'                    => 'toggle',
		'general.license_key'                       => 'text',
		'general.locale_override'                   => 'text',
		'general.section_enabled'                   => 'toggle',
		'widget.section_enabled'                    => 'toggle',
		'widget.position'                           => 'enum',
		'widget.brand_color'                        => 'hex_color',
		'widget.online_greeting'                    => 'text',
		'widget.offline_message'                    => 'text',
		'widget.avatar_attachment_id'               => 'attachment_id',
		'widget.title'                              => 'text',
		'widget.force_rtl'                          => 'enum',
		'availability.section_enabled'              => 'toggle',
		'availability.manual_status'                => 'enum',
		'availability.unanswered_alert_delay'       => 'int',
		'availability.alert_email_recipients'       => 'email_list',
		'features.section_enabled'                  => 'toggle',
		'features.file_uploads_enabled'             => 'toggle',
		'features.file_max_size_mb'                 => 'int',
		'features.file_allowed_types'               => 'text',
		'features.typing_indicators_enabled'        => 'toggle',
		'features.read_receipts_enabled'            => 'toggle',
		'features.chat_rating_enabled'              => 'toggle',
		'features.quick_replies_enabled'            => 'toggle',
		'features.guest_prompt_enabled'             => 'toggle',
		'features.push_notifications_enabled'       => 'toggle',
		'features.order_history_enabled'            => 'toggle',
		'features.order_confirmation_enabled'       => 'toggle',
		'notifications.section_enabled'             => 'toggle',
		'notifications.email_notifications_enabled' => 'toggle',
		'notifications.heartbeat_interval'          => 'int',
		'cleanup.section_enabled'                   => 'toggle',
		'cleanup.auto_cleanup_enabled'              => 'toggle',
		'cleanup.inactivity_threshold'              => 'int',
		'cleanup.digest_day'                        => 'int',
		'cleanup.digest_time'                       => 'text',
		'cleanup.auto_delete_grace_days'            => 'int',
		'display.section_enabled'                   => 'toggle',
		'display.show_on'                           => 'enum',
		'display.category_ids'                      => 'int_array',
		'display.exclude_page_ids'                  => 'int_array',
		'ai.section_enabled'                        => 'toggle',
		'ai.ai_enabled'                             => 'toggle',
		'ai.api_key'                                => 'text',
		'ai.api_base_url'                           => 'url',
		'ai.model_name'                             => 'text',
		'ai.mode_a_agent_assist'                    => 'toggle',
		'ai.mode_b_auto_reply'                      => 'toggle',
		'ai.auto_reply_when'                        => 'enum',
		'ai.ai_query_wc_data'                       => 'toggle',
		'ai.system_prompt'                          => 'textarea',
		'license.section_enabled'                   => 'toggle',
		'license.license_key'                       => 'text',
	);

	/**
	 * Allowed values for enumerated fields.
	 *
	 * @var array
	 */
	private static $enums = array(
		'widget.position'            => array( 'bottom-right', 'bottom-left' ),
		'widget.force_rtl'           => array( 'auto', 'rtl', 'ltr' ),
		'availability.manual_status' => array( 'online', 'offline', 'schedule' ),
		'display.show_on'            => array( 'all', 'products', 'specific_categories' ),
		'ai.auto_reply_when'         => array( 'offline', 'always' ),
	);

	/**
	 * Initialize hooks.
	 */
	public function run() {
		add_action( 'admin_init', array( $this, 'register_settings_hooks' ) );
	}

	/**
	 * Register admin_init hooks for settings processing.
	 */
	public function register_settings_hooks() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce is verified in handle_save().
		if ( isset( $_POST['woochat_save_settings'] ) ) {
			$this->handle_save();
		}
		add_action( 'admin_notices', array( $this, 'display_notices' ) );
	}

	/**
	 * Render the settings page.
	 */
	public function render_page() {
		if ( ! current_user_can( woochat_agent_capability() ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'woochat' ) );
		}

		$settings = $this->get_settings();

		require_once WOOCHAT_PLUGIN_PATH . 'admin/views/page-settings.php';
	}

	/**
	 * Sanitize a single field value based on its type.
	 *
	 * @param string $field_key Dot-notation field key (e.g. 'widget.brand_color').
	 * @param mixed  $value     Raw input value.
	 * @param string $type      Field type (text, int, toggle, etc.).
	 * @return mixed Sanitized value.
	 */
	private function sanitize_field( $field_key, $value, $type ) {
		switch ( $type ) {
			case 'text':
				return sanitize_text_field( $value );

			case 'textarea':
				return sanitize_textarea_field( $value );

			case 'email':
				return sanitize_email( $value );

			case 'email_list':
				if ( '' === $value ) {
					return '';
				}
				$emails    = array_map( 'trim', explode( ',', $value ) );
				$sanitized = array();
				foreach ( $emails as $email ) {
					if ( '' !== $email ) {
						$clean = sanitize_email( $email );
						if ( $clean ) {
							$sanitized[] = $clean;
						}
					}
				}
				return implode( ',', $sanitized );

			case 'url':
				return esc_url_raw( $value );

			case 'int':
				return absint( $value );

			case 'float':
				return floatval( $value );

			case 'hex_color':
				if ( preg_match( '/^#[a-fA-F0-9]{6}$/', $value ) ) {
					return sanitize_text_field( $value );
				}
				return null;

			case 'toggle':
				return (int) (bool) $value;

			case 'enum':
				$value = sanitize_text_field( (string) $value );
				if ( isset( self::$enums[ $field_key ] ) && ! in_array( $value, self::$enums[ $field_key ], true ) ) {
					return null;
				}
				return $value;

			case 'attachment_id':
				return absint( $value );

			case 'int_array':
				if ( ! is_array( $value ) ) {
					return array();
				}
				return array_map( 'absint', $value );

			default:
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Validate a single field value.
	 *
	 * @param string $field_key Dot-notation field key.
	 * @param mixed  $value     Sanitized value to validate.
	 * @return array Array with 'valid' (bool) and 'error' (string) keys.
	 */
	private function validate_field( $field_key, $value ) {
		$result = array(
			'valid' => true,
			'error' => '',
		);

		switch ( $field_key ) {
			case 'widget.brand_color':
				if ( '' !== $value && ! preg_match( '/^#[a-fA-F0-9]{6}$/', $value ) ) {
					$result['valid'] = false;
					$result['error'] = __( 'Brand color must be a valid hex color (e.g., #2271b1).', 'woochat' );
				}
				break;

			case 'availability.unanswered_alert_delay':
				if ( $value < 1 || $value > 120 ) {
					$result['valid'] = false;
					$result['error'] = __( 'Alert delay must be between 1 and 120 minutes.', 'woochat' );
				}
				break;

			case 'features.file_max_size_mb':
				if ( $value < 1 || $value > 100 ) {
					$result['valid'] = false;
					$result['error'] = __( 'Max file size must be between 1 and 100 MB.', 'woochat' );
				}
				break;

			case 'notifications.heartbeat_interval':
				if ( $value < 3 || $value > 60 ) {
					$result['valid'] = false;
					$result['error'] = __( 'Polling interval must be between 3 and 60 seconds.', 'woochat' );
				}
				break;

			case 'cleanup.inactivity_threshold':
				if ( $value < 1 || $value > 730 ) {
					$result['valid'] = false;
					$result['error'] = __( 'Inactivity threshold must be between 1 and 730 days.', 'woochat' );
				}
				break;

			case 'cleanup.auto_delete_grace_days':
				if ( $value < 1 || $value > 90 ) {
					$result['valid'] = false;
					$result['error'] = __( 'Grace period must be between 1 and 90 days.', 'woochat' );
				}
				break;

			case 'cleanup.digest_time':
				if ( '' !== $value && ! preg_match( '/^\d{2}:\d{2}$/', $value ) ) {
					$result['valid'] = false;
					$result['error'] = __( 'Invalid time format. Use HH:MM.', 'woochat' );
				}
				break;

			case 'ai.api_base_url':
				if ( '' !== $value && false === filter_var( $value, FILTER_VALIDATE_URL ) ) {
					$result['valid'] = false;
					$result['error'] = __( 'Invalid API base URL.', 'woochat' );
				}
				break;

			case 'availability.alert_email_recipients':
				if ( '' !== $value ) {
					$emails       = array_map( 'trim', explode( ',', $value ) );
					$invalid      = array();
					$valid_emails = array();
					foreach ( $emails as $email ) {
						if ( '' === $email ) {
							continue;
						}
						if ( is_email( $email ) ) {
							$valid_emails[] = $email;
						} else {
							$invalid[] = $email;
						}
					}
					if ( ! empty( $invalid ) ) {
						$result['valid'] = false;
						$result['error'] = sprintf(
							/* translators: %s: list of invalid email addresses */
							__( 'Invalid email address(es) removed: %s.', 'woochat' ),
							implode( ', ', $invalid )
						);
					}
				}
				break;
		}

		return $result;
	}

	/**
	 * Handle saving settings with type-specific sanitization and partial-save logic.
	 *
	 * Invalid values are rejected with error notices while valid fields are saved.
	 * Nonce verification runs first, followed by capability check.
	 */
	public function handle_save() {
		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'woochat_save_settings' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'woochat' ) );
		}

		if ( ! current_user_can( woochat_agent_capability() ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'woochat' ) );
		}

		$settings = get_option( 'woochat_settings', array() );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		$defaults = self::get_default_settings();
		$settings = array_replace_recursive( $defaults, $settings );

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Already verified above.
		$post_data = wp_unslash( $_POST );

		$errors          = array();
		$checkbox_fields = array(
			'general'       => array( 'plugin_enabled', 'section_enabled' ),
			'widget'        => array( 'section_enabled' ),
			'availability'  => array( 'section_enabled' ),
			'features'      => array( 'file_uploads_enabled', 'typing_indicators_enabled', 'read_receipts_enabled', 'chat_rating_enabled', 'quick_replies_enabled', 'guest_prompt_enabled', 'push_notifications_enabled', 'order_history_enabled', 'order_confirmation_enabled', 'section_enabled' ),
			'notifications' => array( 'email_notifications_enabled', 'section_enabled' ),
			'cleanup'       => array( 'auto_cleanup_enabled', 'section_enabled' ),
			'display'       => array( 'section_enabled' ),
			'ai'            => array( 'ai_enabled', 'mode_a_agent_assist', 'mode_b_auto_reply', 'ai_query_wc_data', 'section_enabled' ),
		);
		// The License section has no toggle in the form; it must never hide itself.
		$settings['license']['section_enabled'] = 1;

		$days = array( 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday' );

		$flat_sections = array( 'general', 'widget', 'features', 'notifications', 'cleanup', 'display', 'ai', 'license' );

		foreach ( $flat_sections as $section ) {
			if ( ! isset( $post_data[ $section ] ) || ! is_array( $post_data[ $section ] ) ) {
				continue;
			}

			foreach ( $post_data[ $section ] as $key => $value ) {
				$field_key = $section . '.' . $key;
				$type      = isset( self::$field_types[ $field_key ] ) ? self::$field_types[ $field_key ] : 'text';

				if ( is_array( $value ) ) {
					$sanitized = 'int_array' === $type ? array_map( 'absint', $value ) : array_map( 'sanitize_text_field', $value );
				} else {
					$sanitized = $this->sanitize_field( $field_key, $value, $type );
				}

				if ( null === $sanitized ) {
					$sanitized = isset( $settings[ $section ][ $key ] ) ? $settings[ $section ][ $key ] : '';
					$errors[]  = sprintf(
						/* translators: %s: field key */
						__( 'Invalid value for %s.', 'woochat' ),
						$field_key
					);
					continue;
				}

				$validation = $this->validate_field( $field_key, $sanitized );
				if ( ! $validation['valid'] ) {
					$errors[] = $validation['error'];

					// Special handling for alert_email_recipients: keep only valid emails.
					if ( 'availability.alert_email_recipients' === $field_key && '' !== $sanitized ) {
						$emails       = array_map( 'trim', explode( ',', $sanitized ) );
						$valid_emails = array();
						foreach ( $emails as $email ) {
							if ( '' !== $email && is_email( $email ) ) {
								$valid_emails[] = $email;
							}
						}
						$settings[ $section ][ $key ] = implode( ',', $valid_emails );
					}
					continue;
				}

				$settings[ $section ][ $key ] = $sanitized;
			}
		}

		// Handle availability section (contains nested business_hours).
		if ( isset( $post_data['availability'] ) && is_array( $post_data['availability'] ) ) {
			$availability = $post_data['availability'];

			// Handle flat availability fields.
			$availability_flat = array( 'manual_status', 'unanswered_alert_delay', 'alert_email_recipients', 'section_enabled' );
			foreach ( $availability_flat as $key ) {
				if ( isset( $availability[ $key ] ) ) {
					$field_key = 'availability.' . $key;
					$type      = isset( self::$field_types[ $field_key ] ) ? self::$field_types[ $field_key ] : 'text';

					$sanitized = $this->sanitize_field( $field_key, $availability[ $key ], $type );

					if ( null !== $sanitized ) {
						$validation = $this->validate_field( $field_key, $sanitized );
						if ( $validation['valid'] ) {
							$settings['availability'][ $key ] = $sanitized;
						} else {
							$errors[] = $validation['error'];

							// Special handling for alert_email_recipients.
							if ( 'availability.alert_email_recipients' === $field_key && '' !== $sanitized ) {
								$emails       = array_map( 'trim', explode( ',', $sanitized ) );
								$valid_emails = array();
								foreach ( $emails as $email ) {
									if ( '' !== $email && is_email( $email ) ) {
										$valid_emails[] = $email;
									}
								}
								$settings['availability'][ $key ] = implode( ',', $valid_emails );
							}
						}
					}
				}
			}

			// Handle business_hours.
			if ( isset( $availability['business_hours'] ) && is_array( $availability['business_hours'] ) ) {
				foreach ( $days as $day ) {
					if ( isset( $availability['business_hours'][ $day ] ) && is_array( $availability['business_hours'][ $day ] ) ) {
						$day_data = $availability['business_hours'][ $day ];

						$enabled = isset( $day_data['enabled'] ) ? 1 : 0;

						$open  = isset( $day_data['open'] ) ? sanitize_text_field( $day_data['open'] ) : '00:00';
						$close = isset( $day_data['close'] ) ? sanitize_text_field( $day_data['close'] ) : '00:00';

						// Validate HH:MM format.
						$open_valid  = preg_match( '/^\d{2}:\d{2}$/', $open );
						$close_valid = preg_match( '/^\d{2}:\d{2}$/', $close );

						if ( ! $open_valid ) {
							$errors[] = sprintf(
								/* translators: %s: day name */
								__( 'Invalid time format for %s open time.', 'woochat' ),
								ucfirst( $day )
							);
							$open = isset( $settings['availability']['business_hours'][ $day ]['open'] ) ? $settings['availability']['business_hours'][ $day ]['open'] : '00:00';
						}

						if ( ! $close_valid ) {
							$errors[] = sprintf(
								/* translators: %s: day name */
								__( 'Invalid time format for %s close time.', 'woochat' ),
								ucfirst( $day )
							);
							$close = isset( $settings['availability']['business_hours'][ $day ]['close'] ) ? $settings['availability']['business_hours'][ $day ]['close'] : '00:00';
						}

						$settings['availability']['business_hours'][ $day ] = array(
							'enabled' => $enabled,
							'open'    => $open,
							'close'   => $close,
						);
					} else {
						// Day not submitted: set enabled to 0, keep existing times.
						$settings['availability']['business_hours'][ $day ]['enabled'] = 0;
					}
				}
			}
		}

		// Handle unchecked checkboxes: set to 0 if not present in POST.
		foreach ( $checkbox_fields as $section => $fields ) {
			foreach ( $fields as $field ) {
				if ( ! isset( $post_data[ $section ][ $field ] ) ) {
					$settings[ $section ][ $field ] = 0;
				}
			}
		}

		// Handle unchecked business_hours day toggles.
		foreach ( $days as $day ) {
			if ( ! isset( $post_data['availability']['business_hours'][ $day ]['enabled'] ) ) {
				$settings['availability']['business_hours'][ $day ]['enabled'] = 0;
			}
		}

		update_option( 'woochat_settings', $settings );

		$user_id = get_current_user_id();

		if ( ! empty( $errors ) ) {
			set_transient( 'woochat_settings_errors_' . $user_id, $errors, 30 );
		} else {
			set_transient( 'woochat_settings_success_' . $user_id, 1, 30 );
		}

		$redirect_url = admin_url( 'admin.php?page=woochat-settings&settings-updated=1' );
		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Get the current settings merged with defaults.
	 *
	 * @return array The settings array.
	 */
	public function get_settings() {
		$settings = get_option( 'woochat_settings', array() );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		$defaults = self::get_default_settings();

		return array_replace_recursive( $defaults, $settings );
	}

	/**
	 * Get the default settings array.
	 *
	 * @return array The default settings.
	 */
	public static function get_default_settings() {
		return WooCHAT_Activator::get_default_settings();
	}

	/**
	 * Display admin notices for settings save results.
	 */
	public function display_notices() {
		$user_id   = get_current_user_id();
		$screen    = get_current_screen();
		$screen_id = isset( $screen->id ) ? $screen->id : '';

		if ( false === strpos( $screen_id, 'woochat' ) ) {
			return;
		}

		$error_transient = 'woochat_settings_errors_' . $user_id;
		$errors          = get_transient( $error_transient );
		if ( $errors && is_array( $errors ) ) {
			delete_transient( $error_transient );
			echo '<div class="notice notice-error is-dismissible"><p>';
			echo '<strong>' . esc_html__( 'Settings not fully saved. Please fix the following errors:', 'woochat' ) . '</strong><br />';
			foreach ( $errors as $error ) {
				echo esc_html( $error ) . '<br />';
			}
			echo '</p></div>';
		}

		$success_transient = 'woochat_settings_success_' . $user_id;
		if ( get_transient( $success_transient ) ) {
			delete_transient( $success_transient );
			echo '<div class="notice notice-success is-dismissible"><p>';
			esc_html_e( 'Settings saved.', 'woochat' );
			echo '</p></div>';
		}
	}
}
