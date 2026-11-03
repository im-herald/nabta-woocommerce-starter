<?php
/**
 * Database schema and operations.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database schema and operations.
 *
 * @package WooCHAT
 */
class WooCHAT_DB {

	/**
	 * Get the database schema SQL.
	 *
	 * @return string The schema SQL.
	 */
	public static function get_schema() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		$table_sessions = $wpdb->prefix . 'chat_sessions';
		$table_messages = $wpdb->prefix . 'chat_messages';
		$table_agents   = $wpdb->prefix . 'chat_agents';
		$table_replies  = $wpdb->prefix . 'chat_quick_replies';
		$table_push     = $wpdb->prefix . 'chat_push_subscriptions';

		$sql = "CREATE TABLE {$table_sessions} (
	id bigint UNSIGNED NOT NULL AUTO_INCREMENT,
	session_token varchar(64) DEFAULT NULL,
	user_id bigint UNSIGNED DEFAULT NULL,
	agent_id bigint UNSIGNED DEFAULT NULL,
	status enum('open','pending_close','waiting_for_customer','closed') NOT NULL DEFAULT 'open',
	channel enum('widget','whatsapp','telegram','api') NOT NULL DEFAULT 'widget',
	guest_name varchar(100) DEFAULT NULL,
	guest_email varchar(100) DEFAULT NULL,
	rating tinyint DEFAULT NULL,
	never_delete tinyint(1) NOT NULL DEFAULT 0,
	deletion_flagged_at datetime DEFAULT NULL,
	ai_handled tinyint(1) NOT NULL DEFAULT 0,
	first_response_at datetime DEFAULT NULL,
	last_message_at datetime DEFAULT NULL,
	created_at datetime NOT NULL,
	updated_at datetime NOT NULL,
	PRIMARY KEY  (id),
	KEY session_token (session_token),
	KEY user_id (user_id),
	KEY status (status),
	KEY last_message_at (last_message_at),
	KEY agent_id (agent_id),
	KEY guest_email (guest_email)
) {$charset_collate} ENGINE=InnoDB;

CREATE TABLE {$table_messages} (
	id bigint UNSIGNED NOT NULL AUTO_INCREMENT,
	session_id bigint UNSIGNED NOT NULL,
	sender_type enum('customer','agent','ai','system') NOT NULL,
	sender_id bigint UNSIGNED DEFAULT NULL,
	type enum('text','file','image','order_card','system_event','internal_note') NOT NULL,
	content longtext NOT NULL,
	file_path varchar(500) DEFAULT NULL,
	file_name varchar(255) DEFAULT NULL,
	file_size int UNSIGNED DEFAULT NULL,
	read_at datetime DEFAULT NULL,
	metadata longtext DEFAULT NULL,
	created_at datetime NOT NULL,
	PRIMARY KEY  (id),
	KEY session_id (session_id),
	KEY created_at (created_at),
	KEY sender_type (sender_type)
) {$charset_collate} ENGINE=InnoDB;

CREATE TABLE {$table_agents} (
	id bigint UNSIGNED NOT NULL AUTO_INCREMENT,
	user_id bigint UNSIGNED NOT NULL,
	is_online tinyint(1) NOT NULL DEFAULT 0,
	last_seen_at datetime DEFAULT NULL,
	created_at datetime NOT NULL,
	PRIMARY KEY  (id),
	UNIQUE KEY user_id (user_id)
) {$charset_collate} ENGINE=InnoDB;

CREATE TABLE {$table_replies} (
	id bigint UNSIGNED NOT NULL AUTO_INCREMENT,
	title varchar(100) NOT NULL,
	content text NOT NULL,
	created_by bigint UNSIGNED NOT NULL,
	created_at datetime NOT NULL,
	PRIMARY KEY  (id)
) {$charset_collate} ENGINE=InnoDB;

CREATE TABLE {$table_push} (
	id bigint UNSIGNED NOT NULL AUTO_INCREMENT,
	session_id bigint UNSIGNED DEFAULT NULL,
	user_id bigint UNSIGNED DEFAULT NULL,
	endpoint text NOT NULL,
	p256dh text NOT NULL,
	auth varchar(255) NOT NULL,
	created_at datetime NOT NULL,
	PRIMARY KEY  (id),
	KEY session_id (session_id),
	KEY user_id (user_id)
) {$charset_collate} ENGINE=InnoDB;";

		return $sql;
	}

	/**
	 * Install the database tables.
	 */
	public static function install() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$schema = self::get_schema();
		dbDelta( $schema );

		update_option( 'woochat_db_version', WOOCHAT_DB_VERSION );
	}

	/**
	 * Uninstall the database tables.
	 */
	public static function uninstall() {
		global $wpdb;

		$tables = array(
			$wpdb->prefix . 'chat_sessions',
			$wpdb->prefix . 'chat_messages',
			$wpdb->prefix . 'chat_agents',
			$wpdb->prefix . 'chat_quick_replies',
			$wpdb->prefix . 'chat_push_subscriptions',
		);

		foreach ( $tables as $table ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
			$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $table ) );
		}
	}

	/**
	 * Check if database migrations are needed.
	 */
	public static function check_migrations() {
		$installed_version = get_option( 'woochat_db_version', '0.0.0' );
		if ( version_compare( $installed_version, WOOCHAT_DB_VERSION, '<' ) ) {
			self::install();
		}
	}

	/**
	 * Admin init check for migrations.
	 */
	public static function admin_init_check() {
		self::check_migrations();
	}

	/**
	 * Create a new chat session.
	 *
	 * @param array $data Associative array of column values.
	 * @return int|false The new session ID, or false on failure.
	 */
	public static function create_session( $data ) {
		global $wpdb;

		$now = woochat_now();

		$defaults = array(
			'session_token'       => null,
			'user_id'             => null,
			'agent_id'            => null,
			'status'              => 'open',
			'channel'             => 'widget',
			'guest_name'          => null,
			'guest_email'         => null,
			'rating'              => null,
			'never_delete'        => 0,
			'deletion_flagged_at' => null,
			'ai_handled'          => 0,
			'first_response_at'   => null,
			'last_message_at'     => null,
			'created_at'          => $now,
			'updated_at'          => $now,
		);

		$data = wp_parse_args( $data, $defaults );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$result = $wpdb->insert(
			$wpdb->prefix . 'chat_sessions',
			$data,
			array( '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%d', '%s', '%s', '%s', '%s' )
		);

		return $result ? $wpdb->insert_id : false;
	}

	/**
	 * Get a session by its token.
	 *
	 * @param string $token The session token.
	 * @return object|null The session row, or null.
	 */
	public static function get_session_by_token( $token ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_row(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT * FROM ' . $wpdb->prefix . 'chat_sessions WHERE session_token = %s',
				$token
			)
		);
	}

	/**
	 * Get a session by its ID.
	 *
	 * @param int $id The session ID.
	 * @return object|null The session row, or null.
	 */
	public static function get_session_by_id( $id ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_row(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT * FROM ' . $wpdb->prefix . 'chat_sessions WHERE id = %d',
				absint( $id )
			)
		);
	}

	/**
	 * Get sessions for a specific user.
	 *
	 * @param int $user_id The user ID.
	 * @return array Array of session row objects.
	 */
	public static function get_sessions_by_user( $user_id ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT * FROM ' . $wpdb->prefix . 'chat_sessions WHERE user_id = %d ORDER BY last_message_at DESC',
				absint( $user_id )
			)
		);
	}

	/**
	 * Update a session's user ID and clear the token (guest-to-logged-in merge).
	 *
	 * The guest name/e-mail typed before login are dropped: once `user_id` is
	 * set every consumer (inbox, conversation header, alerts, order matching)
	 * reads the account record, and a stale guest e-mail would otherwise keep
	 * showing in the order sidebar.
	 *
	 * @param string $token  The session token.
	 * @param int    $user_id The new user ID.
	 * @return bool True on success, false on failure.
	 */
	public static function update_session_user( $token, $user_id ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->update(
			$wpdb->prefix . 'chat_sessions',
			array(
				'user_id'       => absint( $user_id ),
				'session_token' => null,
				'guest_name'    => null,
				'guest_email'   => null,
			),
			array( 'session_token' => $token ),
			array( '%d', '%s', '%s', '%s' ),
			array( '%s' )
		);

		return false !== $result;
	}

	/**
	 * Update a session's status.
	 *
	 * @param int    $id     The session ID.
	 * @param string $status The new status.
	 * @return bool True on success, false on failure.
	 */
	public static function update_session_status( $id, $status ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->update(
			$wpdb->prefix . 'chat_sessions',
			array(
				'status'     => $status,
				'updated_at' => woochat_now(),
			),
			array( 'id' => absint( $id ) ),
			array( '%s', '%s' ),
			array( '%d' )
		);

		return false !== $result;
	}

	/**
	 * Insert a message into the chat_messages table.
	 *
	 * @param array $data Associative array of message column values.
	 * @return int|false The new message ID, or false on failure.
	 */
	public static function insert_message( $data ) {
		global $wpdb;

		$now = woochat_now();

		$defaults = array(
			'session_id'  => 0,
			'sender_type' => 'customer',
			'sender_id'   => null,
			'type'        => 'text',
			'content'     => '',
			'file_path'   => null,
			'file_name'   => null,
			'file_size'   => null,
			'read_at'     => null,
			'metadata'    => null,
			'created_at'  => $now,
		);

		$data = wp_parse_args( $data, $defaults );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$result = $wpdb->insert(
			$wpdb->prefix . 'chat_messages',
			$data,
			array( '%d', '%s', '%d', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s' )
		);

		if ( $result ) {
			$message_id = $wpdb->insert_id;

			// Internal notes are invisible to the customer: they neither count as activity nor as a first response.
			if ( 'internal_note' === $data['type'] ) {
				return $message_id;
			}

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->update(
				$wpdb->prefix . 'chat_sessions',
				array(
					'last_message_at' => $now,
					'updated_at'      => $now,
				),
				array( 'id' => absint( $data['session_id'] ) ),
				array( '%s', '%s' ),
				array( '%d' )
			);

			if ( 'agent' === $data['sender_type'] ) {
				$session = self::get_session_by_id( $data['session_id'] );
				if ( $session && null === $session->first_response_at ) {
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
					$wpdb->update(
						$wpdb->prefix . 'chat_sessions',
						array( 'first_response_at' => $now ),
						array( 'id' => absint( $data['session_id'] ) ),
						array( '%s' ),
						array( '%d' )
					);
				}
			}

			return $message_id;
		}

		return false;
	}

	/**
	 * Get messages for a session with pagination.
	 *
	 * @param int   $session_id The session ID.
	 * @param int   $per_page   Number of messages per page.
	 * @param int   $page       Page number (1-based).
	 * @param array $args       {
	 *     @type string $order         'DESC' (default, newest first) or 'ASC'.
	 *     @type int    $since_id      Only messages with id greater than this (ignores paging offset).
	 *     @type bool   $include_notes Include internal notes. Default true.
	 * }
	 * @return array Array with 'messages' and 'total' keys.
	 */
	public static function get_messages_by_session( $session_id, $per_page = 20, $page = 1, $args = array() ) {
		global $wpdb;

		$args = wp_parse_args(
			$args,
			array(
				'order'         => 'DESC',
				'since_id'      => 0,
				'include_notes' => true,
			)
		);

		$order    = 'ASC' === strtoupper( (string) $args['order'] ) ? 'ASC' : 'DESC';
		$since_id = absint( $args['since_id'] );
		$offset   = $since_id ? 0 : ( max( 1, (int) $page ) - 1 ) * (int) $per_page;
		$table    = $wpdb->prefix . 'chat_messages';

		$where  = 'session_id = %d';
		$params = array( absint( $session_id ) );

		if ( ! $args['include_notes'] ) {
			$where .= " AND type != 'internal_note'";
		}
		if ( $since_id ) {
			$where   .= ' AND id > %d';
			$params[] = $since_id;
		}

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$messages = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE {$where} ORDER BY id {$order} LIMIT %d OFFSET %d",
				...array_merge( $params, array( absint( $per_page ), absint( $offset ) ) )
			)
		);

		$total = (int) $wpdb->get_var(
			$wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE {$where}", ...$params )
		);
		// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared

		return array(
			'messages' => $messages,
			'total'    => $total,
		);
	}

	/**
	 * Get a single message by ID.
	 *
	 * @param int $id Message ID.
	 * @return object|null
	 */
	public static function get_message_by_id( $id ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_row(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT * FROM ' . $wpdb->prefix . 'chat_messages WHERE id = %d',
				absint( $id )
			)
		);
	}

	/**
	 * Update the metadata column of a message.
	 *
	 * @param int   $id       Message ID.
	 * @param array $metadata Metadata array.
	 * @return bool
	 */
	public static function update_message_metadata( $id, $metadata ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->update(
			$wpdb->prefix . 'chat_messages',
			array( 'metadata' => wp_json_encode( $metadata ) ),
			array( 'id' => absint( $id ) ),
			array( '%s' ),
			array( '%d' )
		);

		return false !== $result;
	}

	/**
	 * Mark messages as read in a session.
	 *
	 * @param int    $session_id       The session ID.
	 * @param string $sender_type      The requester's sender type; messages from the other party are marked.
	 * @param int    $up_to_message_id Optional upper bound (inclusive).
	 * @return int Number of rows affected.
	 */
	public static function mark_messages_read( $session_id, $sender_type, $up_to_message_id = 0 ) {
		global $wpdb;

		$sql    = 'UPDATE ' . $wpdb->prefix . "chat_messages SET read_at = %s WHERE session_id = %d AND sender_type != %s AND read_at IS NULL AND type != 'internal_note'";
		$params = array( woochat_now(), absint( $session_id ), $sender_type );

		if ( $up_to_message_id ) {
			$sql     .= ' AND id <= %d';
			$params[] = absint( $up_to_message_id );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$result = $wpdb->query( $wpdb->prepare( $sql, ...$params ) );

		return (int) $result;
	}

	/**
	 * Highest message id from $sender_type in the session that the other party has read.
	 *
	 * @param int    $session_id  Session ID.
	 * @param string $sender_type Sender whose messages are checked (e.g. 'customer').
	 * @return int 0 when none.
	 */
	public static function get_last_read_message_id( $session_id, $sender_type ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT MAX(id) FROM ' . $wpdb->prefix . 'chat_messages WHERE session_id = %d AND sender_type = %s AND read_at IS NOT NULL',
				absint( $session_id ),
				$sender_type
			)
		);
	}

	/**
	 * Persist a chat rating (1 = thumbs up, 0 = thumbs down). Once only.
	 *
	 * @param int $session_id Session ID.
	 * @param int $rating     0 or 1.
	 * @return bool True when a row was updated.
	 */
	public static function set_session_rating( $session_id, $rating ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->query(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'UPDATE ' . $wpdb->prefix . 'chat_sessions SET rating = %d, updated_at = %s WHERE id = %d AND rating IS NULL',
				$rating ? 1 : 0,
				woochat_now(),
				absint( $session_id )
			)
		);

		return (int) $result > 0;
	}

	/**
	 * The latest status transition recorded for a session.
	 *
	 * @param int $session_id Session ID.
	 * @return array|null {from, to, actor} or null.
	 */
	public static function get_last_transition( $session_id ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$row = $wpdb->get_row(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT metadata FROM ' . $wpdb->prefix . "chat_messages WHERE session_id = %d AND type = 'system_event' AND metadata IS NOT NULL ORDER BY id DESC LIMIT 1",
				absint( $session_id )
			)
		);

		if ( ! $row || empty( $row->metadata ) ) {
			return null;
		}
		$meta = json_decode( $row->metadata, true );
		if ( ! is_array( $meta ) || empty( $meta['transition'] ) ) {
			return null;
		}
		return array(
			'from'  => (string) ( $meta['transition']['from'] ?? '' ),
			'to'    => (string) ( $meta['transition']['to'] ?? '' ),
			'actor' => (string) ( $meta['transition']['actor'] ?? '' ),
		);
	}

	/**
	 * Update guest contact details on a session (only fills empty values).
	 *
	 * @param int    $session_id Session ID.
	 * @param string $name       Guest name.
	 * @param string $email      Guest e-mail.
	 * @return bool
	 */
	public static function update_guest_details( $session_id, $name, $email ) {
		global $wpdb;

		$session = self::get_session_by_id( $session_id );
		if ( ! $session ) {
			return false;
		}
		$data   = array();
		$format = array();
		if ( '' !== $name && empty( $session->guest_name ) ) {
			$data['guest_name'] = sanitize_text_field( $name );
			$format[]           = '%s';
		}
		if ( '' !== $email && empty( $session->guest_email ) ) {
			$data['guest_email'] = sanitize_email( $email );
			$format[]            = '%s';
		}
		if ( empty( $data ) ) {
			return false;
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->update( $wpdb->prefix . 'chat_sessions', $data, array( 'id' => absint( $session_id ) ), $format, array( '%d' ) );
		return false !== $result;
	}

	/**
	 * Get all agent statuses.
	 *
	 * @return array Array of agent status objects.
	 */
	public static function get_agent_statuses() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_results(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'SELECT user_id, is_online, last_seen_at FROM ' . $wpdb->prefix . 'chat_agents'
		);
	}

	/**
	 * Update agent presence (upsert).
	 *
	 * @param int    $user_id   The agent's user ID.
	 * @param int    $is_online Whether the agent is online (1 or 0).
	 * @param string $last_seen The last seen timestamp.
	 * @return bool True on success, false on failure.
	 */
	public static function update_agent_presence( $user_id, $is_online, $last_seen = null ) {
		global $wpdb;

		if ( null === $last_seen ) {
			$last_seen = woochat_now();
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->query(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'INSERT INTO ' . $wpdb->prefix . 'chat_agents (user_id, is_online, last_seen_at, created_at) VALUES (%d, %d, %s, %s) ON DUPLICATE KEY UPDATE is_online = %d, last_seen_at = %s',
				absint( $user_id ),
				absint( $is_online ),
				$last_seen,
				woochat_now(),
				absint( $is_online ),
				$last_seen
			)
		);

		return false !== $result;
	}

	/**
	 * Get total unread count for a specific context.
	 *
	 * @param int|null $user_id Filter by agent user ID (null for all).
	 * @return int Unread message count.
	 */
	public static function get_unread_counts( $user_id = null ) {
		global $wpdb;

		if ( null !== $user_id ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			return (int) $wpdb->get_var(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					'SELECT COUNT(*) FROM ' . $wpdb->prefix . 'chat_messages m INNER JOIN ' . $wpdb->prefix . 'chat_sessions s ON m.session_id = s.id WHERE m.sender_type = %s AND m.read_at IS NULL AND s.agent_id = %d',
					'customer',
					absint( $user_id )
				)
			);
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return (int) $wpdb->get_var(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'SELECT COUNT(*) FROM ' . $wpdb->prefix . 'chat_messages WHERE sender_type = \'customer\' AND read_at IS NULL'
		);
	}

	/**
	 * Get unread counts per session for heartbeat.
	 *
	 * @return array Array of objects with session_id and unread_count.
	 */
	public static function get_unread_counts_per_session() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_results(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'SELECT session_id, COUNT(*) AS unread_count FROM ' . $wpdb->prefix . 'chat_messages WHERE sender_type = \'customer\' AND read_at IS NULL GROUP BY session_id'
		);
	}

	/**
	 * Get heartbeat data for agent notifications since a given timestamp.
	 *
	 * @param string $since_timestamp ISO 8601 or MySQL datetime string.
	 * @return array Heartbeat data array.
	 */
	public static function get_heartbeat_data( $since_timestamp ) {
		global $wpdb;

		$since = sanitize_text_field( $since_timestamp );
		$ts    = strtotime( $since );
		if ( false === $ts ) {
			$ts = strtotime( '-30 seconds' );
		}
		$since = gmdate( 'Y-m-d H:i:s', $ts );

		$table_sessions = $wpdb->prefix . 'chat_sessions';
		$table_messages = $wpdb->prefix . 'chat_messages';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$unread_total = self::get_unread_counts();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$toasts = $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT m.id, m.session_id, m.content AS preview, m.type AS message_type, m.created_at AS timestamp, COALESCE(NULLIF(u.display_name, ''), NULLIF(s.guest_name, ''), '') AS customer_name FROM {$table_messages} m INNER JOIN {$table_sessions} s ON m.session_id = s.id LEFT JOIN {$wpdb->users} u ON s.user_id = u.ID WHERE m.created_at > %s AND m.sender_type = 'customer' ORDER BY m.created_at DESC LIMIT 5",
				$since
			)
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$status_changes = $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT m.session_id, m.content, m.metadata, m.created_at AS timestamp FROM {$table_messages} m WHERE m.type = 'system_event' AND m.created_at > %s ORDER BY m.created_at DESC",
				$since
			)
		);

		$structured_status_changes = array();
		foreach ( $status_changes as $change ) {
			$old_status = '';
			$new_status = '';
			$changed_by = '';

			if ( $change->metadata ) {
				$meta = json_decode( $change->metadata, true );
				if ( is_array( $meta ) && isset( $meta['transition'] ) ) {
					$old_status = isset( $meta['transition']['from'] ) ? $meta['transition']['from'] : '';
					$new_status = isset( $meta['transition']['to'] ) ? $meta['transition']['to'] : '';
					$changed_by = isset( $meta['transition']['actor'] ) ? $meta['transition']['actor'] : '';
				}
			}

			$structured_status_changes[] = (object) array(
				'session_id' => (int) $change->session_id,
				'old_status' => $old_status,
				'new_status' => $new_status,
				'changed_by' => $changed_by,
				'timestamp'  => $change->timestamp,
			);
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$updated_sessions_rows = $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared
				"SELECT s.id AS session_id, s.last_message_at, s.status, m.content AS last_message_preview FROM {$table_sessions} s LEFT JOIN {$table_messages} m ON m.session_id = s.id AND m.id = (SELECT MAX(m2.id) FROM {$table_messages} m2 WHERE m2.session_id = s.id) WHERE s.last_message_at > %s AND s.status != 'closed' ORDER BY s.last_message_at DESC",
				$since
			)
		);

		$updated_sessions = array();
		foreach ( $updated_sessions_rows as $row ) {
			$updated_sessions[ (int) $row->session_id ] = array(
				'last_message_preview' => $row->last_message_preview,
				'last_message_at'      => $row->last_message_at,
				'status'               => $row->status,
			);
		}

		$typing_sessions = array();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$active_sessions = $wpdb->get_col(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT id FROM {$table_sessions} WHERE status != 'closed' AND last_message_at > %s",
				gmdate( 'Y-m-d H:i:s', strtotime( '-5 minutes' ) )
			)
		);

		foreach ( $active_sessions as $sid ) {
			$customer_typing = get_transient( 'woochat_typing_' . $sid . '_customer' );
			if ( $customer_typing ) {
				$typing_sessions[] = (int) $sid;
			}
		}

		return array(
			'unread_total'     => $unread_total,
			'sidebar_badge'    => $unread_total,
			'toasts'           => $toasts,
			'typing_sessions'  => $typing_sessions,
			'status_changes'   => $structured_status_changes,
			'updated_sessions' => $updated_sessions,
		);
	}

	/**
	 * Insert a push subscription (upsert if endpoint exists for session).
	 *
	 * @param array $data Subscription data.
	 * @return int|false The subscription ID, or false on failure.
	 */
	public static function insert_push_subscription( $data ) {
		global $wpdb;

		$defaults = array(
			'session_id' => null,
			'user_id'    => null,
			'endpoint'   => '',
			'p256dh'     => '',
			'auth'       => '',
			'created_at' => woochat_now(),
		);

		$data = wp_parse_args( $data, $defaults );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$existing = $wpdb->get_row(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT id FROM ' . $wpdb->prefix . 'chat_push_subscriptions WHERE endpoint = %s AND session_id = %d',
				$data['endpoint'],
				absint( $data['session_id'] )
			)
		);

		if ( $existing ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->update(
				$wpdb->prefix . 'chat_push_subscriptions',
				array(
					'p256dh' => $data['p256dh'],
					'auth'   => $data['auth'],
				),
				array( 'id' => $existing->id ),
				array( '%s', '%s' ),
				array( '%d' )
			);
			return (int) $existing->id;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$result = $wpdb->insert(
			$wpdb->prefix . 'chat_push_subscriptions',
			$data,
			array( '%d', '%d', '%s', '%s', '%s', '%s' )
		);

		return $result ? $wpdb->insert_id : false;
	}

	/**
	 * Delete a push subscription by endpoint.
	 *
	 * @param string $endpoint The push endpoint URL.
	 * @return bool True on success, false on failure.
	 */
	public static function expire_push_subscription( $endpoint ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->delete(
			$wpdb->prefix . 'chat_push_subscriptions',
			array( 'endpoint' => $endpoint ),
			array( '%s' )
		);

		return false !== $result;
	}

	/**
	 * Get push subscriptions for a session.
	 *
	 * @param int $session_id The session ID.
	 * @return array Array of subscription objects.
	 */
	public static function get_push_subscriptions_by_session( $session_id ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT * FROM ' . $wpdb->prefix . 'chat_push_subscriptions WHERE session_id = %d',
				absint( $session_id )
			)
		);
	}

	/**
	 * Get message counts for multiple sessions in a single query.
	 *
	 * @param array $session_ids Array of session IDs.
	 * @return array Associative array mapping session_id => count.
	 */
	public static function get_message_counts_by_sessions( $session_ids ) {
		global $wpdb;

		if ( empty( $session_ids ) ) {
			return array();
		}

		$placeholders = implode( ',', array_fill( 0, count( $session_ids ), '%d' ) );

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$results = $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
				"SELECT session_id, COUNT(*) AS cnt FROM {$wpdb->prefix}chat_messages WHERE session_id IN ({$placeholders}) GROUP BY session_id",
				...$session_ids
			)
		);

		$counts = array();
		foreach ( $results as $row ) {
			$counts[ (int) $row->session_id ] = (int) $row->cnt;
		}

		return $counts;
	}

	/**
	 * Get all sessions with filtering, search, sorting, and pagination.
	 *
	 * @param array $args Query arguments.
	 * @return array Array with 'sessions' and 'total' keys.
	 */
	public static function get_all_sessions( $args ) {
		global $wpdb;

		$defaults = array(
			'status'   => null,
			'search'   => null,
			'sort'     => 'last_activity',
			'page'     => 1,
			'per_page' => 20,
		);
		$args     = wp_parse_args( $args, $defaults );

		$where_clauses = array( '1=1' );
		$prepare_args  = array();

		if ( ! empty( $args['status'] ) ) {
			if ( 'ai' === $args['status'] ) {
				$where_clauses[] = 's.ai_handled = 1';
			} elseif ( 'ai_handled' === $args['status'] ) {
				$where_clauses[] = 's.ai_handled = 1';
			} else {
				$where_clauses[] = 's.status = %s';
				$prepare_args[]  = $args['status'];
			}
		}

		if ( ! empty( $args['search'] ) ) {
			$search          = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$where_clauses[] = '(u.display_name LIKE %s OR s.guest_name LIKE %s OR s.guest_email LIKE %s OR (SELECT content FROM ' . $wpdb->prefix . 'chat_messages WHERE session_id = s.id ORDER BY created_at DESC LIMIT 1) LIKE %s)';
			$prepare_args[]  = $search;
			$prepare_args[]  = $search;
			$prepare_args[]  = $search;
			$prepare_args[]  = $search;
		}

		$where_sql = implode( ' AND ', $where_clauses );

		$order_by = 's.last_message_at DESC';
		switch ( $args['sort'] ) {
			case 'oldest_first':
				$order_by = 's.created_at ASC';
				break;
			case 'unread':
				$order_by = 'unread_count DESC';
				break;
		}

		$offset = ( absint( $args['page'] ) - 1 ) * absint( $args['per_page'] );

		$table_sessions = $wpdb->prefix . 'chat_sessions';
		$table_messages = $wpdb->prefix . 'chat_messages';

		$sql_select = 'SELECT s.id, s.user_id, s.agent_id, s.status, s.channel, s.guest_name, s.guest_email, s.rating, s.ai_handled, s.first_response_at, s.last_message_at, s.created_at, s.updated_at, ' .
			'u.display_name as customer_name, u.user_email as customer_email, a.display_name as agent_name, ' .
			'(SELECT content FROM ' . $table_messages . ' WHERE session_id = s.id AND type != \'internal_note\' ORDER BY id DESC LIMIT 1) as last_message, ' .
			'(SELECT COUNT(*) FROM ' . $table_messages . ' WHERE session_id = s.id AND sender_type = \'customer\' AND read_at IS NULL) as unread_count, ' .
			'TIMESTAMPDIFF(SECOND, s.created_at, COALESCE(s.first_response_at, UTC_TIMESTAMP())) as waiting_seconds ' .
			'FROM ' . $table_sessions . ' s ' .
			'LEFT JOIN ' . $wpdb->users . ' u ON s.user_id = u.ID ' .
			'LEFT JOIN ' . $wpdb->users . ' a ON s.agent_id = a.ID ' .
			'WHERE ' . $where_sql . ' ' .
			'ORDER BY ' . $order_by . ' ' .
			'LIMIT %d OFFSET %d';

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$sessions = $wpdb->get_results(
			$wpdb->prepare(
				$sql_select,
				...array_merge(
					$prepare_args,
					array( absint( $args['per_page'] ), absint( $offset ) )
				)
			)
		);
		// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared

		$sql_count = 'SELECT COUNT(*) FROM ' . $table_sessions . ' s LEFT JOIN ' . $wpdb->users . ' u ON s.user_id = u.ID LEFT JOIN ' . $wpdb->users . ' a ON s.agent_id = a.ID WHERE ' . $where_sql;

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		if ( ! empty( $prepare_args ) ) {
			$total = (int) $wpdb->get_var(
				$wpdb->prepare( $sql_count, ...$prepare_args )
			);
		} else {
			$total = (int) $wpdb->get_var( $sql_count );
		}
		// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared

		return array(
			'sessions' => $sessions,
			'total'    => $total,
		);
	}

	/**
	 * Get dashboard session statistics.
	 *
	 * @return array Statistics array.
	 */
	public static function get_session_stats() {
		global $wpdb;
		$table_sessions = $wpdb->prefix . 'chat_sessions';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$total_open = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . $table_sessions . " WHERE status = 'open'" );

		// "Today" in the site timezone, expressed as a UTC range (rows are stored in UTC).
		$day_start = new DateTime( 'today', wp_timezone() );
		$day_end   = new DateTime( 'tomorrow', wp_timezone() );
		$start_utc = $day_start->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );
		$end_utc   = $day_end->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$avg_first_response_seconds = $wpdb->get_var( $wpdb->prepare( 'SELECT AVG(TIMESTAMPDIFF(SECOND, created_at, first_response_at)) FROM ' . $table_sessions . ' WHERE first_response_at IS NOT NULL AND created_at >= %s AND created_at < %s', $start_utc, $end_utc ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$closed_today = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . $table_sessions . " WHERE status = 'closed' AND updated_at >= %s AND updated_at < %s", $start_utc, $end_utc ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$agent_performance = $wpdb->get_results( 'SELECT s.agent_id, u.display_name as agent_name, COUNT(*) as chats_handled FROM ' . $table_sessions . ' s JOIN ' . $wpdb->users . ' u ON s.agent_id = u.ID WHERE s.agent_id IS NOT NULL GROUP BY s.agent_id' );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared
		$ratings_rows = $wpdb->get_results( 'SELECT rating, COUNT(*) as cnt FROM ' . $table_sessions . ' WHERE rating IS NOT NULL GROUP BY rating' );

		$ratings = array(
			'thumbs_up'   => 0,
			'thumbs_down' => 0,
		);
		foreach ( $ratings_rows as $row ) {
			if ( 1 === (int) $row->rating ) {
				$ratings['thumbs_up'] = (int) $row->cnt;
			} elseif ( 0 === (int) $row->rating ) {
				$ratings['thumbs_down'] = (int) $row->cnt;
			}
		}

		return array(
			'total_open'                 => $total_open,
			'avg_first_response_seconds' => null !== $avg_first_response_seconds ? (float) $avg_first_response_seconds : null,
			'closed_today'               => $closed_today,
			'agent_performance'          => $agent_performance,
			'ratings'                    => $ratings,
		);
	}

	/**
	 * Assign an agent to a session.
	 *
	 * @param int $session_id The session ID.
	 * @param int $agent_id   The agent user ID.
	 * @return bool True on success, false on failure.
	 */
	public static function assign_agent( $session_id, $agent_id ) {
		global $wpdb;

		$agent_id = absint( $agent_id );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->update(
			$wpdb->prefix . 'chat_sessions',
			array(
				'agent_id'   => $agent_id ? $agent_id : null,
				'updated_at' => woochat_now(),
			),
			array( 'id' => absint( $session_id ) ),
			array( $agent_id ? '%d' : '%s', '%s' ),
			array( '%d' )
		);

		return false !== $result;
	}

	/**
	 * Insert a quick reply.
	 *
	 * @param string $title      Title.
	 * @param string $content    Content.
	 * @param int    $created_by User ID.
	 * @return int|false
	 */
	public static function insert_quick_reply( $title, $content, $created_by ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$result = $wpdb->insert(
			$wpdb->prefix . 'chat_quick_replies',
			array(
				'title'      => sanitize_text_field( $title ),
				'content'    => sanitize_textarea_field( $content ),
				'created_by' => absint( $created_by ),
				'created_at' => woochat_now(),
			),
			array( '%s', '%s', '%d', '%s' )
		);

		return $result ? $wpdb->insert_id : false;
	}

	/**
	 * Get all quick replies.
	 *
	 * @return array Array of quick reply objects.
	 */
	public static function get_quick_replies() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $wpdb->get_results( "SELECT id, title, content, created_by, created_at FROM {$wpdb->prefix}chat_quick_replies ORDER BY title ASC" );
	}

	/**
	 * Get order suggestion for a session based on customer messages.
	 *
	 * @param int $session_id The session ID.
	 * @return array|null Order suggestion array or null.
	 */
	public static function get_order_suggestion( $session_id ) {
		if ( ! woochat_is_woocommerce_active() ) {
			return null;
		}

		$session = self::get_session_by_id( $session_id );
		if ( ! $session ) {
			return null;
		}

		// Only known customers: a logged-in user or a guest who gave an e-mail.
		if ( ! $session->user_id && empty( $session->guest_email ) ) {
			return null;
		}

		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$messages = $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT content FROM {$wpdb->prefix}chat_messages WHERE session_id = %d AND sender_type = 'customer' AND type = 'text' ORDER BY id DESC LIMIT 20",
				absint( $session_id )
			)
		);

		$order_ids = array();
		foreach ( $messages as $message ) {
			// Normalise Arabic-Indic and Persian digits to Western so "طلب ٣٤" matches.
			$text = strtr(
				(string) $message->content,
				array(
					'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
					'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
				)
			);
			// English: "order 34", "order #34"; Arabic: "طلب 34", "طلب رقم 34", "الطلب رقم 34", "أوردر 34"; bare "#34".
			if ( preg_match_all( '/(?:order|طلب|الطلب|اوردر|أوردر|الاوردر|الأوردر)\s*(?:رقم|no\.?|number)?\s*#?\s*(\d{1,10})/iu', $text, $m ) ) {
				foreach ( $m[1] as $id ) {
					$order_ids[] = (int) $id;
				}
			}
			if ( preg_match_all( '/#\s*(\d{1,10})/u', $text, $m ) ) {
				foreach ( $m[1] as $id ) {
					$order_ids[] = (int) $id;
				}
			}
		}

		$order_ids = array_values( array_unique( array_filter( $order_ids ) ) );

		foreach ( $order_ids as $order_id ) {
			$order = wc_get_order( $order_id );
			if ( ! $order || ! self::order_belongs_to_session( $order, $session ) ) {
				continue;
			}
			return self::order_summary( $order );
		}

		return null;
	}

	/**
	 * Whether a WooCommerce order belongs to the session's customer.
	 *
	 * @param WC_Order $order   Order.
	 * @param object   $session Session row.
	 * @return bool
	 */
	public static function order_belongs_to_session( $order, $session ) {
		if ( ! $order || ! $session ) {
			return false;
		}
		if ( $session->user_id && (int) $order->get_customer_id() === (int) $session->user_id ) {
			return true;
		}
		if ( ! $session->user_id && ! empty( $session->guest_email ) ) {
			return strtolower( (string) $order->get_billing_email() ) === strtolower( (string) $session->guest_email );
		}
		return false;
	}

	/**
	 * Facts about an order that may be shown in a chat card (no invented data).
	 *
	 * @param WC_Order $order Order.
	 * @return array
	 */
	public static function order_summary( $order ) {
		$items   = $order->get_items();
		$names   = array();
		foreach ( $items as $item ) {
			$names[] = $item->get_name() . ( $item->get_quantity() > 1 ? ' ×' . (int) $item->get_quantity() : '' );
		}
		$created = $order->get_date_created();

		return array(
			'order_id'        => (int) $order->get_id(),
			'order_number'    => '#' . $order->get_order_number(),
			'order_date'      => $created ? wc_format_datetime( $created ) : '',
			'product_summary' => implode( '، ', array_slice( $names, 0, 3 ) ) . ( count( $names ) > 3 ? ' …' : '' ),
			// wc_price() returns markup with a `&nbsp;` entity between amount and symbol; the card holds plain text.
			'total'           => html_entity_decode( wp_strip_all_tags( $order->get_formatted_order_total() ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
			'status'          => $order->get_status(),
			'status_label'    => wc_get_order_status_name( $order->get_status() ),
			'confidence'      => 'high',
		);
	}

	/**
	 * Get all users with the agent capability for assignment.
	 *
	 * @return array Array of agent objects with id, display_name, and avatar.
	 */
	public static function get_agents_for_assign() {
		$users = get_users(
			array(
				'capability' => woochat_agent_capability(),
				'orderby'    => 'display_name',
				'order'      => 'ASC',
			)
		);

		$agents = array();
		foreach ( $users as $user ) {
			$agents[] = array(
				'id'           => (int) $user->ID,
				'display_name' => $user->display_name,
				'avatar'       => get_avatar_url( $user->ID ),
			);
		}

		return $agents;
	}

	/**
	 * Get unread message count for a specific session from a specific sender type.
	 *
	 * @param int    $session_id  The session ID.
	 * @param string $sender_type The sender type whose messages to count.
	 * @return int Unread message count.
	 */
	public static function get_unread_for_session( $session_id, $sender_type ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'SELECT COUNT(*) FROM ' . $wpdb->prefix . "chat_messages WHERE session_id = %d AND sender_type = %s AND read_at IS NULL AND type != 'internal_note'",
				absint( $session_id ),
				$sender_type
			)
		);
	}
}
