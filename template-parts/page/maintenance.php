<?php
/**
 * Maintenance page. Plain on purpose: no menu, no footer, no plugin output.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title><?php echo esc_html( icisb_child_option( 'maintenance_title' ) . ' | ' . get_bloginfo( 'name' ) ); ?></title>
	<?php icisb_child_enqueue_style( 'tokens' ); ?>
	<?php icisb_child_enqueue_style( 'base', array( 'icisb-child-tokens' ) ); ?>
	<?php icisb_child_enqueue_style( 'maintenance', array( 'icisb-child-base' ) ); ?>
	<?php wp_print_styles( array( 'icisb-child-tokens', 'icisb-child-base', 'icisb-child-maintenance' ) ); ?>
</head>
<body class="icisb-maintenance-body">
	<main id="content" class="icisb-maintenance">
		<p class="icisb-eyebrow"><?php bloginfo( 'name' ); ?></p>
		<h1><?php echo esc_html( icisb_child_option( 'maintenance_title' ) ); ?></h1>
		<p><?php echo esc_html( icisb_child_option( 'maintenance_message' ) ); ?></p>
	</main>
</body>
</html>
