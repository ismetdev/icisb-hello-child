<?php
/**
 * Home section 5: why partner with us, and corporate training.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_values     = array(
	array( 'users', __( 'Academic and Professional Expertise', 'icisb-child' ), __( 'Connecting organisations with relevant academic and industry expertise.', 'icisb-child' ) ),
	array( 'target', __( 'Industry-Relevant Solutions', 'icisb-child' ), __( 'Addressing practical organisational needs through targeted services.', 'icisb-child' ) ),
	array( 'cap', __( 'Customised Training Programmes', 'icisb-child' ), __( 'Flexible professional development solutions tailored to business objectives.', 'icisb-child' ) ),
	array( 'link', __( 'Strategic Industry Collaboration', 'icisb-child' ), __( 'Encouraging partnerships between academia, industry, and institutions.', 'icisb-child' ) ),
	array( 'award', __( 'Commitment to Quality', 'icisb-child' ), __( 'Prioritising professionalism, service delivery, and measurable value.', 'icisb-child' ) ),
	array( 'bulb', __( 'Continuous Innovation', 'icisb-child' ), __( 'Supporting organisations in adapting to emerging challenges and opportunities.', 'icisb-child' ) ),
);
$icisb_child_highlights = array(
	__( 'Customisable Course Content', 'icisb-child' ),
	__( 'Flexible Training Delivery', 'icisb-child' ),
	__( 'Experienced Trainers and Subject Matter Experts', 'icisb-child' ),
	__( 'Corporate Group Training', 'icisb-child' ),
	__( 'Practical and Interactive Learning', 'icisb-child' ),
	__( 'Training Needs Consultation', 'icisb-child' ),
);
// Open the form again when it has a message to show.
$icisb_child_open = 'none' !== icisb_child_form_result( 'corporate' )['status'];
?>
<section class="icisb-why icisb-section icisb-section--parchment" aria-labelledby="icisb-why-title">
	<div class="icisb-why__grid icisb-wrap">
		<div>
			<p class="icisb-eyebrow"><?php esc_html_e( 'Why Choose ICISB?', 'icisb-child' ); ?></p>
			<h2 class="icisb-title-display" id="icisb-why-title"><?php esc_html_e( 'Why Partner With Us?', 'icisb-child' ); ?></h2>
			<ul class="icisb-values">
				<?php foreach ( $icisb_child_values as list( $icisb_child_icon_name, $icisb_child_title, $icisb_child_text ) ) : ?>
					<li class="icisb-values__item">
						<span class="icisb-about__icon"><?php icisb_child_icon( $icisb_child_icon_name ); ?></span>
						<h3><?php echo esc_html( $icisb_child_title ); ?></h3>
						<p><?php echo esc_html( $icisb_child_text ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="icisb-corporate icisb-card" id="corporate-training">
			<?php icisb_child_photo( 'home-corporate', 'icisb-corporate__photo' ); ?>
			<div class="icisb-corporate__body">
				<p class="icisb-eyebrow"><?php esc_html_e( 'Corporate and In-House Training', 'icisb-child' ); ?></p>
				<h3 class="icisb-corporate__title"><?php esc_html_e( 'Tailored Training Solutions for Your Organisation', 'icisb-child' ); ?></h3>
				<p><?php esc_html_e( 'Our customised in-house training programmes are designed to address specific workforce challenges, strengthen employee capabilities, and support organisational performance objectives.', 'icisb-child' ); ?></p>
				<ul class="icisb-pillar__points icisb-corporate__points">
					<?php foreach ( $icisb_child_highlights as $icisb_child_highlight ) : ?>
						<li><?php echo esc_html( $icisb_child_highlight ); ?></li>
					<?php endforeach; ?>
				</ul>
				<details class="icisb-corporate__form"<?php echo $icisb_child_open ? ' open' : ''; ?>>
					<summary class="icisb-btn icisb-btn--gold icisb-btn--arrow"><?php esc_html_e( 'Request a Corporate Training Proposal', 'icisb-child' ); ?></summary>
					<?php
					get_template_part(
						'template-parts/forms/form',
						null,
						array(
							'form'   => 'corporate',
							'submit' => __( 'Submit Enquiry', 'icisb-child' ),
						)
					);
					?>
				</details>
			</div>
		</div>
	</div>
</section>
