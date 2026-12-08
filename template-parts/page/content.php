<?php
/**
 * The editor content of the current page, when it has any.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_elementor = icisb_child_is_elementor( get_the_ID() );

if ( ! $icisb_child_elementor && ! trim( get_the_content() ) ) {
	return;
}
?>
<div class="<?php echo $icisb_child_elementor ? 'icisb-elementor' : 'icisb-prose icisb-wrap'; ?>">
	<?php
	the_content();
	wp_link_pages();
	?>
</div>
