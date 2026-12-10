<?php
/**
 * One form field.
 *
 * Args: field (schema), id, value, error.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_field = $args['field'];
$icisb_child_type  = $icisb_child_field['type'];
$icisb_child_id    = $args['id'];
$icisb_child_help  = $icisb_child_field['help'] ? $icisb_child_id . '-help' : '';
$icisb_child_full  = in_array( $icisb_child_type, array( 'textarea', 'checkbox' ), true ) || in_array( $icisb_child_field['name'], array( 'enquiry_type', 'programme' ), true );

$icisb_child_attributes = array(
	'id'               => $icisb_child_id,
	'name'             => $icisb_child_field['name'],
	'autocomplete'     => $icisb_child_field['autocomplete'],
	'aria-describedby' => trim( $icisb_child_help . ' ' . ( $args['error'] ? $icisb_child_id . '-error' : '' ) ),
	'aria-invalid'     => $args['error'] ? 'true' : '',
);

$icisb_child_html = '';

foreach ( array_filter( $icisb_child_attributes ) as $icisb_child_key => $icisb_child_value ) {
	$icisb_child_html .= ' ' . $icisb_child_key . '="' . esc_attr( $icisb_child_value ) . '"';
}

$icisb_child_html .= $icisb_child_field['required'] ? ' required' : '';
?>
<div class="icisb-field<?php echo $icisb_child_full ? ' icisb-field--full' : ''; ?><?php echo 'checkbox' === $icisb_child_type ? ' icisb-field--checkbox' : ''; ?>">
	<?php if ( 'checkbox' === $icisb_child_type ) : ?>
		<label>
			<input type="checkbox" value="1"<?php echo $icisb_child_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> <?php checked( $args['value'], '1' ); ?>>
			<span><?php echo wp_kses_post( icisb_form_field_label( $icisb_child_field ) ); ?></span>
		</label>
	<?php else : ?>
		<label class="icisb-field__label" for="<?php echo esc_attr( $icisb_child_id ); ?>"><?php echo wp_kses_post( icisb_form_field_label( $icisb_child_field ) ); ?></label>
		<?php if ( 'select' === $icisb_child_type ) : ?>
			<select class="icisb-field__control"<?php echo $icisb_child_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
				<?php if ( 'programme' === $icisb_child_field['name'] ) : ?>
					<option value=""><?php esc_html_e( 'Choose a programme', 'icisb-child' ); ?></option>
				<?php endif; ?>
				<?php foreach ( $icisb_child_field['options'] as $icisb_child_option => $icisb_child_text ) : ?>
					<option value="<?php echo esc_attr( $icisb_child_option ); ?>" <?php selected( $args['value'], (string) $icisb_child_option ); ?>><?php echo esc_html( $icisb_child_text ); ?></option>
				<?php endforeach; ?>
			</select>
		<?php elseif ( 'textarea' === $icisb_child_type ) : ?>
			<textarea class="icisb-field__control" maxlength="5000"<?php echo $icisb_child_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>><?php echo esc_textarea( $args['value'] ); ?></textarea>
		<?php else : ?>
			<?php if ( 'text' === $icisb_child_type && $icisb_child_field['options'] ) : ?>
				<datalist id="<?php echo esc_attr( $icisb_child_id ); ?>-list">
					<?php foreach ( $icisb_child_field['options'] as $icisb_child_option ) : ?>
						<option value="<?php echo esc_attr( $icisb_child_option ); ?>"></option>
					<?php endforeach; ?>
				</datalist>
			<?php endif; ?>
			<input class="icisb-field__control" type="<?php echo esc_attr( $icisb_child_type ); ?>"<?php echo 'text' === $icisb_child_type && $icisb_child_field['options'] ? ' list="' . esc_attr( $icisb_child_id ) . '-list"' : ''; ?> value="<?php echo esc_attr( $args['value'] ); ?>"<?php echo 'number' === $icisb_child_type ? ' min="1" max="10000"' : ' maxlength="200"'; ?><?php echo $icisb_child_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
		<?php endif; ?>
	<?php endif; ?>
	<?php if ( $icisb_child_help ) : ?>
		<span class="icisb-field__help" id="<?php echo esc_attr( $icisb_child_help ); ?>"><?php echo esc_html( $icisb_child_field['help'] ); ?></span>
	<?php endif; ?>
	<?php if ( $args['error'] ) : ?>
		<span class="icisb-field__error" id="<?php echo esc_attr( $icisb_child_id ); ?>-error"><?php echo esc_html( $args['error'] ); ?></span>
	<?php endif; ?>
</div>
