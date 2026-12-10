<?php
/**
 * People grouped by their group, in the admin's order.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_groups = array();

foreach ( icisb_child_people() as $icisb_child_person ) {
	$icisb_child_key = '' !== $icisb_child_person['group']['slug'] ? $icisb_child_person['group']['slug'] : 'other';

	if ( ! isset( $icisb_child_groups[ $icisb_child_key ] ) ) {
		$icisb_child_groups[ $icisb_child_key ] = array(
			'name'   => '' !== $icisb_child_person['group']['name'] ? $icisb_child_person['group']['name'] : __( 'Our people', 'icisb-child' ),
			'people' => array(),
		);
	}

	$icisb_child_groups[ $icisb_child_key ]['people'][] = $icisb_child_person;
}

if ( ! $icisb_child_groups ) {
	return;
}
?>
<div class="icisb-people icisb-wrap">
	<?php foreach ( $icisb_child_groups as $icisb_child_key => $icisb_child_group ) : ?>
		<section class="icisb-people__group" aria-labelledby="people-<?php echo esc_attr( $icisb_child_key ); ?>">
			<h2 id="people-<?php echo esc_attr( $icisb_child_key ); ?>"><?php echo esc_html( $icisb_child_group['name'] ); ?></h2>
			<ul class="icisb-people__grid">
				<?php foreach ( $icisb_child_group['people'] as $icisb_child_person ) : ?>
					<li class="icisb-card icisb-person">
						<?php if ( $icisb_child_person['photo_id'] ) : ?>
							<?php echo wp_get_attachment_image( $icisb_child_person['photo_id'], 'medium', false, array( 'class' => 'icisb-person__photo' ) ); ?>
						<?php endif; ?>
						<div class="icisb-card__body">
							<h3><?php echo esc_html( $icisb_child_person['name'] ); ?></h3>
							<?php if ( '' !== $icisb_child_person['position'] ) : ?>
								<p class="icisb-person__position"><?php echo esc_html( $icisb_child_person['position'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $icisb_child_person['bio'] ) : ?>
								<p class="icisb-caption"><?php echo esc_html( $icisb_child_person['bio'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $icisb_child_person['linkedin_url'] ) : ?>
								<p><a href="<?php echo esc_url( $icisb_child_person['linkedin_url'] ); ?>" rel="noopener"><?php esc_html_e( 'LinkedIn', 'icisb-child' ); ?><span class="screen-reader-text">: <?php echo esc_html( $icisb_child_person['name'] ); ?></span></a></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endforeach; ?>
</div>
