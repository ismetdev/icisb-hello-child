<?php
/**
 * Calendar helpers.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * First day of the month named in the address, else of the current month.
 *
 * @return DateTimeImmutable
 */
function icisb_child_calendar_month() {
	// Public, read-only navigation. No nonce, so pages stay cacheable.
	$value = isset( $_GET['month'] ) && is_string( $_GET['month'] ) ? sanitize_text_field( wp_unslash( $_GET['month'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! preg_match( '/^20\d{2}-(0[1-9]|1[0-2])$/', $value ) ) {
		$value = wp_date( 'Y-m' );
	}

	return new DateTimeImmutable( $value . '-01', wp_timezone() );
}

/**
 * Events of one month grouped by day. A multi-day event appears on each day.
 *
 * @param array             $events Event items.
 * @param DateTimeImmutable $month  First day of the month.
 * @return array Day number => list of events.
 */
function icisb_child_events_by_day( array $events, DateTimeImmutable $month ) {
	$days = array();
	$last = (int) $month->format( 't' );

	for ( $day = 1; $day <= $last; $day++ ) {
		$date = $month->format( 'Y-m-' ) . sprintf( '%02d', $day );

		foreach ( $events as $event ) {
			if ( $event['start'] <= $date && max( $event['end'], $event['start'] ) >= $date ) {
				$days[ $day ][] = $event;
			}
		}
	}

	return $days;
}
