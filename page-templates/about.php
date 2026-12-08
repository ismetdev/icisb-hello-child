<?php
/**
 * Template Name: ICISB About
 *
 * Vision, Mission and Leadership are blocks in the page editor.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_values = array(
	'award'  => __( 'Integrity', 'icisb-child' ),
	'link'   => __( 'Collaborative', 'icisb-child' ),
	'users'  => __( 'Customer-focused', 'icisb-child' ),
	'target' => __( 'Excellence', 'icisb-child' ),
);

get_header();
?>
<main id="content" class="icisb-page">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part(
			'template-parts/page/header',
			null,
			array(
				'eyebrow' => get_the_title(),
				'title'   => __( 'Bridging Expertise with Opportunities', 'icisb-child' ),
			)
		);
		?>
		<div class="icisb-prose icisb-wrap">
			<p><?php esc_html_e( 'At IIUM Consultancy and Innovation Sdn. Bhd., we believe that knowledge creates opportunities, expertise drives transformation, and collaboration builds sustainable success. Through our consultancy services, professional training programmes, and strategic partnerships, we provide practical and impactful solutions to meet the evolving needs of organisations across various industries.', 'icisb-child' ); ?></p>
		</div>

		<?php get_template_part( 'template-parts/page/content' ); ?>

		<section class="icisb-core-values icisb-section icisb-section--parchment" aria-labelledby="icisb-values-title">
			<div class="icisb-wrap">
				<h2 id="icisb-values-title"><?php esc_html_e( 'Core Values', 'icisb-child' ); ?></h2>
				<ul class="icisb-tiles">
					<?php foreach ( $icisb_child_values as $icisb_child_icon_name => $icisb_child_value ) : ?>
						<li>
							<span class="icisb-tiles__icon"><?php icisb_child_icon( $icisb_child_icon_name ); ?></span>
							<?php echo esc_html( $icisb_child_value ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
