<?php
/**
 * Theme bootstrap: constants and includes only.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

define( 'ICISB_CHILD_VERSION', '2.0.0' );
define( 'ICISB_CHILD_DIR', get_stylesheet_directory() );
define( 'ICISB_CHILD_URI', get_stylesheet_directory_uri() );

require_once ICISB_CHILD_DIR . '/inc/setup.php';
require_once ICISB_CHILD_DIR . '/inc/assets.php';
require_once ICISB_CHILD_DIR . '/inc/data.php';
require_once ICISB_CHILD_DIR . '/inc/template-tags.php';
require_once ICISB_CHILD_DIR . '/inc/menus.php';
require_once ICISB_CHILD_DIR . '/inc/images.php';
require_once ICISB_CHILD_DIR . '/inc/programmes.php';
require_once ICISB_CHILD_DIR . '/inc/forms.php';
require_once ICISB_CHILD_DIR . '/inc/pages.php';
require_once ICISB_CHILD_DIR . '/inc/calendar.php';
require_once ICISB_CHILD_DIR . '/inc/hero-slider.php';
require_once ICISB_CHILD_DIR . '/inc/services.php';
require_once ICISB_CHILD_DIR . '/inc/site-options.php';
require_once ICISB_CHILD_DIR . '/inc/stand-ins.php';
require_once ICISB_CHILD_DIR . '/inc/updates.php';
