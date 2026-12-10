<?php
/**
 * Consultancy and corporate training: data helpers.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fields the templates print in a fixed place. Anything else is printed in the
 * standard "More details" block, so a field added later through the plugin
 * registry shows up without a theme change.
 *
 * @return string[]
 */
function icisb_child_service_known_fields() {
	return array( 'summary', 'hero_image', 'overview', 'benefits', 'audience', 'deliverables', 'faq', 'related', 'price_amount', 'price_unit', 'price_quote', 'cta_text', 'cta_url', 'format', 'duration', 'extra_content' );
}

/**
 * Shape one service item from the plugin.
 *
 * @param array $item Item from icisb_get_service().
 * @return array
 */
function icisb_child_shape_service( array $item ) {
	$item = icisb_child_shape(
		$item,
		array(
			'id'            => 0,
			'type'          => 'consultancy',
			'title'         => '',
			'url'           => '',
			'summary'       => '',
			'hero_image_id' => 0,
			'overview'      => '',
			'benefits'      => array(),
			'audience'      => '',
			'deliverables'  => array(),
			'faq'           => array(),
			'related'       => array(),
			'price'         => array(),
			'cta'           => array(),
			'extra_content' => '',
			'format'        => array(),
			'duration'      => '',
			'custom'        => array(),
			'is_sample'     => false,
		)
	);

	$item['price'] = icisb_child_shape(
		$item['price'],
		array(
			'mode'     => 'none',
			'amount'   => null,
			'currency' => 'MYR',
			'unit'     => '',
		)
	);
	$item['cta']   = icisb_child_shape(
		$item['cta'],
		array(
			'text' => '',
			'url'  => '',
		)
	);

	return $item;
}

/**
 * One service, or null.
 *
 * @param int $id Post ID.
 * @return array|null
 */
function icisb_child_service( $id ) {
	$item = icisb_child_call( 'icisb_get_service', array( (int) $id ) );

	return is_array( $item ) ? icisb_child_shape_service( $item ) : null;
}

/**
 * Services of one type.
 *
 * @param array $args type, per_page, paged, ids.
 * @return array
 */
function icisb_child_services( array $args = array() ) {
	return icisb_child_shape_list( icisb_child_call( 'icisb_get_services', array( $args ) ), 'icisb_child_shape_service' );
}

/**
 * The field registry of one type.
 *
 * @param string $type consultancy or corporate.
 * @return array Field name => definition.
 */
function icisb_child_service_fields( $type ) {
	$fields = icisb_child_call( 'icisb_get_service_fields', array( (string) $type ) );

	return is_array( $fields ) ? $fields : array();
}

/**
 * Price as text: "RM 1,200 per pax", the quotation line, or empty.
 *
 * @param array $price Price part of a service item.
 * @return string
 */
function icisb_child_service_price( array $price ) {
	if ( 'quote' === $price['mode'] ) {
		return __( 'Contact us for quotation', 'icisb-child' );
	}

	if ( 'amount' === $price['mode'] && null !== $price['amount'] ) {
		return trim( icisb_child_fee( $price + array( 'note' => '' ) ) . ' ' . $price['unit'] );
	}

	return '';
}

/**
 * Print the value of a field added through the registry.
 *
 * @param array $field Registry definition.
 * @param mixed $value Value from the item's custom list.
 * @return string Escaped HTML, empty when there is nothing to show.
 */
function icisb_child_service_custom_value( array $field, $value ) {
	$type = $field['type'];

	if ( 'richtext' === $type ) {
		return '' === trim( (string) $value ) ? '' : wp_kses_post( wpautop( $value ) );
	}

	if ( 'checkbox' === $type ) {
		return $value ? esc_html__( 'Yes', 'icisb-child' ) : '';
	}

	if ( 'url' === $type ) {
		return $value ? '<a href="' . esc_url( $value ) . '">' . esc_html( $value ) . '</a>' : '';
	}

	if ( 'image' === $type ) {
		return $value && icisb_child_image_is_approved( $value ) ? wp_get_attachment_image( (int) $value, 'medium_large' ) : '';
	}

	if ( 'select' === $type || 'multiselect' === $type ) {
		$labels = array();

		foreach ( (array) $value as $key ) {
			$labels[] = isset( $field['options'][ $key ] ) ? $field['options'][ $key ] : $key;
		}

		return esc_html( implode( ', ', array_filter( $labels, 'is_scalar' ) ) );
	}

	if ( 'repeater' === $type ) {
		$out = '';

		foreach ( (array) $value as $row ) {
			$line = implode( ': ', array_filter( array_map( 'strval', array_filter( (array) $row, 'is_scalar' ) ), 'strlen' ) );

			if ( '' !== $line ) {
				$out .= '<li>' . esc_html( $line ) . '</li>';
			}
		}

		return '' === $out ? '' : '<ul>' . $out . '</ul>';
	}

	if ( 'post_picker' === $type ) {
		return '';
	}

	return '' === trim( (string) $value ) ? '' : esc_html( (string) $value );
}
