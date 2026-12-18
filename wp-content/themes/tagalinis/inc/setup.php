<?php
/**
 * Theme supports and menus.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports.
 */
function tagalinis_setup() {
	load_theme_textdomain( 'tagalinis', TAGALINIS_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'tagalinis' ),
			'footer'  => __( 'Footer navigation', 'tagalinis' ),
		)
	);
}
add_action( 'after_setup_theme', 'tagalinis_setup' );

/**
 * Search engines: the theme follows WordPress's own "Search engine visibility"
 * setting (Settings → Reading). With "Discourage search engines" ticked, core sends
 * noindex and a disallow-all robots.txt; this adds a note that the demo is fictional.
 *
 * @param string $output Robots.txt body.
 * @param string $public The blog_public option.
 * @return string
 */
function tagalinis_robots_txt( $output, $public = '1' ) {
	return "# Demo website with fictional content.\n" . $output;
}
add_filter( 'robots_txt', 'tagalinis_robots_txt', 99, 2 );

/**
 * Favicon: the brand mark, unless a Site Icon is set in the Customizer (core prints
 * that one). Without any icon, browsers request /favicon.ico and log a 404.
 */
function tagalinis_favicon() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( TAGALINIS_URI . '/assets/img/favicon.svg' ) );
}
add_action( 'wp_head', 'tagalinis_favicon', 3 );

/**
 * Meta description: the page's excerpt on singular views, otherwise a summary of
 * the site (the tagline, or the theme's description of the demo).
 */
function tagalinis_meta_description() {
	$text = '';
	if ( ! is_front_page() && is_singular() ) {
		$text = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_queried_object_id() ) ) ), 30, '…' );
	}
	if ( '' === trim( $text ) ) {
		$text = tagalinis_opt( 'meta_description', __( 'TagaLinis is a fictional New York home-cleaning service, shown room by room: a crew of two, flat prices by apartment size, and a booking form. A demo WordPress theme with sample content.', 'tagalinis' ) );
	}
	$text = (string) apply_filters( 'tagalinis_meta_description', $text );
	if ( '' !== trim( $text ) ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $text ) ) );
	}
}
add_action( 'wp_head', 'tagalinis_meta_description', 2 );

/**
 * Document title for the front page.
 *
 * @param array $parts Title parts.
 * @return array
 */
function tagalinis_title_parts( $parts ) {
	if ( is_front_page() ) {
		$parts['tagline'] = __( 'Home cleaning in New York, room by room (demo)', 'tagalinis' );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'tagalinis_title_parts' );
