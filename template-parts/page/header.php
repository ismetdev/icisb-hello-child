<?php
/**
 * Page header. Args: title, eyebrow (optional), lead (optional).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="icisb-page-header">
	<div class="icisb-wrap">
		<?php
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<nav class="icisb-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'icisb-child' ) . '">', '</nav>' );
		}
		?>
		<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
			<p class="icisb-eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1><?php echo esc_html( $args['title'] ); ?></h1>
		<?php if ( ! empty( $args['lead'] ) ) : ?>
			<p class="icisb-page-header__lead"><?php echo esc_html( $args['lead'] ); ?></p>
		<?php endif; ?>
	</div>
</header>
