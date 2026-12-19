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
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	}
} );

/* Hide user enumeration: ?author=N and /author/<login>/ go to the home page before WordPress can redirect to the login slug. */
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 0 );
add_filter( 'redirect_canonical', function ( $url, $req ) {
	return isset( $_GET['author'] ) ? false : $url;
}, 0, 2 );
add_filter( 'author_link', function () {
	return home_url( '/' );
} );
add_filter( 'rest_endpoints', function ( $e ) {
	if ( ! is_user_logged_in() ) {
		unset( $e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $e;
} );

/**
 * Real visitor IP. Behind the Hostinger CDN REMOTE_ADDR is the CDN edge, shared by many visitors.
 * Headers sent by the visitor can be forged, so only the address the CDN itself appended counts:
 * the right-most public entry of X-Forwarded-For (anything to its left came from the client).
 * CF-Connecting-IP is ignored on purpose: the site is not behind Cloudflare, so anyone could set it.
 */
function kbm_client_ip() {
	$remote = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
	if ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$parts = array_reverse( array_map( 'trim', explode( ',', (string) $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
		foreach ( $parts as $cand ) {
			if ( filter_var( $cand, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
				return $cand;
			}
		}
	}
	if ( ! empty( $_SERVER['HTTP_X_REAL_IP'] ) && filter_var( $_SERVER['HTTP_X_REAL_IP'], FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
		return $_SERVER['HTTP_X_REAL_IP'];
	}
	return $remote;
}

/**
 * Diagnostics for the CDN header chain (no addresses stored): run with ?kbm_ipdiag=1 on /wp-json/kbm/v1/health.
 * Shows how many X-Forwarded-For entries arrive and whether a probe value sent by the client survives,
 * so the choice in kbm_client_ip() can be checked on production.
 */
function kbm_ip_diag_record() {
	$xff   = array_map( 'trim', explode( ',', (string) ( $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '' ) ) );
	$probe = '8.8.4.4';
	$row   = array(
		't'          => gmdate( 'c' ),
		'xff_n'      => count( array_filter( $xff ) ),
		'probe_pos'  => array_search( $probe, $xff, true ),
		'xreal'      => isset( $_SERVER['HTTP_X_REAL_IP'] ) ? ( $_SERVER['HTTP_X_REAL_IP'] === $probe ? 'probe' : 'set' ) : 'none',
		'cf'         => isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ? 'set' : 'none',
		'xreal_last' => isset( $_SERVER['HTTP_X_REAL_IP'] ) && end( $xff ) === $_SERVER['HTTP_X_REAL_IP'],
		'picked'     => kbm_client_ip() === $probe ? 'probe' : 'other',
		'remote_priv' => ! filter_var( $_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ),
	);
	$log   = (array) get_option( 'kbm_ip_diag', array() );
	$log[] = $row;
	update_option( 'kbm_ip_diag', array_slice( $log, -6 ), false );
}
add_filter( 'rest_pre_dispatch', function ( $res, $server, $req ) {
	if ( '/kbm/v1/health' === $req->get_route() && $req->get_param( 'kbm_ipdiag' ) ) {
		kbm_ip_diag_record();
	}
	return $res;
}, 10, 3 );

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
	if ( $username && (int) get_transient( 'kbm_loginu_' . md5( strtolower( (string) $username ) ) ) >= 20 ) {
		kbm_login_log( 'locked-user' );
		return new WP_Error( 'kbm_locked', 'Zbyt wiele nieudanych prób logowania na to konto. Spróbuj ponownie za godzinę albo zresetuj hasło.' );
	}
	if ( (int) get_transient( 'kbm_login_' . md5( kbm_client_ip() ) ) >= 8 ) {
		kbm_login_log( 'locked' );
		return new WP_Error( 'kbm_locked', 'Zbyt wiele nieudanych prób logowania z tego adresu. Spróbuj ponownie za 15 minut albo zresetuj hasło.' );
	}
	return $user;
}, 30, 2 );
add_action( 'wp_login_failed', function ( $username, $error = null ) {
	$key = 'kbm_login_' . md5( kbm_client_ip() );
	set_transient( $key, (int) get_transient( $key ) + 1, 15 * MINUTE_IN_SECONDS );
	if ( $username ) {
		$ukey = 'kbm_loginu_' . md5( strtolower( (string) $username ) );
		set_transient( $ukey, (int) get_transient( $ukey ) + 1, HOUR_IN_SECONDS );
	}
	kbm_login_log( 'failed', is_wp_error( $error ) ? $error->get_error_code() : '' );
}, 10, 2 );
add_action( 'wp_login', function ( $login = '' ) {
	delete_transient( 'kbm_login_' . md5( kbm_client_ip() ) );
	if ( $login ) {
		delete_transient( 'kbm_loginu_' . md5( strtolower( (string) $login ) ) );
	}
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

/* Block files that only reveal versions (readme/license of core and plugins). One-shot .htaccess block, re-run on rev change. */
define( 'KBM_SEC_HTACCESS_REV', '1' );
add_action( 'init', function () {
	if ( get_option( 'kbm_sec_htaccess' ) === KBM_SEC_HTACCESS_REV ) {
		return;
	}
	$file = ABSPATH . '.htaccess';
	if ( ! is_readable( $file ) || ! is_writable( $file ) ) {
		update_option( 'kbm_sec_htaccess', 'not-writable' );
		return;
	}
	$cur   = (string) file_get_contents( $file );
	$cur   = preg_replace( '/# BEGIN KBM security.*?# END KBM security\s*/s', '', $cur );
	$block = "# BEGIN KBM security\n<FilesMatch \"^(readme\\.html|license\\.txt|readme\\.txt|README\\.md|changelog\\.txt)$\">\nRequire all denied\n</FilesMatch>\n# END KBM security\n\n";
	if ( false !== file_put_contents( $file, $block . $cur, LOCK_EX ) ) {
		update_option( 'kbm_sec_htaccess', KBM_SEC_HTACCESS_REV );
	}
}, 21 );
