<?php
/**
 * Line drawings for the before/after cases (elevations in the plan's drawing style).
 *
 * Each case is drawn twice from the same function, clean and soiled, so the compare
 * slider lines up exactly. All drawings are illustrations of sample cases.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shade card colours, 1 (new) to 5 (never cleaned). Shared with the story.
 *
 * @return string[]
 */
function tagalinis_shades() {
	return array( '#EFEBE2', '#DCD3C2', '#C3B69C', '#A69574', '#7F6E50' );
}

/**
 * Before/after cases (sample).
 *
 * @return array[]
 */
function tagalinis_cases() {
	return array(
		'grout' => array(
			'tab'   => __( 'Bath grout', 'tagalinis' ),
			'title' => __( 'Bathroom tile and grout, Astoria', 'tagalinis' ),
			'meta'  => __( 'Deep clean · 1 bedroom · 70 min on the bath', 'tagalinis' ),
			'note'  => __( 'Brushed with a pH-neutral cleaner. No bleach on coloured grout.', 'tagalinis' ),
			'from'  => 4,
			'to'    => 1,
		),
		'hood'  => array(
			'tab'   => __( 'Range hood', 'tagalinis' ),
			'title' => __( 'Range hood and backsplash, Harlem', 'tagalinis' ),
			'meta'  => __( 'Deep clean · 2 bedrooms · 40 min on the hood', 'tagalinis' ),
			'note'  => __( 'Filters soaked while we work, hood degreased inside and out.', 'tagalinis' ),
			'from'  => 5,
			'to'    => 1,
		),
		'oven'  => array(
			'tab'   => __( 'Oven', 'tagalinis' ),
			'title' => __( 'Inside the oven, Park Slope', 'tagalinis' ),
			'meta'  => __( 'Move-out · studio · 55 min on the oven', 'tagalinis' ),
			'note'  => __( 'Steam pass, then a scraper on the glass. One visit, no overnight paste.', 'tagalinis' ),
			'from'  => 5,
			'to'    => 2,
		),
	);
}

/**
 * Print a case drawing.
 *
 * @param string $case  Case key.
 * @param bool   $dirty Soiled version.
 */
function tagalinis_case_svg( $case, $dirty ) {
	$c      = tagalinis_cases()[ $case ];
	$shades = tagalinis_shades();
	$soil   = $shades[ ( $dirty ? $c['from'] : $c['to'] ) - 1 ];
	$label  = $dirty ? __( 'before', 'tagalinis' ) : __( 'after', 'tagalinis' );
	$hatch  = 'tl-h-' . $case . ( $dirty ? '-d' : '-c' );

	printf(
		'<svg class="tl-draw" viewBox="0 0 640 420" role="img" aria-label="%s" focusable="false">',
		esc_attr( sprintf( /* translators: 1: case title, 2: before/after */ __( 'Illustration: %1$s, %2$s', 'tagalinis' ), $c['title'], $label ) )
	);
	echo '<defs><pattern id="' . esc_attr( $hatch ) . '" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M0 3.5H7" stroke="#7F6E50" stroke-width="1.3"/></pattern></defs>';
	echo '<rect class="tl-draw__wall" width="640" height="420"/>';

	if ( 'grout' === $case ) {
		// Subway tile wall: grout shows through 3-unit gaps between tiles.
		printf( '<rect x="30" y="24" width="580" height="276" fill="%s"/>', esc_attr( $soil ) );
		echo '<g class="tl-draw__tile">';
		for ( $row = 0; $row < 8; $row++ ) {
			$y   = 24 + $row * 34.5;
			$off = ( $row % 2 ) ? -32 : 0;
			for ( $x = 30 + $off; $x < 610; $x += 64 ) {
				$x0 = max( 30, $x + 1.5 );
				$x1 = min( 610, $x + 62.5 );
				if ( $x1 - $x0 < 4 ) {
					continue;
				}
				if ( $x0 > 452 && $x1 < 548 && $row >= 2 && $row <= 4 ) {
					continue; // the niche.
				}
				printf( '<rect x="%.1f" y="%.1f" width="%.1f" height="31.5" rx="1.5"/>', $x0, $y + 1.5, $x1 - $x0 );
			}
		}
		echo '</g>';
		echo '<rect class="tl-draw__fix" x="452" y="93" width="96" height="103" rx="2"/>';
		echo '<g class="tl-draw__line"><rect x="468" y="140" width="16" height="54" rx="3"/><rect x="492" y="152" width="14" height="42" rx="3"/><rect x="514" y="132" width="18" height="62" rx="4"/></g>';
		echo '<g class="tl-draw__line"><circle cx="300" cy="182" r="26"/><circle cx="300" cy="182" r="8"/><path d="M300 182L320 168"/><rect x="288" y="272" width="24" height="20" rx="4"/><path d="M300 292V300"/></g>';
		echo '<rect class="tl-draw__fix" x="14" y="300" width="612" height="30" rx="4"/><rect class="tl-draw__fix" x="24" y="330" width="592" height="70"/>';
		echo '<path class="tl-draw__line" d="M24 350H616M24 380H616"/>';
		if ( $dirty ) {
			echo '<rect x="30" y="232" width="580" height="68" fill="url(#' . esc_attr( $hatch ) . ')" opacity=".55"/>';
			echo '<g fill="#5e5038">';
			foreach ( array( 46, 88, 131, 170, 214, 259, 333, 371, 418, 462, 507, 551, 590 ) as $i => $x ) {
				printf( '<circle cx="%d" cy="%d" r="%.1f"/>', $x, 294 - ( $i % 3 ) * 3, 1.6 + ( $i % 2 ) );
			}
			echo '</g>';
			echo '<path d="M296 296c-2 10 2 18-2 26M306 296c2 8-1 14 2 22" stroke="#A69574" stroke-width="2" fill="none"/>';
			echo '<path d="M60 304c30-4 60 4 90 0s60-6 100 0" stroke="#A69574" stroke-width="5" fill="none" opacity=".6"/>';
		}
	} elseif ( 'hood' === $case ) {
		// Backsplash of square tiles behind a range.
		printf( '<rect x="60" y="150" width="520" height="150" fill="%s"/>', esc_attr( $soil ) );
		echo '<g class="tl-draw__tile">';
		for ( $y = 150; $y < 300; $y += 37.5 ) {
			for ( $x = 60; $x < 580; $x += 37.14 ) {
				printf( '<rect x="%.1f" y="%.1f" width="34.1" height="34.5" rx="1"/>', $x + 1.5, $y + 1.5 );
			}
		}
		echo '</g>';
		echo '<path class="tl-draw__fix" d="M200 24H440L500 140H140Z"/>';
		echo '<rect class="tl-draw__fix" x="140" y="140" width="360" height="14"/>';
		echo '<path class="tl-draw__line" d="M160 147H480M200 24V8M440 24V8"/>';
		echo '<g class="tl-draw__line"><path d="M175 140V154M210 140V154M245 140V154M280 140V154M315 140V154M350 140V154M385 140V154M420 140V154M455 140V154"/></g>';
		echo '<rect class="tl-draw__fix" x="110" y="300" width="420" height="30"/>';
		echo '<g class="tl-draw__line"><ellipse cx="220" cy="300" rx="44" ry="6"/><path d="M182 300V262H258V300"/><path d="M174 270H182M258 270H266"/></g>';
		echo '<rect class="tl-draw__fix" x="110" y="330" width="420" height="80"/>';
		echo '<g class="tl-draw__line"><circle cx="170" cy="348" r="7"/><circle cx="230" cy="348" r="7"/><circle cx="410" cy="348" r="7"/><circle cx="470" cy="348" r="7"/><rect x="150" y="364" width="340" height="40" rx="3"/><path d="M190 372H450"/></g>';
		if ( $dirty ) {
			echo '<path d="M200 24H440L500 140H140Z" fill="url(#' . esc_attr( $hatch ) . ')" opacity=".8"/>';
			echo '<rect x="140" y="140" width="360" height="14" fill="#7F6E50" opacity=".85"/>';
			echo '<path d="M180 154c0 10 2 18 0 26M262 154c0 8 3 14 0 22M344 154c-1 14 2 22 0 34M430 154c1 9-1 16 1 24" stroke="#7F6E50" stroke-width="3" stroke-linecap="round" fill="none"/>';
			echo '<g fill="#7F6E50">';
			foreach ( array( array( 150, 240 ), array( 172, 262 ), array( 200, 226 ), array( 268, 250 ), array( 300, 276 ), array( 330, 236 ), array( 352, 264 ), array( 404, 246 ), array( 436, 282 ), array( 470, 238 ), array( 496, 268 ), array( 236, 284 ) ) as $i => $pt ) {
				printf( '<circle cx="%d" cy="%d" r="%.1f"/>', $pt[0], $pt[1], 2 + ( $i % 3 ) );
			}
			echo '</g>';
			echo '<path d="M140 314c40-6 90 6 140-2s90 4 120-2 60 6 100 0" stroke="#7F6E50" stroke-width="6" fill="none" opacity=".55"/>';
		}
	} else {
		// Oven front, door window.
		echo '<rect class="tl-draw__fix" x="140" y="24" width="360" height="380" rx="6"/>';
		echo '<rect class="tl-draw__fix" x="140" y="24" width="360" height="54" rx="6"/>';
		echo '<g class="tl-draw__line"><circle cx="190" cy="51" r="13"/><circle cx="240" cy="51" r="13"/><circle cx="400" cy="51" r="13"/><circle cx="450" cy="51" r="13"/><rect x="290" y="40" width="60" height="22" rx="3"/></g>';
		echo '<path class="tl-draw__line" d="M190 108H450" stroke-width="5"/>';
		printf( '<rect x="186" y="136" width="268" height="206" rx="16" fill="%s" class="tl-draw__glass"/>', esc_attr( $dirty ? '#3c3326' : '#e1eef0' ) );
		echo '<g class="tl-draw__line"><path d="M206 214H434M206 280H434"/><path d="M206 220H434M206 286H434" opacity=".5"/></g>';
		if ( $dirty ) {
			echo '<rect x="186" y="136" width="268" height="206" rx="16" fill="url(#' . esc_attr( $hatch ) . ')" opacity=".7"/>';
			echo '<path d="M210 342c2 14-2 24 1 38M300 342c-1 10 2 18 0 30M398 342c1 12-1 20 1 32" stroke="#7F6E50" stroke-width="4" stroke-linecap="round" fill="none"/>';
			echo '<g fill="#7F6E50"><circle cx="170" cy="190" r="4"/><circle cx="478" cy="260" r="3"/><circle cx="166" cy="300" r="3"/><circle cx="470" cy="170" r="4"/></g>';
		} else {
			echo '<path d="M220 160L300 320M250 160L320 300" stroke="#fff" stroke-width="5" opacity=".6"/>';
		}
		echo '<rect x="186" y="136" width="268" height="206" rx="16" fill="none" class="tl-draw__line" stroke-width="2"/>';
	}
	echo '</svg>';
}
