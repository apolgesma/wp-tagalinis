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
 * Demo site: ask search engines to stay away (robots.txt and a noindex meta).
 *
 * @param string $output Robots.txt body.
 * @return string
 */
function tagalinis_robots_txt( $output ) {
	return "# Demo website with fictional content.\nUser-agent: *\nDisallow: /\n";
}
add_filter( 'robots_txt', 'tagalinis_robots_txt', 99 );

/**
 * Noindex every page of the demo.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function tagalinis_wp_robots( $robots ) {
	$robots['noindex']  = true;
	$robots['nofollow'] = true;
	return $robots;
}
add_filter( 'wp_robots', 'tagalinis_wp_robots' );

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
