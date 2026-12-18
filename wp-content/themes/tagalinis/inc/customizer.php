<?php
/**
 * Customizer: business details, hero copy, the search description and the form recipient.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function tagalinis_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'tagalinis_business',
		array(
			'title'    => __( 'TagaLinis: business details', 'tagalinis' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'phone'      => array( __( 'Phone', 'tagalinis' ), '(212) 555-0148', 'sanitize_text_field', 'text' ),
		'email'      => array( __( 'Public email', 'tagalinis' ), 'hello@tagalinis.example', 'sanitize_email', 'email' ),
		'base'       => array( __( 'Base (neighbourhood)', 'tagalinis' ), __( 'Woodside, Queens', 'tagalinis' ), 'sanitize_text_field', 'text' ),
		'hours'      => array( __( 'Hours', 'tagalinis' ), __( 'Mon–Sat, 8 am – 6 pm', 'tagalinis' ), 'sanitize_text_field', 'text' ),
		'form_email' => array( __( 'Send booking requests to', 'tagalinis' ), '', 'sanitize_email', 'email' ),
		'hero_title' => array( __( 'Hero heading', 'tagalinis' ), __( 'Your apartment, cleaned room by room.', 'tagalinis' ), 'sanitize_text_field', 'text' ),
		'hero_body'  => array( __( 'Hero text', 'tagalinis' ), '', 'sanitize_textarea_field', 'textarea' ),
		'meta_description' => array( __( 'Search description', 'tagalinis' ), '', 'sanitize_textarea_field', 'textarea' ),
	);

	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting(
			'tagalinis_' . $key,
			array(
				'default'           => $f[1],
				'sanitize_callback' => $f[2],
			)
		);
		$wp_customize->add_control(
			'tagalinis_' . $key,
			array(
				'label'       => $f[0],
				'section'     => 'tagalinis_business',
				'type'        => $f[3],
				'description' => 'form_email' === $key ? __( 'Leave empty to use the site admin email.', 'tagalinis' ) : ( 'meta_description' === $key ? __( 'The meta description search engines show for the homepage. Leave empty for the demo text.', 'tagalinis' ) : '' ),
			)
		);
	}
}
add_action( 'customize_register', 'tagalinis_customize_register' );
