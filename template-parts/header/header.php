<?php
/**
 * Header bar. Below 1320px the panel becomes a full-height sheet.
 *
 * @package ICISB_Hello_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="icisb-header">
	<div class="icisb-header__bar icisb-wrap">
		<?php get_template_part( 'template-parts/header/brand' ); ?>

		<button type="button" class="icisb-header__icon icisb-header__menu-toggle" aria-expanded="false" aria-controls="icisb-panel">
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'icisb-child' ); ?></span>
			<?php
			icisb_child_icon( 'menu' );
			icisb_child_icon( 'close' );
			?>
		</button>

		<div class="icisb-header__panel" id="icisb-panel">
			<div class="icisb-header__sheet-search">
				<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'icisb-search-sheet' ) ); ?>
			</div>

			<nav class="icisb-header__nav" aria-label="<?php esc_attr_e( 'Main', 'icisb-child' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'icisb-menu',
						'depth'          => 2,
						'fallback_cb'    => 'icisb_child_menu_fallback',
					)
				);
				?>
			</nav>

			<nav class="icisb-header__utility" aria-label="<?php esc_attr_e( 'Help and policies', 'icisb-child' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'header-utility',
						'container'      => false,
						'menu_class'     => 'icisb-menu-utility',
						'depth'          => 1,
						'fallback_cb'    => 'icisb_child_menu_fallback',
					)
				);
				?>
			</nav>

			<button type="button" class="icisb-header__icon icisb-header__search-toggle" aria-expanded="false" aria-controls="icisb-searchbar">
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'icisb-child' ); ?></span>
				<?php icisb_child_icon( 'search' ); ?>
			</button>

			<div class="icisb-header__actions">
				<a class="icisb-btn icisb-btn--navy icisb-btn--small" href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Explore Our Services', 'icisb-child' ); ?></a>
				<a class="icisb-btn icisb-btn--gold icisb-btn--small" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Enquire Now', 'icisb-child' ); ?></a>
			</div>
		</div>
	</div>

	<div class="icisb-header__searchbar" id="icisb-searchbar">
		<div class="icisb-wrap">
			<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'icisb-search-bar' ) ); ?>
		</div>
	</div>
</header>
