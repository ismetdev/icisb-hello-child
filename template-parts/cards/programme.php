<?php
/**
 * Programme card. Args: a programme item from icisb_child_programmes(), plus
 * optional show_month (Y-m) to show the session of the filtered month.
 *
 * Lines without a value are left out.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_modes   = array_intersect_key( icisb_child_mode_labels(), array_flip( $args['modes'] ) );
$icisb_child_session = icisb_child_card_session( $args, isset( $args['show_month'] ) ? $args['show_month'] : '' );
$icisb_child_venue   = isset( $icisb_child_session['venue'] ) ? $icisb_child_session['venue'] : '';
$icisb_child_lines   = array_filter(
	array(
		'calendar' => array( __( 'Date', 'icisb-child' ), icisb_child_session_dates( $icisb_child_session ) ),
		'clock'    => array( __( 'Duration', 'icisb-child' ), $args['duration'] ),
		'monitor'  => array( __( 'Mode', 'icisb-child' ), implode( ' / ', $icisb_child_modes ) ),
		'pin'      => array( __( 'Venue', 'icisb-child' ), $icisb_child_venue ),
	),
	static function ( $line ) {
		return '' !== (string) $line[1];
	}
);
?>
<article class="icisb-programme icisb-card icisb-card--lift">
	<?php
	if ( $args['image_id'] && icisb_child_image_is_approved( $args['image_id'] ) ) {
		echo wp_get_attachment_image( $args['image_id'], 'medium_large', false, array( 'class' => 'icisb-programme__image' ) );
	}
	?>
	<div class="icisb-card__body">
		<?php if ( $args['is_sample'] ) : ?>
			<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
		<?php endif; ?>
		<h3 class="icisb-programme__title"><?php echo esc_html( $args['title'] ); ?></h3>
		<?php if ( $icisb_child_lines ) : ?>
			<ul class="icisb-programme__meta">
				<?php foreach ( $icisb_child_lines as $icisb_child_icon_name => $icisb_child_line ) : ?>
					<li>
						<?php icisb_child_icon( $icisb_child_icon_name ); ?>
						<span><span class="screen-reader-text"><?php echo esc_html( $icisb_child_line[0] ); ?>: </span><?php echo esc_html( $icisb_child_line[1] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $args['hrd_claimable'] ) : ?>
			<span class="icisb-badge icisb-badge--hrd"><?php esc_html_e( 'HRD Corp Claimable', 'icisb-child' ); ?></span>
		<?php endif; ?>
		<div class="icisb-card__actions">
			<a class="icisb-btn icisb-btn--outline icisb-btn--small" href="<?php echo esc_url( $args['url'] ); ?>">
				<?php esc_html_e( 'View Details', 'icisb-child' ); ?>
				<span class="screen-reader-text">: <?php echo esc_html( $args['title'] ); ?></span>
			</a>
			<?php if ( $args['registration_open'] && $args['register_url'] ) : ?>
				<a class="icisb-btn icisb-btn--gold icisb-btn--small" href="<?php echo esc_url( $args['register_url'] ); ?>">
					<?php esc_html_e( 'Register Now', 'icisb-child' ); ?>
					<span class="screen-reader-text">: <?php echo esc_html( $args['title'] ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</article>
