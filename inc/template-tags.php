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
 * @param string $name Key of the path list below.
 */
function icisb_child_icon( $name ) {
	$paths = array(
		'search'   => 'M11 4a7 7 0 1 0 0 14a7 7 0 1 0 0-14M20 20l-4-4',
		'menu'     => 'M4 7h16M4 12h16M4 17h16',
		'close'    => 'M6 6l12 12M18 6L6 18',
		'chevron'  => 'M6 9l6 6 6-6',
		'calendar' => 'M4 6h16v15H4zM4 10h16M8 3v5M16 3v5',
		'clock'    => 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18M12 7v5l3 2',
		'monitor'  => 'M3 5h18v11H3zM9 20h6M12 16v4',
		'pin'      => 'M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21M12 7a2.5 2.5 0 1 0 0 5a2.5 2.5 0 1 0 0-5',
		'building' => 'M5 21V4h10v17M15 9h4v12M3 21h18M8 8h4M8 12h4M8 16h4',
		'link'     => 'M9 15l6-6M11 7l2-2a4 4 0 0 1 6 6l-2 2M13 17l-2 2a4 4 0 0 1-6-6l2-2',
		'target'   => 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18M12 8a4 4 0 1 0 0 8a4 4 0 1 0 0-8',
		'award'    => 'M12 3a6 6 0 1 0 0 12a6 6 0 1 0 0-12M8.5 14L7 21l5-3 5 3-1.5-7',
		'users'    => 'M9 5a3.5 3.5 0 1 0 0 7a3.5 3.5 0 1 0 0-7M3 20a6 6 0 0 1 12 0M16 5a3.5 3.5 0 0 1 0 7M18 14.5a6 6 0 0 1 3 5.5',
		'cap'      => 'M2 9l10-5 10 5-10 5zM6 11v5c3 3 9 3 12 0v-5M22 9v6',
		'bulb'     => 'M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5.9 1.2.9 2.1h5.2c0-.9.3-1.6.9-2.1A6 6 0 0 0 12 3',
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

/**
 * Print a decorative social platform icon.
 *
 * @param string $name facebook, instagram, linkedin, x, youtube or tiktok.
 */
function icisb_child_social_icon( $name ) {
	$paths = array(
		'facebook'  => 'M14 9V7c0-.7.3-1 1.1-1H17V3h-2.6C11.6 3 10 4.6 10 7v2H8v3h2v9h4v-9h2.7l.3-3z',
		'instagram' => 'M8 3h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3zm4 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm0 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm4.5-3.5a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z',
		'linkedin'  => 'M5 9h3v10H5zM6.5 4a1.8 1.8 0 1 1 0 3.6 1.8 1.8 0 0 1 0-3.6zM10 9h2.9v1.4c.5-.9 1.6-1.6 3.1-1.6 3 0 3.6 2 3.6 4.6V19h-3v-5c0-1.2 0-2.7-1.7-2.7S13 12.6 13 13.9V19h-3z',
		'x'         => 'M18.2 2.25h3.3l-7.2 8.26 8.5 11.24h-6.6l-5.2-6.8-5.95 6.8H1.7l7.7-8.84L1.25 2.25H8.1l4.7 6.2zm-1.15 17.5h1.83L7.05 4.15H5.08z',
		'youtube'   => 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3z',
		'tiktok'    => 'M16.5 3c.3 2.3 1.8 3.9 4 4.1v3c-1.5 0-2.9-.5-4-1.3v6.4a5.7 5.7 0 1 1-4.8-5.6v3.1a2.7 2.7 0 1 0 1.8 2.5V3z',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return;
	}

	printf(
		'<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="%s"/></svg>',
		esc_attr( $paths[ $name ] )
	);
}
