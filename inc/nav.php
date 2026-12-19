<?php
/**
 * Main menu without the WordPress Interactivity API (Tomasz 17.12.2026: a client's phone showed no working menu).
 * The core Navigation block needs import maps + JS modules (iOS < 16.4, older Android WebViews and some in-app
 * browsers can't run them), so its hamburger did nothing there. This replaces the header Navigation block with plain
 * HTML: inline links on wide screens, and a <details> drawer on phones/tablets that opens with no JavaScript at all.
 */
defined( 'ABSPATH' ) || exit;

function kbm_nav_items() {
	return array(
		array( 'Siłownia', '/silownia-wroclaw/' ),
		array( 'Karnety', '/karnety/' ),
		array( 'Treningi personalne', '/treningi-personalne/' ),
		array( 'Trenerzy', '/trenerzy/' ),
		array( 'Zajęcia', '/zajecia-grupowe/' ),
		array( 'Bufet', '/bufet/' ),
		array( 'O nas', '/o-nas/' ),
		array( 'Kontakt', '/kontakt/' ),
	);
}

function kbm_nav_html() {
	$path  = '/' . trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' ) . '/';
	$links = '';
	foreach ( kbm_nav_items() as $it ) {
		$cur    = ( '//' !== $path && 0 === strpos( $path, $it[1] ) );
		$links .= '<li><a href="' . esc_url( home_url( $it[1] ) ) . '"' . ( $cur ? ' aria-current="page"' : '' ) . '>' . esc_html( $it[0] ) . '</a></li>';
	}
	$ph   = '';
	$tels = array( array( 'Piotr', '+48 606 398 142', 'tel:+48606398142' ), array( 'Tomasz', '+48 517 322 649', 'tel:+48517322649' ) );
	foreach ( $tels as $t ) {
		$ph .= '<a class="kbm-mnav__tel" href="' . esc_attr( $t[2] ) . '"><b>' . esc_html( $t[0] ) . '</b> ' . esc_html( $t[1] ) . '</a>';
	}
	return '<nav class="kbm-nav kbm-mnav" aria-label="Menu główne">'
		. '<ul class="kbm-mnav__list">' . $links . '</ul>'
		. '<details class="kbm-mnav__drop"><summary class="kbm-mnav__btn" aria-label="Menu"><span class="kbm-mnav__bars" aria-hidden="true"><i></i><i></i><i></i></span></summary>'
		. '<div class="kbm-mnav__panel"><ul class="kbm-mnav__links">' . $links . '</ul>'
		. '<div class="kbm-mnav__cta"><a class="kbm-btn kbm-btn--gold" href="' . esc_url( function_exists( 'kbm_app_url' ) ? kbm_app_url( 'app/karnety' ) : home_url( '/karnety/' ) ) . '">Kup karnet</a><a class="kbm-btn kbm-btn--ghost" href="' . esc_url( home_url( '/treningi-personalne/#rezerwacja' ) ) . '">Umów trening</a></div>'
		. '<div class="kbm-mnav__phones"><span>Masz pytania? Zadzwoń:</span>' . $ph . '</div>'
		. '</div></details></nav>';
}

add_filter( 'render_block_core/navigation', function ( $html, $block ) {
	$cls = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $cls, 'kbm-nav' ) || is_admin() ) {
		return $html;
	}
	return kbm_nav_html();
}, 20, 2 );
