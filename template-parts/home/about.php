<?php
/**
 * Home section 2: about us.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_highlights = array(
	'building' => __( 'A subsidiary of IIUM Holdings Sdn. Bhd.', 'icisb-child' ),
	'link'     => __( 'Connecting academic expertise with industry needs', 'icisb-child' ),
	'target'   => __( 'Delivering impactful solutions', 'icisb-child' ),
	'award'    => __( 'Supporting organisational excellence', 'icisb-child' ),
);
?>
<section class="icisb-about icisb-section" id="about" aria-labelledby="icisb-about-title">
	<div class="icisb-about__grid icisb-wrap">
		<?php icisb_child_photo( 'home-about', 'icisb-about__photo' ); ?>
		<div>
			<p class="icisb-eyebrow"><?php esc_html_e( 'About Us', 'icisb-child' ); ?></p>
			<h2 class="icisb-title-display" id="icisb-about-title"><?php esc_html_e( 'Bridging Expertise with Opportunities', 'icisb-child' ); ?></h2>
			<p><?php esc_html_e( 'At IIUM Consultancy and Innovation Sdn. Bhd., we believe that knowledge creates opportunities, expertise drives transformation, and collaboration builds sustainable success. Through our consultancy services, professional training programmes, and strategic partnerships, we provide practical and impactful solutions to meet the evolving needs of organisations across various industries.', 'icisb-child' ); ?></p>
			<a class="icisb-btn icisb-btn--gold icisb-btn--arrow" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn More About Us', 'icisb-child' ); ?></a>
		</div>
		<ul class="icisb-about__highlights">
			<?php foreach ( $icisb_child_highlights as $icisb_child_icon_name => $icisb_child_text ) : ?>
				<li>
					<span class="icisb-about__icon"><?php icisb_child_icon( $icisb_child_icon_name ); ?></span>
					<?php echo esc_html( $icisb_child_text ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
