<?php
/**
 * Programme filter form. A plain GET form; filters.js updates the list in place.
 *
 * Args: action, results (id of the results box), chosen, options.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

// The script is needed wherever the filters print, the homepage included.
icisb_child_enqueue_script( 'filters' );

$icisb_child_months = array();

foreach ( $args['options']['months'] as $icisb_child_month ) {
	$icisb_child_months[] = array(
		'slug' => $icisb_child_month,
		'name' => mysql2date( 'F Y', $icisb_child_month . '-01' ),
	);
}

$icisb_child_selects = array(
	'category' => array( __( 'Category', 'icisb-child' ), __( 'All Categories', 'icisb-child' ), $args['options']['categories'] ),
	'month'    => array( __( 'Month', 'icisb-child' ), __( 'All Months', 'icisb-child' ), $icisb_child_months ),
	'mode'     => array( __( 'Delivery mode', 'icisb-child' ), __( 'All Delivery Modes', 'icisb-child' ), $args['options']['modes'] ),
	'type'     => array( __( 'Training type', 'icisb-child' ), __( 'All Training Types', 'icisb-child' ), $args['options']['types'] ),
);
?>
<form class="icisb-filters" method="get" action="<?php echo esc_url( $args['action'] ); ?>" data-icisb-filter="<?php echo esc_attr( $args['results'] ); ?>">
	<?php foreach ( $icisb_child_selects as $icisb_child_key => list( $icisb_child_label, $icisb_child_all, $icisb_child_list ) ) : ?>
		<div class="icisb-field">
			<label class="screen-reader-text" for="<?php echo esc_attr( $args['results'] . '-' . $icisb_child_key ); ?>"><?php echo esc_html( $icisb_child_label ); ?></label>
			<select class="icisb-field__control" id="<?php echo esc_attr( $args['results'] . '-' . $icisb_child_key ); ?>" name="prog_<?php echo esc_attr( $icisb_child_key ); ?>">
				<option value=""><?php echo esc_html( $icisb_child_all ); ?></option>
				<?php foreach ( $icisb_child_list as $icisb_child_option ) : ?>
					<option value="<?php echo esc_attr( $icisb_child_option['slug'] ); ?>" <?php selected( isset( $args['chosen'][ $icisb_child_key ] ) ? $args['chosen'][ $icisb_child_key ] : '', $icisb_child_option['slug'] ); ?>><?php echo esc_html( $icisb_child_option['name'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	<?php endforeach; ?>
	<button type="submit" class="icisb-btn icisb-btn--navy icisb-filters__submit"><?php esc_html_e( 'Filter', 'icisb-child' ); ?></button>
</form>
