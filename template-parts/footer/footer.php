<?php
/**
 * Footer columns and copyright line.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_details = icisb_child_site_details();
?>
<footer class="icisb-footer icisb-on-dark">
	<div class="icisb-footer__columns icisb-wrap">
		<div>
			<span class="icisb-footer__logo">
				<img src="<?php echo esc_url( ICISB_CHILD_URI . '/assets/images/logo-vertical.jpg' ); ?>" width="177" height="252" alt="" loading="lazy">
			</span>
			<p class="icisb-footer__name"><?php echo esc_html( $icisb_child_details['company_name'] ); ?></p>
			<?php if ( $icisb_child_details['parent_name'] ) : ?>
				<p>
					<?php
					/* translators: %s: parent company name. */
					echo esc_html( sprintf( __( 'A Subsidiary of %s', 'icisb-child' ), $icisb_child_details['parent_name'] ) );
					?>
				</p>
			<?php endif; ?>
			<p><?php esc_html_e( 'Bridging Academia and Industry to Transform Insight into Sustainable Impact', 'icisb-child' ); ?></p>
		</div>

		<nav aria-labelledby="icisb-footer-links">
			<h2 class="icisb-footer__title" id="icisb-footer-links"><?php esc_html_e( 'Quick Links', 'icisb-child' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-quick-links',
					'container'      => false,
					'menu_class'     => 'icisb-footer__links',
					'depth'          => 1,
					'fallback_cb'    => 'icisb_child_menu_fallback',
				)
			);
			?>
		</nav>

		<div>
			<h2 class="icisb-footer__title"><?php esc_html_e( 'Contact Us', 'icisb-child' ); ?></h2>
			<?php get_template_part( 'template-parts/footer/contact-details' ); ?>
		</div>

		<?php get_template_part( 'template-parts/footer/social-links' ); ?>
	</div>

	<div class="icisb-footer__legal">
		<p class="icisb-wrap">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: year, 2: company name. */
					__( '© %1$s %2$s All rights reserved.', 'icisb-child' ),
					wp_date( 'Y' ),
					$icisb_child_details['company_name']
				)
			);
			?>
		</p>
	</div>
</footer>
