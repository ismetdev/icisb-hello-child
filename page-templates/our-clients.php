<?php
/**
 * Template Name: ICISB Our Clients
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-page">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part(
			'template-parts/page/header',
			null,
			array(
				'eyebrow' => __( 'Our Clients and Strategic Partners', 'icisb-child' ),
				'title'   => __( 'Building Partnerships. Creating Lasting Impact.', 'icisb-child' ),
			)
		);
		get_template_part( 'template-parts/page/content' );

		if ( icisb_child_has_plugin() ) {
			get_template_part( 'template-parts/page/partners-by-sector' );
		} else {
			get_template_part( 'template-parts/page/unavailable' );
		}
	}
	?>
</main>
<?php
get_footer();
