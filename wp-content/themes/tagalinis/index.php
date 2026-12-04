<?php
/**
 * Fallback template.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tl-page">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tl-entry' ); ?>>
				<h2 class="tl-entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="tl-entry__content"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'tagalinis' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
