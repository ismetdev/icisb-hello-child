<?php
/**
 * Approved clients and partners grouped by sector. Names only until a logo is
 * approved.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_groups = array();

foreach ( icisb_child_partners() as $icisb_child_partner ) {
	$icisb_child_groups[ $icisb_child_partner['sector']['name'] ][] = $icisb_child_partner;
}

ksort( $icisb_child_groups );
?>
<div class="icisb-clients icisb-wrap">
	<?php foreach ( $icisb_child_groups as $icisb_child_sector => $icisb_child_list ) : ?>
		<section>
			<?php if ( $icisb_child_sector ) : ?>
				<h2><?php echo esc_html( $icisb_child_sector ); ?></h2>
			<?php endif; ?>
			<ul class="icisb-clients__list">
				<?php foreach ( $icisb_child_list as $icisb_child_partner ) : ?>
					<li class="icisb-card">
						<?php
						if ( $icisb_child_partner['logo_id'] && icisb_child_image_is_approved( $icisb_child_partner['logo_id'] ) ) {
							echo wp_get_attachment_image( $icisb_child_partner['logo_id'], 'medium', false, array( 'alt' => '' ) );
						}
						?>
						<?php if ( $icisb_child_partner['url'] ) : ?>
							<a href="<?php echo esc_url( $icisb_child_partner['url'] ); ?>"><?php echo esc_html( $icisb_child_partner['name'] ); ?></a>
						<?php else : ?>
							<span><?php echo esc_html( $icisb_child_partner['name'] ); ?></span>
						<?php endif; ?>
						<?php if ( $icisb_child_partner['is_sample'] ) : ?>
							<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endforeach; ?>
</div>
