<?php
/**
 * Team presence: the single source of truth for "is support online".
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Team presence.
 *
 * Combines the tri-state manual status (online | offline | schedule), the
 * business-hours schedule evaluated in the site timezone, and live agent
 * presence (heartbeat within 60 seconds, compared in UTC).
 *
 * @package WooCHAT
 */
class WooCHAT_Presence {

	/**
	 * Seconds after the last heartbeat an agent still counts as online.
	 */
	const PRESENCE_TTL = 60;

	/**
	 * Number of agents whose heartbeat was seen within the TTL.
	 *
	 * @return int
	 */
	public static function online_agent_count() {
		$count = 0;
		$now   = time();
		foreach ( WooCHAT_DB::get_agent_statuses() as $agent ) {
			if ( ! $agent->is_online || empty( $agent->last_seen_at ) ) {
				continue;
			}
			$seen = strtotime( $agent->last_seen_at . ' UTC' );
			if ( $seen && ( $now - $seen ) <= self::PRESENCE_TTL ) {
				++$count;
			}
		}
		return $count;
	}

	/**
	 * Normalised manual status.
	 *
	 * Legacy integer values (1/0) map to online/offline; null/'' to schedule.
	 *
	 * @return string online | offline | schedule
	 */
	public static function manual_status() {
		$raw = woochat_get_setting( 'availability.manual_status', 'schedule' );
		if ( 'online' === $raw || 'offline' === $raw || 'schedule' === $raw ) {
			return $raw;
		}
		if ( null === $raw || '' === $raw ) {
			return 'schedule';
		}
		return (int) $raw ? 'online' : 'offline';
	}

	/**
	 * Whether the given (default: current) site-local time falls inside that
	 * day's business hours.
	 *
	 * The settings array is keyed by the English weekday name in lower case
	 * (`saturday` … `friday`). The key is taken from DateTime::format(), which
	 * is never localised, instead of wp_date( 'l' ), which returns the
	 * translated day name under a non-English site locale and matched nothing.
	 *
	 * @param DateTimeInterface|null $at Moment to evaluate (any timezone; converted to the site timezone). Null = now.
	 * @return bool
	 */
	public static function within_business_hours( $at = null ) {
		$hours = woochat_get_setting( 'availability.business_hours', array() );
		if ( ! is_array( $hours ) ) {
			return false;
		}

		$tz = wp_timezone();
		if ( $at instanceof DateTimeInterface ) {
			$local = ( new DateTimeImmutable( '@' . $at->getTimestamp() ) )->setTimezone( $tz );
		} else {
			$local = new DateTimeImmutable( 'now', $tz );
		}
		$today = strtolower( $local->format( 'l' ) );
		$now   = $local->format( 'H:i' );

		if ( empty( $hours[ $today ] ) || ! is_array( $hours[ $today ] ) || empty( $hours[ $today ]['enabled'] ) ) {
			return false;
		}
		$open  = isset( $hours[ $today ]['open'] ) ? (string) $hours[ $today ]['open'] : '00:00';
		$close = isset( $hours[ $today ]['close'] ) ? (string) $hours[ $today ]['close'] : '00:00';

		if ( $close < $open ) {
			// Overnight range (e.g. 20:00 - 02:00).
			return $now >= $open || $now <= $close;
		}
		return $now >= $open && $now <= $close;
	}

	/**
	 * Full status payload.
	 *
	 * @return array{team_online:bool,online_agents:int,status_source:string,business_hours_active:bool}
	 */
	public static function status() {
		$agents = self::online_agent_count();
		$manual = self::manual_status();
		$hours  = self::within_business_hours();

		if ( 'online' === $manual ) {
			$online = true;
			$source = 'manual';
		} elseif ( 'offline' === $manual ) {
			$online = false;
			$source = 'manual';
		} else {
			$online = $hours || $agents > 0;
			$source = 'schedule';
		}

		/**
		 * Filter the computed team status.
		 *
		 * @param array $status Status payload.
		 */
		return apply_filters(
			'woochat_team_status',
			array(
				'team_online'           => (bool) $online,
				'online_agents'         => $agents,
				'status_source'         => $source,
				'business_hours_active' => $hours,
			)
		);
	}

	/**
	 * Shortcut.
	 *
	 * @return bool
	 */
	public static function team_online() {
		$s = self::status();
		return (bool) $s['team_online'];
	}

	/**
	 * Greeting shown while online.
	 *
	 * @return string
	 */
	public static function greeting() {
		$text = woochat_get_setting( 'widget.online_greeting', '' );
		return '' !== trim( (string) $text ) ? (string) $text : __( 'Ask us anything, we are here to help.', 'woochat' );
	}

	/**
	 * Message shown while offline.
	 *
	 * @return string
	 */
	public static function offline_message() {
		$text = woochat_get_setting( 'widget.offline_message', '' );
		return '' !== trim( (string) $text ) ? (string) $text : __( 'We are offline right now. Leave a message and we will reply soon.', 'woochat' );
	}
}
