<?php
/**
 * One service pillar card. Data comes from services.php.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<article class="icisb-pillar icisb-card icisb-card--<?php echo esc_attr( $args['tone'] ); ?>" id="<?php echo esc_attr( $args['id'] ); ?>">
	<?php icisb_child_photo( 'service-' . $args['id'], 'icisb-pillar__photo' ); ?>
	<div class="icisb-card__body">
		<div class="icisb-pillar__head">
			<span class="icisb-pillar__number" aria-hidden="true"><?php echo esc_html( $args['number'] ); ?></span>
			<span class="icisb-pillar__icon"><?php icisb_child_icon( $args['icon'] ); ?></span>
			<?php if ( ! empty( $args['badge'] ) ) : ?>
				<span class="icisb-badge icisb-pillar__badge"><?php echo esc_html( $args['badge'] ); ?></span>
			<?php endif; ?>
		</div>
		<h3 class="icisb-pillar__title"><?php echo esc_html( $args['title'] ); ?></h3>
		<p class="icisb-pillar__tagline"><?php echo esc_html( $args['tagline'] ); ?></p>
		<p><?php echo esc_html( $args['text'] ); ?></p>
		<ul class="icisb-pillar__points">
			<?php foreach ( $args['points'] as $icisb_child_point ) : ?>
				<li><?php echo esc_html( $icisb_child_point ); ?></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( ! empty( $args['note'] ) ) : ?>
			<p class="icisb-fine"><?php echo esc_html( $args['note'] ); ?></p>
		<?php endif; ?>
		<div class="icisb-card__actions">
			<a class="icisb-btn icisb-btn--gold icisb-btn--arrow" href="<?php echo esc_url( $args['url'] ); ?>"><?php echo esc_html( $args['button'] ); ?></a>
		</div>
	</div>
</article>
