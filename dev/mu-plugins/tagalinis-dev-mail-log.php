<?php
/**
 * Plugin Name: TagaLinis dev mail log
 * Description: DEVELOPMENT ONLY. Short-circuits wp_mail() and appends each message to wp-content/tl-mail.log, so the booking form can be tested without a mail server. Never install on a live site.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pre_wp_mail',
	function ( $null, $atts ) {
		$line = wp_json_encode(
			array(
				'time'    => gmdate( 'c' ),
				'to'      => $atts['to'],
				'subject' => $atts['subject'],
				'headers' => $atts['headers'],
				'message' => $atts['message'],
			)
		);
		file_put_contents( WP_CONTENT_DIR . '/tl-mail.log', $line . "\n", FILE_APPEND | LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		return true;
	},
	10,
	2
);
