<?php
defined( 'ABSPATH' ) || exit;

/* Audit T2: one host only. www.* → apex with 301 (PHP fallback; the installer also writes an .htaccess rule
 * so cached pages redirect before WordPress/LiteSpeed even run). */
add_action( 'plugins_loaded', function () {
	$host = strtolower( (string) ( $_SERVER['HTTP_HOST'] ?? '' ) );
	if ( 0 !== strpos( $host, 'www.' ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	$home = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( substr( $host, 4 ) !== $home ) {
		return;
	}
	header( 'Location: https://' . $home . ( $_SERVER['REQUEST_URI'] ?? '/' ), true, 301 );
	exit;
}, 0 );

function kbm_write_www_htaccess() {
	$file = ABSPATH . '.htaccess';
	$home = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! $home || 0 === strpos( $home, 'www.' ) || in_array( $home, array( 'localhost', '127.0.0.1' ), true ) || ! is_readable( $file ) || ! is_writable( $file ) ) {
		return false;
	}
	$cur   = (string) file_get_contents( $file );
	$cur   = preg_replace( '/# BEGIN KBM www.*?# END KBM www\s*/s', '', $cur );
	$block = "# BEGIN KBM www\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteCond %{HTTP_HOST} ^www\\." . preg_quote( $home, '/' ) . "$ [NC]\nRewriteRule ^ https://" . $home . "%{REQUEST_URI} [R=301,L]\n</IfModule>\n# END KBM www\n\n";
	return false !== file_put_contents( $file, $block . $cur, LOCK_EX );
}

/* 301 redirects from the old kbmotion.pl (Hostinger Builder) URLs, so Google rankings carry over. */
function kbm_redirect_map() {
	return array(
		'about'                                         => 'o-nas',
		'regulamin'                                     => 'regulamin-studia',
		'regulamin1'                                    => 'regulamin-aplikacji',
		'en'                                            => '',
		'blog'                                          => '',
		'kaucja-050zl'                                  => 'bufet',
		'woda-naleczowianka-niegazowana-05-l'           => 'produkt/woda-naleczowianka-niegazowana-0-5-l',
		'woda-mineralna-naleczowianka-niegazowana-15-l' => 'produkt/woda-naleczowianka-niegazowana-1-5-l',
		'dobry-material-wrclw-spritz-bezalkoholowy'     => 'produkt/dobry-material-wrclw-spritz-bezalkoholowy',
		'kfd-vitamin-d3-4000-iu-200-kaps'               => 'produkt/kfd-vitamin-d3-4000-iu-200-kaps',
		'kfd-vitamin-c-zinc-120-kapsulek'               => 'produkt/kfd-vitamin-c-zinc-120-kaps',
		'kfd-premium-x-gnr-1000-g'                      => 'produkt/kfd-premium-x-gnr-1000-g',
		'kfd-premium-eaa-375-g'                         => 'produkt/kfd-premium-eaa-375-g',
		'kfd-premium-creatine-500-g'                    => 'produkt/kfd-premium-creatine-500-g',
		'recznik-szary-50x100-mikrofibra'               => 'produkt/recznik-kb-motion-szary-50x100',
		'recznik-czarny-50x100-mikrofibra'              => 'produkt/recznik-kb-motion-czarny-50x100',
		'kawa-mala-'                                    => 'produkt/kawa-mala',
		'kawa-duza-biala'                               => 'produkt/kawa-duza-biala',
		'kawa'                                          => 'produkt/kawa-duza-czarna',
		'kfd-premium-wpc-82-bialko'                     => 'produkt/kfd-premium-wpc-82-900-g',
	);
}

add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$map  = kbm_redirect_map();
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( '/' . ( $map[ $path ] ? $map[ $path ] . '/' : '' ) ), 301 );
		exit;
	}
	if ( 0 === strpos( $path, 'product/' ) ) { // product base changed to /produkt/
		wp_safe_redirect( home_url( '/produkt/' . substr( $path, 8 ) . '/' ), 301 );
		exit;
	}
	// Former blog posts (now drafts) → home page.
	if ( $path && false === strpos( $path, '/' ) && get_posts( array( 'name' => $path, 'post_type' => 'post', 'post_status' => 'draft', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 ); // before WordPress's own 404 slug guessing (redirect_canonical, priority 10).

/* Temporary diagnostic for the www redirect behind the Hostinger CDN: which host headers reach PHP. */
add_action( 'rest_api_init', function () {
	register_rest_route( 'kbm/v1', '/hostdiag', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$out = array();
			foreach ( $_SERVER as $k => $v ) {
				if ( is_string( $v ) && ( false !== stripos( $k, 'HOST' ) || false !== stripos( $k, 'FORWARD' ) || false !== stripos( $k, 'ORIGIN' ) ) && false === stripos( $k, 'ADDR' ) && ! preg_match( '/(_FOR|_IP)$/i', $k ) ) {
					$out[ $k ] = sanitize_text_field( $v );
				}
			}
			$res = new WP_REST_Response( $out, 200 );
			$res->header( 'Cache-Control', 'no-store' );
			return $res;
		},
	) );
} );
