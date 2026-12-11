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

/**
 * Empty state for the programme list. The plugin prints nothing when there are no
 * programmes and no filter is chosen. A visitor gets a short message and a button.
 * A list marked featured (the homepage band) is hidden by the stylesheet instead.
 *
 * @param string $output Shortcode output.
 * @param string $tag    Shortcode name.
 * @param array  $attr   Shortcode attributes.
 * @return string HTML.
 */
function icisb_child_programmes_empty( $output, $tag, $attr ) {
	if ( 'icisb_programmes' !== $tag || '' !== trim( (string) $output ) ) {
		return $output;
	}

	$featured = is_array( $attr ) && ! empty( $attr['featured'] );

	return sprintf(
		'<div class="icisb-empty icisb-empty--programmes%1$s"><p>%2$s</p><p><a class="icisb-btn icisb-btn--gold" href="%3$s">%4$s</a></p></div>',
		$featured ? ' icisb-empty--featured' : '',
		esc_html__( 'New programmes are being scheduled. Contact us to hear when the next sessions open.', 'icisb-child' ),
		esc_url( home_url( '/contact/' ) ),
		esc_html__( 'Contact Us', 'icisb-child' )
	);
}
add_filter( 'do_shortcode_tag', 'icisb_child_programmes_empty', 10, 3 );
