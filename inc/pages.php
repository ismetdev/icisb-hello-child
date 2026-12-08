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
