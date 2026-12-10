<?php
/**
 * One month: a grid and a list. The theme can hide one of them with CSS.
 *
 * Args: label, prev_url, next_url, events, days (day number => events), weekdays
 * (name, short), blank (empty cells before day 1), last (days in the month), cells.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="icisb-calendar" aria-labelledby="icisb-calendar-title">
	<div class="icisb-calendar__nav">
		<a class="icisb-btn icisb-btn--outline icisb-btn--small" rel="nofollow" href="<?php echo esc_url( $args['prev_url'] ); ?>"><?php esc_html_e( 'Previous month', 'icisb-child' ); ?></a>
		<h2 id="icisb-calendar-title"><?php echo esc_html( $args['label'] ); ?></h2>
		<a class="icisb-btn icisb-btn--outline icisb-btn--small" rel="nofollow" href="<?php echo esc_url( $args['next_url'] ); ?>"><?php esc_html_e( 'Next month', 'icisb-child' ); ?></a>
	</div>

	<?php if ( ! $args['events'] ) : ?>
		<p class="icisb-notice"><?php esc_html_e( 'There are no events this month.', 'icisb-child' ); ?></p>
	<?php endif; ?>

	<table class="icisb-calendar__grid">
		<caption class="screen-reader-text"><?php echo esc_html( $args['label'] ); ?></caption>
		<thead>
			<tr>
				<?php foreach ( $args['weekdays'] as $icisb_child_weekday ) : ?>
					<th scope="col"><abbr title="<?php echo esc_attr( $icisb_child_weekday['name'] ); ?>"><?php echo esc_html( $icisb_child_weekday['short'] ); ?></abbr></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<tr>
				<?php for ( $icisb_child_cell = 0; $icisb_child_cell < $args['cells']; $icisb_child_cell++ ) : ?>
					<?php
					if ( $icisb_child_cell && 0 === $icisb_child_cell % 7 ) {
						echo '</tr><tr>';
					}
					$icisb_child_day = $icisb_child_cell - $args['blank'] + 1;
					?>
					<td>
						<?php if ( $icisb_child_day >= 1 && $icisb_child_day <= $args['last'] ) : ?>
							<span class="icisb-calendar__day"><?php echo (int) $icisb_child_day; ?></span>
							<?php if ( isset( $args['days'][ $icisb_child_day ] ) ) : ?>
								<ul>
									<?php foreach ( $args['days'][ $icisb_child_day ] as $icisb_child_event ) : ?>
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

	<?php if ( $args['events'] ) : ?>
		<ul class="icisb-calendar__list">
			<?php foreach ( $args['events'] as $icisb_child_event ) : ?>
				<li class="icisb-card">
					<div class="icisb-card__body">
						<?php if ( $icisb_child_event['is_sample'] ) : ?>
							<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
						<?php endif; ?>
						<h3><a href="<?php echo esc_url( $icisb_child_event['url'] ); ?>"><?php echo esc_html( $icisb_child_event['title'] ); ?></a></h3>
						<p class="icisb-caption"><?php echo esc_html( implode( ', ', array_filter( array( icisb_format_session_dates( $icisb_child_event ), $icisb_child_event['time'], $icisb_child_event['venue'] ) ) ) ); ?></p>
						<?php if ( ! empty( $icisb_child_event['register_url'] ) ) : ?>
							<p><a href="<?php echo esc_url( $icisb_child_event['register_url'] ); ?>"><?php esc_html_e( 'Register', 'icisb-child' ); ?></a></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
