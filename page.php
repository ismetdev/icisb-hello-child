<?php
/**
 * Default page: block editor or free Elementor content.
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

		// Elementor's "Hide title" page setting uses this parent theme filter.
		if ( apply_filters( 'hello_elementor_page_title', true ) ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			get_template_part( 'template-parts/page/header', null, array( 'title' => get_the_title() ) );
		}

		$icisb_child_privacy = is_page( 'privacy-policy' ) || (int) get_option( 'wp_page_for_privacy_policy' ) === get_the_ID();

		if ( $icisb_child_privacy && ! icisb_child_site_details()['privacy_approved'] ) {
			printf( '<div class="icisb-wrap"><p class="icisb-notice icisb-notice--warning">%s</p></div>', esc_html__( 'Needs legal approval', 'icisb-child' ) );
		}

		get_template_part( 'template-parts/page/content' );
	}
	?>
</main>
<?php
get_footer();
