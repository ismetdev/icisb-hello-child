<?php
/**
 * Parent theme settings. The header and footer are built in Elementor, and Yoast
 * owns meta descriptions.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hello_elementor_register_menus', '__return_false' );
add_filter( 'hello_elementor_header_footer', '__return_false' );
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );
