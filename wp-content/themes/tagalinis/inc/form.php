<?php
/**
 * Booking request form: server-side handling with wp_mail().
 *
 * Posts to admin-post.php (works without JavaScript). Nonce, honeypot, server-side
 * validation mirroring the client rules, and whitelisted option values. The result
 * (errors + the sanitized values, or the send status) is kept in a short-lived
 * transient referenced by a random key in the redirect URL.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Error messages, shared by the server-side validation and the client script.
 *
 * @return array
 */
function tagalinis_form_messages() {
	return array(
		'name'    => __( 'Enter your name.', 'tagalinis' ),
		'email'   => __( 'Enter an email address like name@example.com.', 'tagalinis' ),
		'phone'   => __( 'Enter a 10-digit US phone number, or leave it empty.', 'tagalinis' ),
		'zip'     => __( 'Enter a 5-digit ZIP code.', 'tagalinis' ),
		'type'    => __( 'Choose a type of clean.', 'tagalinis' ),
		'date'    => __( 'Enter a date, or leave it empty.', 'tagalinis' ),
		'past'    => __( 'Choose a date from today onwards.', 'tagalinis' ),
		'notes'   => __( 'Keep notes under 600 characters.', 'tagalinis' ),
		'summary' => __( 'Please fix these before sending:', 'tagalinis' ),
		'sending' => __( 'Sending…', 'tagalinis' ),
	);
}

/**
 * Validate and sanitize a request.
 *
 * @param array $in Raw (unslashed) input.
 * @return array{0: array, 1: array} [ clean values, errors keyed by field ].
 */
function tagalinis_validate_request( $in ) {
	$opt    = tagalinis_form_options();
	$msg    = tagalinis_form_messages();
	$errors = array();
	$get    = function ( $key ) use ( $in ) {
		return isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? trim( (string) $in[ $key ] ) : '';
	};
	$list   = function ( $key, $allowed ) use ( $in ) {
		$raw = isset( $in[ $key ] ) && is_array( $in[ $key ] ) ? $in[ $key ] : array();
		return array_values( array_intersect( array_map( 'strval', $raw ), array_keys( $allowed ) ) );
	};
	$one    = function ( $key, $allowed ) use ( $get ) {
		$v = $get( $key );
		return array_key_exists( $v, $allowed ) ? $v : '';
	};

	$clean = array(
		'name'   => sanitize_text_field( $get( 'tl_name' ) ),
		'email'  => sanitize_email( $get( 'tl_email' ) ),
		'phone'  => sanitize_text_field( $get( 'tl_phone' ) ),
		'zip'    => sanitize_text_field( $get( 'tl_zip' ) ),
		'type'   => $one( 'tl_type', $opt['type'] ),
		'date'   => sanitize_text_field( $get( 'tl_date' ) ),
		'size'   => $one( 'tl_size', $opt['size'] ),
		'baths'  => in_array( $get( 'tl_baths' ), array( '1', '2', '3' ), true ) ? $get( 'tl_baths' ) : '',
		'freq'   => $one( 'tl_freq', $opt['freq'] ),
		'days'   => $list( 'tl_days', $opt['days'] ),
		'addons' => $list( 'tl_addons', $opt['addons'] ),
		'access' => $one( 'tl_access', $opt['access'] ),
		'notes'  => sanitize_textarea_field( $get( 'tl_notes' ) ),
		'quote'  => sanitize_text_field( $get( 'tl_quote' ) ),
	);

	$name_len = function_exists( 'mb_strlen' ) ? mb_strlen( $clean['name'] ) : strlen( $clean['name'] );
	if ( $name_len < 2 || $name_len > 80 ) {
		$errors['name'] = $msg['name'];
	}
	if ( ! is_email( $clean['email'] ) ) {
		$errors['email'] = $msg['email'];
	}
	if ( '' !== $clean['phone'] ) {
		$digits = preg_replace( '/\D/', '', $clean['phone'] );
		if ( ! ( 10 === strlen( $digits ) || ( 11 === strlen( $digits ) && '1' === $digits[0] ) ) ) {
			$errors['phone'] = $msg['phone'];
		}
	}
	if ( ! preg_match( '/^\d{5}$/', $clean['zip'] ) ) {
		$errors['zip'] = $msg['zip'];
	}
	if ( '' === $clean['type'] ) {
		$errors['type'] = $msg['type'];
	}
	if ( '' !== $clean['date'] ) {
		$d = DateTime::createFromFormat( '!Y-m-d', $clean['date'] );
		if ( ! $d || $d->format( 'Y-m-d' ) !== $clean['date'] ) {
			$errors['date'] = $msg['date'];
		} elseif ( $clean['date'] < gmdate( 'Y-m-d', time() - DAY_IN_SECONDS ) ) {
			$errors['date'] = $msg['past'];
		}
	}
	if ( strlen( $clean['notes'] ) > 600 ) {
		$errors['notes'] = $msg['notes'];
	}
	$clean['quote'] = substr( $clean['quote'], 0, 300 );

	return array( $clean, $errors );
}

/**
 * Handle the POST from the booking form.
 */
function tagalinis_handle_request() {
	$back = wp_get_referer();
	$back = $back ? remove_query_arg( 'tl_r', $back ) : home_url( '/' );
	$back = strtok( $back, '#' );

	$store = function ( $state ) use ( $back ) {
		$key = wp_generate_password( 12, false );
		set_transient( 'tagalinis_req_' . $key, $state, 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'tl_r', $key, $back ) . '#book' );
		exit;
	};

	$nonce = isset( $_POST['_tl_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_tl_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'tagalinis_request' ) ) {
		$store(
			array(
				'status' => 'error',
				'errors' => array( 'form' => __( 'This form expired. Please check your details and send it again.', 'tagalinis' ) ),
				'values' => array(),
			)
		);
	}

	// Honeypot: bots fill the hidden field. Pretend success, send nothing.
	if ( ! empty( $_POST['tl_company'] ) ) {
		$store( array( 'status' => 'sent', 'errors' => array(), 'values' => array() ) );
	}

	list( $clean, $errors ) = tagalinis_validate_request( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized and whitelisted field by field in tagalinis_validate_request().

	if ( $errors ) {
		$store( array( 'status' => 'error', 'errors' => $errors, 'values' => $clean ) );
	}

	$opt  = tagalinis_form_options();
	$pick = function ( $keys, $labels ) {
		return implode( ', ', array_map( fn( $k ) => $labels[ $k ], (array) $keys ) );
	};
	$lines = array(
		__( 'Name', 'tagalinis' )            => $clean['name'],
		__( 'Email', 'tagalinis' )           => $clean['email'],
		__( 'Phone', 'tagalinis' )           => $clean['phone'],
		__( 'ZIP', 'tagalinis' )             => $clean['zip'],
		__( 'Clean', 'tagalinis' )           => $opt['type'][ $clean['type'] ],
		__( 'Preferred date', 'tagalinis' )  => $clean['date'],
		__( 'Home size', 'tagalinis' )       => $clean['size'] ? $opt['size'][ $clean['size'] ] : '',
		__( 'Bathrooms', 'tagalinis' )       => $clean['baths'],
		__( 'How often', 'tagalinis' )       => $clean['freq'] ? $opt['freq'][ $clean['freq'] ] : '',
		__( 'Days that work', 'tagalinis' )  => $pick( $clean['days'], $opt['days'] ),
		__( 'Add-ons', 'tagalinis' )         => $pick( $clean['addons'], $opt['addons'] ),
		__( 'Access', 'tagalinis' )          => $clean['access'] ? $opt['access'][ $clean['access'] ] : '',
		__( 'Quote from the site', 'tagalinis' ) => $clean['quote'],
		__( 'Notes', 'tagalinis' )           => $clean['notes'],
	);
	$body = '';
	foreach ( $lines as $label => $value ) {
		if ( '' !== $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
	}

	$to      = tagalinis_opt( 'form_email', get_option( 'admin_email' ) );
	$subject = sprintf( /* translators: %s: customer name */ __( 'Booking request from %s', 'tagalinis' ), $clean['name'] );
	$headers = array( 'Reply-To: ' . $clean['name'] . ' <' . $clean['email'] . '>' );
	$sent    = wp_mail( $to, $subject, $body, $headers );

	$store( array( 'status' => $sent ? 'sent' : 'failed', 'errors' => array(), 'values' => $sent ? array() : $clean ) );
}
add_action( 'admin_post_nopriv_tagalinis_request', 'tagalinis_handle_request' );
add_action( 'admin_post_tagalinis_request', 'tagalinis_handle_request' );

/**
 * The result of the last submission (read once), for the template.
 *
 * @return array{status: string, errors: array, values: array}
 */
function tagalinis_request_state() {
	static $state = null;
	if ( null !== $state ) {
		return $state;
	}
	$state = array( 'status' => '', 'errors' => array(), 'values' => array() );
	if ( tagalinis_is_static() || empty( $_GET['tl_r'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only lookup of our own transient.
		return $state;
	}
	$key   = preg_replace( '/[^A-Za-z0-9]/', '', sanitize_text_field( wp_unslash( $_GET['tl_r'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$saved = get_transient( 'tagalinis_req_' . $key );
	if ( is_array( $saved ) ) {
		$state = wp_parse_args( $saved, $state );
	}
	return $state;
}
