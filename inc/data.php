<?php
/**
 * Plugin data access. The only file that calls icisb-core functions.
 *
 * Every wrapper returns the contract shape, with empty defaults when the plugin
 * is off, a function is missing or a value has the wrong type. Values are plain
 * data: escape them on output.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether icisb-core is active with a usable API version.
 *
 * @return bool
 */
function icisb_child_has_plugin() {
	return defined( 'ICISB_CORE_API_VERSION' ) && ICISB_CORE_API_VERSION >= 1;
}

/**
 * Call a contract function if it is available.
 *
 * @param string $name Plugin function name.
 * @param array  $args Arguments.
 * @return mixed The result, or null when the function is not available.
 */
function icisb_child_call( $name, array $args = array() ) {
	if ( ! icisb_child_has_plugin() || ! function_exists( $name ) ) {
		return null;
	}

	return call_user_func_array( $name, $args );
}

/**
 * Fill missing keys of an array from its defaults.
 *
 * A value is replaced by the default when its type differs from an array default.
 *
 * @param mixed $value    Value from the plugin.
 * @param array $defaults Expected keys and their empty values.
 * @return array
 */
function icisb_child_shape( $value, array $defaults ) {
	$value = is_array( $value ) ? array_merge( $defaults, $value ) : $defaults;

	foreach ( $defaults as $key => $default ) {
		if ( is_array( $default ) && ! is_array( $value[ $key ] ) ) {
			$value[ $key ] = $default;
		}
	}

	return $value;
}

/**
 * Shape every array item of a list and drop anything else.
 *
 * @param mixed    $items  List from the plugin.
 * @param callable $shaper Function that shapes one item.
 * @return array
 */
function icisb_child_shape_list( $items, callable $shaper ) {
	if ( ! is_array( $items ) ) {
		return array();
	}

	return array_map( $shaper, array_values( array_filter( $items, 'is_array' ) ) );
}

/**
 * Company and contact details.
 *
 * @return array Contract keys. Company name and website are always filled.
 */
function icisb_child_site_details() {
	$defaults = array(
		'company_name'       => __( 'IIUM Consultancy and Innovation Sdn. Bhd.', 'icisb-child' ),
		'parent_name'        => '',
		'email_general'      => '',
		'email_training'     => '',
		'phone_mobile'       => '',
		'phone_office'       => '',
		'address'            => '',
		'office_hours'       => '',
		'website'            => home_url( '/' ),
		'map_url'            => '',
		'socials'            => array(),
		'privacy_policy_url' => '',
		'privacy_approved'   => false,
	);

	$details = icisb_child_shape( icisb_child_call( 'icisb_get_site_details' ), $defaults );

	foreach ( array( 'company_name', 'website' ) as $key ) {
		if ( ! $details[ $key ] ) {
			$details[ $key ] = $defaults[ $key ];
		}
	}

	return $details;
}

/**
 * Shape one programme item.
 *
 * @param array $item Item from the plugin.
 * @return array
 */
function icisb_child_shape_programme( array $item ) {
	$term = array(
		'slug' => '',
		'name' => '',
	);

	$item = icisb_child_shape(
		$item,
		array(
			'id'                => 0,
			'title'             => '',
			'url'               => '',
			'summary'           => '',
			'category'          => $term,
			'type'              => $term,
			'modes'             => array(),
			'hrd_claimable'     => false,
			'duration'          => '',
			'fee'               => array(),
			'sessions'          => array(),
			'next_session'      => null,
			'objectives'        => array(),
			'registration_open' => false,
			'register_url'      => '',
			'brochure_url'      => '',
			'image_id'          => 0,
			'is_sample'         => false,
		)
	);

	$session = array(
		'start' => '',
		'end'   => '',
		'venue' => '',
		'mode'  => '',
	);

	$item['category'] = icisb_child_shape( $item['category'], $term );
	$item['type']     = icisb_child_shape( $item['type'], $term );
	$item['fee']      = icisb_child_shape(
		$item['fee'],
		array(
			'amount'   => null,
			'currency' => 'MYR',
			'note'     => '',
		)
	);
	$item['sessions'] = icisb_child_shape_list(
		$item['sessions'],
		static function ( $row ) use ( $session ) {
			return icisb_child_shape( $row, $session );
		}
	);

	$item['next_session'] = is_array( $item['next_session'] ) ? icisb_child_shape( $item['next_session'], $session ) : null;

	return $item;
}

/**
 * Programmes matching the arguments.
 *
 * @param array $args See the contract: category, type, mode, month, featured and so on.
 * @return array Keys items, total, pages.
 */
function icisb_child_programmes( array $args = array() ) {
	$result = icisb_child_shape(
		icisb_child_call( 'icisb_get_programmes', array( $args ) ),
		array(
			'items' => array(),
			'total' => 0,
			'pages' => 0,
		)
	);

	$result['items'] = icisb_child_shape_list( $result['items'], 'icisb_child_shape_programme' );

	return $result;
}

/**
 * One programme.
 *
 * @param int $id Programme ID.
 * @return array|null
 */
function icisb_child_programme( $id ) {
	$item = icisb_child_call( 'icisb_get_programme', array( (int) $id ) );

	return is_array( $item ) ? icisb_child_shape_programme( $item ) : null;
}

/**
 * Options for the programme filters.
 *
 * @return array Keys categories, types, modes, months.
 */
function icisb_child_filter_options() {
	return icisb_child_shape(
		icisb_child_call( 'icisb_get_programme_filter_options' ),
		array(
			'categories' => array(),
			'types'      => array(),
			'modes'      => array(),
			'months'     => array(),
		)
	);
}

/**
 * Shape one event item.
 *
 * @param array $item Item from the plugin.
 * @return array
 */
function icisb_child_shape_event( array $item ) {
	return icisb_child_shape(
		$item,
		array(
			'post_id'      => 0,
			'title'        => '',
			'url'          => '',
			'start'        => '',
			'end'          => '',
			'time'         => '',
			'venue'        => '',
			'mode'         => '',
			'categories'   => array(),
			'is_sample'    => false,
			'register_url' => '',
		)
	);
}

/**
 * Events matching the arguments.
 *
 * @param array $args from, to, limit, category.
 * @return array List of event items.
 */
function icisb_child_events( array $args = array() ) {
	return icisb_child_shape_list( icisb_child_call( 'icisb_get_events', array( $args ) ), 'icisb_child_shape_event' );
}

/**
 * Event data of one post.
 *
 * @param int $post_id Post ID.
 * @return array|null Null when the post is not an event.
 */
function icisb_child_post_event( $post_id ) {
	$item = icisb_child_call( 'icisb_get_post_event', array( (int) $post_id ) );

	return is_array( $item ) ? icisb_child_shape_event( $item ) : null;
}

/**
 * Shape one partner item.
 *
 * @param array $item Item from the plugin.
 * @return array
 */
function icisb_child_shape_partner( array $item ) {
	$sector = array(
		'slug' => '',
		'name' => '',
	);

	$item = icisb_child_shape(
		$item,
		array(
			'id'        => 0,
			'name'      => '',
			'type'      => '',
			'sector'    => $sector,
			'url'       => '',
			'logo_id'   => 0,
			'is_sample' => false,
		)
	);

	$item['sector'] = icisb_child_shape( $item['sector'], $sector );

	return $item;
}

/**
 * Approved clients and partners.
 *
 * @param array $args type, sector.
 * @return array List of partner items.
 */
function icisb_child_partners( array $args = array() ) {
	return icisb_child_shape_list( icisb_child_call( 'icisb_get_partners', array( $args ) ), 'icisb_child_shape_partner' );
}

/**
 * Whether an image is approved for use.
 *
 * @param int $attachment_id Attachment ID.
 * @return bool
 */
function icisb_child_image_is_approved( $attachment_id ) {
	return true === icisb_child_call( 'icisb_image_is_approved', array( (int) $attachment_id ) );
}

/**
 * Fields of a form, in order.
 *
 * @param string $form register, corporate or general.
 * @return array Empty when the form cannot be shown.
 */
function icisb_child_form_schema( $form ) {
	return icisb_child_shape_list(
		icisb_child_call( 'icisb_get_form_schema', array( (string) $form ) ),
		static function ( $field ) {
			return icisb_child_shape(
				$field,
				array(
					'name'         => '',
					'label'        => '',
					'type'         => 'text',
					'required'     => false,
					'options'      => array(),
					'help'         => '',
					'autocomplete' => '',
				)
			);
		}
	);
}

/**
 * Hidden inputs of a form. This is the one HTML string the plugin returns.
 *
 * @param string $form Form name.
 * @return string
 */
function icisb_child_form_hidden_fields( $form ) {
	$html = icisb_child_call( 'icisb_form_hidden_fields', array( (string) $form ) );

	return is_string( $html ) ? $html : '';
}

/**
 * Result of the last submit.
 *
 * @param string $form Form name.
 * @return array Keys status, message, errors, old.
 */
function icisb_child_form_result( $form ) {
	return icisb_child_shape(
		icisb_child_call( 'icisb_get_form_result', array( (string) $form ) ),
		array(
			'status'  => 'none',
			'message' => '',
			'errors'  => array(),
			'old'     => array(),
		)
	);
}

/**
 * URL that forms post to.
 *
 * @return string
 */
function icisb_child_form_action_url() {
	$url = icisb_child_call( 'icisb_form_action_url' );

	return is_string( $url ) ? $url : '';
}

/**
 * Shape one person item.
 *
 * @param array $item Person from icisb_get_people().
 * @return array
 */
function icisb_child_shape_person( array $item ) {
	$item          = icisb_child_shape(
		$item,
		array(
			'id'           => 0,
			'name'         => '',
			'position'     => '',
			'group'        => array(),
			'photo_id'     => 0,
			'bio'          => '',
			'linkedin_url' => '',
			'order'        => 0,
		)
	);
	$item['group'] = icisb_child_shape(
		$item['group'],
		array(
			'slug' => '',
			'name' => '',
		)
	);

	return $item;
}

/**
 * People, in the order the admin chose.
 *
 * @param array $args group (slug).
 * @return array
 */
function icisb_child_people( array $args = array() ) {
	return icisb_child_shape_list( icisb_child_call( 'icisb_get_people', array( $args ) ), 'icisb_child_shape_person' );
}
