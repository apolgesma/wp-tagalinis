<?php
/**
 * Search results.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tl-page">
	<p class="tl-secnum"><?php esc_html_e( 'Search', 'tagalinis' ); ?></p>
	<h1 class="tl-page__title">
		<?php
		/* translators: %s: search query */
		printf( esc_html__( 'Results for “%s”', 'tagalinis' ), esc_html( get_search_query() ) );
		?>
	</h1>
	<?php get_search_form(); ?>
	<?php if ( have_posts() ) : ?>
		<ol class="tl-results-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li <?php post_class( 'tl-entry' ); ?>>
					<h2 class="tl-entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="tl-entry__content"><?php the_excerpt(); ?></div>
				</li>
			<?php endwhile; ?>
		</ol>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="tl-page__lede"><?php esc_html_e( 'Nothing matched. Most answers are on the homepage: prices, what each clean includes and the FAQ.', 'tagalinis' ); ?></p>
		<p><a class="tl-link" href="<?php echo esc_url( tagalinis_anchor( 'faq' ) ); ?>"><?php esc_html_e( 'Read the FAQ', 'tagalinis' ); ?></a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
