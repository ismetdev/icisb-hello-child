<?php
/**
 * Home section 1: main banner.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="icisb-banner icisb-on-dark" aria-labelledby="icisb-banner-title">
	<?php icisb_child_photo( 'home-banner', 'icisb-banner__photo', true ); ?>
	<div class="icisb-banner__inner icisb-wrap">
		<div class="icisb-banner__text">
			<p class="icisb-eyebrow"><?php echo esc_html( icisb_child_site_details()['company_name'] ); ?></p>
			<h1 class="icisb-title-hero" id="icisb-banner-title">
				<?php esc_html_e( 'Empowering Organisations. Advancing Knowledge.', 'icisb-child' ); ?>
				<span class="icisb-banner__accent"><?php esc_html_e( 'Driving Innovation.', 'icisb-child' ); ?></span>
			</h1>
			<p class="icisb-lead"><?php esc_html_e( 'Bridging Academia and Industry to Transform Insight into Sustainable Impact', 'icisb-child' ); ?></p>
			<p class="icisb-banner__sub"><?php esc_html_e( 'Your Trusted Partner in Consultancy, Professional Development and Innovative Solution', 'icisb-child' ); ?></p>
			<p class="icisb-banner__description"><?php esc_html_e( 'IIUM Consultancy and Innovation Sdn. Bhd. (ICISB) is committed to connecting academic expertise with industry needs through strategic consultancy, high-impact professional training, and innovative collaborations that empower organisations and drive sustainable growth.', 'icisb-child' ); ?></p>
			<div class="icisb-banner__actions">
				<a class="icisb-btn icisb-btn--gold icisb-btn--arrow" href="#services"><?php esc_html_e( 'Explore Our Services', 'icisb-child' ); ?></a>
				<a class="icisb-btn icisb-btn--ghost icisb-btn--arrow" href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php esc_html_e( 'Discover Our Training Programmes', 'icisb-child' ); ?></a>
			</div>
		</div>
		<ul class="icisb-banner__strip">
			<li><?php esc_html_e( 'PEOPLE', 'icisb-child' ); ?></li>
			<li><?php esc_html_e( 'KNOWLEDGE', 'icisb-child' ); ?></li>
			<li><?php esc_html_e( 'INNOVATION', 'icisb-child' ); ?></li>
			<li><?php esc_html_e( 'IMPACT', 'icisb-child' ); ?></li>
		</ul>
	</div>
</section>
