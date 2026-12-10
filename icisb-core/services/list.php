<?php
/**
 * List of service cards.
 *
 * Args: cards (HTML of the cards, escaped in services/card.php).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="icisb-services" aria-label="<?php esc_attr_e( 'Services', 'icisb-child' ); ?>">
	<div class="icisb-post-grid">
		<?php echo $args['cards']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the card template. ?>
	</div>
</section>
