<?php
/**
 * Site options stored by the theme (option icisb_child_options).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

define( 'ICISB_CHILD_OPTIONS', 'icisb_child_options' );

/**
 * Default values of the site options.
 *
 * @return array
 */
function icisb_child_option_defaults() {
	return array(
		'people_noindex'      => 1,
		'cookie_enabled'      => 1,
		'cookie_text'         => __( 'This website uses cookies to work properly.', 'icisb-child' ),
		'cookie_button'       => __( 'OK', 'icisb-child' ),
		'cookie_link_label'   => __( 'Privacy Policy', 'icisb-child' ),
		'cookie_link_page'    => 0,
		'maintenance_enabled' => 0,
		'maintenance_title'   => __( 'We will be back soon', 'icisb-child' ),
		'maintenance_message' => __( 'The website is being updated. Please visit again in a short while.', 'icisb-child' ),
		'maintenance_hours'   => 2,
	);
}

/**
 * One site option.
 *
 * @param string $key Option key.
 * @return mixed
 */
function icisb_child_option( $key ) {
	$defaults = icisb_child_option_defaults();
	$saved    = get_option( ICISB_CHILD_OPTIONS, array() );
	$saved    = is_array( $saved ) ? $saved : array();
	$all      = array_merge( $defaults, $saved );

	return isset( $all[ $key ] ) ? $all[ $key ] : null;
}

/**
 * Ask search engines not to index the People page, unless the setting is off.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function icisb_child_people_robots( $robots ) {
	if ( is_page_template( 'page-templates/people.php' ) && icisb_child_option( 'people_noindex' ) ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'icisb_child_people_robots' );

/**
 * Same for Yoast SEO, which prints its own robots tag.
 *
 * @param string $robots Yoast robots value.
 * @return string
 */
function icisb_child_people_yoast_robots( $robots ) {
	if ( is_page_template( 'page-templates/people.php' ) && icisb_child_option( 'people_noindex' ) ) {
		return 'noindex, follow';
	}

	return $robots;
}
add_filter( 'wpseo_robots', 'icisb_child_people_yoast_robots' );

/**
 * Clean the site options.
 *
 * @param mixed $input Raw values.
 * @return array
 */
function icisb_child_options_sanitize( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = icisb_child_option_defaults();
	$text     = static function ( $key, $max ) use ( $input, $defaults ) {
		$value = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? trim( sanitize_text_field( (string) $input[ $key ] ) ) : '';

		return '' === $value ? $defaults[ $key ] : mb_substr( $value, 0, $max );
	};
	$hours    = isset( $input['maintenance_hours'] ) ? absint( $input['maintenance_hours'] ) : $defaults['maintenance_hours'];
	$page     = isset( $input['cookie_link_page'] ) ? absint( $input['cookie_link_page'] ) : 0;

	return array(
		'people_noindex'      => empty( $input['people_noindex'] ) ? 0 : 1,
		'cookie_enabled'      => empty( $input['cookie_enabled'] ) ? 0 : 1,
		'cookie_text'         => $text( 'cookie_text', 300 ),
		'cookie_button'       => $text( 'cookie_button', 30 ),
		'cookie_link_label'   => $text( 'cookie_link_label', 40 ),
		'cookie_link_page'    => $page && 'page' === get_post_type( $page ) ? $page : 0,
		'maintenance_enabled' => empty( $input['maintenance_enabled'] ) ? 0 : 1,
		'maintenance_title'   => $text( 'maintenance_title', 80 ),
		'maintenance_message' => $text( 'maintenance_message', 400 ),
		'maintenance_hours'   => max( 1, min( 72, $hours ? $hours : $defaults['maintenance_hours'] ) ),
	);
}

/**
 * Register the option.
 */
function icisb_child_options_register() {
	register_setting(
		'icisb_child_options_group',
		ICISB_CHILD_OPTIONS,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'icisb_child_options_sanitize',
			'default'           => icisb_child_option_defaults(),
		)
	);
}
add_action( 'admin_init', 'icisb_child_options_register' );

/**
 * Add Appearance > Site Options.
 */
function icisb_child_options_menu() {
	add_theme_page(
		__( 'Site Options', 'icisb-child' ),
		__( 'Site Options', 'icisb-child' ),
		'edit_theme_options',
		'icisb-site-options',
		'icisb_child_options_render_page'
	);
}
add_action( 'admin_menu', 'icisb_child_options_menu' );

/**
 * Clear the page cache when the maintenance switch changes, so visitors see the change.
 *
 * @param mixed $old Old value.
 * @param mixed $current New value.
 */
function icisb_child_options_purge( $old, $current ) {
	$was = is_array( $old ) && ! empty( $old['maintenance_enabled'] );
	$is  = is_array( $current ) && ! empty( $current['maintenance_enabled'] );

	if ( $was !== $is ) {
		do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- LiteSpeed Cache hook.
	}
}
add_action( 'update_option_icisb_child_options', 'icisb_child_options_purge', 10, 2 );
add_action(
	'add_option_icisb_child_options',
	static function ( $name, $value ) {
		icisb_child_options_purge( array(), $value );
	},
	10,
	2
);

/**
 * Print the settings screen.
 */
function icisb_child_options_render_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$name = ICISB_CHILD_OPTIONS;
	$get  = 'icisb_child_option';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Site Options', 'icisb-child' ); ?></h1>
		<?php settings_errors( ICISB_CHILD_OPTIONS ); ?>
		<?php
		// Read-only result flag set by our own redirect after an import.
		if ( isset( $_GET['icisb_imported'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$ok = '1' === sanitize_key( wp_unslash( $_GET['icisb_imported'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			printf(
				'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
				$ok ? 'success' : 'error',
				esc_html( $ok ? __( 'Settings imported.', 'icisb-child' ) : __( 'The file could not be imported. Use a file exported from this screen.', 'icisb-child' ) )
			);
		}
		?>

		<form method="post" action="options.php">
			<?php settings_fields( 'icisb_child_options_group' ); ?>

			<h2><?php esc_html_e( 'Cookie notice', 'icisb-child' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Show the notice', 'icisb-child' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[cookie_enabled]" value="1" <?php checked( $get( 'cookie_enabled' ) ); ?>> <?php esc_html_e( 'Show a short cookie notice at the bottom of every page until it is dismissed', 'icisb-child' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-cookie-text"><?php esc_html_e( 'Text', 'icisb-child' ); ?></label></th>
					<td><textarea id="icisb-cookie-text" class="large-text" rows="3" maxlength="300" name="<?php echo esc_attr( $name ); ?>[cookie_text]"><?php echo esc_textarea( $get( 'cookie_text' ) ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Keep it short. The company confirms the final wording.', 'icisb-child' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-cookie-button"><?php esc_html_e( 'Button text', 'icisb-child' ); ?></label></th>
					<td><input id="icisb-cookie-button" type="text" maxlength="30" name="<?php echo esc_attr( $name ); ?>[cookie_button]" value="<?php echo esc_attr( $get( 'cookie_button' ) ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-cookie-link-label"><?php esc_html_e( 'Link text', 'icisb-child' ); ?></label></th>
					<td><input id="icisb-cookie-link-label" type="text" maxlength="40" name="<?php echo esc_attr( $name ); ?>[cookie_link_label]" value="<?php echo esc_attr( $get( 'cookie_link_label' ) ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-cookie-page"><?php esc_html_e( 'Link to page', 'icisb-child' ); ?></label></th>
					<td>
						<?php
						// Core prints the escaped dropdown.
						// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes the output.
						wp_dropdown_pages(
							array(
								'name'              => $name . '[cookie_link_page]',
								'id'                => 'icisb-cookie-page',
								'selected'          => (int) $get( 'cookie_link_page' ),
								'show_option_none'  => __( 'Privacy Policy page (default)', 'icisb-child' ),
								'option_none_value' => 0,
								'post_status'       => array( 'publish', 'draft', 'private' ),
							)
						);
						// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Maintenance mode', 'icisb-child' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Maintenance mode', 'icisb-child' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[maintenance_enabled]" value="1" <?php checked( $get( 'maintenance_enabled' ) ); ?>> <?php esc_html_e( 'Show the maintenance page to visitors', 'icisb-child' ); ?></label>
					<p class="description"><?php esc_html_e( 'Visitors get a 503 page that tells search engines to come back. Signed in editors still see the normal site. The page cache is cleared when you switch this on or off.', 'icisb-child' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-maint-title"><?php esc_html_e( 'Heading', 'icisb-child' ); ?></label></th>
					<td><input id="icisb-maint-title" class="regular-text" type="text" maxlength="80" name="<?php echo esc_attr( $name ); ?>[maintenance_title]" value="<?php echo esc_attr( $get( 'maintenance_title' ) ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-maint-message"><?php esc_html_e( 'Message', 'icisb-child' ); ?></label></th>
					<td><textarea id="icisb-maint-message" class="large-text" rows="3" maxlength="400" name="<?php echo esc_attr( $name ); ?>[maintenance_message]"><?php echo esc_textarea( $get( 'maintenance_message' ) ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-maint-hours"><?php esc_html_e( 'Come back after (hours)', 'icisb-child' ); ?></label></th>
					<td><input id="icisb-maint-hours" type="number" min="1" max="72" name="<?php echo esc_attr( $name ); ?>[maintenance_hours]" value="<?php echo esc_attr( (string) $get( 'maintenance_hours' ) ); ?>">
					<p class="description"><?php esc_html_e( 'Sent to search engines as Retry-After.', 'icisb-child' ); ?></p></td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Search engines', 'icisb-child' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'People page', 'icisb-child' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[people_noindex]" value="1" <?php checked( $get( 'people_noindex' ) ); ?>> <?php esc_html_e( 'Ask search engines not to index the People page', 'icisb-child' ); ?></label></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Export and import', 'icisb-child' ); ?></h2>
		<p><?php esc_html_e( 'Copy these options and the hero slides to another site. Hero images are chosen again on the other site, because image numbers differ.', 'icisb-child' ); ?></p>
		<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=icisb_child_export' ), 'icisb_child_export' ) ); ?>"><?php esc_html_e( 'Download JSON file', 'icisb-child' ); ?></a></p>
		<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="icisb_child_import">
			<?php wp_nonce_field( 'icisb_child_import' ); ?>
			<p>
				<label for="icisb-import-file"><?php esc_html_e( 'JSON file', 'icisb-child' ); ?></label>
				<input id="icisb-import-file" type="file" name="icisb_file" accept="application/json,.json" required>
				<button type="submit" class="button"><?php esc_html_e( 'Import', 'icisb-child' ); ?></button>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Download the options as a JSON file.
 */
function icisb_child_options_export() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'icisb-child' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'icisb_child_export' );

	$data = array(
		'format'  => 'icisb-child-options',
		'version' => 1,
		'options' => icisb_child_options_sanitize( array_merge( icisb_child_option_defaults(), (array) get_option( ICISB_CHILD_OPTIONS, array() ) ) ),
		'hero'    => icisb_child_hero_settings(),
	);

	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="icisb-site-options.json"' );
	echo wp_json_encode( $data, JSON_PRETTY_PRINT ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON download.
	exit;
}
add_action( 'admin_post_icisb_child_export', 'icisb_child_options_export' );

/**
 * Read an uploaded JSON file back into the options.
 */
function icisb_child_options_import() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'icisb-child' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'icisb_child_import' );

	$ok   = false;
	$file = isset( $_FILES['icisb_file']['tmp_name'] ) && is_string( $_FILES['icisb_file']['tmp_name'] ) ? $_FILES['icisb_file']['tmp_name'] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- path of an uploaded file, only read after is_uploaded_file().
	$size = isset( $_FILES['icisb_file']['size'] ) ? (int) $_FILES['icisb_file']['size'] : 0;

	if ( '' !== $file && is_uploaded_file( $file ) && $size > 0 && $size < 200000 ) {
		$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local upload.

		if ( is_array( $data ) && isset( $data['format'] ) && 'icisb-child-options' === $data['format'] && isset( $data['options'] ) && is_array( $data['options'] ) ) {
			update_option( ICISB_CHILD_OPTIONS, icisb_child_options_sanitize( $data['options'] ) );

			if ( isset( $data['hero'] ) && is_array( $data['hero'] ) ) {
				update_option( ICISB_CHILD_HERO_OPTION, icisb_child_hero_sanitize( $data['hero'] ) );
			}

			$ok = true;
		}
	}

	wp_safe_redirect( add_query_arg( 'icisb_imported', $ok ? '1' : '0', admin_url( 'themes.php?page=icisb-site-options' ) ) );
	exit;
}
add_action( 'admin_post_icisb_child_import', 'icisb_child_options_import' );

/**
 * Show the maintenance page to visitors. Signed in editors, the login screen,
 * admin, AJAX, cron and WP-CLI are not affected.
 */
function icisb_child_maintenance() {
	if ( ! icisb_child_option( 'maintenance_enabled' ) || is_admin() || ( is_user_logged_in() && current_user_can( 'edit_pages' ) ) ) {
		return;
	}

	if ( wp_doing_ajax() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}

	$seconds = (int) icisb_child_option( 'maintenance_hours' ) * HOUR_IN_SECONDS;

	status_header( 503 );
	nocache_headers();
	header( 'Retry-After: ' . $seconds );
	header( 'X-Robots-Tag: noindex' );
	do_action( 'litespeed_control_set_nocache', 'maintenance mode' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- LiteSpeed Cache hook.

	get_template_part( 'template-parts/page/maintenance' );
	exit;
}
add_action( 'template_redirect', 'icisb_child_maintenance', 0 );

/**
 * The page a cookie notice links to: the chosen page, else the Privacy Policy page.
 *
 * @return string Address, or empty.
 */
function icisb_child_cookie_link() {
	$page_id = (int) icisb_child_option( 'cookie_link_page' );

	if ( ! $page_id ) {
		$page_id = (int) get_option( 'wp_page_for_privacy_policy' );
	}

	if ( ! $page_id ) {
		$page    = get_page_by_path( 'privacy-policy' );
		$page_id = $page ? $page->ID : 0;
	}

	return $page_id && 'publish' === get_post_status( $page_id ) ? (string) get_permalink( $page_id ) : '';
}

/**
 * Print the cookie notice. It is the same for every visitor, so cached pages stay
 * valid. The script shows it only when the visitor has not dismissed it.
 */
function icisb_child_cookie_notice() {
	if ( ! icisb_child_option( 'cookie_enabled' ) ) {
		return;
	}

	$link = icisb_child_cookie_link();
	?>
	<div class="icisb-cookie" id="icisb-cookie" role="region" aria-label="<?php esc_attr_e( 'Cookie notice', 'icisb-child' ); ?>" hidden>
		<p class="icisb-cookie__text">
			<?php echo esc_html( icisb_child_option( 'cookie_text' ) ); ?>
			<?php if ( '' !== $link ) : ?>
				<a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( icisb_child_option( 'cookie_link_label' ) ); ?></a>
			<?php endif; ?>
		</p>
		<button type="button" class="icisb-btn icisb-btn--gold icisb-btn--small" data-icisb-cookie-ok><?php echo esc_html( icisb_child_option( 'cookie_button' ) ); ?></button>
	</div>
	<?php
}
add_action( 'wp_footer', 'icisb_child_cookie_notice', 5 );
