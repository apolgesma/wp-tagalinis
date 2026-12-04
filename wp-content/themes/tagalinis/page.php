<?php
/**
 * Single page.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tl-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'tl-entry' ); ?>>
			<h1 class="tl-page__title"><?php the_title(); ?></h1>
			<div class="tl-entry__content"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
