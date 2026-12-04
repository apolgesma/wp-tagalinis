<?php
/**
 * TagaLinis theme bootstrap.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

define( 'TAGALINIS_DIR', get_template_directory() );
define( 'TAGALINIS_URI', get_template_directory_uri() );

require_once TAGALINIS_DIR . '/inc/setup.php';
require_once TAGALINIS_DIR . '/inc/assets.php';
require_once TAGALINIS_DIR . '/inc/template-tags.php';
require_once TAGALINIS_DIR . '/inc/content-data.php';
require_once TAGALINIS_DIR . '/inc/story-data.php';
require_once TAGALINIS_DIR . '/inc/cpt.php';
require_once TAGALINIS_DIR . '/inc/customizer.php';
require_once TAGALINIS_DIR . '/inc/form.php';
require_once TAGALINIS_DIR . '/inc/drawings.php';
