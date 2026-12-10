<?php
/**
 * Site options stored by the theme (option icisb_child_options).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values of the site options.
 *
 * @return array
 */
function icisb_child_option_defaults() {
	return array(
		'people_noindex' => 1,
	);
}

/**
 * One site option.
 *
 * @param string $key Option key.
 * @return mixed
 */
function icisb_child_option( $key ) {
	$defaults = icisb_child_option_defaults();
	$saved    = get_option( 'icisb_child_options', array() );
	$saved    = is_array( $saved ) ? $saved : array();
	$all      = array_merge( $defaults, $saved );

	return isset( $all[ $key ] ) ? $all[ $key ] : null;
}

/**
 * Ask search engines not to index the People page, unless the setting is off.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function icisb_child_people_robots( $robots ) {
	if ( is_page_template( 'page-templates/people.php' ) && icisb_child_option( 'people_noindex' ) ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'icisb_child_people_robots' );

/**
 * Same for Yoast SEO, which prints its own robots tag.
 *
 * @param string $robots Yoast robots value.
 * @return string
 */
function icisb_child_people_yoast_robots( $robots ) {
	if ( is_page_template( 'page-templates/people.php' ) && icisb_child_option( 'people_noindex' ) ) {
		return 'noindex, follow';
	}

	return $robots;
}
add_filter( 'wpseo_robots', 'icisb_child_people_yoast_robots' );
