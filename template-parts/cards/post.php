<?php
/**
 * News card. Args: post (WP_Post), heading (h2 or h3, default h3).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_post  = $args['post'];
$icisb_child_image = (int) get_post_thumbnail_id( $icisb_child_post );
$icisb_child_event = icisb_child_post_event( $icisb_child_post->ID );
$icisb_child_tag   = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
?>
<article class="icisb-news icisb-card icisb-card--lift">
	<?php
	if ( $icisb_child_image && icisb_child_image_is_approved( $icisb_child_image ) ) {
		echo wp_get_attachment_image( $icisb_child_image, 'medium_large', false, array( 'class' => 'icisb-news__image' ) );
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
		<<?php echo tag_escape( $icisb_child_tag ); ?> class="icisb-news__title">
			<a href="<?php echo esc_url( get_permalink( $icisb_child_post ) ); ?>"><?php echo esc_html( get_the_title( $icisb_child_post ) ); ?></a>
		</<?php echo tag_escape( $icisb_child_tag ); ?>>
		<p class="icisb-caption"><?php echo esc_html( wp_trim_words( get_the_excerpt( $icisb_child_post ), 18 ) ); ?></p>
		<p class="icisb-fine icisb-muted">
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $icisb_child_post ) ); ?>"><?php echo esc_html( get_the_date( '', $icisb_child_post ) ); ?></time>
		</p>
	</div>
</article>
