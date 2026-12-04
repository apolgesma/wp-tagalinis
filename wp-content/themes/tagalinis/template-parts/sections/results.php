<?php
/**
 * 08 — Before / after: the dark showpiece. Compare slider per case, plus the shade card.
 *
 * Without JS, each case shows its before and after drawings side by side.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_cases  = tagalinis_cases();
$tl_shades = tagalinis_shades();
?>
<section class="tl-results" id="results" aria-labelledby="tl-results-title">
	<div class="tl-results__head">
		<p class="tl-secnum">08</p>
		<h2 class="tl-results__title" id="tl-results-title"><?php esc_html_e( 'Before, after, and the card that proves it.', 'tagalinis' ); ?></h2>
		<p class="tl-results__lede"><?php esc_html_e( 'Every deep clean is measured against the same five-step shade card, before we start and when we finish. Drag across a drawing to compare.', 'tagalinis' ); ?></p>
	</div>

	<div class="tl-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Cases', 'tagalinis' ); ?>" data-tl-tabs="results" hidden>
		<?php $tl_first = true; foreach ( $tl_cases as $tl_k => $tl_c ) : ?>
			<button class="tl-tab" type="button" role="tab" id="tl-tab-<?php echo esc_attr( $tl_k ); ?>" aria-controls="tl-case-<?php echo esc_attr( $tl_k ); ?>" aria-selected="<?php echo $tl_first ? 'true' : 'false'; ?>"<?php echo $tl_first ? '' : ' tabindex="-1"'; ?>><?php echo esc_html( $tl_c['tab'] ); ?></button>
		<?php $tl_first = false; endforeach; ?>
	</div>

	<div class="tl-cases">
		<?php foreach ( $tl_cases as $tl_k => $tl_c ) : ?>
			<div class="tl-case" id="tl-case-<?php echo esc_attr( $tl_k ); ?>" data-from="<?php echo esc_attr( $tl_c['from'] ); ?>" data-to="<?php echo esc_attr( $tl_c['to'] ); ?>">
				<figure class="tl-compare" style="--tl-pos:50%">
					<div class="tl-compare__stage">
						<div class="tl-compare__pane tl-compare__pane--after">
							<?php tagalinis_case_svg( $tl_k, false ); ?>
							<span class="tl-compare__tag"><?php esc_html_e( 'After', 'tagalinis' ); ?></span>
						</div>
						<div class="tl-compare__pane tl-compare__pane--before">
							<?php tagalinis_case_svg( $tl_k, true ); ?>
							<span class="tl-compare__tag"><?php esc_html_e( 'Before', 'tagalinis' ); ?></span>
						</div>
						<span class="tl-compare__handle" aria-hidden="true"><span></span></span>
						<input class="tl-compare__range" type="range" min="0" max="100" value="50" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: case */ __( 'Compare before and after: %s', 'tagalinis' ), $tl_c['title'] ) ); ?>" hidden>
					</div>
					<figcaption class="tl-case__cap">
						<span class="tl-case__title"><?php echo esc_html( $tl_c['title'] ); ?></span>
						<span class="tl-case__meta"><?php echo esc_html( $tl_c['meta'] ); ?></span>
						<span class="tl-case__note"><?php echo esc_html( $tl_c['note'] ); ?></span>
						<?php tagalinis_sample_tag( __( 'Illustration of a sample case', 'tagalinis' ) ); ?>
					</figcaption>
				</figure>

				<div class="tl-reading" style="--tl-at:<?php echo esc_attr( ( $tl_c['from'] + $tl_c['to'] ) / 2 ); ?>">
					<p class="tl-reading__label"><?php esc_html_e( 'Shade card', 'tagalinis' ); ?></p>
					<ol class="tl-reading__chips">
						<?php foreach ( $tl_shades as $tl_s => $tl_color ) : ?>
							<li style="--tl-chip:<?php echo esc_attr( $tl_color ); ?>"<?php echo ( $tl_s + 1 === $tl_c['from'] || $tl_s + 1 === $tl_c['to'] ) ? ' class="is-mark"' : ''; ?>><span><?php echo esc_html( $tl_s + 1 ); ?></span></li>
						<?php endforeach; ?>
					</ol>
					<span class="tl-reading__marker" aria-hidden="true"></span>
					<p class="tl-reading__value">
						<?php
						/* translators: 1: shade before, 2: shade after */
						echo esc_html( sprintf( __( 'Shade %1$d before, %2$d after', 'tagalinis' ), $tl_c['from'], $tl_c['to'] ) );
						?>
						<span class="tl-reading__live" data-tl-reading></span>
					</p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
