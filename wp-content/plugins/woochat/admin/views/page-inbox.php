<?php
/**
 * The inbox admin page.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap woochat-wrap woochat-inbox">
	<h1><?php esc_html_e( 'Inbox', 'woochat' ); ?></h1>

	<div class="woochat-inbox__stats">
		<div class="woochat-inbox__stat-card">
			<div class="woochat-inbox__stat-value" data-stat="total_open"><?php echo esc_html( $inbox_data['stats']['total_open'] ?? 0 ); ?></div>
			<div class="woochat-inbox__stat-label"><?php esc_html_e( 'Open Chats', 'woochat' ); ?></div>
		</div>
		<div class="woochat-inbox__stat-card">
			<div class="woochat-inbox__stat-value" data-stat="avg_response">
				<?php
				$avg = $inbox_data['stats']['avg_first_response_seconds'] ?? null;
				if ( null !== $avg && $avg > 0 ) {
					$mins = floor( $avg / 60 );
					$secs = (int) $avg % 60;
					/* translators: 1: minutes, 2: seconds */
					echo esc_html( sprintf( __( '%1$d min %2$d s', 'woochat' ), $mins, $secs ) );
				} else {
					echo '—';
				}
				?>
			</div>
			<div class="woochat-inbox__stat-label"><?php esc_html_e( 'Avg Response Today', 'woochat' ); ?></div>
		</div>
		<div class="woochat-inbox__stat-card">
			<div class="woochat-inbox__stat-value" data-stat="closed_today"><?php echo esc_html( $inbox_data['stats']['closed_today'] ?? 0 ); ?></div>
			<div class="woochat-inbox__stat-label"><?php esc_html_e( 'Closed Today', 'woochat' ); ?></div>
		</div>
		<div class="woochat-inbox__stat-card woochat-inbox__stat-card--wide">
			<div class="woochat-inbox__stat-value" data-stat="agent_performance">
				<?php
				$perf = $inbox_data['stats']['agent_performance'] ?? array();
				if ( ! empty( $perf ) ) {
					$perf_parts = array();
					foreach ( $perf as $p ) {
						$perf_parts[] = esc_html( $p->agent_name ) . ': ' . (int) $p->chats_handled;
					}
					echo implode( ', ', $perf_parts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo '—';
				}
				?>
			</div>
			<div class="woochat-inbox__stat-label"><?php esc_html_e( 'Agent Performance', 'woochat' ); ?></div>
		</div>
		<div class="woochat-inbox__stat-card">
			<div class="woochat-inbox__stat-value" data-stat="ratings">
				<?php
				$ratings     = $inbox_data['stats']['ratings'] ?? array();
				$thumbs_up   = $ratings['thumbs_up'] ?? 0;
				$thumbs_down = $ratings['thumbs_down'] ?? 0;
				?>
				<div class="woochat-inbox__ratings">
					<span class="woochat-inbox__ratings-up"><?php esc_html_e( 'Positive', 'woochat' ); ?>: <?php echo (int) $thumbs_up; ?></span>
					<span class="woochat-inbox__ratings-down"><?php esc_html_e( 'Negative', 'woochat' ); ?>: <?php echo (int) $thumbs_down; ?></span>
				</div>
			</div>
			<div class="woochat-inbox__stat-label"><?php esc_html_e( 'Ratings', 'woochat' ); ?></div>
		</div>
	</div>

	<nav class="woochat-inbox__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Conversation filters', 'woochat' ); ?>">
		<button class="woochat-inbox__tab woochat-inbox__tab--active" data-filter="all" role="tab" aria-selected="true"><?php esc_html_e( 'All', 'woochat' ); ?></button>
		<button class="woochat-inbox__tab" data-filter="open" role="tab" aria-selected="false"><?php esc_html_e( 'Open', 'woochat' ); ?></button>
		<button class="woochat-inbox__tab" data-filter="waiting_for_customer" role="tab" aria-selected="false"><?php esc_html_e( 'Waiting for Customer', 'woochat' ); ?></button>
		<button class="woochat-inbox__tab" data-filter="pending_close" role="tab" aria-selected="false"><?php esc_html_e( 'Pending Close', 'woochat' ); ?></button>
		<button class="woochat-inbox__tab" data-filter="closed" role="tab" aria-selected="false"><?php esc_html_e( 'Closed', 'woochat' ); ?></button>
		<?php if ( ! empty( $inbox_data['ai_enabled'] ) ) : ?>
			<button class="woochat-inbox__tab" data-filter="ai" role="tab" aria-selected="false"><?php esc_html_e( 'AI-Handled', 'woochat' ); ?></button>
		<?php endif; ?>
	</nav>

	<div class="woochat-inbox__toolbar">
		<input type="search" class="woochat-inbox__search" placeholder="<?php esc_attr_e( 'Search conversations...', 'woochat' ); ?>" aria-label="<?php esc_attr_e( 'Search conversations', 'woochat' ); ?>">
		<select class="woochat-inbox__sort" aria-label="<?php esc_attr_e( 'Sort conversations by', 'woochat' ); ?>">
			<option value="last_activity"><?php esc_html_e( 'Last Activity', 'woochat' ); ?></option>
			<option value="oldest_first"><?php esc_html_e( 'Oldest First', 'woochat' ); ?></option>
			<option value="unread"><?php esc_html_e( 'Unread', 'woochat' ); ?></option>
		</select>
	</div>

	<div class="woochat-inbox__loading">
		<span class="spinner is-active" style="float:none;margin:0;"></span>
	</div>

	<div class="woochat-inbox__list" role="list" style="display:none;"></div>

	<div class="woochat-inbox__empty" style="display:none;">
		<p class="woochat-inbox__empty-default"><?php esc_html_e( 'No conversations found.', 'woochat' ); ?></p>
		<p class="woochat-inbox__empty-ai" style="display:none;"><?php esc_html_e( 'AI-handled conversations will be available in a future phase.', 'woochat' ); ?></p>
	</div>

	<div class="woochat-inbox__error" style="display:none;">
		<p><?php esc_html_e( 'Could not load conversations. Retrying...', 'woochat' ); ?></p>
	</div>

	<div class="woochat-inbox__pagination"></div>
</div>
