<?php
/**
 * Template Name: ICISB People
 *
 * Photo, name and position, grouped. The intro is a block in the page editor.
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
		get_template_part( 'template-parts/page/header', null, array( 'title' => get_the_title() ) );
		get_template_part( 'template-parts/page/content' );

		if ( icisb_child_has_plugin() ) {
			get_template_part( 'template-parts/page/people' );
		} else {
			get_template_part( 'template-parts/page/unavailable' );
		}
	}
	?>
</main>
<?php
get_footer();
