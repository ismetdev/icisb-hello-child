<?php
/**
 * Latest posts.
 *
 * Args: cards (HTML of the cards, escaped in news/card.php), view_all_url.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="icisb-news-list" aria-label="<?php esc_attr_e( 'Latest updates', 'icisb-child' ); ?>">
	<div class="icisb-post-grid">
		<?php echo $args['cards']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the card template. ?>
	</div>
	<?php if ( $args['view_all_url'] ) : ?>
		<p class="icisb-news-list__more"><a class="icisb-btn icisb-btn--outline" href="<?php echo esc_url( $args['view_all_url'] ); ?>"><?php esc_html_e( 'View All', 'icisb-child' ); ?></a></p>
	<?php endif; ?>
</section>
