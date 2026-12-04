<?php
/**
 * Custom post types: Services and Reviews, with demo fallbacks.
 *
 * Content structure lives in the theme for this demo. On a real site, move the
 * register_post_type() calls into a small plugin so content survives a theme change.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register post types and their meta.
 */
function tagalinis_register_types() {
	register_post_type(
		'tagalinis_service',
		array(
			'labels'       => array(
				'name'          => __( 'Services', 'tagalinis' ),
				'singular_name' => __( 'Service', 'tagalinis' ),
				'add_new_item'  => __( 'Add service', 'tagalinis' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-admin-home',
			'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes', 'custom-fields' ),
		)
	);
	register_post_type(
		'tagalinis_review',
		array(
			'labels'       => array(
				'name'          => __( 'Reviews', 'tagalinis' ),
				'singular_name' => __( 'Review', 'tagalinis' ),
				'add_new_item'  => __( 'Add review', 'tagalinis' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-quote',
			'supports'     => array( 'title', 'editor', 'page-attributes', 'custom-fields' ),
		)
	);

	$meta = array(
		'tagalinis_service' => array( 'tl_from', 'tl_time', 'tl_good' ),
		'tagalinis_review'  => array( 'tl_where' ),
	);
	foreach ( $meta as $type => $keys ) {
		foreach ( $keys as $key ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}
add_action( 'init', 'tagalinis_register_types' );

/**
 * Whether we are rendering the static preview.
 *
 * @return bool
 */
function tagalinis_is_static() {
	return defined( 'TAGALINIS_STATIC' ) && TAGALINIS_STATIC;
}

/**
 * Services: published Service posts, or the demo set.
 *
 * Service post: title; excerpt = one line; content = one included item per line;
 * meta tl_from (price), tl_time, tl_good.
 *
 * @return array{items: array[], sample: bool}
 */
function tagalinis_get_services() {
	if ( ! tagalinis_is_static() ) {
		$posts = get_posts(
			array(
				'post_type'      => 'tagalinis_service',
				'posts_per_page' => 12,
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			)
		);
		if ( $posts ) {
			$items = array();
			foreach ( $posts as $post ) {
				$lines   = array_filter( array_map( 'trim', preg_split( '/\R/', wp_strip_all_tags( $post->post_content ) ) ) );
				$items[] = array(
					'title'    => get_the_title( $post ),
					'line'     => $post->post_excerpt,
					'from'     => get_post_meta( $post->ID, 'tl_from', true ),
					'time'     => get_post_meta( $post->ID, 'tl_time', true ),
					'good'     => get_post_meta( $post->ID, 'tl_good', true ),
					'included' => array_values( $lines ),
				);
			}
			return array( 'items' => $items, 'sample' => false );
		}
	}
	return array( 'items' => tagalinis_demo_services(), 'sample' => true );
}

/**
 * Reviews: published Review posts, or the demo set.
 *
 * @return array{items: array[], sample: bool}
 */
function tagalinis_get_reviews() {
	if ( ! tagalinis_is_static() ) {
		$posts = get_posts(
			array(
				'post_type'      => 'tagalinis_review',
				'posts_per_page' => 8,
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			)
		);
		if ( $posts ) {
			$items = array();
			foreach ( $posts as $post ) {
				$items[] = array(
					'quote' => wp_strip_all_tags( $post->post_content ),
					'name'  => get_the_title( $post ),
					'where' => get_post_meta( $post->ID, 'tl_where', true ),
				);
			}
			return array( 'items' => $items, 'sample' => false );
		}
	}
	return array( 'items' => tagalinis_demo_reviews(), 'sample' => true );
}
