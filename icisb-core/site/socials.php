<?php
/**
 * Social links as rounded text links. Only platforms with an address are listed.
 *
 * Args: socials (platform => label, url).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<ul class="icisb-socials">
	<?php foreach ( $args['socials'] as $icisb_child_platform => $icisb_child_social ) : ?>
		<li class="icisb-socials__item icisb-socials__item--<?php echo esc_attr( $icisb_child_platform ); ?>">
			<a href="<?php echo esc_url( $icisb_child_social['url'] ); ?>" rel="noopener"><?php echo esc_html( $icisb_child_social['label'] ); ?></a>
		</li>
	<?php endforeach; ?>
</ul>
