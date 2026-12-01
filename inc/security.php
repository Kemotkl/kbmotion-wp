<?php
defined( 'ABSPATH' ) || exit;

/* Basic hardening that does not interfere with WooCommerce or Hostinger tools. */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', function () {
	return array();
} );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

/* Hide user enumeration via ?author=N and the public users endpoint. */
add_action( 'template_redirect', function () {
	if ( isset( $_GET['author'] ) && ! is_admin() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
add_filter( 'rest_endpoints', function ( $e ) {
	if ( ! is_user_logged_in() ) {
		unset( $e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $e;
} );

/**
 * Real visitor IP. Behind the Hostinger CDN REMOTE_ADDR is the CDN edge, shared by many visitors,
 * so per-IP limits keyed on it locked everyone out at once.
 */
function kbm_client_ip() {
	foreach ( array( 'HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR' ) as $h ) {
		if ( empty( $_SERVER[ $h ] ) ) {
			continue;
		}
		foreach ( explode( ',', (string) $_SERVER[ $h ] ) as $cand ) {
			$cand = trim( $cand );
			if ( filter_var( $cand, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
				return $cand;
			}
		}
	}
	return sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
}

/* One-shot: clear lockouts recorded under the shared CDN address by older versions. */
add_action( 'init', function () {
	if ( get_option( 'kbm_login_reset' ) === '2' ) {
		return;
	}
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_kbm\\_login\\_%' OR option_name LIKE '\\_transient\\_timeout\\_kbm\\_login\\_%' OR option_name LIKE '\\_transient\\_kbm\\_chat\\_%' OR option_name LIKE '\\_transient\\_timeout\\_kbm\\_chat\\_%'" );
	update_option( 'kbm_login_reset', '2' );
} );

/* Login throttling: 8 failed attempts per visitor IP in 15 minutes. */
add_filter( 'authenticate', function ( $user, $username ) {
	if ( (int) get_transient( 'kbm_login_' . md5( kbm_client_ip() ) ) >= 8 ) {
		kbm_login_log( 'locked' );
		return new WP_Error( 'kbm_locked', 'Zbyt wiele nieudanych prób logowania z tego adresu. Spróbuj ponownie za 15 minut albo zresetuj hasło.' );
	}
	return $user;
}, 30, 2 );
add_action( 'wp_login_failed', function ( $username, $error = null ) {
	$key = 'kbm_login_' . md5( kbm_client_ip() );
	set_transient( $key, (int) get_transient( $key ) + 1, 15 * MINUTE_IN_SECONDS );
	kbm_login_log( 'failed', is_wp_error( $error ) ? $error->get_error_code() : '' );
}, 10, 2 );
add_action( 'wp_login', function () {
	delete_transient( 'kbm_login_' . md5( kbm_client_ip() ) );
	kbm_login_log( 'ok' );
} );
/* Hide only whether the login or the password was wrong; show other reasons (lockout, cookies) as they are. */
add_filter( 'login_errors', function ( $msg ) {
	global $errors;
	if ( is_wp_error( $errors ) && array_intersect( $errors->get_error_codes(), array( 'kbm_locked', 'test_cookie', 'expired_session' ) ) ) {
		return $msg;
	}
	return 'Nieprawidłowe dane logowania. <a href="' . esc_url( wp_lostpassword_url() ) . '">Nie pamiętasz hasła?</a>';
} );

/** Technical log of login outcomes for diagnostics (no usernames, IP only as a short hash). */
function kbm_login_log( $what, $code = '' ) {
	$log   = (array) get_option( 'kbm_login_log', array() );
	$log[] = gmdate( 'c' ) . ' ' . $what . ( $code ? ' ' . $code : '' ) . ' ip#' . substr( md5( kbm_client_ip() ), 0, 6 ) . ( kbm_client_ip() !== ( $_SERVER['REMOTE_ADDR'] ?? '' ) ? ' via-proxy' : '' );
	update_option( 'kbm_login_log', array_slice( $log, -15 ), false );
}

/* Disable the file editor in wp-admin. */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
