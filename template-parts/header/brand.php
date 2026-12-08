<?php
/**
 * Logo, company name and parent company line.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_details = icisb_child_site_details();
$icisb_child_parent  = $icisb_child_details['parent_name'] ? $icisb_child_details['parent_name'] : __( 'IIUM Holdings Sdn. Bhd.', 'icisb-child' );
?>
<a class="icisb-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<img class="icisb-brand__logo" src="<?php echo esc_url( ICISB_CHILD_URI . '/assets/images/logo-horizontal.jpg' ); ?>" width="291" height="163" alt="">
	<span class="icisb-brand__text">
		<span class="icisb-brand__name"><?php echo esc_html( $icisb_child_details['company_name'] ); ?></span>
		<span class="icisb-brand__parent">
			<?php
			/* translators: %s: parent company name. */
			echo esc_html( sprintf( __( 'A Subsidiary of %s', 'icisb-child' ), $icisb_child_parent ) );
			?>
		</span>
	</span>
</a>
