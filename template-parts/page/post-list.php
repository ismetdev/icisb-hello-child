<?php
/**
 * Post list with category chips, for the blog and archives.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_blog_id = (int) get_option( 'page_for_posts' );
$icisb_child_blog    = $icisb_child_blog_id ? get_permalink( $icisb_child_blog_id ) : home_url( '/blog/' );

if ( is_home() ) {
	$icisb_child_title = $icisb_child_blog_id ? get_the_title( $icisb_child_blog_id ) : __( 'News & Events', 'icisb-child' );
} else {
	$icisb_child_title = wp_strip_all_tags( get_the_archive_title() );
}

get_header();
?>
<main id="content" class="icisb-page">
	<?php get_template_part( 'template-parts/page/header', null, array( 'title' => $icisb_child_title ) ); ?>
	<div class="icisb-wrap">
		<nav class="icisb-chips" aria-label="<?php esc_attr_e( 'Categories', 'icisb-child' ); ?>">
			<a href="<?php echo esc_url( $icisb_child_blog ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All', 'icisb-child' ); ?></a>
			<?php
			// Every category that has posts, so new categories appear by themselves.
			foreach ( get_categories( array( 'hide_empty' => true ) ) as $icisb_child_term ) :
				if ( (int) get_option( 'default_category' ) === $icisb_child_term->term_id && 'uncategorized' === $icisb_child_term->slug ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( get_category_link( $icisb_child_term ) ); ?>"<?php echo is_category( $icisb_child_term->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $icisb_child_term->name ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( have_posts() ) : ?>
			<div class="icisb-post-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part(
						'template-parts/cards/post',
						null,
						array(
							'post'    => get_post(),
							'heading' => 'h2',
						)
					);
				}
				?>
			</div>
			<?php the_posts_pagination( array( 'class' => 'icisb-pagination' ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'There are no posts here yet.', 'icisb-child' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
