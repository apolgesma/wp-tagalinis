<?php
/**
 * Sticky booking action. Desktop: a floating button once the story is over, hidden
 * while the quote, the form or the footer is on screen. Mobile: a bottom bar with a
 * quick-quote sheet. Needs JavaScript; without it the header button is the way in.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_p = tagalinis_pricing();
?>
<div class="tl-sticky" data-tl-sticky hidden>
	<p class="tl-sticky__text" aria-hidden="true"><?php echo esc_html( sprintf( /* translators: %s: price */ __( 'Fixed prices from %s', 'tagalinis' ), tagalinis_money( tagalinis_price( 'studio' ) ) ) ); ?></p>
	<button class="tl-sticky__quick" type="button" data-tl-quick-open aria-haspopup="dialog" aria-controls="tl-quick"><?php esc_html_e( 'Quick quote', 'tagalinis' ); ?></button>
	<a class="tl-btn tl-btn--accent tl-sticky__book" href="#book"><?php esc_html_e( 'Book a clean', 'tagalinis' ); ?></a>
</div>

<div class="tl-quick" id="tl-quick" role="dialog" aria-modal="true" aria-labelledby="tl-quick-title" data-tl-quick hidden>
	<div class="tl-quick__backdrop" data-tl-quick-close></div>
	<div class="tl-quick__panel">
		<div class="tl-quick__grab" aria-hidden="true"></div>
		<div class="tl-quick__head">
			<h2 class="tl-quick__title" id="tl-quick-title"><?php esc_html_e( 'Quick quote', 'tagalinis' ); ?></h2>
			<button class="tl-quick__close" type="button" data-tl-quick-close><span class="screen-reader-text"><?php esc_html_e( 'Close', 'tagalinis' ); ?></span><span aria-hidden="true">×</span></button>
		</div>
		<form class="tl-quick__form" data-tl-quick-form>
			<fieldset>
				<legend><?php esc_html_e( 'Size', 'tagalinis' ); ?></legend>
				<div class="tl-scrollrow"><div class="tl-pills">
					<?php foreach ( $tl_p['sizes'] as $tl_k => $tl_s ) : ?>
						<label class="tl-pill"><input type="radio" name="qsize" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( 'one', $tl_k ); ?>><span><?php echo esc_html( $tl_s['label'] ); ?></span></label>
					<?php endforeach; ?>
				</div></div>
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( 'Clean', 'tagalinis' ); ?></legend>
				<div class="tl-scrollrow"><div class="tl-pills">
					<?php foreach ( $tl_p['types'] as $tl_k => $tl_t ) : ?>
						<label class="tl-pill"><input type="radio" name="qtype" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( 'regular', $tl_k ); ?>><span><?php echo esc_html( $tl_t['label'] ); ?></span></label>
					<?php endforeach; ?>
				</div></div>
			</fieldset>
		</form>
		<p class="tl-quick__total"><span><?php esc_html_e( 'One bathroom, one-time visit', 'tagalinis' ); ?></span> <output data-tl-quick-total aria-live="polite"><?php echo esc_html( tagalinis_money( tagalinis_price( 'one' ) ) ); ?></output></p>
		<div class="tl-quick__actions">
			<a class="tl-btn tl-btn--accent" href="#book" data-tl-quick-book><?php esc_html_e( 'Book this', 'tagalinis' ); ?></a>
			<a class="tl-link" href="#quote" data-tl-quick-more><?php esc_html_e( 'More options', 'tagalinis' ); ?></a>
		</div>
		<p class="tl-quick__fine"><?php esc_html_e( 'Sample prices for a fictional business.', 'tagalinis' ); ?></p>
	</div>
</div>
