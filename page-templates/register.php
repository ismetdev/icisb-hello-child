<?php
/**
 * Template Name: ICISB Register
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-page">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/page/header', null, array( 'title' => get_the_title() ) );
		get_template_part( 'template-parts/page/content' );

		$icisb_child_fields = icisb_child_form_schema( 'register' );
		$icisb_child_closed = $icisb_child_fields && 'programme' === $icisb_child_fields[0]['name'] && ! $icisb_child_fields[0]['options'];

		if ( ! icisb_child_has_plugin() ) {
			get_template_part( 'template-parts/page/unavailable' );
		}
		?>
		<div class="icisb-form-page icisb-wrap">
			<?php
			if ( $icisb_child_closed ) {
				printf( '<p class="icisb-notice">%s</p>', esc_html__( 'Registration is not open for any programme at the moment.', 'icisb-child' ) );
			} else {
				get_template_part(
					'template-parts/forms/form',
					null,
					array(
						'form'   => 'register',
						'submit' => __( 'Register Now', 'icisb-child' ),
					)
				);
			}
			?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
