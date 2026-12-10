<?php
/**
 * Consultancy service or corporate training offer. Args: item (service item or null).
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;

$icisb_child_item = $args['item'];

if ( ! $icisb_child_item ) {
	get_template_part( 'template-parts/page/header', null, array( 'title' => get_the_title() ) );
	get_template_part( 'template-parts/page/unavailable' );
	return;
}

$icisb_child_corporate = 'corporate' === $icisb_child_item['type'];
$icisb_child_fields    = icisb_child_service_fields( $icisb_child_item['type'] );
$icisb_child_price     = icisb_child_service_price( $icisb_child_item['price'] );
$icisb_child_quote     = 'quote' === $icisb_child_item['price']['mode'];
$icisb_child_cta_text  = '' !== $icisb_child_item['cta']['text'] ? $icisb_child_item['cta']['text'] : __( 'Enquire Now', 'icisb-child' );
$icisb_child_cta_url   = $icisb_child_item['cta']['url'];
$icisb_child_format    = array();

if ( $icisb_child_corporate ) {
	$icisb_child_options = isset( $icisb_child_fields['format']['options'] ) ? $icisb_child_fields['format']['options'] : array();

	foreach ( $icisb_child_item['format'] as $icisb_child_key ) {
		$icisb_child_format[] = isset( $icisb_child_options[ $icisb_child_key ] ) ? $icisb_child_options[ $icisb_child_key ] : $icisb_child_key;
	}
}

// Fields the registry knows that the template has no fixed place for.
$icisb_child_more = array();

foreach ( $icisb_child_fields as $icisb_child_name => $icisb_child_field ) {
	if ( in_array( $icisb_child_name, icisb_child_service_known_fields(), true ) || ! isset( $icisb_child_item['custom'][ $icisb_child_name ] ) ) {
		continue;
	}

	$icisb_child_html = icisb_child_service_custom_value( $icisb_child_field, $icisb_child_item['custom'][ $icisb_child_name ] );

	if ( '' !== $icisb_child_html ) {
		$icisb_child_more[] = array(
			'label' => $icisb_child_field['label'],
			'html'  => $icisb_child_html,
		);
	}
}

$icisb_child_crumb = $icisb_child_corporate ? __( 'Corporate Training', 'icisb-child' ) : __( 'Consultancy', 'icisb-child' );
?>
<article class="icisb-svc">
	<header class="icisb-page-header icisb-svc__hero">
		<div class="icisb-wrap icisb-svc__hero-grid">
			<div class="icisb-svc__hero-text">
				<?php
				if ( function_exists( 'yoast_breadcrumb' ) ) {
					yoast_breadcrumb( '<nav class="icisb-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'icisb-child' ) . '">', '</nav>' );
				}
				?>
				<p class="icisb-eyebrow"><?php echo esc_html( $icisb_child_crumb ); ?></p>
				<h1><?php echo esc_html( $icisb_child_item['title'] ); ?></h1>
				<?php if ( '' !== $icisb_child_item['summary'] ) : ?>
					<p class="icisb-page-header__lead"><?php echo esc_html( $icisb_child_item['summary'] ); ?></p>
				<?php endif; ?>
				<?php if ( $icisb_child_item['is_sample'] ) : ?>
					<p><span class="icisb-badge icisb-badge--sample"><?php esc_html_e( 'Sample', 'icisb-child' ); ?></span></p>
				<?php endif; ?>

				<?php if ( '' !== $icisb_child_price && ! $icisb_child_quote ) : ?>
					<p class="icisb-svc__price"><?php echo esc_html( $icisb_child_price ); ?></p>
				<?php endif; ?>

				<div class="icisb-svc__actions">
					<?php if ( '' !== $icisb_child_cta_url ) : ?>
						<a class="icisb-btn icisb-btn--gold" href="<?php echo esc_url( $icisb_child_cta_url ); ?>"><?php echo esc_html( $icisb_child_cta_text ); ?></a>
						<?php if ( $icisb_child_quote ) : ?>
							<a class="icisb-btn icisb-btn--outline" href="<?php echo esc_url( $icisb_child_cta_url ); ?>"><?php esc_html_e( 'Contact us for quotation', 'icisb-child' ); ?></a>
						<?php endif; ?>
					<?php endif; ?>
				</div>

				<?php if ( $icisb_child_corporate && ( $icisb_child_format || '' !== $icisb_child_item['duration'] ) ) : ?>
					<dl class="icisb-svc__strip">
						<?php if ( $icisb_child_format ) : ?>
							<div>
								<dt><?php esc_html_e( 'Training format', 'icisb-child' ); ?></dt>
								<dd><?php echo esc_html( implode( ' / ', $icisb_child_format ) ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $icisb_child_item['duration'] ) : ?>
							<div>
								<dt><?php esc_html_e( 'Duration', 'icisb-child' ); ?></dt>
								<dd><?php echo esc_html( $icisb_child_item['duration'] ); ?></dd>
							</div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>
			</div>
			<?php if ( $icisb_child_item['hero_image_id'] ) : ?>
				<div class="icisb-svc__hero-image">
					<?php echo wp_get_attachment_image( $icisb_child_item['hero_image_id'], 'large', false, array( 'fetchpriority' => 'high' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( '' !== $icisb_child_item['overview'] ) : ?>
		<section class="icisb-svc__section icisb-wrap" aria-labelledby="svc-overview">
			<h2 id="svc-overview"><?php esc_html_e( 'Overview', 'icisb-child' ); ?></h2>
			<div class="icisb-prose"><?php echo wp_kses_post( $icisb_child_item['overview'] ); ?></div>
		</section>
	<?php endif; ?>

	<?php if ( $icisb_child_item['benefits'] ) : ?>
		<section class="icisb-svc__section icisb-svc__section--tint" aria-labelledby="svc-benefits">
			<div class="icisb-wrap">
				<h2 id="svc-benefits"><?php esc_html_e( 'Key benefits', 'icisb-child' ); ?></h2>
				<ul class="icisb-svc__grid">
					<?php foreach ( $icisb_child_item['benefits'] as $icisb_child_row ) : ?>
						<li class="icisb-card">
							<div class="icisb-card__body">
								<h3><?php echo esc_html( isset( $icisb_child_row['title'] ) ? $icisb_child_row['title'] : '' ); ?></h3>
								<?php if ( ! empty( $icisb_child_row['text'] ) ) : ?>
									<p><?php echo esc_html( $icisb_child_row['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( '' !== $icisb_child_item['audience'] ) : ?>
		<section class="icisb-svc__section icisb-wrap" aria-labelledby="svc-audience">
			<h2 id="svc-audience"><?php esc_html_e( 'Who it is for', 'icisb-child' ); ?></h2>
			<div class="icisb-prose"><?php echo wp_kses_post( $icisb_child_item['audience'] ); ?></div>
		</section>
	<?php endif; ?>

	<?php if ( $icisb_child_item['deliverables'] ) : ?>
		<section class="icisb-svc__section icisb-svc__section--tint" aria-labelledby="svc-deliverables">
			<div class="icisb-wrap">
				<h2 id="svc-deliverables"><?php esc_html_e( 'Deliverables and outcomes', 'icisb-child' ); ?></h2>
				<ul class="icisb-svc__grid">
					<?php foreach ( $icisb_child_item['deliverables'] as $icisb_child_row ) : ?>
						<li class="icisb-card">
							<div class="icisb-card__body">
								<h3><?php echo esc_html( isset( $icisb_child_row['title'] ) ? $icisb_child_row['title'] : '' ); ?></h3>
								<?php if ( ! empty( $icisb_child_row['text'] ) ) : ?>
									<p><?php echo esc_html( $icisb_child_row['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( '' !== $icisb_child_item['extra_content'] ) : ?>
		<section class="icisb-svc__section icisb-wrap" aria-label="<?php esc_attr_e( 'More information', 'icisb-child' ); ?>">
			<div class="icisb-prose"><?php echo wp_kses_post( $icisb_child_item['extra_content'] ); ?></div>
		</section>
	<?php endif; ?>

	<?php if ( $icisb_child_more ) : ?>
		<section class="icisb-svc__section icisb-wrap" aria-labelledby="svc-more">
			<h2 id="svc-more"><?php esc_html_e( 'More details', 'icisb-child' ); ?></h2>
			<dl class="icisb-svc__more">
				<?php foreach ( $icisb_child_more as $icisb_child_row ) : ?>
					<div>
						<dt><?php echo esc_html( $icisb_child_row['label'] ); ?></dt>
						<dd><?php echo wp_kses_post( $icisb_child_row['html'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</section>
	<?php endif; ?>

	<?php if ( $icisb_child_item['faq'] ) : ?>
		<section class="icisb-svc__section icisb-svc__section--tint" aria-labelledby="svc-faq">
			<div class="icisb-wrap">
				<h2 id="svc-faq"><?php esc_html_e( 'Frequently asked questions', 'icisb-child' ); ?></h2>
				<div class="icisb-svc__faq">
					<?php foreach ( $icisb_child_item['faq'] as $icisb_child_row ) : ?>
						<details>
							<summary><?php echo esc_html( isset( $icisb_child_row['question'] ) ? $icisb_child_row['question'] : '' ); ?></summary>
							<p><?php echo esc_html( isset( $icisb_child_row['answer'] ) ? $icisb_child_row['answer'] : '' ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $icisb_child_item['related'] ) : ?>
		<section class="icisb-svc__section icisb-wrap" aria-labelledby="svc-related">
			<h2 id="svc-related"><?php esc_html_e( 'Related services', 'icisb-child' ); ?></h2>
			<ul class="icisb-svc__grid">
				<?php foreach ( array_slice( $icisb_child_item['related'], 0, 3 ) as $icisb_child_row ) : ?>
					<li class="icisb-card icisb-card--lift">
						<div class="icisb-card__body">
							<p class="icisb-eyebrow"><?php echo esc_html( 'corporate' === $icisb_child_row['type'] ? __( 'Corporate Training', 'icisb-child' ) : __( 'Consultancy', 'icisb-child' ) ); ?></p>
							<h3><a href="<?php echo esc_url( $icisb_child_row['url'] ); ?>"><?php echo esc_html( $icisb_child_row['title'] ); ?></a></h3>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( '' !== $icisb_child_cta_url ) : ?>
		<section class="icisb-svc__closing icisb-on-dark" aria-labelledby="svc-closing">
			<div class="icisb-wrap">
				<h2 id="svc-closing"><?php esc_html_e( 'Talk to our team', 'icisb-child' ); ?></h2>
				<p><?php esc_html_e( 'Tell us what your organisation needs and we will get back to you.', 'icisb-child' ); ?></p>
				<a class="icisb-btn icisb-btn--gold" href="<?php echo esc_url( $icisb_child_cta_url ); ?>"><?php echo esc_html( $icisb_child_cta_text ); ?></a>
			</div>
		</section>
	<?php endif; ?>
</article>
