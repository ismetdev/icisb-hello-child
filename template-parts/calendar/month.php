<?php
/**
 * One month: a grid on wide screens and a list on narrow screens.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

global $wp_locale;

$icisb_child_month  = icisb_child_calendar_month();
$icisb_child_events = icisb_child_events(
	array(
		'from' => $icisb_child_month->format( 'Y-m-01' ),
		'to'   => $icisb_child_month->format( 'Y-m-t' ),
	)
);
$icisb_child_days   = icisb_child_events_by_day( $icisb_child_events, $icisb_child_month );
$icisb_child_label  = wp_date( 'F Y', $icisb_child_month->getTimestamp() );
$icisb_child_start  = (int) get_option( 'start_of_week' );
$icisb_child_blank  = ( (int) $icisb_child_month->format( 'w' ) - $icisb_child_start + 7 ) % 7;
$icisb_child_last   = (int) $icisb_child_month->format( 't' );
$icisb_child_cells  = (int) ceil( ( $icisb_child_blank + $icisb_child_last ) / 7 ) * 7;
$icisb_child_url    = static function ( $modify ) use ( $icisb_child_month ) {
	return add_query_arg( 'month', $icisb_child_month->modify( $modify )->format( 'Y-m' ), get_permalink() );
};
?>
<section class="icisb-calendar icisb-wrap" aria-labelledby="icisb-calendar-title">
	<div class="icisb-calendar__nav">
		<a class="icisb-btn icisb-btn--outline icisb-btn--small" rel="nofollow" href="<?php echo esc_url( $icisb_child_url( '-1 month' ) ); ?>"><?php esc_html_e( 'Previous month', 'icisb-child' ); ?></a>
		<h2 id="icisb-calendar-title"><?php echo esc_html( $icisb_child_label ); ?></h2>
		<a class="icisb-btn icisb-btn--outline icisb-btn--small" rel="nofollow" href="<?php echo esc_url( $icisb_child_url( '+1 month' ) ); ?>"><?php esc_html_e( 'Next month', 'icisb-child' ); ?></a>
	</div>

	<?php if ( ! $icisb_child_events ) : ?>
		<p class="icisb-notice"><?php esc_html_e( 'There are no events this month.', 'icisb-child' ); ?></p>
	<?php endif; ?>

	<table class="icisb-calendar__grid">
		<caption class="screen-reader-text"><?php echo esc_html( $icisb_child_label ); ?></caption>
		<thead>
			<tr>
				<?php for ( $icisb_child_i = 0; $icisb_child_i < 7; $icisb_child_i++ ) : ?>
					<?php $icisb_child_weekday = $wp_locale->get_weekday( ( $icisb_child_start + $icisb_child_i ) % 7 ); ?>
					<th scope="col"><abbr title="<?php echo esc_attr( $icisb_child_weekday ); ?>"><?php echo esc_html( $wp_locale->get_weekday_abbrev( $icisb_child_weekday ) ); ?></abbr></th>
				<?php endfor; ?>
			</tr>
		</thead>
		<tbody>
			<tr>
				<?php for ( $icisb_child_cell = 0; $icisb_child_cell < $icisb_child_cells; $icisb_child_cell++ ) : ?>
					<?php
					if ( $icisb_child_cell && 0 === $icisb_child_cell % 7 ) {
						echo '</tr><tr>';
					}
					$icisb_child_day = $icisb_child_cell - $icisb_child_blank + 1;
					?>
					<td>
						<?php if ( $icisb_child_day >= 1 && $icisb_child_day <= $icisb_child_last ) : ?>
							<span class="icisb-calendar__day"><?php echo (int) $icisb_child_day; ?></span>
							<?php if ( isset( $icisb_child_days[ $icisb_child_day ] ) ) : ?>
								<ul>
									<?php foreach ( $icisb_child_days[ $icisb_child_day ] as $icisb_child_event ) : ?>
										<li><a href="<?php echo esc_url( $icisb_child_event['url'] ); ?>"><?php echo esc_html( $icisb_child_event['title'] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						<?php endif; ?>
					</td>
				<?php endfor; ?>
			</tr>
		</tbody>
	</table>

	<ul class="icisb-calendar__list">
		<?php foreach ( $icisb_child_events as $icisb_child_event ) : ?>
			<li class="icisb-card">
				<div class="icisb-card__body">
					<?php if ( $icisb_child_event['is_sample'] ) : ?>
						<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
					<?php endif; ?>
					<h3><a href="<?php echo esc_url( $icisb_child_event['url'] ); ?>"><?php echo esc_html( $icisb_child_event['title'] ); ?></a></h3>
					<p class="icisb-caption"><?php echo esc_html( implode( ', ', array_filter( array( icisb_child_session_dates( $icisb_child_event ), $icisb_child_event['time'], $icisb_child_event['venue'] ) ) ) ); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
