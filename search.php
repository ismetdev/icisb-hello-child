<?php
/**
 * Search results, grouped: Programmes, Services, News, Pages. People are not searchable.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();

$icisb_child_words  = get_search_query( false );
$icisb_child_groups = array(
	array(
		'id'    => 'programmes',
		'title' => __( 'Programmes', 'icisb-child' ),
		'types' => array( 'icisb_programme' ),
	),
	array(
		'id'    => 'services',
		'title' => __( 'Services', 'icisb-child' ),
		'types' => array( 'icisb_consultancy', 'icisb_corporate' ),
	),
	array(
		'id'    => 'news',
		'title' => __( 'News', 'icisb-child' ),
		'types' => array( 'post' ),
	),
	array(
		'id'    => 'pages',
		'title' => __( 'Pages', 'icisb-child' ),
		'types' => array( 'page' ),
	),
);
$icisb_child_found  = 0;
$icisb_child_output = array();

if ( '' !== trim( $icisb_child_words ) ) {
	foreach ( $icisb_child_groups as $icisb_child_group ) {
		$icisb_child_types = array_values( array_filter( $icisb_child_group['types'], 'post_type_exists' ) );

		if ( ! $icisb_child_types ) {
			continue;
		}

		$icisb_child_query = new WP_Query(
			array(
				's'                   => $icisb_child_words,
				'post_type'           => $icisb_child_types,
				'post_status'         => 'publish',
				'posts_per_page'      => 10, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);

		if ( $icisb_child_query->have_posts() ) {
			$icisb_child_found   += $icisb_child_query->post_count;
			$icisb_child_output[] = array(
				'group' => $icisb_child_group,
				'posts' => $icisb_child_query->posts,
			);
		}
	}
}
?>
<main id="content" class="icisb-page">
	<?php
	/* translators: %s: search words. */
	get_template_part( 'template-parts/page/header', null, array( 'title' => sprintf( __( 'Search results for “%s”', 'icisb-child' ), $icisb_child_words ) ) );
	?>
	<div class="icisb-prose icisb-wrap">
		<?php get_template_part( 'template-parts/page/search', null, array( 'id' => 'icisb-search-page' ) ); ?>

		<?php if ( $icisb_child_found ) : ?>
			<?php foreach ( $icisb_child_output as $icisb_child_block ) : ?>
				<section class="icisb-results-group" aria-labelledby="results-<?php echo esc_attr( $icisb_child_block['group']['id'] ); ?>">
					<h2 id="results-<?php echo esc_attr( $icisb_child_block['group']['id'] ); ?>"><?php echo esc_html( $icisb_child_block['group']['title'] ); ?></h2>
					<ul class="icisb-results">
						<?php foreach ( $icisb_child_block['posts'] as $icisb_child_post ) : ?>
							<li>
								<h3><a href="<?php echo esc_url( get_permalink( $icisb_child_post ) ); ?>"><?php echo esc_html( get_the_title( $icisb_child_post ) ); ?></a></h3>
								<p><?php echo esc_html( wp_trim_words( icisb_child_result_summary( $icisb_child_post ), 30 ) ); ?></p>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No results found.', 'icisb-child' ); ?></p>
			<p>
				<a class="icisb-btn icisb-btn--outline" href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php esc_html_e( 'Programmes', 'icisb-child' ); ?></a>
				<a class="icisb-btn icisb-btn--outline" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'icisb-child' ); ?></a>
			</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
