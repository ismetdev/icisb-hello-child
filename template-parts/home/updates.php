<?php
/**
 * Home section 6b: latest updates. Hidden when there are no posts.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_posts = get_posts(
	array(
		'numberposts'         => 3,
		'post_status'         => 'publish',
		'has_password'        => false,
		'ignore_sticky_posts' => true,
	)
);

if ( ! $icisb_child_posts ) {
	return;
}

$icisb_child_blog = (int) get_option( 'page_for_posts' );
?>
<section class="icisb-updates icisb-section" aria-labelledby="icisb-updates-title">
	<div class="icisb-wrap">
		<div class="icisb-updates__head">
			<div>
				<p class="icisb-eyebrow"><?php esc_html_e( 'News & Events', 'icisb-child' ); ?></p>
				<h2 id="icisb-updates-title"><?php esc_html_e( 'Latest Updates', 'icisb-child' ); ?></h2>
			</div>
			<a class="icisb-btn icisb-btn--navy icisb-btn--small icisb-btn--arrow" href="<?php echo esc_url( $icisb_child_blog ? get_permalink( $icisb_child_blog ) : home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'View All', 'icisb-child' ); ?></a>
		</div>
		<div class="icisb-updates__grid">
			<?php
			foreach ( $icisb_child_posts as $icisb_child_post ) {
				get_template_part( 'template-parts/cards/post', null, array( 'post' => $icisb_child_post ) );
			}
			?>
		</div>
	</div>
</section>
