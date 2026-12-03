<?php
/**
 * Audit T6: service landing pages (siłownia, zajęcia grupowe, trening biegowy, trening dla kobiet).
 * Texts follow section 4 of the SEO audit; only facts confirmed on the site are used
 * (prices from the shop, hours, address, trainers). Same tuple format as kbm_pages_content().
 */
defined( 'ABSPATH' ) || exit;

function kbm_service_links( $skip = '' ) {
	$all = array(
		'silownia-wroclaw'        => array( 'Siłownia 6–23', 'Samodzielny trening w kameralnej strefie siłowej i na sali fitness.' ),
		'treningi-personalne'     => array( 'Trening personalny', 'Wybrany trener, konkretny cel. Start od 99 zł, kolejne treningi 150 lub 200 zł.' ),
		'zajecia-grupowe'         => array( 'Zajęcia grupowe', 'Małe grupy, zapisy w aplikacji, karnet na 4 lub 8 wejść.' ),
		'trening-biegowy-wroclaw' => array( 'Trening dla biegaczy', 'Siła i mobilność, żeby biegać szybciej i bez kontuzji.' ),
		'trening-dla-kobiet'      => array( 'Trening dla kobiet', 'Spokojna sala, trenerka lub trener, tempo dopasowane do Ciebie.' ),
	);
	$html = '<div class="kbm-features kbm-service-links">';
	foreach ( $all as $slug => $c ) {
		if ( $slug === $skip ) {
			continue;
		}
		$html .= '<a class="kbm-feature kbm-service-link kbm-reveal" href="/' . $slug . '/"><h3>' . $c[0] . '</h3><p>' . $c[1] . '</p><span class="kbm-link-arrow" aria-hidden="true">Zobacz</span></a>';
	}
	return $html . '</div>';
}

function kbm_service_cta( $title, $text ) {
	return kbm_html( '<div class="kbm-inline-cta" style="margin:0"><p class="kbm-eyebrow">ul. Nyska 61A, Wrocław</p><h2>' . $title . '</h2><p>' . $text . '</p><div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="/karnety/">Zobacz karnety</a><a class="kbm-btn kbm-btn--ghost" href="' . esc_url( kbm_free_entry_url() ) . '" target="_blank" rel="noopener">Odbierz darmowe wejście</a></div></div>' );
}

/* Three studio photos in a row (one large + two on phones). $items: list of array( media key, alt ). */
function kbm_photo_strip( array $items ) {
	$h = '<div class="kbm-photostrip">';
	foreach ( $items as $it ) {
		$h .= '<figure class="kbm-reveal"><img src="{{img:' . $it[0] . '}}" alt="' . esc_attr( $it[1] ) . '" loading="lazy"></figure>';
	}
	return kbm_html( $h . '</div>' );
}

function kbm_service_pages() {
	$p = array();

	/* ---------------- SIŁOWNIA ---------------- */
	$s  = kbm_hero(
		'{{img:g_dumbbells}}',
		'Siłownia Wrocław Krzyki · ul. Nyska 61A',
		'Siłownia na Krzykach <em>bez tłumów i bez recepcji</em>',
		'Szukasz siłowni na Tarnogaju, Hubach albo na Gaju, na której nie czekasz na wolny sprzęt? KB Motion to kameralna siłownia czynna codziennie od 6:00 do 23:00. Wchodzisz kodem z aplikacji, bez recepcji i bez karty klubowej.',
		'<div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="#karnety-silownia">Zobacz karnety</a><a class="kbm-btn kbm-btn--ghost" href="' . esc_url( kbm_free_entry_url() ) . '" target="_blank" rel="noopener">Darmowe pierwsze wejście</a></div>',
		'<span>Codziennie 6:00–23:00</span><span>Karnet od 369 zł / mies.</span><span>Wejście jednorazowe 49 zł</span>'
	);
	$s .= kbm_section(
		kbm_head( 'Bez kolejki do recepcji', 'Jak działa wejście bez recepcji' )
		. kbm_html( '<div class="kbm-steps"><div class="kbm-step kbm-reveal"><h3>Kupujesz karnet online</h3><p>Płacisz kartą albo BLIK-iem. Potwierdzenie przychodzi na e-mail.</p></div><div class="kbm-step kbm-reveal"><h3>Aktywujemy aplikację</h3><p>Zwykle tego samego dnia dostajesz dostęp w aplikacji klubowej.</p></div><div class="kbm-step kbm-reveal"><h3>Wchodzisz kodem</h3><p>Przy drzwiach pokazujesz kod QR z telefonu i jesteś w środku. Gdyby coś nie zadziałało, pomoże <a href="/instrukcja/">instrukcja wejścia</a>.</p></div></div>'
			. '<p class="kbm-lead" style="margin-top:28px">To nie jest siłownia 24/7. Studio jest otwarte codziennie od 6:00 do 23:00, także w weekendy: rano zdążysz przed pracą, a wieczorem po wszystkich obowiązkach.</p>' ),
		'is-sand'
	);
	$s .= kbm_section(
		kbm_head( 'Na miejscu', 'Co jest w studiu' )
		. kbm_html( '<div class="kbm-features"><div class="kbm-feature kbm-reveal"><h3>Strefa siłowa</h3><p>Wolne ciężary i sprzęt do treningu siłowego w kameralnej przestrzeni, więc stanowisko jest zwykle wolne.</p></div><div class="kbm-feature kbm-reveal"><h3>Sala fitness</h3><p>Miejsce na rozgrzewkę, mobilność i trening funkcjonalny. Z sali korzystasz w ramach karnetu Siłownia.</p></div><div class="kbm-feature kbm-reveal"><h3>250 m² bez tłumu</h3><p>Zamiast hali na kilkaset osób masz spokojne studio, w którym skupiasz się na treningu.</p></div><div class="kbm-feature kbm-reveal"><h3>Bufet</h3><p>Woda, kawa i odżywki KFD na miejscu albo z odbiorem po zamówieniu online w <a href="/bufet/">bufecie</a>.</p></div></div>' )
		. kbm_photo_strip( array( array( 'g_rack', 'Klatka do przysiadów i talerze w strefie siłowej KB Motion' ), array( 'studio2', 'Wyciąg i stanowiska do treningu siłowego w KB Motion' ), array( 'g_plates', 'Talerze olimpijskie PROUD w KB Motion' ) ) )
	);
	$s .= kbm_section(
		kbm_head( 'Dla kogo', 'Siłownia dla osób, które chcą trenować w spokoju' )
		. kbm_html( '<ul class="kbm-checklist"><li>Dla początkujących, których stresuje duży klub i pełna sala.</li><li>Dla osób, które trenują samodzielnie i nie chcą czekać na sprzęt.</li><li>Dla kobiet, które wolą salę bez tłumu. Więcej na stronie <a href="/trening-dla-kobiet/">trening dla kobiet</a>.</li><li>Dla osób trenujących z <a href="/treningi-personalne/">trenerem personalnym</a>, które potrzebują siłowni na dni pomiędzy treningami.</li></ul>' ),
		'is-dark'
	);
	$s .= kbm_section(
		kbm_html( '<div id="karnety-silownia"></div>' ) . kbm_head( 'Cennik', 'Karnety na siłownię', 'Siłownia bez zobowiązań kosztuje 399 zł miesięcznie, w umowie na 6 miesięcy 379 zł, a na 12 miesięcy 369 zł. Osoby trenujące z trenerem personalnym KB Motion płacą 219 zł miesięcznie. Pierwsze, jednorazowe wejście na siłownię lub zajęcia jest darmowe.', true )
		. kbm_sc( '[kbm_pricing cat="karnety" ids="{{prod:silownia}},{{prod:silownia-z-trenerem}},{{prod:wejscie-jednorazowe}}"]' ),
		'is-sand'
	);
	$s .= kbm_section(
		kbm_head( 'Dojazd', 'Blisko Tarnogaju, Hub, Gaju i Borku', 'Studio działa przy ul. Nyskiej 61A na Krzykach, w okolicy granicy Tarnogaju i Hub. Trasę z Twojego adresu wyznaczysz jednym kliknięciem.' )
		. kbm_sc( '[kbm_map]' )
	);
	$s .= kbm_section( kbm_head( 'FAQ', 'Pytania o siłownię' ) . kbm_sc( '[kbm_faq set="silownia"]' ), 'is-sand' );
	$s .= kbm_section( kbm_head( 'Zobacz też', 'Inne sposoby na trening w KB Motion' ) . kbm_html( kbm_service_links( 'silownia-wroclaw' ) ) );
	$s .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['silownia-wroclaw'] = array( 'Siłownia Wrocław Krzyki', $s, 'page-landing', 'Siłownia na Tarnogaju bez tłumu i bez recepcji: wchodzisz kodem z aplikacji codziennie 6–23. Strefa siłowa, sala fitness. Karnet od 369 zł.', 'Siłownia Wrocław Krzyki, Nyska 61A – czynna 6–23 | KB Motion' );

	/* ---------------- ZAJĘCIA GRUPOWE ---------------- */
	$z  = kbm_hero(
		'{{img:g_functional}}',
		'Zajęcia grupowe Wrocław Krzyki',
		'Zajęcia grupowe <em>w małych grupach</em> na Krzykach',
		'Na zajęciach w KB Motion nie stoisz w dziesiątym rzędzie. Grupy są małe, więc prowadząca widzi każdą osobę i poprawia technikę na bieżąco. Zapisujesz się w aplikacji, przychodzisz na Nyską 61A i trenujesz.',
		'<div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="#grafik">Zobacz grafik</a><a class="kbm-btn kbm-btn--ghost" href="#ceny-zajec">Ceny zajęć</a></div>',
		'<span>Karnet 4 wejścia 149 zł</span><span>8 wejść 279 zł</span><span>Wejście jednorazowe 45 zł</span>'
	);
	$z .= kbm_section(
		kbm_head( 'Zajęcia', 'Jakie zajęcia prowadzimy' )
		. kbm_html( '<div class="kbm-features"><div class="kbm-feature kbm-reveal"><h3>Przygotowanie do zawodów HYROX</h3><p>55 minut przygotowania do zawodów HYROX: wytrzymałość i siła w jednym, praca na stacjach przeplatana biegiem. Dla osób, które chcą się porządnie zmęczyć, ale pod okiem prowadzącej, która pilnuje techniki. Każde ćwiczenie ma łatwiejszą wersję.</p></div><div class="kbm-feature kbm-reveal"><h3>Małe grupy</h3><p>W kameralnej sali prowadząca widzi każdego uczestnika. Dzięki temu początkujący nie gubią się w tłumie, a zaawansowani dostają mocniejsze warianty.</p></div><div class="kbm-feature kbm-reveal"><h3>Zapisy w aplikacji</h3><p>Miejsce rezerwujesz w aplikacji klubowej, a na sali jesteś zawsze pewny, że masz swoje stanowisko.</p></div></div>' )
		. kbm_photo_strip( array( array( 'g_boxes', 'Skrzynie plyometryczne, piłki lekarskie i gumy na sali KB Motion' ), array( 'g_balls', 'Piłki lekarskie i worki treningowe w KB Motion' ), array( 'g_sled', 'Sanki treningowe i lina do battle rope w KB Motion' ) ) )
	);
	$z .= kbm_section(
		kbm_html( '<div id="grafik"></div>' ) . kbm_head( 'Grafik', 'Grafik zajęć na ten tydzień', 'Zajęcia prowadzi Agata Kublicka. Aktualny grafik z wolnymi miejscami jest zawsze w aplikacji klubowej.' )
		. kbm_sc( '[kbm_schedule]' ),
		'is-sand'
	);
	$z .= kbm_section(
		kbm_head( 'Zapisy', 'Jak się zapisać' )
		. kbm_html( '<div class="kbm-steps"><div class="kbm-step kbm-reveal"><h3>Wybierz karnet</h3><p>Karnet na 4 albo 8 wejść w miesiącu albo wejście jednorazowe na jedne zajęcia.</p></div><div class="kbm-step kbm-reveal"><h3>Dostań dostęp</h3><p>Po zakupie aktywujemy konto i wysyłamy zaproszenie do aplikacji klubowej.</p></div><div class="kbm-step kbm-reveal"><h3>Zarezerwuj miejsce</h3><p>Wybierasz zajęcia w kalendarzu aplikacji i przychodzisz na Nyską 61A.</p></div></div>' ),
		'is-dark'
	);
	$z .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$z .= kbm_section(
		kbm_html( '<div id="ceny-zajec"></div>' ) . kbm_head( 'Cennik', 'Ceny zajęć grupowych', 'Karnet na 4 wejścia w miesiącu kosztuje 149 zł, na 8 wejść 279 zł. Jednorazowe wejście na zajęcia to 45 zł.', true )
		. kbm_sc( '[kbm_pricing cat="karnety" ids="{{prod:zajecia-grupowe}},{{prod:wejscie-jednorazowe}}"]' ),
		'is-sand'
	);
	$z .= kbm_section( kbm_sc( '[kbm_free_entry]' ) );
	$z .= kbm_section( kbm_head( 'Prowadząca', 'Kto prowadzi zajęcia' ) . kbm_sc( '[kbm_trainers names="Agata Kublicka"]' ) );
	$z .= kbm_section( kbm_head( 'FAQ', 'Pytania o zajęcia grupowe' ) . kbm_sc( '[kbm_faq set="zajecia"]' ), 'is-sand' );
	$z .= kbm_section( kbm_head( 'Zobacz też', 'Inne sposoby na trening w KB Motion' ) . kbm_html( kbm_service_links( 'zajecia-grupowe' ) ) );
	$p['zajecia-grupowe'] = array( 'Zajęcia grupowe', $z, 'page-landing', 'Zajęcia fitness w małych grupach na Nyskiej 61A. Zapisy w aplikacji, karnet 4 lub 8 wejść od 149 zł, wejście jednorazowe 45 zł.', 'Zajęcia grupowe Wrocław Krzyki – małe grupy | KB Motion' );

	/* ---------------- TRENING BIEGOWY ---------------- */
	$r  = kbm_hero(
		'{{img:g_sled}}',
		'Trening dla biegaczy · Wrocław',
		'Trening biegowy we Wrocławiu: <em>biegaj szybciej i bez kontuzji</em>',
		'Biegasz, ale wynik stoi w miejscu albo co sezon coś boli? Większość biegaczy nie potrzebuje więcej kilometrów, tylko mocniejszych nóg, bioder i tułowia. W KB Motion budujesz tę siłę z trenerem personalnym, w kameralnym studiu przy Nyskiej 61A.',
		'<div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="/treningi-personalne/#rezerwacja">Umów trenera</a><a class="kbm-btn kbm-btn--ghost" href="/trening-probny/">Konsultacja stacjonarna 0 zł</a></div>',
		'<span>Start: konsultacja + trening 99 zł</span><span>Treningi 150 lub 200 zł</span><span>Codziennie 6:00–23:00</span>'
	);
	$r .= kbm_section(
		kbm_head( 'Dla kogo', 'Dla biegaczy na każdym etapie' )
		. kbm_html( '<ul class="kbm-checklist"><li>Zaczynasz i chcesz przebiec pierwsze 5 km bez zatrzymywania, a nogi i plecy mają to wytrzymać.</li><li>Przygotowujesz się do 10 km, półmaratonu albo maratonu we Wrocławiu i chcesz poprawić ekonomię biegu.</li><li>Wracasz do biegania po urazie kolana, ścięgna Achillesa albo pasma biodrowo-piszczelowego. Przy świeżej kontuzji najpierw lekarz lub fizjoterapeuta, potem trening.</li></ul>' ),
		'is-sand'
	);
	$r .= kbm_section(
		kbm_head( 'Współpraca', 'Jak wygląda współpraca' )
		. kbm_html( '<div class="kbm-steps"><div class="kbm-step kbm-reveal"><h3>Konsultacja</h3><p>Rozmawiamy o celu, startach, historii kontuzji i obecnym kilometrażu. W studiu: sama rozmowa za darmo albo razem z pierwszym treningiem za 99 zł.</p></div><div class="kbm-step kbm-reveal"><h3>Ocena ruchu</h3><p>Trener sprawdza, jak pracują biodra, kolana, stopy i tułów, i od tego zaczyna dobór ćwiczeń.</p></div><div class="kbm-step kbm-reveal"><h3>Trening siłowy</h3><p>1–2 treningi w tygodniu w studiu, dopasowane do Twojego kalendarza biegowego i najbliższych startów.</p></div></div>' ),
		'is-dark'
	);
	$r .= kbm_section(
		kbm_head( 'Siła dla biegaczy', 'Co robimy na treningu' )
		. kbm_html( '<div class="kbm-features"><div class="kbm-feature kbm-reveal"><h3>Nogi i biodra</h3><p>Przysiady, wykroki, martwy ciąg na jednej nodze i wspięcia na palce. Mało powtórzeń, dużo jakości.</p></div><div class="kbm-feature kbm-reveal"><h3>Stabilny tułów</h3><p>Ćwiczenia, dzięki którym sylwetka nie „siada” na ostatnich kilometrach.</p></div><div class="kbm-feature kbm-reveal"><h3>Mobilność</h3><p>Zakres ruchu w biodrach i stawach skokowych, który przekłada się na swobodniejszy krok.</p></div><div class="kbm-feature kbm-reveal"><h3>Odporność na przeciążenia</h3><p>Celem jest ekonomia biegu i mniej kontuzji, nie masa mięśniowa.</p></div></div>' )
		. kbm_photo_strip( array( array( 'g_functional', 'Tor sprinterski i skrzynie w strefie funkcjonalnej KB Motion' ), array( 'g_boxes', 'Skrzynie plyometryczne do treningu skoczności' ), array( 'g_rack', 'Klatka do przysiadów i talerze w KB Motion' ) ) )
	);
	$r .= kbm_section(
		kbm_head( 'Cennik', 'Ile to kosztuje', 'Pracujesz z trenerem personalnym KB Motion na zwykłych zasadach: konsultacja stacjonarna w studiu jest bezpłatna, konsultacja z pierwszym treningiem w studiu kosztuje 99 zł, a kolejne treningi 150 lub 200 zł zależnie od trenera. Do treningów potrzebny jest karnet Siłownia z trenerem (219 zł/mies.) albo Siłownia 4 wejścia (149 zł/mies.).', true )
		. kbm_sc( '[kbm_pricing cat="treningi-personalne" ids="{{prod:trening-wdrozeniowy-konsultacja}},{{prod:trening-personalny}},{{prod:pakiet-10-treningow-personalnych}}"]' ),
		'is-sand'
	);
	$r .= kbm_section( kbm_head( 'FAQ', 'Pytania biegaczy' ) . kbm_sc( '[kbm_faq set="bieganie"]' ) );
	$r .= kbm_section( kbm_head( 'Zobacz też', 'Inne sposoby na trening w KB Motion' ) . kbm_html( kbm_service_links( 'trening-biegowy-wroclaw' ) ), 'is-sand' );
	$r .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['trening-biegowy-wroclaw'] = array( 'Trening biegowy Wrocław', $r, 'page-landing', 'Trening dla biegaczy we Wrocławiu: siła, mobilność i ocena ruchu z trenerem personalnym w studiu na Krzykach. Biegaj szybciej i bez kontuzji.', 'Trening biegowy Wrocław – trener dla biegaczy | KB Motion' );

	/* ---------------- TRENING DLA KOBIET ---------------- */
	$k  = kbm_hero(
		'{{img:studio1}}',
		'Trening dla kobiet · Wrocław Krzyki',
		'Trening dla kobiet <em>bez tłumu i bez oceniania</em>',
		'Spokojna siłownia i trening personalny przy Nyskiej 61A. Trenujesz w kameralnym studiu, w swoim tempie, z trenerką lub trenerem, którzy znają Cię z imienia.',
		'<div class="kbm-btn-row"><a class="kbm-btn kbm-btn--gold" href="/treningi-personalne/#rezerwacja">Umów pierwszy trening</a><a class="kbm-btn kbm-btn--ghost" href="' . esc_url( kbm_free_entry_url() ) . '" target="_blank" rel="noopener">Darmowe pierwsze wejście</a></div>',
		'<span>Darmowe pierwsze wejście</span><span>Start z trenerem 99 zł</span><span>Codziennie 6:00–23:00</span>'
	);
	$k .= kbm_section(
		kbm_head( 'Dlaczego KB Motion', 'Dlaczego kobiety wybierają nasze studio' )
		. kbm_html( '<div class="kbm-features"><div class="kbm-feature kbm-reveal"><h3>Bez tłumu</h3><p>250 m² zamiast hali na setki osób. Nikt nie stoi Ci nad głową przy sprzęcie.</p></div><div class="kbm-feature kbm-reveal"><h3>Bez recepcji</h3><p>Wchodzisz kodem z aplikacji, kiedy Ci pasuje, codziennie od 6:00 do 23:00.</p></div><div class="kbm-feature kbm-reveal"><h3>Trenerka lub trener</h3><p>Sama wybierasz, z kim trenujesz. W zespole są trenerki i trenerzy z różnym doświadczeniem.</p></div><div class="kbm-feature kbm-reveal"><h3>Twoje tempo</h3><p>Plan zaczyna się od tego, gdzie jesteś dziś, a nie od tego, co robi osoba obok.</p></div></div>' ),
		'is-sand'
	);
	$k .= kbm_section(
		kbm_head( 'Cele', 'Z czym przychodzisz' )
		. kbm_html( '<div class="kbm-features"><div class="kbm-feature kbm-reveal"><h3>Siła</h3><p>Uczysz się podstawowych ruchów, takich jak przysiad czy martwy ciąg, tak żeby rosnąć w siłę bezpiecznie.</p></div><div class="kbm-feature kbm-reveal"><h3>Sylwetka</h3><p>Trening siłowy i nawyki, które da się utrzymać. Bez głodówek i bez „programów na 30 dni”.</p></div><div class="kbm-feature kbm-reveal"><h3>Zdrowy kręgosłup</h3><p>Siedzisz cały dzień i bolą Cię plecy? Zaczynamy od oceny ruchu, a ćwiczenia dobieramy do tego, co czujesz.</p></div><div class="kbm-feature kbm-reveal"><h3>Powrót po przerwie</h3><p>Po ciąży, kontuzji albo długiej przerwie wracasz stopniowo, z kimś, kto pilnuje techniki. Przy dolegliwościach najpierw lekarz lub fizjoterapeuta.</p></div></div>' )
		. kbm_photo_strip( array( array( 'g_dumbbells', 'Hantle i ławki w spokojnej strefie siłowej KB Motion' ), array( 'g_balls', 'Piłki lekarskie i worki treningowe w KB Motion' ), array( 'g_boxes', 'Skrzynie i gumy oporowe na sali KB Motion' ) ) )
	);
	$k .= kbm_section(
		kbm_head( 'Zespół', 'Trenerki i trenerzy' ) . kbm_sc( '[kbm_trainers owners="0" limit="4"]' )
		. kbm_html( '<p style="margin-top:28px"><a class="kbm-link-arrow" href="/trenerzy/">Cały zespół i ceny</a></p>' ),
		'is-dark'
	);
	$k .= kbm_section(
		kbm_head( 'Jak zacząć', 'Trzy sposoby na start', '', true ) . kbm_consult_compare_html()
		. kbm_html( '<p style="text-align:center;margin-top:24px">Wolisz najpierw zobaczyć studio? <a href="' . esc_url( kbm_free_entry_url() ) . '" target="_blank" rel="noopener">Odbierz darmowe pierwsze wejście</a>. Chcesz trenować samodzielnie? Zobacz <a href="/silownia-wroclaw/">karnety na siłownię</a> albo <a href="/zajecia-grupowe/">zajęcia grupowe</a>.</p>' ),
		'is-sand'
	);
	$k .= kbm_section( kbm_head( 'FAQ', 'Pytania przed pierwszym treningiem' ) . kbm_sc( '[kbm_faq set="kobiety"]' ) );
	$k .= kbm_section( kbm_sc( '[kbm_free_entry]' ), 'is-sand' );
	$k .= kbm_section( kbm_sc( '[kbm_app]' ) );
	$p['trening-dla-kobiet'] = array( 'Trening dla kobiet', $k, 'page-landing', 'Spokojna siłownia i trening personalny dla kobiet na Krzykach. Bez tłumu, z trenerką lub trenerem, od pierwszego treningu za 99 zł.', 'Trening dla kobiet Wrocław – siłownia i trener | KB Motion' );

	return $p;
}

/* FAQ sets for the service pages (merged into kbm_faq_data()). */
function kbm_service_faq() {
	return array(
		'silownia' => array(
			array( 'Czy muszę mieć trenera?', 'Nie. Karnet Siłownia daje samodzielny dostęp do strefy siłowej i sali fitness. Trenera możesz dobrać w każdej chwili.' ),
			array( 'Czy KB Motion to siłownia 24/7?', 'Nie. Studio jest otwarte codziennie od 6:00 do 23:00, także w weekendy. Wchodzisz samodzielnie kodem z aplikacji, bez recepcji.' ),
			array( 'Ile kosztuje karnet na siłownię?', 'Od 369 zł miesięcznie przy umowie na 12 miesięcy, 379 zł przy umowie na 6 miesięcy i 399 zł bez zobowiązań. Wejście jednorazowe kosztuje 49 zł.' ),
			array( 'Czy jest tłoczno?', 'Nie. To kameralne studio o powierzchni 250 m², więc sprzęt jest zwykle wolny, a na sali panuje spokój.' ),
			array( 'Czy przyjmujecie karty sportowe?', 'Na razie nie. Gdy to się zmieni, poinformujemy o tym na stronie i na Instagramie @kbmotionwroclaw.' ),
			array( 'Czy mogę przyjść tylko raz?', 'Tak. Pierwsze, jednorazowe wejście jest darmowe: odbierzesz je online w systemie klubowym eFitness, wybierając karnet „Siłownia” w cenie 0 zł. Każde kolejne wejście jednorazowe na siłownię kosztuje 49 zł.' ),
		),
		'zajecia'  => array(
			array( 'Czy dam radę jako osoba początkująca?', 'Tak. Grupy są małe, a prowadząca pokazuje łatwiejsze wersje ćwiczeń i pilnuje techniki każdej osoby.' ),
			array( 'Co zabrać na zajęcia?', 'Wygodny strój, czyste buty sportowe na zmianę, ręcznik i wodę. Wodę i ręcznik kupisz też w bufecie.' ),
			array( 'Czy mogę przyjść raz na próbę?', 'Tak. Pierwsze wejście na zajęcia grupowe jest darmowe: odbierzesz je online w systemie klubowym eFitness (karnet „Zajęcia grupowe” w cenie 0 zł) i zapiszesz się na wybrane zajęcia. Każde kolejne wejście jednorazowe kosztuje 45 zł.' ),
			array( 'Jak zapisać się na zajęcia?', 'Kupujesz karnet albo wejście jednorazowe, dostajesz zaproszenie do aplikacji klubowej i tam rezerwujesz miejsce.' ),
		),
		'bieganie' => array(
			array( 'Czy muszę przychodzić do studia?', 'Trening siłowy odbywa się w studiu przy Nyskiej 61A, zwykle 1–2 razy w tygodniu. Biegasz po swojemu, a trener dopasowuje obciążenia do Twojego kalendarza.' ),
			array( 'Ile kosztuje trening dla biegacza?', 'Tyle co trening personalny: 150 lub 200 zł zależnie od trenera. Start to konsultacja z pierwszym treningiem za 99 zł albo bezpłatna konsultacja stacjonarna.' ),
			array( 'Czy pomożecie przygotować się do konkretnego biegu?', 'Tak. Na konsultacji podajesz datę i dystans startu, a trener układa trening siłowy tak, żeby przed zawodami był czas na odpoczynek.' ),
			array( 'Mam kontuzję. Czy mogę zacząć?', 'Przy świeżym urazie najpierw lekarz lub fizjoterapeuta. Po jego zgodzie trener dobierze ćwiczenia do Twoich możliwości, a przed pierwszym treningiem wypełnisz ankietę zdrowotną PAR-Q.' ),
		),
		'kobiety'  => array(
			array( 'Nigdy nie ćwiczyłam na siłowni. Od czego zacząć?', 'Od bezpłatnej konsultacji stacjonarnej albo konsultacji z pierwszym treningiem w studiu za 99 zł. Trener pokaże podstawowe ćwiczenia i powie, jak trenować dalej.' ),
			array( 'Czy mogę trenować z trenerką?', 'Tak. Trenera wybierasz sama, przy zakupie treningu albo w formularzu rezerwacji.' ),
			array( 'Czy mogę najpierw zobaczyć studio?', 'Tak. Pierwsze, jednorazowe wejście na siłownię albo zajęcia grupowe jest darmowe. Odbierzesz je online w systemie klubowym eFitness: karnet „Siłownia” albo „Zajęcia grupowe” w cenie 0 zł.' ),
			array( 'Czy mogę trenować w ciąży albo po porodzie?', 'Zawsze najpierw skonsultuj to z lekarzem. Po jego zgodzie trener dopasuje ćwiczenia i obciążenia do Twojego samopoczucia.' ),
		),
	);
}
