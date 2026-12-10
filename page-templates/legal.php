<?php
/**
 * Template Name: ICISB Legal
 *
 * For Privacy Policy, Terms and the PDPA notice. Narrow reading width, a table of
 * contents from the h2 headings, the last updated date, and a print friendly view.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="icisb-page icisb-legal">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/page/header', null, array( 'title' => get_the_title() ) );

		$icisb_child_privacy = is_page( 'privacy-policy' ) || (int) get_option( 'wp_page_for_privacy_policy' ) === get_the_ID();
		$icisb_child_body    = icisb_child_toc( apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core filter.
		?>
		<div class="icisb-legal__wrap icisb-wrap">
			<?php if ( $icisb_child_privacy && ! icisb_child_site_details()['privacy_approved'] ) : ?>
				<p class="icisb-notice icisb-notice--warning"><?php esc_html_e( 'Needs legal approval', 'icisb-child' ); ?></p>
			<?php endif; ?>

			<p class="icisb-legal__meta">
				<?php
				/* translators: %s: date. */
				printf( esc_html__( 'Last updated: %s', 'icisb-child' ), '<time datetime="' . esc_attr( get_the_modified_date( 'c' ) ) . '">' . esc_html( get_the_modified_date() ) . '</time>' );
				?>
				<button type="button" class="icisb-legal__print icisb-btn icisb-btn--outline icisb-btn--small" data-icisb-print hidden><?php esc_html_e( 'Print this page', 'icisb-child' ); ?></button>
			</p>

			<?php if ( count( $icisb_child_body['items'] ) > 1 ) : ?>
				<nav class="icisb-legal__toc" aria-labelledby="icisb-toc-title">
					<h2 id="icisb-toc-title"><?php esc_html_e( 'On this page', 'icisb-child' ); ?></h2>
					<ol>
						<?php foreach ( $icisb_child_body['items'] as $icisb_child_entry ) : ?>
							<li><a href="#<?php echo esc_attr( $icisb_child_entry['id'] ); ?>"><?php echo esc_html( $icisb_child_entry['text'] ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>

			<div class="icisb-prose">
				<?php echo wp_kses_post( $icisb_child_body['html'] ); ?>
			</div>
		</div>
		<?php
	}
	?>
</main>
<?php
get_footer();
