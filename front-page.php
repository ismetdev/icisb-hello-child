<?php
/**
 * Front page. The homepage is built in Elementor, so this prints its content only.
 * The hero slider heading is the page h1.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-home">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</main>
<?php
get_footer();
