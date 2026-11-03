<?php
/**
 * Conversation list page.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Conversation list page.
 *
 * @package WooCHAT
 */
class WooCHAT_Inbox {

	/**
	 * Session statistics.
	 *
	 * @var array
	 */
	private $stats;

	/**
	 * Session list.
	 *
	 * @var array
	 */
	private $sessions;

	/**
	 * Pagination info.
	 *
	 * @var array
	 */
	private $pagination;

	/**
	 * Whether AI is enabled.
	 *
	 * @var bool
	 */
	private $ai_enabled = false;

	/**
	 * Initialize the class.
	 */
	public function __construct() {
	}

	/**
	 * Prepare page data for the inbox view.
	 *
	 * @return array The inbox data.
	 */
	public function prepare_page() {
		if ( ! current_user_can( woochat_agent_capability() ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'woochat' ) );
		}

		$this->stats = WooCHAT_DB::get_session_stats();

		// The list itself is fetched by the dashboard script (GET /sessions/list).
		$this->sessions   = array();
		$this->pagination = array(
			'page'        => 1,
			'per_page'    => 20,
			'total'       => 0,
			'total_pages' => 0,
		);

		$this->ai_enabled = (bool) woochat_get_setting( 'ai.ai_enabled', false );

		return $this->get_data();
	}

	/**
	 * Get all prepared data for the view template.
	 *
	 * @return array The inbox data.
	 */
	public function get_data() {
		return array(
			'stats'      => $this->stats,
			'sessions'   => $this->sessions,
			'pagination' => $this->pagination,
			'ai_enabled' => $this->ai_enabled,
		);
	}
}
