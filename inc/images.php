<?php
/**
 * Photos shipped with the theme. Each one is logged in DOCS/IMAGES.md.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print a theme photo, or nothing while the file does not exist.
 *
 * @param string $name  File name in assets/images without ".webp".
 * @param string $css   CSS class.
 * @param bool   $first True for the banner: load early instead of lazily.
 */
function icisb_child_photo( $name, $css, $first = false ) {
	$path = '/assets/images/' . $name . '.webp';
	$size = file_exists( ICISB_CHILD_DIR . $path ) ? wp_getimagesize( ICISB_CHILD_DIR . $path ) : false;

	if ( ! $size ) {
		return;
	}

	printf(
		'<img class="%1$s" src="%2$s" width="%3$d" height="%4$d" alt="" %5$s>',
		esc_attr( $css ),
		esc_url( ICISB_CHILD_URI . $path ),
		(int) $size[0],
		(int) $size[1],
		$first ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}
