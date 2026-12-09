<?php
/**
 * Theme updates from the public GitHub repository, using its release zip.
 *
 * Uses the bundled library Plugin Update Checker (MIT). No token is needed
 * because the repository is public. The library checks about every 12 hours,
 * only in wp-admin and WP-Cron, so visitors never wait for GitHub.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Start the update checker. A failure here must never break the site.
 */
function icisb_child_start_update_checker() {
	if ( ! is_admin() && ! wp_doing_cron() ) {
		return;
	}

	$library = ICISB_CHILD_DIR . '/lib/plugin-update-checker/plugin-update-checker.php';

	if ( ! is_readable( $library ) ) {
		return;
	}

	try {
		require_once $library;

		$checker = \YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker(
			'https://github.com/ismetdev/icisb-hello-child/',
			ICISB_CHILD_DIR . '/functions.php',
			'icisb-hello-child'
		);

		// Install from the release zip, so the folder inside it stays icisb-hello-child.
		$checker->getVcsApi()->enableReleaseAssets( '/icisb-hello-child\.zip($|[?&#])/i' );
	} catch ( \Throwable $error ) {
		if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Only when debug logging is on.
			error_log( 'icisb-hello-child: update checker not started. ' . $error->getMessage() );
		}
	}
}
add_action( 'after_setup_theme', 'icisb_child_start_update_checker' );
