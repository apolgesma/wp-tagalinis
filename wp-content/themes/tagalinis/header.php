<?php
/**
 * Site header: brand, primary navigation, phone, booking button and mobile menu.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_biz   = tagalinis_business();
$tl_tel   = preg_replace( '/[^0-9+]/', '', '+1' . $tl_biz['phone'] );
$tl_items = tagalinis_nav_items();
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="tl-skiplink" href="#main"><?php esc_html_e( 'Skip to content', 'tagalinis' ); ?></a>

<header class="tl-header" data-tl-header>
	<div class="tl-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="tl-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<svg class="tl-brand__mark" viewBox="0 0 28 28" aria-hidden="true" focusable="false">
					<path d="M3 3h22v22H3z" fill="none" stroke="currentColor" stroke-width="2.4"/>
					<path d="M14 3v9M3 14h6" stroke="currentColor" stroke-width="2.4"/>
					<path d="M25 25a11 11 0 0 0-11-11" fill="none" stroke="currentColor" stroke-width="1.2" stroke-dasharray="2 2"/>
				</svg>
				<span class="tl-brand__name"><?php echo esc_html( $tl_biz['name'] ); ?></span>
			</a>
		<?php endif; ?>
		<span class="tl-header__sample"><?php esc_html_e( 'Sample site', 'tagalinis' ); ?></span>

		<nav class="tl-nav" aria-label="<?php esc_attr_e( 'Primary', 'tagalinis' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'tl-nav__list',
						'depth'          => 1,
					)
				);
			} else {
				echo '<ul class="tl-nav__list">';
				foreach ( $tl_items as $tl_item ) {
					printf( '<li><a class="tl-nav__link" href="%s">%s</a></li>', esc_url( tagalinis_anchor( $tl_item[1] ) ), esc_html( $tl_item[0] ) );
				}
				echo '</ul>';
			}
			?>
			<span class="tl-nav__bar" aria-hidden="true"></span>
		</nav>

		<a class="tl-header__phone" href="tel:<?php echo esc_attr( $tl_tel ); ?>"><?php echo esc_html( $tl_biz['phone'] ); ?></a>
		<a class="tl-btn tl-btn--accent tl-btn--sm tl-header__cta" href="<?php echo esc_url( tagalinis_anchor( 'book' ) ); ?>"><?php esc_html_e( 'Book a clean', 'tagalinis' ); ?></a>
		<a class="tl-menu-btn" href="#footer-nav" data-tl-menu-btn aria-controls="tl-menu" data-close-label="<?php esc_attr_e( 'Close', 'tagalinis' ); ?>">
			<span class="tl-menu-btn__label"><?php esc_html_e( 'Menu', 'tagalinis' ); ?></span>
			<span class="tl-menu-btn__icon" aria-hidden="true"><span></span><span></span></span>
		</a>
	</div>

	<div class="tl-menu" id="tl-menu" hidden>
		<nav aria-label="<?php esc_attr_e( 'Menu', 'tagalinis' ); ?>">
			<ol class="tl-menu__list">
				<?php foreach ( $tl_items as $tl_i => $tl_item ) : ?>
					<li><a class="tl-menu__link" href="<?php echo esc_url( tagalinis_anchor( $tl_item[1] ) ); ?>"><span class="tl-menu__num"><?php echo esc_html( sprintf( '%02d', $tl_i + 1 ) ); ?></span><?php echo esc_html( $tl_item[0] ); ?></a></li>
				<?php endforeach; ?>
				<li><a class="tl-menu__link" href="<?php echo esc_url( tagalinis_anchor( 'quote' ) ); ?>"><span class="tl-menu__num"><?php echo esc_html( sprintf( '%02d', count( $tl_items ) + 1 ) ); ?></span><?php esc_html_e( 'Price your apartment', 'tagalinis' ); ?></a></li>
			</ol>
		</nav>
		<div class="tl-menu__foot">
			<a class="tl-btn tl-btn--accent" href="<?php echo esc_url( tagalinis_anchor( 'book' ) ); ?>"><?php esc_html_e( 'Book a clean', 'tagalinis' ); ?></a>
			<a class="tl-menu__phone" href="tel:<?php echo esc_attr( $tl_tel ); ?>"><?php echo esc_html( $tl_biz['phone'] ); ?></a>
			<p class="tl-menu__meta"><?php echo esc_html( $tl_biz['hours'] ); ?> · <?php echo esc_html( $tl_biz['base'] ); ?></p>
		</div>
	</div>
</header>

<main id="main" class="tl-main" tabindex="-1">
