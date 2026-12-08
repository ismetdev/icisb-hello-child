<?php
/**
 * Front-end assets.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

// The theme has its own base styles. Switch off the parent's reset.css and theme.css.
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );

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
 * Enqueue a theme stylesheet from assets/css.
 *
 * @param string   $name File name without extension.
 * @param string[] $deps Handles it depends on.
 */
function icisb_child_enqueue_style( $name, $deps = array() ) {
	$path = '/assets/css/' . $name . '.css';

	wp_enqueue_style( 'icisb-child-' . $name, ICISB_CHILD_URI . $path, $deps, icisb_child_asset_version( $path ) );
}

/**
 * Enqueue a deferred theme script from assets/js.
 *
 * @param string $name File name without extension.
 */
function icisb_child_enqueue_script( $name ) {
	$path = '/assets/js/' . $name . '.js';

	wp_enqueue_script(
		'icisb-child-' . $name,
		ICISB_CHILD_URI . $path,
		array(),
		icisb_child_asset_version( $path ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}

/**
 * Enqueue the sitewide styles. Tokens load everywhere so Elementor pages can use them.
 */
function icisb_child_enqueue_assets() {
	icisb_child_enqueue_style( 'tokens' );
	icisb_child_enqueue_style( 'base', array( 'icisb-child-tokens' ) );
	icisb_child_enqueue_style( 'components', array( 'icisb-child-base' ) );
	icisb_child_enqueue_style( 'header', array( 'icisb-child-components' ) );
	icisb_child_enqueue_style( 'footer', array( 'icisb-child-components' ) );

	if ( is_page_template( 'page-templates/home.php' ) ) {
		icisb_child_enqueue_style( 'home', array( 'icisb-child-components' ) );
		icisb_child_enqueue_script( 'filters' );
		icisb_child_enqueue_script( 'forms' );
	} else {
		icisb_child_enqueue_style( 'pages', array( 'icisb-child-components' ) );
	}

	if ( is_page_template( 'page-templates/programmes.php' ) ) {
		icisb_child_enqueue_script( 'filters' );
	}

	if ( is_page_template( 'page-templates/register.php' ) ) {
		icisb_child_enqueue_script( 'forms' );
	}

	icisb_child_enqueue_script( 'header' );
	icisb_child_enqueue_style( 'motion', array( 'icisb-child-components' ) );
	icisb_child_enqueue_script( 'motion' );
}
add_action( 'wp_enqueue_scripts', 'icisb_child_enqueue_assets' );
