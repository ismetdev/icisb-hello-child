<?php
/**
 * Site search form.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_id = isset( $args['id'] ) ? $args['id'] : 'icisb-search';
?>
<form class="icisb-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $icisb_child_id ); ?>"><?php esc_html_e( 'Search this site', 'icisb-child' ); ?></label>
	<input class="icisb-field__control" type="search" id="<?php echo esc_attr( $icisb_child_id ); ?>" name="s" required>
	<button type="submit" class="icisb-btn icisb-btn--navy"><?php esc_html_e( 'Search', 'icisb-child' ); ?></button>
</form>
