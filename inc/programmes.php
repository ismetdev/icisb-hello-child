<?php
/**
 * Programme display helpers and filter input.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Delivery mode labels.
 *
 * @return array Slug => label.
 */
function icisb_child_mode_labels() {
	return array(
		'physical' => __( 'Physical', 'icisb-child' ),
		'online'   => __( 'Online', 'icisb-child' ),
		'in-house' => __( 'In-House', 'icisb-child' ),
	);
}

/**
 * Filters chosen in the address, ready for icisb_child_programmes().
 *
 * The address uses a prog_ prefix so it never clashes with WordPress query variables.
 *
 * @return array Only the filters that are set and valid: category, month, mode, type.
 */
function icisb_child_filter_request() {
	$filters = array();

	foreach ( array( 'category', 'month', 'mode', 'type' ) as $key ) {
		// Public, read-only filtering. No nonce, so pages stay cacheable.
		$value = isset( $_GET[ 'prog_' . $key ] ) && is_string( $_GET[ 'prog_' . $key ] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			? sanitize_title( wp_unslash( $_GET[ 'prog_' . $key ] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			: '';

		if ( '' === $value ) {
			continue;
		}

		if ( 'month' === $key && ! preg_match( '/^\d{4}-(0[1-9]|1[0-2])$/', $value ) ) {
			continue;
		}

		if ( 'mode' === $key && ! isset( icisb_child_mode_labels()[ $value ] ) ) {
			continue;
		}

		$filters[ $key ] = $value;
	}

	return $filters;
}

/**
 * The session a card describes.
 *
 * @param array  $item  Programme item.
 * @param string $month Filtered month as Y-m, or empty.
 * @return array|null The first session starting in that month, else the next session.
 */
function icisb_child_card_session( array $item, $month ) {
	if ( $month ) {
		foreach ( $item['sessions'] as $session ) {
			if ( 0 === strpos( $session['start'], $month ) ) {
				return $session;
			}
		}
	}

	return $item['next_session'];
}

/**
 * Dates of a session as text.
 *
 * @param array|null $session Session with start and end as Y-m-d.
 * @return string Empty when there is no start date.
 */
function icisb_child_session_dates( $session ) {
	if ( empty( $session['start'] ) ) {
		return '';
	}

	$start = mysql2date( 'j M Y', $session['start'] );

	if ( empty( $session['end'] ) || $session['end'] === $session['start'] ) {
		return $start;
	}

	/* translators: 1: start date, 2: end date. */
	return sprintf( __( '%1$s – %2$s', 'icisb-child' ), $start, mysql2date( 'j M Y', $session['end'] ) );
}
