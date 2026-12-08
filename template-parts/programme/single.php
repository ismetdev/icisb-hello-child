<?php
/**
 * Programme details. Args: item (programme item or null).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_item = $args['item'];

get_template_part(
	'template-parts/page/header',
	null,
	array(
		'title'   => $icisb_child_item ? $icisb_child_item['title'] : get_the_title(),
		'eyebrow' => $icisb_child_item ? $icisb_child_item['category']['name'] : '',
		'lead'    => $icisb_child_item ? $icisb_child_item['summary'] : '',
	)
);

if ( ! $icisb_child_item ) {
	get_template_part( 'template-parts/page/unavailable' );
	return;
}

$icisb_child_labels = icisb_child_mode_labels();
$icisb_child_facts  = array_filter(
	array(
		__( 'Training type', 'icisb-child' ) => $icisb_child_item['type']['name'],
		__( 'Delivery mode', 'icisb-child' ) => implode( ' / ', array_intersect_key( $icisb_child_labels, array_flip( $icisb_child_item['modes'] ) ) ),
		__( 'Duration', 'icisb-child' )      => $icisb_child_item['duration'],
		__( 'Fee', 'icisb-child' )           => trim( icisb_child_fee( $icisb_child_item['fee'] ) . "\n" . $icisb_child_item['fee']['note'] ),
	),
	'strlen'
);
?>
<div class="icisb-programme-page icisb-wrap">
	<div class="icisb-prose">
		<?php
		if ( $icisb_child_item['image_id'] && icisb_child_image_is_approved( $icisb_child_item['image_id'] ) ) {
			echo wp_get_attachment_image( $icisb_child_item['image_id'], 'large', false, array( 'class' => 'icisb-prose__image' ) );
		}

		the_content();
		?>

		<?php if ( $icisb_child_item['objectives'] ) : ?>
			<h2><?php esc_html_e( 'Objectives', 'icisb-child' ); ?></h2>
			<ul>
				<?php foreach ( $icisb_child_item['objectives'] as $icisb_child_objective ) : ?>
					<li><?php echo esc_html( $icisb_child_objective ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $icisb_child_item['sessions'] ) : ?>
			<h2><?php esc_html_e( 'Sessions', 'icisb-child' ); ?></h2>
			<ul class="icisb-sessions">
				<?php foreach ( $icisb_child_item['sessions'] as $icisb_child_session ) : ?>
					<?php
					$icisb_child_mode  = isset( $icisb_child_labels[ $icisb_child_session['mode'] ] ) ? $icisb_child_labels[ $icisb_child_session['mode'] ] : '';
					$icisb_child_place = implode( ', ', array_unique( array_filter( array( $icisb_child_session['venue'], $icisb_child_mode ) ) ) );
					?>
					<li>
						<strong><?php echo esc_html( icisb_child_session_dates( $icisb_child_session ) ); ?></strong>
						<span><?php echo esc_html( $icisb_child_place ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<aside class="icisb-programme-page__facts icisb-card" aria-label="<?php esc_attr_e( 'Programme details', 'icisb-child' ); ?>">
		<div class="icisb-card__body">
			<?php if ( $icisb_child_item['is_sample'] ) : ?>
				<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
			<?php endif; ?>
			<?php if ( $icisb_child_item['hrd_claimable'] ) : ?>
				<span class="icisb-badge icisb-badge--hrd"><?php esc_html_e( 'HRD Corp Claimable', 'icisb-child' ); ?></span>
			<?php endif; ?>
			<?php if ( $icisb_child_facts ) : ?>
				<dl class="icisb-facts">
					<?php foreach ( $icisb_child_facts as $icisb_child_label => $icisb_child_value ) : ?>
						<div>
							<dt><?php echo esc_html( $icisb_child_label ); ?></dt>
							<dd><?php echo nl2br( esc_html( $icisb_child_value ) ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<div class="icisb-card__actions">
				<?php if ( $icisb_child_item['registration_open'] && $icisb_child_item['register_url'] ) : ?>
					<a class="icisb-btn icisb-btn--gold" href="<?php echo esc_url( $icisb_child_item['register_url'] ); ?>"><?php esc_html_e( 'Register Now', 'icisb-child' ); ?></a>
				<?php endif; ?>
				<?php if ( $icisb_child_item['brochure_url'] ) : ?>
					<a class="icisb-btn icisb-btn--outline" href="<?php echo esc_url( $icisb_child_item['brochure_url'] ); ?>"><?php esc_html_e( 'Download Brochure', 'icisb-child' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</aside>
</div>
