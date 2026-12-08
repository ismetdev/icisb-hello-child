<?php
/**
 * Template Name: ICISB Calendar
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
			get_template_part( 'template-parts/calendar/month' );
		} else {
			get_template_part( 'template-parts/page/unavailable' );
		}
	}
	?>
</main>
<?php
get_footer();
