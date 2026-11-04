<?php
/**
 * The inbox admin page.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$woochat_stats = $inbox_data['stats'] ?? array();
$woochat_avg   = $woochat_stats['avg_first_response_seconds'] ?? null;
$woochat_perf  = $woochat_stats['agent_performance'] ?? array();
$woochat_rate  = $woochat_stats['ratings'] ?? array();
?>
<div class="wrap woochat-wrap woochat-inbox">
	<header class="woochat-page-head">
		<div class="woochat-page-head__text">
			<h1 class="woochat-page-head__title"><?php esc_html_e( 'Inbox', 'woochat' ); ?></h1>
			<p class="woochat-page-head__sub"><?php esc_html_e( 'Live customer conversations, newest activity first.', 'woochat' ); ?></p>
		</div>
		<a class="woochat-page-head__link" href="<?php echo esc_url( admin_url( 'admin.php?page=woochat-settings' ) ); ?>">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
			<?php esc_html_e( 'Settings', 'woochat' ); ?>
		</a>
	</header>

	<section class="woochat-stats" aria-label="<?php esc_attr_e( 'Today at a glance', 'woochat' ); ?>">
		<div class="woochat-stat woochat-stat--accent">
			<span class="woochat-stat__icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg></span>
			<div class="woochat-stat__body">
				<div class="woochat-stat__value" data-stat="total_open"><?php echo esc_html( $woochat_stats['total_open'] ?? 0 ); ?></div>
				<div class="woochat-stat__label"><?php esc_html_e( 'Open chats', 'woochat' ); ?></div>
			</div>
		</div>
		<div class="woochat-stat">
			<span class="woochat-stat__icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
			<div class="woochat-stat__body">
				<div class="woochat-stat__value" data-stat="avg_response">
					<?php
					if ( null !== $woochat_avg && $woochat_avg > 0 ) {
						/* translators: 1: minutes, 2: seconds */
						echo esc_html( sprintf( __( '%1$d min %2$d s', 'woochat' ), floor( $woochat_avg / 60 ), (int) $woochat_avg % 60 ) );
					} else {
						echo '—';
					}
					?>
				</div>
				<div class="woochat-stat__label"><?php esc_html_e( 'Avg. first response today', 'woochat' ); ?></div>
			</div>
		</div>
		<div class="woochat-stat">
			<span class="woochat-stat__icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.8 10A10 10 0 1 1 17 3.3"/><path d="m9 11 3 3L22 4"/></svg></span>
			<div class="woochat-stat__body">
				<div class="woochat-stat__value" data-stat="closed_today"><?php echo esc_html( $woochat_stats['closed_today'] ?? 0 ); ?></div>
				<div class="woochat-stat__label"><?php esc_html_e( 'Closed today', 'woochat' ); ?></div>
			</div>
		</div>
		<div class="woochat-stat">
			<span class="woochat-stat__icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
			<div class="woochat-stat__body">
				<div class="woochat-stat__value woochat-stat__value--text" data-stat="agent_performance">
					<?php
					if ( ! empty( $woochat_perf ) ) {
						$woochat_parts = array();
						foreach ( $woochat_perf as $p ) {
							$woochat_parts[] = esc_html( $p->agent_name ) . ': ' . (int) $p->chats_handled;
						}
						echo implode( ', ', $woochat_parts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						echo '—';
					}
					?>
				</div>
				<div class="woochat-stat__label"><?php esc_html_e( 'Chats handled per agent', 'woochat' ); ?></div>
			</div>
		</div>
		<div class="woochat-stat">
			<span class="woochat-stat__icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/></svg></span>
			<div class="woochat-stat__body">
				<div class="woochat-stat__value woochat-stat__value--text" data-stat="ratings">
					<span class="woochat-inbox__ratings-up"><?php esc_html_e( 'Positive', 'woochat' ); ?>: <?php echo (int) ( $woochat_rate['thumbs_up'] ?? 0 ); ?></span>
					<span class="woochat-inbox__ratings-down"><?php esc_html_e( 'Negative', 'woochat' ); ?>: <?php echo (int) ( $woochat_rate['thumbs_down'] ?? 0 ); ?></span>
				</div>
				<div class="woochat-stat__label"><?php esc_html_e( 'Ratings', 'woochat' ); ?></div>
			</div>
		</div>
	</section>

	<div class="woochat-panel">
		<div class="woochat-panel__toolbar">
			<nav class="woochat-inbox__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Conversation filters', 'woochat' ); ?>">
				<button class="woochat-inbox__tab woochat-inbox__tab--active" data-filter="all" role="tab" aria-selected="true"><?php esc_html_e( 'All', 'woochat' ); ?></button>
				<button class="woochat-inbox__tab" data-filter="open" role="tab" aria-selected="false"><?php esc_html_e( 'Open', 'woochat' ); ?></button>
				<button class="woochat-inbox__tab" data-filter="waiting_for_customer" role="tab" aria-selected="false"><?php esc_html_e( 'Waiting', 'woochat' ); ?></button>
				<button class="woochat-inbox__tab" data-filter="pending_close" role="tab" aria-selected="false"><?php esc_html_e( 'Pending close', 'woochat' ); ?></button>
				<button class="woochat-inbox__tab" data-filter="closed" role="tab" aria-selected="false"><?php esc_html_e( 'Closed', 'woochat' ); ?></button>
				<?php if ( ! empty( $inbox_data['ai_enabled'] ) ) : ?>
					<button class="woochat-inbox__tab" data-filter="ai" role="tab" aria-selected="false"><?php esc_html_e( 'AI-handled', 'woochat' ); ?></button>
				<?php endif; ?>
			</nav>

			<div class="woochat-inbox__toolbar">
				<label class="woochat-field woochat-field--search">
					<svg class="woochat-field__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
					<input type="search" class="woochat-inbox__search" placeholder="<?php esc_attr_e( 'Search conversations…', 'woochat' ); ?>" aria-label="<?php esc_attr_e( 'Search conversations', 'woochat' ); ?>">
				</label>
				<label class="woochat-field woochat-field--select">
					<span class="woochat-field__prefix"><?php esc_html_e( 'Sort', 'woochat' ); ?></span>
					<select class="woochat-inbox__sort" aria-label="<?php esc_attr_e( 'Sort conversations by', 'woochat' ); ?>">
						<option value="last_activity"><?php esc_html_e( 'Last activity', 'woochat' ); ?></option>
						<option value="oldest_first"><?php esc_html_e( 'Oldest first', 'woochat' ); ?></option>
						<option value="unread"><?php esc_html_e( 'Unread first', 'woochat' ); ?></option>
					</select>
				</label>
			</div>
		</div>

		<div class="woochat-inbox__loading">
			<span class="spinner is-active"></span>
			<span><?php esc_html_e( 'Loading conversations…', 'woochat' ); ?></span>
		</div>

		<div class="woochat-inbox__list" role="list" style="display:none;"></div>

		<div class="woochat-inbox__empty" style="display:none;">
			<span class="woochat-inbox__empty-icon" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M8 12h.01"/><path d="M12 12h.01"/><path d="M16 12h.01"/></svg></span>
			<p class="woochat-inbox__empty-default"><?php esc_html_e( 'No conversations found.', 'woochat' ); ?></p>
			<p class="woochat-inbox__empty-ai" style="display:none;"><?php esc_html_e( 'AI-handled conversations will be available in a future phase.', 'woochat' ); ?></p>
		</div>

		<div class="woochat-inbox__error" style="display:none;">
			<p><?php esc_html_e( 'Could not load conversations. Retrying…', 'woochat' ); ?></p>
		</div>
	</div>

	<div class="woochat-inbox__pagination"></div>
</div>
