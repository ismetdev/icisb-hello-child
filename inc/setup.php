<?php
/**
 * Theme setup.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load translations and declare theme supports.
 */
function icisb_child_setup() {
	load_child_theme_textdomain( 'icisb-child', ICISB_CHILD_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'icisb_child_setup' );

// Archive titles read "Activity", not "Category: Activity".
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
