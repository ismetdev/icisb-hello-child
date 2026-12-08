<?php
/**
 * Template Name: ICISB Home
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-home">
	<?php
	foreach ( array( 'banner', 'about', 'services', 'training', 'why', 'partners', 'updates', 'contact' ) as $icisb_child_section ) {
		get_template_part( 'template-parts/home/' . $icisb_child_section );
	}
	?>
</main>
<?php
get_footer();
