<?php
/**
 * Not found.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tl-page tl-page--404">
	<p class="tl-secnum">404</p>
	<h1 class="tl-page__title"><?php esc_html_e( 'This room is not on the plan.', 'tagalinis' ); ?></h1>
	<p class="tl-page__lede"><?php esc_html_e( 'The page you asked for does not exist, or it moved.', 'tagalinis' ); ?></p>
	<p class="tl-page__links">
		<a class="tl-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'tagalinis' ); ?></a>
		<a class="tl-link" href="<?php echo esc_url( tagalinis_anchor( 'pricing' ) ); ?>"><?php esc_html_e( 'See prices', 'tagalinis' ); ?></a>
	</p>
	<?php get_search_form(); ?>
</div>
<?php
get_footer();
