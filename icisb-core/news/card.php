<?php
/**
 * News card. Event posts show a date badge.
 *
 * Args: post (WP_Post), event (event item or null), image_id (0 unless approved).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_post  = $args['post'];
$icisb_child_event = $args['event'];
?>
<article class="icisb-news icisb-card icisb-card--lift">
	<?php
	if ( $args['image_id'] ) {
		echo wp_get_attachment_image( $args['image_id'], 'medium_large', false, array( 'class' => 'icisb-news__image' ) );
	} else {
		echo '<span class="icisb-news__image icisb-news__image--empty" aria-hidden="true"></span>';
	}
	?>
	<div class="icisb-card__body">
		<?php if ( $icisb_child_event && $icisb_child_event['is_sample'] ) : ?>
			<span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span>
		<?php endif; ?>
		<?php if ( $icisb_child_event && $icisb_child_event['start'] ) : ?>
			<p class="icisb-badge icisb-badge--date">
				<span class="screen-reader-text"><?php esc_html_e( 'Event date', 'icisb-child' ); ?>: </span>
				<strong><?php echo esc_html( mysql2date( 'j', $icisb_child_event['start'] ) ); ?></strong>
				<span><?php echo esc_html( mysql2date( 'M Y', $icisb_child_event['start'] ) ); ?></span>
			</p>
		<?php endif; ?>
		<h3 class="icisb-news__title">
			<a href="<?php echo esc_url( get_permalink( $icisb_child_post ) ); ?>"><?php echo esc_html( get_the_title( $icisb_child_post ) ); ?></a>
		</h3>
		<p class="icisb-caption"><?php echo esc_html( wp_trim_words( trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( get_the_excerpt( $icisb_child_post ) ) ) ), 18 ) ); ?></p>
		<p class="icisb-fine icisb-muted">
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $icisb_child_post ) ); ?>"><?php echo esc_html( get_the_date( '', $icisb_child_post ) ); ?></time>
		</p>
	</div>
</article>
