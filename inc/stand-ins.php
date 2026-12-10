<?php
/**
 * Stand-in shortcodes for when the icisb-core plugin is off.
 *
 * Elementor pages hold plugin shortcodes. Without the plugin, visitors would see the
 * raw text. These stand-ins print nothing, except the forms, which show a mail link.
 * A stand-in is added only when no plugin shortcode with that name exists.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register empty stand-ins for plugin shortcodes that are missing.
 */
function icisb_child_register_stand_ins() {
	$tags = array(
		'icisb_programmes',
		'icisb_news',
		'icisb_calendar',
		'icisb_form',
		'icisb_site_detail',
		'icisb_socials',
		'icisb_services',
	);

	foreach ( $tags as $tag ) {
		if ( ! shortcode_exists( $tag ) ) {
			add_shortcode( $tag, 'icisb_form' === $tag ? 'icisb_child_form_stand_in' : '__return_empty_string' );
		}
	}
}
add_action( 'init', 'icisb_child_register_stand_ins', 99 );

/**
 * Form stand-in: a short line with a mail link.
 *
 * @return string HTML.
 */
function icisb_child_form_stand_in() {
	// Fixed public address, because plugin settings are not available here.
	$email = antispambot( 'admin@iiumconsultants.com.my' );

	return '<p class="icisb-form-unavailable">' . esc_html__( 'This form is not available. Please email us:', 'icisb-child' )
		. ' <a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a></p>';
}
