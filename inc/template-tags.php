<?php
/**
 * Small output helpers.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print a decorative line icon.
 *
 * @param string $name search, menu, close or chevron.
 */
function icisb_child_icon( $name ) {
	$paths = array(
		'search'  => 'M11 4a7 7 0 1 0 0 14a7 7 0 1 0 0-14M20 20l-4-4',
		'menu'    => 'M4 7h16M4 12h16M4 17h16',
		'close'   => 'M6 6l12 12M18 6L6 18',
		'chevron' => 'M6 9l6 6 6-6',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return;
	}

	printf(
		'<svg class="icisb-icon icisb-icon--%1$s" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="%2$s"/></svg>',
		esc_attr( $name ),
		esc_attr( $paths[ $name ] )
	);
}
