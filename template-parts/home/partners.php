<?php
/**
 * Home section 6: clients and partners. Hidden when the plugin is off.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

if ( ! icisb_child_has_plugin() ) {
	return;
}

$icisb_child_sectors = array(
	'building' => __( 'Government Agencies', 'icisb-child' ),
	'cap'      => __( 'Universities', 'icisb-child' ),
	'monitor'  => __( 'Corporate Organisations', 'icisb-child' ),
	'link'     => __( 'Industry Partners', 'icisb-child' ),
	'users'    => __( 'NGOs / Institutions', 'icisb-child' ),
);
// Only partners with an approved logo.
$icisb_child_logos = array_filter(
	icisb_child_partners(),
	static function ( $partner ) {
		return $partner['logo_id'] && icisb_child_image_is_approved( $partner['logo_id'] );
	}
);
?>
<section class="icisb-partners icisb-section" aria-labelledby="icisb-partners-title">
	<div class="icisb-wrap">
		<p class="icisb-eyebrow"><?php esc_html_e( 'Our Clients and Strategic Partners', 'icisb-child' ); ?></p>
		<h2 id="icisb-partners-title"><?php esc_html_e( 'Building Partnerships. Creating Lasting Impact.', 'icisb-child' ); ?></h2>
		<ul class="icisb-sectors">
			<?php foreach ( $icisb_child_sectors as $icisb_child_icon_name => $icisb_child_sector ) : ?>
				<li>
					<span class="icisb-sectors__icon"><?php icisb_child_icon( $icisb_child_icon_name ); ?></span>
					<?php echo esc_html( $icisb_child_sector ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $icisb_child_logos ) : ?>
			<ul class="icisb-logos">
				<?php foreach ( $icisb_child_logos as $icisb_child_partner ) : ?>
					<li>
						<?php echo wp_get_attachment_image( $icisb_child_partner['logo_id'], 'medium', false, array( 'alt' => $icisb_child_partner['name'] ) ); ?>
						<?php if ( $icisb_child_partner['is_sample'] ) : ?>
							<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
