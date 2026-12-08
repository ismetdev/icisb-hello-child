<?php
/**
 * Home section 3: core services.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_pillars = array(
	array(
		'id'      => 'consultancy',
		'tone'    => 'navy',
		'icon'    => 'users',
		'title'   => __( 'Consultancy Services', 'icisb-child' ),
		'tagline' => __( 'Expert Insights. Strategic Solutions.', 'icisb-child' ),
		'text'    => __( 'We provide strategic consultancy and advisory services that help organisations address challenges, enhance operational excellence, and achieve sustainable growth.', 'icisb-child' ),
		'points'  => array(
			__( 'Management and Strategic Consultancy', 'icisb-child' ),
			__( 'Organisational Development', 'icisb-child' ),
			__( 'Business Process Improvement', 'icisb-child' ),
			__( 'Research-Based Advisory', 'icisb-child' ),
			__( 'Governance and Institutional Development', 'icisb-child' ),
			__( 'Project Management and Technical Advisory', 'icisb-child' ),
			__( 'Industry-Specific Consultancy Solutions', 'icisb-child' ),
		),
		'button'  => __( 'Explore Consultancy Services', 'icisb-child' ),
		'url'     => home_url( '/consultancy-projects/' ),
	),
	array(
		'id'      => 'academic',
		'tone'    => 'teal',
		'icon'    => 'cap',
		'title'   => __( 'Academic & Professional Development', 'icisb-child' ),
		'badge'   => __( 'HRD Corp Claimable Training', 'icisb-child' ),
		'tagline' => __( 'Developing Skills. Transforming Professionals.', 'icisb-child' ),
		'text'    => __( 'We deliver practical, industry-relevant training programmes designed to enhance workforce capability, organisational productivity, and professional competencies.', 'icisb-child' ),
		'points'  => array(
			__( 'Digital Skills and Microsoft Office', 'icisb-child' ),
			__( 'Artificial Intelligence and Digital Transformation', 'icisb-child' ),
			__( 'Leadership and Management Development', 'icisb-child' ),
			__( 'Human Resource Management', 'icisb-child' ),
			__( 'Communication and Soft Skills', 'icisb-child' ),
			__( 'Facility Management', 'icisb-child' ),
			__( 'Occupational Safety and Health', 'icisb-child' ),
			__( 'Cybersecurity and Technology', 'icisb-child' ),
			__( 'Customised In-House Corporate Training', 'icisb-child' ),
		),
		'note'    => __( 'Eligible programmes may be claimable, subject to applicable requirements and approval.', 'icisb-child' ),
		'button'  => __( 'Explore Training Programmes', 'icisb-child' ),
		'url'     => home_url( '/programmes/' ),
	),
	array(
		'id'      => 'innovation',
		'tone'    => 'brown',
		'icon'    => 'bulb',
		'title'   => __( 'Innovation & Strategic Collaboration', 'icisb-child' ),
		'tagline' => __( 'Connecting Ideas. Creating Impact.', 'icisb-child' ),
		'text'    => __( 'We promote innovation, knowledge transfer, academic-industry partnerships, and collaborative solutions.', 'icisb-child' ),
		'points'  => array(
			__( 'University–Industry Collaboration', 'icisb-child' ),
			__( 'Innovation and Knowledge Transfer', 'icisb-child' ),
			__( 'Applied Research Collaboration', 'icisb-child' ),
			__( 'Strategic Institutional Partnerships', 'icisb-child' ),
			__( 'Industry Engagement', 'icisb-child' ),
			__( 'Collaborative Development Initiatives', 'icisb-child' ),
		),
		'button'  => __( 'Explore Collaboration Opportunities', 'icisb-child' ),
		'url'     => '#contact',
	),
);
?>
<section class="icisb-services icisb-section icisb-on-dark" id="services" aria-labelledby="icisb-services-title">
	<div class="icisb-wrap">
		<p class="icisb-eyebrow"><?php esc_html_e( 'Our Core Services', 'icisb-child' ); ?></p>
		<h2 class="icisb-title-display" id="icisb-services-title"><?php esc_html_e( 'Three Strategic Pillars for a Greater Impact', 'icisb-child' ); ?></h2>
		<div class="icisb-services__grid">
			<?php
			foreach ( $icisb_child_pillars as $icisb_child_index => $icisb_child_pillar ) {
				get_template_part(
					'template-parts/home/pillar',
					null,
					$icisb_child_pillar + array( 'number' => sprintf( '%02d', $icisb_child_index + 1 ) )
				);
			}
			?>
		</div>
	</div>
</section>
