<?php
/**
 * Front page: the scroll story, then the homepage sections.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/story/story' );

foreach ( array( 'quote', 'services', 'results', 'why', 'founder', 'reviews', 'pricing', 'faq', 'book' ) as $tl_section ) {
	get_template_part( 'template-parts/sections/' . $tl_section );
}

get_footer();
