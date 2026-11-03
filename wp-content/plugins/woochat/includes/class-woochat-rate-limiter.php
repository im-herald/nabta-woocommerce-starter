<?php
/**
 * Rate limiter using WordPress transients.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rate limiter using WordPress transients.
 *
 * Fixed window per key (session id, or any string such as an IP hash).
 * The window expiry is stored inside the transient value so the limiter
 * also works with external object caches. Fail-open on storage errors.
 *
 * @package WooCHAT
 */
class WooCHAT_Rate_Limiter {

	/**
	 * Maximum requests per window.
	 *
	 * @var int
	 */
	private $limit;

	/**
	 * Window duration in seconds.
	 *
	 * @var int
	 */
	private $window;

	/**
	 * Constructor.
	 *
	 * @param int $limit  Maximum requests per window. Default 20.
	 * @param int $window Window duration in seconds. Default 60.
	 */
	public function __construct( $limit = 20, $window = 60 ) {
		$this->limit  = max( 1, absint( $limit ) );
		$this->window = max( 1, absint( $window ) );
	}

	/**
	 * Transient key for a limiter subject.
	 *
	 * @param int|string $subject Session ID or string key.
	 * @return string
	 */
	private function key( $subject ) {
		$subject = is_numeric( $subject ) ? (string) absint( $subject ) : sanitize_key( (string) $subject );
		return 'woochat_rate_limit_' . $subject;
	}

	/**
	 * Check (and count) a request for the given subject.
	 *
	 * @param int|string $subject Session ID or string key.
	 * @return bool True if allowed, false if blocked.
	 */
	public function check( $subject ) {
		$key     = $this->key( $subject );
		$now     = time();
		$current = get_transient( $key );

		if ( ! is_array( $current ) || empty( $current['expires'] ) || (int) $current['expires'] <= $now ) {
			set_transient(
				$key,
				array(
					'count'   => 1,
					'expires' => $now + $this->window,
				),
				$this->window
			);
			return true;
		}

		if ( (int) $current['count'] >= $this->limit ) {
			return false;
		}

		$current['count'] = (int) $current['count'] + 1;
		set_transient( $key, $current, max( 1, (int) $current['expires'] - $now ) );
		return true;
	}

	/**
	 * Seconds until the window for the subject resets.
	 *
	 * @param int|string $subject Session ID or string key.
	 * @return int Seconds until reset. 0 if not currently limited.
	 */
	public function get_remaining_seconds( $subject ) {
		$current = get_transient( $this->key( $subject ) );
		if ( ! is_array( $current ) || empty( $current['expires'] ) ) {
			return 0;
		}
		return max( 0, (int) $current['expires'] - time() );
	}
}
