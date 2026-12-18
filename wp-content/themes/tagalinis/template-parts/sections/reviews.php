<?php
/**
 * 11 — Reviews: one large quote at a time, chosen by name. Without JS, all quotes show.
 * Each quote's <figure> sits in a plain <div>, which becomes the tab panel: a figure
 * may not take role="tabpanel".
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_reviews = tagalinis_get_reviews();
?>
<section class="tl-reviews" id="reviews" aria-labelledby="tl-reviews-title">
	<div class="tl-reviews__inner">
		<div class="tl-reviews__side">
			<p class="tl-secnum">11</p>
			<h2 class="tl-reviews__title" id="tl-reviews-title"><?php esc_html_e( 'From the people whose keys we hold', 'tagalinis' ); ?></h2>
			<?php if ( $tl_reviews['sample'] ) : ?>
				<p class="tl-reviews__note"><?php tagalinis_sample_tag( __( 'Sample reviews written for this demo', 'tagalinis' ) ); ?></p>
			<?php endif; ?>
		</div>

		<div class="tl-reviews__main">
			<div class="tl-tabs tl-tabs--names" role="tablist" aria-label="<?php esc_attr_e( 'Reviewers', 'tagalinis' ); ?>" data-tl-tabs="reviews" hidden>
				<?php foreach ( $tl_reviews['items'] as $tl_i => $tl_r ) : ?>
					<button class="tl-tab tl-tab--name" type="button" role="tab" id="tl-rtab-<?php echo esc_attr( $tl_i ); ?>" aria-controls="tl-review-<?php echo esc_attr( $tl_i ); ?>" aria-selected="<?php echo 0 === $tl_i ? 'true' : 'false'; ?>"<?php echo 0 === $tl_i ? '' : ' tabindex="-1"'; ?>>
						<span class="tl-tab__name"><?php echo esc_html( $tl_r['name'] ); ?></span>
						<span class="tl-tab__where"><?php echo esc_html( $tl_r['where'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="tl-quotes">
				<?php foreach ( $tl_reviews['items'] as $tl_i => $tl_r ) : ?>
					<div class="tl-review" id="tl-review-<?php echo esc_attr( $tl_i ); ?>">
						<figure class="tl-review__fig">
							<blockquote class="tl-review__quote"><p><?php echo esc_html( $tl_r['quote'] ); ?></p></blockquote>
							<figcaption class="tl-review__by"><span class="tl-review__name"><?php echo esc_html( $tl_r['name'] ); ?></span> <span class="tl-review__where"><?php echo esc_html( $tl_r['where'] ); ?></span></figcaption>
						</figure>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
