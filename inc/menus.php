<?php
/**
 * Menu locations, fallback links and parent header cleanup.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

// The child owns the header and footer, and Yoast owns meta descriptions.
add_filter( 'hello_elementor_register_menus', '__return_false' );
add_filter( 'hello_elementor_header_footer', '__return_false' );
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );

/**
 * Register the menu locations.
 */
function icisb_child_register_menus() {
	register_nav_menus(
		array(
			'primary'            => __( 'Main menu', 'icisb-child' ),
			'header-utility'     => __( 'Mobile menu, bottom links', 'icisb-child' ),
			'footer-quick-links' => __( 'Footer quick links', 'icisb-child' ),
		)
	);
}
add_action( 'after_setup_theme', 'icisb_child_register_menus' );

/**
 * Links shown when a location has no menu.
 *
 * @param string $location Menu location.
 * @return array[] Each with label and url.
 */
function icisb_child_fallback_links( $location ) {
	if ( 'footer-quick-links' === $location ) {
		return array_merge( icisb_child_fallback_links( 'primary' ), icisb_child_fallback_links( 'header-utility' ) );
	}

	if ( 'header-utility' === $location ) {
		$privacy = icisb_child_site_details()['privacy_policy_url'];

		return array(
			array(
				'label' => __( 'FAQ', 'icisb-child' ),
				'url'   => home_url( '/faq/' ),
			),
			array(
				'label' => __( 'Privacy Policy', 'icisb-child' ),
				'url'   => $privacy ? $privacy : home_url( '/privacy-policy/' ),
			),
		);
	}

	return array(
		array(
			'label' => __( 'Home', 'icisb-child' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'About Us', 'icisb-child' ),
			'url'   => home_url( '/about/' ),
		),
		array(
			'label' => __( 'Consultancy', 'icisb-child' ),
			'url'   => home_url( '/consultancy-projects/' ),
		),
		array(
			'label' => __( 'Academic and Professional Development', 'icisb-child' ),
			'url'   => home_url( '/programmes/' ),
		),
		array(
			'label' => __( 'News / Events', 'icisb-child' ),
			'url'   => home_url( '/blog/' ),
		),
		array(
			'label' => __( 'Contact Us', 'icisb-child' ),
			'url'   => home_url( '/#contact' ),
		),
	);
}

/**
 * Print the fallback list for wp_nav_menu().
 *
 * @param array $args Menu arguments.
 */
function icisb_child_menu_fallback( $args ) {
	$request = isset( $GLOBALS['wp']->request ) ? $GLOBALS['wp']->request : '';
	$current = trailingslashit( home_url( $request ) );

	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';

	foreach ( icisb_child_fallback_links( $args['theme_location'] ) as $link ) {
		printf(
			'<li class="menu-item"><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( $link['url'] ),
			$current === $link['url'] ? ' aria-current="page"' : '',
			esc_html( $link['label'] )
		);
	}

	echo '</ul>';
}

/**
 * Add a dropdown button after main menu items that have children.
 *
 * @param string   $output Item HTML.
 * @param WP_Post  $item   Menu item.
 * @param int      $depth  Depth.
 * @param stdClass $args   Menu arguments.
 * @return string
 */
function icisb_child_submenu_toggle( $output, $item, $depth, $args ) {
	if ( 'primary' !== $args->theme_location || 0 !== $depth || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $output;
	}

	ob_start();
	icisb_child_icon( 'chevron' );
	$icon = ob_get_clean();

	/* translators: %s: menu item name. */
	$label = sprintf( __( 'Show submenu: %s', 'icisb-child' ), wp_strip_all_tags( $item->title ) );

	return $output . '<button type="button" class="icisb-menu__toggle" aria-expanded="false"><span class="screen-reader-text">' . esc_html( $label ) . '</span>' . $icon . '</button>';
}
add_filter( 'walker_nav_menu_start_el', 'icisb_child_submenu_toggle', 10, 4 );
