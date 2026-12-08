<?php
/**
 * All programmes with filters and pages. The address uses prog_page, because
 * WordPress redirects "paged" on a static page.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_filters = icisb_child_filter_request();
// Public, read-only paging. No nonce, so pages stay cacheable.
$icisb_child_page   = isset( $_GET['prog_page'] ) ? max( 1, absint( $_GET['prog_page'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$icisb_child_result = icisb_child_programmes(
	$icisb_child_filters + array(
		'per_page' => 12,
		'paged'    => $icisb_child_page,
	)
);
$icisb_child_total  = (int) $icisb_child_result['total'];
$icisb_child_base   = get_permalink();

foreach ( $icisb_child_filters as $icisb_child_key => $icisb_child_value ) {
	$icisb_child_base = add_query_arg( 'prog_' . $icisb_child_key, $icisb_child_value, $icisb_child_base );
}
?>
<section class="icisb-programme-list icisb-wrap" aria-labelledby="icisb-list-title">
	<h2 class="screen-reader-text" id="icisb-list-title"><?php esc_html_e( 'Training programmes', 'icisb-child' ); ?></h2>
	<?php
	get_template_part(
		'template-parts/forms/programme-filters',
		null,
		array(
			'action'  => get_permalink(),
			'results' => 'icisb-programme-results',
			'filters' => $icisb_child_filters,
		)
	);
	?>
	<p class="screen-reader-text" role="status" data-icisb-status></p>

	<div id="icisb-programme-results" data-status="<?php /* translators: %d: number of programmes. */ echo esc_attr( sprintf( _n( '%d programme found', '%d programmes found', $icisb_child_total, 'icisb-child' ), $icisb_child_total ) ); ?>">
		<?php if ( $icisb_child_result['items'] ) : ?>
			<div class="icisb-programmes">
				<?php
				foreach ( $icisb_child_result['items'] as $icisb_child_item ) {
					get_template_part( 'template-parts/cards/programme', null, $icisb_child_item + array( 'show_month' => isset( $icisb_child_filters['month'] ) ? $icisb_child_filters['month'] : '' ) );
				}
				?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No programmes match these filters.', 'icisb-child' ); ?>
				<a href="<?php echo esc_url( get_permalink() ); ?>" data-icisb-clear><?php esc_html_e( 'Clear filters', 'icisb-child' ); ?></a>
			</p>
		<?php endif; ?>

		<?php if ( $icisb_child_result['pages'] > 1 ) : ?>
			<nav class="icisb-pagination" aria-label="<?php esc_attr_e( 'Programme pages', 'icisb-child' ); ?>">
				<div class="nav-links">
					<?php for ( $icisb_child_i = 1; $icisb_child_i <= $icisb_child_result['pages']; $icisb_child_i++ ) : ?>
						<a class="page-numbers<?php echo $icisb_child_i === $icisb_child_page ? ' current' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'prog_page', $icisb_child_i, $icisb_child_base ) ); ?>"<?php echo $icisb_child_i === $icisb_child_page ? ' aria-current="page"' : ''; ?>><?php echo esc_html( number_format_i18n( $icisb_child_i ) ); ?></a>
					<?php endfor; ?>
				</div>
			</nav>
		<?php endif; ?>
	</div>
</section>
