<?php
/**
 * Agent Assignment Partial
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="woochat-conversation__assignment">
<label for="agent-select"><?php esc_html_e( 'Assigned to', 'woochat' ); ?></label>
<select id="agent-select" class="woochat-conversation__agent-select">
	<option value=""><?php esc_html_e( 'Unassigned', 'woochat' ); ?></option>
	<?php foreach ( $conversation_data['agents'] as $agent ) : ?>
		<option value="<?php echo esc_attr( $agent['id'] ); ?>" <?php selected( $conversation_data['current_agent_id'], $agent['id'] ); ?>>
			<?php echo esc_html( $agent['display_name'] ); ?>
		</option>
	<?php endforeach; ?>
</select>
</div>
