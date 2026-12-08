<?php
/**
 * Social links. Only platforms with a URL show.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_platforms = array(
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
	'linkedin'  => 'LinkedIn',
	'x'         => 'X',
	'youtube'   => 'YouTube',
	'tiktok'    => 'TikTok',
);
$icisb_child_socials   = array_intersect_key( array_filter( icisb_child_site_details()['socials'] ), $icisb_child_platforms );

if ( ! $icisb_child_socials ) {
	return;
}
?>
<div>
	<h2 class="icisb-footer__title"><?php esc_html_e( 'Follow Us', 'icisb-child' ); ?></h2>
	<ul class="icisb-footer__social">
		<?php foreach ( $icisb_child_socials as $icisb_child_key => $icisb_child_url ) : ?>
			<li>
				<a href="<?php echo esc_url( $icisb_child_url ); ?>" rel="noopener">
					<span class="screen-reader-text"><?php echo esc_html( $icisb_child_platforms[ $icisb_child_key ] ); ?></span>
					<?php icisb_child_social_icon( $icisb_child_key ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
