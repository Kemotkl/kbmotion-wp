<?php
/**
 * Adjustments to the /start campaign landing (rendered by mu-plugins/kbm-start.php),
 * applied to its output so the landing file itself stays untouched.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', function () {
	if ( ! function_exists( 'kbm_is_start_landing' ) || ! kbm_is_start_landing() ) {
		return;
	}
	ob_start( 'kbm_start_landing_filter' );
}, 99 );

function kbm_start_landing_filter( $html ) {
	$pid = function_exists( 'kbm_find_post' ) ? kbm_find_post( 'start-30-dni', 'product' ) : 0;
	$buy = $pid ? get_permalink( $pid ) : home_url( '/treningi-personalne/#pakiety' );
	return strtr( $html, array(
		'<li><b>99 zł</b>płatne na miejscu</li>' => '<li><b>99 zł</b>za całą sesję: rozmowę i pierwszy trening</li>',
		'pomiary na koniec. Od 1390 zł. Decyzja należy do Ciebie, bez presji na miejscu.</p>' => 'pomiary na koniec. Cena: 1390 zł. Decyzja należy do Ciebie, bez presji na miejscu.</p>',
		'<a class="kbs-btn kbs-btn--ghost" href="#zapis" data-cta="after">Zacznij od sesji</a>' => '<div style="display:flex;flex-wrap:wrap;gap:10px"><a class="kbs-btn kbs-btn--gold" href="' . esc_url( $buy ) . '" data-cta="start30">Kup Start 30 dni</a><a class="kbs-btn kbs-btn--ghost" href="#zapis" data-cta="after">Zacznij od sesji</a></div>',
	) );
}
