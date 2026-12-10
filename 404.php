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
		<?php get_template_part( 'template-parts/page/search', null, array( 'id' => 'icisb-search-404' ) ); ?>
		<p><?php esc_html_e( 'The page you wanted is not here. It may have moved. Try the search above, or go to one of these pages.', 'icisb-child' ); ?></p>
		<p class="icisb-actions">
			<a class="icisb-btn icisb-btn--navy" href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php esc_html_e( 'Programmes', 'icisb-child' ); ?></a>
			<a class="icisb-btn icisb-btn--navy" href="<?php echo esc_url( home_url( '/consultancy/' ) ); ?>"><?php esc_html_e( 'Consultancy', 'icisb-child' ); ?></a>
			<a class="icisb-btn icisb-btn--navy" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'icisb-child' ); ?></a>
			<a class="icisb-btn icisb-btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'icisb-child' ); ?></a>
		</p>
	</div>
</main>
<?php
get_footer();
