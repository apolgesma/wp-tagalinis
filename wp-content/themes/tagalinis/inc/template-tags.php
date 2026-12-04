<?php
/**
 * Small template helpers.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme option with a default (Customizer-backed).
 *
 * @param string $key     Theme mod key without prefix.
 * @param string $default Default value.
 * @return string
 */
function tagalinis_opt( $key, $default = '' ) {
	$value = get_theme_mod( 'tagalinis_' . $key, $default );
	return ( '' === $value || null === $value ) ? $default : $value;
}

/**
 * Wrap each word of a plain-text heading in mask spans for the scroll story.
 *
 * Words stay inline text, so the heading reads normally without CSS or JS.
 *
 * @param string $text Plain text.
 * @return string Escaped HTML.
 */
function tagalinis_split_words( $text ) {
	$words = preg_split( '/\s+/u', trim( (string) $text ) );
	$out   = array();
	foreach ( $words as $word ) {
		$out[] = '<span class="tl-w"><span class="tl-w__i">' . esc_html( $word ) . '</span></span>';
	}
	return implode( ' ', $out );
}

/**
 * Back-and-forth "scrub" path that covers a rectangle, used as the erase stroke.
 *
 * @param float $x    Left.
 * @param float $y    Top.
 * @param float $w    Width.
 * @param float $h    Height.
 * @param float $step Row spacing.
 * @return string SVG path data.
 */
function tagalinis_zigzag( $x, $y, $w, $h, $step = 60 ) {
	$rows = max( 1, (int) ceil( $h / $step ) );
	$d    = '';
	for ( $i = 0; $i < $rows; $i++ ) {
		$yy   = $y + $step / 2 + $i * $step;
		$from = ( 0 === $i % 2 ) ? $x : $x + $w;
		$to   = ( 0 === $i % 2 ) ? $x + $w : $x;
		$d   .= ( 0 === $i ? 'M' : 'L' ) . round( $from ) . ' ' . round( $yy - $step * 0.18 ) . 'L' . round( $to ) . ' ' . round( $yy + $step * 0.18 );
	}
	return $d;
}

/**
 * Print attributes from an associative array.
 *
 * @param array $attrs Attributes.
 * @return string
 */
function tagalinis_attrs( $attrs ) {
	$out = '';
	foreach ( $attrs as $name => $value ) {
		$out .= ' ' . $name . '="' . esc_attr( $value ) . '"';
	}
	return $out;
}

/**
 * Link to a homepage section: a bare #anchor on the front page, home URL + anchor elsewhere.
 *
 * @param string $id Section id without #.
 * @return string
 */
function tagalinis_anchor( $id ) {
	return ( is_front_page() ? '' : home_url( '/' ) ) . '#' . $id;
}

/**
 * Format a price.
 *
 * @param int|string $n Amount.
 * @return string
 */
function tagalinis_money( $n ) {
	return is_numeric( $n ) ? '$' . number_format_i18n( (float) $n ) : (string) $n;
}

/**
 * Primary navigation items (used when no menu is assigned).
 *
 * @return array[] [ label, anchor id ]
 */
function tagalinis_nav_items() {
	return array(
		array( __( 'Services', 'tagalinis' ), 'services' ),
		array( __( 'Before / after', 'tagalinis' ), 'results' ),
		array( __( 'Prices', 'tagalinis' ), 'pricing' ),
		array( __( 'Reviews', 'tagalinis' ), 'reviews' ),
		array( __( 'FAQ', 'tagalinis' ), 'faq' ),
	);
}

/**
 * Small "sample" tag for fictional content.
 *
 * @param string $text Label text.
 */
function tagalinis_sample_tag( $text = '' ) {
	printf( '<span class="tl-sample">%s</span>', esc_html( $text ? $text : __( 'Sample', 'tagalinis' ) ) );
}
