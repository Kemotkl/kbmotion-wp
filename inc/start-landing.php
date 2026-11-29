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
	return strtr( $html, array(
		'<li><b>99 zł</b>płatne na miejscu</li>' => '<li><b>99 zł</b>za całą sesję: rozmowę i pierwszy trening</li>',
		'pomiary na koniec. Od 1390 zł. Decyzja należy do Ciebie, bez presji na miejscu.</p>' => 'pomiary na koniec. Cena: 1390 zł. Decyzja należy do Ciebie, bez presji na miejscu.</p>',
		'<a class="kbs-btn kbs-btn--ghost" href="#zapis" data-cta="after">Zacznij od sesji</a>' => '<div style="display:flex;flex-wrap:wrap;gap:10px"><a class="kbs-btn kbs-btn--gold" href="' . esc_url( $buy ) . '" data-cta="start30">Kup Start 30 dni</a><a class="kbs-btn kbs-btn--ghost" href="#zapis" data-cta="after">Zacznij od sesji</a></div>',
	) );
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
        <p>Minuta spaceru po KB Motion przy Nyskiej 61A. Zobacz, gdzie odbędzie się Twoja Sesja startowa, zanim przyjdziesz pierwszy raz. Włącz dźwięk, opowiadamy po drodze.</p>
        <ul class="kbs-reel__list">
          <li><b>Sprzęt</b><span>hantle, stojaki, ławki, kettlebelle i skrzynie</span></li>
          <li><b>Przestrzeń</b><span>loftowa sala z cegłą i dużymi oknami</span></li>
          <li><b>Zaplecze</b><span>szatnia i łazienka na miejscu</span></li>
        </ul>
        <div class="kbs-reel__cta">
          <a class="kbs-btn kbs-btn--gold" href="#zapis" data-cta="reel">Zarezerwuj Sesję startową</a>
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
		array( 'Patryk Górecki', 'studio9', 'Sylwetka, trening siłowy, dietetyka · 18 lat doświadczenia' ),
		array( 'Kasia Górecka', 't_b', 'Trening dla kobiet, zdrowe nawyki, siła' ),
		array( 'Gustave Cordonnier', 't_a', 'Sporty walki, kalistenika, trening funkcjonalny' ),
		array( 'Aleksander Przychodzeń', 't_c', 'Trening funkcjonalny, przygotowanie motoryczne' ),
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
.kbs-team__more{margin-top:22px;color:var(--text-2);font-size:.98rem;max-width:44em}
.kbs-team__more a{color:#7a5f2c;font-weight:700;text-decoration:underline;text-underline-offset:3px}
@media (max-width:860px){.kbs .kbs-team{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}}
@media (max-width:480px){.kbs .kbs-team{grid-template-columns:repeat(2,minmax(0,1fr))}.kbs-coach__body{padding:12px 12px 14px}.kbs-coach h3{font-size:1.05rem}.kbs-coach p{font-size:.8rem}}
';
	return str_replace( $css_at, $css_at . $css, $html );
}
