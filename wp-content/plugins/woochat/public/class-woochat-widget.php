<?php
/**
 * The chat widget rendering functionality.
 *
 * Generates the HTML for the frontend chat widget container.
 * All data is passed from WooCHAT_Public; this class contains
 * zero business logic per F-08.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The chat widget class.
 *
 * @package WooCHAT
 */
class WooCHAT_Widget {

	/**
	 * Render the widget HTML container.
	 *
	 * @param string $widget_state         Initial view: 'active_chat', 'history_list', 'empty_input'.
	 * @param bool   $show_guest_prompt    Whether to show the guest name/email prompt.
	 * @param bool   $guest_prompt_enabled Whether the guest prompt setting is enabled.
	 * @param string $position             'bottom-right' | 'bottom-left'.
	 * @param bool   $rtl                  Whether the widget renders right-to-left.
	 */
	public function render_widget( $widget_state = 'empty_input', $show_guest_prompt = false, $guest_prompt_enabled = false, $position = 'bottom-right', $rtl = false ) {
		printf(
			'<div id="woochat-widget-root" data-initial-view="%s" data-position="%s" dir="%s"%s>',
			esc_attr( $widget_state ),
			esc_attr( 'bottom-left' === $position ? 'bottom-left' : 'bottom-right' ),
			$rtl ? 'rtl' : 'ltr',
			$guest_prompt_enabled ? ' data-guest-prompt="true"' : ''
		);

		if ( $show_guest_prompt ) {
			$this->render_guest_prompt();
		}

		echo '</div>';
	}

	/**
	 * Render the guest name/email prompt form (hidden until the JS shows it;
	 * labels are filled from woochatData.strings).
	 */
	private function render_guest_prompt() {
		echo '<div class="woochat-widget__guest-prompt" id="woochat-guest-prompt" hidden>';
		echo '<div class="woochat-widget__guest-prompt-heading"></div>';
		echo '<p class="woochat-widget__guest-prompt-intro"></p>';
		echo '<div class="woochat-widget__guest-prompt-form">';

		echo '<div class="woochat-widget__guest-prompt-field">';
		echo '<label class="woochat-widget__guest-prompt-label" for="woochat-guest-name"></label>';
		echo '<input type="text" id="woochat-guest-name" class="woochat-widget__guest-prompt-input" autocomplete="name" maxlength="100" />';
		echo '</div>';

		echo '<div class="woochat-widget__guest-prompt-field">';
		echo '<label class="woochat-widget__guest-prompt-label" for="woochat-guest-email"></label>';
		echo '<input type="email" id="woochat-guest-email" class="woochat-widget__guest-prompt-input" autocomplete="email" inputmode="email" maxlength="100" />';
		echo '</div>';

		echo '<div class="woochat-widget__guest-prompt-actions">';
		echo '<button type="button" class="woochat-widget__guest-prompt-skip" id="woochat-guest-prompt-skip"></button>';
		echo '<button type="button" class="woochat-widget__guest-prompt-continue" id="woochat-guest-prompt-continue"></button>';
		echo '</div>';

		echo '</div>';
		echo '</div>';
	}
}
