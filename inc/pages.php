<?php
/**
 * Helpers for inner pages.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a page was built with Elementor.
 *
 * @param int $post_id Page ID.
 * @return bool
 */
function icisb_child_is_elementor( $post_id ) {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	$document = \Elementor\Plugin::$instance->documents->get( $post_id );

	return $document && $document->is_built_with_elementor();
}

/**
 * Fee as text, for example "RM 1,200".
 *
 * @param array $fee Fee from a programme item.
 * @return string Empty when no amount is set.
 */
function icisb_child_fee( array $fee ) {
	if ( null === $fee['amount'] ) {
		return '';
	}

	$amount   = (float) $fee['amount'];
	$decimals = floor( $amount ) === $amount ? 0 : 2;
	$currency = 'MYR' === $fee['currency'] ? 'RM' : $fee['currency'];

	return $currency . ' ' . number_format_i18n( $amount, $decimals );
}

/**
 * Give every h2 an id and list them for a table of contents.
 *
 * @param string $html Page content.
 * @return array html (with ids) and items (list of id, text).
 */
function icisb_child_toc( $html ) {
	$items = array();
	$used  = array();
	$html  = preg_replace_callback(
		'#<h2([^>]*)>(.*?)</h2>#is',
		static function ( $found_h ) use ( &$items, &$used ) {
			$text = trim( wp_strip_all_tags( $found_h[2] ) );

			if ( '' === $text ) {
				return $found_h[0];
			}

			if ( preg_match( '#\sid=["\']([^"\']+)["\']#i', $found_h[1], $found ) ) {
				$id = $found[1];
			} else {
				$base = sanitize_title( $text );
				$base = '' !== $base ? $base : 'section';
				$id   = $base;
				$n    = 2;

				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . ( $n++ );
				}

				$found_h[1] .= ' id="' . esc_attr( $id ) . '"';
			}

			$used[ $id ] = true;
			$items[]     = array(
				'id'   => $id,
				'text' => $text,
			);

			return '<h2' . $found_h[1] . '>' . $found_h[2] . '</h2>';
		},
		(string) $html
	);

	return array(
		'html'  => (string) $html,
		'items' => $items,
	);
}

/**
 * A short text for a search result. Programmes and services keep their summary in
 * plugin fields, so ask the plugin first.
 *
 * @param WP_Post $post Result.
 * @return string
 */
function icisb_child_result_summary( WP_Post $post ) {
	if ( 'icisb_programme' === $post->post_type ) {
		$item = icisb_child_programme( $post->ID );

		return $item ? $item['summary'] : '';
	}

	if ( in_array( $post->post_type, array( 'icisb_consultancy', 'icisb_corporate' ), true ) ) {
		$item = icisb_child_service( $post->ID );

		return $item ? $item['summary'] : '';
	}

	return get_the_excerpt( $post );
}
