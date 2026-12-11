<?php
/**
 * Hero slider: settings page and the [icisb_hero_slider] shortcode.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

const ICISB_CHILD_HERO_OPTION = 'icisb_child_hero';
const ICISB_CHILD_HERO_SLOTS  = 5;

/**
 * Default settings.
 *
 * @return array
 */
function icisb_child_hero_defaults() {
	return array(
		'autoplay' => 1,
		'seconds'  => 7,
		'height'   => 82,
		'slides'   => array(),
	);
}

/**
 * Default values for one slide.
 *
 * @return array
 */
function icisb_child_hero_slide_defaults() {
	return array(
		'on'        => 1,
		'image'     => 0,
		'mobile'    => 0,
		'focal'     => 'center',
		'eyebrow'   => '',
		'headline'  => '',
		'sub'       => '',
		'btn_text'  => '',
		'btn_page'  => 0,
		'btn_url'   => '',
		'text_tone' => 'light',
	);
}

/**
 * Read the saved settings with defaults filled in.
 *
 * @return array
 */
function icisb_child_hero_settings() {
	$saved = get_option( ICISB_CHILD_HERO_OPTION, array() );

	return wp_parse_args( is_array( $saved ) ? $saved : array(), icisb_child_hero_defaults() );
}

/**
 * Keep an ID only when it is an image in the Media Library.
 *
 * @param mixed $id Attachment ID.
 * @return int
 */
function icisb_child_hero_image_id( $id ) {
	$id = absint( $id );

	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * Clean the settings on save. Slides follow the order of the "order" list.
 *
 * @param mixed $input Raw form input.
 * @return array
 */
function icisb_child_hero_sanitize( $input ) {
	$input  = is_array( $input ) ? wp_unslash( $input ) : array();
	$clean  = icisb_child_hero_defaults();
	$height = isset( $input['height'] ) ? absint( $input['height'] ) : 82;

	$clean['autoplay'] = empty( $input['autoplay'] ) ? 0 : 1;
	$clean['seconds']  = min( 20, max( 3, isset( $input['seconds'] ) ? absint( $input['seconds'] ) : 7 ) );
	$clean['height']   = in_array( $height, array( 80, 82, 85 ), true ) ? $height : 82;

	$rows  = isset( $input['slides'] ) && is_array( $input['slides'] ) ? $input['slides'] : array();
	$order = isset( $input['order'] ) && is_array( $input['order'] ) ? array_map( 'absint', $input['order'] ) : array_keys( $rows );

	foreach ( array_slice( $order, 0, ICISB_CHILD_HERO_SLOTS ) as $slot ) {
		if ( empty( $rows[ $slot ] ) || ! is_array( $rows[ $slot ] ) ) {
			continue;
		}

		// An unticked checkbox is missing from the form, so read it before defaults fill in.
		$is_on = empty( $rows[ $slot ]['on'] ) ? 0 : 1;
		$row   = $rows[ $slot ] + icisb_child_hero_slide_defaults();
		$slide = array(
			'on'        => $is_on,
			'image'     => icisb_child_hero_image_id( $row['image'] ),
			'mobile'    => icisb_child_hero_image_id( $row['mobile'] ),
			'focal'     => in_array( $row['focal'], array( 'left', 'center', 'right' ), true ) ? $row['focal'] : 'center',
			'eyebrow'   => sanitize_text_field( $row['eyebrow'] ),
			'headline'  => sanitize_text_field( $row['headline'] ),
			'sub'       => sanitize_text_field( $row['sub'] ),
			'btn_text'  => sanitize_text_field( $row['btn_text'] ),
			'btn_page'  => absint( $row['btn_page'] ),
			'btn_url'   => esc_url_raw( $row['btn_url'] ),
			'text_tone' => 'dark' === $row['text_tone'] ? 'dark' : 'light',
		);

		if ( $slide['on'] && ( ! $slide['image'] || '' === $slide['headline'] ) ) {
			add_settings_error(
				ICISB_CHILD_HERO_OPTION,
				'icisb_hero_incomplete_' . $slot,
				/* translators: %d: slide number. */
				sprintf( __( 'Slide %d is on but has no image or no headline, so it is not shown.', 'icisb-child' ), count( $clean['slides'] ) + 1 ),
				'warning'
			);
		}

		$clean['slides'][] = $slide;
	}

	return $clean;
}

/**
 * Register the option.
 */
function icisb_child_hero_register_setting() {
	register_setting(
		'icisb_child_hero_group',
		ICISB_CHILD_HERO_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'icisb_child_hero_sanitize',
			'default'           => icisb_child_hero_defaults(),
		)
	);
}
add_action( 'admin_init', 'icisb_child_hero_register_setting' );

/**
 * Add Appearance > Hero Slider.
 */
function icisb_child_hero_menu() {
	add_theme_page(
		__( 'Hero Slider', 'icisb-child' ),
		__( 'Hero Slider', 'icisb-child' ),
		'edit_theme_options',
		'icisb-hero-slider',
		'icisb_child_hero_render_page'
	);
}
add_action( 'admin_menu', 'icisb_child_hero_menu' );

/**
 * Load the admin script and style on the settings page only.
 *
 * @param string $hook Admin page hook.
 */
function icisb_child_hero_admin_assets( $hook ) {
	if ( 'appearance_page_icisb-hero-slider' !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'icisb-child-hero-admin', ICISB_CHILD_URI . '/assets/css/hero-admin.css', array(), icisb_child_asset_version( '/assets/css/hero-admin.css' ) );
	wp_enqueue_script( 'icisb-child-hero-admin', ICISB_CHILD_URI . '/assets/js/hero-admin.js', array( 'jquery', 'jquery-ui-sortable' ), icisb_child_asset_version( '/assets/js/hero-admin.js' ), true );
	wp_localize_script(
		'icisb-child-hero-admin',
		'icisbChildHeroAdmin',
		array(
			'choose'   => __( 'Choose image', 'icisb-child' ),
			'use'      => __( 'Use this image', 'icisb-child' ),
			'headline' => __( 'Long headlines may wrap onto many lines. Aim for 60 characters or fewer.', 'icisb-child' ),
			'sub'      => __( 'Long sub-text is hard to read over a photo. Aim for 160 characters or fewer.', 'icisb-child' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'icisb_child_hero_admin_assets' );

/**
 * Print one image picker field.
 *
 * @param string $name  Input name.
 * @param int    $id    Attachment ID.
 * @param string $label Field label.
 * @param string $hint  Help text.
 */
function icisb_child_hero_image_field( $name, $id, $label, $hint ) {
	$thumb = $id ? wp_get_attachment_image( $id, array( 120, 68 ), false, array( 'class' => 'icisb-hero-admin__thumb' ) ) : '';
	?>
	<div class="icisb-hero-admin__field icisb-hero-admin__picker">
		<span class="icisb-hero-admin__label"><?php echo esc_html( $label ); ?></span>
		<div class="icisb-hero-admin__preview"><?php echo wp_kses_post( $thumb ); ?></div>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $id ); ?>">
		<button type="button" class="button" data-pick><?php esc_html_e( 'Choose image', 'icisb-child' ); ?></button>
		<button type="button" class="button-link" data-clear><?php esc_html_e( 'Remove', 'icisb-child' ); ?></button>
		<p class="description"><?php echo esc_html( $hint ); ?></p>
	</div>
	<?php
}

/**
 * Print one text field.
 *
 * @param string $name  Input name.
 * @param string $value Value.
 * @param string $label Label.
 * @param string $extra Extra data attribute for the length warning.
 */
function icisb_child_hero_text_field( $name, $value, $label, $extra = '' ) {
	?>
	<label class="icisb-hero-admin__field">
		<span class="icisb-hero-admin__label"><?php echo esc_html( $label ); ?></span>
		<input type="text" class="widefat" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>"
			<?php echo $extra ? 'data-limit="' . esc_attr( $extra ) . '"' : ''; ?>>
		<?php if ( $extra ) : ?>
			<span class="icisb-hero-admin__warn" hidden></span>
		<?php endif; ?>
	</label>
	<?php
}

/**
 * Print the settings page.
 */
function icisb_child_hero_render_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$settings = icisb_child_hero_settings();
	$slides   = array_values( $settings['slides'] );
	$base     = ICISB_CHILD_HERO_OPTION;
	?>
	<div class="wrap icisb-hero-admin">
		<h1><?php esc_html_e( 'Hero Slider', 'icisb-child' ); ?></h1>
		<p><?php esc_html_e( 'Up to five slides. Put the shortcode [icisb_hero_slider] in an Elementor Shortcode widget at the top of the homepage. Drag a slide by its handle to change the order.', 'icisb-child' ); ?></p>
		<?php settings_errors( ICISB_CHILD_HERO_OPTION ); ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'icisb_child_hero_group' ); ?>

			<h2><?php esc_html_e( 'Settings', 'icisb-child' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Autoplay', 'icisb-child' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $base ); ?>[autoplay]" value="1" <?php checked( $settings['autoplay'] ); ?>> <?php esc_html_e( 'Change slides automatically', 'icisb-child' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-hero-seconds"><?php esc_html_e( 'Seconds per slide', 'icisb-child' ); ?></label></th>
					<td><input id="icisb-hero-seconds" type="number" min="3" max="20" name="<?php echo esc_attr( $base ); ?>[seconds]" value="<?php echo esc_attr( (string) $settings['seconds'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="icisb-hero-height"><?php esc_html_e( 'Desktop height', 'icisb-child' ); ?></label></th>
					<td>
						<select id="icisb-hero-height" name="<?php echo esc_attr( $base ); ?>[height]">
							<?php foreach ( array( 80, 82, 85 ) as $percent ) : ?>
								<option value="<?php echo esc_attr( (string) $percent ); ?>" <?php selected( (int) $settings['height'], $percent ); ?>>
									<?php /* translators: %d: percent of the screen height. */ echo esc_html( sprintf( __( '%d percent of the screen', 'icisb-child' ), $percent ) ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Slides', 'icisb-child' ); ?></h2>
			<div class="icisb-hero-admin__slides">
				<?php
				for ( $slot = 0; $slot < ICISB_CHILD_HERO_SLOTS; $slot++ ) :
					$slide  = ( isset( $slides[ $slot ] ) ? $slides[ $slot ] : array() ) + icisb_child_hero_slide_defaults();
					$prefix = $base . '[slides][' . $slot . ']';
					?>
					<fieldset class="icisb-hero-admin__slide">
						<legend><span class="icisb-hero-admin__handle" aria-hidden="true">&#8942;&#8942;</span>
							<?php esc_html_e( 'Slide', 'icisb-child' ); ?> <span data-number><?php echo esc_html( (string) ( $slot + 1 ) ); ?></span></legend>
						<input type="hidden" name="<?php echo esc_attr( $base ); ?>[order][]" value="<?php echo esc_attr( (string) $slot ); ?>">

						<label class="icisb-hero-admin__field">
							<input type="checkbox" name="<?php echo esc_attr( $prefix ); ?>[on]" value="1" <?php checked( $slide['on'] && isset( $slides[ $slot ] ) ); ?>>
							<?php esc_html_e( 'Show this slide', 'icisb-child' ); ?>
						</label>

						<?php
						icisb_child_hero_image_field( $prefix . '[image]', (int) $slide['image'], __( 'Image (desktop)', 'icisb-child' ), __( 'Required. 2400 x 1350 px is best. Alt text comes from the Media Library.', 'icisb-child' ) );
						icisb_child_hero_image_field( $prefix . '[mobile]', (int) $slide['mobile'], __( 'Image (mobile, optional)', 'icisb-child' ), __( 'A portrait crop for phones. If empty, the desktop image is used.', 'icisb-child' ) );
						?>

						<label class="icisb-hero-admin__field">
							<span class="icisb-hero-admin__label"><?php esc_html_e( 'Focal point when cropped', 'icisb-child' ); ?></span>
							<select name="<?php echo esc_attr( $prefix ); ?>[focal]">
								<option value="left" <?php selected( $slide['focal'], 'left' ); ?>><?php esc_html_e( 'Left', 'icisb-child' ); ?></option>
								<option value="center" <?php selected( $slide['focal'], 'center' ); ?>><?php esc_html_e( 'Centre', 'icisb-child' ); ?></option>
								<option value="right" <?php selected( $slide['focal'], 'right' ); ?>><?php esc_html_e( 'Right', 'icisb-child' ); ?></option>
							</select>
						</label>

						<?php
						icisb_child_hero_text_field( $prefix . '[eyebrow]', $slide['eyebrow'], __( 'Eyebrow (small line above the headline)', 'icisb-child' ) );
						icisb_child_hero_text_field( $prefix . '[headline]', $slide['headline'], __( 'Headline (required)', 'icisb-child' ), '60:headline' );
						icisb_child_hero_text_field( $prefix . '[sub]', $slide['sub'], __( 'Sub-text', 'icisb-child' ), '160:sub' );
						icisb_child_hero_text_field( $prefix . '[btn_text]', $slide['btn_text'], __( 'Button text', 'icisb-child' ) );
						?>

						<label class="icisb-hero-admin__field">
							<span class="icisb-hero-admin__label"><?php esc_html_e( 'Button link: choose a page', 'icisb-child' ); ?></span>
							<?php
							// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Core prints and escapes this dropdown.
							wp_dropdown_pages(
								array(
									'name'              => $prefix . '[btn_page]',
									'selected'          => (int) $slide['btn_page'],
									'show_option_none'  => __( '(none, use the address below)', 'icisb-child' ),
									'option_none_value' => 0,
								)
							);
							// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</label>
						<?php icisb_child_hero_text_field( $prefix . '[btn_url]', $slide['btn_url'], __( 'Button link: or type an address (used when no page is chosen)', 'icisb-child' ) ); ?>

						<label class="icisb-hero-admin__field">
							<span class="icisb-hero-admin__label"><?php esc_html_e( 'Text colour', 'icisb-child' ); ?></span>
							<select name="<?php echo esc_attr( $prefix ); ?>[text_tone]">
								<option value="light" <?php selected( $slide['text_tone'], 'light' ); ?>><?php esc_html_e( 'Light (for dark photos)', 'icisb-child' ); ?></option>
								<option value="dark" <?php selected( $slide['text_tone'], 'dark' ); ?>><?php esc_html_e( 'Dark (for bright photos)', 'icisb-child' ); ?></option>
							</select>
						</label>
					</fieldset>
				<?php endfor; ?>
			</div>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Build the link for a slide.
 *
 * @param array $slide Slide settings.
 * @return string URL, or an empty string.
 */
function icisb_child_hero_link( $slide ) {
	if ( ! empty( $slide['btn_page'] ) && 'publish' === get_post_status( $slide['btn_page'] ) ) {
		return (string) get_permalink( $slide['btn_page'] );
	}

	return (string) $slide['btn_url'];
}

/**
 * Print the slide image. The first slide is the likely LCP image: no lazy load, high priority.
 *
 * @param array $slide Slide settings.
 * @param bool  $first Whether this is the first slide.
 */
function icisb_child_hero_picture( $slide, $first ) {
	$attrs = array(
		'class'    => 'icisb-hero__img icisb-hero__img--' . $slide['focal'],
		'sizes'    => '100vw',
		'loading'  => $first ? 'eager' : 'lazy',
		'decoding' => $first ? 'sync' : 'async',
	);

	if ( $first ) {
		$attrs['fetchpriority'] = 'high';
	}

	echo '<picture>';

	if ( $slide['mobile'] ) {
		$mobile = wp_get_attachment_image_url( $slide['mobile'], 'large' );

		if ( $mobile ) {
			echo '<source media="(max-width: 767px)" srcset="' . esc_url( $mobile ) . '">';
		}
	}

	echo wp_get_attachment_image( $slide['image'], 'full', false, $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes image markup.
	echo '</picture>';
}

/**
 * Load the slider files. Safe to call late: Elementor keeps shortcodes out of post content.
 */
function icisb_child_hero_enqueue() {
	icisb_child_enqueue_style( 'hero-slider', array( 'icisb-child-components' ) );
	icisb_child_enqueue_script( 'hero-slider' );
	wp_localize_script(
		'icisb-child-hero-slider',
		'icisbChildHero',
		array(
			'pause' => __( 'Pause slideshow', 'icisb-child' ),
			'play'  => __( 'Play slideshow', 'icisb-child' ),
			/* translators: %d: slide number. */
			'go'    => __( 'Go to slide %d', 'icisb-child' ),
		)
	);
}

/**
 * Static hero for a site with no slides yet: the company name as the page heading,
 * one sentence and one button. Editors also see a small notice.
 *
 * @return string HTML.
 */
function icisb_child_hero_empty() {
	$tagline = trim( get_bloginfo( 'description' ) );
	$heading = is_front_page() ? 'h1' : 'h2';
	$notice  = current_user_can( 'edit_theme_options' )
		? '<p class="icisb-hero-notice">' . esc_html__( 'The hero slider has no slides yet. Add them in Appearance > Hero Slider.', 'icisb-child' ) . '</p>'
		: '';

	if ( '' === $tagline ) {
		$tagline = __( 'Consultancy, training and innovation services from the IIUM community.', 'icisb-child' );
	}

	return sprintf(
		'<section class="icisb-hero-empty icisb-on-dark" aria-label="%1$s"><div class="icisb-hero-empty__inner"><%2$s class="icisb-hero-empty__title">%3$s</%2$s><p class="icisb-hero-empty__text">%4$s</p><p><a class="icisb-btn icisb-btn--gold" href="%5$s">%6$s</a></p>%7$s</div></section>',
		esc_attr__( 'Welcome', 'icisb-child' ),
		$heading,
		esc_html( get_bloginfo( 'name' ) ),
		esc_html( $tagline ),
		esc_url( home_url( '/contact/' ) ),
		esc_html__( 'Contact Us', 'icisb-child' ),
		$notice
	);
}

/**
 * Shortcode [icisb_hero_slider].
 *
 * @return string HTML.
 */
function icisb_child_hero_shortcode() {
	$settings = icisb_child_hero_settings();
	$slides   = array();

	foreach ( $settings['slides'] as $slide ) {
		$slide += icisb_child_hero_slide_defaults();

		if ( $slide['on'] && $slide['image'] && '' !== $slide['headline'] ) {
			$slides[] = $slide;
		}
	}

	if ( ! $slides ) {
		return icisb_child_hero_empty();
	}

	icisb_child_hero_enqueue();

	$total    = count( $slides );
	$multiple = $total > 1;
	$seconds  = (int) $settings['seconds'];
	$heading  = is_front_page() ? 'h1' : 'h2';

	ob_start();
	?>
	<section class="icisb-hero icisb-hero--h<?php echo esc_attr( (string) (int) $settings['height'] ); ?>"
		aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured', 'icisb-child' ); ?>"
		data-autoplay="<?php echo esc_attr( $multiple && $settings['autoplay'] ? '1' : '0' ); ?>"
		data-seconds="<?php echo esc_attr( (string) $seconds ); ?>">
		<div class="icisb-hero__track">
			<?php
			foreach ( $slides as $index => $slide ) :
				$first = 0 === $index;
				$link  = icisb_child_hero_link( $slide );
				$tag   = $first ? $heading : 'h2';
				?>
				<div class="icisb-hero__slide icisb-hero__slide--<?php echo esc_attr( $slide['text_tone'] ); ?><?php echo $first ? ' is-active' : ''; ?>"
					role="group" aria-roledescription="slide"
					aria-label="<?php /* translators: 1: slide number, 2: number of slides. */ echo esc_attr( sprintf( __( '%1$d of %2$d', 'icisb-child' ), $index + 1, $total ) ); ?>"
					<?php echo $first ? '' : 'inert'; ?>>
					<div class="icisb-hero__media"><?php icisb_child_hero_picture( $slide, $first ); ?></div>
					<div class="icisb-hero__shade"></div>
					<div class="icisb-hero__copy icisb-wrap">
						<?php if ( '' !== $slide['eyebrow'] ) : ?>
							<p class="icisb-hero__eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></p>
						<?php endif; ?>
						<<?php echo esc_attr( $tag ); ?> class="icisb-hero__title"><?php echo esc_html( $slide['headline'] ); ?></<?php echo esc_attr( $tag ); ?>>
						<?php if ( '' !== $slide['sub'] ) : ?>
							<p class="icisb-hero__sub"><?php echo esc_html( $slide['sub'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $slide['btn_text'] && '' !== $link ) : ?>
							<a class="icisb-hero__button" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $slide['btn_text'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( $multiple ) : ?>
			<div class="icisb-hero__controls icisb-wrap">
				<ul class="icisb-hero__dots">
					<?php for ( $dot = 0; $dot < $total; $dot++ ) : ?>
						<li><button type="button" class="icisb-hero__dot" <?php echo 0 === $dot ? 'aria-current="true"' : ''; ?>
							aria-label="<?php /* translators: %d: slide number. */ echo esc_attr( sprintf( __( 'Go to slide %d', 'icisb-child' ), $dot + 1 ) ); ?>"><i></i></button></li>
					<?php endfor; ?>
				</ul>
				<button type="button" class="icisb-hero__pause" aria-label="<?php esc_attr_e( 'Pause slideshow', 'icisb-child' ); ?>">
					<span aria-hidden="true"></span>
				</button>
			</div>
		<?php endif; ?>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'icisb_hero_slider', 'icisb_child_hero_shortcode' );
