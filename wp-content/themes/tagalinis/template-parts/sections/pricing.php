<?php
/**
 * 12 — Prices: a printed price list with dotted leaders, generated from tagalinis_pricing().
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_p = tagalinis_pricing();
?>
<section class="tl-pricing" id="pricing" aria-labelledby="tl-pricing-title">
	<div class="tl-pricing__card">
		<header class="tl-pricing__head">
			<p class="tl-secnum">12</p>
			<h2 class="tl-pricing__title" id="tl-pricing-title"><?php esc_html_e( 'Price list', 'tagalinis' ); ?></h2>
			<p class="tl-pricing__sub"><?php esc_html_e( 'Fixed prices for a crew of two, tax included.', 'tagalinis' ); ?> <?php tagalinis_sample_tag( __( 'Sample prices', 'tagalinis' ) ); ?></p>
		</header>

		<div class="tl-pricing__table">
			<table class="tl-menu-table">
				<caption class="screen-reader-text"><?php esc_html_e( 'Price per visit by apartment size and type of clean, one bathroom, one-time visit', 'tagalinis' ); ?></caption>
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Apartment', 'tagalinis' ); ?></span></th>
						<?php foreach ( $tl_p['types'] as $tl_t ) : ?>
							<th scope="col"><?php echo esc_html( $tl_t['label'] ); ?></th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $tl_p['sizes'] as $tl_sk => $tl_s ) : ?>
						<tr>
							<th scope="row"><span class="tl-lead"><?php echo esc_html( $tl_s['label'] ); ?></span></th>
							<?php foreach ( array_keys( $tl_p['types'] ) as $tl_tk ) : ?>
								<td><?php echo esc_html( tagalinis_money( tagalinis_price( $tl_sk, 1, $tl_tk ) ) ); ?></td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
					<tr class="tl-menu-table__extra">
						<th scope="row"><span class="tl-lead"><?php esc_html_e( 'Each extra bathroom', 'tagalinis' ); ?></span></th>
						<?php foreach ( $tl_p['types'] as $tl_t ) : ?>
							<td>+<?php echo esc_html( tagalinis_money( round( $tl_p['bath'] * $tl_t['mult'] ) ) ); ?></td>
						<?php endforeach; ?>
					</tr>
				</tbody>
			</table>
		</div>

		<div class="tl-pricing__cols">
			<div class="tl-pricing__block">
				<h3><?php esc_html_e( 'Add-ons', 'tagalinis' ); ?></h3>
				<ul class="tl-leaders">
					<?php foreach ( $tl_p['addons'] as $tl_a ) : ?>
						<li><span><?php echo esc_html( $tl_a['label'] ); ?></span><span><?php echo esc_html( tagalinis_money( $tl_a['price'] ) ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="tl-pricing__block">
				<h3><?php esc_html_e( 'Coming back regularly', 'tagalinis' ); ?></h3>
				<ul class="tl-leaders">
					<?php foreach ( $tl_p['freq'] as $tl_f ) : ?>
						<?php if ( $tl_f['off'] ) : ?>
							<li><span><?php echo esc_html( $tl_f['label'] ); ?></span><span>−<?php echo esc_html( round( $tl_f['off'] * 100 ) ); ?>%</span></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<p class="tl-pricing__fine"><?php esc_html_e( 'On regular and deep cleans. Move-outs are one-time visits.', 'tagalinis' ); ?></p>
				<h3><?php esc_html_e( 'Post-renovation', 'tagalinis' ); ?></h3>
				<ul class="tl-leaders">
					<li><span><?php esc_html_e( 'After a walk-through', 'tagalinis' ); ?></span><span><?php echo esc_html( sprintf( /* translators: %s: price */ __( 'from %s', 'tagalinis' ), tagalinis_money( $tl_p['postreno'] ) ) ); ?></span></li>
				</ul>
			</div>
		</div>

		<p class="tl-pricing__foot">
			<span><?php esc_html_e( 'Not on the list? Ask, and we will price it before we come.', 'tagalinis' ); ?></span>
			<a class="tl-link" href="#quote"><?php esc_html_e( 'Work out your exact price', 'tagalinis' ); ?> <span aria-hidden="true">↑</span></a>
		</p>
	</div>
</section>
