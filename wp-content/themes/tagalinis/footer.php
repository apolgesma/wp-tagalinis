<?php
/**
 * Site footer: night background, contact, hours, areas, navigation, disclaimer.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_biz = tagalinis_business();
$tl_tel = preg_replace( '/[^0-9+]/', '', '+1' . $tl_biz['phone'] );
?>
</main>

<?php
if ( is_front_page() ) {
	get_template_part( 'template-parts/sections/sticky' );
}
?>

<footer class="tl-footer" id="footer">
	<div class="tl-footer__top">
		<p class="tl-footer__word" aria-hidden="true"><?php echo esc_html( $tl_biz['name'] ); ?></p>
		<p class="tl-footer__line"><?php esc_html_e( 'Apartment cleaning, room by room, in New York City.', 'tagalinis' ); ?></p>
	</div>

	<div class="tl-footer__grid">
		<div class="tl-footer__col">
			<h2 class="tl-footer__h"><?php esc_html_e( 'Contact', 'tagalinis' ); ?></h2>
			<p><a href="tel:<?php echo esc_attr( $tl_tel ); ?>"><?php echo esc_html( $tl_biz['phone'] ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( $tl_biz['email'] ); ?>"><?php echo esc_html( $tl_biz['email'] ); ?></a></p>
			<p><?php echo esc_html( $tl_biz['hours'] ); ?></p>
		</div>
		<div class="tl-footer__col">
			<h2 class="tl-footer__h"><?php esc_html_e( 'Where we clean', 'tagalinis' ); ?></h2>
			<ul>
				<?php foreach ( $tl_biz['areas'] as $tl_a ) : ?>
					<li><?php echo esc_html( $tl_a ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p><?php echo esc_html( sprintf( /* translators: %s: neighbourhood */ __( 'Studio in %s', 'tagalinis' ), $tl_biz['base'] ) ); ?></p>
		</div>
		<nav class="tl-footer__col" id="footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'tagalinis' ); ?>">
			<h2 class="tl-footer__h"><?php is_front_page() ? esc_html_e( 'On this page', 'tagalinis' ) : esc_html_e( 'Homepage', 'tagalinis' ); ?></h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				echo '<ul>';
				foreach ( tagalinis_nav_items() as $tl_item ) {
					printf( '<li><a href="%s">%s</a></li>', esc_url( tagalinis_anchor( $tl_item[1] ) ), esc_html( $tl_item[0] ) );
				}
				printf( '<li><a href="%s">%s</a></li>', esc_url( tagalinis_anchor( 'quote' ) ), esc_html__( 'Price your apartment', 'tagalinis' ) );
				printf( '<li><a href="%s">%s</a></li>', esc_url( tagalinis_anchor( 'book' ) ), esc_html__( 'Book a clean', 'tagalinis' ) );
				echo '</ul>';
			}
			?>
		</nav>
	</div>

	<div class="tl-footer__base">
		<p class="tl-footer__disclaimer"><?php esc_html_e( 'Demo website. TagaLinis, its founder, crew, reviews, prices, figures, addresses and drawings are fictional samples. The phone number uses the 555 fiction range. Nothing on this site books a real service.', 'tagalinis' ); ?></p>
		<p class="tl-footer__credits"><?php esc_html_e( 'Type: Schibsted Grotesk and IBM Plex Mono (SIL Open Font License). Motion: GSAP. Drawings made for this demo.', 'tagalinis' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
