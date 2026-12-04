<?php
/**
 * Schematic coverage map of New York (not to scale). One shared drawing, two crops:
 * a wide one for larger screens and a square one with bigger labels for phones.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_manhattan = '330,30 362,40 344,200 318,330 292,430 266,482 244,472 254,400 270,300 290,180 312,60';
$tl_label     = __( 'Schematic map: TagaLinis covers Manhattan below 110th Street, western Queens and north Brooklyn, from a studio in Woodside, Queens. Not to scale.', 'tagalinis' );

/*
 * Labels: [ x, y, text, class ]. Wide crop uses them as is; square crop uses the large set.
 */
$tl_lbl_wide = array(
	array( 296, 250, __( 'Manhattan', 'tagalinis' ), 'tl-map__boro tl-map__boro--v' ),
	array( 640, 300, __( 'Queens', 'tagalinis' ), 'tl-map__boro' ),
	array( 400, 540, __( 'Brooklyn', 'tagalinis' ), 'tl-map__boro' ),
	array( 600, 60, __( 'Bronx', 'tagalinis' ), 'tl-map__boro tl-map__boro--out' ),
	array( 110, 300, __( 'New Jersey', 'tagalinis' ), 'tl-map__boro tl-map__boro--out' ),
	array( 372, 150, __( '110th St', 'tagalinis' ), 'tl-map__small' ),
);
$tl_lbl_sq = array(
	array( 300, 258, __( 'Manhattan', 'tagalinis' ), 'tl-map__boro tl-map__boro--v' ),
	array( 590, 400, __( 'Queens', 'tagalinis' ), 'tl-map__boro' ),
	array( 410, 530, __( 'Brooklyn', 'tagalinis' ), 'tl-map__boro' ),
	array( 372, 146, __( '110th', 'tagalinis' ), 'tl-map__small' ),
);
$tl_pin = array( 528, 262 );
?>
<svg class="tl-map__defs" width="0" height="0" aria-hidden="true" focusable="false">
	<defs>
		<pattern id="tl-map-hatch" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M0 4.5H9" stroke="#2b5e47" stroke-width="2"/></pattern>
		<clipPath id="tl-map-clip-man"><polygon points="<?php echo esc_attr( $tl_manhattan ); ?>"/></clipPath>
		<clipPath id="tl-map-clip-q"><path d="M400 190L520 165 900 150V700H560L560 600 520 470 470 400 420 330 385 260Z"/></clipPath>
		<clipPath id="tl-map-clip-bk"><path d="M300 520L330 450 370 385 420 330 470 400 520 470 560 600V700H260L250 580Z"/></clipPath>
		<g id="tl-nyc-geo">
			<rect class="tl-map__water" x="-100" y="-100" width="1000" height="800"/>
			<path class="tl-map__land tl-map__land--out" d="M-100 -100H272L262 100 240 250 214 400 190 700H-100Z"/>
			<path class="tl-map__land tl-map__land--out" d="M362 -100H900V120L520 140 420 110 372 60Z"/>
			<polygon class="tl-map__land" points="<?php echo esc_attr( $tl_manhattan ); ?>"/>
			<path class="tl-map__land" d="M400 190L520 165 900 150V700H560L560 600 520 470 470 400 420 330 385 260Z"/>
			<path class="tl-map__land" d="M300 520L330 450 370 385 420 330 470 400 520 470 560 600V700H260L250 580Z"/>
			<rect class="tl-map__cover" x="200" y="150" width="200" height="360" clip-path="url(#tl-map-clip-man)"/>
			<rect class="tl-map__cover" x="380" y="150" width="240" height="250" clip-path="url(#tl-map-clip-q)"/>
			<rect class="tl-map__cover" x="240" y="320" width="320" height="210" clip-path="url(#tl-map-clip-bk)"/>
			<path class="tl-map__line" d="M298 150H368"/>
			<path class="tl-map__line tl-map__line--route" d="M<?php echo esc_attr( $tl_pin[0] . ' ' . $tl_pin[1] ); ?>C470 270 420 260 352 250"/>
		</g>
	</defs>
</svg>

<svg class="tl-map__svg tl-map__svg--wide" viewBox="40 20 720 560" role="img" aria-label="<?php echo esc_attr( $tl_label ); ?>" focusable="false">
	<use href="#tl-nyc-geo"/>
	<?php foreach ( $tl_lbl_wide as $tl_l ) : ?>
		<text class="<?php echo esc_attr( $tl_l[3] ); ?>" x="<?php echo esc_attr( $tl_l[0] ); ?>" y="<?php echo esc_attr( $tl_l[1] ); ?>"<?php echo false !== strpos( $tl_l[3], '--v' ) ? ' transform="rotate(-78 ' . esc_attr( $tl_l[0] . ' ' . $tl_l[1] ) . ')"' : ''; ?>><?php echo esc_html( $tl_l[2] ); ?></text>
	<?php endforeach; ?>
	<g class="tl-map__pin" transform="translate(<?php echo esc_attr( $tl_pin[0] . ' ' . $tl_pin[1] ); ?>)">
		<circle r="9"/><circle r="3" class="tl-map__pin-dot"/>
		<text x="14" y="-12"><?php esc_html_e( 'Studio, Woodside', 'tagalinis' ); ?></text>
	</g>
</svg>

<svg class="tl-map__svg tl-map__svg--square" viewBox="200 110 460 460" role="img" aria-label="<?php echo esc_attr( $tl_label ); ?>" focusable="false">
	<use href="#tl-nyc-geo"/>
	<?php foreach ( $tl_lbl_sq as $tl_l ) : ?>
		<text class="<?php echo esc_attr( $tl_l[3] ); ?> tl-map__lg" x="<?php echo esc_attr( $tl_l[0] ); ?>" y="<?php echo esc_attr( $tl_l[1] ); ?>"<?php echo false !== strpos( $tl_l[3], '--v' ) ? ' transform="rotate(-78 ' . esc_attr( $tl_l[0] . ' ' . $tl_l[1] ) . ')"' : ''; ?>><?php echo esc_html( $tl_l[2] ); ?></text>
	<?php endforeach; ?>
	<g class="tl-map__pin tl-map__lg" transform="translate(<?php echo esc_attr( $tl_pin[0] . ' ' . $tl_pin[1] ); ?>)">
		<circle r="12"/><circle r="4" class="tl-map__pin-dot"/>
		<text x="-16" y="-20"><?php esc_html_e( 'Studio', 'tagalinis' ); ?></text>
	</g>
</svg>
