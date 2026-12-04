<?php
/**
 * 07 — Services: an index of expandable rows (native <details>, enhanced by JS).
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_services = tagalinis_get_services();
$tl_types    = array( 'regular', 'deep', 'move', '' );
?>
<section class="tl-services" id="services" aria-labelledby="tl-services-title">
	<div class="tl-services__head">
		<p class="tl-services__index" aria-hidden="true">07</p>
		<div>
			<h2 class="tl-services__title" id="tl-services-title"><?php esc_html_e( 'What we clean', 'tagalinis' ); ?></h2>
			<p class="tl-services__lede">
				<?php esc_html_e( 'Four kinds of visit. Open one to see exactly what is on its checklist.', 'tagalinis' ); ?>
				<?php if ( $tl_services['sample'] ) : ?>
					<?php tagalinis_sample_tag( __( 'Sample services', 'tagalinis' ) ); ?>
				<?php endif; ?>
			</p>
		</div>
	</div>

	<div class="tl-svc-list">
		<?php foreach ( $tl_services['items'] as $tl_i => $tl_s ) : ?>
			<details class="tl-svc" data-reveal>
				<summary class="tl-svc__row">
					<span class="tl-svc__num"><?php echo esc_html( sprintf( '%02d', $tl_i + 1 ) ); ?></span>
					<span class="tl-svc__name"><?php echo esc_html( $tl_s['title'] ); ?></span>
					<span class="tl-svc__line"><?php echo esc_html( $tl_s['line'] ); ?></span>
					<span class="tl-svc__from">
						<?php if ( '' !== (string) $tl_s['from'] ) : ?>
							<small><?php esc_html_e( 'from', 'tagalinis' ); ?></small> <?php echo esc_html( tagalinis_money( $tl_s['from'] ) ); ?>
						<?php endif; ?>
					</span>
					<span class="tl-svc__icon" aria-hidden="true"></span>
				</summary>
				<div class="tl-svc__body">
					<ul class="tl-svc__incl">
						<?php foreach ( $tl_s['included'] as $tl_item ) : ?>
							<li><?php echo esc_html( $tl_item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<dl class="tl-svc__facts">
						<?php if ( ! empty( $tl_s['good'] ) ) : ?>
							<div><dt><?php esc_html_e( 'Good for', 'tagalinis' ); ?></dt><dd><?php echo esc_html( $tl_s['good'] ); ?></dd></div>
						<?php endif; ?>
						<?php if ( ! empty( $tl_s['time'] ) ) : ?>
							<div><dt><?php esc_html_e( 'Time on site', 'tagalinis' ); ?></dt><dd><?php echo esc_html( $tl_s['time'] ); ?></dd></div>
						<?php endif; ?>
					</dl>
					<?php if ( ! empty( $tl_types[ $tl_i ] ) && empty( $tl_s['quote'] ) && $tl_services['sample'] ) : ?>
						<a class="tl-link tl-svc__go" href="#quote" data-tl-pick-type="<?php echo esc_attr( $tl_types[ $tl_i ] ); ?>"><?php esc_html_e( 'Price this for my apartment', 'tagalinis' ); ?> <span aria-hidden="true">→</span></a>
					<?php else : ?>
						<a class="tl-link tl-svc__go" href="#book"><?php esc_html_e( 'Ask for a walk-through', 'tagalinis' ); ?> <span aria-hidden="true">→</span></a>
					<?php endif; ?>
				</div>
			</details>
		<?php endforeach; ?>
	</div>
</section>
