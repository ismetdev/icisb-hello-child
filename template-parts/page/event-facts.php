<?php
/**
 * Date, time, venue and mode of an event post. Args: event.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_event = $args['event'];
$icisb_child_modes = icisb_child_mode_labels();
$icisb_child_facts = array_filter(
	array(
		__( 'Date', 'icisb-child' )  => icisb_child_session_dates( $icisb_child_event ),
		__( 'Time', 'icisb-child' )  => $icisb_child_event['time'],
		__( 'Venue', 'icisb-child' ) => $icisb_child_event['venue'],
		__( 'Mode', 'icisb-child' )  => isset( $icisb_child_modes[ $icisb_child_event['mode'] ] ) ? $icisb_child_modes[ $icisb_child_event['mode'] ] : '',
	),
	'strlen'
);
?>
<div class="icisb-event-facts">
	<?php if ( $icisb_child_event['is_sample'] ) : ?>
		<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
	<?php endif; ?>
	<dl class="icisb-facts">
		<?php foreach ( $icisb_child_facts as $icisb_child_label => $icisb_child_value ) : ?>
			<div>
				<dt><?php echo esc_html( $icisb_child_label ); ?></dt>
				<dd><?php echo esc_html( $icisb_child_value ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
	<?php if ( ! empty( $icisb_child_event['register_url'] ) ) : ?>
		<a class="icisb-btn icisb-btn--gold" href="<?php echo esc_url( $icisb_child_event['register_url'] ); ?>"><?php esc_html_e( 'Register', 'icisb-child' ); ?></a>
	<?php endif; ?>
</div>
