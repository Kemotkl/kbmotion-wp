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
	$html = kbm_start_reel_inject( $html );
	$html = kbm_start_photos( $html );
	$html = kbm_start_instagram( $html );
	$html = kbm_start_team( $html );
	$html = kbm_start_offer( $html );
	$html = kbm_start_call( $html );
	$html = kbm_start_free_entry( $html );
	$html = kbm_start_mini( $html );
	$html = strtr( $html, array(
		'<p>Współwłaściciel · ' => '<p>Trener personalny · ', // Tomasz 3.12.2026: no owner info on the site.
		'<li><b>99 zł</b>płatne na miejscu</li>' => '<li><b>99 zł</b>za całą sesję: rozmowę i pierwszy trening</li>',
		'miesiąc karnetu Siłownia z trenerem, plan na dni bez trenera i pomiary na koniec. Od 1390 zł. Decyzja należy do Ciebie, bez presji na miejscu.</p>' => 'miesiąc karnetu Siłownia z trenerem. Cena: 1390 zł. Decyzja należy do Ciebie, bez presji na miejscu.</p>', // Tomasz 19.12.2026: no plan/pomiary in Start 30 dni.
		'<a class="kbs-btn kbs-btn--ghost" href="#zapis" data-cta="after">Zacznij od sesji</a>' => '<div style="display:flex;flex-wrap:wrap;gap:10px"><a class="kbs-btn kbs-btn--gold" href="' . esc_url( $buy ) . '" data-cta="start30">Kup Start 30 dni</a><a class="kbs-btn kbs-btn--ghost" href="#zapis" data-cta="after">Zacznij od konsultacji</a></div>',
	) );
	// Tomasz 13.12.2026: every booking button jumps straight to the form, not the top of the section.
	return str_replace( 'href="#zapis"', 'href="#kbs-form"', $html );
}


/* Vertical studio tour video (9:16, ~55 s, spoken) between the facts strip and "Jak wygląda Sesja startowa". */
function kbm_start_reel_inject( $html ) {
	$anchor = '<section class="kbs-sec kbs-sec--sand" id="jak-wyglada">';
	$css_at = '@media (prefers-reduced-motion:reduce){.kbs *{transition:none!important;animation:none!important}}';
	$file   = KBM_DIR . 'assets/video/kbmotion-start.mp4';
	if ( false === strpos( $html, $anchor ) || false === strpos( $html, $css_at ) || ! file_exists( $file ) ) {
		return $html;
	}
	$ver    = (string) filemtime( $file );
	$mp4    = esc_url( KBM_URL . 'assets/video/kbmotion-start.mp4?v=' . $ver );
	$poster = esc_url( KBM_URL . 'assets/video/kbmotion-start-poster.webp?v=' . $ver );

	$css = '
/* Studio reel */
.kbs-reel{background:radial-gradient(60% 70% at 22% 50%,rgba(200,161,90,.14) 0%,rgba(200,161,90,0) 70%),var(--ink);overflow:hidden}
.kbs-reel__grid{display:grid;grid-template-columns:minmax(0,min(360px,calc(78svh * 9 / 16))) minmax(0,1fr);gap:clamp(32px,6vw,88px);align-items:center}
.kbs-reel__frame{position:relative;width:100%;aspect-ratio:9/16;border-radius:28px;overflow:hidden;background:#000;border:1px solid rgba(227,201,143,.35);box-shadow:0 50px 90px -40px rgba(0,0,0,.9),0 0 0 8px rgba(255,255,255,.03);justify-self:center}
.kbs-reel__frame video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.kbs-reel__ctrl{position:absolute;right:12px;bottom:12px;display:flex;gap:8px;z-index:2}
.kbs-reel__btn{display:inline-flex;align-items:center;gap:7px;min-height:44px;padding:0 14px;border-radius:999px;border:1px solid rgba(255,255,255,.28);background:rgba(11,11,12,.62);color:#fff;font:700 .8rem/1 var(--body);letter-spacing:.02em;cursor:pointer;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);transition:background .2s,border-color .2s}
.kbs-reel__btn:hover{background:rgba(11,11,12,.85);border-color:var(--gold)}
.kbs-reel__btn:focus-visible{outline:2px solid var(--gold);outline-offset:3px}
.kbs-reel__btn svg{width:16px;height:16px;flex:none}
.kbs-reel__btn[aria-pressed="false"]:not(.kbs-reel__btn--icon){background:var(--gold);border-color:var(--gold);color:#111}
.kbs-reel__btn[aria-pressed="false"]:not(.kbs-reel__btn--icon):hover{background:var(--gold-2)}
.kbs-reel__btn--icon{width:44px;padding:0;justify-content:center}
.kbs-reel__copy{display:grid;gap:18px;max-width:34em}
.kbs-reel__copy>p{color:#c9c3b9;font-size:1.05rem}
.kbs-reel__list{list-style:none;margin:6px 0 0;padding:0;display:grid;gap:0;border-top:1px solid var(--line)}
.kbs-reel__list li{display:grid;grid-template-columns:6.6em 1fr;gap:14px;align-items:baseline;padding:14px 0;border-bottom:1px solid var(--line);font-size:.97rem;color:#e4dfd6}
.kbs-reel__list b{font-family:var(--display);font-weight:500;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-2);font-size:1rem}
.kbs-reel__cta{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:8px}
.kbs-reel__grid{grid-template-areas:"frame head" "frame body";grid-template-rows:auto auto;row-gap:18px}
.kbs-reel__frame{grid-area:frame;align-self:center}
.kbs-reel__head{grid-area:head;align-self:end;display:grid;gap:14px;max-width:34em}
.kbs-reel__head h2{font-size:clamp(2rem,4.2vw,3.3rem)}
.kbs-reel__copy{grid-area:body;align-self:start}
@media (max-width:860px){.kbs-reel__grid{grid-template-columns:minmax(0,1fr);grid-template-areas:"head" "frame" "body";row-gap:28px}.kbs-reel__frame{width:min(100%,340px,calc(72svh * 9 / 16))}}
';

	$play  = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>';
	$pause = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 5h4v14H7zM13 5h4v14h-4z"/></svg>';
	$muted = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 9v6h4l5 4V5L8 9H4zm12.6 3 2.7-2.7-1.1-1.1-2.7 2.7-2.7-2.7-1.1 1.1 2.7 2.7-2.7 2.7 1.1 1.1 2.7-2.7 2.7 2.7 1.1-1.1z"/></svg>';
	$sound = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 9v6h4l5 4V5L8 9H4zm11.5 3a4.5 4.5 0 0 0-2.5-4v8a4.5 4.5 0 0 0 2.5-4zM13 3.2v2.1a7 7 0 0 1 0 13.4v2.1a9 9 0 0 0 0-17.6z"/></svg>';

	$section = '<section class="kbs-sec kbs-reel" id="studio" aria-labelledby="kbs-reel-h">
    <div class="kbs-wrap kbs-reel__grid">
      <div class="kbs-reel__frame">
        <video id="kbs-reel-v" muted loop playsinline preload="none" poster="' . $poster . '" aria-label="Film: oprowadzamy po studiu KB Motion">
          <source src="' . $mp4 . '" type="video/mp4">
        </video>
        <div class="kbs-reel__ctrl">
          <button type="button" class="kbs-reel__btn kbs-reel__btn--icon" id="kbs-reel-play" aria-label="Odtwórz film">' . $play . '</button>
          <button type="button" class="kbs-reel__btn" id="kbs-reel-sound" aria-pressed="false">' . $muted . '<span>Włącz dźwięk</span></button>
        </div>
      </div>
      <div class="kbs-reel__head">
        <p class="kbs-eyebrow">Zobacz studio</p>
        <h2 id="kbs-reel-h">Wejdź z nami do studia</h2>
      </div>
      <div class="kbs-reel__copy">
        <p>Minuta spaceru po KB Motion przy Nyskiej 61A. Zobacz, gdzie będziesz trenować, zanim przyjdziesz pierwszy raz. Włącz dźwięk, opowiadamy po drodze.</p>
        <ul class="kbs-reel__list">
          <li><b>Sprzęt</b><span>hantle, stojaki, ławki, kettlebelle i skrzynie</span></li>
          <li><b>Przestrzeń</b><span>loftowa sala z cegłą i dużymi oknami</span></li>
          <li><b>Zaplecze</b><span>szatnia i łazienka na miejscu</span></li>
        </ul>
        <div class="kbs-reel__cta">
          <a class="kbs-btn kbs-btn--gold" href="#zapis" data-cta="reel">Umów konsultację</a>
        </div>
      </div>
    </div>
    <script>
    (function(){
      var v=document.getElementById("kbs-reel-v"),pb=document.getElementById("kbs-reel-play"),sb=document.getElementById("kbs-reel-sound");
      if(!v||!pb||!sb)return;
      var I={play:' . wp_json_encode( $play ) . ',pause:' . wp_json_encode( $pause ) . ',muted:' . wp_json_encode( $muted ) . ',sound:' . wp_json_encode( $sound ) . '};
      var reduce=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches,userPaused=false,inView=false;
      function sync(){var p=!v.paused;pb.innerHTML=p?I.pause:I.play;pb.setAttribute("aria-label",p?"Zatrzymaj film":"Odtwórz film");}
      function syncSound(){var on=!v.muted;sb.setAttribute("aria-pressed",on?"true":"false");sb.innerHTML=(on?I.sound:I.muted)+"<span>"+(on?"Wycisz":"Włącz dźwięk")+"</span>";}
      function play(){var r=v.play();if(r&&r.catch)r.catch(function(){sync();});}
      v.addEventListener("play",sync);v.addEventListener("pause",sync);v.addEventListener("volumechange",syncSound);
      pb.addEventListener("click",function(){if(v.paused){userPaused=false;play();}else{userPaused=true;v.pause();}});
      sb.addEventListener("click",function(){v.muted=!v.muted;if(!v.muted){userPaused=false;if(v.paused)play();}});
      v.addEventListener("click",function(){pb.click();});
      if(!reduce&&"IntersectionObserver" in window){
        new IntersectionObserver(function(e){inView=e[0].isIntersecting;if(inView&&!userPaused){play();}else if(!inView&&!v.paused){v.pause();}},{threshold:.45}).observe(v);
      }
      sync();syncSound();
    })();
    </script>
  </section>

  ';

	return strtr( $html, array(
		$css_at => $css_at . $css,
		$anchor => $section . $anchor,
	) );
}


/* "Dlaczego KB Motion" photos on /start: portrait studio shots (3:4 frames) instead of cropped landscape ones. */
function kbm_start_photos( $html ) {
	if ( ! function_exists( 'kbm_media_map' ) ) {
		return $html;
	}
	$map  = kbm_media_map();
	$swap = array(
		'kb-motion-studio1-1024x768.jpg'   => array( 'g_dumbbells', 'Hantle i ławki w strefie siłowej KB Motion' ),
		'kb-motion-studio5-1-1024x768.jpg' => array( 'g_functional', 'Strefa treningu funkcjonalnego w KB Motion' ),
	);
	foreach ( $swap as $file => $to ) {
		if ( empty( $map[ $to[0] ] ) ) {
			continue;
		}
		$src = wp_get_attachment_image_src( (int) $map[ $to[0] ], 'large' );
		if ( ! $src ) {
			continue;
		}
		$html = preg_replace(
			'#<img src="[^"]*' . preg_quote( $file, '#' ) . '" alt="[^"]*"#',
			'<img src="' . esc_url( $src[0] ) . '" width="' . (int) $src[1] . '" height="' . (int) $src[2] . '" alt="' . esc_attr( $to[1] ) . '"',
			$html,
			1
		);
	}
	return $html;
}


/* Instagram band above the footer of /start: group class news, stories from the studio. */
function kbm_start_instagram( $html ) {
	$anchor = '<footer class="kbs-foot">';
	$css_at = '@media (prefers-reduced-motion:reduce){.kbs *{transition:none!important;animation:none!important}}';
	if ( false === strpos( $html, $anchor ) || false === strpos( $html, $css_at ) ) {
		return $html;
	}
	$url = function_exists( 'kbm_opt' ) ? (string) kbm_opt( 'instagram' ) : '';
	$url = $url ?: 'https://www.instagram.com/kbmotionwroclaw/';
	$handle = '@' . trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$u   = esc_url( $url );
	$ico = '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/></svg>';
	$css = '
/* Instagram band */
.kbs-ig{background:var(--coal);border-top:1px solid var(--line)}
.kbs-ig__grid{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:clamp(20px,4vw,48px);align-items:center;padding-block:clamp(44px,6vw,72px)}
.kbs-ig__icon{width:72px;height:72px;border-radius:20px;display:grid;place-items:center;color:#111;background:linear-gradient(135deg,var(--gold-2),var(--gold))}
.kbs-ig__icon svg{width:36px;height:36px}
.kbs-ig h2{font-size:clamp(1.7rem,3.4vw,2.6rem);margin:8px 0 10px}
.kbs-ig p{color:#c9c3b9;max-width:40em}
.kbs-ig__tags{list-style:none;margin:16px 0 0;padding:0;display:flex;flex-wrap:wrap;gap:8px}
.kbs-ig__tags li{font-size:.82rem;font-weight:700;padding:.45em .9em;border:1px solid var(--line);border-radius:999px;color:#e4dfd6}
.kbs-ig .kbs-btn svg{width:18px;height:18px}
@media (max-width:860px){.kbs-ig__grid{grid-template-columns:1fr}.kbs-ig__icon{width:60px;height:60px;border-radius:16px}.kbs-ig .kbs-btn{justify-self:start}}
';
	$band = '<section class="kbs-ig" aria-labelledby="kbs-ig-h">
    <div class="kbs-wrap kbs-ig__grid">
      <a class="kbs-ig__icon" href="' . $u . '" target="_blank" rel="noopener" aria-hidden="true" tabindex="-1">' . $ico . '</a>
      <div>
        <p class="kbs-eyebrow">Instagram ' . esc_html( $handle ) . '</p>
        <h2 id="kbs-ig-h">Bądź na bieżąco z KB Motion</h2>
        <p>Na Instagramie publikujemy informacje o zajęciach grupowych, zmiany w grafiku, relacje z treningów i nowości ze studia przy Nyskiej 61A.</p>
        <ul class="kbs-ig__tags"><li>Zajęcia grupowe</li><li>Grafik i zmiany</li><li>Relacje z treningów</li><li>Nowości ze studia</li></ul>
      </div>
      <a class="kbs-btn kbs-btn--gold" href="' . $u . '" target="_blank" rel="noopener" data-cta="instagram">' . $ico . 'Obserwuj ' . esc_html( $handle ) . '</a>
    </div>
  </section>

  ';
	return strtr( $html, array(
		$css_at => $css_at . $css,
		$anchor => $band . $anchor,
		'<span><a href="https://kbmotion.pl/polityka-prywatnosci/">Polityka prywatności</a>' => '<span><a href="' . $u . '" target="_blank" rel="noopener">Instagram</a> · <a href="https://kbmotion.pl/polityka-prywatnosci/">Polityka prywatności</a>',
	) );
}


/* "Z kim możesz trenować": all personal trainers except Paweł (no photo) and Agata (group classes), plus a note that the team is bigger. */
function kbm_start_team( $html ) {
	if ( ! preg_match( '#(<div class="kbs-team">.*?</article>)(\s*</div>\s*<div class="kbs-reviews">)#s', $html, $m ) || ! function_exists( 'kbm_media_url' ) ) {
		return $html;
	}
	$extra = array(
		array( 'Ula Mydłowska', 'tr_ula2', 'Sporty walki (K-1, kickboxing, Muay Thai, boks) · 17 lat doświadczenia' ),
		array( 'Kasia Górecka', 't_b', 'Trening dla kobiet, zdrowe nawyki, siła' ),
		array( 'Agata Szewczuk', 'tr_agata_s', 'Trening siłowy, trójbój siłowy, dietetyka' ),
		array( 'Patryk Górecki', 'studio9', 'Sylwetka, trening siłowy, dietetyka · 18 lat doświadczenia' ),
		array( 'Gustaw Cordonnier', 't_a', 'Sporty walki, kalistenika, trening funkcjonalny' ),
		array( 'Aleksander Przychodzeń', 'tr_aleks', 'Trening funkcjonalny, przygotowanie motoryczne' ),
	);
	$cards = '';
	foreach ( $extra as $t ) {
		$img = kbm_media_url( $t[1], 'large' );
		if ( ! $img ) {
			continue;
		}
		$cards .= "\n        <article class=\"kbs-coach\">\n          <img src=\"" . esc_url( $img ) . '" alt="' . esc_attr( $t[0] . ', trener personalny KB Motion' ) . "\" loading=\"lazy\">\n          <div class=\"kbs-coach__body\"><h3>" . esc_html( $t[0] ) . '</h3><p>' . esc_html( $t[2] ) . "</p></div>\n        </article>";
	}
	$note = "\n      <p class=\"kbs-team__more\">To nie cały zespół. W KB Motion pracuje więcej trenerów i trenerek, a po rozmowie dobierzemy osobę do Twojego celu i godzin. <a href=\"" . esc_url( home_url( '/trenerzy/' ) ) . "\">Zobacz wszystkich trenerów →</a></p>";
	$html = str_replace( $m[0], $m[1] . $cards . "\n      </div>" . $note . substr( $m[2], strpos( $m[2], '</div>' ) + 6 ), $html );
	$css_at = '@media (prefers-reduced-motion:reduce){.kbs *{transition:none!important;animation:none!important}}';
	$css = '
/* Team: six coaches */
.kbs .kbs-team{grid-template-columns:repeat(3,minmax(0,1fr));max-width:none}
.kbs .kbs-coach img{object-position:50% 0}
.kbs-team__more{margin-top:22px;color:var(--text-2);font-size:.98rem;max-width:44em}
.kbs-team__more a{color:#7a5f2c;font-weight:700;text-decoration:underline;text-underline-offset:3px}
@media (max-width:860px){.kbs .kbs-team{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}}
@media (max-width:480px){.kbs .kbs-team{grid-template-columns:repeat(2,minmax(0,1fr))}.kbs-coach__body{padding:12px 12px 14px}.kbs-coach h3{font-size:1.05rem}.kbs-coach p{font-size:.8rem}}
';
	$css .= '.kbs-coach__link{display:block;height:100%;color:inherit;text-decoration:none}
.kbs-coach__link:hover h3,.kbs-coach__link:focus-visible h3{text-decoration:underline;text-underline-offset:3px}
.kbs-coach__link:focus-visible{outline:2px solid #C6A467;outline-offset:3px}
.kbs-coach__more{display:inline-block;margin-top:6px;color:#7a5f2c;font-weight:700;font-size:.9rem}
';
	return str_replace( $css_at, $css_at . $css, kbm_start_link_coaches( $html ) );
}

/* Tomasz 19.12.2026: every coach card on /start opens the trainer profile (/trener/<slug>/). */
function kbm_start_link_coaches( $html ) {
	$urls = array();
	foreach ( get_posts( array( 'post_type' => 'kbm_trainer', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'ID', 'order' => 'DESC' ) ) as $p ) {
		$urls[ $p->post_title ] = get_permalink( $p );
	}
	return preg_replace_callback( '#<article class="kbs-coach">(.*?)</article>#s', function ( $m ) use ( $urls ) {
		if ( ! preg_match( '#<h3>([^<]+)</h3>#', $m[1], $h ) ) {
			return $m[0];
		}
		$name = html_entity_decode( trim( $h[1] ), ENT_QUOTES, 'UTF-8' );
		if ( empty( $urls[ $name ] ) ) {
			return $m[0];
		}
		$inner = preg_replace( '#(</p>)(\s*</div>\s*)$#', '$1<span class="kbs-coach__more" aria-hidden="true">Zobacz profil →</span>$2', rtrim( $m[1] ) );
		return '<article class="kbs-coach"><a class="kbs-coach__link" href="' . esc_url( $urls[ $name ] ) . '" aria-label="' . esc_attr( 'Profil trenera: ' . $name ) . '">' . $inner . "\n        </a></article>";
	}, $html );
}


/* Offer (Tomasz, 2026-12-01): free consultation, or straight away consultation + onboarding training for 99 zł. */
function kbm_start_offer_choices() {
	return array( 'Bezpłatna konsultacja', 'Konsultacja + trening wdrożeniowy 99 zł' );
}

function kbm_start_offer( $html ) {
	$ticket = '<aside class="kbs-ticket" aria-label="Jak zacząć w skrócie"><p class="kbs-eyebrow">Na start do wyboru</p><p class="kbs-ticket__price">0 zł <small>/ konsultacja</small></p><ul><li>Rozmowa o Twoim celu</li><li>Rozmowa o zdrowiu i dawnych kontuzjach</li><li>Propozycja możliwych opcji treningu</li></ul><p class="kbs-ticket__note"><b style="color:#fff">Albo od razu 99 zł:</b> konsultacja + trening wdrożeniowy z trenerem, około 70 minut.</p></aside>';
	$html   = preg_replace( '#<aside class="kbs-ticket".*?</aside>#s', $ticket, $html, 1 );
	$promise = '<ul class="kbs-promise"><li><b>0 zł</b>bezpłatna konsultacja: cel, zdrowie i możliwe opcje</li><li><b>99 zł</b>od razu konsultacja + trening wdrożeniowy</li></ul>';
	$html    = preg_replace( '#<ul class="kbs-promise">.*?</ul>#s', $promise, $html, 1 );
	$html    = preg_replace( '#<title>[^<]*</title>#', '<title>Bezpłatna konsultacja lub trening wdrożeniowy 99 zł – trener personalny Wrocław | KB Motion</title>', $html, 1 );
	$html    = preg_replace( '#(<meta name="description" content=")[^"]*(")#', '$1Zacznij w KB Motion od bezpłatnej konsultacji z trenerem albo od razu od konsultacji z treningiem wdrożeniowym za 99 zł. Studio przy ul. Nyskiej 61A, Wrocław Tarnogaj.$2', $html, 1 );
	$html    = preg_replace( '#(<meta (?:property="og:description"|name="twitter:description") content=")[^"]*(")#', '$1Bezpłatna konsultacja z trenerem albo od razu konsultacja z treningiem wdrożeniowym za 99 zł. KB Motion, ul. Nyska 61A, Wrocław Tarnogaj.$2', $html, 2 );
	$html    = preg_replace( '#(<meta (?:property="og:title"|name="twitter:title") content=")[^"]*(")#', '$1Bezpłatna konsultacja lub trening wdrożeniowy 99 zł | KB Motion$2', $html, 2 );
	$html    = preg_replace( '#(<meta property="og:title" content=")[^"]*(")#', '$1Bezpłatna konsultacja lub trening wdrożeniowy 99 zł | KB Motion$2', $html, 1 );
	$choice = '<div class="kbs-field kbs-field--full"><fieldset><legend>Na start wybieram</legend><div class="kbs-chips"><label class="kbs-chip"><input type="radio" name="start_option" value="Bezpłatna konsultacja" checked><span>Bezpłatna konsultacja</span></label><label class="kbs-chip"><input type="radio" name="start_option" value="Konsultacja + trening wdrożeniowy 99 zł"><span>Konsultacja + trening wdrożeniowy 99 zł</span></label></div></fieldset></div>';
	return strtr( $html, array(
		'Sesja startowa w KB Motion: 60 minut z trenerem: rozmowa, pierwszy trening, a po treningu konkretny plan działania.' => 'Zacznij od bezpłatnej konsultacji z trenerem albo od razu umów konsultację z treningiem wdrożeniowym za 99 zł.',
		'data-cta="hero">Zarezerwuj Sesję startową</a>' => 'data-cta="hero">Umów konsultację</a>',
		'<a class="kbs-btn kbs-btn--ghost" href="#jak-wyglada">Jak wygląda sesja</a>' => '<a class="kbs-btn kbs-btn--ghost" href="#jak-wyglada">Jak zaczynamy</a>',
		'>Jak wygląda Sesja startowa</p>' => '>Jak zaczynamy</p>',
		'<p>Zaczynamy od jednej sesji, a nie od pakietu. Po niej wiesz,' => '<p>Zaczynasz od bezpłatnej konsultacji albo od razu od konsultacji z treningiem wdrożeniowym za 99 zł, a nie od pakietu. Potem wiesz,',
		'<h3>Rozmowa</h3><p>Cel, zdrowie, dawne kontuzje i to, ile masz czasu w tygodniu.</p>' => '<h3>Bezpłatna konsultacja</h3><p>Rozmowa o celu i zdrowiu, w tym o dawnych kontuzjach, a na koniec propozycja możliwych opcji. Za rozmowę nic nie płacisz.</p>',
		'<span class="kbs-steps__time">ok. 45 min</span><h3>Pierwszy trening</h3><p>Dopasowany do Twojego poziomu.</p>' => '<span class="kbs-steps__time">ok. 45 min · 99 zł</span><h3>Trening wdrożeniowy</h3><p>Dopasowany do Twojego poziomu. Możesz go zrobić od razu po konsultacji, razem za 99 zł.</p>',
		'<h3>Co po sesji? Start 30 dni</h3>' => '<h3>Co dalej? Start 30 dni</h3>',
		'Większość osób przychodzi na Sesję startową po przerwie' => 'Większość osób przychodzi na konsultację po przerwie',
		'<summary>Co dostanę po sesji?</summary>' => '<summary>Co dostanę po treningu wdrożeniowym?</summary>',
		'<p>Nie. Sesja startowa to jednorazowe 99 zł.</p>' => '<p>Nie. Konsultacja jest bezpłatna, a konsultacja z treningiem wdrożeniowym to jednorazowe 99 zł.</p>',
		'Przed sesją wyślemy SMS z instrukcją wejścia na kod QR.' => 'Przed spotkaniem wyślemy SMS z instrukcją, jak wejść do studia.',
		'Przed sesją wyślemy SMS' => 'Przed spotkaniem wyślemy SMS',
		'<li><strong>Kod QR</strong><span>wejście z aplikacji, bez recepcji</span></li>' => '<li><strong>Bez recepcji</strong><span>kameralnie, bez tłumów</span></li>',
		// Tomasz 27.12.2026: no promise to call back the same day.
		'Bez karnetu i bez zobowiązań. Oddzwonimy tego samego dnia.' => 'Bez karnetu i bez zobowiązań.',
		'Oddzwonimy tego samego dnia i zaproponujemy dwa terminy. Jeśli zgłoszenie przyjdzie późnym wieczorem, zadzwonimy następnego dnia rano.' => 'Oddzwonimy i zaproponujemy dwa terminy.',
		'#9a7a3e' => '#85662a', // Audit 19.12.2026: gold text on sand/paper had 3.5:1, needs 4.5:1.
		'<p class="kbs-eyebrow">Zapis na Sesję startową</p>' => '<p class="kbs-eyebrow">Zapis na konsultację</p>',
		'<h3>Zarezerwuj Sesję startową</h3>' => '<h3>Umów konsultację</h3>',
		'<div class="kbs-field kbs-field--full"><label for="kbs-goal">' => $choice . '<div class="kbs-field kbs-field--full"><label for="kbs-goal">',
		'<label class="kbs-chip"><input type="radio" name="when" value="Wieczorem" id="kbs-when-3"><span>Wieczorem</span></label>
                </div>
              </fieldset>
            </div>' => '<label class="kbs-chip"><input type="radio" name="when" value="Wieczorem" id="kbs-when-3"><span>Wieczorem</span></label>
                </div>
              </fieldset>
            </div>' . kbm_start_trainer_field(),
		'<button class="kbs-btn" type="submit">Zarezerwuj Sesję startową</button>' => '<button class="kbs-btn" type="submit">Umów konsultację</button>',
		'w celu umówienia Sesji startowej.' => 'w celu umówienia konsultacji.',
		'<p><b>Sesja startowa 99 zł</b><br>60 min · plan po treningu</p>' => '<p><b>Konsultacja 0 zł</b><br>albo z treningiem wdrożeniowym 99 zł</p>',
	) );
}

/* Trainer preference (Tomasz, 4.12.2026): woman / man / no preference, or a specific trainer. */
function kbm_start_trainer_names() {
	$names = array();
	foreach ( get_posts( array( 'post_type' => 'kbm_trainer', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) {
		if ( (int) get_post_meta( $p->ID, '_kbm_price', true ) > 0 ) {
			$names[] = $p->post_title;
		}
	}
	return $names;
}

function kbm_start_trainer_field() {
	$opts = '<option value="">Dowolny, dobierzcie za mnie</option>';
	foreach ( kbm_start_trainer_names() as $n ) {
		$opts .= '<option>' . esc_html( $n ) . '</option>';
	}
	return "\n            " . '<div class="kbs-field kbs-field--full"><fieldset><legend>Z kim chcesz trenować?</legend><div class="kbs-chips">'
		. '<label class="kbs-chip"><input type="radio" name="trainer_pref" value="Obojętne" checked><span>Obojętne</span></label>'
		. '<label class="kbs-chip"><input type="radio" name="trainer_pref" value="Trenerka (kobieta)"><span>Kobieta</span></label>'
		. '<label class="kbs-chip"><input type="radio" name="trainer_pref" value="Trener (mężczyzna)"><span>Mężczyzna</span></label>'
		. '</div></fieldset></div>'
		. "\n            " . '<div class="kbs-field kbs-field--full"><label for="kbs-trainer">Konkretny trener <span style="font-weight:400;opacity:.75">(opcjonalnie)</span></label><select id="kbs-trainer" name="trainer_name">' . $opts . '</select></div>';
}

/* The landing's form handler (mu-plugin) knows nothing about the choice: add it to the lead and the staff e-mail. */
function kbm_start_offer_posted() {
	$v = isset( $_POST['start_option'] ) ? sanitize_text_field( wp_unslash( $_POST['start_option'] ) ) : '';
	return in_array( $v, kbm_start_offer_choices(), true ) ? $v : '';
}

function kbm_start_trainer_posted() {
	if ( ! isset( $_POST['trainer_pref'] ) && ! isset( $_POST['trainer_name'] ) ) {
		return '';
	}
	$pref = sanitize_text_field( wp_unslash( $_POST['trainer_pref'] ?? '' ) );
	$pref = in_array( $pref, array( 'Obojętne', 'Trenerka (kobieta)', 'Trener (mężczyzna)' ), true ) ? $pref : 'Obojętne';
	$name = sanitize_text_field( wp_unslash( $_POST['trainer_name'] ?? '' ) );
	$name = in_array( $name, kbm_start_trainer_names(), true ) ? $name : '';
	return 'Trener: ' . ( $name ? $name : $pref );
}
add_filter( 'wp_insert_post_data', function ( $data ) {
	$c = kbm_start_offer_posted();
	if ( $c && 'kbm_lead' === ( $data['post_type'] ?? '' ) && false !== strpos( (string) $data['post_title'], '(landing /start)' ) ) {
		$data['post_title']   = str_replace( 'Sesja startowa 99 zł', $c, $data['post_title'] );
		$data['post_content'] = 'Wybór: ' . $c . "\n" . $data['post_content'];
	}
	$tr = kbm_start_trainer_posted();
	if ( $tr && 'kbm_lead' === ( $data['post_type'] ?? '' ) && false !== strpos( (string) $data['post_title'], '(landing /start)' ) && false === strpos( (string) $data['post_content'], $tr ) ) {
		$data['post_content'] = $tr . "\n" . $data['post_content'];
	}
	return $data;
} );
add_filter( 'wp_mail', function ( $args ) {
	$c = kbm_start_offer_posted();
	if ( $c && false !== strpos( (string) ( $args['subject'] ?? '' ), '(landing /start)' ) ) {
		$args['subject'] = str_replace( 'Sesja startowa 99 zł', $c, $args['subject'] );
		$args['message'] = 'Wybór: ' . $c . "\n" . $args['message'];
	}
	$tr = kbm_start_trainer_posted();
	if ( $tr && false !== strpos( (string) ( $args['subject'] ?? '' ), '(landing /start)' ) ) {
		$args['message'] = $tr . "\n" . $args['message'];
	}
	return $args;
} );


/* Owners' phone numbers on /start: a prominent contact card in the sign-up section, a call button in the mobile sticky bar, and the footer. */
function kbm_start_call( $html ) {
	$phones = kbm_phones();
	if ( ! $phones || false !== strpos( $html, 'kbs-call' ) ) {
		return $html;
	}
	$ico  = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>';
	$tels = '';
	$foot = array();
	foreach ( $phones as $ph ) {
		$tels  .= '<a class="kbs-call__tel" href="' . esc_attr( $ph['tel'] ) . '" data-cta="tel" aria-label="' . esc_attr( 'Zadzwoń: ' . $ph['who'] . ', ' . $ph['num'] ) . '">' . $ico . '<span><b>' . esc_html( $ph['who'] ) . ' · trener</b><strong>' . esc_html( $ph['num'] ) . '</strong></span></a>';
		$foot[] = '<a href="' . esc_attr( $ph['tel'] ) . '">' . esc_html( $ph['who'] . ' ' . $ph['num'] ) . '</a>';
	}
	$css = '<style>'
		. '.kbs-call{display:grid;gap:16px;padding:clamp(20px,3vw,28px);border:1.5px solid var(--gold);border-radius:18px;background:linear-gradient(140deg,rgba(200,161,90,.22),rgba(200,161,90,.04) 70%);box-shadow:0 18px 50px rgba(0,0,0,.35);scroll-margin-top:90px}'
		. '.kbs-call__head{display:grid;gap:6px}'
		. '.kbs-call__head .kbs-eyebrow{margin:0}'
		. '.kbs-call__head h3{margin:0;color:#fff;font-family:var(--display);font-weight:600;text-transform:uppercase;font-size:clamp(1.7rem,3.4vw,2.3rem);line-height:1.05;letter-spacing:.01em}'
		. '.kbs-call__head p{margin:0;color:#d8d2c8;font-size:.98rem}'
		. '.kbs-call__tels{display:grid;gap:12px}'
		. '.kbs-call__tel{display:flex;align-items:center;gap:16px;min-height:76px;padding:12px 20px 12px 12px;border-radius:14px;background:var(--gold);color:#111;text-decoration:none;min-width:0;transition:transform .2s var(--ease),background .2s}'
		. '.kbs-call__tel:hover,.kbs-call__tel:focus-visible{background:var(--gold-2);transform:translateY(-2px)}'
		. '.kbs-call__tel:focus-visible{outline:2px solid #fff;outline-offset:3px}'
		. '.kbs-call__tel svg{flex:none;width:22px;height:22px;padding:13px;border-radius:50%;background:#111;color:var(--gold-2);box-sizing:content-box}'
		. '.kbs-call__tel span{display:flex;flex-direction:column;line-height:1.15;min-width:0}'
		. '.kbs-call__tel b{font-size:.74rem;letter-spacing:.16em;text-transform:uppercase;font-weight:700;color:#3d3019}.kbs-call__tel strong{color:#111}'
		. '.kbs-call__tel strong{font-family:var(--display);font-weight:600;font-size:clamp(1.45rem,2.6vw,1.75rem);white-space:nowrap;font-variant-numeric:tabular-nums;letter-spacing:.02em}'
		. '.kbs-sticky__tel{flex:none;display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:50%;border:1.5px solid var(--gold);color:var(--gold-2);margin-left:auto}'
		. '.kbs-sticky__tel svg{width:20px;height:20px}'
		. '.kbs-foot a{white-space:nowrap}'
		. '@media (max-width:380px){.kbs-call__tel{gap:12px;padding-right:14px}.kbs-call__tel strong{font-size:1.3rem}}'
		. '</style>';
	$card = $css . '<div class="kbs-call" id="kontakt"><div class="kbs-call__head"><p class="kbs-eyebrow">Kontakt bezpośredni</p><h3>Masz pytania? Śmiało dzwoń</h3><p>Odbieramy osobiście: Piotr i Tomasz, trenerzy KB Motion. Wolisz, żebyśmy to my zadzwonili? Zostaw numer w formularzu.</p></div><div class="kbs-call__tels">' . $tels . '</div></div>' . "\n        ";
	$html = preg_replace_callback( '#(<section class="kbs-sec" id="zapis">.*?)(<ul class="kbs-promise">)#s', function ( $m ) use ( $card ) {
		return $m[1] . $card . $m[2];
	}, $html, 1 );
	// Mobile sticky bar: a call button that jumps to the contact card.
	$html = str_replace( '<a class="kbs-btn kbs-btn--gold" href="#zapis" data-cta="sticky">Zarezerwuj</a>', '<a class="kbs-sticky__tel" href="#kontakt" data-cta="sticky-tel" aria-label="Zadzwoń do nas: numery telefonów">' . $ico . '</a><a class="kbs-btn kbs-btn--gold" href="#zapis" data-cta="sticky">Zarezerwuj</a>', $html );
	return str_replace( 'ul. Nyska 61A, Wrocław · kontakt@kbmotion.pl</span>', 'ul. Nyska 61A, Wrocław · ' . implode( ' · ', $foot ) . ' · kontakt@kbmotion.pl</span>', $html );
}


/* One-time free entry (gym or group class), claimed in the club app kbmotionapp.pl: own band just before the sign-up section. */
function kbm_start_free_entry( $html ) {
	$anchor = '<section class="kbs-sec" id="zapis">';
	if ( false === strpos( $html, $anchor ) || false !== strpos( $html, 'kbs-free' ) ) {
		return $html;
	}
	$css = '<style>'
		. 'a.kbs-btn--gold,a.kbs-btn--gold:visited,a.kbs-btn--gold:hover{color:#111!important}'
		. '.kbs-free{background:var(--coal);border-top:1px solid var(--line);padding-block:clamp(48px,7vw,80px)}'
		. '.kbs-free__card{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:clamp(18px,3vw,36px);align-items:center;padding:clamp(22px,3.5vw,40px);border:1.5px solid var(--gold);border-radius:22px;background:linear-gradient(135deg,rgba(200,161,90,.2),rgba(200,161,90,.03) 65%)}'
		. '.kbs-free__badge{display:grid;place-items:center;width:clamp(92px,11vw,120px);aspect-ratio:1;border-radius:50%;background:var(--gold);color:#111;font-family:var(--display);font-weight:600;font-size:clamp(1.9rem,3.4vw,2.5rem);line-height:1;text-align:center}'
		. '.kbs-free__badge small{display:block;font-family:var(--body);font-size:.62rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700;margin-top:4px}'
		. '.kbs-free__txt{display:grid;gap:8px;min-width:0}'
		. '.kbs-free__txt .kbs-eyebrow{margin:0}'
		. '.kbs-free__txt h2{margin:0;color:#fff;font-size:clamp(1.7rem,3.4vw,2.6rem);line-height:1.05}'
		. '.kbs-free__txt p{margin:0;color:#d8d2c8;max-width:40em}'
		. '.kbs-free__btns{display:grid;gap:10px;justify-items:stretch}'
		. '.kbs-free__btns .kbs-btn{white-space:nowrap}'
		. '@media (max-width:900px){.kbs-free__card{grid-template-columns:auto minmax(0,1fr)}.kbs-free__btns{grid-column:1/-1;grid-template-columns:repeat(2,minmax(0,1fr))}}'
		. '@media (max-width:560px){.kbs-free__card{grid-template-columns:1fr;text-align:left}.kbs-free__badge{width:84px;font-size:1.7rem}.kbs-free__btns{grid-template-columns:1fr}.kbs-free__btns .kbs-btn{white-space:normal}}'
		. '</style>';
	$band = $css . '<section class="kbs-free" id="darmowe-wejscie" aria-labelledby="kbs-free-h"><div class="kbs-wrap"><div class="kbs-free__card">'
		. '<div class="kbs-free__badge" aria-hidden="true"><span>0 zł<small>wejście</small></span></div>'
		. '<div class="kbs-free__txt"><p class="kbs-eyebrow">Wolisz najpierw sam sprawdzić?</p><h2 id="kbs-free-h">Darmowe wejście na siłownię i zajęcia grupowe</h2>'
		. '<p>Jednorazowe wejście za darmo: potrenuj w strefie siłowej albo przyjdź na zajęcia w małej grupie i zobacz studio na żywo, zanim cokolwiek kupisz. Odbierzesz je online w aplikacji klubowej KB Motion (kbmotionapp.pl).</p></div>'
		. '<div class="kbs-free__btns"><a class="kbs-btn kbs-btn--gold" href="' . esc_url( kbm_free_entry_url() ) . '" target="_blank" rel="noopener" data-cta="free-entry">Odbierz darmowe wejście</a><a class="kbs-btn kbs-btn--ghost" href="#zapis" data-cta="free-entry-consult">Albo umów konsultację</a></div>'
		. '</div></div></section>' . "\n\n  ";
	return str_replace( $anchor, $band . $anchor, $html );
}


/* Mini-group training offer (3–4 people, 75 zł per person): own band just before the sign-up section. */
function kbm_start_mini( $html ) {
	$anchor = '<section class="kbs-sec" id="zapis">';
	if ( false === strpos( $html, $anchor ) || false !== strpos( $html, 'kbs-mini' ) || ! function_exists( 'kbm_mini_signup_url' ) ) {
		return $html;
	}
	$ph  = kbm_phones();
	$css = '<style>'
		. '.kbs-mini{background:#0d0d0d;border-top:1px solid var(--line);padding-block:clamp(48px,7vw,80px)}'
		. '.kbs-mini__grid{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(260px,.85fr);gap:clamp(24px,4vw,56px);align-items:center}'
		. '.kbs-mini__txt h2{margin:.25em 0 .45em;color:#fff;font-size:clamp(1.7rem,3.4vw,2.6rem);line-height:1.05}'
		. '.kbs-mini__txt>p{margin:0 0 1.3em;color:#d8d2c8;max-width:40em}'
		. '.kbs-mini__perks{list-style:none;margin:0;padding:0;display:grid;gap:12px}'
		. '.kbs-mini__perks li{display:flex;gap:12px;align-items:flex-start;color:#d8d2c8;line-height:1.45}'
		. '.kbs-mini__perks b{display:block;color:#fff}'
		. '.kbs-mini__perks li::before{content:"";flex:0 0 10px;height:10px;margin-top:.45em;border-radius:50%;background:var(--gold)}'
		. '.kbs-mini__card{display:grid;gap:6px;padding:clamp(24px,3.5vw,38px);border:1.5px solid var(--gold);border-radius:22px;background:linear-gradient(160deg,rgba(200,161,90,.16),rgba(200,161,90,.03))}'
		. '.kbs-mini__k{margin:0;font-size:.75rem;letter-spacing:.18em;text-transform:uppercase;color:var(--gold);font-weight:700}'
		. '.kbs-mini__price{margin:0;display:flex;align-items:flex-end;gap:8px;line-height:1;color:#fff}'
		. '.kbs-mini__price b{font-family:var(--display);font-size:clamp(3.6rem,7vw,4.8rem);font-weight:600}'
		. '.kbs-mini__price span{display:grid;font-size:1.4rem;font-weight:700;padding-bottom:.4em;color:var(--gold)}'
		. '.kbs-mini__price small{font-size:.8rem;font-weight:500;color:#d8d2c8}'
		. '.kbs-mini__cmp{margin:.2em 0 1em;color:#bdb6aa;font-size:.92rem}'
		. '.kbs-mini__card .kbs-btn{justify-self:stretch;text-align:center;justify-content:center}'
		. '.kbs-mini__tel{justify-self:center;margin-top:6px;color:var(--gold)!important;text-decoration:none;font-size:.92rem}'
		. '@media (max-width:860px){.kbs-mini__grid{grid-template-columns:1fr}}'
		. '</style>';
	$band = $css . '<section class="kbs-mini" id="mini-grupy" aria-labelledby="kbs-mini-h"><div class="kbs-wrap"><div class="kbs-mini__grid">'
		. '<div class="kbs-mini__txt"><p class="kbs-eyebrow">Nowość · treningi w mini grupach</p><h2 id="kbs-mini-h">Trening personalny jest za drogi? Trenuj w mini grupie</h2>'
		. '<p>Zabierz znajomych i trenujmy razem. Trener prowadzi całą grupę i poprawia technikę każdej osoby.</p>'
		. '<ul class="kbs-mini__perks"><li><span><b>Grupy 3–4 osobowe</b>Trener ma czas dla każdego.</span></li>'
		. '<li><span><b>Nie masz ekipy? Nie przejmuj się</b>Zbierzemy grupę za Ciebie, taką, w której poczujesz się komfortowo.</span></li>'
		. '<li><span><b>Prowadzi: trener klubowy</b>Doświadczony trener KB Motion.</span></li></ul></div>'
		. '<div class="kbs-mini__card"><p class="kbs-mini__k">Cena za trening</p><p class="kbs-mini__price"><b>75</b><span>zł<small>/ osoba</small></span></p>'
		. '<p class="kbs-mini__cmp">Trening personalny 1:1 to 150–200 zł</p>'
		. '<a class="kbs-btn kbs-btn--gold" href="' . esc_url( kbm_mini_signup_url() ) . '" data-cta="mini-group">Zapisz się do mini grupy</a>'
		. ( $ph ? '<a class="kbs-mini__tel" href="' . esc_attr( $ph[0]['tel'] ) . '">albo zadzwoń: ' . esc_html( $ph[0]['num'] ) . '</a>' : '' )
		. '</div></div></div></section>' . "\n\n  ";
	return str_replace( $anchor, $band . $anchor, $html );
}

