<?php
/**
 * 06 — Price your apartment: the floor-plan quote calculator.
 *
 * Prices come from tagalinis_pricing() (also printed as JSON for sections.js), so
 * the calculator, the price list and the quick-quote sheet always agree.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_p     = tagalinis_pricing();
$tl_first = tagalinis_price( 'studio' );

// Schematic plans per size: [ x, y, w, h, label ] in a 360 × 150 box.
$tl_plans = array(
	'studio' => array( array( 0, 0, 200, 150, 'ROOM' ), array( 200, 0, 90, 75, 'KIT' ), array( 200, 75, 90, 75, 'BATH' ) ),
	'one'    => array( array( 0, 0, 150, 150, 'LIVING' ), array( 150, 0, 75, 75, 'KIT' ), array( 150, 75, 75, 75, 'BATH' ), array( 225, 0, 110, 150, 'BED' ) ),
	'two'    => array( array( 0, 0, 130, 150, 'LIVING' ), array( 130, 0, 70, 75, 'KIT' ), array( 130, 75, 70, 75, 'BATH' ), array( 200, 0, 110, 75, 'BED 1' ), array( 200, 75, 110, 75, 'BED 2' ) ),
	'three'  => array( array( 0, 0, 120, 150, 'LIVING' ), array( 120, 0, 66, 75, 'KIT' ), array( 120, 75, 66, 75, 'BATH' ), array( 186, 0, 90, 75, 'BED 1' ), array( 186, 75, 90, 75, 'BED 2' ), array( 276, 0, 84, 150, 'BED 3' ) ),
);
?>
<section class="tl-quote" id="quote" aria-labelledby="tl-quote-title">
	<div class="tl-quote__inner">
		<header class="tl-quote__head">
			<p class="tl-secnum">06</p>
			<h2 class="tl-quote__title" id="tl-quote-title"><?php esc_html_e( 'Price your apartment.', 'tagalinis' ); ?></h2>
			<p class="tl-quote__lede"><?php esc_html_e( 'Four answers, one fixed price. No hourly meter, and no "starting at" on the day.', 'tagalinis' ); ?></p>
		</header>

		<p class="tl-quote__nojs"><?php esc_html_e( 'The live quote needs JavaScript. Every price is also in the price list further down this page.', 'tagalinis' ); ?> <a class="tl-link" href="#pricing"><?php esc_html_e( 'See the price list', 'tagalinis' ); ?></a></p>

		<form class="tl-calc" data-tl-calc aria-label="<?php esc_attr_e( 'Quote calculator', 'tagalinis' ); ?>">
			<fieldset class="tl-calc__group">
				<legend><span class="tl-calc__q">1</span> <?php esc_html_e( 'How big is it?', 'tagalinis' ); ?></legend>
				<div class="tl-seg" role="presentation">
					<?php foreach ( $tl_p['sizes'] as $tl_k => $tl_s ) : ?>
						<label class="tl-seg__opt"><input type="radio" name="size" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( 'one', $tl_k ); ?>><span><?php echo esc_html( $tl_s['label'] ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<fieldset class="tl-calc__group">
				<legend><span class="tl-calc__q">2</span> <?php esc_html_e( 'Bathrooms', 'tagalinis' ); ?></legend>
				<div class="tl-seg tl-seg--narrow" role="presentation">
					<?php foreach ( $tl_p['baths'] as $tl_b ) : ?>
						<label class="tl-seg__opt"><input type="radio" name="baths" value="<?php echo esc_attr( $tl_b ); ?>"<?php checked( 1, $tl_b ); ?>><span><?php echo esc_html( $tl_b ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<fieldset class="tl-calc__group">
				<legend><span class="tl-calc__q">3</span> <?php esc_html_e( 'What kind of clean?', 'tagalinis' ); ?></legend>
				<div class="tl-seg" role="presentation">
					<?php foreach ( $tl_p['types'] as $tl_k => $tl_t ) : ?>
						<label class="tl-seg__opt"><input type="radio" name="type" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( 'regular', $tl_k ); ?>><span><?php echo esc_html( $tl_t['label'] ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<fieldset class="tl-calc__group" data-tl-freq>
				<legend><span class="tl-calc__q">4</span> <?php esc_html_e( 'How often?', 'tagalinis' ); ?></legend>
				<div class="tl-seg" role="presentation">
					<?php foreach ( $tl_p['freq'] as $tl_k => $tl_f ) : ?>
						<label class="tl-seg__opt"><input type="radio" name="freq" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( 'once', $tl_k ); ?>><span><?php echo esc_html( $tl_f['label'] ); ?><?php echo $tl_f['off'] ? ' <small>−' . esc_html( round( $tl_f['off'] * 100 ) ) . '%</small>' : ''; ?></span></label>
					<?php endforeach; ?>
				</div>
				<p class="tl-calc__hint" data-tl-freq-hint hidden><?php esc_html_e( 'Move-outs are one-time visits, so there is no recurring discount.', 'tagalinis' ); ?></p>
			</fieldset>
			<fieldset class="tl-calc__group">
				<legend><span class="tl-calc__q">+</span> <?php esc_html_e( 'Add-ons', 'tagalinis' ); ?></legend>
				<div class="tl-checks">
					<?php foreach ( $tl_p['addons'] as $tl_k => $tl_a ) : ?>
						<label class="tl-check"><input type="checkbox" name="addons" value="<?php echo esc_attr( $tl_k ); ?>"><span><?php echo esc_html( $tl_a['label'] ); ?></span><em><?php echo esc_html( '+' . tagalinis_money( $tl_a['price'] ) ); ?></em></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		</form>

		<aside class="tl-sheet" data-tl-sheet aria-label="<?php esc_attr_e( 'Your quote', 'tagalinis' ); ?>">
			<p class="tl-sheet__label"><?php esc_html_e( 'Quote sheet', 'tagalinis' ); ?> <?php tagalinis_sample_tag( __( 'sample prices', 'tagalinis' ) ); ?></p>
			<svg class="tl-sheet__plan" viewBox="-6 -6 372 178" role="img" aria-label="<?php esc_attr_e( 'Schematic plan of the chosen apartment size', 'tagalinis' ); ?>" focusable="false">
				<?php foreach ( $tl_plans as $tl_k => $tl_rooms ) : ?>
					<g class="tl-sheet__size" data-size="<?php echo esc_attr( $tl_k ); ?>"<?php echo 'one' === $tl_k ? '' : ' style="opacity:0"'; ?>>
						<?php foreach ( $tl_rooms as $tl_r ) : ?>
							<rect x="<?php echo esc_attr( $tl_r[0] ); ?>" y="<?php echo esc_attr( $tl_r[1] ); ?>" width="<?php echo esc_attr( $tl_r[2] ); ?>" height="<?php echo esc_attr( $tl_r[3] ); ?>"/>
							<text x="<?php echo esc_attr( $tl_r[0] + $tl_r[2] / 2 ); ?>" y="<?php echo esc_attr( $tl_r[1] + $tl_r[3] / 2 + 4 ); ?>" text-anchor="middle"><?php echo esc_html( $tl_r[4] ); ?></text>
						<?php endforeach; ?>
					</g>
				<?php endforeach; ?>
				<text class="tl-sheet__baths" x="360" y="168" text-anchor="end" data-tl-baths-label></text>
			</svg>
			<dl class="tl-receipt" data-tl-receipt>
				<div><dt><?php esc_html_e( '1 bedroom, 1 bathroom', 'tagalinis' ); ?></dt><dd><?php echo esc_html( tagalinis_money( tagalinis_price( 'one' ) ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Regular clean', 'tagalinis' ); ?></dt><dd>×1</dd></div>
			</dl>
			<p class="tl-receipt__total"><span><?php esc_html_e( 'Fixed price', 'tagalinis' ); ?></span> <output data-tl-total aria-live="polite"><?php echo esc_html( tagalinis_money( tagalinis_price( 'one' ) ) ); ?></output></p>
			<p class="tl-receipt__time" data-tl-time><?php esc_html_e( 'About 3 h on site, with a crew of two.', 'tagalinis' ); ?></p>
			<a class="tl-btn tl-btn--accent tl-btn--block" href="#book" data-tl-book><?php esc_html_e( 'Book this clean', 'tagalinis' ); ?></a>
			<p class="tl-sheet__fine"><?php esc_html_e( 'Sample prices for a fictional business. We confirm by text before the visit.', 'tagalinis' ); ?></p>
		</aside>
	</div>
	<script type="application/json" id="tl-pricing-data"><?php echo wp_json_encode( tagalinis_pricing_js() ); ?></script>
</section>
