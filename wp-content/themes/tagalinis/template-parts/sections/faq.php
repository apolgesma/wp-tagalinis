<?php
/**
 * 13 — FAQ: sticky heading on the left, a list of <details> on the right.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_biz = tagalinis_business();
?>
<section class="tl-faq" id="faq" aria-labelledby="tl-faq-title">
	<div class="tl-faq__side">
		<p class="tl-secnum">13</p>
		<h2 class="tl-faq__title" id="tl-faq-title"><?php esc_html_e( 'Questions people ask before the first visit', 'tagalinis' ); ?></h2>
		<p class="tl-faq__ask"><?php esc_html_e( 'Something else?', 'tagalinis' ); ?> <a class="tl-link" href="mailto:<?php echo esc_attr( $tl_biz['email'] ); ?>"><?php echo esc_html( $tl_biz['email'] ); ?></a></p>
	</div>
	<div class="tl-faq__list">
		<?php foreach ( tagalinis_faqs() as $tl_i => $tl_f ) : ?>
			<details class="tl-qa">
				<summary><span class="tl-qa__n"><?php echo esc_html( sprintf( 'Q%d', $tl_i + 1 ) ); ?></span><span class="tl-qa__q"><?php echo esc_html( $tl_f[0] ); ?></span><span class="tl-qa__icon" aria-hidden="true"></span></summary>
				<div class="tl-qa__a"><p><?php echo esc_html( $tl_f[1] ); ?></p></div>
			</details>
		<?php endforeach; ?>
	</div>
</section>
