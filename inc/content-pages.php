<?php
/**
 * Page content for the installer. {{img:key}} tokens are replaced with media library URLs.
 * Returns: slug => array( title, content, template, meta description, SEO title ).
 */
defined( 'ABSPATH' ) || exit;

function kbm_cta_html( $buy = 'Kup karnet', $book = 'Umów trening' ) {
	return '<div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="' . esc_url( kbm_app_url( 'app/karnety' ) ) . '">' . $buy . '</a><a class="kbm-btn kbm-btn--ghost" href="/treningi-personalne/#rezerwacja">' . $book . '</a></div>';
}

function kbm_section( $inner, $class = '', $align = 'wide' ) {
	return '<!-- wp:group {"align":"full","className":"kbm-section ' . $class . '","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull kbm-section ' . $class . '">' . "\n"
		. '<!-- wp:group {"align":"' . $align . '","layout":{"type":"default"}} -->' . "\n<div class=\"wp-block-group align" . $align . '">' . $inner . "</div>\n<!-- /wp:group -->\n"
		. "</div>\n<!-- /wp:group -->\n\n";
}

function kbm_html( $html ) {
	return "\n<!-- wp:html -->\n" . $html . "\n<!-- /wp:html -->\n";
}

function kbm_sc( $sc ) {
	return "\n<!-- wp:shortcode -->\n" . $sc . "\n<!-- /wp:shortcode -->\n";
}

function kbm_head( $eyebrow, $title, $lead = '', $center = false, $tag = 'h2' ) {
	return kbm_html( '<div class="kbm-section-head' . ( $center ? ' is-center' : '' ) . ' kbm-reveal"><p class="kbm-eyebrow">' . $eyebrow . '</p><' . $tag . '>' . $title . '</' . $tag . '>' . ( $lead ? '<p class="kbm-lead">' . $lead . '</p>' : '' ) . '</div>' );
}

function kbm_consult_compare_html() {
	return kbm_html( '<div class="kbm-consult" role="group" aria-label="Jak zacząć: konsultacja stacjonarna lub konsultacja z treningiem">'
		. '<div class="kbm-consult__card"><p class="kbm-eyebrow">W studiu, ul. Nyska 61A</p><h3>Konsultacja stacjonarna</h3><p class="kbm-consult__price">0 zł</p><p>Spotkanie z trenerem w studiu: rozmowa o Twoim celu, zdrowiu i dotychczasowych treningach, a przy okazji poznasz salę i sprzęt. Doradzimy, od czego zacząć i jaki karnet lub pakiet wybrać.</p><a class="kbm-btn kbm-btn--ghost" href="/trening-probny/#zapis">Zapisz się bezpłatnie</a></div>'
		. '<div class="kbm-consult__card is-gold"><p class="kbm-eyebrow">Od razu z treningiem</p><h3>Konsultacja + trening</h3><p class="kbm-consult__price">99 zł</p><p>Ok. 70 minut z wybranym trenerem na miejscu: konsultacja, pierwszy trening wdrożeniowy i ocena techniki.</p><a class="kbm-btn kbm-btn--gold" href="' . esc_url( kbm_app_url( 'app/treningi' ) ) . '">Kup za 99 zł</a></div>'
		. '</div>' );
}

function kbm_hero( $img, $eyebrow, $title, $lead, $buttons, $meta = '' ) {
	return '<!-- wp:cover {"url":"' . $img . '","dimRatio":60,"minHeight":88,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","className":"kbm-hero","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left kbm-hero" style="min-height:88vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="' . $img . '" data-object-fit="cover" fetchpriority="high"/><div class="wp-block-cover__inner-container">'
		. '<!-- wp:group {"align":"wide","layout":{"type":"default"}} --><div class="wp-block-group alignwide">'
		. kbm_html( '<p class="kbm-eyebrow">' . $eyebrow . '</p><h1>' . $title . '</h1><p class="kbm-lead">' . $lead . '</p>' . $buttons . ( $meta ? '<div class="kbm-hero__meta">' . $meta . '</div>' : '' ) )
		. '</div><!-- /wp:group -->'
		. "</div></div>\n<!-- /wp:cover -->\n\n";
}

function kbm_pages_content() {
	$p = array();

	/* ---------------- HOME ---------------- */
	$home  = kbm_hero(
		'{{img:hero}}',
		'Wrocław · ul. Nyska 61A',
		'<em>Kameralna</em> siłownia i studio treningu personalnego we Wrocławiu',
		'250 m² bez tłumów i profesjonalni trenerzy. Otwarte codziennie od 6:00 do 23:00.',
		kbm_cta_html( 'Kup karnet', 'Umów trening' ),
		'<span>Darmowe pierwsze wejście</span><span>Treningi personalne od 150 zł</span><span>Otwarte codziennie 6–23</span>'
	);
	$home .= kbm_html( '<div class="kbm-strip alignfull" aria-hidden="true"><div class="kbm-strip__track"><span>Trening personalny</span><span>Redukcja tkanki tłuszczowej</span><span>Przygotowanie motoryczne</span><span>Siła i sylwetka</span><span>Zdrowy kręgosłup</span><span>Zajęcia grupowe</span><span>Trening personalny</span><span>Redukcja tkanki tłuszczowej</span><span>Przygotowanie motoryczne</span><span>Siła i sylwetka</span><span>Zdrowy kręgosłup</span><span>Zajęcia grupowe</span></div></div>' );
	/* Order under the hero (Tomasz 17.12.2026): free entry first, then a button + the personal training section; single entries further down. */
	$home .= kbm_section(
		kbm_sc( '[kbm_free_entry]' )
		. kbm_html( '<div class="kbm-pt-jump"><a class="kbm-btn kbm-btn--gold" href="/treningi-personalne/">Zobacz trening personalny</a></div>' ),
		'is-sand'
	);
	$home .= kbm_section(
		kbm_html( '<div class="kbm-split is-reverse"><div class="kbm-reveal"><p class="kbm-eyebrow">Treningi personalne</p><h2>Efekty bez zgadywania</h2><p class="kbm-lead">Redukcja tkanki tłuszczowej, siła, mobilność albo powrót do formy. Zaczynamy od konsultacji i treningu wdrożeniowego, a potem trener prowadzi Cię krok po kroku.</p><ul class="kbm-checklist"><li>Analiza celu, techniki i możliwości</li><li>Plan treningowy dopasowany do Twojego tygodnia</li><li>Bezpieczeństwo także przy kontuzjach</li><li>Pakiet 10 treningów z wybranym trenerem: 2000 zł</li></ul><div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="/treningi-personalne/">Zacznij od 99 zł</a><a class="kbm-btn kbm-btn--ghost" href="/trening-probny/">Konsultacja stacjonarna 0 zł</a></div></div><div class="kbm-reveal"><img src="' . KBM_URL . 'assets/img/kbmotion-nasi-trenerzy-2.webp" class="kbm-img-square" alt="Nasi trenerzy KB Motion: Piotr, Tomasz, Ula, Kasia, Agata, Patryk, Gustaw, Aleksander i Paweł" loading="lazy" width="1080" height="1080"></div></div>' )
	);
	$home .= kbm_section(
		kbm_head( 'Oferta', 'Co u nas znajdziesz', 'Siłownia czynna codziennie od 6:00 do 23:00, trening personalny, zajęcia w małych grupach i trening dla biegaczy. Wszystko w jednym kameralnym studiu przy Nyskiej 61A.' )
		. kbm_html( function_exists( 'kbm_service_links' ) ? kbm_service_links() : '' )
	);
	$home .= kbm_section(
		kbm_head( 'Dlaczego KB Motion', 'Przestrzeń zaprojektowana<br>dla Twojego komfortu', 'Powstaliśmy z potrzeby stworzenia dyskretnego miejsca dla wymagających mieszkańców Wrocławia. Zamiast przepełnionych sal: spokój, porządek i trener, który zna Twoje cele.' )
		. kbm_html( '<div class="kbm-features">'
			. '<div class="kbm-feature kbm-reveal"><span class="kbm-feature__num">01</span><h3>Profesjonalna kadra</h3><p>Trenerzy personalni, którzy uczą świadomego ruchu, pilnują techniki i układają plan pod Ciebie.</p></div>'
			. '<div class="kbm-feature kbm-reveal"><span class="kbm-feature__num">02</span><h3>Strefa siłowa i sala fitness</h3><p>Sprzęt najwyższej klasy w kameralnej przestrzeni. Zawsze znajdziesz wolne stanowisko.</p></div>'
			. '<div class="kbm-feature kbm-reveal"><span class="kbm-feature__num">03</span><h3>Zapisy w aplikacji</h3><p>Zapisy na zajęcia i karnet w telefonie, w aplikacji klubowej KB Motion. Trenujesz, kiedy chcesz, od 6:00 do 23:00.</p></div>'
			. '<div class="kbm-feature kbm-reveal"><span class="kbm-feature__num">04</span><h3>Prywatność i spokój</h3><p>Elegancja zamiast zgiełku. Skupiasz się na treningu, nie na tłumie dookoła.</p></div>'
			. '</div>' )
	);
	$home .= kbm_section(
		kbm_html( '<div class="kbm-split"><div class="kbm-reveal"><p class="kbm-eyebrow">Studio bez kompromisów</p><h2>Inne podejście<br>do treningu</h2><p class="kbm-lead">Każdy detal wnętrza zaprojektowaliśmy z myślą o estetyce i funkcjonalności. Tu trening jest czasem tylko dla Ciebie.</p><div class="kbm-stats" style="margin:28px 0"><div class="kbm-stat"><b>250 m²</b><span>kameralnej przestrzeni</span></div><div class="kbm-stat"><b>6–23</b><span>otwarte codziennie</span></div><div class="kbm-stat"><b>100%</b><span>komfortu i prywatności</span></div></div>' . kbm_cta_html( 'Zobacz karnety', 'Poznaj trenerów' ) . '</div><div class="kbm-reveal"><img src="{{img:studio2}}" alt="Strefa siłowa w studiu KB Motion we Wrocławiu" loading="lazy" width="900" height="1125"></div></div>' ),
		'is-dark'
	);
	// Fix the second CTA to point at trainers.
	$home = str_replace( '<a class="kbm-btn kbm-btn--ghost" href="/treningi-personalne/#rezerwacja">Poznaj trenerów</a>', '<a class="kbm-btn kbm-btn--ghost" href="/trenerzy/">Poznaj trenerów</a>', $home );
	$home .= kbm_section(
		kbm_head( 'Cennik', 'Wybierz karnet<br>w 30 sekund', 'Bez ukrytych opłat. Kupujesz online w aplikacji klubowej KB Motion, płacisz BLIK-iem lub kartą.', true )
		. kbm_sc( '[kbm_pricing cat="karnety" limit="3"]' )
		. kbm_html( '<p style="text-align:center;margin-top:28px"><a class="kbm-link-arrow" href="/karnety/">Pełny cennik i wejścia jednorazowe</a></p>' ),
		'is-sand'
	);
	$home .= kbm_section( kbm_html( '<div id="bez-karnetu"></div>' ) . kbm_head( 'Bez karnetu', 'Kup pojedyncze wejście', 'Nie potrzebujesz karnetu. Wybierasz, płacisz online i przychodzisz na Nyską 61A.' ) . kbm_sc( '[kbm_quick_buy]' ), '' );
	$home .= kbm_section(
		kbm_head( 'Jak zacząć', 'Trzy kroki do pierwszego treningu', '', true )
		. kbm_html( '<div class="kbm-steps"><div class="kbm-step kbm-reveal"><h3>Wybierz</h3><p>Karnet na siłownię, zajęcia grupowe albo trening z trenerem. Nie wiesz, co wybrać? Zapytaj asystenta w czacie.</p></div><div class="kbm-step kbm-reveal"><h3>Zapłać online</h3><p>BLIK, karta lub szybki przelew. Zajmuje to mniej niż minutę.</p></div><div class="kbm-step kbm-reveal"><h3>Trenuj</h3><p>Aktywujemy karnet, zwykle tego samego dnia, i przychodzisz na Nyską 61A.</p></div></div>' ),
		'is-dark'
	);
	$home .= kbm_section(
		kbm_head( 'Zespół', 'Poznaj naszych trenerów', 'Każdy z nich to ekspert w swojej dziedzinie, z pasją do świadomego ruchu i indywidualnego podejścia.' )
		. kbm_sc( '[kbm_trainers owners="0" limit="4"]' )
		. kbm_html( '<p style="margin-top:28px"><a class="kbm-link-arrow" href="/trenerzy/">Cały zespół</a></p>' )
	);
	$home .= kbm_sc( '[kbm_if_reviews]' . kbm_section( kbm_head( 'Opinie', 'Co mówią klubowicze', '', true ) . '[kbm_reviews]', 'is-sand' ) . '[/kbm_if_reviews]' );
	$home .= kbm_section(
		kbm_head( 'Galeria', 'Zajrzyj do środka' )
		. kbm_html( '<div class="kbm-gallery"><figure><img src="{{img:studio1}}" alt="Wnętrze studia KB Motion" loading="lazy"></figure><figure><img src="{{img:g_dumbbells}}" alt="Hantle i ławki w strefie siłowej KB Motion" loading="lazy"></figure><figure><img src="{{img:g_functional}}" alt="Strefa treningu funkcjonalnego w KB Motion" loading="lazy"></figure><figure><img src="{{img:studio6}}" alt="Strefa treningowa KB Motion" loading="lazy"></figure><figure><img src="{{img:studio7}}" alt="Detale wnętrza KB Motion" loading="lazy"></figure><figure><img src="{{img:g_rack}}" alt="Klatka do przysiadów z talerzami w strefie siłowej KB Motion" loading="lazy"></figure></div><p style="margin-top:24px"><a class="kbm-link-arrow" href="/galeria/">Więcej zdjęć</a></p>' )
	);
	$home .= kbm_section(
		kbm_head( 'FAQ', 'Najczęstsze pytania', '', true )
		. kbm_html( '<div style="max-width:820px;margin:0 auto">' ) . kbm_sc( '[kbm_faq set="ogolne,karnety"]' ) . kbm_html( '</div>' ),
		'is-sand'
	);
	$home .= kbm_section(
		kbm_html( '<div class="kbm-split"><div><p class="kbm-eyebrow">Kontakt i dojazd</p><h2>Wpadnij na Nyską 61A</h2>' ) . kbm_sc( '[kbm_contact]' ) . kbm_html( '<div class="kbm-btn-row" style="margin-top:24px"><a class="kbm-btn kbm-btn--gold" href="/kontakt/">Napisz do nas</a><a class="kbm-btn kbm-btn--ghost" href="#czat">Zapytaj asystenta</a></div></div><div>' ) . kbm_sc( '[kbm_map]' ) . kbm_html( '</div></div>' ),
		'is-dark'
	);
	$home .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['strona-glowna'] = array( 'Strona główna', $home, 'page-landing', 'Kameralne studio treningu personalnego na Nyskiej 61A (Krzyki, przy Gaju i Tarnogaju). Trener personalny od 150 zł, pierwszy trening 99 zł. Otwarte 6–23.', 'Studio treningu personalnego Wrocław Krzyki | KB Motion' );

	/* ---------------- KARNETY ---------------- */
	$k  = kbm_section(
		kbm_head( 'Wybierz karnet i zacznij jeszcze dziś', 'Cennik i karnety KB Motion', 'Kupujesz online w trzech krokach. Po płatności aktywujemy karnet i trenujesz codziennie od 6:00 do 23:00.', false, 'h1' )
		. kbm_sc( '[kbm_pricing cat="karnety"]' ),
		'is-sand'
	);
	$k .= kbm_section( kbm_html( '<div id="bez-karnetu"></div>' ) . kbm_head( 'Bez karnetu', 'Kup pojedyncze wejście' ) . kbm_sc( '[kbm_quick_buy]' ) );
	$k .= kbm_section( kbm_sc( '[kbm_free_entry]' ), 'is-sand' );
	$k .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$k .= kbm_section(
		kbm_html( '<div class="kbm-inline-cta" style="margin:0"><p class="kbm-eyebrow">Trenujesz z trenerem?</p><h2>Treningi personalne od 150 zł</h2><p>Konsultacja stacjonarna w studiu jest bezpłatna. Konsultacja z pierwszym treningiem w studiu kosztuje 99 zł. Trening z wybranym trenerem kosztuje 200 zł. Trening za 150 zł i pakiet 10 treningów za 1500 zł są z trenerem klubowym, którego dobiera klub. Do treningów potrzebny jest karnet, najlepiej Siłownia z trenerem.</p><div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="/treningi-personalne/">Zobacz treningi personalne</a><a class="kbm-btn kbm-btn--ghost" href="/trening-probny/">Konsultacja stacjonarna 0 zł</a></div></div>' )
	);
	$k .= kbm_section( kbm_sc( '[kbm_mini]' ), 'is-sand' );
	$k .= kbm_section(
		kbm_head( 'Pytania o karnety', 'Wszystko, co warto wiedzieć' ) . kbm_sc( '[kbm_faq set="karnety"]' )
		. kbm_html( '<p style="margin-top:28px">Prowadzisz własnych podopiecznych? Sprawdź <a href="#dla-trenerow">karnet trenerski</a>.</p>' )
	);
	$k .= kbm_section(
		kbm_html( '<div id="dla-trenerow"></div>' ) . kbm_head( 'Dla trenerów', 'Prowadź treningi w KB Motion', 'Karnet trenerski pozwala prowadzić treningi personalne z własnymi podopiecznymi na terenie studia.' ) . kbm_sc( '[kbm_pricing cat="dla-trenerow"]' ),
		'is-dark'
	);
	$k .= kbm_section( kbm_sc( '[kbm_call]' ), 'is-tight' );
	$p['karnety'] = array( 'Karnety i cennik', $k, 'page-landing', 'Cennik KB Motion: siłownia od 369 zł/mies., z trenerem 219 zł, zajęcia od 149 zł, wejście 45–49 zł, trening personalny od 150 zł.', 'Cennik i karnety – siłownia i treningi Wrocław | KB Motion' );

	/* ---------------- TRENINGI PERSONALNE ---------------- */
	$t  = kbm_hero(
		'{{img:studio3}}',
		'Treningi personalne Wrocław',
		'Trener personalny we Wrocławiu, <em>który zna Cię z imienia</em>',
		'Redukcja tkanki tłuszczowej, budowa siły, przygotowanie motoryczne i zdrowy kręgosłup. Indywidualny plan, pełna uwaga trenera i kameralne warunki.',
		'<div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="#pakiety">Zobacz ceny</a><a class="kbm-btn kbm-btn--ghost" href="#rezerwacja">Zarezerwuj trenera</a></div>',
		'<span>Pierwszy trening + konsultacja 99 zł</span><span>Trening z wybranym trenerem 200 zł</span><span>Trener klubowy 150 zł (dobiera klub)</span><span>Pakiet 10 treningów z wybranym trenerem 2000 zł</span><span>Pakiet 10 treningów 1500 zł (trenera dobiera klub)</span><span>Trening dla dwóch osób 250 zł</span><span>Rodzic + dziecko 200 zł</span>'
	);
	$t .= kbm_section(
		kbm_head( 'Dla kogo', 'Z czym przychodzą do nas klienci' )
		. kbm_html( '<div class="kbm-features"><div class="kbm-feature kbm-reveal"><h3>Redukcja tkanki tłuszczowej</h3><p>Trening i nawyki, które da się utrzymać. Bez głodówek i cudownych diet.</p></div><div class="kbm-feature kbm-reveal"><h3>Siła i sylwetka</h3><p>Progresja oparta na technice. Wiesz, co robisz i dlaczego.</p></div><div class="kbm-feature kbm-reveal"><h3>Przygotowanie motoryczne</h3><p>Szybkość, moc i sprawność dla sportowców amatorów i zawodników.</p></div><div class="kbm-feature kbm-reveal"><h3>Zdrowy kręgosłup</h3><p>Mobilność, stabilizacja i bezpieczny powrót do ruchu po przerwie lub kontuzji.</p></div></div>' )
	);
	$t .= kbm_section(
		kbm_html( '<div id="pakiety"></div>' ) . kbm_head( 'Cennik', 'Wybierz, jak chcesz zacząć', 'Cena treningu zależy od trenera. Trening dla dwóch osób kosztuje 250 zł, a trening rodzica z dzieckiem (7–15 lat) 200 zł. Płacisz online, a termin ustalamy telefonicznie w ciągu jednego dnia roboczego.', true )
		. kbm_sc( '[kbm_pricing cat="treningi-personalne"]' ),
		'is-sand'
	);
	$t .= kbm_section( kbm_sc( '[kbm_mini]' ) );
	$t .= kbm_section(
		kbm_head( 'Jak pracujemy', 'Od pierwszej rozmowy do efektów', '', true )
		. kbm_html( '<div class="kbm-steps"><div class="kbm-step"><h3>Konsultacja</h3><p>Poznajemy Twój cel, historię treningową i zdrowie (ankieta PAR-Q). W studiu: sama rozmowa za darmo albo razem z pierwszym treningiem za 99 zł.</p></div><div class="kbm-step"><h3>Trening wdrożeniowy</h3><p>Sprawdzamy technikę i możliwości.</p></div><div class="kbm-step"><h3>Regularna praca</h3><p>Trener pilnuje progresji, techniki i motywacji. Ty widzisz efekty.</p></div></div>' ) . kbm_consult_compare_html(),
		'is-dark'
	);
	$t .= kbm_section(
		kbm_html( '<div class="kbm-split"><div><div id="rezerwacja"></div><p class="kbm-eyebrow">Rezerwacja trenera</p><h2>Zarezerwuj trening</h2><p class="kbm-lead">Wybierz trenera i porę, a my oddzwonimy z konkretnym terminem. Zwykle odpowiadamy w ciągu kilku godzin.</p><p>Wolisz od razu zapłacić? <a href="' . esc_url( kbm_app_url( 'app/treningi' ) ) . '">Kup trening online</a>.</p>' ) . kbm_sc( '[kbm_call variant="inline"]' ) . kbm_html( '</div><div>' ) . kbm_sc( '[kbm_form type="trainer"]' ) . kbm_html( '</div></div>' )
	);
	$t .= kbm_section(
		kbm_head( 'Zespół', 'Nasi trenerzy' ) . kbm_sc( '[kbm_trainers]' ),
		'is-sand'
	);
	$t .= kbm_section( kbm_head( 'FAQ', 'Pytania o treningi personalne' ) . kbm_sc( '[kbm_faq set="treningi"]' ) );
	$t .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['treningi-personalne'] = array( 'Treningi personalne', $t, 'page-landing', 'Trening personalny przy Nyskiej 61A: z wybranym trenerem 200 zł, z trenerem klubowym 150 zł. Start: konsultacja w studiu 0 zł, z treningiem 99 zł. Pakiety.', 'Trener personalny Wrocław Krzyki – od 150 zł | KB Motion' );

	/* ---------------- TRENERZY ---------------- */
	$tr  = kbm_section(
		kbm_head( 'Profesjonalna kadra. Świadomy ruch.', 'Trenerzy KB Motion', 'Wierzymy, że świadomy ruch to klucz do trwałego zdrowia, komfortu i pełnej swobody w każdym aspekcie życia.', false, 'h1' )
		. kbm_sc( '[kbm_trainers]' ),
		'is-dark'
	);
	$tr .= kbm_section( kbm_sc( '[kbm_call]' ), 'is-sand is-tight' );
	$tr .= kbm_section( kbm_html( '<div class="kbm-inline-cta" style="margin:0"><p class="kbm-eyebrow">Gotów na zmianę?</p><h2>Umów pierwszą konsultację</h2><p>Konsultacja stacjonarna w studiu jest bezpłatna. Konsultacja z pierwszym treningiem w studiu kosztuje 99 zł. Wspólnie z trenerem stworzysz plan dopasowany do Twojego celu i kalendarza.</p><div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="/trening-probny/">Konsultacja stacjonarna 0 zł</a><a class="kbm-btn kbm-btn--ghost" href="/treningi-personalne/#rezerwacja">Zarezerwuj trenera</a></div></div>' ) );
	$tr .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['trenerzy'] = array( 'Trenerzy', $tr, 'page-landing', 'Poznaj trenerów KB Motion: doświadczenie, kwalifikacje, specjalizacje i ceny. Wybierz trenera i umów pierwszy trening na Nyskiej 61A.', 'Trenerzy personalni Wrocław – kadra KB Motion' );

	/* ---------------- GRAFIK ---------------- */
	$g  = kbm_section(
		kbm_head( 'Zajęcia grupowe · ul. Nyska 61A', 'Grafik zajęć grupowych', 'Od poniedziałku do piątku, rano i wieczorem. Wszystkie zajęcia w mini grupach, z trenerem, który zna każdego uczestnika, i z miejscem, które rezerwujesz w aplikacji. Na zajęcia wchodzisz z karnetem na 4 lub 8 wejść albo z wejściem jednorazowym.', false, 'h1' )
		. kbm_sc( '[kbm_schedule]' )
		. kbm_html( '<p style="margin-top:24px">Grafik pokazuje stały plan tygodnia. Wolne miejsca i ewentualne zmiany sprawdzisz w aplikacji klubowej. Opisy zajęć, ceny i zasady zapisów znajdziesz na stronie <a href="/zajecia-grupowe/">zajęcia grupowe</a>.</p>' ),
		'is-sand'
	);
	$g .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$g .= kbm_section( kbm_head( 'Karnety na zajęcia', 'Wybierz pakiet wejść' ) . kbm_sc( '[kbm_pricing cat="karnety" ids="{{prod:zajecia-grupowe}},{{prod:wejscie-jednorazowe}}"]' ) );
	$p['grafik-zajec'] = array( 'Grafik zajęć', $g, 'page-landing', 'Aktualny grafik zajęć KB Motion: dni, godziny i prowadzący. Zapisy w aplikacji, małe grupy, studio przy Nyskiej 61A na Krzykach.', 'Grafik zajęć grupowych – KB Motion Wrocław, Nyska 61A' );

	/* ---------------- BUFET ---------------- */
	$b  = kbm_section(
		kbm_head( 'Bufet KB Motion', 'Bufet: woda, kawa, odżywki', 'Zamów online i odbierz w studiu albo kup na miejscu. Odżywki i suplementy KFD, kawa, napoje i ręczniki KB Motion.', false, 'h1' )
		. kbm_html( '<ul class="kbm-bufet-cats"><li><a href="/kategoria-produktu/bufet/napoje/">Napoje</a></li><li><a href="/kategoria-produktu/bufet/kawa/">Kawa</a></li><li><a href="/kategoria-produktu/bufet/suplementy/">Odżywki i suplementy</a></li><li><a href="/kategoria-produktu/bufet/akcesoria/">Akcesoria</a></li></ul>' )
		. kbm_sc( '[products category="bufet" columns="4" limit="40" orderby="menu_order" order="ASC"]' ),
		'is-sand'
	);
	$b .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['bufet'] = array( 'Bufet', $b, 'page-landing', 'Woda, kawa, odżywki KFD i ręczniki KB Motion. Zamów online i odbierz w studiu przy Nyskiej 61A.', 'Bufet i odżywki KFD – KB Motion Wrocław' );

	/* ---------------- O NAS ---------------- */
	$o  = kbm_hero(
		'{{img:studio1}}',
		'Elegancja i spokój zamiast zgiełku',
		'O <em>KB Motion</em>',
		'KB Motion powstało z potrzeby stworzenia dyskretnego miejsca dla wymagających mieszkańców Wrocławia. Zamiast przepełnionych sal proponujemy kameralną atmosferę, w której skupiasz się wyłącznie na swoich celach.',
		kbm_cta_html( 'Zobacz karnety', 'Umów trening' )
	);
	$o .= kbm_section(
		kbm_html( '<div class="kbm-split"><div><p class="kbm-eyebrow">Nasze credo</p><h2>Świadomy ruch to klucz do zdrowia</h2><p class="kbm-lead">Wierzymy, że świadomy ruch to klucz do trwałego zdrowia, komfortu i pełnej swobody w każdym aspekcie życia.</p><p>Każdy detal wnętrza zaprojektowaliśmy z myślą o estetyce i funkcjonalności: 250 m² przemyślanej przestrzeni, strefa siłowa i sala fitness.</p><ul class="kbm-checklist"><li>Kameralna przestrzeń bez tłumów</li><li>Profesjonalna opieka trenerska</li><li>Otwarte codziennie od 6:00 do 23:00</li></ul></div><div><img src="{{img:studio2}}" alt="Studio KB Motion – strefa siłowa" loading="lazy"></div></div>' )
	);
	$o .= kbm_section(
		kbm_html( '<div class="kbm-stats"><div class="kbm-stat"><b>250 m²</b><span>przestrzeni treningowej</span></div><div class="kbm-stat"><b>17 h</b><span>dziennie otwarte, 7 dni w tygodniu</span></div><div class="kbm-stat"><b>1:1</b><span>pełna uwaga trenera</span></div></div>' ),
		'is-dark'
	);
	$o .= kbm_section( kbm_head( 'Zespół', 'Ludzie KB Motion' ) . kbm_sc( '[kbm_trainers limit="8"]' ) );
	$o .= kbm_section( kbm_sc( '[kbm_call]' ), 'is-sand is-tight' );
	$o .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['o-nas'] = array( 'O nas', $o, 'page-landing', 'KB Motion to kameralne studio treningowe: 250 m² na Krzykach: siłownia, sala fitness, trening personalny.', 'O nas – kameralne studio treningowe we Wrocławiu | KB Motion' );

	/* ---------------- GALERIA ---------------- */
	$gal  = kbm_section(
		kbm_head( 'Galeria', 'Zobacz studio', '250 m² przemyślanej przestrzeni: strefa siłowa, sala fitness i detale, o które zadbaliśmy.', false, 'h1' )
		. kbm_html( '<div class="kbm-gallery kbm-gallery--full"><figure><img src="{{img:hero}}" alt="Studio KB Motion" loading="lazy"></figure><figure><img src="{{img:studio1}}" alt="Wnętrze KB Motion" loading="lazy"></figure><figure><img src="{{img:studio2}}" alt="Strefa siłowa" loading="lazy"></figure><figure><img src="{{img:studio3}}" alt="Stanowisko treningowe" loading="lazy"></figure><figure><img src="{{img:studio4}}" alt="Sprzęt KB Motion" loading="lazy"></figure><figure><img src="{{img:studio5}}" alt="Sala fitness" loading="lazy"></figure><figure><img src="{{img:studio6}}" alt="Strefa treningowa" loading="lazy"></figure><figure><img src="{{img:studio7}}" alt="Detale wnętrza" loading="lazy"></figure><figure><img src="{{img:g_dumbbells}}" alt="Hantle i ławki w strefie wolnych ciężarów" loading="lazy"></figure><figure><img src="{{img:g_rack}}" alt="Klatka do przysiadów z talerzami" loading="lazy"></figure><figure><img src="{{img:g_plates}}" alt="Talerze olimpijskie PROUD" loading="lazy"></figure><figure><img src="{{img:g_functional}}" alt="Strefa funkcjonalna z torem sprinterskim" loading="lazy"></figure><figure><img src="{{img:g_sled}}" alt="Sanki treningowe i lina do battle rope" loading="lazy"></figure><figure><img src="{{img:g_boxes}}" alt="Skrzynie plyometryczne i gumy oporowe" loading="lazy"></figure><figure><img src="{{img:g_balls}}" alt="Piłki lekarskie i worki treningowe" loading="lazy"></figure></div>' )
	);
	$gal .= kbm_section( kbm_html( '<div class="kbm-inline-cta" style="margin:0"><h2>Zobacz to na żywo</h2><p>Przyjdź na konsultację z pierwszym treningiem w studiu (99 zł) albo zacznij od bezpłatnej konsultacji stacjonarnej.</p>' . kbm_cta_html( 'Kup karnet', 'Umów trening' ) . '</div>' ) );
	$p['galeria'] = array( 'Galeria', $gal, 'page-landing', 'Zobacz wnętrze KB Motion przy Nyskiej 61A: strefa siłowa, sala fitness, sprzęt i wejście. Pierwsze wejście na siłownię lub zajęcia jest darmowe.', 'Zdjęcia studia KB Motion – siłownia na Krzykach' );

	/* ---------------- KONTAKT ---------------- */
	$c  = kbm_section(
		kbm_html( '<div class="kbm-split" style="align-items:start"><div><p class="kbm-eyebrow">Dyskretna przestrzeń treningowa</p><h1>Kontakt i dojazd: ul. Nyska 61A, Wrocław</h1><p class="kbm-lead">Kameralne studio we Wrocławiu z dedykowaną opieką trenerską, otwarte codziennie od 6:00 do 23:00.</p>' ) . kbm_sc( '[kbm_contact]' ) . kbm_html( '<p style="margin-top:20px">Masz szybkie pytanie? <a href="#czat">Zapytaj asystenta</a> – odpowiada od razu.</p></div><div id="formularz"><h2 style="font-size:1.6rem">Zadaj pytanie zespołowi</h2>' ) . kbm_sc( '[kbm_form type="contact"]' ) . kbm_html( '</div></div>' ),
		'is-sand'
	);
	$c .= kbm_section(
		kbm_head( 'Dojazd', 'Jak dojechać na Nyską 61A', 'Studio KB Motion działa przy ul. Nyskiej 61A, 50-505 Wrocław, na Krzykach (Tarnogaj), blisko Hub, Gaju i Borku. Najszybszą trasę komunikacją miejską, samochodem, rowerem lub pieszo wyznaczysz z Twojego adresu przyciskiem „Wyznacz trasę”.' )
		. kbm_sc( '[kbm_map]' ),
		'is-tight'
	);
	$c .= kbm_section(
		kbm_head( 'Wejście', 'Jak wejść do studia' )
		. kbm_html( '<div class="kbm-steps"><div class="kbm-step kbm-reveal"><h3>Masz karnet</h3><p>Przychodzisz, kiedy Ci pasuje, codziennie od 6:00 do 23:00. Recepcji nie ma, więc nie czekasz w kolejce.</p></div><div class="kbm-step kbm-reveal"><h3>Nie masz karnetu</h3><p>Kup <a href="/karnety/">karnet albo wejście jednorazowe</a> online. Pierwsze, jednorazowe wejście na siłownię albo zajęcia grupowe jest darmowe: <a href="' . esc_url( kbm_free_entry_url() ) . '" target="_blank" rel="noopener">odbierz je online</a> (karnet „Siłownia” albo „Zajęcia grupowe” w cenie 0 zł).</p></div><div class="kbm-step kbm-reveal"><h3>Drzwi się nie otwierają</h3><p>Zajrzyj do <a href="/instrukcja/">instrukcji wejścia</a>: zamówisz tam jednorazowy kod albo zadzwonisz do nas.</p></div></div>' ),
		'is-sand'
	);
	$c .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['kontakt'] = array( 'Kontakt', $c, 'page-landing', 'KB Motion, ul. Nyska 61A, 50-505 Wrocław (Krzyki, Tarnogaj). Czynne codziennie 6–23. Telefon, e-mail, mapa i wskazówki dojazdu.', 'Kontakt i dojazd – KB Motion, Nyska 61A Wrocław' );

	/* ---------------- INSTRUKCJA WEJŚCIA ---------------- */
	$in  = kbm_section(
		kbm_html( '<div class="kbm-entry">'
			. '<header class="kbm-entry__head"><p class="kbm-eyebrow">ul. Nyska 61A · 6:00–23:00</p><h1>Instrukcja wejścia</h1></header>'
			. '<h2 class="kbm-entry__title">Drzwi są zamknięte?</h2><p class="kbm-entry__sub">Masz dwie możliwości:</p>'
			. '<ol class="kbm-entry__opts">'
			. '<li class="kbm-entry__opt is-gold"><span class="kbm-entry__num" aria-hidden="true">1</span><h3>Zamów jednorazową wejściówkę</h3><p>Kup wejściówkę online w aplikacji klubowej KB Motion, a otrzymasz jednorazowy kod dostępu do studia.</p><a class="kbm-btn kbm-btn--gold kbm-entry__cta" href="#wejsciowka"><svg class="kbm-entry__ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5zm6 0v2h2V7zm0 4v2h2v-2zm0 4v2h2v-2z"/></svg>Zamów wejściówkę</a></li>'
			. '<li class="kbm-entry__opt"><span class="kbm-entry__num" aria-hidden="true">2</span><h3>Zadzwoń do nas</h3><p>Zadzwoń pod jeden z numerów, a pomożemy Ci wejść.</p><div class="kbm-entry__phones">'
			. '<a class="kbm-entry__tel" href="tel:+48606398142"><svg class="kbm-entry__ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg><span><b>Piotr</b><span>+48 606 398 142</span></span></a>'
			. '<a class="kbm-entry__tel" href="tel:+48517322649"><svg class="kbm-entry__ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg><span><b>Tomasz</b><span>+48 517 322 649</span></span></a>'
			. '</div></li>'
			. '</ol></div>' ),
		'is-sand kbm-entry-sec'
	);
	$in .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$in .= kbm_section(
		kbm_html( '<div id="wejsciowka" class="kbm-entry-anchor"></div>' ) . kbm_head( 'Jednorazowa wejściówka', 'Zamów wejściówkę', 'Po opłaceniu zamówienia otrzymasz jednorazowy kod dostępu.', true )
		. kbm_html( '<div class="kbm-entry-buy">' ) . kbm_sc( '[kbm_pricing cat="karnety" ids="{{prod:wejscie-jednorazowe}}"]' ) . kbm_html( '</div>' ),
		'kbm-entry-sec'
	);
	$p['instrukcja'] = array( 'Instrukcja wejścia', $in, 'page-landing', 'Jak wejść do studia KB Motion przy ul. Nyskiej 61A. Studio zamknięte? Zamów jednorazową wejściówkę z kodem albo zadzwoń.', 'Instrukcja wejścia – KB Motion Wrocław, Nyska 61A' );

	/* ---------------- TRENING PRÓBNY ---------------- */
	$tp  = kbm_section(
		kbm_html( '<div class="kbm-split" style="align-items:start"><div><p class="kbm-eyebrow">Bez zobowiązań</p><h1>Bezpłatna konsultacja z trenerem</h1><p class="kbm-lead">Przyjdź do studia przy ul. Nyskiej 61A i porozmawiaj z trenerem o swoim celu. Konsultacja stacjonarna jest <strong>bezpłatna</strong>. Konsultacja razem z pierwszym treningiem kosztuje <strong>99 zł</strong>.</p><ul class="kbm-checklist"><li>Rozmowa o celu, zdrowiu i dotychczasowych treningach</li><li>Wskazówki, od czego zacząć</li><li>Rekomendacja karnetu lub pakietu treningów</li><li>Zero presji i zobowiązań</li></ul><p>Chcesz od razu potrenować w studiu? Wybierz <a href="/treningi-personalne/#pakiety">konsultację z treningiem wdrożeniowym za 99 zł</a>.</p>' ) . kbm_sc( '[kbm_call variant="inline"]' ) . kbm_html( '</div><div id="zapis"><h2 style="font-size:1.6rem">Zapisz się na konsultację stacjonarną</h2>' ) . kbm_sc( '[kbm_form type="trial"]' ) . kbm_html( '</div></div>' ) . kbm_html( '<h2 style="margin-top:56px">Sama rozmowa czy od razu trening?</h2>' ) . kbm_consult_compare_html()
	);
	$tp .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['trening-probny'] = array( 'Bezpłatna konsultacja stacjonarna', $tp, 'page-landing', 'Bezpłatna konsultacja stacjonarna z trenerem KB Motion albo konsultacja z pierwszym treningiem w studiu na Krzykach za 99 zł.', 'Darmowa konsultacja z trenerem – Wrocław | KB Motion' );

	/* ---------------- MINI GRUPY (Tomasz 19.12.2026: own sign-up form) ---------------- */
	$mg  = kbm_section(
		kbm_html( '<div class="kbm-split" style="align-items:start"><div><p class="kbm-eyebrow">Treningi w mini grupach · 75 zł / osoba</p><h1>Zapis do mini grupy</h1><p class="kbm-lead">Trenuj z trenerem w grupie 3–4 osób. Przyjdź ze znajomymi albo zapisz się sam(a), a my dobierzemy Ci grupę. Jakość treningu personalnego, za mniejsze pieniądze.</p><ul class="kbm-checklist"><li>Grupy 3–4 osobowe, trener ma czas dla każdego</li><li>75 zł za trening od osoby (trening 1:1 to 150–200 zł)</li><li>Prowadzi trener klubowy, trenera dobiera klub</li><li>Nie masz ekipy? Zbierzemy grupę za Ciebie</li><li>Oddzwonimy w ciągu jednego dnia roboczego</li></ul>' ) . kbm_sc( '[kbm_call variant="inline"]' ) . kbm_html( '</div><div id="zapis"><h2 style="font-size:1.6rem">Formularz zapisu</h2>' ) . kbm_sc( '[kbm_form type="mini"]' ) . kbm_html( '</div></div>' ),
		'',
		'wide'
	);
	$mg .= kbm_section( kbm_head( 'Pytania', 'Mini grupy: najczęstsze pytania' ) . kbm_sc( '[kbm_faq set="mini"]' ), 'is-sand', 'wide' );
	$p['mini-grupy'] = array( 'Mini grupy', $mg, 'page-landing', 'Trening w mini grupie 3–4 osób z trenerem KB Motion za 75 zł od osoby. Zapisz się ze znajomymi albo dobierzemy Ci grupę. Nyska 61A, Wrocław.', 'Trening w mini grupie 75 zł – zapis | KB Motion Wrocław' );

	/* ---------------- FAQ ---------------- */
	$f  = kbm_section(
		kbm_head( 'FAQ', 'Najczęstsze pytania o KB Motion', 'Nie znalazłeś odpowiedzi? Zapytaj asystenta w czacie albo napisz do nas.', false, 'h1' )
		. kbm_html( '<h2 style="font-size:1.4rem;margin-top:32px">Studio</h2>' ) . kbm_sc( '[kbm_faq set="ogolne"]' )
		. kbm_html( '<h2 style="font-size:1.4rem;margin-top:40px">Karnety i płatności</h2>' ) . kbm_sc( '[kbm_faq set="karnety"]' )
		. kbm_html( '<h2 style="font-size:1.4rem;margin-top:40px">Treningi personalne</h2>' ) . kbm_sc( '[kbm_faq set="treningi"]' )
		. kbm_html( '<div style="margin-top:48px"></div>' ) . kbm_sc( '[kbm_call variant="faq"]' ),
		'',
		'wide'
	);
	$f .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['faq'] = array( 'FAQ', $f, 'page-landing', 'Odpowiedzi na pytania o KB Motion: godziny 6–23, wejście bez recepcji, ceny karnetów i treningów, płatności, pierwsza wizyta.', 'Pytania o siłownię, karnety i treningi | KB Motion Wrocław' );


	/* ---------------- LEGAL ---------------- */
	foreach ( kbm_legal_pages() as $slug => $legal ) {
		$p[ $slug ] = $legal;
	}
	return array_merge( $p, function_exists( 'kbm_service_pages' ) ? kbm_service_pages() : array() );
}
