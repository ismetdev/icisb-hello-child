<?php
/**
 * Search results.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-page">
	<?php
	/* translators: %s: search words. */
	$icisb_child_title = sprintf( __( 'Search results for “%s”', 'icisb-child' ), get_search_query( false ) );

	get_template_part( 'template-parts/page/header', null, array( 'title' => $icisb_child_title ) );
	?>
	<div class="icisb-prose icisb-wrap">
		<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'icisb-search-page' ) ); ?>

		<?php if ( have_posts() ) : ?>
			<ul class="icisb-results">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<h2><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination( array( 'class' => 'icisb-pagination' ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No results found.', 'icisb-child' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
