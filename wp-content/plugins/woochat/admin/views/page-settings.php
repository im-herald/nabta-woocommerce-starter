<?php
/**
 * The settings admin page.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_rtl = woochat_is_rtl();
?>
<div class="wrap woochat-wrap" dir="<?php echo esc_attr( $is_rtl ? 'rtl' : 'ltr' ); ?>">
	<h1><?php esc_html_e( 'WooChat Settings', 'woochat' ); ?></h1>

	<form method="post" action="" class="woochat-settings-form">
		<?php wp_nonce_field( 'woochat_save_settings' ); ?>

		<div class="woochat-save-bar-top">
			<?php submit_button( __( 'Save Settings', 'woochat' ), 'primary', 'woochat_save_settings', false ); ?>
		</div>

		<?php
		$general       = $settings['general'];
		$widget        = $settings['widget'];
		$availability  = $settings['availability'];
		$features      = $settings['features'];
		$notifications = $settings['notifications'];
		$cleanup       = $settings['cleanup'];
		$display       = $settings['display'];
		$ai            = $settings['ai'];
		$license       = $settings['license'];
		?>

		<?php
		$section_enabled_general       = (int) $general['section_enabled'];
		$section_enabled_widget        = (int) $widget['section_enabled'];
		$section_enabled_availability  = (int) $availability['section_enabled'];
		$section_enabled_features      = (int) $features['section_enabled'];
		$section_enabled_notifications = (int) $notifications['section_enabled'];
		$section_enabled_cleanup       = (int) $cleanup['section_enabled'];
		$section_enabled_display       = (int) $display['section_enabled'];
		$section_enabled_ai            = (int) $ai['section_enabled'];
		$section_enabled_license       = (int) $license['section_enabled'];
		?>

		<style>
			.woochat-section[data-section-enabled="0"] .woochat-section-body {
				display: none;
			}
		</style>
		<noscript>
			<style>
				.woochat-section .woochat-section-body {
					display: block !important;
				}
			</style>
		</noscript>

		<!-- Section 1: General -->
		<div class="woochat-section" data-section="general" data-section-enabled="<?php echo esc_attr( $section_enabled_general ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'General', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="general_section_enabled">
					<input type="checkbox" id="general_section_enabled" class="woochat-section-toggle woochat-toggle" name="general[section_enabled]" value="1" <?php checked( $section_enabled_general, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="general_plugin_enabled"><?php esc_html_e( 'Plugin Enabled', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="general_plugin_enabled">
								<input type="checkbox" id="general_plugin_enabled" name="general[plugin_enabled]" value="1" class="woochat-toggle" <?php checked( $general['plugin_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Enable plugin', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="general_license_key"><?php esc_html_e( 'License Key', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="general_license_key" name="general[license_key]" class="regular-text" value="<?php echo esc_attr( $general['license_key'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="general_locale_override"><?php esc_html_e( 'Locale Override', 'woochat' ); ?></label>
						</th>
						<td>
							<select id="general_locale_override" name="general[locale_override]">
								<option value="" <?php selected( $general['locale_override'], '' ); ?>><?php esc_html_e( 'Use WordPress locale', 'woochat' ); ?></option>
								<?php
								$available_locales = array(
									'en_US' => 'English (US)',
									'en_GB' => 'English (UK)',
									'es_ES' => 'Espa&ntilde;ol',
									'fr_FR' => 'Fran&ccedil;ais',
									'de_DE' => 'Deutsch',
									'it_IT' => 'Italiano',
									'pt_BR' => 'Portugu&ecirc;s (BR)',
									'ar'    => '&#1593;&#1585;&#1576;&#1609;',
									'zh_CN' => '&#20013;&#25991;',
									'ja'    => '&#26085;&#26412;&#35486;',
								);
								foreach ( $available_locales as $code => $label ) :
									?>
									<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $general['locale_override'], $code ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'Leave empty to use the WordPress locale.', 'woochat' ); ?></p>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 2: Widget Appearance -->
		<div class="woochat-section" data-section="widget" data-section-enabled="<?php echo esc_attr( $section_enabled_widget ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'Chat Widget Appearance', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="widget_section_enabled">
					<input type="checkbox" id="widget_section_enabled" class="woochat-section-toggle woochat-toggle" name="widget[section_enabled]" value="1" <?php checked( $section_enabled_widget, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label><?php esc_html_e( 'Widget Position', 'woochat' ); ?></label>
						</th>
						<td>
							<label><input type="radio" name="widget[position]" value="bottom-right" <?php checked( $widget['position'], 'bottom-right' ); ?> /> <?php esc_html_e( 'Bottom Right', 'woochat' ); ?></label><br />
							<label><input type="radio" name="widget[position]" value="bottom-left" <?php checked( $widget['position'], 'bottom-left' ); ?> /> <?php esc_html_e( 'Bottom Left', 'woochat' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="widget_brand_color"><?php esc_html_e( 'Brand Color', 'woochat' ); ?></label>
						</th>
						<td>
							<span class="woochat-color-field">
								<input type="text" id="widget_brand_color" name="widget[brand_color]" class="regular-text code woochat-color-field__text" value="<?php echo esc_attr( $widget['brand_color'] ); ?>" maxlength="7" pattern="#[0-9a-fA-F]{6}" placeholder="#2271b1" spellcheck="false" />
								<input type="color" class="woochat-color-field__swatch" value="<?php echo esc_attr( preg_match( '/^#[a-fA-F0-9]{6}$/', (string) $widget['brand_color'] ) ? $widget['brand_color'] : '#2271b1' ); ?>" aria-label="<?php esc_attr_e( 'Pick a brand color', 'woochat' ); ?>" data-color-for="widget_brand_color" />
							</span>
							<p class="description"><?php esc_html_e( 'Hex color code, e.g. #2271b1', 'woochat' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="widget_online_greeting"><?php esc_html_e( 'Online Greeting', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="widget_online_greeting" name="widget[online_greeting]" class="regular-text" value="<?php echo esc_attr( $widget['online_greeting'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="widget_offline_message"><?php esc_html_e( 'Offline Message', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="widget_offline_message" name="widget[offline_message]" class="regular-text" value="<?php echo esc_attr( $widget['offline_message'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="widget_avatar_attachment_id"><?php esc_html_e( 'Avatar', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="hidden" id="widget_avatar_attachment_id" name="widget[avatar_attachment_id]" value="<?php echo esc_attr( $widget['avatar_attachment_id'] ); ?>" />
							<button type="button" class="button button-secondary woochat-avatar-upload"><?php esc_html_e( 'Upload Avatar', 'woochat' ); ?></button>
							<?php if ( $widget['avatar_attachment_id'] ) : ?>
								<div class="woochat-avatar-preview">
									<?php
									$avatar_html = wp_get_attachment_image( (int) $widget['avatar_attachment_id'], 'thumbnail' );
									if ( $avatar_html ) {
										echo $avatar_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image HTML from wp_get_attachment_image.
									} else {
										echo '<span class="description">' . esc_html__( 'Avatar image not found. Please upload a new one.', 'woochat' ) . '</span>';
									}
									?>
									<a href="#" class="woochat-avatar-remove"><?php esc_html_e( 'Remove', 'woochat' ); ?></a>
								</div>
							<?php else : ?>
								<div class="woochat-avatar-preview" style="display:none;"></div>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="widget_title"><?php esc_html_e( 'Widget Title', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="widget_title" name="widget[title]" class="regular-text" value="<?php echo esc_attr( $widget['title'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="widget_force_rtl"><?php esc_html_e( 'Text direction', 'woochat' ); ?></label>
						</th>
						<td>
							<?php $force_rtl = isset( $widget['force_rtl'] ) ? $widget['force_rtl'] : 'auto'; ?>
							<select id="widget_force_rtl" name="widget[force_rtl]">
								<option value="auto" <?php selected( $force_rtl, 'auto' ); ?>><?php esc_html_e( 'Follow the site language', 'woochat' ); ?></option>
								<option value="rtl" <?php selected( $force_rtl, 'rtl' ); ?>><?php esc_html_e( 'Right-to-left', 'woochat' ); ?></option>
								<option value="ltr" <?php selected( $force_rtl, 'ltr' ); ?>><?php esc_html_e( 'Left-to-right', 'woochat' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 3: Availability -->
		<div class="woochat-section" data-section="availability" data-section-enabled="<?php echo esc_attr( $section_enabled_availability ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'Agent Availability', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="availability_section_enabled">
					<input type="checkbox" id="availability_section_enabled" class="woochat-section-toggle woochat-toggle" name="availability[section_enabled]" value="1" <?php checked( $section_enabled_availability, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="availability_manual_status"><?php esc_html_e( 'Manual Status', 'woochat' ); ?></label>
						</th>
						<td>
							<?php $manual_status = WooCHAT_Presence::manual_status(); ?>
							<select id="availability_manual_status" name="availability[manual_status]">
								<option value="schedule" <?php selected( $manual_status, 'schedule' ); ?>><?php esc_html_e( 'Follow business hours and agent presence', 'woochat' ); ?></option>
								<option value="online" <?php selected( $manual_status, 'online' ); ?>><?php esc_html_e( 'Always online', 'woochat' ); ?></option>
								<option value="offline" <?php selected( $manual_status, 'offline' ); ?>><?php esc_html_e( 'Always offline', 'woochat' ); ?></option>
							</select>
							<p class="description">
								<?php
								/* translators: %s: site timezone */
								echo esc_html( sprintf( __( 'Business hours are evaluated in the site timezone (%s).', 'woochat' ), wp_timezone_string() ) );
								?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Business Hours', 'woochat' ); ?></th>
						<td>
							<table class="woochat-business-hours">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Day', 'woochat' ); ?></th>
										<th><?php esc_html_e( 'Enabled', 'woochat' ); ?></th>
										<th><?php esc_html_e( 'Open', 'woochat' ); ?></th>
										<th><?php esc_html_e( 'Close', 'woochat' ); ?></th>
									</tr>
								</thead>
								<tbody>
								<?php
								$days = array(
									'monday'    => __( 'Monday', 'woochat' ),
									'tuesday'   => __( 'Tuesday', 'woochat' ),
									'wednesday' => __( 'Wednesday', 'woochat' ),
									'thursday'  => __( 'Thursday', 'woochat' ),
									'friday'    => __( 'Friday', 'woochat' ),
									'saturday'  => __( 'Saturday', 'woochat' ),
									'sunday'    => __( 'Sunday', 'woochat' ),
								);
								foreach ( $days as $day_key => $day_label ) :
									$bh    = $availability['business_hours'][ $day_key ];
									$en    = (int) $bh['enabled'];
									$open  = $bh['open'];
									$close = $bh['close'];
									?>
									<tr>
										<td><?php echo esc_html( $day_label ); ?></td>
										<td><input type="checkbox" class="woochat-toggle" name="availability[business_hours][<?php echo esc_attr( $day_key ); ?>][enabled]" value="1" <?php checked( $en, 1 ); ?> /></td>
										<td><input type="text" name="availability[business_hours][<?php echo esc_attr( $day_key ); ?>][open]" class="small-text" value="<?php echo esc_attr( $open ); ?>" pattern="[0-9]{2}:[0-9]{2}" placeholder="09:00" /></td>
										<td><input type="text" name="availability[business_hours][<?php echo esc_attr( $day_key ); ?>][close]" class="small-text" value="<?php echo esc_attr( $close ); ?>" pattern="[0-9]{2}:[0-9]{2}" placeholder="17:00" /></td>
									</tr>
								<?php endforeach; ?>
								</tbody>
							</table>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="availability_unanswered_alert_delay"><?php esc_html_e( 'Unanswered Alert Delay', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="number" id="availability_unanswered_alert_delay" name="availability[unanswered_alert_delay]" class="small-text" value="<?php echo esc_attr( $availability['unanswered_alert_delay'] ); ?>" min="1" max="120" />
							<span class="description"><?php esc_html_e( 'minutes (1&ndash;120)', 'woochat' ); ?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="availability_alert_email_recipients"><?php esc_html_e( 'Alert Email Recipients', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="availability_alert_email_recipients" name="availability[alert_email_recipients]" class="regular-text" value="<?php echo esc_attr( $availability['alert_email_recipients'] ); ?>" />
							<p class="description"><?php esc_html_e( 'Comma-separated email addresses.', 'woochat' ); ?></p>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 4: Chat Features -->
		<div class="woochat-section" data-section="features" data-section-enabled="<?php echo esc_attr( $section_enabled_features ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'Chat Features', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="features_section_enabled">
					<input type="checkbox" id="features_section_enabled" class="woochat-section-toggle woochat-toggle" name="features[section_enabled]" value="1" <?php checked( $section_enabled_features, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="features_file_uploads_enabled"><?php esc_html_e( 'File Uploads', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_file_uploads_enabled">
								<input type="checkbox" id="features_file_uploads_enabled" name="features[file_uploads_enabled]" value="1" class="woochat-toggle" <?php checked( $features['file_uploads_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Enable file uploads', 'woochat' ); ?></span>
							</label>
							<div class="woochat-sub-options" data-toggle-parent="features_file_uploads_enabled">
								<table class="form-table">
									<tr>
										<th scope="row"><label for="features_file_max_size_mb"><?php esc_html_e( 'Max File Size (MB)', 'woochat' ); ?></label></th>
										<td><input type="number" id="features_file_max_size_mb" name="features[file_max_size_mb]" class="small-text" value="<?php echo esc_attr( $features['file_max_size_mb'] ); ?>" min="1" max="100" /></td>
									</tr>
									<tr>
										<th scope="row"><label for="features_file_allowed_types"><?php esc_html_e( 'Allowed File Types', 'woochat' ); ?></label></th>
										<td>
											<input type="text" id="features_file_allowed_types" name="features[file_allowed_types]" class="regular-text" value="<?php echo esc_attr( $features['file_allowed_types'] ); ?>" />
											<p class="description"><?php esc_html_e( 'Comma-separated extensions, e.g. jpg,png,pdf', 'woochat' ); ?></p>
										</td>
									</tr>
								</table>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_typing_indicators_enabled"><?php esc_html_e( 'Typing Indicators', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_typing_indicators_enabled">
								<input type="checkbox" id="features_typing_indicators_enabled" name="features[typing_indicators_enabled]" value="1" class="woochat-toggle" <?php checked( $features['typing_indicators_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Show typing indicators', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_read_receipts_enabled"><?php esc_html_e( 'Read Receipts', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_read_receipts_enabled">
								<input type="checkbox" id="features_read_receipts_enabled" name="features[read_receipts_enabled]" value="1" class="woochat-toggle" <?php checked( $features['read_receipts_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Show read receipts', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_chat_rating_enabled"><?php esc_html_e( 'Chat Rating', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_chat_rating_enabled">
								<input type="checkbox" id="features_chat_rating_enabled" name="features[chat_rating_enabled]" value="1" class="woochat-toggle" <?php checked( $features['chat_rating_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Enable chat rating', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_quick_replies_enabled"><?php esc_html_e( 'Quick Replies', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_quick_replies_enabled">
								<input type="checkbox" id="features_quick_replies_enabled" name="features[quick_replies_enabled]" value="1" class="woochat-toggle" <?php checked( $features['quick_replies_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Enable quick replies', 'woochat' ); ?></span>
							</label>
							<div class="woochat-sub-options" data-toggle-parent="features_quick_replies_enabled">
								<p class="description"><?php esc_html_e( 'Manage quick replies in the Quick Replies admin page.', 'woochat' ); ?></p>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_guest_prompt_enabled"><?php esc_html_e( 'Guest Prompt', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_guest_prompt_enabled">
								<input type="checkbox" id="features_guest_prompt_enabled" name="features[guest_prompt_enabled]" value="1" class="woochat-toggle" <?php checked( $features['guest_prompt_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Prompt guests for contact info', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_push_notifications_enabled"><?php esc_html_e( 'Browser Push Notifications', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_push_notifications_enabled">
								<input type="checkbox" id="features_push_notifications_enabled" name="features[push_notifications_enabled]" value="1" class="woochat-toggle" <?php checked( $features['push_notifications_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Enable push notifications', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_order_history_enabled"><?php esc_html_e( 'Order History', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_order_history_enabled">
								<input type="checkbox" id="features_order_history_enabled" name="features[order_history_enabled]" value="1" class="woochat-toggle" <?php checked( $features['order_history_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Show order history in chat', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="features_order_confirmation_enabled"><?php esc_html_e( 'Order Confirmation', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="features_order_confirmation_enabled">
								<input type="checkbox" id="features_order_confirmation_enabled" name="features[order_confirmation_enabled]" value="1" class="woochat-toggle" <?php checked( $features['order_confirmation_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Show order confirmation in chat', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 5: Notifications -->
		<div class="woochat-section" data-section="notifications" data-section-enabled="<?php echo esc_attr( $section_enabled_notifications ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'Notifications', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="notifications_section_enabled">
					<input type="checkbox" id="notifications_section_enabled" class="woochat-section-toggle woochat-toggle" name="notifications[section_enabled]" value="1" <?php checked( $section_enabled_notifications, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="notifications_email_notifications_enabled"><?php esc_html_e( 'Email Notifications', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="notifications_email_notifications_enabled">
								<input type="checkbox" id="notifications_email_notifications_enabled" name="notifications[email_notifications_enabled]" value="1" class="woochat-toggle" <?php checked( $notifications['email_notifications_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Send email notifications', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Browser Push Notifications', 'woochat' ); ?></th>
						<td>
							<p class="description"><?php esc_html_e( 'Controlled from the Chat Features section. Push delivery is not implemented in this build; keep it disabled.', 'woochat' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="notifications_heartbeat_interval"><?php esc_html_e( 'Heartbeat Interval', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="number" id="notifications_heartbeat_interval" name="notifications[heartbeat_interval]" class="small-text" value="<?php echo esc_attr( $notifications['heartbeat_interval'] ); ?>" min="3" max="60" />
							<span class="description"><?php esc_html_e( 'seconds (3&ndash;60)', 'woochat' ); ?></span>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 6: Cleanup -->
		<div class="woochat-section" data-section="cleanup" data-section-enabled="<?php echo esc_attr( $section_enabled_cleanup ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'Chat Lifecycle &amp; Cleanup', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="cleanup_section_enabled">
					<input type="checkbox" id="cleanup_section_enabled" class="woochat-section-toggle woochat-toggle" name="cleanup[section_enabled]" value="1" <?php checked( $section_enabled_cleanup, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="cleanup_auto_cleanup_enabled"><?php esc_html_e( 'Auto Cleanup', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="cleanup_auto_cleanup_enabled">
								<input type="checkbox" id="cleanup_auto_cleanup_enabled" name="cleanup[auto_cleanup_enabled]" value="1" class="woochat-toggle" <?php checked( $cleanup['auto_cleanup_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Enable automatic chat cleanup', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="cleanup_inactivity_threshold"><?php esc_html_e( 'Inactivity Threshold', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="number" id="cleanup_inactivity_threshold" name="cleanup[inactivity_threshold]" class="small-text" value="<?php echo esc_attr( $cleanup['inactivity_threshold'] ); ?>" min="1" max="730" />
							<span class="description"><?php esc_html_e( 'days (1&ndash;730)', 'woochat' ); ?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="cleanup_digest_day"><?php esc_html_e( 'Digest Day', 'woochat' ); ?></label>
						</th>
						<td>
							<select id="cleanup_digest_day" name="cleanup[digest_day]">
								<?php
								$days_of_week = array(
									0 => __( 'Sunday', 'woochat' ),
									1 => __( 'Monday', 'woochat' ),
									2 => __( 'Tuesday', 'woochat' ),
									3 => __( 'Wednesday', 'woochat' ),
									4 => __( 'Thursday', 'woochat' ),
									5 => __( 'Friday', 'woochat' ),
									6 => __( 'Saturday', 'woochat' ),
								);
								foreach ( $days_of_week as $val => $label ) :
									?>
									<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $cleanup['digest_day'], $val ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="cleanup_digest_time"><?php esc_html_e( 'Digest Time', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="cleanup_digest_time" name="cleanup[digest_time]" class="small-text" value="<?php echo esc_attr( $cleanup['digest_time'] ); ?>" placeholder="09:00" pattern="[0-9]{2}:[0-9]{2}" />
							<span class="description"><?php esc_html_e( 'HH:MM format', 'woochat' ); ?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="cleanup_auto_delete_grace_days"><?php esc_html_e( 'Auto-Delete Grace Period', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="number" id="cleanup_auto_delete_grace_days" name="cleanup[auto_delete_grace_days]" class="small-text" value="<?php echo esc_attr( $cleanup['auto_delete_grace_days'] ); ?>" min="1" max="90" />
							<span class="description"><?php esc_html_e( 'days (1&ndash;90)', 'woochat' ); ?></span>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 7: Conditional Display -->
		<div class="woochat-section" data-section="display" data-section-enabled="<?php echo esc_attr( $section_enabled_display ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'Conditional Display', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="display_section_enabled">
					<input type="checkbox" id="display_section_enabled" class="woochat-section-toggle woochat-toggle" name="display[section_enabled]" value="1" <?php checked( $section_enabled_display, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row"><?php esc_html_e( 'Show Widget On', 'woochat' ); ?></th>
						<td>
							<label><input type="radio" name="display[show_on]" value="all" <?php checked( $display['show_on'], 'all' ); ?> /> <?php esc_html_e( 'All pages', 'woochat' ); ?></label><br />
							<label><input type="radio" name="display[show_on]" value="products" <?php checked( $display['show_on'], 'products' ); ?> /> <?php esc_html_e( 'Products only', 'woochat' ); ?></label><br />
							<label><input type="radio" name="display[show_on]" value="categories" <?php checked( $display['show_on'], 'categories' ); ?> /> <?php esc_html_e( 'Specific categories', 'woochat' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="display_category_ids"><?php esc_html_e( 'Categories', 'woochat' ); ?></label></th>
						<td>
							<?php if ( woochat_is_woocommerce_active() ) : ?>
								<?php
								// wp_dropdown_categories() has no `multiple` option and expects a scalar `selected`
								// (an array triggers "Array to string conversion" warnings), so the multi-select is built here.
								$woochat_cat_terms    = get_terms(
									array(
										'taxonomy'   => 'product_cat',
										'hide_empty' => false,
										'orderby'    => 'name',
									)
								);
								$woochat_selected_cat = array_map( 'absint', (array) $display['category_ids'] );
								?>
								<select name="display[category_ids][]" id="display_category_ids" class="woochat-multiselect" multiple size="6">
									<?php if ( is_array( $woochat_cat_terms ) ) : ?>
										<?php foreach ( $woochat_cat_terms as $woochat_cat_term ) : ?>
											<option value="<?php echo esc_attr( $woochat_cat_term->term_id ); ?>"<?php selected( in_array( (int) $woochat_cat_term->term_id, $woochat_selected_cat, true ) ); ?>><?php echo esc_html( $woochat_cat_term->name ); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							<?php else : ?>
								<p class="description"><?php esc_html_e( 'WooCommerce is not active. Product categories will be available when WooCommerce is activated.', 'woochat' ); ?></p>
							<?php endif; ?>
							<p class="description"><?php esc_html_e( 'Select product categories where the widget should appear.', 'woochat' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="display_exclude_page_ids"><?php esc_html_e( 'Exclude Pages', 'woochat' ); ?></label></th>
						<td>
							<?php
							// Same reason as the categories field: wp_dropdown_pages() renders a single select.
							$woochat_pages          = get_pages(
								array(
									'sort_column' => 'post_title',
									'post_status' => 'publish',
								)
							);
							$woochat_selected_pages = array_map( 'absint', (array) $display['exclude_page_ids'] );
							?>
							<select name="display[exclude_page_ids][]" id="display_exclude_page_ids" class="woochat-multiselect" multiple size="6">
								<?php if ( is_array( $woochat_pages ) ) : ?>
									<?php foreach ( $woochat_pages as $woochat_page ) : ?>
										<option value="<?php echo esc_attr( $woochat_page->ID ); ?>"<?php selected( in_array( (int) $woochat_page->ID, $woochat_selected_pages, true ) ); ?>><?php echo esc_html( get_the_title( $woochat_page ) ); ?></option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
							<p class="description"><?php esc_html_e( 'Pages where the widget should NOT appear. Hold Ctrl (or Cmd) to select more than one.', 'woochat' ); ?></p>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 8: AI Integration -->
		<div class="woochat-section" data-section="ai" data-section-enabled="<?php echo esc_attr( $section_enabled_ai ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'AI Integration', 'woochat' ); ?></h2>
				<label class="woochat-toggle-label" for="ai_section_enabled">
					<input type="checkbox" id="ai_section_enabled" class="woochat-section-toggle woochat-toggle" name="ai[section_enabled]" value="1" <?php checked( $section_enabled_ai, 1 ); ?> />
					<span class="woochat-toggle-text"><?php esc_html_e( 'Enabled', 'woochat' ); ?></span>
				</label>
			</div>
			<div class="woochat-section-body" 
			<?php
			if ( empty( $ai['api_key'] ) ) :
				?>
				data-ai-disabled="true"<?php endif; ?>>
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="ai_ai_enabled"><?php esc_html_e( 'Enable AI', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="ai_ai_enabled">
								<input type="checkbox" id="ai_ai_enabled" name="ai[ai_enabled]" value="1" class="woochat-toggle" <?php checked( $ai['ai_enabled'], 1 ); ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Enable AI features', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="ai_api_key"><?php esc_html_e( 'API Key', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="password" id="ai_api_key" name="ai[api_key]" class="regular-text" value="<?php echo esc_attr( $ai['api_key'] ); ?>" autocomplete="off" />
							<?php if ( empty( $ai['api_key'] ) ) : ?>
								<p class="description woochat-ai-key-notice"><?php esc_html_e( 'Enter an API key to unlock AI configuration options.', 'woochat' ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
					<tr class="woochat-ai-sub-option">
						<th scope="row">
							<label for="ai_api_base_url"><?php esc_html_e( 'API Base URL', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="ai_api_base_url" name="ai[api_base_url]" class="regular-text" value="<?php echo esc_attr( $ai['api_base_url'] ); ?>" placeholder="https://api.openai.com/v1" 
							<?php
							if ( empty( $ai['api_key'] ) ) :
								?>
								disabled<?php endif; ?> />
						</td>
					</tr>
					<tr class="woochat-ai-sub-option">
						<th scope="row">
							<label for="ai_model_name"><?php esc_html_e( 'Model Name', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="ai_model_name" name="ai[model_name]" class="regular-text" value="<?php echo esc_attr( $ai['model_name'] ); ?>" placeholder="gpt-4o" 
							<?php
							if ( empty( $ai['api_key'] ) ) :
								?>
								disabled<?php endif; ?> />
						</td>
					</tr>
					<tr class="woochat-ai-sub-option">
						<th scope="row">
							<label for="ai_mode_a_agent_assist"><?php esc_html_e( 'Agent Assist Mode', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="ai_mode_a_agent_assist">
								<input type="checkbox" id="ai_mode_a_agent_assist" name="ai[mode_a_agent_assist]" value="1" class="woochat-toggle" <?php checked( $ai['mode_a_agent_assist'], 1 ); ?>
								<?php
								if ( empty( $ai['api_key'] ) ) :
									?>
									disabled<?php endif; ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'AI suggests replies to agents', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr class="woochat-ai-sub-option">
						<th scope="row">
							<label for="ai_mode_b_auto_reply"><?php esc_html_e( 'Auto-Reply Mode', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="ai_mode_b_auto_reply">
								<input type="checkbox" id="ai_mode_b_auto_reply" name="ai[mode_b_auto_reply]" value="1" class="woochat-toggle" <?php checked( $ai['mode_b_auto_reply'], 1 ); ?>
								<?php
								if ( empty( $ai['api_key'] ) ) :
									?>
									disabled<?php endif; ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'AI replies automatically', 'woochat' ); ?></span>
							</label>
							<div class="woochat-sub-options" data-toggle-parent="ai_mode_b_auto_reply">
								<label><input type="radio" name="ai[auto_reply_when]" value="offline" <?php checked( $ai['auto_reply_when'], 'offline' ); ?>
								<?php
								if ( empty( $ai['api_key'] ) ) :
									?>
									disabled<?php endif; ?> /> <?php esc_html_e( 'When offline only', 'woochat' ); ?></label><br />
								<label><input type="radio" name="ai[auto_reply_when]" value="always" <?php checked( $ai['auto_reply_when'], 'always' ); ?>
								<?php
								if ( empty( $ai['api_key'] ) ) :
									?>
									disabled<?php endif; ?> /> <?php esc_html_e( 'Always', 'woochat' ); ?></label>
							</div>
						</td>
					</tr>
					<tr class="woochat-ai-sub-option">
						<th scope="row">
							<label for="ai_ai_query_wc_data"><?php esc_html_e( 'Query WooCommerce Data', 'woochat' ); ?></label>
						</th>
						<td>
							<label class="woochat-toggle-label" for="ai_ai_query_wc_data">
								<input type="checkbox" id="ai_ai_query_wc_data" name="ai[ai_query_wc_data]" value="1" class="woochat-toggle" <?php checked( $ai['ai_query_wc_data'], 1 ); ?>
								<?php
								if ( empty( $ai['api_key'] ) ) :
									?>
									disabled<?php endif; ?> />
								<span class="woochat-toggle-text"><?php esc_html_e( 'Allow AI to query order/product data', 'woochat' ); ?></span>
							</label>
						</td>
					</tr>
					<tr class="woochat-ai-sub-option">
						<th scope="row">
							<label for="ai_system_prompt"><?php esc_html_e( 'System Prompt', 'woochat' ); ?></label>
						</th>
						<td>
							<textarea id="ai_system_prompt" name="ai[system_prompt]" class="large-text" rows="5" 
							<?php
							if ( empty( $ai['api_key'] ) ) :
								?>
								disabled<?php endif; ?>><?php echo esc_textarea( $ai['system_prompt'] ); ?></textarea>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Section 9: License -->
		<div class="woochat-section" data-section="license" data-section-enabled="<?php echo esc_attr( $section_enabled_license ); ?>">
			<div class="woochat-section-header">
				<h2 class="woochat-section-title"><?php esc_html_e( 'License', 'woochat' ); ?></h2>
			</div>
			<div class="woochat-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="license_license_key"><?php esc_html_e( 'License Key', 'woochat' ); ?></label>
						</th>
						<td>
							<input type="text" id="license_license_key" name="license[license_key]" class="regular-text" value="<?php echo esc_attr( $license['license_key'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'License Status', 'woochat' ); ?></th>
						<td>
							<span class="woochat-license-status woochat-license-status-<?php echo esc_attr( $license['status'] ); ?>">
							<?php
							if ( 'active' === $license['status'] ) {
								esc_html_e( 'Active', 'woochat' );
							} elseif ( 'inactive' === $license['status'] ) {
								esc_html_e( 'Inactive', 'woochat' );
							} else {
								esc_html_e( 'Not Activated', 'woochat' );
							}
							?>
							</span>
						</td>
					</tr>
					<tr>
						<th scope="row"></th>
						<td>
							<button type="button" class="button button-secondary" disabled><?php esc_html_e( 'Activate License', 'woochat' ); ?></button>
							<p class="description"><?php esc_html_e( 'License activation will be available in a future update.', 'woochat' ); ?></p>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<div class="woochat-save-bar-bottom">
			<?php submit_button( __( 'Save Settings', 'woochat' ), 'primary', 'woochat_save_settings', false ); ?>
		</div>
	</form>
</div>