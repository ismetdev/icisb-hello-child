<?php
/**
 * Hub page of a service type. Args: type (consultancy or corporate).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_corporate = 'corporate' === $args['type'];
$icisb_child_title     = $icisb_child_corporate ? __( 'Corporate Training', 'icisb-child' ) : __( 'Consultancy Services', 'icisb-child' );
$icisb_child_intro     = $icisb_child_corporate
	? __( 'Tailored training solutions for your organisation, delivered where and how your team needs them.', 'icisb-child' )
	: __( 'Strategic consultancy and advisory services that help organisations address challenges and achieve sustainable growth.', 'icisb-child' );
?>
<main id="content" class="icisb-page">
	<?php
	get_template_part(
		'template-parts/page/header',
		null,
		array(
			'title' => $icisb_child_title,
			'lead'  => $icisb_child_intro,
		)
	);

	if ( ! icisb_child_has_plugin() ) {
		get_template_part( 'template-parts/page/unavailable' );
	} else {
		?>
		<section class="icisb-svc__section icisb-wrap" aria-labelledby="svc-hub-list">
			<h2 class="screen-reader-text" id="svc-hub-list"><?php echo esc_html( $icisb_child_corporate ? __( 'Our training offers', 'icisb-child' ) : __( 'Our services', 'icisb-child' ) ); ?></h2>
			<?php
			$icisb_child_list = do_shortcode( '[icisb_services type="' . esc_attr( $args['type'] ) . '" limit="48"]' );

			if ( '' === trim( $icisb_child_list ) ) {
				echo '<p>' . esc_html__( 'No services are listed yet.', 'icisb-child' ) . '</p>';
			} else {
				echo $icisb_child_list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the plugin and the card template.
			}
			?>
		</section>
		<?php if ( $icisb_child_corporate ) : ?>
			<section class="icisb-svc__section icisb-svc__section--tint" id="corporate-form-section" aria-labelledby="svc-hub-form">
				<div class="icisb-wrap">
					<h2 id="svc-hub-form"><?php esc_html_e( 'Request a corporate training proposal', 'icisb-child' ); ?></h2>
					<?php echo do_shortcode( '[icisb_form form="corporate"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the plugin. ?>
				</div>
			</section>
		<?php endif; ?>
		<?php
	}
	?>
</main>
