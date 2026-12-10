<?php
/**
 * Single corporate training offer.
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
		get_template_part( 'template-parts/service/single', null, array( 'item' => icisb_child_service( get_the_ID() ) ) );
	}
	?>
</main>
<?php
get_footer();
