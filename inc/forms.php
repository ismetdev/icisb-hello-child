<?php
/**
 * Form markup helpers. Processing belongs to the plugin.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field label HTML. The consent label gets a Privacy Policy link.
 *
 * @param array $field Schema field.
 * @return string Escaped HTML.
 */
function icisb_child_field_label( array $field ) {
	$label = esc_html( $field['label'] );

	if ( 'consent' === $field['name'] ) {
		$url  = icisb_child_site_details()['privacy_policy_url'];
		$text = esc_html__( 'Privacy Policy', 'icisb-child' );
		$link = '<a href="' . esc_url( $url ? $url : home_url( '/privacy-policy/' ) ) . '">' . $text . '</a>';

		$label = false !== strpos( $label, $text ) ? str_replace( $text, $link, $label ) : $label . ' ' . $link;
	}

	if ( $field['required'] ) {
		$label .= ' <span class="icisb-field__required" aria-hidden="true">*</span>';
	}

	return $label;
}
