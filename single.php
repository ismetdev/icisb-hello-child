<?php
/**
 * Single post (news and events). The theme keeps the frame and the event block,
 * whether the body is written in the block editor or in Elementor.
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

		$icisb_child_event     = icisb_child_post_event( get_the_ID() );
		$icisb_child_image     = (int) get_post_thumbnail_id();
		$icisb_child_elementor = icisb_child_is_elementor( get_the_ID() );
		$icisb_child_category  = get_the_category();
		?>
		<article <?php post_class( 'icisb-post' ); ?>>
			<?php
			get_template_part(
				'template-parts/page/header',
				null,
				array(
					'title'   => get_the_title(),
					'eyebrow' => $icisb_child_category ? $icisb_child_category[0]->name : '',
				)
			);
			?>
			<div class="icisb-prose icisb-wrap">
				<div class="icisb-post-meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<?php the_category(); ?>
				</div>

				<?php
				if ( $icisb_child_event ) {
					get_template_part( 'template-parts/page/event-facts', null, array( 'event' => $icisb_child_event ) );
				}

				if ( $icisb_child_image && icisb_child_image_is_approved( $icisb_child_image ) ) {
					echo wp_get_attachment_image( $icisb_child_image, 'large', false, array( 'class' => 'icisb-prose__image' ) );
				}
				?>
			</div>
			<div class="<?php echo $icisb_child_elementor ? 'icisb-elementor' : 'icisb-prose icisb-wrap'; ?>">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<footer class="icisb-prose icisb-wrap icisb-post__footer">
				<?php the_tags( '<p class="icisb-tags"><span class="screen-reader-text">' . esc_html__( 'Tags', 'icisb-child' ) . ': </span>', ' ', '</p>' ); ?>
				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span class="screen-reader-text">' . esc_html__( 'Previous post', 'icisb-child' ) . ': </span>%title',
						'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next post', 'icisb-child' ) . ': </span>%title',
					)
				);
				?>
			</footer>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
