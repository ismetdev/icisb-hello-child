<?php
/**
 * Page not found.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-page">
	<?php get_template_part( 'template-parts/page/header', null, array( 'title' => __( 'Page not found', 'icisb-child' ) ) ); ?>
	<div class="icisb-prose icisb-wrap">
		<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'icisb-search-404' ) ); ?>
		<p><a class="icisb-btn icisb-btn--navy" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'icisb-child' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
