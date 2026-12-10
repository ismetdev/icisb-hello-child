<?php
/**
 * One form.
 *
 * Args: form, fields (schema), action, result (status, message, errors, old), submit.
 *
 * It works as a normal post. A script in the theme can send it without a reload.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

// The script is needed wherever a form prints, the homepage included.
icisb_child_enqueue_script( 'forms' );

$icisb_child_result = $args['result'];
$icisb_child_status = $icisb_child_result['status'];
?>
<form class="icisb-form" id="<?php echo esc_attr( $args['form'] ); ?>-form" method="post"
	action="<?php echo esc_url( $args['action'] ); ?>"
	data-icisb-form="<?php echo esc_attr( $args['form'] ); ?>"
	data-rest="<?php echo esc_url( rest_url( 'icisb/v1/forms/' ) ); ?>"
	data-failed="<?php esc_attr_e( 'Your message was not sent. Please try again.', 'icisb-child' ); ?>">

	<div class="icisb-result<?php echo 'error' === $icisb_child_status ? ' icisb-result--error' : ''; ?>" data-icisb-result tabindex="-1" role="<?php echo 'error' === $icisb_child_status ? 'alert' : 'status'; ?>"<?php echo 'none' === $icisb_child_status ? ' hidden' : ''; ?>>
		<p><?php echo esc_html( $icisb_child_result['message'] ); ?></p>
	</div>

	<?php
	// Hidden inputs from the plugin, escaped there.
	echo icisb_form_hidden_fields( $args['form'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	foreach ( $args['fields'] as $icisb_child_field ) {
		$icisb_child_name = $icisb_child_field['name'];

		echo icisb_get_template( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the template.
			'forms/field.php',
			array(
				'field' => $icisb_child_field,
				'id'    => 'icisb-' . $args['form'] . '-' . $icisb_child_name,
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
