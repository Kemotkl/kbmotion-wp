<?php
/**
 * Installer data: media, trainers, products, blog posts.
 */
defined( 'ABSPATH' ) || exit;

function kbm_media_sources() {
	$a = 'https://assets.zyrosite.com/xiOxc95W3ywYtK9n/';
	$s = 'https://cdn.zyrosite.com/cdn-ecommerce/store_01M2FSJSWSP7PS97MW4QT8V00V/assets/';
	return array(
		'tr_tomasz'     => array( KBM_URL . 'assets/img/trener-tomasz-kluzek.jpg', 'Tomasz Kluzek – trener personalny KB Motion Wrocław' ),
		'tr_piotr'      => array( KBM_URL . 'assets/img/trener-piotr-brzostowicz.jpg', 'Piotr Brzóstowicz – trener personalny KB Motion Wrocław' ),
		'tr_agata_s'    => array( KBM_URL . 'assets/img/trener-agata-szewczuk.jpg', 'Agata Szewczuk – trenerka personalna KB Motion Wrocław' ),
		'tr_agata_k2'   => array( KBM_URL . 'assets/img/trener-agata-kublicka-2.jpg', 'Agata Kublicka – instruktorka zajęć grupowych KB Motion Wrocław' ),
		'tr_pawel3'     => array( KBM_URL . 'assets/img/trener-pawel-pawelec-2.jpg', 'Paweł Pawelec – trener personalny KB Motion Wrocław' ),
		'tr_aleks'      => array( KBM_URL . 'assets/img/trener-aleksander-przychodzen.jpg', 'Aleksander Przychodzeń – trener personalny KB Motion Wrocław' ),
		'tr_ula2'       => array( KBM_URL . 'assets/img/trener-ula-mydlowska-2.jpg', 'Ula Mydłowska – trenerka personalna KB Motion Wrocław' ),
		'logo'          => array( $a . 'fe78bfe3-56f3-43bb-bdde-7d90d5a46250-hyZsSB0QC2VvVEoB.png', 'Logo KB Motion' ),
		'hero'          => array( $a . 'img_9810-rZ3PoFIyVFuNMVzZ.JPG', 'Studio KB Motion Wrocław' ),
		'studio1'       => array( $a . 'img_9806-jmsLqJpxsfEoc2p6.JPG', 'Wnętrze studia KB Motion' ),
		'studio2'       => array( $a . 'img_9822-0e9IejUYyB2FeGk3.JPG', 'Strefa siłowa KB Motion' ),
		'studio3'       => array( $a . 'img_9819-YFMj32iF95bFiigH.JPG', 'Trening personalny KB Motion' ),
		'studio4'       => array( $a . 'img_9817-oImO1IgCe1jtljYE.JPG', 'Sprzęt treningowy KB Motion' ),
		'studio5'       => array( $a . 'img_9812-z5R916Pm0ejGNg9B.JPG', 'Sala fitness KB Motion' ),
		'studio6'       => array( $a . 'img_0307-fEMKzmRXs0pj6jCL.JPG', 'Strefa treningowa KB Motion' ),
		'studio7'       => array( $a . 'img_0330-7Q7T1V9V4NiIVrwp.JPG', 'Detale wnętrza KB Motion' ),
		'studio8'       => array( $a . 'fe8a0141-vMkEGFATKh53foi9.jpg', 'KB Motion Wrocław' ),
		'studio9'       => array( $a . 'jarz_2-eLl670y8yrLnpMov.jpg', 'KB Motion – studio' ),
		'g_dumbbells'   => array( KBM_URL . 'assets/img/studio-hantle-laweczki.webp', 'Hantle i ławki w strefie wolnych ciężarów KB Motion' ),
		'g_functional'  => array( KBM_URL . 'assets/img/studio-strefa-funkcjonalna.webp', 'Strefa treningu funkcjonalnego z torem sprinterskim w KB Motion' ),
		'g_rack'        => array( KBM_URL . 'assets/img/studio-klatka-talerze.webp', 'Klatka do przysiadów z talerzami i gryfem łamanym w KB Motion' ),
		'g_plates'      => array( KBM_URL . 'assets/img/studio-talerze-proud.webp', 'Talerze olimpijskie PROUD w strefie siłowej KB Motion' ),
		'g_sled'        => array( KBM_URL . 'assets/img/studio-sanki-lina.webp', 'Sanki treningowe i lina do battle rope w KB Motion' ),
		'g_balls'       => array( KBM_URL . 'assets/img/studio-pilki-worki.webp', 'Piłki lekarskie i worki treningowe w KB Motion' ),
		'g_boxes'       => array( KBM_URL . 'assets/img/studio-skrzynie-gumy.webp', 'Skrzynie plyometryczne, piłki lekarskie i gumy oporowe w KB Motion' ),
		't_a'           => array( $a . '9ec89c4f-f068-47d3-91f9-2343426e8469-5sIAVa0MnmHXtmzi.JPG', 'Trener KB Motion Wrocław' ),
		't_b'           => array( $a . 'aa8ba88e-1705-4a8f-a531-59faa5ec1299-IcobbGwNwuDpDz2d.JPG', 'Trener KB Motion Wrocław' ),
		't_c'           => array( $a . 'img_0086-bn5VJIZbPJ333aii.JPG', 'Trener KB Motion Wrocław' ),
		't_d'           => array( $a . 'img_0035-jYxtm6Z3yWtA3Mtd.JPG', 'Trener KB Motion Wrocław' ),
		'p_woda05'      => array( $s . 'e3a8470f-cce5-404d-ae73-a8b999478cf7.png', 'Woda Nałęczowianka 0,5 l' ),
		'p_woda15'      => array( $s . 'a026c63d-9d9b-4b1d-a956-39220fc731af.png', 'Woda Nałęczowianka 1,5 l' ),
		'p_spritz'      => array( $s . '23ae0eca-bae6-4bef-8231-e377e8eca864.webp', 'WRCLW Spritz bezalkoholowy' ),
		'p_d3'          => array( $s . 'c8cf95c3-0b3b-45c1-8958-ef79ff8e4972.webp', 'KFD Vitamin D3' ),
		'p_czinc'       => array( $s . '02744dd9-0516-4d3e-9aa2-ac962940d965.webp', 'KFD Vitamin C + Zinc' ),
		'p_xgnr'        => array( $s . 'd001d592-4c55-4fae-ac5e-4db179a536dc.webp', 'KFD Premium X-GNR' ),
		'p_eaa'         => array( $s . '3aa4f4ef-0c0e-41d5-9896-9eb80ed4e7d6.webp', 'KFD Premium EAA' ),
		'p_creatine'    => array( $s . '5bd826c7-fff7-454b-a9d2-157d37249650.png', 'KFD Premium Creatine' ),
		'p_towel_grey'  => array( $s . 'bd4bf065-2e91-427c-8063-f1d25efa746f.webp', 'Ręcznik KB Motion szary' ),
		'p_towel_black' => array( $s . '5e38d2b9-9f6f-4ce0-9045-39ca8433a9c2.webp', 'Ręcznik KB Motion czarny' ),
		'p_kawa_m'      => array( $s . 'eb1866e5-d53c-4c33-943a-ade99de3add5.jpg', 'Kawa mała' ),
		'p_kawa_b'      => array( $s . 'dd4b6a68-9701-4f4f-88fc-05b40ad8f697.jpg', 'Kawa duża biała' ),
		'p_kawa_c'      => array( $s . 'ac86fff4-5e93-43ff-a669-9587d8c81bfa.jpg', 'Kawa duża czarna' ),
		'p_wpc'         => array( $s . '651587ed-d941-4de2-b9f9-98c8102b6b9a.webp', 'KFD Premium WPC 82' ),
	);
}

function kbm_trainers_data() {
	// name, role, tags, owner, order, price per training (PLN, 0 = no personal training), photo (media key), hidden (1 = kept as draft, off the site)
	return array(
		array( 'Piotr Brzóstowicz', 'Treningi personalne', 'sylwetka, siła, przygotowanie motoryczne', 0, 1, 200, 'tr_piotr' ),
		array( 'Tomasz Kluzek', 'Treningi personalne', 'redukcja, siła, dietetyka, trening funkcjonalny', 0, 2, 200, 'tr_tomasz' ),
		array( 'Ula Mydłowska', 'Treningi personalne', 'K-1, kickboxing, Muay Thai, boks, przygotowanie motoryczne, technika ćwiczeń', 0, 3, 200, 'tr_ula2' ),
		array( 'Kasia Górecka', 'Treningi personalne', 'zdrowie, nawyki, realne cele', 0, 4, 200, 't_b' ),
		array( 'Agata Szewczuk', 'Treningi personalne', 'trening siłowy, trójbój, dietetyka', 0, 5, 150, 'tr_agata_s' ),
		array( 'Patryk Górecki', 'Treningi personalne', 'sylwetka, siła, nawyki, trening funkcjonalny, technika', 0, 6, 200, 'studio9' ),
		array( 'Gustaw Cordonnier', 'Treningi personalne', 'sporty walki, kalistenika, trening funkcjonalny', 0, 7, 200, 't_a' ),
		array( 'Aleksander Przychodzeń', 'Treningi personalne', 'trening funkcjonalny, HYROX, bieganie', 0, 8, 150, 'tr_aleks' ),
		array( 'Paweł Pawelec', 'Treningi personalne', 'trening siłowy, zdrowie, sylwetka', 0, 9, 150, 'tr_pawel3' ), // back on the site with photo (Tomasz 5.12.2026)
		array( 'Agata Kublicka', 'Zajęcia grupowe', 'HYROX, zajęcia grupowe, lekkoatletyka', 0, 10, 0, 'tr_agata_k2', 1 ), // hidden for now (Tomasz 5.12.2026)
	);
}

/**
 * Products. type: simple|variable. For variable: 'vars' => [ [label, price, unit], ... ].
 */
function kbm_products_data() {
	$ul = function ( array $li ) {
		return '<ul><li>' . implode( '</li><li>', $li ) . '</li></ul>';
	};
	return array(
		/* ----- Karnety ----- */
		array( 'slug' => 'silownia', 'name' => 'Siłownia - miesiąc', 'cat' => 'karnety', 'type' => 'variable', 'order' => 2, 'sold_ind' => 1, 'attr' => 'Okres',
			'vars' => array( array( 'Bez zobowiązań', 399, '/ mies.' ), array( 'Umowa 6 miesięcy', 379, '/ mies.' ), array( 'Umowa 12 miesięcy', 369, '/ mies.' ) ),
			'short' => $ul( array( 'Siłownia i sala fitness codziennie 6:00–23:00', 'Bez zajęć grupowych' ) ),
			'desc' => '<p>Karnet uprawniający do korzystania z siłowni wraz z salą fitness, bez zajęć grupowych. Wariant bez zobowiązań możesz zakończyć w dowolnym momencie. Warianty z umową na 6 lub 12 miesięcy mają niższą cenę miesięczną: online płacisz za pierwszy miesiąc, a kolejne opłaty rozliczamy co miesiąc zgodnie z umową.</p>' ),
		array( 'slug' => 'silownia-z-trenerem', 'name' => 'Siłownia z trenerem', 'cat' => 'karnety', 'type' => 'simple', 'price' => 219, 'unit' => '/ mies.', 'order' => 1, 'featured' => 1, 'sold_ind' => 1,
			'short' => $ul( array( 'Dla osób trenujących z trenerem personalnym', 'Na czas nieokreślony, bez okresu wypowiedzenia', 'Dostęp do siłowni i sali fitness', 'Trener rozliczany osobno' ) ),
			'desc' => '<p>Karnet umożliwiający korzystanie z siłowni osobom, które trenują z trenerem personalnym KB Motion. Karnet jest na czas nieokreślony i nie ma okresu wypowiedzenia: płacisz co miesiąc i możesz zrezygnować w dowolnym momencie. Treningi z trenerem kupujesz osobno jako pojedyncze treningi lub pakiet.</p>' ),
		array( 'slug' => 'zajecia-grupowe', 'name' => 'Zajęcia grupowe', 'cat' => 'karnety', 'type' => 'variable', 'order' => 3, 'sold_ind' => 1, 'attr' => 'Wejścia',
			'vars' => array( array( '4 wejścia w miesiącu', 149, '' ), array( '8 wejść w miesiącu', 279, '' ) ),
			'short' => $ul( array( 'Zapisy na zajęcia w aplikacji', 'Małe grupy i uważny instruktor', 'Ważny 1 miesiąc' ) ),
			'desc' => '<p>Karnet miesięczny na zajęcia grupowe: cztery lub osiem wejść w miesiącu. Miejsca rezerwujesz w aplikacji klubowej.</p>' ),
		array( 'slug' => 'silownia-4-wejscia', 'name' => 'Siłownia - 4 wejścia w miesiącu - z trenerem', 'cat' => 'karnety', 'type' => 'simple', 'price' => 149, 'unit' => '/ mies.', 'order' => 4, 'sold_ind' => 1,
			'short' => $ul( array( '4 wejścia na siłownię w miesiącu', 'Tylko na treningi personalne', 'Trener rozliczany osobno' ) ),
			'desc' => '<p>Karnet umożliwiający wejście i korzystanie z siłowni cztery razy w miesiącu, przeznaczony wyłącznie na treningi personalne. Trener rozliczany osobno.</p>' ),
		array( 'slug' => 'wejscie-jednorazowe', 'name' => 'Wejście jednorazowe', 'cat' => 'karnety', 'type' => 'variable', 'order' => 5, 'attr' => 'Rodzaj',
			'vars' => array( array( 'Siłownia', 49, '' ), array( 'Zajęcia grupowe', 45, '' ) ),
			'short' => $ul( array( 'Jedno wejście w godzinach otwarcia', 'Idealne na start lub dla gości', 'Bez zobowiązań' ) ),
			'desc' => '<p>Jednorazowe wejście na siłownię w godzinach otwarcia studia albo na jedne dowolnie wybrane zajęcia grupowe.</p>' ),
		array( 'slug' => 'karnet-trenerski', 'name' => 'Karnet trenerski', 'cat' => 'dla-trenerow', 'type' => 'simple', 'price' => 1300, 'sale' => array( 1000, '2026-12-31 23:59:59' ), 'unit' => '/ mies.', 'order' => 6, 'sold_ind' => 1, 'cta' => 'Kup karnet trenerski',
			'short' => $ul( array( 'Prowadzenie treningów personalnych w studiu', 'Ważny 1 miesiąc', 'Dla trenerów z własnymi podopiecznymi' ) ),
			'desc' => '<p>Karnet umożliwiający prowadzenie treningów personalnych na terenie studia KB Motion przez trenerów zewnętrznych.</p>' ),

		/* ----- Treningi personalne ----- */
		array( 'slug' => 'trening-wdrozeniowy-konsultacja', 'name' => 'Konsultacja + trening wdrożeniowy', 'cat' => 'treningi-personalne', 'type' => 'simple', 'price' => 99, 'unit' => '', 'order' => 1, 'featured' => 1, 'cta' => 'Zacznij od tego',
			'short' => $ul( array( 'Ok. 70 minut z wybranym trenerem', 'Konsultacja celu i zdrowia', 'Ocena techniki' ) ),
			'desc' => '<p>Najlepszy sposób, aby zacząć. Trening wdrożeniowy wraz z konsultacją z dowolnie wybranym trenerem (około 70 minut). Poznamy Twój cel, sprawdzimy technikę i zaproponujemy plan.</p>' ),
		array( 'slug' => 'trening-personalny', 'name' => 'Trening personalny 1:1', 'cat' => 'treningi-personalne', 'type' => 'variable', 'order' => 2, 'attr' => 'Trener',
			'vars' => 'TRAINERS',
			'short' => $ul( array( '200 zł: Ty wybierasz trenera', '150 zł: trener klubowy, trenera dobiera klub', 'Bez zobowiązań' ) ),
			'desc' => '<p>Trening personalny 1:1 w KB Motion. Za 200 zł trenujesz z wybranym trenerem: Piotrem, Tomaszem, Patrykiem, Kasią, Ulą lub Gustawem. Za 150 zł trenujesz z trenerem klubowym, a trenera dobiera klub, dopasowując go do Twojego celu i dostępnych terminów. Termin potwierdzamy telefonicznie w ciągu jednego dnia roboczego.</p>' ),
		array( 'slug' => 'trening-personalny-dla-dwoch-osob', 'name' => 'Trening personalny dla dwóch osób', 'cat' => 'treningi-personalne', 'type' => 'variable', 'order' => 3, 'attr' => 'Trener',
			'vars' => 'TRAINERS_DUO',
			'short' => $ul( array( 'Trening z wybranym trenerem dla 2 osób', '250 zł za trening, niezależnie od trenera', 'Bez zobowiązań' ) ),
			'desc' => '<p>Trening personalny dla dwóch osób z wybranym trenerem KB Motion. Cena za jeden wspólny trening dla obu osób wynosi 250 zł, niezależnie od wybranego trenera. Warunki są takie same jak przy treningu dla jednej osoby: termin potwierdzamy telefonicznie w ciągu jednego dnia roboczego, a każda z osób potrzebuje aktywnego karnetu na wejście do studia.</p>' ),
		array( 'slug' => 'trening-rodzic-z-dzieckiem', 'name' => 'Trening rodzic + dziecko', 'cat' => 'treningi-personalne', 'type' => 'simple', 'price' => 200, 'unit' => '/ trening', 'order' => 4, 'cta' => 'Kup trening rodzic + dziecko',
			'short' => $ul( array( 'Wspólny trening rodzica i dziecka w wieku 7–15 lat', 'Rodzic i dziecko wchodzą na jednej wejściówce', 'Pierwszy trening bez karnetu', 'Trenera dobiera klub' ) ),
			'desc' => '<p>Trening personalny dla rodzica i dziecka w wieku od 7 do 15 lat. Cena za jeden wspólny trening wynosi 200 zł. Trenera dobiera klub, dopasowując go do wieku dziecka, Waszego celu i dostępnych terminów.</p><p>Do studia wchodzicie razem na jednej wejściówce, a na pierwszy trening możecie przyjść bez karnetu. Termin potwierdzamy telefonicznie w ciągu jednego dnia roboczego.</p>' ),
		array( 'slug' => 'pakiet-10-treningow-personalnych-1900', 'name' => 'Pakiet 10 treningów z wybranym trenerem', 'cat' => 'treningi-personalne', 'type' => 'simple', 'price' => KBM_PKG10_PRICE, 'unit' => '', 'order' => 5,
			'short' => $ul( array( '10 treningów personalnych 1:1', 'Z trenerem z cennika 200 zł: Piotr, Ula, Kasia, Patryk lub Gustaw', 'Cały pakiet 10 treningów: 2000 zł', 'Wymagany aktywny karnet' ) ),
			'desc' => '<p>Pakiet 10 treningów personalnych z trenerem z cennika 200 zł za trening: Piotr, Ula, Kasia, Patryk lub Gustaw. Cały pakiet 10 treningów kosztuje 2000 zł. Trenera i pierwszy termin ustalamy telefonicznie w ciągu jednego dnia roboczego. Przy pakiecie wymagany jest aktywny karnet (np. Siłownia z trenerem).</p>' ),
		array( 'slug' => 'pakiet-10-treningow-personalnych', 'name' => 'Pakiet 10 treningów personalnych', 'cat' => 'treningi-personalne', 'type' => 'simple', 'price' => 1500, 'unit' => '', 'order' => 6,
			'short' => $ul( array( '10 treningów z trenerem klubowym', 'Trenera dobiera klub, nie ma wyboru trenera', 'Wymagany aktywny karnet' ) ),
			'desc' => '<p>Pakiet 10 treningów personalnych z trenerem klubowym. Trenera dobiera klub, dopasowując go do Twojego celu i dostępnych terminów. Jeśli chcesz trenować z konkretną osobą, wybierz pojedynczy trening personalny z wybranym trenerem. Przy pakiecie wymagany jest aktywny karnet (np. Siłownia z trenerem).</p>' ),
		array( 'slug' => 'pakiet-10-treningow-personalnych-dla-dwoch-osob', 'name' => 'Pakiet 10 treningów dla dwóch osób', 'cat' => 'treningi-personalne', 'type' => 'simple', 'price' => 2500, 'unit' => '', 'order' => 7,
			'short' => $ul( array( '10 wspólnych treningów dla 2 osób', 'Z trenerem klubowym, trenera dobiera klub', 'Każda osoba potrzebuje aktywnego karnetu' ) ),
			'desc' => '<p>Pakiet 10 treningów personalnych dla dwóch osób z trenerem klubowym. Warunki są takie same jak w pakiecie dla jednej osoby: trenera dobiera klub, dopasowując go do Waszego celu i dostępnych terminów. Każda z osób potrzebuje aktywnego karnetu (np. Siłownia z trenerem). Jeśli chcecie trenować z konkretną osobą, wybierzcie pojedynczy trening personalny dla dwóch osób z wybranym trenerem.</p>' ),
		array( 'slug' => 'pakiet-10-treningow-rodzic-z-dzieckiem', 'name' => 'Pakiet 10 treningów rodzic + dziecko', 'cat' => 'treningi-personalne', 'type' => 'simple', 'price' => 2000, 'unit' => '', 'order' => 8, 'cta' => 'Kup pakiet rodzic + dziecko',
			'short' => $ul( array( '10 wspólnych treningów rodzica i dziecka w wieku 7–15 lat', 'Rodzic i dziecko wchodzą na jednej wejściówce', 'Trenera dobiera klub', 'Wymagany aktywny karnet (wystarczy jeden)' ) ),
			'desc' => '<p>Pakiet 10 treningów personalnych dla rodzica i dziecka w wieku od 7 do 15 lat. Cały pakiet kosztuje 2000 zł. Trenera dobiera klub, dopasowując go do wieku dziecka, Waszego celu i dostępnych terminów.</p><p>Do studia wchodzicie razem na jednej wejściówce. Wymagany jest aktywny karnet, ale wystarczy jeden. Pierwszy termin potwierdzamy telefonicznie w ciągu jednego dnia roboczego.</p>' ),
		array( 'slug' => 'start-30-dni', 'name' => 'Start 30 dni', 'cat' => 'treningi-personalne', 'type' => 'simple', 'price' => 1390, 'unit' => '', 'order' => 9, 'sold_ind' => 1, 'cta' => 'Kup Start 30 dni',
			'short' => $ul( array( '8 treningów personalnych 1:1', 'Miesiąc karnetu Siłownia z trenerem w cenie' ) ),
			'desc' => '<p>Start 30 dni to najprostszy sposób, żeby wejść w regularny trening. W pakiecie dostajesz 8 treningów personalnych 1:1 i miesiąc karnetu Siłownia z trenerem. Trenera dobieramy do Twojego celu i dostępnych godzin. Po zakupie aktywujemy karnet w aplikacji klubowej, a pierwszy termin ustalamy telefonicznie w ciągu jednego dnia roboczego.</p>' ),

		/* ----- Bufet ----- */
		array( 'slug' => 'woda-naleczowianka-niegazowana-0-5-l', 'name' => 'Woda Nałęczowianka niegazowana 0,5 l', 'cat' => 'napoje', 'type' => 'simple', 'price' => 4, 'img' => 'p_woda05', 'stock' => 10, 'deposit' => 1, 'order' => 1,
			'desc' => '<p>Naturalna woda mineralna Nałęczowianka, średniozmineralizowana, idealna do codziennego nawadniania i na trening. Do ceny doliczana jest kaucja 0,50 zł za butelkę.</p>' ),
		array( 'slug' => 'woda-naleczowianka-niegazowana-1-5-l', 'name' => 'Woda Nałęczowianka niegazowana 1,5 l', 'cat' => 'napoje', 'type' => 'simple', 'price' => 6, 'img' => 'p_woda15', 'stock' => 10, 'deposit' => 1, 'order' => 2,
			'desc' => '<p>Nałęczowianka to naturalna woda mineralna z optymalną kompozycją 7 minerałów i niską zawartością sodu. Doskonale orzeźwia i gasi pragnienie. Do ceny doliczana jest kaucja 0,50 zł za butelkę.</p>' ),
		array( 'slug' => 'dobry-material-wrclw-spritz-bezalkoholowy', 'name' => 'Dobry Materiał – WRCLW Spritz bezalkoholowy', 'cat' => 'napoje', 'type' => 'simple', 'price' => 10, 'img' => 'p_spritz', 'stock' => 10, 'order' => 3,
			'desc' => '<p>WRCLW Spritz od rzemieślniczej marki Dobry Materiał to bezalkoholowa alternatywa dla klasycznego aperitifu: soczyste cytrusy, nuta ziołowej goryczki i orzeźwiające nagazowanie.</p>' ),
		array( 'slug' => 'kawa-mala', 'name' => 'Kawa mała', 'cat' => 'kawa', 'type' => 'simple', 'price' => 6, 'img' => 'p_kawa_m', 'order' => 4, 'desc' => '<p>Mała czarna kawa przygotowywana na miejscu w studiu.</p>' ),
		array( 'slug' => 'kawa-duza-czarna', 'name' => 'Kawa duża – czarna', 'cat' => 'kawa', 'type' => 'simple', 'price' => 8, 'img' => 'p_kawa_c', 'order' => 5, 'desc' => '<p>Duża czarna kawa przygotowywana na miejscu w studiu.</p>' ),
		array( 'slug' => 'kawa-duza-biala', 'name' => 'Kawa duża – biała', 'cat' => 'kawa', 'type' => 'simple', 'price' => 9, 'img' => 'p_kawa_b', 'order' => 6, 'desc' => '<p>Duża kawa z mlekiem przygotowywana na miejscu w studiu.</p>' ),
		array( 'slug' => 'kfd-premium-wpc-82-900-g', 'name' => 'KFD Premium WPC 82 – 900 g', 'cat' => 'suplementy', 'type' => 'simple', 'price' => 129.99, 'img' => 'p_wpc', 'stock' => 10, 'order' => 7,
			'desc' => '<p>Wysokiej jakości, instantyzowany koncentrat białka serwatkowego. Świetnie się rozpuszcza i smakuje, wspiera regenerację i budowę masy mięśniowej.</p>' ),
		array( 'slug' => 'kfd-premium-creatine-500-g', 'name' => 'KFD Premium Creatine 500 g', 'cat' => 'suplementy', 'type' => 'simple', 'price' => 49.99, 'img' => 'p_creatine', 'stock' => 10, 'order' => 8,
			'desc' => '<p>Monohydrat kreatyny najwyższej jakości dla osób aktywnych, które chcą zwiększyć siłę, wytrzymałość i beztłuszczową masę mięśniową. Świetna rozpuszczalność i szybka przyswajalność.</p>' ),
		array( 'slug' => 'kfd-premium-eaa-375-g', 'name' => 'KFD Premium EAA 375 g', 'cat' => 'suplementy', 'type' => 'simple', 'price' => 59.99, 'img' => 'p_eaa', 'stock' => 10, 'order' => 9,
			'desc' => '<p>Pełen profil aminokwasów egzogennych wspierających regenerację i budowę mięśni. Doskonała rozpuszczalność i orzeźwiający owocowy smak.</p>' ),
		array( 'slug' => 'kfd-premium-x-gnr-1000-g', 'name' => 'KFD Premium X-GNR 1000 g', 'cat' => 'suplementy', 'type' => 'simple', 'price' => 69.99, 'img' => 'p_xgnr', 'stock' => 10, 'order' => 10,
			'desc' => '<p>Gainer dla osób budujących masę mięśniową i dbających o szybką regenerację. Zbilansowane połączenie węglowodanów i pełnowartościowego białka.</p>' ),
		array( 'slug' => 'kfd-vitamin-d3-4000-iu-200-kaps', 'name' => 'KFD Vitamin D3 4000 IU – 200 kaps.', 'cat' => 'suplementy', 'type' => 'simple', 'price' => 29.99, 'img' => 'p_d3', 'stock' => 10, 'order' => 11,
			'desc' => '<p>Suplement diety z naturalną witaminą D pozyskiwaną z lanoliny. Kapsułki z olejem zapewniają dobrą biodostępność. Wspiera odporność oraz zdrowe kości i mięśnie.</p>' ),
		array( 'slug' => 'kfd-vitamin-c-zinc-120-kaps', 'name' => 'KFD Vitamin C + Zinc – 120 kaps.', 'cat' => 'suplementy', 'type' => 'simple', 'price' => 29.99, 'img' => 'p_czinc', 'stock' => 10, 'order' => 12,
			'desc' => '<p>Połączenie witaminy C i cynku wspomagające prawidłowe funkcjonowanie układu odpornościowego i ochronę komórek przed stresem oksydacyjnym.</p>' ),
		array( 'slug' => 'recznik-kb-motion-czarny-50x100', 'name' => 'Ręcznik KB Motion czarny 50×100 – mikrofibra', 'cat' => 'akcesoria', 'type' => 'simple', 'price' => 45, 'img' => 'p_towel_black', 'stock' => 10, 'order' => 13,
			'desc' => '<p>Miękki ręcznik z mikrofibry o doskonałej chłonności i błyskawicznym czasie schnięcia. Czarny design ze złotym logo KB Motion i praktyczna pętelka do zawieszania.</p>' ),
		array( 'slug' => 'recznik-kb-motion-szary-50x100', 'name' => 'Ręcznik KB Motion szary 50×100 – mikrofibra', 'cat' => 'akcesoria', 'type' => 'simple', 'price' => 45, 'img' => 'p_towel_grey', 'stock' => 10, 'order' => 14,
			'desc' => '<p>Lekki, szybkoschnący ręcznik treningowy KB Motion z wysokiej jakości mikrofibry. Kompaktowy rozmiar i pętelka do zawieszania.</p>' ),
	);
}

function kbm_posts_data() {
	return array(
		array(
			'slug'    => 'pierwszy-trening-na-silowni-co-zabrac',
			'title'   => 'Pierwszy trening na siłowni: co zabrać i jak się przygotować',
			'seo'     => 'Pierwszy trening na siłowni: co zabrać? Lista od trenera',
			'publish' => 1,
			'fresh'   => 1,
			'cat'     => 'Poradnik',
			'img'     => 'studio4',
			'desc'    => 'Co spakować na pierwszy trening na siłowni, co zjeść przed i jak nie zgubić się na sali. Krótka lista od trenera KB Motion z Wrocławia.',
			'body'    => '<p>Na pierwszy trening potrzebujesz pięciu rzeczy: wygodnego stroju, czystych butów na zmianę, ręcznika, wody i planu na 45 minut. Reszta to szczegóły. Poniżej pełna lista i to, co powtarzamy każdej osobie, która pierwszy raz wchodzi do KB Motion na Nyskiej.</p>
<h2>Co spakować do torby</h2><ul><li><strong>Strój, w którym zrobisz głęboki przysiad.</strong> Legginsy lub spodenki i koszulka, która nie podjeżdża do góry przy podnoszeniu rąk.</li><li><strong>Czyste buty na zmianę.</strong> Do ćwiczeń siłowych najlepsze są buty z płaską, twardą podeszwą. Miękkie buty do biegania są w porządku na start, ale przy przysiadach stopa pracuje bardziej, niż trzeba.</li><li><strong>Ręcznik.</strong> Kładziesz go na ławce i macie, a po treningu przyda się drugi.</li><li><strong>Butelka wody.</strong> Pij małymi łykami między seriami. Jeśli zapomnisz, wodę kupisz w <a href="/bufet/">bufecie</a>.</li><li><strong>Opcjonalnie:</strong> gumka do włosów, słuchawki i notatki w telefonie do zapisywania ciężarów.</li></ul>
<h2>Co zjeść przed treningiem</h2><p>Nie trenuj na pełny brzuch ani zupełnie na czczo, jeśli nie jesteś do tego przyzwyczajony. Prosty posiłek 1,5–2 godziny wcześniej wystarczy: kanapka z jajkiem, owsianka, jogurt z owocem. Rano przed treningiem o 6:00 wystarczy banan i szklanka wody. Kawę możesz wypić, ale nie jest obowiązkowa.</p>
<h2>Plan na pierwsze 45 minut</h2><p>Największy błąd na pierwszym treningu to brak planu. Krążysz po sali, robisz po trochu na każdym sprzęcie i wychodzisz z poczuciem, że nic nie zrobiłeś. Spróbuj tak:</p><ol><li><strong>Rozgrzewka, 8–10 minut:</strong> kilka minut spokojnego cardio, potem krążenia ramion i bioder oraz kilka przysiadów bez obciążenia.</li><li><strong>Trzy ćwiczenia na całe ciało, po 3 serie:</strong> przysiad z hantlą trzymaną przy klatce (goblet), wiosłowanie hantlą w opadzie, wyciskanie hantli na ławce. 10–12 powtórzeń z ciężarem, który pozwala zrobić jeszcze 2–3 ruchy.</li><li><strong>Jedno ćwiczenie na brzuch:</strong> deska (plank) 3 razy po 20–30 sekund.</li><li><strong>Schłodzenie, 5 minut:</strong> spokojny marsz, kilka głębokich oddechów i lekkie rozciąganie.</li></ol><p>To wystarczy. Pierwszy trening ma Cię nauczyć, gdzie co stoi i jak reaguje Twoje ciało, a nie zmęczyć do granic.</p>
<h2>Jak nie czuć się obco na sali</h2><p>Każdy kiedyś był pierwszy raz. W kameralnym studiu jest łatwiej, bo nie ma tłumu i nikt nie stoi Ci nad głową w kolejce do ławki. Kilka zasad, które robią dobre wrażenie: odkładaj sprzęt na miejsce, wycieraj ławkę po sobie i pytaj, jeśli nie wiesz, jak działa dany sprzęt. Ludzie na siłowni pomagają chętniej, niż myślisz.</p>
<h2>Najczęstsze błędy początkujących</h2><ul><li>Za duży ciężar „na ambicji” i technika, która się sypie.</li><li>Trening przez dwie godziny, a potem tydzień przerwy, bo wszystko boli.</li><li>Kopiowanie planu z internetu, który nie pasuje do Twojego tygodnia.</li><li>Pomijanie rozgrzewki, bo „szkoda czasu”.</li></ul><p>Zakwasy po pierwszym treningu są normalne i mijają po 2–3 dniach. Ostry ból stawu nie jest normalny: wtedy przerwij ćwiczenie i zapytaj trenera.</p>
<h2>Pierwszy raz w KB Motion: jak to wygląda</h2><ol><li>Kupujesz karnet albo wejście jednorazowe w <a href="https://kbmotionapp.pl/app/karnety" target="_blank" rel="noopener">aplikacji klubowej KB Motion</a>. Pierwsze, jednorazowe wejście na siłownię albo zajęcia grupowe jest darmowe: <a href="https://kbmotionapp.pl/app/karnety" target="_blank" rel="noopener">odbierz je online</a> w aplikacji klubowej KB Motion.</li><li>Aktywujemy dostęp, zwykle tego samego dnia.</li><li>Przychodzisz na Nyską 61A między 6:00 a 23:00. Szczegóły znajdziesz w <a href="/instrukcja/">instrukcji wejścia</a>.</li></ol><p>Nie chcesz zaczynać sam? Umów <a href="/treningi-personalne/">konsultację z pierwszym treningiem za 99 zł</a>. Przez około 70 minut trener sprawdzi Twoją technikę i zapyta o zdrowie. Wolisz najpierw porozmawiać? <a href="/trening-probny/">Konsultacja stacjonarna w studiu jest bezpłatna</a>.</p>
<h2>Krótko: lista do odhaczenia</h2><ul class="kbm-checklist"><li>Strój i czyste buty</li><li>Ręcznik i woda</li><li>Aplikacja zalogowana, karnet aktywny</li><li>Posiłek 1,5–2 godziny przed treningiem</li><li>Plan na 45 minut: rozgrzewka, 3 ćwiczenia, brzuch, schłodzenie</li></ul>
<p><em>Autor: Piotr Brzóstowicz, trener personalny KB Motion.</em></p>',
		),
		array(
			'slug'  => 'jak-wybrac-trenera-personalnego-we-wroclawiu',
			'title' => 'Jak wybrać trenera personalnego we Wrocławiu? 7 pytań, które warto zadać',
			'cat'   => 'Trening personalny',
			'img'   => 'studio3',
			'desc'  => 'Jak wybrać dobrego trenera personalnego we Wrocławiu? Sprawdź 7 pytań, które warto zadać przed pierwszym treningiem, i czego unikać.',
			'body'  => '<p>Dobry trener personalny potrafi skrócić drogę do celu o miesiące, a źle dobrany sprawi, że po kilku tygodniach odpuścisz. Zanim kupisz pakiet, zadaj te pytania. Odpowiedzi szybko pokażą, czy trafiłeś na właściwą osobę.</p>
<h2>1. Od czego zaczniemy?</h2><p>Profesjonalny trener nie zaczyna od „wyciskania potów”. Najpierw pyta o cel, zdrowie, kontuzje, styl życia i dotychczasowe treningi. W KB Motion pierwsze spotkanie to konsultacja i trening wdrożeniowy: sprawdzamy technikę podstawowych ruchów i ustalamy realny plan.</p>
<h2>2. Jak będziemy mierzyć postępy?</h2><p>Bez pomiarów trudno mówić o efektach. Zapytaj, co będzie sprawdzane: obwody, skład ciała, ciężary, wytrzymałość, samopoczucie. Dobry plan ma punkty kontrolne co kilka tygodni.</p>
<h2>3. Czy plan uwzględni mój kalendarz?</h2><p>Najlepszy plan to taki, który zrealizujesz. Jeśli masz czas na dwa treningi w tygodniu, plan na pięć dni nie ma sensu. Trener powinien dopasować liczbę i długość sesji do Twojego tygodnia.</p>
<h2>4. Co z dietą?</h2><p>Trening to połowa sukcesu, szczególnie przy redukcji tkanki tłuszczowej. Zapytaj, czy trener pomoże w podstawach żywienia: ile jeść, jak komponować posiłki, jak nie wpadać w efekt jo-jo. Uważaj na obietnice „cudownych diet”.</p>
<h2>5. Jak pracujesz z kontuzjami?</h2><p>Ból pleców, kolana czy barku nie wyklucza treningu, ale wymaga doświadczenia. Trener powinien znać zasady bezpiecznej progresji i wiedzieć, kiedy odesłać do fizjoterapeuty.</p>
<h2>6. Gdzie i w jakich warunkach trenujemy?</h2><p>Zatłoczona siłownia to kolejki do sprzętu i rozproszenie. Kameralne studio pozwala trenować bez czekania i w spokoju, co przekłada się na jakość każdej minuty treningu.</p>
<h2>7. Ile to kosztuje i co dostaję w cenie?</h2><p>Porównuj nie tylko cenę za godzinę, ale też to, co zawiera: plan, kontakt między treningami, pomiary. W KB Motion pierwszy trening wdrożeniowy z konsultacją kosztuje 99 zł, kolejne treningi od 150 zł, a pakiet 10 treningów z trenerem klubowym 1500 zł.</p>
<h2>Podsumowanie</h2><p>Wybieraj trenera, który zadaje pytania, słucha i tłumaczy, co i dlaczego robicie. Najprościej sprawdzić to na konsultacji. <a href="/trening-probny/">Umów bezpłatną konsultację</a> albo zacznij od <a href="/treningi-personalne/">treningu wdrożeniowego za 99 zł</a>.</p>',
		),
		array(
			'slug'  => 'redukcja-tkanki-tluszczowej-od-czego-zaczac',
			'title' => 'Redukcja tkanki tłuszczowej: od czego zacząć, żeby nie wrócić do punktu wyjścia',
			'cat'   => 'Redukcja',
			'img'   => 'studio2',
			'desc'  => 'Redukcja tkanki tłuszczowej bez głodówek: deficyt kalorii, trening siłowy, białko, sen i kroki. Praktyczny plan od trenerów KB Motion we Wrocławiu.',
			'body'  => '<p>Większość prób odchudzania kończy się po kilku tygodniach nie dlatego, że brakuje silnej woli, ale dlatego, że plan był nie do utrzymania. Oto podstawy, które działają i nie wymagają rewolucji.</p>
<h2>Deficyt kaloryczny, ale umiarkowany</h2><p>Tkanka tłuszczowa spada wtedy, gdy przez dłuższy czas jesz trochę mniej energii, niż zużywasz. Zbyt duży deficyt kończy się głodem, spadkiem energii i utratą mięśni. Bezpieczne tempo to zwykle około 0,5–1% masy ciała tygodniowo.</p>
<h2>Trening siłowy zamiast samego cardio</h2><p>Trening siłowy pomaga zachować mięśnie podczas redukcji, a to one decydują o tym, jak wyglądasz po schudnięciu i ile energii spalasz na co dzień. Dwa–trzy treningi siłowe w tygodniu to świetna baza.</p>
<h2>Białko w każdym posiłku</h2><p>Białko syci na dłużej i chroni mięśnie. Dobrym punktem wyjścia jest porcja białka (mięso, ryby, jaja, nabiał, rośliny strączkowe) w każdym głównym posiłku.</p>
<h2>Kroki i codzienny ruch</h2><p>Codzienna aktywność poza treningiem często spala więcej niż sam trening. Zacznij od zwiększenia liczby kroków o 2–3 tysiące dziennie względem obecnej średniej.</p>
<h2>Sen i stres</h2><p>Niewyspanie zwiększa apetyt i utrudnia regenerację. 7–9 godzin snu to jeden z najtańszych „suplementów” na redukcji.</p>
<h2>Cierpliwość i pomiary</h2><p>Waga waha się z dnia na dzień. Patrz na średnią tygodniową, obwody i zdjęcia. Jeśli przez 2–3 tygodnie nic się nie zmienia, skoryguj plan zamiast go porzucać.</p>
<h2>Kiedy warto skorzystać z pomocy trenera?</h2><p>Jeśli zaczynasz po raz kolejny, masz mało czasu albo kontuzje, trener oszczędzi Ci błędów i dopasuje plan do Twojego życia. W KB Motion zaczynamy od konsultacji i treningu wdrożeniowego. <a href="/treningi-personalne/">Zobacz treningi personalne</a> lub <a href="/trening-probny/">zapisz się na bezpłatną konsultację</a>.</p>',
		),
		array(
			'slug'  => 'pierwszy-trening-na-silowni-jak-sie-przygotowac',
			'title' => 'Pierwszy trening na siłowni: jak się przygotować i czego się spodziewać',
			'cat'   => 'Poradnik',
			'img'   => 'studio4',
			'desc'  => 'Pierwszy raz na siłowni? Co zabrać, co zjeść, jak wygląda rozgrzewka i pierwszy plan treningowy. Poradnik dla początkujących od KB Motion Wrocław.',
			'body'  => '<p>Pierwszy trening na siłowni potrafi stresować: nowe miejsce, nieznany sprzęt, obawa przed oceną. Dobra wiadomość jest taka, że wystarczy kilka prostych zasad, żeby czuć się pewnie od pierwszej minuty.</p>
<h2>Co zabrać?</h2><ul><li>Wygodny strój sportowy i czyste obuwie zmienne.</li><li>Ręcznik (na ławki i maty) oraz butelkę wody.</li></ul>
<h2>Co zjeść przed treningiem?</h2><p>Lekki posiłek z węglowodanami i białkiem 1,5–3 godziny wcześniej, np. jogurt z owocami lub kanapka z jajkiem. Na pusty żołądek łatwo o zawroty głowy.</p>
<h2>Rozgrzewka</h2><p>5–10 minut lekkiego cardio, a potem ruchy mobilizujące biodra, barki i kręgosłup. Pierwszą serię każdego ćwiczenia wykonaj z niewielkim obciążeniem.</p>
<h2>Prosty plan na start</h2><p>Na początek wystarczą podstawowe wzorce ruchowe: przysiad, zawias biodrowy (np. martwy ciąg z hantlami), wypychanie (pompki, wyciskanie), przyciąganie (wiosłowanie) i ćwiczenie na brzuch. 2–3 serie po 8–12 powtórzeń, z zapasem 2–3 powtórzeń w każdej serii.</p>
<h2>Technika przed ciężarem</h2><p>Na początku liczy się nauka ruchu. Poprawna technika chroni przed kontuzją i sprawia, że szybciej zobaczysz efekty. Dlatego warto, by pierwsze treningi poprowadził trener.</p>
<h2>Po treningu</h2><p>Zakwasy przez 1–3 dni są normalne. Pij wodę, zjedz posiłek z białkiem i wyśpij się. Kolejny trening zaplanuj po 48 godzinach.</p>
<h2>Zacznij spokojnie</h2><p>W kameralnym studiu nie ma tłumów, kolejek i oceniających spojrzeń. Jeśli chcesz zacząć z pomocą profesjonalisty, wybierz <a href="/treningi-personalne/">trening wdrożeniowy z konsultacją</a>, a jeśli wolisz trenować sam, sprawdź <a href="/karnety/">karnety</a>.</p>',
		),
	);
}

/**
 * Weekly group-class schedule (Tomasz 15.12.2026, valid from 4.01.2027; hours and start dates changed 26.12.2026, see kbm_classes_from_dates).
 * Rows: day (1 = Monday), start, end, name, trainer. One description per class name (kbm_class_descriptions).
 * Changing this list: bump KBM_CLASSES_REV so the installer replaces the kbm_class posts.
 */
define( 'KBM_CLASSES_REV', '2027-01c' ); // 26.12.2026: Agata 18:30 and 19:40 (Tomasz), same as kbmotionapp.pl.
define( 'KBM_CLASSES_FROM', '2027-01-04' );

function kbm_classes_data() {
	$a  = 'Aleksander Przychodzeń';
	$u  = 'Ula Mydłowska';
	$g  = 'Agata Kublicka';
	$ua = 'Ula Mydłowska / Aleksander Przychodzeń';
	return array(
		array( 1, '18:30', '19:25', 'Kondycja: wytrzymałość i siła', $g ),
		array( 1, '19:40', '20:35', 'Stretching i mobilność', $g ),
		array( 1, '19:15', '20:10', 'Motoryka sportowa', $a ),
		array( 1, '20:15', '21:10', 'Mobilność sportowca', $a ),
		array( 2, '07:00', '07:55', 'Motoryka: rakiety i golf', $a ),
		array( 2, '08:15', '09:10', 'Kondycja: wytrzymałość', $a ),
		array( 2, '17:15', '18:10', 'Siła i technika', $u ),
		array( 2, '18:30', '19:25', 'Pośladki i core', $u ),
		array( 2, '19:45', '20:40', 'Core i mobilność', $u ),
		array( 3, '07:00', '07:55', 'Kondycja: baza tlenowa', $ua ),
		array( 3, '08:00', '08:55', 'YOGALATES', $ua ),
		array( 3, '18:00', '18:55', 'Siła i sylwetka', $a ),
		array( 3, '19:15', '20:10', 'Core i mobilność', $a ),
		array( 4, '07:00', '07:55', 'Kondycja: siła', $a ),
		array( 4, '08:00', '08:55', 'Motoryka: gry zespołowe', $a ),
		array( 4, '18:30', '19:25', 'Kondycja: wytrzymałość i siła', $g ),
		array( 4, '19:40', '20:35', 'Stretching i mobilność', $g ),
		array( 5, '07:00', '07:55', 'Kondycja: wytrzymałość', $a ),
		array( 5, '08:15', '09:10', 'Reset i mobilność', $a ),
	);
}

/* Classes that start later than KBM_CLASSES_FROM (Tomasz 26.12.2026): day|start|name => first date. */
function kbm_classes_from_dates() {
	return array(
		'1|19:15|Motoryka sportowa'   => '2027-01-18',
		'1|20:15|Mobilność sportowca' => '2027-01-18',
		'2|17:15|Siła i technika'     => '2027-01-19',
		'2|18:30|Pośladki i core'     => '2027-01-19',
		'2|19:45|Core i mobilność'    => '2027-01-19',
	);
}

function kbm_class_descriptions() {
	return array(
		'Kondycja: wytrzymałość i siła' => 'Krótkie odcinki pracy na wytrzymałość przeplatane prostymi ćwiczeniami siłowymi. Nie musisz mieć formy na start: trener pokazuje każde ćwiczenie i dobiera tempo tak, żeby trening dawał satysfakcję, a nie wyczerpywał.',
		'Stretching i mobilność'   => 'Spokojne rozciąganie i ćwiczenia na zakres ruchu bioder, kręgosłupa i barków. Nie potrzebujesz żadnej elastyczności na start, bo każde ćwiczenie ma łatwiejszą wersję.',
		'Motoryka sportowa'        => 'Szybkość, zwinność, koordynacja i zmiany kierunku dla grających w tenisa, padla, golfa i sporty zespołowe. Ćwiczenia, które przekładają się wprost na kort i boisko.',
		'Mobilność sportowca'      => 'Mobilność bioder, odcinka piersiowego i barków plus stabilny core, czyli to, czego potrzebuje każda rotacja w uderzeniu. Dla graczy i dla każdego, kto chce ruszać się swobodniej.',
		'Motoryka: rakiety i golf' => 'Rotacja tułowia, praca nóg i szybka reakcja. Poranna sesja dla grających w tenisa, padla, squasha i golfa.',
		'Kondycja: wytrzymałość'   => 'Obwód ćwiczeń cardio i funkcjonalnych w równym, wymagającym tempie. Budujesz wydolność, którą czuć na co dzień.',
		'Siła i technika'          => 'Krok po kroku uczysz się podstawowych ćwiczeń: przysiadu, martwego ciągu, wyciskania i przyciągania. Zaczynasz od lekkiego obciążenia, a trener poprawia technikę na bieżąco, więc to dobre miejsce na pierwszy kontakt z treningiem siłowym.',
		'Pośladki i core'          => 'Ćwiczenia na pośladki i mięśnie brzucha z gumami i hantlami, w tempie, które da się utrzymać od pierwszych zajęć. Trener pokazuje każdy ruch i podpowiada, jak dobrać obciążenie.',
		'Core i mobilność'         => 'Spokojne wzmacnianie brzucha i mięśni głębokich połączone z ćwiczeniami na zakres ruchu. Bez skakania i bez pośpiechu: dobry wybór na początek, na lżejszy dzień i jako uzupełnienie innych treningów.',
		'Kondycja: baza tlenowa'   => 'Trening w równym, umiarkowanym tempie, który stopniowo buduje kondycję. Każdy pracuje swoim tempem, więc zajęcia sprawdzą się też wtedy, gdy dopiero wracasz do ruchu.',
		'YOGALATES'                => 'Połączenie jogi i pilatesu, które wzmacnia mięśnie głębokie, poprawia mobilność, elastyczność i stabilizację całego ciała. Ćwiczenia wykonywane są w kontrolowanym tempie, z naciskiem na technikę ruchu, równowagę i świadomy oddech. Zajęcia odpowiednie dla każdego poziomu zaawansowania.',
		'Siła i sylwetka'          => 'Trening siłowy całego ciała z wolnymi ciężarami, ułożony tak, by budować mięśnie i kształtować sylwetkę. Trener czuwa nad techniką i progresją.',
		'Kondycja: siła'           => 'Obwód ćwiczeń siłowych w tempie, które podnosi tętno. Siła i kondycja w jednym porannym treningu.',
		'Motoryka: gry zespołowe'  => 'Przyspieszenia, hamowanie, zmiany kierunku i skoczność, czyli fundament gry w piłkę, koszykówkę i siatkówkę, a także w tenisa i padla.',
		'Reset i mobilność'        => 'Rozluźnienie po tygodniu: mobilność, rolowanie i spokojny oddech. Wychodzisz lżejszy i gotowy na weekend.',
	);
}

/**
 * Polish public holidays that fall on Monday–Friday in a year (no group classes on these days).
 * Returns 'Y-m-d' => label.
 */
function kbm_pl_holidays( $year ) {
	$y = (int) $year;
	// Easter Sunday (anonymous Gregorian algorithm).
	$a = $y % 19; $b = intdiv( $y, 100 ); $c = $y % 100; $d = intdiv( $b, 4 ); $e = $b % 4;
	$f = intdiv( $b + 8, 25 ); $g = intdiv( $b - $f + 1, 3 ); $h = ( 19 * $a + $b - $d - $g + 15 ) % 30;
	$i = intdiv( $c, 4 ); $k = $c % 4; $l = ( 32 + 2 * $e + 2 * $i - $h - $k ) % 7; $m = intdiv( $a + 11 * $h + 22 * $l, 451 );
	$easter = gmmktime( 0, 0, 0, intdiv( $h + $l - 7 * $m + 114, 31 ), ( ( $h + $l - 7 * $m + 114 ) % 31 ) + 1, $y );
	$list = array(
		"$y-01-01" => 'Nowy Rok',
		"$y-01-06" => 'Trzech Króli',
		gmdate( 'Y-m-d', $easter + DAY_IN_SECONDS ) => 'Poniedziałek Wielkanocny',
		"$y-05-01" => 'Święto Pracy',
		"$y-05-03" => 'Święto Konstytucji 3 Maja',
		gmdate( 'Y-m-d', $easter + 60 * DAY_IN_SECONDS ) => 'Boże Ciało',
		"$y-08-15" => 'Wniebowzięcie NMP',
		"$y-11-01" => 'Wszystkich Świętych',
		"$y-11-11" => 'Święto Niepodległości',
		"$y-12-24" => 'Wigilia',
		"$y-12-25" => 'Boże Narodzenie',
		"$y-12-26" => 'Boże Narodzenie (drugi dzień)',
	);
	ksort( $list );
	return array_filter( $list, function ( $day ) {
		return (int) gmdate( 'N', strtotime( $day . ' 00:00:00 UTC' ) ) <= 5;
	}, ARRAY_FILTER_USE_KEY );
}
