<?php
/**
 * Static preview renderer: runs the real theme templates with minimal WordPress stubs.
 *
 * Usage: php render.php front|404 > page.html
 *
 * Only what the templates call is stubbed. Assets come from the same
 * assets/manifest.json the theme enqueues, so both load the same files in the same
 * order. TAGALINIS_STATIC makes the theme use its demo content and switches the
 * booking form to demo mode (nothing is sent or stored).
 */

$tl_page = isset( $argv[1] ) ? $argv[1] : 'front';

define( 'ABSPATH', __DIR__ . '/' );
define( 'TAGALINIS_STATIC', true );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'DAY_IN_SECONDS', 86400 );
$GLOBALS['tl_theme_dir'] = realpath( __DIR__ . '/../../wp-content/themes/tagalinis' );
$GLOBALS['tl_is_front']  = 'front' === $tl_page;
// The 404 page is served at any URL by static hosts, so it needs root-based links.
// TL_BASE is the site's base path (default "/"; e.g. "/tagalinis/" on a project host).
$GLOBALS['tl_base'] = 'front' === $tl_page ? './' : ( getenv( 'TL_BASE' ) ? getenv( 'TL_BASE' ) : '/' );
$GLOBALS['tl_hooks']     = array();
$GLOBALS['tl_styles']    = array();
$GLOBALS['tl_scripts']   = array();

/* ---- Hooks ---- */
function add_action( $hook, $cb, $prio = 10 ) {
	$GLOBALS['tl_hooks'][ $hook ][ $prio ][] = $cb;
}
function add_filter( $hook, $cb, $prio = 10 ) {
	add_action( $hook, $cb, $prio );
}
function remove_action( $hook, $cb, $prio = 10 ) {}
function __return_false() { return false; }
function do_action( $hook ) {
	if ( empty( $GLOBALS['tl_hooks'][ $hook ] ) ) {
		return;
	}
	ksort( $GLOBALS['tl_hooks'][ $hook ] );
	foreach ( $GLOBALS['tl_hooks'][ $hook ] as $cbs ) {
		foreach ( $cbs as $cb ) {
			call_user_func( $cb );
		}
	}
}
function apply_filters( $hook, $value ) {
	if ( empty( $GLOBALS['tl_hooks'][ $hook ] ) ) {
		return $value;
	}
	ksort( $GLOBALS['tl_hooks'][ $hook ] );
	foreach ( $GLOBALS['tl_hooks'][ $hook ] as $cbs ) {
		foreach ( $cbs as $cb ) {
			$value = call_user_func( $cb, $value );
		}
	}
	return $value;
}

/* ---- i18n and escaping ---- */
function __( $t, $d = '' ) { return $t; }
function _n( $s, $p, $n, $d = '' ) { return 1 === (int) $n ? $s : $p; }
function esc_html( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $t ) { return esc_html( $t ); }
function esc_textarea( $t ) { return esc_html( $t ); }
function esc_url( $u ) { return esc_html( $u ); }
function esc_html__( $t, $d = '' ) { return esc_html( $t ); }
function esc_html_e( $t, $d = '' ) { echo esc_html( $t ); }
function esc_attr_e( $t, $d = '' ) { echo esc_attr( $t ); }
function wp_json_encode( $v ) { return json_encode( $v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ); }
function number_format_i18n( $n, $d = 0 ) { return number_format( $n, $d ); }
function wp_list_pluck( $list, $field ) { return array_map( function ( $x ) use ( $field ) { return $x[ $field ]; }, $list ); }
function wp_parse_args( $a, $d ) { return array_merge( $d, (array) $a ); }
function checked( $a, $b = true ) { if ( (string) $a === (string) $b ) { echo ' checked="checked"'; } }
function selected( $a, $b = true ) { if ( (string) $a === (string) $b ) { echo ' selected="selected"'; } }
function wp_date( $f ) { return gmdate( $f ); }
function wp_strip_all_tags( $t ) { return strip_tags( $t ); }

/* ---- Site and theme ---- */
function get_template_directory() { return $GLOBALS['tl_theme_dir']; }
function get_template_directory_uri() { return rtrim( $GLOBALS['tl_base'], '/' ); }
function home_url( $p = '' ) { return $GLOBALS['tl_base'] . ltrim( $p, '/' ); }
function admin_url( $p = '' ) { return '#'; }
function get_bloginfo( $k = '' ) { return 'name' === $k ? 'TagaLinis' : ''; }
function bloginfo( $k ) { echo esc_html( 'charset' === $k ? 'UTF-8' : get_bloginfo( $k ) ); }
function language_attributes() { echo 'lang="en-US"'; }
function get_theme_mod( $k, $d = '' ) { return $d; }
function get_option( $k ) { return ''; }
function is_front_page() { return $GLOBALS['tl_is_front']; }
function is_404() { return ! $GLOBALS['tl_is_front']; }
function is_singular() { return false; }
function has_custom_logo() { return false; }
function has_nav_menu( $l ) { return false; }
function body_class() { echo 'class="' . ( is_front_page() ? 'home' : 'error404' ) . ' tl-static"'; }
function wp_body_open() {}
function load_theme_textdomain() {}
function add_theme_support() {}
function register_nav_menus() {}
function register_post_type() {}
function register_post_meta() {}
function get_search_query() { return ''; }
function get_search_form() {
	echo '<form role="search" class="search-form" action="#" onsubmit="return false"><label><span class="screen-reader-text">Search for:</span><input type="search" class="search-field" placeholder="Search is not available in the static preview" disabled></label><input type="submit" class="search-submit" value="Search" disabled></form>';
}
function wp_get_theme() {
	return new class() {
		public function get( $k ) { return '0'; }
	};
}
function wp_nonce_field() {}

/* ---- Templates ---- */
function get_header() { require get_template_directory() . '/header.php'; }
function get_footer() { require get_template_directory() . '/footer.php'; }
function get_template_part( $slug ) { require get_template_directory() . '/' . $slug . '.php'; }

/* ---- Assets ---- */
function wp_enqueue_style( $h, $src ) { $GLOBALS['tl_styles'][ $h ] = $src; }
function wp_enqueue_script( $h, $src ) { $GLOBALS['tl_scripts'][ $h ] = $src; }
function wp_dequeue_style( $h ) { unset( $GLOBALS['tl_styles'][ $h ] ); }
function tl_print_styles() {
	foreach ( $GLOBALS['tl_styles'] as $h => $src ) {
		printf( '<link rel="stylesheet" id="%s-css" href="%s">' . "\n", esc_attr( $h ), esc_url( $src ) );
	}
}
function wp_head() {
	do_action( 'wp_enqueue_scripts' );
	add_action( 'wp_head', 'tl_print_styles', 8 );
	$title = is_front_page() ? 'TagaLinis – Home cleaning in New York, room by room (demo)' : 'Page not found – TagaLinis (demo)';
	echo '<title>' . esc_html( $title ) . "</title>\n";
	// TL_NOINDEX=1 keeps search engines away (the build writes a matching robots.txt).
	if ( getenv( 'TL_NOINDEX' ) ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
	do_action( 'wp_head' );
}
function wp_footer() {
	foreach ( $GLOBALS['tl_scripts'] as $h => $src ) {
		printf( '<script src="%s" id="%s-js" defer></script>' . "\n", esc_url( $src ), esc_attr( $h ) );
	}
	do_action( 'wp_footer' );
}

require get_template_directory() . '/functions.php';
do_action( 'after_setup_theme' );

require get_template_directory() . '/' . ( 'front' === $tl_page ? 'front-page.php' : '404.php' );
