<?php
/**
 * Contact details from the plugin settings. Empty ones are left out.
 *
 * Shared by the footer and the home contact section.
 * Args: show_company (bool) adds the company name first.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_details = icisb_child_site_details();
$icisb_child_rows    = array();

if ( ! empty( $args['show_company'] ) ) {
	$icisb_child_rows[] = array( __( 'Company', 'icisb-child' ), $icisb_child_details['company_name'], '' );
}

$icisb_child_emails = array(
	'email_general'  => __( 'Email', 'icisb-child' ),
	'email_training' => __( 'Training email', 'icisb-child' ),
);

foreach ( $icisb_child_emails as $icisb_child_key => $icisb_child_label ) {
	$icisb_child_email = $icisb_child_details[ $icisb_child_key ];

	if ( $icisb_child_email && ( 'email_general' === $icisb_child_key || $icisb_child_email !== $icisb_child_details['email_general'] ) ) {
		$icisb_child_rows[] = array( $icisb_child_label, $icisb_child_email, 'mailto:' . $icisb_child_email );
	}
}

$icisb_child_rows[] = array(
	__( 'Website', 'icisb-child' ),
	untrailingslashit( preg_replace( '#^https?://#', '', $icisb_child_details['website'] ) ),
	$icisb_child_details['website'],
);

$icisb_child_phones = array(
	'phone_mobile' => __( 'Phone', 'icisb-child' ),
	'phone_office' => __( 'Office', 'icisb-child' ),
);

foreach ( $icisb_child_phones as $icisb_child_key => $icisb_child_label ) {
	if ( $icisb_child_details[ $icisb_child_key ] ) {
		$icisb_child_rows[] = array(
			$icisb_child_label,
			$icisb_child_details[ $icisb_child_key ],
			'tel:' . preg_replace( '/[^0-9+]/', '', $icisb_child_details[ $icisb_child_key ] ),
		);
	}
}

if ( $icisb_child_details['address'] ) {
	$icisb_child_rows[] = array( __( 'Address', 'icisb-child' ), $icisb_child_details['address'], '' );
}

if ( $icisb_child_details['office_hours'] ) {
	$icisb_child_rows[] = array( __( 'Office hours', 'icisb-child' ), $icisb_child_details['office_hours'], '' );
}
?>
<dl class="icisb-contact">
	<?php foreach ( $icisb_child_rows as list( $icisb_child_label, $icisb_child_value, $icisb_child_url ) ) : ?>
		<div class="icisb-contact__row">
			<dt><?php echo esc_html( $icisb_child_label ); ?></dt>
			<dd>
				<?php if ( $icisb_child_url ) : ?>
					<a href="<?php echo esc_url( $icisb_child_url ); ?>"><?php echo esc_html( $icisb_child_value ); ?></a>
				<?php else : ?>
					<?php echo nl2br( esc_html( $icisb_child_value ) ); ?>
				<?php endif; ?>
			</dd>
		</div>
	<?php endforeach; ?>
</dl>
<?php if ( $icisb_child_details['map_url'] ) : ?>
	<p><a href="<?php echo esc_url( $icisb_child_details['map_url'] ); ?>"><?php esc_html_e( 'View map', 'icisb-child' ); ?></a></p>
<?php endif; ?>
