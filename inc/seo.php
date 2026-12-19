<?php
defined( 'ABSPATH' ) || exit;

function kbm_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

function kbm_is_start_landing() {
	return function_exists( 'kbms_is_landing' ) && kbms_is_landing();
}

function kbm_meta_description() {
	if ( kbm_is_start_landing() ) { // /start campaign landing prints its own meta description.
		return 'Sesja startowa w KB Motion: 70 minut z trenerem personalnym – rozmowa i pierwszy trening. 99 zł, ul. Nyska 61A, Wrocław Tarnogaj.';
	}
	if ( is_front_page() ) {
		$d = get_post_meta( (int) get_option( 'page_on_front' ), '_kbm_desc', true );
		return $d ?: get_bloginfo( 'description' );
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		$d = get_post_meta( (int) get_option( 'page_for_posts' ), '_kbm_desc', true );
		return $d ?: get_bloginfo( 'description' );
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		$d  = get_post_meta( $id, '_kbm_desc', true );
		if ( ! $d ) {
			$post = get_post( $id );
			$d    = has_excerpt( $id ) ? get_the_excerpt( $id ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 28, '…' );
		}
		return $d;
	}
	if ( ( function_exists( 'is_product_category' ) && is_product_category() ) || is_category() || is_tag() ) {
		return wp_strip_all_tags( term_description() );
	}
	return get_bloginfo( 'description' );
}

add_action( 'wp_head', function () {
	if ( kbm_has_seo_plugin() ) {
		return;
	}
	$desc  = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( '</li>', '. </li>', (string) kbm_meta_description() ) ) ) );
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
	$img   = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$img = get_the_post_thumbnail_url( null, 'large' );
	}
	if ( ! $img ) {
		$img = (string) get_option( 'kbm_og_image' );
	}
	if ( $desc && ! kbm_is_start_landing() ) {
		echo '<meta name="description" content="' . esc_attr( mb_substr( $desc, 0, 160 ) ) . '">' . "\n";
	}
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:locale" content="pl_PL">' . "\n";
	echo '<meta property="og:site_name" content="KB Motion">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( mb_substr( $desc, 0, 200 ) ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	if ( is_singular() ) {
		echo '<link rel="canonical" href="' . esc_url( get_permalink() ) . '">' . "\n";
	}
}, 2 );

/* WP prints its own canonical for singular – avoid duplicates. */
add_action( 'init', function () {
	if ( ! kbm_has_seo_plugin() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

/* Custom document titles. */
add_filter( 'pre_get_document_title', function ( $t ) {
	if ( kbm_has_seo_plugin() || ! ( is_singular() || ( is_home() && get_option( 'page_for_posts' ) && ! is_paged() ) ) ) {
		return $t;
	}
	$custom = get_post_meta( is_home() ? (int) get_option( 'page_for_posts' ) : get_queried_object_id(), '_kbm_title', true );
	return $custom ? $custom : $t;
} );
add_filter( 'document_title_separator', function () {
	return '|';
} );

/* Pages that carry the full ExerciseGym schema (audit T17: also the service landing pages). */
function kbm_gym_schema_pages() {
	return array( 'kontakt', 'o-nas', 'karnety', 'treningi-personalne', 'trenerzy', 'grafik-zajec', 'silownia-wroclaw', 'zajecia-grupowe', 'trening-biegowy-wroclaw', 'trening-dla-kobiet' );
}

/* Breadcrumb trail as [ name, url ] pairs (audit T17). */
function kbm_breadcrumbs() {
	if ( is_front_page() || is_404() || kbm_is_noindex_page() ) {
		return array();
	}
	$trail = array( array( 'KB Motion', home_url( '/' ) ) );
	$label = function ( $id ) {
		$t = (string) get_post_meta( $id, '_kbm_crumb', true );
		return $t ? $t : wp_strip_all_tags( get_the_title( $id ) );
	};
	if ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$trail[] = array( $label( $blog ), get_permalink( $blog ) );
		}
	} elseif ( is_singular( 'kbm_trainer' ) ) {
		$tr = function_exists( 'kbm_find_post' ) ? kbm_find_post( 'trenerzy', 'page' ) : 0;
		if ( $tr ) {
			$trail[] = array( $label( $tr ), get_permalink( $tr ) );
		}
	} elseif ( is_singular( 'product' ) ) {
		$k = function_exists( 'kbm_find_post' ) ? kbm_find_post( 'karnety', 'page' ) : 0;
		if ( $k ) {
			$trail[] = array( $label( $k ), get_permalink( $k ) );
		}
	} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
		$trail[] = array( $label( (int) get_option( 'page_for_posts' ) ), get_permalink( (int) get_option( 'page_for_posts' ) ) );
		return $trail;
	} elseif ( is_category() || is_tag() ) {
		$trail[] = array( single_term_title( '', false ), get_term_link( get_queried_object() ) );
		return $trail;
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $anc ) {
			$trail[] = array( $label( $anc ), get_permalink( $anc ) );
		}
		$trail[] = array( $label( $id ), get_permalink( $id ) );
	}
	return $trail;
}

/* LocalBusiness / ExerciseGym schema. */
function kbm_gym_schema() {
	$s = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => array( 'ExerciseGym', 'LocalBusiness' ),
		'@id'                       => home_url( '/#gym' ),
		'name'                      => 'KB Motion',
		'alternateName'             => 'KB Motion – Studio treningu personalnego',
		'description'               => 'Kameralne studio treningu personalnego we Wrocławiu: treningi personalne, przygotowanie motoryczne, redukcja tkanki tłuszczowej, siłownia i zajęcia grupowe.',
		'url'                       => home_url( '/' ),
		'email'                     => kbm_opt( 'email' ),
		'priceRange'                => '45–2500 PLN',
		'currenciesAccepted'        => 'PLN',
		'paymentAccepted'           => 'Karta, BLIK, przelew',
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => kbm_opt( 'street' ),
			'postalCode'      => kbm_opt( 'postcode' ),
			'addressLocality' => kbm_opt( 'city' ),
			'addressCountry'  => 'PL',
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => kbm_opt( 'opens' ),
				'closes'    => kbm_opt( 'closes' ),
			),
		),
		'floorSize'                 => array( '@type' => 'QuantitativeValue', 'value' => 250, 'unitCode' => 'MTK' ),
		'hasMap'                    => 'https://www.google.com/maps?q=' . rawurlencode( 'KB Motion ' . kbm_opt( 'street' ) . ' ' . kbm_opt( 'city' ) ),
		'areaServed'                => kbm_seo_area_served(),
		'knowsAbout'                => array( 'Trening personalny', 'Redukcja tkanki tłuszczowej', 'Trening siłowy', 'Przygotowanie motoryczne', 'Zdrowy kręgosłup' ),
		'hasOfferCatalog'           => kbm_seo_offer_catalog(),
	);
	if ( kbm_opt( 'phone' ) ) {
		$s['telephone'] = kbm_opt( 'phone' );
	}
	if ( kbm_phones() ) {
		$ph = kbm_phones();
		if ( empty( $s['telephone'] ) ) {
			$s['telephone'] = $ph[0]['num'];
		}
		$s['contactPoint'] = array();
		foreach ( $ph as $p ) {
			$s['contactPoint'][] = array( '@type' => 'ContactPoint', 'telephone' => $p['num'], 'contactType' => 'customer service', 'name' => $p['who'], 'areaServed' => 'PL', 'availableLanguage' => 'Polish' );
		}
	}
	if ( kbm_opt( 'lat' ) && kbm_opt( 'lng' ) ) {
		$s['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) kbm_opt( 'lat' ), 'longitude' => (float) kbm_opt( 'lng' ) );
	}
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$s['logo'] = wp_get_attachment_image_url( $logo_id, 'full' );
	}
	if ( get_option( 'kbm_og_image' ) ) {
		$s['image'] = get_option( 'kbm_og_image' );
	}
	$same = array_values( array_unique( array_filter( array( kbm_opt( 'instagram' ), kbm_opt( 'facebook' ) ?: 'https://www.facebook.com/Kbmotionwroclaw', kbm_opt( 'gbp_url' ) ?: 'https://g.page/r/Cbs_XhMTXJ7cEBM' ) ) ) );
	if ( $same ) {
		$s['sameAs'] = $same;
	}
	// Aggregate rating only from real reviews entered in the admin.
	$reviews = get_posts( array( 'post_type' => 'kbm_review', 'numberposts' => 50 ) );
	if ( count( $reviews ) >= 3 ) {
		$sum = 0;
		foreach ( $reviews as $r ) {
			$sum += (int) ( get_post_meta( $r->ID, '_kbm_stars', true ) ?: 5 );
		}
		$s['aggregateRating'] = array( '@type' => 'AggregateRating', 'ratingValue' => round( $sum / count( $reviews ), 1 ), 'reviewCount' => count( $reviews ), 'bestRating' => 5 );
	}
	return $s;
}

add_action( 'wp_footer', function () {
	$graph = array();
	if ( is_front_page() || is_page( kbm_gym_schema_pages() ) ) {
		$graph[] = kbm_gym_schema();
	}
	$crumbs = kbm_breadcrumbs();
	if ( count( $crumbs ) > 1 ) {
		$items = array();
		foreach ( $crumbs as $i => $c ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] );
		}
		$graph[] = array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items );
	}
	if ( ! empty( $GLOBALS['kbm_faq_used'] ) ) {
		$data  = kbm_faq_data();
		$items = array();
		foreach ( array_unique( $GLOBALS['kbm_faq_used'] ) as $set ) {
			foreach ( $data[ $set ] ?? array() as $qa ) {
				$items[] = array( '@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ) );
			}
		}
		if ( $items ) {
			$graph[] = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items );
		}
	}
	if ( is_singular( 'post' ) ) {
		$pid  = get_queried_object_id();
		$post = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'BlogPosting',
			'headline'         => wp_strip_all_tags( get_the_title( $pid ) ),
			'description'      => wp_strip_all_tags( (string) get_post_meta( $pid, '_kbm_desc', true ) ),
			'datePublished'    => get_the_date( 'c', $pid ),
			'dateModified'     => get_the_modified_date( 'c', $pid ),
			'mainEntityOfPage' => get_permalink( $pid ),
			'inLanguage'       => 'pl-PL',
			'publisher'        => array( '@id' => home_url( '/#gym' ) ),
		);
		if ( false !== strpos( (string) get_post_field( 'post_content', $pid ), 'Piotr Brzóstowicz' ) ) {
			$post['author'] = array( '@type' => 'Person', 'name' => 'Piotr Brzóstowicz', 'jobTitle' => 'Trener personalny', 'worksFor' => array( '@id' => home_url( '/#gym' ) ) );
		} else {
			$post['author'] = array( '@type' => 'Organization', 'name' => 'KB Motion', 'url' => home_url( '/' ) );
		}
		if ( has_post_thumbnail( $pid ) ) {
			$post['image'] = get_the_post_thumbnail_url( $pid, 'large' );
		}
		$graph[] = $post;
	}
	if ( is_singular( 'kbm_trainer' ) ) {
		$tid    = get_the_ID();
		$person = array( '@context' => 'https://schema.org', '@type' => 'Person', 'name' => get_the_title(), 'jobTitle' => get_post_meta( $tid, '_kbm_role', true ) ?: 'Trener personalny', 'url' => get_permalink( $tid ), 'worksFor' => array( '@id' => home_url( '/#gym' ) ), 'workLocation' => array( '@id' => home_url( '/#gym' ) ) );
		$tags   = array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $tid, '_kbm_tags', true ) ) ) ) );
		if ( $tags ) {
			$person['knowsAbout'] = $tags;
		}
		if ( has_post_thumbnail( $tid ) ) {
			$person['image'] = get_the_post_thumbnail_url( $tid, 'large' );
		}
		$graph[] = $person;
	}
	foreach ( $graph as $g ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $g, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}, 5 );

/* Sitemap: hide users and private types. */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['kbm_review'], $types['kbm_class'], $types['kbm_lead'] );
	return $types;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	if ( 'page' === $post_type && function_exists( 'wc_get_page_id' ) ) {
		$args['post__not_in'] = array_filter( array( wc_get_page_id( 'cart' ), wc_get_page_id( 'checkout' ), wc_get_page_id( 'myaccount' ), wc_get_page_id( 'shop' ) ) );
	}
	if ( 'product' === $post_type ) { // sold in the club app kbmotionapp.pl: their product URLs point off-site (19.12.2026).
		$args['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array( 'karnety', 'dla-trenerow', 'treningi-personalne' ), 'operator' => 'NOT IN' ) );
	}
	if ( 'page' === $post_type && function_exists( 'kbms_page_id' ) && kbms_page_id() ) {
		$args['post__not_in']   = (array) ( $args['post__not_in'] ?? array() );
		$args['post__not_in'][] = kbms_page_id();
	}
	return $args;
}, 10, 2 );

/* robots.txt: one clean group, no duplicate lines, a single Sitemap line at the end (audit T19). */
add_filter( 'robots_txt', function ( $out, $public ) {
	if ( ! $public ) {
		return $out;
	}
	$rules = array();
	foreach ( preg_split( '/\r?\n/', (string) $out ) as $line ) {
		$line = trim( $line );
		if ( '' === $line || 0 === stripos( $line, 'user-agent:' ) || 0 === stripos( $line, 'sitemap:' ) ) {
			continue;
		}
		$rules[] = $line;
	}
	foreach ( array( 'Disallow: /koszyk/', 'Disallow: /zamowienie/', 'Disallow: /moje-konto/' ) as $line ) {
		$rules[] = $line;
	}
	$seen = array();
	$uniq = array();
	foreach ( $rules as $line ) {
		$key = strtolower( preg_replace( '/\s+/', '', $line ) );
		if ( ! isset( $seen[ $key ] ) ) {
			$seen[ $key ] = 1;
			$uniq[]       = $line;
		}
	}
	return "User-agent: *\n" . implode( "\n", $uniq ) . "\n\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
}, 99, 2 );

/* noindex for the campaign landing /start/ and the WooCommerce shop archive /sklep/ (audit T15). */
function kbm_is_noindex_page() {
	if ( kbm_is_start_landing() || ( function_exists( 'is_shop' ) && is_shop() ) ) {
		return true;
	}
	$start = function_exists( 'kbms_page_id' ) ? kbms_page_id() : 0;
	return $start && is_page( $start );
}
add_filter( 'wp_robots', function ( $robots ) {
	if ( kbm_is_noindex_page() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
}, 99 );

/* Audit T10: never cache WooCommerce cart, checkout and account pages, whatever cache layer is on. */
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_cart' ) ) {
		return;
	}
	if ( is_cart() || is_checkout() || is_account_page() || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) ) {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		nocache_headers();
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
		header( 'CDN-Cache-Control: no-store' );
		do_action( 'litespeed_control_set_nocache', 'kbm: woocommerce cart/checkout/account' );
	}
}, 0 );

/* Meta (Facebook) domain verification for kbmotion.pl — must stay in <head> of the home page. */
add_action( 'wp_head', function () {
	echo '<meta name="facebook-domain-verification" content="gr9gppjrg4xobyg9etcgoi21611x37" />' . "\n";
}, 1 );

/* Old sitemap address used by SEO plugins: send to the core sitemap instead of a soft 404 (QA 12.12.2026). */
add_action( 'init', function () {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	if ( 'sitemap_index.xml' === $path ) {
		wp_safe_redirect( home_url( '/wp-sitemap.xml' ), 301 );
		exit;
	}
}, 1 );


/* Local SEO 2026-12-11: districts served by the studio (schema areaServed). */
function kbm_seo_area_served() {
	$out = array();
	foreach ( array( 'Krzyki', 'Gaj', 'Tarnogaj', 'Huby', 'Borek', 'Brochów' ) as $n ) {
		$out[] = array( '@type' => 'Place', 'name' => $n . ', Wrocław' );
	}
	$out[] = array( '@type' => 'City', 'name' => 'Wrocław' );
	return $out;
}

/* Local SEO 2026-12-11: personal training offers with prices (schema hasOfferCatalog). */
function kbm_seo_offer_catalog() {
	$items = array(
		array( 'Konsultacja + trening wdrożeniowy (ok. 70 min)', 99 ),
		array( 'Trening personalny', 150 ),
		array( 'Trening personalny dla dwóch osób', 250 ),
		array( 'Pakiet 10 treningów personalnych', 1500 ),
		array( 'Pakiet 10 treningów z wybranym trenerem', KBM_PKG10_PRICE ),
		array( 'Pakiet 10 treningów rodzic + dziecko', 2000 ),
	);
	$offers = array();
	foreach ( $items as $it ) {
		$offers[] = array(
			'@type'         => 'Offer',
			'priceCurrency' => 'PLN',
			'price'         => $it[1],
			'itemOffered'   => array( '@type' => 'Service', 'name' => $it[0], 'serviceType' => 'Trening personalny' ),
		);
	}
	$offers[1]['priceSpecification'] = array( '@type' => 'PriceSpecification', 'minPrice' => 150, 'maxPrice' => 200, 'priceCurrency' => 'PLN' );
	return array( '@type' => 'OfferCatalog', 'name' => 'Treningi personalne', 'itemListElement' => $offers );
}

/* Local SEO 2026-12-11: hero image on the home page gets a descriptive alt. */
add_filter( 'render_block_core/cover', function ( $html ) {
	if ( ! is_front_page() || false === strpos( $html, 'kbm-hero' ) ) {
		return $html;
	}
	return preg_replace( '/(<img class="wp-block-cover__image-background[^"]*") alt=""/', '$1 alt="' . esc_attr( 'Strefa treningowa studia treningu personalnego KB Motion na Krzykach we Wrocławiu' ) . '"', $html, 1 );
} );

/* Local SEO 2026-12-11: one-time update of titles/descriptions also on pages whose SEO box was edited by hand. */
add_action( 'init', function () {
	if ( '1' === get_option( 'kbm_seo_local_rev' ) || ! function_exists( 'kbm_find_post' ) ) {
		return;
	}
	$set = array(
		'strona-glowna'      => array( 'Studio treningu personalnego Wrocław Krzyki | KB Motion', 'Kameralne studio treningu personalnego na Nyskiej 61A (Krzyki, przy Gaju i Tarnogaju). Trener personalny od 150 zł, pierwszy trening 99 zł. Otwarte 6–23.' ),
		'trening-dla-kobiet' => array( 'Trener personalny dla kobiet Wrocław Krzyki | KB Motion', '' ),
	);
	foreach ( $set as $slug => $v ) {
		$id = kbm_find_post( $slug, 'page' );
		if ( ! $id ) {
			continue;
		}
		update_post_meta( $id, '_kbm_title', $v[0] );
		if ( $v[1] ) {
			update_post_meta( $id, '_kbm_desc', $v[1] );
		}
	}
	update_option( 'kbm_seo_local_rev', '1', false );
}, 20 );
