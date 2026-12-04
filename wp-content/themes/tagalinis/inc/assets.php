<?php
/**
 * Asset loading from assets/manifest.json.
 *
 * The same manifest is read by the static preview renderer, so the theme and the
 * preview always load the same files in the same order.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read and cache the asset manifest.
 *
 * @return array
 */
function tagalinis_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$path     = TAGALINIS_DIR . '/assets/manifest.json';
		$json     = is_readable( $path ) ? file_get_contents( $path ) : '';
		$manifest = $json ? json_decode( $json, true ) : array();
		if ( ! is_array( $manifest ) ) {
			$manifest = array();
		}
	}
	return $manifest;
}

/**
 * Whether a manifest entry applies to the current request.
 *
 * @param array $entry Manifest entry.
 * @return bool
 */
function tagalinis_asset_in_scope( $entry ) {
	$scope = isset( $entry['scope'] ) ? $entry['scope'] : 'all';
	if ( 'front' === $scope ) {
		return is_front_page();
	}
	return true;
}

/**
 * Enqueue styles and scripts listed in the manifest.
 */
function tagalinis_enqueue_assets() {
	$manifest = tagalinis_manifest();
	$version  = isset( $manifest['version'] ) ? $manifest['version'] : wp_get_theme()->get( 'Version' );

	foreach ( isset( $manifest['styles'] ) ? $manifest['styles'] : array() as $style ) {
		if ( ! tagalinis_asset_in_scope( $style ) ) {
			continue;
		}
		wp_enqueue_style(
			$style['handle'],
			TAGALINIS_URI . '/assets/' . $style['src'],
			isset( $style['deps'] ) ? $style['deps'] : array(),
			$version
		);
	}

	foreach ( isset( $manifest['scripts'] ) ? $manifest['scripts'] : array() as $script ) {
		if ( ! tagalinis_asset_in_scope( $script ) ) {
			continue;
		}
		wp_enqueue_script(
			$script['handle'],
			TAGALINIS_URI . '/assets/' . $script['src'],
			isset( $script['deps'] ) ? $script['deps'] : array(),
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'tagalinis_enqueue_assets' );

/**
 * Preload the two fonts used above the fold, and flag JS support before paint.
 */
function tagalinis_head_extras() {
	$manifest = tagalinis_manifest();
	foreach ( isset( $manifest['preload'] ) ? $manifest['preload'] : array() as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( TAGALINIS_URI . '/assets/' . $font )
		);
	}
	// Before first paint: flag JS, and flag the live story layout when motion is allowed.
	// If the story script has not taken over after 6 s, fall back to the static sequence.
	echo "<script>(function(d){d.classList.replace('no-js','js');if(window.matchMedia&&!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('tl-on');setTimeout(function(){if(!document.querySelector('.tl-live')){d.classList.remove('tl-on');}},6000);}})(document.documentElement);</script>\n";
}
add_action( 'wp_head', 'tagalinis_head_extras', 1 );
