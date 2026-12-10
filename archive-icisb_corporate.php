<?php
/**
 * Corporate training hub.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/service/hub', null, array( 'type' => 'corporate' ) );
get_footer();
