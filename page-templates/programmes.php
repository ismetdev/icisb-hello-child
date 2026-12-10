<?php
/**
 * Template Name: ICISB Programmes
 *
 * The intro and the download files are blocks in the page editor.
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
			echo do_shortcode( '[icisb_programmes filters="1" per_page="12"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the plugin.
		} else {
			get_template_part( 'template-parts/page/unavailable' );
		}
	}
	?>
</main>
<?php
get_footer();
