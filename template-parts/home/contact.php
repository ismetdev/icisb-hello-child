<?php
/**
 * Home section 7: contact details and general enquiry form.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="icisb-contact-section icisb-section icisb-section--parchment" id="contact" aria-labelledby="icisb-contact-title">
	<div class="icisb-contact-section__grid icisb-wrap">
		<div>
			<p class="icisb-eyebrow"><?php esc_html_e( 'Contact Us', 'icisb-child' ); ?></p>
			<h2 class="icisb-title-display" id="icisb-contact-title"><?php esc_html_e( 'Get in Touch With Us', 'icisb-child' ); ?></h2>
			<p><?php esc_html_e( 'We welcome enquiries from organisations, institutions, and individuals seeking consultancy, training, and collaborative opportunities.', 'icisb-child' ); ?></p>
			<?php get_template_part( 'template-parts/footer/contact-details', null, array( 'show_company' => true ) ); ?>
		</div>
		<div class="icisb-contact-section__form icisb-card">
			<?php
			get_template_part(
				'template-parts/forms/form',
				null,
				array(
					'form'   => 'general',
					'submit' => __( 'Send Enquiry', 'icisb-child' ),
				)
			);
			?>
		</div>
	</div>
</section>
