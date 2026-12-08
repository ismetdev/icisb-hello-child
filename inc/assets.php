<?php
/**
 * Front-end assets.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache-busting version for a theme file.
 *
 * @param string $path Path inside the theme, starting with a slash.
 * @return string File modification time, or the theme version.
 */
function icisb_child_asset_version( $path ) {
	$file = ICISB_CHILD_DIR . $path;

	return file_exists( $file ) ? (string) filemtime( $file ) : ICISB_CHILD_VERSION;
}

/**
 * Enqueue front-end styles. Tokens load sitewide so Elementor pages can use them.
 */
function icisb_child_enqueue_assets() {
	wp_enqueue_style(
		'icisb-child-tokens',
		ICISB_CHILD_URI . '/assets/css/tokens.css',
		array(),
		icisb_child_asset_version( '/assets/css/tokens.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'icisb_child_enqueue_assets' );
