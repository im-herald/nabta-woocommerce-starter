<?php
/**
 * Helper functions.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a plugin setting using dot notation.
 *
 * @param string $key          Dot-notation setting key (e.g. 'widget.brand_color').
 * @param mixed  $default_value Default value if key not found.
 * @return mixed The setting value or default.
 */
function woochat_get_setting( $key, $default_value = null ) {
	static $cached_settings = null;

	if ( null === $cached_settings ) {
		$cached_settings = get_option( 'woochat_settings', array() );
		if ( ! is_array( $cached_settings ) ) {
			$cached_settings = array();
		}
	}

	$segments = explode( '.', $key );
	$value    = $cached_settings;

	foreach ( $segments as $segment ) {
		if ( ! is_array( $value ) || ! array_key_exists( $segment, $value ) ) {
			return $default_value;
		}
		$value = $value[ $segment ];
	}

	return $value;
}

/**
 * Check if WooCommerce is active.
 *
 * @return bool True if WooCommerce is active.
 */
function woochat_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Check if the widget should render right-to-left.
 *
 * Honours the `widget.force_rtl` setting (auto | rtl | ltr) and falls back to
 * the site direction. Filterable so a theme or site plugin can decide.
 *
 * @return bool True if RTL.
 */
function woochat_is_rtl() {
	$force = woochat_get_setting( 'widget.force_rtl', 'auto' );

	if ( 'rtl' === $force ) {
		$rtl = true;
	} elseif ( 'ltr' === $force ) {
		$rtl = false;
	} else {
		$rtl = is_rtl();
	}

	/**
	 * Filter whether the WooCHAT widget renders right-to-left.
	 *
	 * @param bool $rtl Current decision.
	 */
	return (bool) apply_filters( 'woochat_is_rtl', $rtl );
}

/**
 * The capability that identifies an agent.
 *
 * @return string Capability name.
 */
function woochat_agent_capability() {
	/**
	 * Filter the capability required to act as a WooCHAT agent.
	 *
	 * @param string $cap Capability name. Default 'manage_woocommerce'.
	 */
	return (string) apply_filters( 'woochat_agent_capability', 'manage_woocommerce' );
}

/**
 * Whether the current user is an agent.
 *
 * @return bool
 */
function woochat_current_user_is_agent() {
	return is_user_logged_in() && current_user_can( woochat_agent_capability() );
}

/**
 * Current time in UTC, MySQL format. All plugin tables store UTC.
 *
 * @return string
 */
function woochat_now() {
	return current_time( 'mysql', true );
}

/**
 * Convert a stored UTC MySQL datetime to an ISO-8601 string with offset.
 *
 * @param string|null $mysql_utc Stored datetime.
 * @return string|null ISO-8601 (e.g. 2026-11-03T18:00:00+00:00) or null.
 */
function woochat_to_iso( $mysql_utc ) {
	if ( empty( $mysql_utc ) || '0000-00-00 00:00:00' === $mysql_utc ) {
		return null;
	}
	$ts = strtotime( $mysql_utc . ' UTC' );
	if ( false === $ts ) {
		return null;
	}
	return gmdate( 'c', $ts );
}

/**
 * Check the plugin license.
 *
 * @return array The license status.
 */
function woochat_check_license() {
	return WooCHAT_License::check_license();
}

/**
 * Generate a 64-character hex session token from a CSPRNG.
 *
 * @return string 64-character hex string.
 */
function woochat_generate_token() {
	try {
		return bin2hex( random_bytes( 32 ) );
	} catch ( Exception $e ) {
		return wp_hash( wp_rand() . microtime( true ), 'woochat_session' ) . wp_hash( wp_rand() . wp_rand(), 'woochat_session' );
	}
}

/**
 * Guest cookie name.
 *
 * @return string
 */
function woochat_cookie_name() {
	return 'woochat_guest_token';
}

/**
 * Read the guest token from the cookie.
 *
 * @return string Token or empty string.
 */
function woochat_get_cookie_token() {
	$name = woochat_cookie_name();
	if ( ! isset( $_COOKIE[ $name ] ) ) {
		return '';
	}
	$token = sanitize_text_field( wp_unslash( $_COOKIE[ $name ] ) );
	return preg_match( '/^[a-f0-9]{64}$/', $token ) ? $token : '';
}

/**
 * Set the guest token cookie (httpOnly, SameSite=Lax, 30 days).
 *
 * @param string $token Token.
 */
function woochat_set_guest_cookie( $token ) {
	if ( headers_sent() ) {
		return;
	}
	/**
	 * Filter the guest cookie lifetime in days.
	 *
	 * @param int $days Default 30.
	 */
	$days = (int) apply_filters( 'woochat_cookie_expiry_days', 30 );
	setcookie(
		woochat_cookie_name(),
		$token,
		array(
			'expires'  => time() + ( max( 1, $days ) * DAY_IN_SECONDS ),
			'path'     => ! empty( COOKIEPATH ) ? COOKIEPATH : '/',
			'domain'   => COOKIE_DOMAIN,
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
	$_COOKIE[ woochat_cookie_name() ] = $token;
}

/**
 * Clear the guest token cookie.
 */
function woochat_clear_guest_cookie() {
	unset( $_COOKIE[ woochat_cookie_name() ] );
	if ( headers_sent() ) {
		return;
	}
	setcookie(
		woochat_cookie_name(),
		'',
		array(
			'expires'  => time() - YEAR_IN_SECONDS,
			'path'     => ! empty( COOKIEPATH ) ? COOKIEPATH : '/',
			'domain'   => COOKIE_DOMAIN,
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
}

/**
 * A short, non-reversible key for the requesting IP (rate limiting only).
 *
 * @return string
 */
function woochat_client_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0';
	return substr( wp_hash( $ip, 'woochat_ip' ), 0, 16 );
}

/**
 * Verify a REST API nonce.
 *
 * @param string $nonce The nonce value to verify.
 * @return bool True if the nonce is valid, false otherwise.
 */
function woochat_verify_nonce( $nonce ) {
	return (bool) wp_verify_nonce( $nonce, 'wp_rest' );
}

/**
 * Parse pagination parameters from a REST request.
 *
 * @param WP_REST_Request $request The REST request object.
 * @return array Associative array with 'page' and 'per_page' keys.
 */
function woochat_parse_pagination( $request ) {
	$page     = absint( $request->get_param( 'page' ) );
	$per_page = absint( $request->get_param( 'per_page' ) );

	if ( $page < 1 ) {
		$page = 1;
	}

	if ( $per_page < 1 ) {
		$per_page = 20;
	}

	if ( $per_page > 100 ) {
		$per_page = 100;
	}

	return array(
		'page'     => $page,
		'per_page' => $per_page,
	);
}

/**
 * Shape a message row for REST output. Content is returned as stored
 * (already sanitised on input); clients escape by construction.
 *
 * @param object $msg          Message row.
 * @param string $sender_name  Resolved sender name.
 * @return array
 */
function woochat_format_message( $msg, $sender_name = '' ) {
	$metadata = null;
	if ( ! empty( $msg->metadata ) ) {
		$decoded = json_decode( $msg->metadata, true );
		if ( is_array( $decoded ) ) {
			$metadata = $decoded;
		}
	}

	return array(
		'id'          => (int) $msg->id,
		'session_id'  => (int) $msg->session_id,
		'sender_type' => $msg->sender_type,
		'sender_id'   => $msg->sender_id ? (int) $msg->sender_id : null,
		'sender_name' => $sender_name,
		'type'        => $msg->type,
		'content'     => (string) $msg->content,
		'file_path'   => $msg->file_path ? esc_url_raw( $msg->file_path ) : null,
		'file_name'   => $msg->file_name ? (string) $msg->file_name : null,
		'file_size'   => $msg->file_size ? (int) $msg->file_size : null,
		'metadata'    => $metadata,
		'read_at'     => woochat_to_iso( $msg->read_at ),
		'created_at'  => woochat_to_iso( $msg->created_at ),
	);
}
