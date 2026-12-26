<?php
defined( 'ABSPATH' ) || exit;

/**
 * Agent readiness (isitagentready.com checks), all generated from live site data:
 *
 * - robots.txt Content-Signal (search=yes, ai-input=yes, ai-train=no) + Agentmap
 * - a real, read-only MCP server (Streamable HTTP, JSON responses) at /mcp
 * - MCP Server Card at /.well-known/mcp/server-card.json and /mcp/server-card
 * - RFC 9727 API catalog at /.well-known/api-catalog (+ OpenAPI 3.1 at /openapi.json)
 * - Agent Skills discovery index (RFC v0.2.0) at /.well-known/agent-skills/index.json
 * - ARD / AI Catalog at /.well-known/ai-catalog.json
 * - Search for Agents at /.well-known/search?q=
 * - /llms.txt
 * - Markdown for Agents: any page requested with Accept: text/markdown is returned as markdown
 * - WebMCP tools in the browser (assets/kbm-webmcp.js) and declarative form attributes (inc/forms.php)
 *
 * Nothing here can change data: every tool only reads public information. Purchases, bookings and
 * forms always stay with the visitor in the browser.
 */

define( 'KBM_CONTENT_SIGNAL', 'search=yes, ai-input=yes, ai-train=no' );
define( 'KBM_MCP_VERSIONS', array( '2025-11-25', '2025-06-18', '2025-03-26', '2024-11-05' ) );
define( 'KBM_SEARCH_DOC', 'https://developers.cloudflare.com/ai-search/how-to/search-for-agents/' );

/* =========================================================
 * Data layer (shared by MCP, WebMCP, search, llms.txt)
 * ======================================================= */

/** HTML -> one line of plain text, keeping word boundaries between tags. */
function kbm_ag_plain( $html ) {
	$t = wp_strip_all_tags( str_replace( '<', ' <', strip_shortcodes( (string) $html ) ) );
	return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) ) );
}

function kbm_ag_abs( $path ) {
	return home_url( $path );
}

function kbm_ag_host() {
	return (string) wp_parse_url( home_url(), PHP_URL_HOST );
}

function kbm_ag_gym_info() {
	$phones = array();
	foreach ( kbm_phones() as $p ) {
		$phones[] = array( 'name' => 'Piotr' === $p['who'] ? 'Piotr Brzóstowicz (trener)' : 'Tomasz Kluzek (trener)', 'phone' => $p['num'] );
	}
	return array(
		'name'           => 'KB Motion',
		'type'           => 'Siłownia i studio treningu personalnego',
		'description'    => 'Kameralne studio treningu personalnego we Wrocławiu: 250 m², strefa siłowa i sala fitness, treningi personalne, mini grupy 3–4 osoby, zajęcia grupowe i bufet.',
		'address'        => array(
			'street'      => kbm_opt( 'street' ),
			'postal_code' => kbm_opt( 'postcode' ),
			'city'        => kbm_opt( 'city' ),
			'country'     => 'PL',
			'lat'         => (float) kbm_opt( 'lat' ),
			'lng'         => (float) kbm_opt( 'lng' ),
		),
		'opening_hours'  => kbm_opt( 'hours' ),
		'email'          => kbm_opt( 'email' ),
		'phones'         => $phones,
		'website'        => home_url( '/' ),
		'instagram'      => kbm_opt( 'instagram' ),
		'entry'          => 'Nie ma recepcji. Instrukcja wejścia: ' . kbm_url( 'instrukcja' ),
		'app'            => array( 'url' => kbm_app_url(), 'memberships' => kbm_app_url( 'app/karnety' ), 'personal_training' => kbm_app_url( 'app/treningi' ), 'schedule' => kbm_schedule_url() ),
		'first_visit'    => array(
			'free_entry'          => 'Pierwsze jednorazowe wejście na siłownię albo zajęcia grupowe jest darmowe. Odbiera się je online w aplikacji klubowej KB Motion (kbmotionapp.pl).',
			'free_entry_url'      => kbm_free_entry_url(),
			'free_consultation'   => 'Konsultacja stacjonarna z trenerem w studiu jest bezpłatna.',
			'consultation_with_training' => 'Konsultacja z pierwszym treningiem wdrożeniowym w studiu kosztuje 99 zł.',
			'consultation_url'    => kbm_url( 'trening-probny' ),
		),
		'pages'          => kbm_ag_pages(),
		'legal_entity'   => array( 'name' => kbm_opt( 'company' ), 'nip' => kbm_opt( 'nip' ), 'address' => kbm_opt( 'company_address' ) ),
	);
}

/** Key public pages: slug => array( label, url ). */
function kbm_ag_pages() {
	$out = array( 'home' => array( 'label' => 'Strona główna', 'url' => home_url( '/' ) ) );
	$map = array(
		'karnety'             => 'Karnety i cennik',
		'treningi-personalne' => 'Treningi personalne i rezerwacja trenera',
		'trening-probny'      => 'Bezpłatna konsultacja',
		'trenerzy'            => 'Trenerzy',
		'grafik-zajec'        => 'Grafik zajęć grupowych',
		'bufet'               => 'Bufet',
		'kontakt'             => 'Kontakt i dojazd',
		'instrukcja'          => 'Instrukcja wejścia do studia',
	);
	foreach ( $map as $slug => $label ) {
		$out[ $slug ] = array( 'label' => $label, 'url' => kbm_url( $slug ) );
	}
	if ( function_exists( 'wc_get_cart_url' ) ) {
		$out['koszyk'] = array( 'label' => 'Koszyk', 'url' => wc_get_cart_url() );
	}
	return $out;
}

function kbm_ag_offer_categories() {
	return array( 'karnety' => 'Karnety', 'treningi-personalne' => 'Treningi personalne', 'bufet' => 'Bufet' );
}

function kbm_ag_offers( $category = '' ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$cats = kbm_ag_offer_categories();
	if ( $category && isset( $cats[ $category ] ) ) {
		$cats = array( $category => $cats[ $category ] );
	}
	$out = array();
	foreach ( $cats as $slug => $label ) {
		foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 80, 'category' => array( $slug ), 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) {
			if ( 'hidden' === $p->get_catalog_visibility() ) {
				continue;
			}
			$row = array(
				'id'          => $p->get_id(),
				'name'        => $p->get_name(),
				'category'    => $label,
				'url'         => get_permalink( $p->get_id() ),
				'description' => kbm_ag_plain( $p->get_short_description() ?: $p->get_description() ),
				'currency'    => 'PLN',
			);
			if ( $p->is_type( 'variable' ) ) {
				$row['variants'] = array();
				foreach ( $p->get_available_variations( 'objects' ) as $v ) {
					$row['variants'][] = array(
						'option' => implode( ', ', array_filter( array_map( 'strval', $v->get_variation_attributes() ) ) ),
						'price'  => (float) $v->get_price(),
						'unit'   => (string) $v->get_meta( '_kbm_unit' ),
					);
				}
				$row['how_to_buy'] = function_exists( 'kbm_is_app_product' ) && kbm_is_app_product( $p->get_id() ) ? 'Kup w aplikacji klubowej: ' . kbm_product_buy_url( $p->get_id() ) : 'Wybierz wariant na stronie produktu i dodaj do koszyka.';
			} else {
				$row['price'] = (float) $p->get_price();
				if ( $p->is_on_sale() && $p->get_regular_price() ) {
					$row['regular_price'] = (float) $p->get_regular_price();
				}
				$row['unit'] = (string) $p->get_meta( '_kbm_unit' );
				if ( function_exists( 'kbm_is_app_product' ) && kbm_is_app_product( $p->get_id() ) ) {
					$row['buy_url'] = kbm_product_buy_url( $p->get_id() ); // bought in the club app kbmotionapp.pl (Tomasz 19.12.2026).
				} elseif ( $p->is_purchasable() && $p->is_in_stock() && function_exists( 'wc_get_cart_url' ) ) {
					$row['add_to_cart_url'] = add_query_arg( 'add-to-cart', $p->get_id(), wc_get_cart_url() );
				}
				if ( $p->managing_stock() ) {
					$row['in_stock'] = (int) $p->get_stock_quantity();
				}
			}
			$out[] = $row;
		}
	}
	return $out;
}

function kbm_ag_trainers() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'kbm_trainer', 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $t ) {
		$price = function_exists( 'kbm_trainer_price' ) ? kbm_trainer_price( $t->post_title ) : 0;
		$out[] = array_filter( array(
			'name'            => $t->post_title,
			'role'            => (string) get_post_meta( $t->ID, '_kbm_role', true ),
			'specialisations' => (string) get_post_meta( $t->ID, '_kbm_tags', true ),
			'bio'             => kbm_ag_plain( $t->post_excerpt ),
			'price_per_training_pln' => $price ?: null,
			'url'             => get_permalink( $t ),
		) );
	}
	return $out;
}

function kbm_ag_schedule() {
	$items = kbm_get_schedule();
	$app   = kbm_schedule_url();
	if ( ! $items ) {
		return array( 'classes' => array(), 'note' => 'Aktualny grafik zajęć grupowych z wolnymi miejscami jest w aplikacji klubowej KB Motion. Nie podawaj godzin zajęć z pamięci.', 'booking_url' => $app );
	}
	$days = kbm_days();
	$out  = array();
	foreach ( $items as $s ) {
		$out[] = array_filter( array( 'day' => $days[ $s['day'] ] ?? '', 'start' => $s['start'], 'end' => $s['end'], 'name' => $s['name'], 'trainer' => $s['trainer'], 'level' => $s['level'], 'starts_from' => kbm_class_from_label( $s ) ? kbm_class_from( $s ) : '' ) );
	}
	return array( 'classes' => $out, 'booking_url' => $app );
}

function kbm_ag_words( $text ) {
	$text = mb_strtolower( (string) $text );
	$w    = preg_split( '/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
	return array_values( array_filter( $w, function ( $x ) {
		return mb_strlen( $x ) > 2;
	} ) );
}

/** FAQ entries, ranked by keyword overlap (prefix match, so Polish inflection mostly works). */
function kbm_ag_faq( $query = '', $limit = 50 ) {
	$all = array();
	foreach ( kbm_faq_data() as $set ) {
		foreach ( $set as $qa ) {
			$all[] = array( 'question' => $qa[0], 'answer' => $qa[1] );
		}
	}
	$words = kbm_ag_words( $query );
	if ( ! $words ) {
		return array_slice( $all, 0, $limit );
	}
	$scored = array();
	foreach ( $all as $qa ) {
		$hay   = kbm_ag_words( $qa['question'] . ' ' . $qa['answer'] );
		$score = 0;
		foreach ( $words as $w ) {
			$stem = mb_substr( $w, 0, max( 3, (int) ceil( mb_strlen( $w ) * 0.7 ) ) );
			foreach ( $hay as $h ) {
				if ( 0 === strpos( $h, $stem ) ) {
					$score++;
					break;
				}
			}
		}
		if ( $score ) {
			$scored[] = array( $score, $qa );
		}
	}
	usort( $scored, function ( $a, $b ) {
		return $b[0] <=> $a[0];
	} );
	return array_slice( array_column( $scored, 1 ), 0, $limit );
}

function kbm_ag_excluded_ids() {
	$ids = array();
	if ( function_exists( 'wc_get_page_id' ) ) {
		$ids = array( wc_get_page_id( 'cart' ), wc_get_page_id( 'checkout' ), wc_get_page_id( 'myaccount' ), wc_get_page_id( 'shop' ) );
	}
	if ( function_exists( 'kbms_page_id' ) ) {
		$ids[] = kbms_page_id();
	}
	return array_values( array_filter( array_map( 'intval', $ids ) ) );
}

/** Site search: pages, products, trainers, blog posts + FAQ answers. */
function kbm_ag_search( $query, $limit = 8 ) {
	$query = trim( wp_strip_all_tags( (string) $query ) );
	$limit = max( 1, min( 20, (int) $limit ) );
	$items = array();
	if ( '' === $query ) {
		return $items;
	}
	$q = new WP_Query( array(
		's'                   => $query,
		'post_type'           => array( 'page', 'product', 'kbm_trainer', 'post' ),
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'post__not_in'        => kbm_ag_excluded_ids(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	// Polish inflection: retry word by word with shortened stems when the phrase finds nothing.
	if ( ! $q->posts ) {
		$ids = array();
		foreach ( array_slice( kbm_ag_words( $query ), 0, 4 ) as $w ) {
			$stem = mb_substr( $w, 0, max( 4, (int) ceil( mb_strlen( $w ) * 0.7 ) ) );
			$r    = new WP_Query( array( 's' => $stem, 'post_type' => array( 'page', 'product', 'kbm_trainer', 'post' ), 'post_status' => 'publish', 'posts_per_page' => $limit, 'post__not_in' => kbm_ag_excluded_ids(), 'fields' => 'ids', 'no_found_rows' => true ) );
			$ids  = array_merge( $ids, $r->posts );
		}
		$ids = array_slice( array_unique( $ids ), 0, $limit );
		$q   = $ids ? new WP_Query( array( 'post__in' => $ids, 'post_type' => 'any', 'orderby' => 'post__in', 'posts_per_page' => $limit, 'no_found_rows' => true ) ) : $q;
	}
	foreach ( $q->posts as $p ) {
		$text = $p->post_excerpt ?: $p->post_content;
		$text = kbm_ag_plain( excerpt_remove_blocks( $text ) );
		$item = array(
			'title'   => get_the_title( $p ),
			'url'     => get_permalink( $p ),
			'type'    => array( 'page' => 'strona', 'product' => 'produkt', 'kbm_trainer' => 'trener', 'post' => 'artykuł' )[ $p->post_type ] ?? $p->post_type,
			'snippet' => mb_substr( $text, 0, 320 ) . ( mb_strlen( $text ) > 320 ? '…' : '' ),
		);
		if ( 'product' === $p->post_type && function_exists( 'wc_get_product' ) && ( $prod = wc_get_product( $p->ID ) ) ) {
			$item['price'] = wp_strip_all_tags( html_entity_decode( $prod->get_price_html() ) );
		}
		$items[] = $item;
	}
	foreach ( kbm_ag_faq( $query, 3 ) as $qa ) {
		$items[] = array( 'title' => 'FAQ: ' . $qa['question'], 'url' => kbm_url( 'karnety' ) . '#faq', 'type' => 'faq', 'snippet' => $qa['answer'] );
	}
	return $items;
}

/* =========================================================
 * MCP tools (also mirrored in the browser with WebMCP)
 * ======================================================= */

function kbm_mcp_tools() {
	$ro = array( 'readOnlyHint' => true, 'destructiveHint' => false, 'idempotentHint' => true, 'openWorldHint' => false );
	return array(
		array(
			'name'        => 'get_gym_info',
			'title'       => 'KB Motion: informacje o studiu',
			'description' => 'Get KB Motion gym facts: address in Wrocław, opening hours, phone numbers, e-mail, how entry works (no reception), the free first visit and free consultation, and links to key pages. Content is in Polish.',
			'inputSchema' => array( 'type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false ),
			'annotations' => $ro,
		),
		array(
			'name'        => 'list_offers',
			'title'       => 'KB Motion: cennik',
			'description' => 'List current KB Motion offers with live prices in PLN from the shop: memberships (karnety), personal training (treningi-personalne, incl. per-trainer prices and packages) and the snack bar (bufet). Each item has a product URL; simple products also have an add_to_cart_url that the user can open to buy.',
			'inputSchema' => array(
				'type'                 => 'object',
				'properties'           => array(
					'category' => array( 'type' => 'string', 'enum' => array( 'all', 'karnety', 'treningi-personalne', 'bufet' ), 'default' => 'all', 'description' => 'Offer category. karnety = gym memberships, treningi-personalne = personal training, bufet = drinks and supplements.' ),
				),
				'additionalProperties' => false,
			),
			'annotations' => $ro,
		),
		array(
			'name'        => 'list_trainers',
			'title'       => 'KB Motion: trenerzy',
			'description' => 'List KB Motion personal trainers with role, specialisations, short bio, price per training in PLN and profile URL.',
			'inputSchema' => array( 'type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false ),
			'annotations' => $ro,
		),
		array(
			'name'        => 'get_class_schedule',
			'title'       => 'KB Motion: grafik zajęć',
			'description' => 'Get the group class schedule and the booking link (bookings are made in the KB Motion club app at kbmotionapp.pl).',
			'inputSchema' => array( 'type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false ),
			'annotations' => $ro,
		),
		array(
			'name'        => 'get_faq',
			'title'       => 'KB Motion: FAQ',
			'description' => 'Get answers from the KB Motion FAQ (memberships, personal training, cancellations, payments, injuries, entry). Pass a query to get the most relevant answers, or omit it for the full FAQ.',
			'inputSchema' => array(
				'type'                 => 'object',
				'properties'           => array(
					'query' => array( 'type' => 'string', 'maxLength' => 200, 'description' => 'Question or keywords, ideally in Polish, e.g. "odwołanie treningu".' ),
				),
				'additionalProperties' => false,
			),
			'annotations' => $ro,
		),
		array(
			'name'        => 'search_site',
			'title'       => 'KB Motion: wyszukiwarka',
			'description' => 'Search kbmotion.pl pages, products, trainer profiles, articles and FAQ. Returns titles, URLs and snippets.',
			'inputSchema' => array(
				'type'                 => 'object',
				'properties'           => array(
					'query' => array( 'type' => 'string', 'minLength' => 2, 'maxLength' => 200, 'description' => 'Keywords or a natural-language question, ideally in Polish.' ),
					'limit' => array( 'type' => 'integer', 'minimum' => 1, 'maximum' => 20, 'default' => 8 ),
				),
				'required'             => array( 'query' ),
				'additionalProperties' => false,
			),
			'annotations' => $ro,
		),
	);
}

/** Runs a tool. Returns array( data, markdown ) or WP_Error. */
function kbm_mcp_call( $name, $args ) {
	$args = is_array( $args ) ? $args : array();
	switch ( $name ) {
		case 'get_gym_info':
			$d = kbm_ag_gym_info();
			return array( $d, kbm_ag_md_gym( $d ) );
		case 'list_offers':
			$cat = (string) ( $args['category'] ?? 'all' );
			if ( 'all' !== $cat && ! isset( kbm_ag_offer_categories()[ $cat ] ) ) {
				return new WP_Error( 'invalid_params', 'Unknown category. Use all, karnety, treningi-personalne or bufet.' );
			}
			$d = array( 'offers' => kbm_ag_offers( 'all' === $cat ? '' : $cat ), 'note' => 'Ceny brutto w PLN, pobrane na żywo ze sklepu. Do treningów personalnych potrzebny jest aktywny karnet.' );
			return array( $d, kbm_ag_md_offers( $d['offers'] ) . "\n\n" . $d['note'] );
		case 'list_trainers':
			$d = array( 'trainers' => kbm_ag_trainers() );
			$md = '';
			foreach ( $d['trainers'] as $t ) {
				$md .= '- **' . $t['name'] . '**' . ( ! empty( $t['role'] ) ? ', ' . $t['role'] : '' ) . ( ! empty( $t['price_per_training_pln'] ) ? ' – ' . $t['price_per_training_pln'] . ' zł / trening' : '' ) . ( ! empty( $t['specialisations'] ) ? ' (' . $t['specialisations'] . ')' : '' ) . ( ! empty( $t['bio'] ) ? ': ' . $t['bio'] : '' ) . ' ' . $t['url'] . "\n";
			}
			return array( $d, $md ?: 'Brak trenerów.' );
		case 'get_class_schedule':
			$d  = kbm_ag_schedule();
			$md = '';
			foreach ( $d['classes'] as $c ) {
				$md .= '- ' . implode( ' ', array_filter( array( $c['day'] ?? '', ( $c['start'] ?? '' ) . '–' . ( $c['end'] ?? '' ), $c['name'] ?? '', ! empty( $c['trainer'] ) ? '(' . $c['trainer'] . ')' : '', ! empty( $c['starts_from'] ) ? 'od ' . $c['starts_from'] : '' ) ) ) . "\n";
			}
			return array( $d, ( $md ?: ( $d['note'] ?? '' ) ) . "\nZapisy: " . $d['booking_url'] );
		case 'get_faq':
			$d  = array( 'faq' => kbm_ag_faq( (string) ( $args['query'] ?? '' ), empty( $args['query'] ) ? 100 : 5 ) );
			$md = '';
			foreach ( $d['faq'] as $qa ) {
				$md .= '**' . $qa['question'] . "**\n" . $qa['answer'] . "\n\n";
			}
			return array( $d, trim( $md ) ?: 'Brak pasujących pytań. Skontaktuj się z klubem: ' . kbm_opt( 'email' ) );
		case 'search_site':
			$query = trim( (string) ( $args['query'] ?? '' ) );
			if ( mb_strlen( $query ) < 2 ) {
				return new WP_Error( 'invalid_params', 'query is required (at least 2 characters).' );
			}
			$d = array( 'query' => $query, 'results' => kbm_ag_search( $query, (int) ( $args['limit'] ?? 8 ) ) );
			return array( $d, kbm_ag_md_results( $d['results'] ) );
	}
	return new WP_Error( 'unknown_tool', 'Unknown tool: ' . $name );
}

function kbm_ag_md_gym( $d ) {
	$md  = "**" . $d['name'] . "** – " . $d['description'] . "\n\n";
	$md .= '- Adres: ' . $d['address']['street'] . ', ' . $d['address']['postal_code'] . ' ' . $d['address']['city'] . "\n";
	$md .= '- Godziny otwarcia: ' . $d['opening_hours'] . "\n";
	foreach ( $d['phones'] as $p ) {
		$md .= '- Telefon: ' . $p['phone'] . ' – ' . $p['name'] . "\n";
	}
	$md .= '- E-mail: ' . $d['email'] . "\n";
	$md .= '- Wejście: ' . $d['entry'] . "\n";
	$md .= '- Aplikacja klubowa (zakupy i zapisy): ' . $d['app']['url'] . ' – karnety ' . $d['app']['memberships'] . ', treningi ' . $d['app']['personal_training'] . ', grafik ' . $d['app']['schedule'] . "\n";
	$md .= '- ' . $d['first_visit']['free_entry'] . ' ' . $d['first_visit']['free_entry_url'] . "\n";
	$md .= '- ' . $d['first_visit']['free_consultation'] . ' ' . $d['first_visit']['consultation_with_training'] . ' ' . $d['first_visit']['consultation_url'] . "\n\n";
	foreach ( $d['pages'] as $p ) {
		$md .= '- [' . $p['label'] . '](' . $p['url'] . ")\n";
	}
	return $md;
}

function kbm_ag_md_offers( $offers ) {
	$md  = '';
	$cat = '';
	foreach ( $offers as $o ) {
		if ( $o['category'] !== $cat ) {
			$cat = $o['category'];
			$md .= "\n## " . $cat . "\n\n";
		}
		if ( isset( $o['variants'] ) ) {
			$vs = array();
			foreach ( $o['variants'] as $v ) {
				$vs[] = trim( $v['option'] . ': ' . wc_format_localized_price( $v['price'] ) . ' zł ' . $v['unit'] );
			}
			$md .= '- [' . $o['name'] . '](' . $o['url'] . '): ' . implode( '; ', $vs );
		} else {
			$md .= '- [' . $o['name'] . '](' . $o['url'] . '): ' . wc_format_localized_price( $o['price'] ) . ' zł' . ( $o['unit'] ? ' ' . $o['unit'] : '' ) . ( isset( $o['regular_price'] ) ? ' (cena regularna ' . wc_format_localized_price( $o['regular_price'] ) . ' zł)' : '' );
		}
		$md .= ( $o['description'] ? ' – ' . mb_substr( $o['description'], 0, 240 ) : '' ) . "\n";
	}
	return trim( $md ) ?: 'Brak produktów.';
}

function kbm_ag_md_results( $results ) {
	if ( ! $results ) {
		return 'Brak wyników. Spróbuj innych słów albo zobacz ' . home_url( '/llms.txt' );
	}
	$md = '';
	foreach ( $results as $i => $r ) {
		$md .= ( $i + 1 ) . '. [' . $r['title'] . '](' . $r['url'] . ') (' . $r['type'] . ( isset( $r['price'] ) ? ', ' . $r['price'] : '' ) . ")\n   " . $r['snippet'] . "\n";
	}
	return $md;
}

/* =========================================================
 * Documents
 * ======================================================= */

function kbm_ag_server_card() {
	$mcp  = home_url( '/mcp' );
	$icon = get_site_icon_url( 512 );
	$card = array(
		'$schema'     => 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json',
		'name'        => 'pl.kbmotion/kbmotion',
		'version'     => KBM_VERSION,
		'title'       => 'KB Motion – siłownia i treningi personalne, Wrocław',
		'description' => 'Read-only info about KB Motion gym in Wrocław: prices, trainers, schedule, FAQ, search.',
		'websiteUrl'  => home_url( '/' ),
		'remotes'     => array(
			array( 'type' => 'streamable-http', 'url' => $mcp, 'supportedProtocolVersions' => KBM_MCP_VERSIONS ),
		),
		// SEP-1649 fields, still read by some scanners and clients.
		'serverInfo'   => array( 'name' => 'kbmotion', 'title' => 'KB Motion', 'version' => KBM_VERSION ),
		'url'          => $mcp,
		'transport'    => array( 'type' => 'streamable-http', 'url' => $mcp ),
		'capabilities' => array( 'tools' => array( 'listChanged' => false ) ),
		'authentication' => array( 'required' => false, 'schemes' => array() ),
		'instructions' => kbm_mcp_instructions(),
		'tools'        => array_map( function ( $t ) {
			return array( 'name' => $t['name'], 'description' => $t['description'] );
		}, kbm_mcp_tools() ),
	);
	if ( $icon ) {
		$card['icons'] = array( array( 'src' => $icon, 'sizes' => array( '512x512' ) ) );
	}
	return $card;
}

function kbm_mcp_instructions() {
	return 'KB Motion to siłownia i studio treningu personalnego we Wrocławiu (ul. Nyska 61A, codziennie 06:00–23:00). Narzędzia zwracają aktualne dane ze strony kbmotion.pl (ceny w PLN). Podawaj ceny dokładnie tak, jak zwracają narzędzia, i nie wymyślaj informacji. Zakupy, rezerwacje i formularze wykonuje użytkownik na stronie: podawaj mu linki. Pierwsze wejście jest darmowe, konsultacja stacjonarna jest bezpłatna.';
}

function kbm_ag_skill_md() {
	$home = home_url( '/' );
	$tel  = array();
	foreach ( kbm_phones() as $p ) {
		$tel[] = $p['num'] . ' (' . $p['who'] . ')';
	}
	return "---\nname: kbmotion-gym\ndescription: Answer questions about KB Motion, a gym and personal training studio in Wrocław, Poland (kbmotion.pl): prices, memberships, personal trainers, class schedule, first free visit, how to enter, contact. Use it when a user asks about KB Motion or a gym or personal trainer at ul. Nyska 61A in Wrocław.\n---\n\n"
		. "# KB Motion (kbmotion.pl)\n\n"
		. "KB Motion is a boutique gym and personal training studio in Wrocław, Poland: " . kbm_opt( 'street' ) . ', ' . kbm_opt( 'postcode' ) . ' ' . kbm_opt( 'city' ) . ". Open every day 06:00–23:00. 250 m², strength zone and fitness room, personal training, small groups (3–4 people), group classes and a snack bar. The site and all data are in Polish.\n\n"
		. "## Get live data\n\n"
		. "Prefer the MCP server; it is public, read-only and needs no authentication.\n\n"
		. "- MCP (Streamable HTTP, JSON responses): `POST " . home_url( '/mcp' ) . "`. Tools: `get_gym_info`, `list_offers` (live prices in PLN), `list_trainers`, `get_class_schedule`, `get_faq`, `search_site`. Server card: " . home_url( '/.well-known/mcp/server-card.json' ) . "\n"
		. "- Search: `GET " . home_url( '/.well-known/search?q={query}' ) . "` returns Markdown.\n"
		. "- Any page as Markdown: request it with the header `Accept: text/markdown`.\n"
		. "- Overview: " . home_url( '/llms.txt' ) . "; API catalog: " . home_url( '/.well-known/api-catalog' ) . "\n"
		. "- Products and cart (WooCommerce Store API, public): " . home_url( '/wp-json/wc/store/v1/products' ) . "\n\n"
		. "Example:\n\n```bash\ncurl -s " . home_url( '/mcp' ) . " -H 'Content-Type: application/json' -H 'Accept: application/json, text/event-stream' \\\n  -d '{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"tools/call\",\"params\":{\"name\":\"list_offers\",\"arguments\":{\"category\":\"karnety\"}}}'\n```\n\n"
		. "## Rules\n\n"
		. "- Quote prices exactly as the tools return them; never estimate or invent prices, hours or services. If something is unknown (e.g. parking, a trainer's free slots), say so and give the contact details.\n"
		. "- Opening hours are 06:00–23:00 every day. Never claim round-the-clock access.\n"
		. "- There is no reception. Entry instructions: " . kbm_url( 'instrukcja' ) . "\n"
		. "- The first single visit (gym or group class) is free and is claimed online in the KB Motion club app: " . kbm_free_entry_url() . ". An in-studio consultation with a trainer is free; consultation plus a first training session costs 99 PLN: " . kbm_url( 'trening-probny' ) . "\n"
		. "- Personal training requires an active membership (cheapest: \"Siłownia z trenerem\").\n"
		. "- Memberships, single entries and personal training are bought by the user in the club app: memberships " . kbm_app_url( 'app/karnety' ) . ", personal training " . kbm_app_url( 'app/treningi' ) . ", class booking " . kbm_schedule_url() . ". Never send users to eFitness. Info pages: memberships " . kbm_url( 'karnety' ) . ", personal training " . kbm_url( 'treningi-personalne' ) . ", trainers " . kbm_url( 'trenerzy' ) . ", schedule " . kbm_url( 'grafik-zajec' ) . ", contact " . kbm_url( 'kontakt' ) . "\n"
		. "- No medical advice. For injuries suggest a consultation with a trainer.\n\n"
		. "## Contact\n\n"
		. "E-mail " . kbm_opt( 'email' ) . ( $tel ? ', phone ' . implode( ', ', $tel ) : '' ) . ". Website " . $home . "\n";
}

function kbm_ag_skills_index() {
	$md = kbm_ag_skill_md();
	return array(
		'$schema' => 'https://schemas.agentskills.io/discovery/0.2.0/schema.json',
		'skills'  => array(
			array(
				'name'        => 'kbmotion-gym',
				'type'        => 'skill-md',
				'description' => 'Answer questions about KB Motion gym and personal training studio in Wrocław (prices, trainers, schedule, free first visit, entry, contact) using live data from kbmotion.pl.',
				'url'         => home_url( '/.well-known/agent-skills/kbmotion-gym/SKILL.md' ),
				'digest'      => 'sha256:' . hash( 'sha256', $md ),
			),
		),
	);
}

function kbm_ag_api_catalog() {
	$skill = array( 'href' => home_url( '/.well-known/agent-skills/kbmotion-gym/SKILL.md' ), 'type' => 'text/markdown' );
	$llms  = array( 'href' => home_url( '/llms.txt' ), 'type' => 'text/markdown' );
	$stat  = array( 'href' => rest_url( 'kbm/v1/health' ), 'type' => 'application/health+json' );
	return array(
		'linkset' => array(
			array(
				'anchor'       => home_url( '/mcp' ),
				'service-desc' => array( array( 'href' => home_url( '/.well-known/mcp/server-card.json' ), 'type' => 'application/json' ), array( 'href' => home_url( '/openapi.json' ), 'type' => 'application/vnd.oai.openapi+json;version=3.1' ) ),
				'service-doc'  => array( $skill, $llms ),
				'status'       => array( $stat ),
			),
			array(
				'anchor'       => home_url( '/.well-known/search' ),
				'service-desc' => array( array( 'href' => home_url( '/openapi.json' ), 'type' => 'application/vnd.oai.openapi+json;version=3.1' ) ),
				'service-doc'  => array( array( 'href' => KBM_SEARCH_DOC, 'type' => 'text/html' ), $skill ),
				'status'       => array( $stat ),
			),
			array(
				'anchor'       => rest_url( 'wc/store/v1/' ),
				'service-desc' => array( array( 'href' => rest_url( 'wc/store/v1/' ), 'type' => 'application/json' ) ),
				'service-doc'  => array( array( 'href' => 'https://developer.woocommerce.com/docs/apis/store-api/', 'type' => 'text/html' ) ),
				'status'       => array( $stat ),
			),
		),
	);
}

function kbm_ag_openapi() {
	$err = array( 'description' => 'Error' );
	return array(
		'openapi' => '3.1.0',
		'info'    => array(
			'title'       => 'KB Motion agent API',
			'version'     => KBM_VERSION,
			'description' => 'Public, read-only endpoints for AI agents on kbmotion.pl (KB Motion gym, Wrocław). No authentication.',
			'contact'     => array( 'name' => 'KB Motion', 'email' => kbm_opt( 'email' ), 'url' => home_url( '/' ) ),
		),
		'servers' => array( array( 'url' => untrailingslashit( home_url() ) ) ),
		'paths'   => array(
			'/mcp'                           => array(
				'post' => array(
					'operationId' => 'mcp',
					'summary'     => 'Model Context Protocol endpoint (Streamable HTTP, JSON-RPC 2.0, JSON responses).',
					'description' => 'Methods: initialize, ping, tools/list, tools/call. Tools: ' . implode( ', ', wp_list_pluck( kbm_mcp_tools(), 'name' ) ) . '.',
					'requestBody' => array( 'required' => true, 'content' => array( 'application/json' => array( 'schema' => array( 'type' => 'object', 'required' => array( 'jsonrpc', 'method' ), 'properties' => array( 'jsonrpc' => array( 'const' => '2.0' ), 'id' => array( 'type' => array( 'string', 'integer' ) ), 'method' => array( 'type' => 'string' ), 'params' => array( 'type' => 'object' ) ) ) ) ) ),
					'responses'   => array( '200' => array( 'description' => 'JSON-RPC response', 'content' => array( 'application/json' => array( 'schema' => array( 'type' => 'object' ) ) ) ), '202' => array( 'description' => 'Notification accepted' ), '429' => $err ),
				),
			),
			'/.well-known/search'            => array(
				'get' => array(
					'operationId' => 'search',
					'summary'     => 'Search pages, products, trainers and FAQ. Returns Markdown.',
					'parameters'  => array( array( 'name' => 'q', 'in' => 'query', 'required' => true, 'schema' => array( 'type' => 'string', 'minLength' => 2 ) ), array( 'name' => 'limit', 'in' => 'query', 'schema' => array( 'type' => 'integer', 'minimum' => 1, 'maximum' => 20, 'default' => 8 ) ) ),
					'responses'   => array( '200' => array( 'description' => 'Results', 'content' => array( 'text/markdown' => array( 'schema' => array( 'type' => 'string' ) ) ) ), '400' => $err ),
				),
			),
			'/wp-json/kbm/v1/health'         => array(
				'get' => array(
					'operationId' => 'health',
					'summary'     => 'Health check.',
					'responses'   => array( '200' => array( 'description' => 'OK', 'content' => array( 'application/health+json' => array( 'schema' => array( 'type' => 'object', 'properties' => array( 'status' => array( 'type' => 'string' ) ) ) ) ) ) ),
				),
			),
			'/.well-known/mcp/server-card.json' => array(
				'get' => array( 'operationId' => 'serverCard', 'summary' => 'MCP Server Card.', 'responses' => array( '200' => array( 'description' => 'Server card', 'content' => array( 'application/json' => array( 'schema' => array( 'type' => 'object' ) ) ) ) ) ),
			),
		),
	);
}

function kbm_ag_ai_catalog() {
	return array(
		'specVersion' => '0.9',
		'host'        => array(
			'displayName'      => 'KB Motion',
			'identifier'       => kbm_ag_host(),
			'documentationUrl' => home_url( '/llms.txt' ),
			'logoUrl'          => get_site_icon_url( 512 ) ?: home_url( '/favicon.ico' ),
		),
		'entries'     => array(
			array(
				'identifier'            => 'urn:air:' . kbm_ag_host() . ':server:kbmotion',
				'displayName'           => 'KB Motion MCP server',
				'type'                  => 'application/mcp-server-card+json',
				'description'           => 'Read-only MCP server with live prices, trainers, class schedule, FAQ and site search of KB Motion gym in Wrocław.',
				'url'                   => home_url( '/.well-known/mcp/server-card.json' ),
				'tags'                  => array( 'gym', 'personal-training', 'fitness', 'wroclaw', 'poland' ),
				'representativeQueries' => array( 'ile kosztuje karnet na siłownię KB Motion we Wrocławiu', 'trener personalny Wrocław Nyska cena treningu', 'godziny otwarcia KB Motion', 'jak wejść do siłowni KB Motion bez recepcji', 'darmowe pierwsze wejście siłownia Wrocław' ),
			),
			array(
				'identifier'            => 'urn:air:' . kbm_ag_host() . ':skill:kbmotion-gym',
				'displayName'           => 'KB Motion gym skill',
				'type'                  => 'application/agent-skills+md',
				'description'           => 'Instructions for answering questions about KB Motion with live data.',
				'url'                   => home_url( '/.well-known/agent-skills/kbmotion-gym/SKILL.md' ),
				'representativeQueries' => array( 'help me choose a gym membership at KB Motion', 'book a personal trainer in Wrocław', 'what do I need for my first visit at KB Motion' ),
			),
			array(
				'identifier'            => 'urn:air:' . kbm_ag_host() . ':api:catalog',
				'displayName'           => 'KB Motion API catalog (RFC 9727)',
				'type'                  => 'application/linkset+json',
				'url'                   => home_url( '/.well-known/api-catalog' ),
				'representativeQueries' => array( 'KB Motion API', 'kbmotion.pl products API', 'KB Motion search endpoint' ),
			),
			array(
				'identifier'            => 'urn:air:' . kbm_ag_host() . ':api:openapi',
				'displayName'           => 'KB Motion agent API (OpenAPI 3.1)',
				'type'                  => 'application/vnd.oai.openapi+json',
				'url'                   => home_url( '/openapi.json' ),
				'representativeQueries' => array( 'search kbmotion.pl', 'KB Motion health check', 'KB Motion MCP endpoint' ),
			),
			array(
				'identifier'            => 'urn:air:' . kbm_ag_host() . ':content:llms-txt',
				'displayName'           => 'KB Motion llms.txt',
				'type'                  => 'text/markdown',
				'url'                   => home_url( '/llms.txt' ),
				'representativeQueries' => array( 'what is KB Motion', 'KB Motion offer overview', 'siłownia KB Motion Wrocław opis' ),
			),
		),
	);
}

function kbm_ag_llms_txt() {
	$md  = "# KB Motion\n\n";
	$md .= '> Siłownia i kameralne studio treningu personalnego we Wrocławiu, ' . kbm_opt( 'street' ) . ', ' . kbm_opt( 'postcode' ) . ' ' . kbm_opt( 'city' ) . '. Otwarte ' . kbm_opt( 'hours' ) . ". 250 m², strefa siłowa i sala fitness, treningi personalne, mini grupy 3–4 osoby, zajęcia grupowe, bufet. Bez recepcji. Pierwsze wejście jest darmowe, konsultacja stacjonarna z trenerem jest bezpłatna.\n\n";
	$md .= "Każdą stronę można pobrać jako Markdown nagłówkiem `Accept: text/markdown`. Aktualne ceny i dane: serwer MCP " . home_url( '/mcp' ) . ' (tylko odczyt, bez logowania) i wyszukiwarka ' . home_url( '/.well-known/search?q={query}' ) . ".\n\n";
	$md .= "## Oferta\n\n";
	foreach ( kbm_ag_pages() as $slug => $p ) {
		if ( in_array( $slug, array( 'home', 'koszyk' ), true ) ) {
			continue;
		}
		$md .= '- [' . $p['label'] . '](' . $p['url'] . ")\n";
	}
	$offers = kbm_ag_offers();
	if ( $offers ) {
		$md .= "\n## Cennik (na żywo ze sklepu)\n" . kbm_ag_md_offers( $offers ) . "\n";
	}
	$md .= "\n## Kontakt\n\n- E-mail: " . kbm_opt( 'email' ) . "\n";
	foreach ( kbm_phones() as $p ) {
		$md .= '- Telefon: ' . $p['num'] . ' (' . $p['who'] . ")\n";
	}
	$md .= '- [Kontakt i dojazd](' . kbm_url( 'kontakt' ) . ")\n";
	$md .= "\n## Dla agentów AI\n\n";
	$md .= '- [MCP Server Card](' . home_url( '/.well-known/mcp/server-card.json' ) . ")\n";
	$md .= '- [Agent Skill: kbmotion-gym](' . home_url( '/.well-known/agent-skills/kbmotion-gym/SKILL.md' ) . ")\n";
	$md .= '- [API catalog (RFC 9727)](' . home_url( '/.well-known/api-catalog' ) . ")\n";
	$md .= '- [AI Catalog](' . home_url( '/.well-known/ai-catalog.json' ) . ")\n";
	$md .= '- [OpenAPI](' . home_url( '/openapi.json' ) . ")\n";
	$md .= "\n## Optional\n\n";
	$md .= '- [Regulamin](' . kbm_url( 'regulamin' ) . ")\n";
	$md .= '- [Polityka prywatności](' . kbm_url( 'polityka-prywatnosci' ) . ")\n";
	return $md;
}

/* =========================================================
 * Router for /.well-known/*, /mcp, /openapi.json, /llms.txt
 * ======================================================= */

function kbm_ag_send( $body, $type, $status = 200, $extra = array(), $cache = 3600 ) {
	if ( ! headers_sent() ) {
		status_header( $status );
		header( 'Content-Type: ' . $type );
		header( 'Access-Control-Allow-Origin: *' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Robots-Tag: noindex' );
		if ( $cache ) {
			header( 'Cache-Control: public, max-age=' . (int) $cache );
		} else {
			header( 'Cache-Control: no-store' );
		}
		foreach ( $extra as $h ) {
			header( $h );
		}
	}
	if ( 'HEAD' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
		echo is_string( $body ) ? $body : wp_json_encode( $body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
	}
	exit;
}

add_action( 'wp_loaded', function () {
	if ( is_admin() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $base && '/' !== $base && 0 === strpos( $path, $base ) ) {
		$path = '/' . substr( $path, strlen( $base ) );
	}
	$path   = '/' . ltrim( $path, '/' );
	$method = strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' );

	if ( '/mcp' === $path || '/mcp/' === $path ) {
		kbm_mcp_http( $method );
	}
	if ( ! in_array( $method, array( 'GET', 'HEAD', 'OPTIONS' ), true ) ) {
		return;
	}
	$json  = 'application/json; charset=utf-8';
	$cors  = array( 'Access-Control-Allow-Methods: GET, HEAD, OPTIONS', 'Access-Control-Allow-Headers: Accept, Content-Type' );
	$known = array( '/.well-known/api-catalog', '/.well-known/mcp/server-card.json', '/.well-known/mcp.json', '/mcp/server-card', '/.well-known/agent-skills/index.json', '/.well-known/agent-skills/kbmotion-gym/SKILL.md', '/.well-known/ai-catalog.json', '/.well-known/search', '/openapi.json', '/llms.txt' );
	if ( 'OPTIONS' === $method && in_array( $path, $known, true ) ) {
		kbm_ag_send( '', 'text/plain', 204, $cors, 86400 );
	}
	switch ( $path ) {
		case '/.well-known/api-catalog':
			kbm_ag_send( kbm_ag_api_catalog(), 'application/linkset+json; profile="https://www.rfc-editor.org/info/rfc9727"', 200, array_merge( $cors, array( 'Link: <' . home_url( '/.well-known/api-catalog' ) . '>; rel="api-catalog"' ) ) );
			break;
		case '/.well-known/mcp/server-card.json':
		case '/.well-known/mcp.json':
		case '/mcp/server-card':
			kbm_ag_send( kbm_ag_server_card(), $json, 200, $cors );
			break;
		case '/.well-known/agent-skills/index.json':
			kbm_ag_send( kbm_ag_skills_index(), $json, 200, $cors );
			break;
		case '/.well-known/agent-skills/kbmotion-gym/SKILL.md':
			kbm_ag_send( kbm_ag_skill_md(), 'text/markdown; charset=utf-8', 200, $cors );
			break;
		case '/.well-known/ai-catalog.json':
			kbm_ag_send( kbm_ag_ai_catalog(), $json, 200, $cors );
			break;
		case '/openapi.json':
			kbm_ag_send( kbm_ag_openapi(), 'application/vnd.oai.openapi+json; charset=utf-8', 200, $cors );
			break;
		case '/llms.txt':
			kbm_ag_send( kbm_ag_llms_txt(), 'text/markdown; charset=utf-8', 200, $cors, 900 );
			break;
		case '/.well-known/search':
			kbm_ag_search_http( $cors );
			break;
	}
}, 1 );

function kbm_ag_search_http( $cors ) {
	$q     = isset( $_GET['q'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : '';
	$limit = isset( $_GET['limit'] ) ? (int) $_GET['limit'] : 8;
	$hdr   = array_merge( $cors, array( 'Accept-Query: text/plain', 'Vary: Accept' ) );
	if ( mb_strlen( $q ) < 2 ) {
		kbm_ag_send( "# Search results for: \"" . $q . "\"\n\nPodaj zapytanie w parametrze `q`, np. " . home_url( '/.well-known/search?q=karnet' ) . "\n", 'text/markdown; charset=utf-8', 400, $hdr, 0 );
	}
	if ( ! kbm_ag_rate_ok( 'search', 120 ) ) {
		kbm_ag_send( "# Search results for: \"" . $q . "\"\n\nZbyt wiele zapytań. Spróbuj za chwilę.\n", 'text/markdown; charset=utf-8', 429, array_merge( $hdr, array( 'Retry-After: 60' ) ), 0 );
	}
	$res = kbm_ag_search( $q, $limit );
	$md  = "# Search results for: \"" . str_replace( '"', '\"', $q ) . "\"\n\n" . kbm_ag_md_results( $res ) . "\n\n---\nKB Motion, " . kbm_opt( 'street' ) . ', ' . kbm_opt( 'city' ) . '. Strony w Markdown: nagłówek `Accept: text/markdown`. Dane na żywo: ' . home_url( '/mcp' ) . "\n";
	kbm_ag_send( $md, 'text/markdown; charset=utf-8', 200, $hdr, 600 );
}

/** Simple per-visitor rate limit: $max requests per hour per bucket. */
function kbm_ag_rate_ok( $bucket, $max ) {
	$key = 'kbm_ag_' . $bucket . '_' . md5( kbm_client_ip() );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= $max ) {
		return false;
	}
	set_transient( $key, $cnt + 1, HOUR_IN_SECONDS );
	return true;
}

/* =========================================================
 * MCP over Streamable HTTP (stateless, JSON responses only)
 * ======================================================= */

function kbm_mcp_http( $method ) {
	$cors = array(
		'Access-Control-Allow-Methods: POST, GET, OPTIONS',
		'Access-Control-Allow-Headers: Content-Type, Accept, Authorization, MCP-Protocol-Version, Mcp-Session-Id, Last-Event-ID',
		'Access-Control-Expose-Headers: Mcp-Session-Id, MCP-Protocol-Version',
	);
	if ( 'OPTIONS' === $method ) {
		kbm_ag_send( '', 'text/plain', 204, $cors, 0 );
	}
	if ( 'GET' === $method || 'HEAD' === $method ) {
		// No server-initiated SSE stream: the spec says to answer 405. Browsers get a pointer instead of a bare error.
		kbm_ag_send( array( 'error' => 'Method Not Allowed', 'message' => 'MCP endpoint (Streamable HTTP). Send JSON-RPC 2.0 requests with POST.', 'server_card' => home_url( '/.well-known/mcp/server-card.json' ) ), 'application/json; charset=utf-8', 405, array_merge( $cors, array( 'Allow: POST, OPTIONS' ) ), 0 );
	}
	if ( 'POST' !== $method ) {
		kbm_ag_send( '', 'text/plain', 405, array_merge( $cors, array( 'Allow: POST, OPTIONS' ) ), 0 );
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	$raw = file_get_contents( 'php://input', false, null, 0, 65536 );
	$msg = json_decode( (string) $raw, true );
	$out = function ( $payload, $status = 200 ) use ( $cors ) {
		kbm_ag_send( $payload, 'application/json; charset=utf-8', $status, $cors, 0 );
	};
	$err = function ( $id, $code, $text, $status = 200 ) use ( $out ) {
		$out( array( 'jsonrpc' => '2.0', 'id' => $id, 'error' => array( 'code' => $code, 'message' => $text ) ), $status );
	};
	if ( null === $msg && JSON_ERROR_NONE !== json_last_error() ) {
		$err( null, -32700, 'Parse error', 400 );
	}
	if ( ! is_array( $msg ) || ( $msg && array_keys( $msg ) === range( 0, count( $msg ) - 1 ) ) ) {
		$err( null, -32600, 'Invalid Request: send a single JSON-RPC 2.0 object (batching is not supported).', 400 );
	}
	$id     = $msg['id'] ?? null;
	$name   = (string) ( $msg['method'] ?? '' );
	$params = is_array( $msg['params'] ?? null ) ? $msg['params'] : array();
	if ( '2.0' !== ( $msg['jsonrpc'] ?? '' ) || '' === $name ) {
		// A response or garbage: nothing to answer.
		if ( ! isset( $msg['method'] ) && ( isset( $msg['result'] ) || isset( $msg['error'] ) ) ) {
			kbm_ag_send( '', 'text/plain', 202, $cors, 0 );
		}
		$err( $id, -32600, 'Invalid Request', 400 );
	}
	if ( ! array_key_exists( 'id', $msg ) ) {
		// Notification (e.g. notifications/initialized): accepted, no body.
		kbm_ag_send( '', 'text/plain', 202, $cors, 0 );
	}
	if ( ! kbm_ag_rate_ok( 'mcp', 300 ) ) {
		$err( $id, -32000, 'Rate limit exceeded, try again later.', 429 );
	}
	switch ( $name ) {
		case 'initialize':
			$want = (string) ( $params['protocolVersion'] ?? '' );
			$out( array(
				'jsonrpc' => '2.0',
				'id'      => $id,
				'result'  => array(
					'protocolVersion' => in_array( $want, KBM_MCP_VERSIONS, true ) ? $want : KBM_MCP_VERSIONS[0],
					'capabilities'    => array( 'tools' => array( 'listChanged' => false ) ),
					'serverInfo'      => array( 'name' => 'kbmotion', 'title' => 'KB Motion', 'version' => KBM_VERSION, 'websiteUrl' => home_url( '/' ) ),
					'instructions'    => kbm_mcp_instructions(),
				),
			) );
			break;
		case 'ping':
			$out( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => new stdClass() ) );
			break;
		case 'tools/list':
			$out( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => array( 'tools' => kbm_mcp_tools() ) ) );
			break;
		case 'tools/call':
			$tool = (string) ( $params['name'] ?? '' );
			if ( ! in_array( $tool, wp_list_pluck( kbm_mcp_tools(), 'name' ), true ) ) {
				$err( $id, -32602, 'Unknown tool: ' . $tool );
			}
			$res = kbm_mcp_call( $tool, $params['arguments'] ?? array() );
			if ( is_wp_error( $res ) ) {
				$out( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => array( 'content' => array( array( 'type' => 'text', 'text' => $res->get_error_message() ) ), 'isError' => true ) ) );
			}
			$out( array(
				'jsonrpc' => '2.0',
				'id'      => $id,
				'result'  => array(
					'content'           => array( array( 'type' => 'text', 'text' => $res[1] ) ),
					'structuredContent' => $res[0],
					'isError'           => false,
				),
			) );
			break;
		case 'resources/list':
			$out( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => array( 'resources' => array() ) ) );
			break;
		case 'prompts/list':
			$out( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => array( 'prompts' => array() ) ) );
			break;
	}
	$err( $id, -32601, 'Method not found: ' . $name );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'kbm/v1', '/health', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$r = new WP_REST_Response( array( 'status' => 'pass', 'version' => KBM_VERSION, 'service' => 'kbmotion.pl', 'time' => gmdate( 'c' ) ), 200 );
			$r->header( 'Content-Type', 'application/health+json' );
			$r->header( 'Cache-Control', 'no-store' );
			return $r;
		},
	) );
} );

/* =========================================================
 * robots.txt, <head> and Link headers
 * ======================================================= */

add_filter( 'robots_txt', function ( $out, $public ) {
	if ( ! $public ) {
		return $out;
	}
	$sig = "Content-Signal: " . KBM_CONTENT_SIGNAL;
	if ( false === stripos( $out, 'Content-Signal:' ) ) {
		$out = preg_replace( '/^(User-agent:[ \t]*\*[ \t]*)$/mi', "$1\n" . $sig, (string) $out, 1 );
	}
	$head = "# KB Motion welcomes search engines and AI assistants.\n# Content Signals (https://contentsignals.org/): search=yes, ai-input=yes (answers may quote and link to this site), ai-train=no (no model training).\n\n";
	$out  = $head . rtrim( $out ) . "\n\n# AI agents: " . home_url( '/llms.txt' ) . "\nAgentmap: " . home_url( '/.well-known/ai-catalog.json' ) . "\n";
	return $out;
}, 100, 2 );

function kbm_ag_search_meta() {
	return array(
		'instructions'  => 'Use this search API to find relevant content across this site with keywords or natural-language queries, instead of crawling individual pages. Results are returned in Markdown.',
		'endpoint'      => home_url( '/.well-known/search' ) . '?q={query}',
		'method'        => 'GET',
		'documentation' => KBM_SEARCH_DOC,
	);
}

add_action( 'wp_head', function () {
	echo '<link rel="ai-catalog" href="' . esc_url( home_url( '/.well-known/ai-catalog.json' ) ) . '">' . "\n";
	echo '<link rel="api-catalog" href="' . esc_url( home_url( '/.well-known/api-catalog' ) ) . '">' . "\n";
	echo '<link rel="alternate" type="text/markdown" title="Markdown (Accept: text/markdown)" href="' . esc_url( home_url( '/llms.txt' ) ) . '">' . "\n";
	foreach ( kbm_ag_search_meta() as $k => $v ) {
		echo '<meta name="agent:' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
	}
}, 3 );

add_action( 'send_headers', function () {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'Link: <' . home_url( '/.well-known/api-catalog' ) . '>; rel="api-catalog"', false );
	header( 'Vary: Accept', false );
} );

/* =========================================================
 * Markdown for Agents: Accept: text/markdown -> markdown version of the page
 * ======================================================= */

function kbm_md_requested() {
	$m = strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' );
	if ( ! in_array( $m, array( 'GET', 'HEAD' ), true ) ) {
		return false;
	}
	$acc = strtolower( (string) ( $_SERVER['HTTP_ACCEPT'] ?? '' ) );
	if ( false === strpos( $acc, 'text/markdown' ) ) {
		return false;
	}
	// Explicitly refused (q=0).
	if ( preg_match( '#text/markdown\s*;\s*q\s*=\s*0(\.0*)?\s*(,|$)#', $acc ) ) {
		return false;
	}
	return true;
}

$GLOBALS['kbm_md_level'] = null;

add_action( 'template_redirect', function () {
	if ( ! kbm_md_requested() || is_feed() || is_robots() || is_embed() || is_trackback() || get_query_var( 'sitemap' ) || is_admin() ) {
		return;
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	do_action( 'litespeed_control_set_nocache', 'kbm: markdown for agents' );
	ob_start();
	$GLOBALS['kbm_md_level'] = ob_get_level();
}, -9999 );

add_action( 'shutdown', function () {
	$lvl = $GLOBALS['kbm_md_level'];
	if ( null === $lvl || ob_get_level() < $lvl ) {
		return;
	}
	while ( ob_get_level() > $lvl ) {
		ob_end_flush();
	}
	$html = (string) ob_get_clean();
	$code = http_response_code();
	$ct   = '';
	foreach ( headers_list() as $h ) {
		if ( 0 === stripos( $h, 'content-type:' ) ) {
			$ct = strtolower( $h );
		}
	}
	if ( headers_sent() || ( $code >= 300 && $code < 400 ) || ( $ct && false === strpos( $ct, 'text/html' ) ) || false === stripos( $html, '<html' ) ) {
		echo $html; // phpcs:ignore
		return;
	}
	$md     = kbm_html_to_markdown( $html );
	$tokens = (int) ceil( mb_strlen( $md ) / 3.6 );
	header_remove( 'Content-Length' );
	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'Vary: Accept' );
	header( 'x-markdown-tokens: ' . $tokens );
	header( 'Cache-Control: private, no-cache' );
	header( 'X-LiteSpeed-Cache-Control: no-cache' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Content-Signal: ' . KBM_CONTENT_SIGNAL );
	if ( 'HEAD' !== strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
		echo $md; // phpcs:ignore
	}
}, 0 );

/** Converts a full HTML page to markdown with YAML front matter. */
function kbm_html_to_markdown( $html ) {
	$prev = libxml_use_internal_errors( true );
	$doc  = new DOMDocument();
	$doc->loadHTML( '<?xml encoding="utf-8"?>' . $html, LIBXML_NOWARNING | LIBXML_NOERROR );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	$xp = new DOMXPath( $doc );

	$title = trim( (string) ( $xp->query( '//title' )->item( 0 )->textContent ?? '' ) );
	$desc  = '';
	$canon = '';
	foreach ( $xp->query( '//meta[@name="description"]' ) as $m ) {
		$desc = trim( $m->getAttribute( 'content' ) );
	}
	foreach ( $xp->query( '//link[@rel="canonical"]' ) as $l ) {
		$canon = $l->getAttribute( 'href' );
	}
	$url = $canon ?: home_url( wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) );

	foreach ( array( '//script', '//style', '//noscript', '//template', '//svg', '//iframe', '//form[@data-kbm-form]', '//form[contains(@class,"checkout")]', '//form[contains(@class,"woocommerce-cart-form")]', '//button', '//legend', '//select', '//input', '//textarea', '//video', '//audio', '//canvas', '//*[@aria-hidden="true"]', '//*[@hidden]', '//*[contains(concat(" ",normalize-space(@class)," ")," screen-reader-text ")]', '//*[contains(concat(" ",normalize-space(@class)," ")," kbm-hp ")]' ) as $q ) {
		$nodes = iterator_to_array( $xp->query( $q ) );
		foreach ( $nodes as $n ) {
			if ( $n->parentNode ) {
				$n->parentNode->removeChild( $n );
			}
		}
	}
	$root = $xp->query( '//main' )->item( 0 ) ?: $xp->query( '//body' )->item( 0 );
	$body = $root ? kbm_md_children( $root, 0 ) : '';
	$body = preg_replace( '/(?<=\S)[ ]{2,}(?=\S)/u', ' ', $body );
	$body = preg_replace( '/ +([.,;:!?)])/u', '$1', $body );
	$body = preg_replace( '/^[ \t]++(?!(?:[-*]|\d+\.) )/m', '', $body );
	$body = preg_replace( "/[ \t]+\n/", "\n", $body );
	$body = preg_replace( "/\n{3,}/", "\n\n", trim( $body ) );
	if ( ! preg_match( '/^# /m', $body ) && $title ) {
		$body = '# ' . preg_replace( '/\s*[|–-]\s*KB Motion.*$/u', '', $title ) . "\n\n" . $body;
	}

	$y  = function ( $s ) {
		return '"' . str_replace( array( '\\', '"', "\n" ), array( '\\\\', '\"', ' ' ), (string) $s ) . '"';
	};
	$sm = kbm_ag_search_meta();
	$fm = "---\ntitle: " . $y( $title ) . "\nurl: " . $url . "\n" . ( $desc ? 'description: ' . $y( $desc ) . "\n" : '' ) . "language: pl\nsite: KB Motion\nagent:\n  instructions: " . $y( $sm['instructions'] ) . "\n  endpoint: " . $y( $sm['endpoint'] ) . "\n  method: \"GET\"\n  documentation: " . $y( $sm['documentation'] ) . "\n  mcp: " . $y( home_url( '/mcp' ) ) . "\n---\n\n";

	$foot = "\n\n---\n\n**KB Motion** – " . kbm_opt( 'street' ) . ', ' . kbm_opt( 'postcode' ) . ' ' . kbm_opt( 'city' ) . ' · ' . kbm_opt( 'hours' ) . ' · ' . kbm_opt( 'email' );
	foreach ( kbm_phones() as $p ) {
		$foot .= ' · ' . $p['num'] . ' (' . $p['who'] . ')';
	}
	$foot .= "\n\n[Karnety](" . kbm_url( 'karnety' ) . ') · [Treningi personalne](' . kbm_url( 'treningi-personalne' ) . ') · [Bezpłatna konsultacja](' . kbm_url( 'trening-probny' ) . ') · [Trenerzy](' . kbm_url( 'trenerzy' ) . ') · [Kontakt](' . kbm_url( 'kontakt' ) . ")\n";
	return $fm . $body . $foot;
}

function kbm_md_abs( $u ) {
	$u = trim( (string) $u );
	if ( '' === $u || preg_match( '#^(https?:|mailto:|tel:|data:)#i', $u ) ) {
		return $u;
	}
	if ( 0 === strpos( $u, '//' ) ) {
		return 'https:' . $u;
	}
	return home_url( '/' . ltrim( $u, '/' ) );
}

function kbm_md_children( DOMNode $n, $depth ) {
	$s = '';
	foreach ( $n->childNodes as $c ) {
		$s .= kbm_md_node( $c, $depth );
	}
	return $s;
}

function kbm_md_inline( DOMNode $n, $depth ) {
	return trim( preg_replace( '/[ \t]*\n[ \t]*/', ' ', preg_replace( "/\n{2,}/", "\n", kbm_md_children( $n, $depth ) ) ) );
}

function kbm_md_node( DOMNode $n, $depth ) {
	if ( XML_TEXT_NODE === $n->nodeType ) {
		return preg_replace( '/\s+/u', ' ', $n->textContent );
	}
	if ( XML_ELEMENT_NODE !== $n->nodeType ) {
		return '';
	}
	/** @var DOMElement $n */
	$tag = strtolower( $n->nodeName );
	switch ( $tag ) {
		case 'h1':
		case 'h2':
		case 'h3':
		case 'h4':
		case 'h5':
		case 'h6':
			$t = kbm_md_inline( $n, $depth );
			return '' === $t ? '' : "\n\n" . str_repeat( '#', (int) $tag[1] ) . ' ' . $t . "\n\n";
		case 'p':
			$t = trim( kbm_md_children( $n, $depth ) );
			return '' === $t ? '' : "\n\n" . $t . "\n\n";
		case 'br':
			return "  \n";
		case 'hr':
			return "\n\n---\n\n";
		case 'strong':
		case 'b':
			$t = kbm_md_inline( $n, $depth );
			return '' === $t ? '' : ' **' . $t . '** ';
		case 'em':
		case 'i':
			$t = kbm_md_inline( $n, $depth );
			return '' === $t ? '' : ' *' . $t . '* ';
		case 'code':
			return '`' . $n->textContent . '`';
		case 'pre':
			return "\n\n```\n" . rtrim( $n->textContent ) . "\n```\n\n";
		case 'a':
			$href = $n->getAttribute( 'href' );
			$hx   = null;
			foreach ( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $h ) {
				if ( $n->getElementsByTagName( $h )->length ) {
					$hx = $n->getElementsByTagName( $h )->item( 0 );
					break;
				}
			}
			if ( $hx && '' !== $href && '#' !== $href[0] ) {
				// Card link wrapping a heading and text: link the heading, keep the rest as text.
				$ht    = kbm_md_inline( $hx, $depth );
				$level = (int) $hx->nodeName[1];
				$hx->parentNode->removeChild( $hx );
				$rest = trim( kbm_md_children( $n, $depth ) );
				return "\n\n" . str_repeat( '#', $level ) . ' [' . $ht . '](' . str_replace( ' ', '%20', kbm_md_abs( $href ) ) . ")\n\n" . $rest . "\n\n";
			}
			$t    = kbm_md_inline( $n, $depth );
			if ( '' === $t ) {
				$t = trim( $n->getAttribute( 'aria-label' ) ?: $n->getAttribute( 'title' ) );
			}
			if ( '' === $t ) {
				return '';
			}
			if ( '' === $href || '#' === $href[0] || 0 === stripos( $href, 'javascript:' ) ) {
				return $t;
			}
			return ' [' . str_replace( array( '[', ']' ), array( '(', ')' ), $t ) . '](' . str_replace( ' ', '%20', kbm_md_abs( $href ) ) . ') ';
		case 'img':
			$alt = trim( $n->getAttribute( 'alt' ) );
			$src = $n->getAttribute( 'src' ) ?: $n->getAttribute( 'data-src' );
			return ( '' === $alt || '' === $src || 0 === strpos( $src, 'data:' ) ) ? '' : ' ![' . $alt . '](' . kbm_md_abs( $src ) . ') ';
		case 'ul':
		case 'ol':
			$i   = 0;
			$out = '';
			foreach ( $n->childNodes as $li ) {
				if ( XML_ELEMENT_NODE !== $li->nodeType || 'li' !== strtolower( $li->nodeName ) ) {
					continue;
				}
				$i++;
				$mark = 'ol' === $tag ? $i . '. ' : '- ';
				$body = trim( preg_replace( "/\n{2,}/", "\n", kbm_md_children( $li, $depth + 1 ) ) );
				if ( '' === $body ) {
					continue;
				}
				$body = preg_replace( '/[ ]{2,}/', ' ', $body );
				$out .= str_repeat( '  ', $depth ) . $mark . str_replace( "\n", "\n" . str_repeat( '  ', $depth + 1 ), $body ) . "\n";
			}
			return '' === $out ? '' : "\n\n" . $out . "\n";
		case 'blockquote':
			$t = trim( kbm_md_children( $n, $depth ) );
			return '' === $t ? '' : "\n\n> " . str_replace( "\n", "\n> ", preg_replace( "/\n{2,}/", "\n\n", $t ) ) . "\n\n";
		case 'table':
			return kbm_md_table( $n, $depth );
		case 'dt':
			$t = kbm_md_inline( $n, $depth );
			return '' === $t ? '' : "\n\n**" . $t . "**\n";
		case 'dd':
			$t = kbm_md_inline( $n, $depth );
			return '' === $t ? '' : $t . "\n";
		case 'figcaption':
		case 'summary':
			$t = kbm_md_inline( $n, $depth );
			return '' === $t ? '' : "\n\n*" . $t . "*\n\n";
		case 'head':
		case 'nav':
			return '';
		case 'span':
			return ' ' . kbm_md_children( $n, $depth ) . ' ';
		case 'del':
		case 's':
			$t = kbm_md_inline( $n, $depth );
			return '' === $t ? '' : ' ~~' . $t . '~~ ';
		case 'small':
		case 'abbr':
		case 'time':
		case 'mark':
		case 'sup':
		case 'sub':
		case 'u':
		case 'ins':
		case 'q':
		case 'cite':
		case 'picture':
			return kbm_md_children( $n, $depth );
		default:
			// div, section, article, header, footer, figure, aside, details, address, li content…
			$t = kbm_md_children( $n, $depth );
			return '' === trim( $t ) ? '' : "\n\n" . trim( $t ) . "\n\n";
	}
}

function kbm_md_table( DOMElement $t, $depth ) {
	$rows = array();
	foreach ( $t->getElementsByTagName( 'tr' ) as $tr ) {
		$cells = array();
		foreach ( $tr->childNodes as $c ) {
			if ( XML_ELEMENT_NODE === $c->nodeType && in_array( strtolower( $c->nodeName ), array( 'td', 'th' ), true ) ) {
				$cells[] = str_replace( '|', '\|', kbm_md_inline( $c, $depth ) );
			}
		}
		if ( $cells ) {
			$rows[] = $cells;
		}
	}
	if ( ! $rows ) {
		return '';
	}
	$w   = max( array_map( 'count', $rows ) );
	$out = '';
	foreach ( $rows as $i => $r ) {
		$r    = array_pad( $r, $w, '' );
		$out .= '| ' . implode( ' | ', $r ) . " |\n";
		if ( 0 === $i ) {
			$out .= '|' . str_repeat( ' --- |', $w ) . "\n";
		}
	}
	return "\n\n" . $out . "\n";
}

/* =========================================================
 * WebMCP (browser tools)
 * ======================================================= */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_script( 'kbm-webmcp', KBM_URL . 'assets/kbm-webmcp.js', array(), KBM_VERSION, array( 'in_footer' => false, 'strategy' => 'defer' ) );
	$pages = array();
	foreach ( kbm_ag_pages() as $slug => $p ) {
		$pages[ $slug ] = $p['url'];
	}
	wp_localize_script( 'kbm-webmcp', 'KBM_AGENT', array(
		'mcp'   => home_url( '/mcp' ),
		'pages' => $pages,
		'chat'  => kbm_opt( 'chat_enabled' ) ? 1 : 0,
		'tools' => kbm_mcp_tools(),
	) );
} );

/* LiteSpeed page cache ignores Vary: Accept, so cached HTML would be served to agents asking for markdown.
 * This .htaccess rule makes LiteSpeed skip its cache for Accept: text/markdown requests (one-shot, re-run on rev change). */
define( 'KBM_MD_HTACCESS_REV', '1' );
add_action( 'init', function () {
	if ( get_option( 'kbm_md_htaccess' ) === KBM_MD_HTACCESS_REV ) {
		return;
	}
	$file = ABSPATH . '.htaccess';
	if ( ! is_readable( $file ) || ! is_writable( $file ) ) {
		update_option( 'kbm_md_htaccess', 'not-writable' );
		return;
	}
	$cur   = (string) file_get_contents( $file );
	$cur   = preg_replace( '/# BEGIN KBM markdown.*?# END KBM markdown\s*/s', '', $cur );
	$block = "# BEGIN KBM markdown\n<IfModule LiteSpeed>\nRewriteEngine On\nRewriteCond %{HTTP_ACCEPT} text/markdown [NC]\nRewriteRule .* - [E=Cache-Control:no-cache]\n</IfModule>\n# END KBM markdown\n\n";
	if ( false !== file_put_contents( $file, $block . $cur, LOCK_EX ) ) {
		update_option( 'kbm_md_htaccess', KBM_MD_HTACCESS_REV );
	}
}, 20 );
