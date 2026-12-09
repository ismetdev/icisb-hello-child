<?php
/**
 * One plugin form. Args: form (register, corporate, general), submit (button text).
 *
 * Works as a normal post. forms.js sends it without a page reload.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_form   = $args['form'];
$icisb_child_fields = icisb_child_form_schema( $icisb_child_form );
$icisb_child_action = icisb_child_form_action_url();

if ( ! $icisb_child_fields || ! $icisb_child_action ) {
	// Fixed public address, because plugin settings may not be available here.
	$icisb_child_email = antispambot( 'admin@iiumconsultants.com.my' );
	?>
	<p id="<?php echo esc_attr( $icisb_child_form ); ?>-form">
		<?php esc_html_e( 'This form is not available. Please email us:', 'icisb-child' ); ?>
		<a href="<?php echo esc_url( 'mailto:' . $icisb_child_email ); ?>"><?php echo esc_html( $icisb_child_email ); ?></a>
	</p>
	<?php
	return;
}

$icisb_child_result = icisb_child_form_result( $icisb_child_form );
$icisb_child_status = $icisb_child_result['status'];
?>
<form class="icisb-form" id="<?php echo esc_attr( $icisb_child_form ); ?>-form" method="post"
	action="<?php echo esc_url( $icisb_child_action ); ?>"
	data-icisb-form="<?php echo esc_attr( $icisb_child_form ); ?>"
	data-rest="<?php echo esc_url( rest_url( 'icisb/v1/forms/' ) ); ?>"
	data-failed="<?php esc_attr_e( 'Your message was not sent. Please try again.', 'icisb-child' ); ?>">

	<div class="icisb-result<?php echo 'error' === $icisb_child_status ? ' icisb-result--error' : ''; ?>" data-icisb-result tabindex="-1" role="<?php echo 'error' === $icisb_child_status ? 'alert' : 'status'; ?>"<?php echo 'none' === $icisb_child_status ? ' hidden' : ''; ?>>
		<p><?php echo esc_html( $icisb_child_result['message'] ); ?></p>
	</div>

	<?php
	// Hidden inputs from the plugin, escaped there.
	echo icisb_child_form_hidden_fields( $icisb_child_form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	foreach ( $icisb_child_fields as $icisb_child_field ) {
		$icisb_child_name = $icisb_child_field['name'];

		get_template_part(
			'template-parts/forms/field',
			null,
			array(
				'field' => $icisb_child_field,
				'id'    => 'icisb-' . $icisb_child_form . '-' . $icisb_child_name,
				'value' => isset( $icisb_child_result['old'][ $icisb_child_name ] ) ? (string) $icisb_child_result['old'][ $icisb_child_name ] : '',
				'error' => isset( $icisb_child_result['errors'][ $icisb_child_name ] ) ? (string) $icisb_child_result['errors'][ $icisb_child_name ] : '',
			)
		);
	}
	?>
	<div>
		<p class="icisb-caption icisb-muted"><?php esc_html_e( '* Required', 'icisb-child' ); ?></p>
		<button type="submit" class="icisb-btn icisb-btn--gold"><?php echo esc_html( $args['submit'] ); ?></button>
	</div>
</form>
