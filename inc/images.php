<?php
defined( 'ABSPATH' ) || exit;

/*
 * Audit T9: heavy photos → max 2000 px WebP (logo max 800 px), done in the background in small batches.
 * The attachment's main file is swapped for the optimised copy and its sizes are regenerated, so every
 * wp_get_attachment_* call (pages, products, logo, schema) serves the light version. Old files stay on disk
 * (external links and the /start landing still point at some of them) but are no longer referenced.
 */

define( 'KBM_IMG_REV', '2' ); // 2: max 1920 px, quality 72, so full-size photos land around 200–300 KB.

function kbm_img_candidates() {
	$ids = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'post_mime_type' => array( 'image/jpeg', 'image/png', 'image/webp' ),
		'numberposts'    => -1,
		'fields'         => 'ids',
	) );
	$out = array();
	foreach ( $ids as $id ) {
		if ( KBM_IMG_REV === get_post_meta( $id, '_kbm_img_opt', true ) ) {
			continue;
		}
		$path = function_exists( 'wp_get_original_image_path' ) ? wp_get_original_image_path( $id ) : get_attached_file( $id );
		if ( ! $path || ! file_exists( $path ) ) {
			continue;
		}
		$meta = wp_get_attachment_metadata( $id );
		$long = max( (int) ( $meta['width'] ?? 0 ), (int) ( $meta['height'] ?? 0 ) );
		if ( filesize( $path ) > 300 * KB_IN_BYTES || $long > 2000 || ( $meta['original_image'] ?? '' ) ) {
			$out[] = (int) $id;
		}
	}
	return $out;
}

/* Best source for re-encoding: the untouched upload next to an optimised copy, if it is still on disk. */
function kbm_img_source( $id ) {
	$src = function_exists( 'wp_get_original_image_path' ) ? wp_get_original_image_path( $id ) : get_attached_file( $id );
	if ( $src && preg_match( '/^(.*)-opt\d*\.webp$/', $src, $m ) ) {
		foreach ( array( '.jpg', '.jpeg', '.png', '.JPG', '.JPEG', '.PNG' ) as $ext ) {
			if ( file_exists( $m[1] . $ext ) ) {
				return $m[1] . $ext;
			}
		}
	}
	return $src;
}

function kbm_img_max_edge( $id ) {
	$logo = (int) get_theme_mod( 'custom_logo' );
	$map  = function_exists( 'kbm_media_map' ) ? kbm_media_map() : array();
	return ( $logo === $id || (int) ( $map['logo'] ?? 0 ) === $id ) ? 800 : 1920;
}

function kbm_img_optimize( $id ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$src = kbm_img_source( $id );
	if ( ! $src || ! file_exists( $src ) ) {
		update_post_meta( $id, '_kbm_img_opt', 'missing' );
		return false;
	}
	$ed = wp_get_image_editor( $src );
	if ( is_wp_error( $ed ) ) {
		update_post_meta( $id, '_kbm_img_opt', 'no-editor' );
		return false;
	}
	if ( method_exists( $ed, 'maybe_exif_rotate' ) ) {
		$ed->maybe_exif_rotate();
	}
	$max  = kbm_img_max_edge( $id );
	$size = $ed->get_size();
	if ( max( (int) $size['width'], (int) $size['height'] ) > $max ) {
		$ed->resize( $max, $max, false );
	}
	$webp = wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) );
	$mime = $webp ? 'image/webp' : ( 'image/png' === get_post_mime_type( $id ) ? 'image/png' : 'image/jpeg' );
	$ext  = array( 'image/webp' => 'webp', 'image/png' => 'png', 'image/jpeg' => 'jpg' )[ $mime ];
	$ed->set_quality( 'image/png' === $mime ? 90 : 72 );
	$info = pathinfo( $src );
	$base = preg_replace( '/(-scaled|-opt\d*)$/', '', $info['filename'] );
	$dest = trailingslashit( $info['dirname'] ) . $base . '-opt' . ( '1' === KBM_IMG_REV ? '' : KBM_IMG_REV ) . '.' . $ext;
	$saved = $ed->save( $dest, $mime );
	if ( is_wp_error( $saved ) || empty( $saved['path'] ) ) {
		update_post_meta( $id, '_kbm_img_opt', 'save-failed' );
		return false;
	}
	update_attached_file( $id, $saved['path'] );
	wp_update_post( array( 'ID' => $id, 'post_mime_type' => $saved['mime-type'] ) );
	add_filter( 'big_image_size_threshold', '__return_false' );
	$meta = wp_generate_attachment_metadata( $id, $saved['path'] );
	remove_filter( 'big_image_size_threshold', '__return_false' );
	unset( $meta['original_image'] );
	wp_update_attachment_metadata( $id, $meta );
	update_post_meta( $id, '_kbm_img_opt', KBM_IMG_REV );
	return true;
}

/* Queue the work once per revision. */
add_action( 'init', function () {
	if ( get_option( 'kbm_img_rev' ) === KBM_IMG_REV || ! get_option( 'kbm_installed' ) ) {
		return;
	}
	update_option( 'kbm_img_queue', kbm_img_candidates(), false );
	update_option( 'kbm_img_rev', KBM_IMG_REV, false );
}, 20 );

/* Process a few images after the response has been sent (front-end requests only, one worker at a time). */
add_action( 'shutdown', function () {
	$queue = (array) get_option( 'kbm_img_queue', array() );
	if ( ! $queue || is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || get_transient( 'kbm_img_lock' ) ) {
		return;
	}
	set_transient( 'kbm_img_lock', 1, 120 );
	if ( function_exists( 'fastcgi_finish_request' ) ) {
		fastcgi_finish_request();
	} elseif ( function_exists( 'litespeed_finish_request' ) ) {
		litespeed_finish_request();
	}
	@set_time_limit( 120 );
	$t0   = microtime( true );
	$done = (array) get_option( 'kbm_img_log', array() );
	while ( $queue && microtime( true ) - $t0 < 25 ) {
		$id     = (int) array_shift( $queue );
		$ok     = kbm_img_optimize( $id );
		$done[] = $id . ':' . ( $ok ? basename( (string) get_attached_file( $id ) ) : get_post_meta( $id, '_kbm_img_opt', true ) );
		update_option( 'kbm_img_queue', $queue, false );
	}
	update_option( 'kbm_img_log', array_slice( $done, -60 ), false );
	if ( ! $queue ) {
		kbm_img_after_queue();
	}
	delete_transient( 'kbm_img_lock' );
}, 99 );

/* When all images are done: rebuild pages (they hold baked image URLs), refresh OG image and purge caches. */
function kbm_img_after_queue() {
	$map = function_exists( 'kbm_media_map' ) ? kbm_media_map() : array();
	if ( ! empty( $map['hero'] ) ) {
		update_option( 'kbm_og_image', wp_get_attachment_image_url( (int) $map['hero'], 'large' ) );
	}
	$done = array_values( array_diff( (array) get_option( 'kbm_auto_done', array() ), array( 'pages', 'finalize' ) ) );
	update_option( 'kbm_auto_done', $done, false );
	update_option( 'kbm_auto_install', 1, false );
	update_option( 'kbm_img_finished', gmdate( 'c' ), false );
	do_action( 'litespeed_purge_all' );
}
