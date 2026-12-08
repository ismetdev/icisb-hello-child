<?php
/**
 * Single post, with event details when the post is an event.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-page">
	<?php
	while ( have_posts() ) :
		the_post();

		$icisb_child_event = icisb_child_post_event( get_the_ID() );
		$icisb_child_image = (int) get_post_thumbnail_id();
		?>
		<article <?php post_class(); ?>>
			<?php get_template_part( 'template-parts/page/header', null, array( 'title' => get_the_title() ) ); ?>
			<div class="icisb-prose icisb-wrap">
				<p class="icisb-post-meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<?php the_category(); ?>
				</p>

				<?php
				if ( $icisb_child_event ) {
					get_template_part( 'template-parts/page/event-facts', null, array( 'event' => $icisb_child_event ) );
				}

				if ( $icisb_child_image && icisb_child_image_is_approved( $icisb_child_image ) ) {
					echo wp_get_attachment_image( $icisb_child_image, 'large', false, array( 'class' => 'icisb-prose__image' ) );
				}

				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
