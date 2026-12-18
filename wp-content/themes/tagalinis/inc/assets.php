<?php
/**
 * Asset loading from assets/manifest.json.
 *
 * The same manifest is read by the static preview renderer, so the theme and the
 * preview always load the same files in the same order.
 *
 * Performance: the theme's own CSS is small, so it is inlined in the head (no
 * render-blocking requests), and the minified .min.css / .min.js files built by
 * dev/scripts/minify.mjs are served unless SCRIPT_DEBUG is on.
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
 * The file to serve for a manifest source: its .min sibling when one exists and
 * SCRIPT_DEBUG is off. Vendor files are already minified.
 *
 * @param string $src Path relative to assets/.
 * @return string
 */
function tagalinis_asset_src( $src ) {
	if ( ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) || 0 === strpos( $src, 'vendor/' ) ) {
		return $src;
	}
	$min = preg_replace( '/\.(css|js)$/', '.min.$1', $src );
	return is_readable( TAGALINIS_DIR . '/assets/' . $min ) ? $min : $src;
}

/**
 * Whether to inline the theme's CSS in the head instead of linking it.
 *
 * @return bool
 */
function tagalinis_inline_css_enabled() {
	return (bool) apply_filters( 'tagalinis_inline_css', true );
}

/**
 * Enqueue styles and scripts listed in the manifest.
 */
function tagalinis_enqueue_assets() {
	$manifest = tagalinis_manifest();
	$version  = isset( $manifest['version'] ) ? $manifest['version'] : wp_get_theme()->get( 'Version' );

	if ( ! tagalinis_inline_css_enabled() ) {
		foreach ( isset( $manifest['styles'] ) ? $manifest['styles'] : array() as $style ) {
			if ( ! tagalinis_asset_in_scope( $style ) ) {
				continue;
			}
			wp_enqueue_style(
				$style['handle'],
				TAGALINIS_URI . '/assets/' . tagalinis_asset_src( $style['src'] ),
				isset( $style['deps'] ) ? $style['deps'] : array(),
				$version
			);
		}
	}

	foreach ( isset( $manifest['scripts'] ) ? $manifest['scripts'] : array() as $script ) {
		if ( ! tagalinis_asset_in_scope( $script ) || tagalinis_is_interaction_script( $script ) ) {
			continue;
		}
		wp_enqueue_script(
			$script['handle'],
			TAGALINIS_URI . '/assets/' . tagalinis_asset_src( $script['src'] ),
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
 * Whether a manifest script loads on the visitor's first interaction rather than
 * with the page ("load": "interaction"). Filterable, so a site can go back to
 * loading the scroll story with the page.
 *
 * @param array $script Manifest entry.
 * @return bool
 */
function tagalinis_is_interaction_script( $script ) {
	return isset( $script['load'] ) && 'interaction' === $script['load'] && apply_filters( 'tagalinis_story_on_interaction', true );
}

/**
 * Print the loader for the interaction scripts (GSAP and the scroll story).
 *
 * Setting up the pinned story costs a few hundred milliseconds of main-thread work
 * on a phone, so it waits for the first sign of a visitor: a touch, wheel, key,
 * pointer move, focus or scroll (a scroll also covers a restored scroll position).
 * The files are prefetched once the page has loaded, so the first interaction does
 * not wait on the network. Until then the story shows its first step over a flat
 * plan (story.css). Nothing loads with reduced motion: the story is static then.
 */
function tagalinis_print_interaction_loader() {
	$manifest = tagalinis_manifest();
	$version  = isset( $manifest['version'] ) ? $manifest['version'] : wp_get_theme()->get( 'Version' );
	$urls     = array();
	foreach ( isset( $manifest['scripts'] ) ? $manifest['scripts'] : array() as $script ) {
		if ( tagalinis_asset_in_scope( $script ) && tagalinis_is_interaction_script( $script ) ) {
			$urls[] = TAGALINIS_URI . '/assets/' . tagalinis_asset_src( $script['src'] ) . '?ver=' . rawurlencode( $version );
		}
	}
	if ( ! $urls ) {
		return;
	}
	// Scripts are inserted with async=false, so they run in manifest order. If one fails,
	// or the story has not taken over 8 s after loading began, the story falls back to
	// its static sequence.
	$js = '(function(w,d,u){var h=d.documentElement,on=0,o={passive:true,capture:true},'
		. 'ev=["pointerdown","pointermove","touchstart","wheel","keydown","focusin","scroll"];'
		. 'function off(){h.classList.remove("tl-on","tl-booting");}'
		. 'function go(){if(on)return;on=1;ev.forEach(function(e){w.removeEventListener(e,go,o);});'
		. 'if(!h.classList.contains("tl-on"))return;h.classList.add("tl-booting");'
		. 'u.forEach(function(s){var e=d.createElement("script");e.src=s;e.async=false;e.onerror=off;d.body.appendChild(e);});'
		. 'setTimeout(function(){if(!d.querySelector(".tl-live"))off();},8000);}'
		. 'ev.forEach(function(e){w.addEventListener(e,go,o);});'
		. 'if(w.scrollY>0)go();'
		. 'w.addEventListener("load",function(){if(on||!h.classList.contains("tl-on"))return;'
		. 'u.forEach(function(s){var l=d.createElement("link");l.rel="prefetch";l.as="script";l.href=s;d.head.appendChild(l);});});'
		. '})(window,document,' . wp_json_encode( $urls ) . ');';
	echo '<script id="tagalinis-story-loader">' . $js . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static script; URLs are JSON-encoded.
}
add_action( 'wp_footer', 'tagalinis_print_interaction_loader', 25 );

/**
 * The theme's CSS for this request, concatenated in manifest order, with relative
 * url() references rewritten so they still resolve from the page.
 *
 * @return string
 */
function tagalinis_inline_css() {
	$manifest = tagalinis_manifest();
	$css      = '';
	foreach ( isset( $manifest['styles'] ) ? $manifest['styles'] : array() as $style ) {
		if ( ! tagalinis_asset_in_scope( $style ) ) {
			continue;
		}
		$src  = tagalinis_asset_src( $style['src'] );
		$path = TAGALINIS_DIR . '/assets/' . $src;
		if ( ! is_readable( $path ) ) {
			continue;
		}
		$dir  = dirname( $src );
		$css .= preg_replace_callback(
			// Only plain relative file paths: data: URIs (whose SVG may hold url(%23id)
			// references of its own), absolute URLs and #fragments are left alone.
			'/url\(\s*(["\']?)((?:\.\.?\/)?[\w\-]+(?:\/[\w.\-]+)*\.(?:woff2?|ttf|otf|png|jpe?g|gif|webp|avif|svg))\1\s*\)/i',
			function ( $m ) use ( $dir ) {
				$parts = array();
				foreach ( explode( '/', $dir . '/' . $m[2] ) as $part ) {
					if ( '..' === $part ) {
						array_pop( $parts );
					} elseif ( '' !== $part && '.' !== $part ) {
						$parts[] = $part;
					}
				}
				return 'url(' . $m[1] . TAGALINIS_URI . '/assets/' . implode( '/', $parts ) . $m[1] . ')';
			},
			file_get_contents( $path )
		) . "\n";
	}
	// A stylesheet can never legitimately contain this, and it would end the element.
	return str_ireplace( '</style', '<\/style', $css );
}

/**
 * Print the inlined CSS.
 */
function tagalinis_print_inline_css() {
	if ( ! tagalinis_inline_css_enabled() ) {
		return;
	}
	echo '<style id="tagalinis-css">' . tagalinis_inline_css() . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the theme's own stylesheet files.
}
add_action( 'wp_head', 'tagalinis_print_inline_css', 8 );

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
	// The story's loader (tagalinis_print_interaction_loader) falls back to the static
	// sequence if the story scripts fail.
	echo "<script>(function(d){d.classList.replace('no-js','js');if(window.matchMedia&&!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('tl-on');}})(document.documentElement);</script>\n";
}
add_action( 'wp_head', 'tagalinis_head_extras', 1 );

/**
 * The front page renders no block content, so WordPress's block and global styles,
 * the classic-theme shim and the emoji loader are dead weight there.
 */
function tagalinis_trim_front_assets() {
	if ( ! is_front_page() ) {
		return;
	}
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'core-block-supports' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'tagalinis_trim_front_assets', 100 );

/**
 * Drop the emoji loader everywhere: the theme uses no emoji, and every modern
 * browser renders them natively.
 */
function tagalinis_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'tagalinis_disable_emoji' );
