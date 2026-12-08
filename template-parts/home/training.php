<?php
/**
 * Home section 4: featured training programmes. Hidden when there are none.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_query    = array(
	'featured' => true,
	'per_page' => 8,
);
$icisb_child_featured = icisb_child_programmes( $icisb_child_query );

if ( ! $icisb_child_featured['items'] ) {
	return;
}

$icisb_child_filters = icisb_child_filter_request();
$icisb_child_items   = $icisb_child_filters
	? icisb_child_programmes( $icisb_child_query + $icisb_child_filters )['items']
	: $icisb_child_featured['items'];
$icisb_child_count   = count( $icisb_child_items );
?>
<section class="icisb-training icisb-section" id="training" aria-labelledby="icisb-training-title">
	<div class="icisb-wrap">
		<p class="icisb-eyebrow"><?php esc_html_e( 'Featured Training Programmes', 'icisb-child' ); ?></p>
		<h2 class="icisb-title-display" id="icisb-training-title"><?php esc_html_e( 'Upskill Today. Lead Tomorrow.', 'icisb-child' ); ?></h2>
		<p class="icisb-training__intro"><?php esc_html_e( 'Discover industry-relevant training programmes designed to strengthen professional Competencies and prepare your workforce for tomorrow’s challenges.', 'icisb-child' ); ?></p>

		<div class="icisb-training__toolbar">
			<?php
			get_template_part(
				'template-parts/forms/programme-filters',
				null,
				array(
					'action'  => home_url( '/#training' ),
					'results' => 'icisb-training-results',
					'filters' => $icisb_child_filters,
				)
			);
			?>
			<a class="icisb-btn icisb-btn--navy icisb-btn--arrow" href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php esc_html_e( 'View All Training Programmes', 'icisb-child' ); ?></a>
		</div>

		<p class="screen-reader-text" role="status" data-icisb-status></p>

		<div id="icisb-training-results" data-status="<?php /* translators: %d: number of programmes. */ echo esc_attr( sprintf( _n( '%d programme shown', '%d programmes shown', $icisb_child_count, 'icisb-child' ), $icisb_child_count ) ); ?>">
			<?php if ( $icisb_child_items ) : ?>
				<div class="icisb-programmes">
					<?php
					foreach ( $icisb_child_items as $icisb_child_item ) {
						get_template_part( 'template-parts/cards/programme', null, $icisb_child_item + array( 'show_month' => isset( $icisb_child_filters['month'] ) ? $icisb_child_filters['month'] : '' ) );
					}
					?>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'No programmes match these filters.', 'icisb-child' ); ?>
					<a href="<?php echo esc_url( home_url( '/#training' ) ); ?>" data-icisb-clear><?php esc_html_e( 'Clear filters', 'icisb-child' ); ?></a>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
