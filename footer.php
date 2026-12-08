<?php
/**
 * Site footer.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {
	get_template_part( 'template-parts/footer/footer' );
}

wp_footer();
?>
</body>
</html>
