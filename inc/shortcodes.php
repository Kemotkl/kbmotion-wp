<?php
defined( 'ABSPATH' ) || exit;

/* =========================================================
 * FAQ data (also used by the AI assistant and FAQPage schema)
 * ======================================================= */
function kbm_faq_data() {
	return ( function_exists( 'kbm_service_faq' ) ? kbm_service_faq() : array() ) + array(
		'karnety'  => array(
			array( 'Jaki karnet wybrać na start?', 'Jeśli chcesz trenować samodzielnie, wybierz karnet Siłownia: 399 zł miesięcznie bez zobowiązań albo taniej w umowie na 6 miesięcy (379 zł/mies.) lub 12 miesięcy (369 zł/mies.). Jeśli trenujesz z trenerem personalnym, wystarczy karnet Siłownia z trenerem za 219 zł miesięcznie, na czas nieokreślony i bez okresu wypowiedzenia.' ),
			array( 'Jak wygląda wejście do studia po zakupie?', 'Po opłaceniu zamówienia aktywujemy Twój karnet w systemie klubowym (zwykle tego samego dnia) i potwierdzamy to e-mailem. Trenujesz w godzinach 06:00–23:00.' ),
			array( 'Czy mogę przyjść tylko raz?', 'Tak. Pierwsze wejście na siłownię albo zajęcia grupowe jest darmowe: odbierzesz je online w aplikacji klubowej KB Motion (kbmotionapp.pl): „Siłownia” albo „Zajęcia grupowe” – jednorazowe darmowe wejście. Każde kolejne wejście jednorazowe kosztuje 49 zł na siłownię i 45 zł na zajęcia grupowe.' ),
			array( 'Czy karnet można przekazać innej osobie?', 'Nie. Karnety są imienne i przypisane do Twojego konta w aplikacji.' ),
			array( 'Jakie formy płatności akceptujecie?', 'Płacisz online kartą, BLIK-iem lub szybkim przelewem. Potwierdzenie i paragon dostajesz na e-mail.' ),
			array( 'Czy mogę odstąpić od umowy?', 'Kupując online jako konsument, możesz odstąpić od umowy w ciągu 14 dni. Jeśli na Twoje wyraźne żądanie zaczniesz korzystać z usługi wcześniej, zwracamy kwotę proporcjonalną do niewykorzystanej części. Szczegóły znajdziesz w regulaminie sklepu.' ),
		),
		'mini'     => array(
			array( 'Ile kosztuje trening w mini grupie?', '75 zł za trening od osoby. Dla porównania trening personalny 1:1 kosztuje 150–200 zł.' ),
			array( 'Ile osób jest w mini grupie?', 'Od 3 do 4 osób. Dzięki temu trener ma czas dla każdego, poprawia technikę i dobiera ćwiczenia do poziomu każdej osoby.' ),
			array( 'Nie mam z kim trenować. Mogę się zapisać?', 'Tak. Zaznacz w formularzu, że szukasz grupy. Dobierzemy osoby o podobnym celu, poziomie i pasujących godzinach, tak żebyś czuł(a) się komfortowo.' ),
			array( 'Kto prowadzi treningi?', 'Trener klubowy KB Motion. Trenera dobiera klub, dopasowując go do celu grupy i dostępnych terminów.' ),
			array( 'Czy mini grupa jest dla początkujących?', 'Tak. Trener pokazuje każde ćwiczenie i dobiera obciążenie do każdej osoby, więc w jednej grupie mogą trenować osoby na różnym poziomie.' ),
			array( 'Czym mini grupa różni się od zajęć grupowych?', 'Zajęcia grupowe mają stały grafik i zapisy w aplikacji. Mini grupa to 3–4 osoby, które trenują razem w terminie ustalonym dla nich, z planem dopasowanym do wspólnego celu.' ),
			array( 'Jak wygląda zapis?', 'Wypełnij formularz na tej stronie. Zadzwonimy w ciągu jednego dnia roboczego, ustalimy skład grupy, dni i godzinę pierwszego treningu.' ),
		),
		'treningi' => array(
			array( 'Jak zacząć współpracę z trenerem?', 'Masz dwie możliwości. Konsultacja stacjonarna z trenerem w studiu jest bezpłatna. Konsultacja razem z pierwszym treningiem wdrożeniowym (ok. 70 minut) kosztuje 99 zł, a z Kartą Nasz Wrocław 49 zł: poznamy Twoje cele, sprawdzimy technikę i ułożymy plan.' ),
			array( 'Ile kosztuje trening personalny?', 'Konsultacja stacjonarna w studiu jest bezpłatna. Konsultacja z pierwszym treningiem w studiu kosztuje 99 zł, a z Kartą Nasz Wrocław 49 zł. Trening z wybranym trenerem (Piotr, Tomasz, Patryk, Kasia, Ula, Gustaw) kosztuje 200 zł. Trening za 150 zł i pakiet 10 treningów za 1500 zł są z trenerem klubowym: wtedy trenera dobiera klub. Trening personalny dla dwóch osób kosztuje 250 zł, a pakiet 10 treningów dla dwóch osób 2500 zł. Wspólny trening rodzica z dzieckiem (7–15 lat) kosztuje 200 zł.' ),
			array( 'Czy mogę trenować razem z dzieckiem?', 'Tak. Trening rodzic + dziecko jest dla dzieci w wieku od 7 do 15 lat i kosztuje 200 zł za wspólny trening. Wchodzicie razem na jednej wejściówce, a na pierwszy trening możecie przyjść bez karnetu. Trenera dobiera klub, dopasowując go do wieku dziecka i Waszego celu.' ),
			array( 'Czy do treningów personalnych potrzebuję karnetu?', 'Tak, do treningów i pakietów potrzebny jest aktywny karnet na wejście do studia. Najkorzystniejszy jest karnet Siłownia z trenerem (219 zł/mies.) albo „Siłownia - 4 wejścia w miesiącu - z trenerem” (149 zł). Przy treningu rodzic + dziecko wystarczy jeden karnet rodzica, a pierwszy trening odbywa się bez karnetu.' ),
			array( 'Czy mogę wybrać konkretnego trenera?', 'Tak. Przy pojedynczym treningu wybierasz trenera przy zakupie albo w formularzu rezerwacji, gdzie przy każdym nazwisku widać cenę. W pakiecie 10 treningów trenera dobiera klub.' ),
			array( 'Jak odwołać trening?', 'Trening można odwołać lub przełożyć najpóźniej 24 godziny przed jego rozpoczęciem. Później trening może zostać uznany za zrealizowany.' ),
			array( 'Mam kontuzję. Czy mogę trenować?', 'W większości przypadków tak, a trening z trenerem jest wtedy najbezpieczniejszy. Przed pierwszym treningiem wypełnisz krótką ankietę zdrowotną PAR-Q, a trener dopasuje ćwiczenia do Twoich możliwości.' ),
		),
		'ogolne'   => array(
			array( 'Czy mogę najpierw zobaczyć studio?', 'Tak. Pierwsze, jednorazowe wejście na siłownię albo na zajęcia grupowe jest darmowe. Odbierzesz je online w aplikacji klubowej KB Motion (kbmotionapp.pl) (przycisk „Odbierz darmowe wejście” na stronie), a potem przychodzisz potrenować i sprawdzić studio, zanim kupisz karnet.' ),
			array( 'Gdzie jest studio i w jakich godzinach działa?', 'KB Motion mieści się przy ul. Nyskiej 61A we Wrocławiu. Studio jest otwarte codziennie od 06:00 do 23:00.' ),
			array( 'Czym KB Motion różni się od zwykłej siłowni?', 'To kameralne studio treningu personalnego o powierzchni 250 m². Zamiast tłumu masz spokojną przestrzeń, strefę siłową i salę fitness oraz trenerów, którzy znają Cię z imienia.' ),
			array( 'Jak zapisać się na zajęcia grupowe?', 'Na zajęcia zapisujesz się w aplikacji klubowej. Wybierasz karnet na 4 lub 8 wejść w miesiącu albo wejście jednorazowe.' ),
			array( 'Czy mogę kupić coś do picia na miejscu?', 'Tak. W bufecie są woda, kawa, napoje, odżywki KFD i ręczniki KB Motion.' ),
		),
	);
}

add_shortcode( 'kbm_faq', function ( $atts ) {
	$atts = shortcode_atts( array( 'set' => 'ogolne' ), $atts );
	$data = kbm_faq_data();
	$sets = array_map( 'trim', explode( ',', $atts['set'] ) );
	$html = '<div class="kbm-faq">';
	foreach ( $sets as $set ) {
		foreach ( $data[ $set ] ?? array() as $i => $qa ) {
			$html .= '<details class="kbm-faq__item"' . ( 0 === $i && $set === $sets[0] ? ' open' : '' ) . '><summary>' . esc_html( $qa[0] ) . '</summary><div class="kbm-faq__a"><p>' . esc_html( $qa[1] ) . '</p></div></details>';
		}
	}
	$GLOBALS['kbm_faq_used'] = array_merge( $GLOBALS['kbm_faq_used'] ?? array(), $sets );
	return $html . '</div>';
} );

/* =========================================================
 * Pricing cards from WooCommerce
 * ======================================================= */
add_shortcode( 'kbm_pricing', function ( $atts ) {
	$atts = shortcode_atts( array( 'cat' => 'karnety', 'limit' => 12, 'ids' => '' ), $atts );
	if ( ! function_exists( 'wc_get_products' ) ) {
		return current_user_can( 'manage_options' ) ? '<p class="kbm-note">Włącz WooCommerce i uruchom instalator KB Motion, aby wyświetlić cennik.</p>' : '';
	}
	$args = array( 'status' => 'publish', 'limit' => (int) $atts['limit'], 'orderby' => 'menu_order', 'order' => 'ASC', 'visibility' => 'visible' );
	if ( $atts['ids'] ) {
		$args['include'] = array_map( 'absint', explode( ',', $atts['ids'] ) );
		$args['orderby'] = 'include';
	} else {
		$args['category'] = array_map( 'trim', explode( ',', $atts['cat'] ) );
	}
	$products = wc_get_products( $args );
	if ( ! $products ) {
		return '';
	}
	$checkout = wc_get_checkout_url();
	ob_start();
	echo '<div class="kbm-pricing">';
	foreach ( $products as $p ) {
		$featured = $p->is_featured();
		$unit     = $p->get_meta( '_kbm_unit' );
		echo '<article class="kbm-price' . ( $featured ? ' is-featured' : '' ) . '">';
		$sale_to = ( ! $p->is_type( 'variable' ) && $p->is_on_sale() ) ? $p->get_date_on_sale_to() : null;
		if ( $sale_to ) {
			echo '<span class="kbm-price__badge is-sale">Promocja do ' . esc_html( wp_date( 'j.m.Y', $sale_to->getTimestamp() ) ) . '</span>';
		} elseif ( $featured ) {
			echo '<span class="kbm-price__badge">Najczęściej wybierany</span>';
		}
		echo '<h3 class="kbm-price__name">' . esc_html( $p->get_name() ) . '</h3>';
		$ext = function_exists( 'kbm_is_app_product' ) && kbm_is_app_product( $p->get_id() ); // bought in the club app kbmotionapp.pl (Tomasz 19.12.2026).
		echo $ext ? '<div class="kbm-price__form">' : '<form class="kbm-price__form" method="get" action="' . esc_url( $checkout ) . '">';
		if ( $p->is_type( 'variable' ) ) {
			$vars  = $p->get_available_variations( 'objects' );
			$first = true;
			if ( count( $vars ) > 3 ) { // many variants (trainers): one compact dropdown instead of a long list (Tomasz 19.12.2026).
				$opts = '';
				$head = '';
				$base = null; // price is shown above the list, so options only add it when it differs (club trainer 150 zł).
				foreach ( $vars as $v ) {
					$attrs = $v->get_variation_attributes();
					$label = implode( ' · ', array_map( 'wc_clean', array_values( $attrs ) ) );
					$vunit = $v->get_meta( '_kbm_unit' );
					$price = wp_kses_post( wc_price( wc_get_price_to_display( $v ), array( 'decimals' => 0 ) ) ) . ( $vunit ? '<small> ' . esc_html( $vunit ) . '</small>' : '' );
					$plain = wp_strip_all_tags( wc_price( wc_get_price_to_display( $v ), array( 'decimals' => 0 ) ) );
					$opts .= '<option value="' . (int) $v->get_id() . '" data-attrs="' . esc_attr( wp_json_encode( $attrs ) ) . '" data-price="' . esc_attr( $price ) . '"' . ( $first ? ' selected' : '' ) . '>' . esc_html( $label . ( isset( $base ) && $base !== $plain ? ' – ' . html_entity_decode( $plain, ENT_QUOTES, 'UTF-8' ) : '' ) ) . '</option>';
					if ( null === $base ) {
						$base = $plain;
					}
					if ( $first ) {
						$head = '<p class="kbm-price__amount" data-kbm-var-price>' . $price . '</p>';
						foreach ( $attrs as $k => $val ) {
							$head .= '<input type="hidden" class="kbm-attr" name="' . esc_attr( $k ) . '" value="' . esc_attr( $val ) . '">';
						}
					}
					$first = false;
				}
				$key = sanitize_title( (string) array_key_first( $p->get_variation_attributes() ) );
				echo $head . '<label class="kbm-price__pick"><span>' . ( false !== strpos( $key, 'trener' ) ? 'Wybierz trenera' : 'Wybierz wariant' ) . '</span><select name="variation_id" class="kbm-price__select">' . $opts . '</select></label>';
				if ( ! $ext ) {
					echo '<input type="hidden" name="add-to-cart" value="' . (int) $p->get_id() . '">';
				}
				$vars = array(); // handled above.
			}
			if ( $vars ) :
			echo '<fieldset class="kbm-price__vars"><legend class="screen-reader-text">Wybierz wariant</legend>';
			foreach ( $vars as $v ) {
				$attrs = $v->get_variation_attributes();
				$label = implode( ' · ', array_map( 'wc_clean', array_values( $attrs ) ) );
				$vunit = $v->get_meta( '_kbm_unit' );
				$json  = wp_json_encode( $attrs );
				printf(
					'<label class="kbm-var"><input type="radio" name="variation_id" value="%1$d" data-attrs="%2$s" %3$s><span class="kbm-var__label">%4$s</span><span class="kbm-var__price">%5$s%6$s</span></label>',
					(int) $v->get_id(),
					esc_attr( $json ),
					$first ? 'checked' : '',
					esc_html( $label ),
					wp_kses_post( wc_price( wc_get_price_to_display( $v ), array( 'decimals' => 0 ) ) ),
					$vunit ? '<small> ' . esc_html( $vunit ) . '</small>' : ''
				);
				if ( $first ) {
					foreach ( $attrs as $k => $val ) {
						echo '<input type="hidden" class="kbm-attr" name="' . esc_attr( $k ) . '" value="' . esc_attr( $val ) . '">';
					}
				}
				$first = false;
			}
			echo '</fieldset>';
			if ( ! $ext ) {
				echo '<input type="hidden" name="add-to-cart" value="' . (int) $p->get_id() . '">';
			}
			endif;
		} else {
			$was = $sale_to ? '<del class="kbm-price__was">' . wp_kses_post( wc_price( wc_get_price_to_display( $p, array( 'price' => $p->get_regular_price() ) ), array( 'decimals' => 0 ) ) ) . '</del> ' : '';
			echo '<p class="kbm-price__amount">' . $was . wp_kses_post( wc_price( wc_get_price_to_display( $p ), array( 'decimals' => 0 ) ) ) . ( $unit ? '<small> ' . esc_html( $unit ) . '</small>' : '' ) . '</p>';
			if ( $sale_to ) {
				echo '<p class="kbm-price__note">Cena przy zakupie do ' . esc_html( wp_date( 'j.m.Y', $sale_to->getTimestamp() ) ) . ', później ' . wp_kses_post( wc_price( wc_get_price_to_display( $p, array( 'price' => $p->get_regular_price() ) ), array( 'decimals' => 0 ) ) ) . esc_html( $unit ? ' ' . rtrim( $unit, '.' ) : '' ) . '.</p>';
			}
			if ( ! $ext ) {
				echo '<input type="hidden" name="add-to-cart" value="' . (int) $p->get_id() . '">';
			}
		}
		$desc = $p->get_short_description();
		if ( $desc ) {
			echo '<div class="kbm-price__desc">' . wp_kses_post( wpautop( $desc ) ) . '</div>';
		}
		if ( $ext ) {
			echo '<a class="kbm-btn kbm-btn--' . ( $featured ? 'gold' : 'dark' ) . ' kbm-price__cta" href="' . esc_url( kbm_product_buy_url( $p->get_id() ) ) . '" data-kbm-app-buy>' . esc_html( $p->get_meta( '_kbm_cta' ) ?: 'Kup teraz' ) . '</a>';
			echo '</div></article>';
		} else {
			echo '<button type="submit" class="kbm-btn kbm-btn--' . ( $featured ? 'gold' : 'dark' ) . ' kbm-price__cta">' . esc_html( $p->get_meta( '_kbm_cta' ) ?: 'Kup teraz' ) . '</button>';
			echo '</form></article>';
		}
	}
	echo '</div>';
	return ob_get_clean();
} );

/* =========================================================
 * Trainers grid
 * ======================================================= */
add_shortcode( 'kbm_trainers', function ( $atts ) {
	$atts = shortcode_atts( array( 'owners' => '', 'limit' => -1, 'names' => '' ), $atts );
	$args = array( 'post_type' => 'kbm_trainer', 'posts_per_page' => (int) $atts['limit'], 'orderby' => 'menu_order', 'order' => 'ASC' );
	if ( $atts['names'] ) {
		$args['post_name__in'] = array_map( 'sanitize_title', array_map( 'trim', explode( ',', $atts['names'] ) ) );
	} elseif ( '1' === $atts['owners'] ) {
		$args['meta_query'] = array( array( 'key' => '_kbm_is_owner', 'value' => '1' ) );
	} elseif ( '0' === $atts['owners'] ) {
		$args['meta_query'] = array( 'relation' => 'OR', array( 'key' => '_kbm_is_owner', 'compare' => 'NOT EXISTS' ), array( 'key' => '_kbm_is_owner', 'value' => '1', 'compare' => '!=' ) );
	}
	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		return '';
	}
	$book = kbm_url( 'treningi-personalne' );
	ob_start();
	echo '<div class="kbm-trainers">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id    = get_the_ID();
		$name  = get_the_title();
		$first = strtok( $name, ' ' );
		$role  = get_post_meta( $id, '_kbm_role', true );
		$tags  = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, '_kbm_tags', true ) ) ) );
		echo '<article class="kbm-trainer">';
		echo '<div class="kbm-trainer__img">';
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => esc_attr( $name . ' – trener KB Motion Wrocław' ) ) );
		} else {
			echo '<span class="kbm-trainer__initials" aria-hidden="true">' . esc_html( mb_substr( $first, 0, 1 ) . mb_substr( (string) strrchr( $name, ' ' ), 1, 1 ) ) . '</span>';
		}
		echo '</div><div class="kbm-trainer__body">';
		if ( $role ) {
			echo '<p class="kbm-eyebrow">' . esc_html( $role ) . '</p>';
		}
		echo '<h3 class="kbm-trainer__name">' . esc_html( $name ) . '</h3>';
		if ( $tags ) {
			echo '<ul class="kbm-tags">';
			foreach ( $tags as $t ) {
				echo '<li>' . esc_html( $t ) . '</li>';
			}
			echo '</ul>';
		}
		$price = (int) get_post_meta( $id, '_kbm_price', true );
		if ( $price ) {
			echo '<p class="kbm-trainer__price">' . esc_html( $price ) . ' zł / trening' . ( $price < 200 ? '<small class="kbm-trainer__note">trener klubowy, przy tej cenie trenera dobiera klub</small>' : '' ) . '</p>';
		}
		$ex = get_the_excerpt();
		if ( $ex && $ex !== $role ) {
			echo '<p class="kbm-trainer__bio">' . esc_html( $ex ) . '</p>';
		}
		$has_bio = $ex && $ex !== $role;
		if ( $has_bio ) {
			echo '<a class="kbm-link-arrow" href="' . esc_url( get_permalink() ) . '">Poznaj ' . esc_html( function_exists( 'kbm_name_accusative' ) ? kbm_name_accusative( $first ) : $first ) . '</a> ';
		}
		if ( $price ) {
			echo '<a class="kbm-link-arrow" href="' . esc_url( add_query_arg( 'trener', rawurlencode( $name ), $book ) . '#rezerwacja' ) . '">Umów trening z ' . esc_html( function_exists( 'kbm_name_instrumental' ) ? kbm_name_instrumental( $first ) : $first ) . '</a>';
		} else {
			echo '<a class="kbm-link-arrow" href="' . esc_url( kbm_url( 'grafik-zajec' ) ) . '">Grafik zajęć</a>';
		}
		echo '</div></article>';
	}
	wp_reset_postdata();
	echo '</div>';
	return ob_get_clean();
} );

/* =========================================================
 * Reviews
 * ======================================================= */
add_shortcode( 'kbm_reviews', function () {
	$q = new WP_Query( array( 'post_type' => 'kbm_review', 'posts_per_page' => 9, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	if ( ! $q->have_posts() ) {
		return '';
	}
	ob_start();
	echo '<div class="kbm-reviews">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$stars  = max( 1, min( 5, (int) ( get_post_meta( get_the_ID(), '_kbm_stars', true ) ?: 5 ) ) );
		$source = get_post_meta( get_the_ID(), '_kbm_source', true );
		echo '<figure class="kbm-review"><div class="kbm-review__stars" aria-label="Ocena ' . (int) $stars . ' na 5">' . str_repeat( '★', $stars ) . '</div>';
		echo '<blockquote>' . wp_kses_post( wpautop( get_the_content() ) ) . '</blockquote>';
		echo '<figcaption><strong>' . esc_html( get_the_title() ) . '</strong>' . ( $source ? ' · ' . esc_html( $source ) : '' ) . '</figcaption></figure>';
	}
	wp_reset_postdata();
	echo '</div>';
	return ob_get_clean();
} );

/* Wraps a whole section and hides it when there are no reviews. */
add_shortcode( 'kbm_if_reviews', function ( $atts, $content = '' ) {
	$has = (bool) get_posts( array( 'post_type' => 'kbm_review', 'numberposts' => 1, 'fields' => 'ids' ) );
	return $has ? do_shortcode( $content ) : '';
} );

/* =========================================================
 * Class schedule
 * ======================================================= */
function kbm_get_schedule() {
	$posts = get_posts( array( 'post_type' => 'kbm_class', 'numberposts' => 200, 'post_status' => 'publish' ) );
	$out   = array();
	$hidden = array();
	foreach ( function_exists( 'kbm_trainers_data' ) ? kbm_trainers_data() : array() as $t ) {
		if ( ! empty( $t[7] ) && 'Zajęcia grupowe' !== $t[1] ) { // group-class instructors are named in the schedule even without a profile (Tomasz 16.12.2026).
			$hidden[] = $t[0];
		}
	}
	foreach ( $posts as $p ) {
		$out[] = array(
			'name'    => $p->post_title,
			'day'     => (int) get_post_meta( $p->ID, '_kbm_day', true ),
			'start'   => (string) get_post_meta( $p->ID, '_kbm_start', true ),
			'end'     => (string) get_post_meta( $p->ID, '_kbm_end', true ),
			'trainer' => in_array( (string) get_post_meta( $p->ID, '_kbm_trainer', true ), $hidden, true ) ? '' : (string) get_post_meta( $p->ID, '_kbm_trainer', true ), // trainers hidden from the site are not named in the schedule.
			'level'   => (string) get_post_meta( $p->ID, '_kbm_level', true ),
			'desc'    => (string) $p->post_excerpt,
		);
	}
	usort( $out, function ( $a, $b ) {
		return array( $a['day'], $a['start'] ) <=> array( $b['day'], $b['start'] );
	} );
	return $out;
}

/* Classes that already run before the new timetable starts (Tomasz 16.12.2026): day|start|name. */
function kbm_classes_running_now() {
	return array( '1|18:30|Kondycja: wytrzymałość i siła', '4|18:30|Kondycja: wytrzymałość i siła' );
}

/* First date of a class (Y-m-d); empty = already running. */
function kbm_class_from( $it ) {
	$key = $it['day'] . '|' . $it['start'] . '|' . $it['name'];
	if ( in_array( $key, kbm_classes_running_now(), true ) ) {
		return '';
	}
	$late = kbm_classes_from_dates();
	return $late[ $key ] ?? ( defined( 'KBM_CLASSES_FROM' ) ? KBM_CLASSES_FROM : '' );
}

/* First date as text ("19 stycznia") while it is still ahead, otherwise ''. */
function kbm_class_from_label( $it ) {
	$months = array( 1 => 'stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia' );
	$from   = kbm_class_from( $it );
	return $from && wp_date( 'Y-m-d' ) < $from ? (int) substr( $from, 8, 2 ) . ' ' . $months[ (int) substr( $from, 5, 2 ) ] : '';
}

/* Class type ids in the club app (kbmotionapp.pl, table class_types): the booking link opens the app schedule filtered to that class. */
function kbm_class_book_url( $name ) {
	$ids = array(
		'Core i mobilność'             => 1,
		'YOGALATES'                    => 2,
		'Kondycja: baza tlenowa'       => 3,
		'Kondycja: wytrzymałość i siła' => 4,
		'Kondycja: siła'               => 5,
		'Kondycja: wytrzymałość'       => 6,
		'Mobilność sportowca'          => 7,
		'Motoryka sportowa'            => 8,
		'Motoryka: gry zespołowe'      => 9,
		'Motoryka: rakiety i golf'     => 10,
		'Pośladki i core'              => 11,
		'Reset i mobilność'            => 12,
		'Siła i sylwetka'              => 13,
		'Siła i technika'              => 14,
		'Stretching i mobilność'       => 15,
	);
	return isset( $ids[ $name ] ) ? add_query_arg( 'typ', $ids[ $name ], kbm_schedule_url() ) : kbm_schedule_url();
}

/** data-kbm-book = "day|start,day|start"; kbm.js adds the week of the nearest date to the link (client side, so cached pages stay correct). */
function kbm_class_book_link( $name, $slots, $label ) {
	$data = array();
	foreach ( $slots as $s ) {
		$data[] = $s['day'] . '|' . $s['start'] . '|' . kbm_class_from( $s );
	}
	return '<a class="kbm-class__book" href="' . esc_url( kbm_class_book_url( $name ) ) . '" data-kbm-book="' . esc_attr( implode( ',', $data ) ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( 'Zapisz się: ' . $label . ' (aplikacja klubowa, nowa karta)' ) . '">Zapisz się</a>';
}

/* Validity date, mini-group note and the weekday public holidays without classes (Tomasz 15.12.2026). */
function kbm_schedule_info() {
	$from   = defined( 'KBM_CLASSES_FROM' ) ? KBM_CLASSES_FROM : '';
	$months = array( 1 => 'stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia' );
	$wd     = array( 1 => 'pon.', 'wt.', 'śr.', 'czw.', 'pt.', 'sob.', 'niedz.' );
	$today  = function_exists( 'wp_date' ) ? wp_date( 'Y-m-d' ) : gmdate( 'Y-m-d' );
	$fmt    = function ( $ymd ) use ( $months ) {
		$t = strtotime( $ymd . ' 00:00:00 UTC' );
		return (int) gmdate( 'j', $t ) . ' ' . $months[ (int) gmdate( 'n', $t ) ];
	};
	echo '<div class="kbm-schedule__info">';
	echo '<p class="kbm-schedule__info-main">';
	$last = max( array_merge( array( $from ), array_values( kbm_classes_from_dates() ) ) );
	if ( $last && $today < $last ) {
		echo '<span class="kbm-schedule__legend" data-kbm-until="' . esc_attr( $last ) . '">';
		if ( $from && $today < $from ) {
			echo '<span data-kbm-until="' . esc_attr( $from ) . '"><span class="kbm-class__badge is-now">Już teraz</span> te zajęcia odbywają się już teraz. </span>';
		}
		echo 'Zajęcia z oznaczeniem <span class="kbm-class__badge is-soon">Od…</span> startują w podanym dniu, zapisy w aplikacji klubowej.</span> ';
	}
	echo 'Wszystkie zajęcia prowadzimy w mini grupach, więc trener ma czas dla każdej osoby na sali.</p>';
	if ( function_exists( 'kbm_pl_holidays' ) ) {
		$year = max( (int) substr( $today, 0, 4 ), (int) substr( $from ?: $today, 0, 4 ) );
		$hol  = array();
		foreach ( kbm_pl_holidays( $year ) as $day => $label ) {
			if ( $day >= max( $today, $from ) ) {
				$hol[ $day ] = $label;
			}
		}
		if ( $hol ) {
			echo '<div class="kbm-schedule__holidays"><p class="kbm-schedule__holidays-title">W święta zajęcia się nie odbywają. Dni bez zajęć w ' . (int) $year . ':</p><ul>';
			foreach ( $hol as $day => $label ) {
				echo '<li><strong>' . esc_html( $fmt( $day ) ) . '</strong> ' . esc_html( $wd[ (int) gmdate( 'N', strtotime( $day . ' 00:00:00 UTC' ) ) ] . ' · ' . $label ) . '</li>';
			}
			echo '</ul></div>';
		}
	}
	echo '</div>';
}

add_shortcode( 'kbm_schedule', function () {
	$items = kbm_get_schedule();
	$app   = kbm_schedule_url();
	if ( ! $items ) {
		return '<div class="kbm-schedule-empty"><p>Aktualny grafik zajęć grupowych z wolnymi miejscami sprawdzisz i zarezerwujesz w aplikacji klubowej.</p><p><a class="kbm-btn kbm-btn--gold" href="' . esc_url( $app ) . '" target="_blank" rel="noopener">Zobacz grafik i zapisz się</a></p></div>';
	}
	$days = kbm_days();
	$by   = array();
	foreach ( $items as $it ) {
		$by[ $it['day'] ][] = $it;
	}
	$from       = defined( 'KBM_CLASSES_FROM' ) ? KBM_CLASSES_FROM : '';
	$pre        = $from && ( function_exists( 'wp_date' ) ? wp_date( 'Y-m-d' ) : gmdate( 'Y-m-d' ) ) < $from;
	ob_start();
	kbm_schedule_info();
	$info = ob_get_clean();
	$cols = array();
	foreach ( $days as $n => $label ) {
		$cols[] = empty( $by[ $n ] ) ? 'minmax(0,1fr)' : 'minmax(0,1.6fr)';
	}
	ob_start();
	echo $info; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in kbm_schedule_info().
	$year   = (int) gmdate( 'Y' );
	$closed = function_exists( 'kbm_pl_holidays' ) ? array_keys( kbm_pl_holidays( $year ) + kbm_pl_holidays( $year + 1 ) ) : array();
	echo '<div class="kbm-schedule" data-kbm-closed="' . esc_attr( implode( ',', $closed ) ) . '" role="list" style="--kbm-cols:' . esc_attr( implode( ' ', $cols ) ) . '">';
	foreach ( $days as $n => $label ) {
		$has = ! empty( $by[ $n ] );
		echo '<section class="kbm-schedule__day ' . ( $has ? 'is-class' : 'is-rest' ) . '" data-day="' . (int) $n . '" role="listitem"><h3><span class="kbm-schedule__long">' . esc_html( $label ) . '</span><span class="kbm-schedule__short" aria-hidden="true">' . esc_html( mb_substr( $label, 0, 3 ) ) . '</span><span class="kbm-schedule__today" hidden>Dziś</span></h3>';
		if ( ! $has ) {
			echo '<p class="kbm-schedule__none">Trening własny i treningi personalne</p>';
		} else {
			foreach ( $by[ $n ] as $it ) {
				$badge = '';
				$cls   = 'kbm-class';
				$soon  = kbm_class_from_label( $it );
				if ( $soon ) { // not started yet: show its own first date (Tomasz 26.12.2026).
					$cls  .= ' is-soon';
					$badge = '<span class="kbm-class__badge is-soon" data-kbm-until="' . esc_attr( kbm_class_from( $it ) ) . '">Od ' . esc_html( $soon ) . '</span>';
				} elseif ( $pre && '' === kbm_class_from( $it ) ) { // before the new timetable starts: mark what already runs (Tomasz 16.12.2026).
					$cls  .= ' is-now';
					$badge = '<span class="kbm-class__badge is-now" data-kbm-until="' . esc_attr( $from ) . '">Już teraz</span>';
				}
				echo '<div class="' . esc_attr( $cls ) . '"><span class="kbm-class__time">' . esc_html( $it['start'] . ( $it['end'] ? '–' . $it['end'] : '' ) ) . '</span><strong class="kbm-class__name">' . esc_html( $it['name'] ) . ( $badge ? ' ' . $badge : '' ) . '</strong>';
				if ( $it['trainer'] || $it['level'] ) {
					echo '<span class="kbm-class__meta">' . esc_html( trim( $it['trainer'] . ( $it['trainer'] && $it['level'] ? ' · ' : '' ) . $it['level'] ) ) . '</span>';
				}
				echo kbm_class_book_link( $it['name'], array( $it ), $it['name'] . ', ' . ( $days[ $it['day'] ] ?? '' ) . ' ' . $it['start'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
				echo '</div>';
			}
		}
		echo '</section>';
	}
	echo '</div>';
	$about = array(); // one description per class name, shown under the week grid.
	foreach ( $items as $it ) {
		if ( '' !== $it['desc'] && ! isset( $about[ $it['name'] ] ) ) {
			$about[ $it['name'] ] = $it;
		}
	}
	echo '<div class="kbm-schedule__foot">';
	if ( $about ) {
		echo '<div class="kbm-schedule__about">';
		foreach ( $about as $name => $it ) {
			$when  = array();
			$slots = array();
			foreach ( $items as $x ) {
				if ( $x['name'] === $name ) {
					$slots[] = $x;
					$when[] = mb_strtolower( $days[ $x['day'] ] ?? '' ) . ' ' . $x['start'];
				}
			}
			echo '<div class="kbm-schedule__about-item"><h3>' . esc_html( $name ) . '</h3><p class="kbm-schedule__when">' . esc_html( implode( ' · ', array_unique( $when ) ) . ( $it['level'] ? ' · ' . $it['level'] : '' ) ) . '</p><p>' . esc_html( $it['desc'] ) . '</p>' . kbm_class_book_link( $name, $slots, $name ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
		}
		echo '</div>';
	}
	echo '<div class="kbm-schedule__cta"><p class="kbm-schedule__cta-title">Zapisy w aplikacji klubowej</p><p class="kbm-schedule__cta-text">Wolne miejsca widzisz na bieżąco. Rezerwacja zajmuje kilka sekund.</p><a class="kbm-btn kbm-btn--gold" href="' . esc_url( $app ) . '" target="_blank" rel="noopener">Zarezerwuj miejsce w aplikacji</a></div>';
	echo '</div>';
	return ob_get_clean();
} );

/* =========================================================
 * Contact data + privacy-friendly map
 * ======================================================= */
add_shortcode( 'kbm_contact', function () {
	$phone = kbm_opt( 'phone' );
	$html  = '<ul class="kbm-contact">';
	$html .= '<li><span class="kbm-contact__k">Adres</span><span>' . esc_html( kbm_opt( 'street' ) . ', ' . kbm_opt( 'postcode' ) . ' ' . kbm_opt( 'city' ) ) . '</span></li>';
	if ( $phone ) {
		$html .= '<li><span class="kbm-contact__k">Telefon</span><a href="' . esc_attr( kbm_phone_link() ) . '">' . esc_html( $phone ) . '</a></li>';
	}
	if ( kbm_phones() ) {
		$html .= '<li><span class="kbm-contact__k">Telefon · śmiało dzwoń</span><span class="kbm-contact__tels">';
		foreach ( kbm_phones() as $ph ) {
			$html .= '<a href="' . esc_attr( $ph['tel'] ) . '"><span>' . esc_html( $ph['who'] ) . '</span>' . esc_html( $ph['num'] ) . '</a>';
		}
		$html .= '</span></li>';
	}
	$html .= '<li><span class="kbm-contact__k">Aplikacja klubowa</span><span class="kbm-contact__app"><a href="' . esc_url( kbm_app_url() ) . '" target="_blank" rel="noopener">kbmotionapp.pl</a></span><span class="kbm-contact__note">karnety, treningi i zapisy na zajęcia</span></li>';
	$html .= '<li><span class="kbm-contact__k">E-mail</span><a href="mailto:' . esc_attr( kbm_opt( 'email' ) ) . '">' . esc_html( kbm_opt( 'email' ) ) . '</a></li>';
	$html .= '<li><span class="kbm-contact__k">Godziny</span><span>' . esc_html( kbm_opt( 'hours' ) ) . '</span></li>';
	$html .= '</ul>';
	return $html;
} );

/* Club app kbmotionapp.pl (Tomasz 19.12.2026, replaces the eFitness store buttons): [kbm_app] or [kbm_app variant="compact"] */
function kbm_app_buttons_html() {
	return '<div class="kbm-app__btns">'
		. '<a class="kbm-btn kbm-btn--gold" href="' . esc_url( kbm_app_url( 'rejestracja' ) ) . '" target="_blank" rel="noopener">Załóż konto</a>'
		. '<a class="kbm-btn kbm-btn--ghost" href="' . esc_url( kbm_app_url( 'logowanie' ) ) . '" target="_blank" rel="noopener">Zaloguj się</a>'
		. '</div>';
}

add_shortcode( 'kbm_app', function ( $atts ) {
	$atts = shortcode_atts( array( 'variant' => 'band' ), $atts );
	if ( 'compact' === $atts['variant'] ) {
		return '<div class="kbm-app kbm-app--compact"><p class="kbm-app__lead"><strong>Aplikacja klubowa KB Motion.</strong> Na kbmotionapp.pl kupujesz karnety i treningi, zapisujesz się na zajęcia i sprawdzasz swój karnet.</p>' . kbm_app_buttons_html() . '</div>';
	}
	return '<div class="kbm-app kbm-reveal"><div class="kbm-app__txt"><p class="kbm-eyebrow">Aplikacja klubowa</p><h2>Zapisy na zajęcia w aplikacji</h2>'
		. '<p>W aplikacji klubowej KB Motion na kbmotionapp.pl kupujesz karnety i treningi, zapisujesz się na zajęcia grupowe i sprawdzasz swój karnet.</p>'
		. '<ol class="kbm-app__steps"><li><b>1</b><span>Wejdź na <strong>kbmotionapp.pl</strong></span></li><li><b>2</b><span>Załóż konto albo zaloguj się</span></li><li><b>3</b><span>Wybierz karnet lub trening i zapisz się na zajęcia w grafiku</span></li></ol></div>'
		. '<div class="kbm-app__side">' . kbm_app_buttons_html() . '<p class="kbm-app__hint">Działa w przeglądarce na telefonie i komputerze</p></div></div>';
} );

/* One-time free entry to the gym or a group class, claimed in the club app kbmotionapp.pl. [kbm_free_entry] – light "ticket" card, distinct from the dark CTA boxes. */
add_shortcode( 'kbm_free_entry', function ( $atts ) {
	$atts = shortcode_atts( array( 'h1' => '' ), $atts );
	$tag  = $atts['h1'] ? 'h1' : 'h2';
	$chk = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M9.5 16.2 5.3 12l-1.4 1.4 5.6 5.6 11.2-11.2-1.4-1.4z"/></svg>';
	return '<div class="kbm-ticket kbm-reveal">'
		. '<div class="kbm-ticket__stub" aria-hidden="true"><span class="kbm-ticket__price">0<small>zł</small></span><span class="kbm-ticket__lbl">wejście<br>na start</span></div>'
		. '<div class="kbm-ticket__body"><p class="kbm-eyebrow">Na dobry początek</p><' . $tag . '>Darmowe wejście na siłownię i zajęcia grupowe</' . $tag . '>'
		. '<p>Jedno wejście za darmo, żeby sprawdzić studio, zanim kupisz karnet. Potrenuj w strefie siłowej albo przyjdź na zajęcia w małej grupie. Wejście odbierasz online w aplikacji klubowej KB Motion (kbmotionapp.pl): wybierz siłownię albo zajęcia grupowe.</p>'
		. '<ul class="kbm-ticket__perks"><li>' . $chk . 'Siłownia codziennie 6:00–23:00</li><li>' . $chk . 'Zajęcia w małych grupach</li><li>' . $chk . 'Bez zobowiązań</li></ul>'
		. '<div class="kbm-ticket__cta"><a class="kbm-btn kbm-btn--dark" href="' . esc_url( kbm_free_entry_url() ) . '" target="_blank" rel="noopener">Odbierz darmowe wejście</a><a class="kbm-link-arrow" href="' . esc_url( kbm_url( 'karnety' ) ) . '">Zobacz karnety</a></div>'
		. '</div></div>';
} );

/* "Masz pytania? Śmiało dzwoń" – owners' phone numbers. [kbm_call] (band) or [kbm_call variant="inline"|"faq"]. */
function kbm_call_tel_html( $ph ) {
	return '<a class="kbm-call__tel" href="' . esc_attr( $ph['tel'] ) . '" aria-label="' . esc_attr( 'Zadzwoń: ' . $ph['who'] . ', ' . $ph['num'] ) . '">'
		. '<svg class="kbm-call__ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>'
		. '<span><b>' . esc_html( $ph['who'] ) . '</b><span>' . esc_html( $ph['num'] ) . '</span></span></a>';
}

add_shortcode( 'kbm_call', function ( $atts ) {
	$atts   = shortcode_atts( array( 'variant' => 'band' ), $atts );
	$phones = kbm_phones();
	if ( ! $phones ) {
		return '';
	}
	$tels = '<div class="kbm-call__tels">' . implode( '', array_map( 'kbm_call_tel_html', $phones ) ) . '</div>';
	if ( 'inline' === $atts['variant'] ) {
		return '<div class="kbm-call kbm-call--inline"><p class="kbm-call__lead"><strong>Wolisz porozmawiać?</strong> Śmiało dzwoń, odbieramy osobiście.</p>' . $tels . '</div>';
	}
	$faq  = 'faq' === $atts['variant'];
	$text = 'Odbieramy osobiście: Piotr i Tomasz, trenerzy KB Motion. Pomożemy dobrać karnet, trenera albo podpowiemy, od czego zacząć.';
	if ( $faq ) {
		$text .= ' Wolisz napisać? <a href="' . esc_url( kbm_url( 'kontakt' ) ) . '">Wyślij wiadomość</a>, odpowiemy zwykle w ciągu jednego dnia roboczego.';
	}
	return '<div class="kbm-call kbm-reveal"><div class="kbm-call__txt"><p class="kbm-eyebrow">' . ( $faq ? 'Masz inne pytanie?' : 'Masz pytania?' ) . '</p><h2>Śmiało dzwoń</h2><p>' . $text . '</p></div>' . $tels . '</div>';
} );

add_shortcode( 'kbm_map', function () {
	$q   = rawurlencode( 'KB Motion, ' . kbm_opt( 'street' ) . ', ' . kbm_opt( 'postcode' ) . ' ' . kbm_opt( 'city' ) );
	$src = 'https://www.google.com/maps?q=' . $q . '&output=embed';
	$nav = 'https://www.google.com/maps/dir/?api=1&destination=' . $q;
	return '<div class="kbm-map" data-src="' . esc_url( $src ) . '"><div class="kbm-map__inner"><p><strong>' . esc_html( kbm_opt( 'street' ) . ', ' . kbm_opt( 'city' ) ) . '</strong></p><p>Mapa Google ładuje się dopiero po kliknięciu, aby nie zapisywać cookies bez Twojej zgody.</p><p class="kbm-map__btns"><button type="button" class="kbm-btn kbm-btn--gold kbm-map__load">Pokaż mapę</button> <a class="kbm-btn kbm-btn--ghost" href="' . esc_url( $nav ) . '" target="_blank" rel="noopener">Wyznacz trasę</a></p></div></div>';
} );

/* Current year for the footer. */
add_shortcode( 'kbm_year', function () {
	return esc_html( wp_date( 'Y' ) );
} );

add_shortcode( 'kbm_company', function () {
	return esc_html( kbm_opt( 'company' ) . ' · NIP ' . kbm_opt( 'nip' ) . ' · ' . kbm_opt( 'company_address' ) );
} );

add_shortcode( 'kbm_opt', function ( $atts ) {
	$atts = shortcode_atts( array( 'key' => '' ), $atts );
	return in_array( $atts['key'], array( 'email', 'phone', 'street', 'city', 'postcode', 'hours', 'company', 'nip', 'company_address' ), true ) ? esc_html( kbm_opt( $atts['key'] ) ) : '';
} );

/* Social icons (rendered only when URLs are set). */
add_shortcode( 'kbm_social', function () {
	$out = '';
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook' ) as $k => $label ) {
		$u = kbm_opt( $k );
		if ( $u ) {
			$out .= '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
		}
	}
	return $out ? '<p class="kbm-social">' . $out . '</p>' : '';
} );

/* Shortcodes inside block-theme template parts. */
add_filter( 'render_block_core/shortcode', function ( $content ) {
	return do_shortcode( $content );
} );

/* Audit T6: header menu gets "Siłownia" and "Grafik" becomes "Zajęcia" (theme files are not redeployed). */
add_filter( 'render_block_core/navigation-link', function ( $html, $block ) {
	$url = $block['attrs']['url'] ?? '';
	if ( '/karnety/' === $url ) {
		$gym  = str_replace( array( 'href="/karnety/"', '>Karnety<' ), array( 'href="/silownia-wroclaw/"', '>Siłownia<' ), $html );
		$html = $gym . $html;
	} elseif ( '/grafik-zajec/' === $url ) {
		$html = str_replace( array( 'href="/grafik-zajec/"', '>Grafik<' ), array( 'href="/zajecia-grupowe/"', '>Zajęcia<' ), $html );
	}
	return $html;
}, 10, 2 );

/* Audit T13: blog index H1 from the audit sheet (home.html lives in the theme). */
add_filter( 'render_block_core/heading', function ( $html ) {
	if ( is_home() && false !== strpos( $html, '>Trening, dieta i zdrowy ruch<' ) ) {
		$html = str_replace( '>Trening, dieta i zdrowy ruch<', '>Blog KB Motion<', $html );
	}
	return $html;
} );

/* Theme footer label: make clear the free consultation is in the studio (theme files are not redeployed separately). */
add_filter( 'render_block', function ( $html, $block ) {
	if ( in_array( $block['blockName'] ?? '', array( 'core/template-part', 'core/navigation', 'core/navigation-link' ), true ) ) { // Tomasz 3.12.2026: consultation only in the studio.
		$html = str_replace( array( 'Bezpłatna konsultacja online', 'Konsultacja online' ), array( 'Bezpłatna konsultacja stacjonarna', 'Konsultacja stacjonarna' ), $html );
	}
	if ( 'core/template-part' === ( $block['blockName'] ?? '' ) && 'footer' === ( $block['attrs']['slug'] ?? '' ) ) {
		$html = str_replace( '>Bezpłatna konsultacja<', '>Bezpłatna konsultacja stacjonarna<', $html );
		// Owners' phone numbers under the footer call to action.
		if ( kbm_phones() && false === strpos( $html, 'kbm-footer__call' ) && preg_match( '#<h2 class="wp-block-heading kbm-footer__cta-title">.*?</h2>#s', $html, $m ) ) {
			$links = array();
			foreach ( kbm_phones() as $ph ) {
				$links[] = '<a href="' . esc_attr( $ph['tel'] ) . '"><span>' . esc_html( $ph['who'] ) . '</span> ' . esc_html( $ph['num'] ) . '</a>';
			}
			$html = str_replace( $m[0], '<div class="kbm-footer__cta-txt">' . $m[0] . '<p class="kbm-footer__call">Masz pytania? Śmiało dzwoń: ' . implode( '<i aria-hidden="true">·</i>', $links ) . '</p></div>', $html );
		}
		if ( false === strpos( $html, 'href="/blog/"' ) ) { // audit T13
			$html = str_replace( '<li><a href="/faq/">FAQ</a></li>', '<li><a href="/faq/">FAQ</a></li><li><a href="/blog/">Blog</a></li>', $html );
		}
		// Audit T6: service pages in the footer offer list.
		if ( false === strpos( $html, 'href="/silownia-wroclaw/"' ) ) {
			$html = str_replace( '<li><a href="/treningi-personalne/">Treningi personalne</a></li>', '<li><a href="/silownia-wroclaw/">Siłownia 6–23</a></li><li><a href="/treningi-personalne/">Treningi personalne</a></li><li><a href="/zajecia-grupowe/">Zajęcia grupowe</a></li><li><a href="/trening-biegowy-wroclaw/">Trening dla biegaczy</a></li><li><a href="/trening-dla-kobiet/">Trening dla kobiet</a></li>', $html );
		}
	}
	return $html;
}, 10, 2 );


/* Mini-group training offer (3–4 people, 75 zł per person per session). [kbm_mini] */
function kbm_mini_signup_url() {
	return kbm_url( 'mini-grupy' ) . '#zapis'; // own sign-up form (Tomasz 19.12.2026).
}
add_shortcode( 'kbm_mini', function () {
	$ph  = kbm_phones();
	$tel = $ph ? '<a class="kbm-mini__tel" href="' . esc_attr( $ph[0]['tel'] ) . '">albo zadzwoń: ' . esc_html( $ph[0]['num'] ) . '</a>' : '';
	$ico = array(
		'group' => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M16 11a3 3 0 1 0-3-3 3 3 0 0 0 3 3Zm-8 0a3 3 0 1 0-3-3 3 3 0 0 0 3 3Zm0 2c-2.3 0-7 1.2-7 3.5V19h14v-2.5C15 14.2 10.3 13 8 13Zm8 0c-.3 0-.6 0-1 .1a4.2 4.2 0 0 1 2 3.4V19h6v-2.5c0-2.3-4.7-3.5-7-3.5Z"/></svg>',
		'check' => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>',
		'coach' => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 12c4.4 0 8 2 8 4.5V22H4v-3.5C4 16 7.6 14 12 14Z"/></svg>',
	);
	$li  = function ( $i, $b, $t ) use ( $ico ) {
		return '<li><span class="kbm-mini__ico" aria-hidden="true">' . $ico[ $i ] . '</span><span><b>' . $b . '</b>' . $t . '</span></li>';
	};
	return '<div class="kbm-mini kbm-reveal" id="mini-grupy">'
		. '<div class="kbm-mini__txt"><p class="kbm-eyebrow">Nowość · treningi w mini grupach</p>'
		. '<h2>Trening personalny jest za drogi? Trenuj w mini grupie</h2>'
		. '<p class="kbm-mini__lead">Zabierz znajomych i trenujmy razem. Trener prowadzi całą grupę, poprawia technikę każdej osoby i dobiera ćwiczenia do Waszego poziomu. Jakość treningu personalnego, za mniejsze pieniądze.</p>'
		. '<ul class="kbm-mini__perks">'
		. $li( 'group', 'Grupy 3–4 osobowe', 'Trener ma czas dla każdego.' )
		. $li( 'check', 'Nie masz ekipy? Nie przejmuj się', 'Zbierzemy grupę za Ciebie, taką, w której poczujesz się komfortowo.' )
		. $li( 'coach', 'Prowadzi: trener klubowy', 'Doświadczony trener KB Motion.' )
		. '</ul></div>'
		. '<div class="kbm-mini__card"><div class="kbm-mini__people" aria-hidden="true"><i></i><i></i><i></i><i class="is-plus">+1</i></div>'
		. '<p class="kbm-mini__k">Cena za trening</p>'
		. '<p class="kbm-mini__price"><b>75</b><span>zł<small>/ osoba</small></span></p>'
		. '<p class="kbm-mini__cmp">Trening personalny 1:1 to 150–200 zł</p>'
		. '<a class="kbm-btn kbm-btn--gold" href="' . esc_url( kbm_mini_signup_url() ) . '">Zapisz się do mini grupy</a>'
		. $tel . '</div></div>';
} );



/* Quick buy without a membership (Tomasz 17.12.2026): single entry to the gym or a group class and the parent + child training, one tap to checkout. */
add_shortcode( 'kbm_quick_buy', function () {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	$checkout = wc_get_checkout_url();
	$cards    = array();
	$single   = wc_get_product( kbm_find_post( 'wejscie-jednorazowe', 'product' ) );
	$entry    = '';
	if ( $single && $single->is_type( 'variable' ) && $single->is_purchasable() ) {
		/* One "Wejściówka" card with a gym / group class choice (Tomasz 17.12.2026). */
		$copy = array(
			'Siłownia'        => array( 'Siłownia', 'Jeden trening w strefie siłowej i na sali fitness, codziennie 6:00–23:00.' ),
			'Zajęcia grupowe' => array( 'Zajęcia grupowe', 'Jedne zajęcia w mini grupie. Miejsce rezerwujesz w aplikacji klubowej.' ),
		);
		$opts = array();
		foreach ( $single->get_available_variations( 'objects' ) as $v ) {
			$attrs = $v->get_variation_attributes();
			$val   = (string) reset( $attrs );
			if ( isset( $copy[ $val ] ) && $v->is_purchasable() ) {
				$opts[ $val ] = array( $v, $attrs );
			}
		}
		$opts = array_filter( array_merge( array_fill_keys( array_keys( $copy ), null ), $opts ) );
		if ( $opts ) {
			$first = true;
			$radios = '';
			$price0 = '';
			$desc0  = '';
			foreach ( $opts as $val => $o ) {
				$price = wp_kses_post( wc_price( wc_get_price_to_display( $o[0] ), array( 'decimals' => 0 ) ) );
				$href  = kbm_product_buy_url( $single->get_id() ); // bought in the club app (Tomasz 19.12.2026).
				if ( $first ) {
					$price0 = $price;
					$desc0  = $copy[ $val ][1];
					$href0  = $href;
				}
				$radios .= '<label class="kbm-quick__opt"><input type="radio" name="kbm_entry" value="' . esc_attr( $val ) . '"' . ( $first ? ' checked' : '' )
					. ' data-price="' . esc_attr( $price ) . '" data-desc="' . esc_attr( $copy[ $val ][1] ) . '" data-href="' . esc_url( $href ) . '">'
					. '<span>' . esc_html( $copy[ $val ][0] ) . ' <b>' . $price . '</b></span></label>';
				$first = false;
			}
			$entry = '<article class="kbm-quick__card kbm-quick__card--entry" role="listitem" data-kbm-entry>'
				. '<h3 class="kbm-quick__name">Wejściówka</h3>'
				. '<div class="kbm-quick__form">'
				. '<fieldset class="kbm-quick__opts"><legend>Wybierz, na co wchodzisz</legend>' . $radios . '</fieldset>'
				. '<p class="kbm-quick__price" data-kbm-price>' . $price0 . '<small> za wejście</small></p>'
				. '<p class="kbm-quick__desc" data-kbm-desc>' . esc_html( $desc0 ) . '</p>'
				. '<a class="kbm-btn kbm-btn--gold kbm-quick__cta" href="' . esc_url( $href0 ) . '" rel="nofollow" data-kbm-buy>Kup wejściówkę</a>'
				. '</div></article>';
		}
	}
	/* Parent + child training is sold only under Treningi personalne (Tomasz 19.12.2026). */
	if ( ! $cards && ! $entry ) {
		return '';
	}
	$h = '<div class="kbm-quick" role="list">' . $entry;
	foreach ( $cards as $c ) {
		$h .= '<article class="kbm-quick__card" role="listitem">'
			. ( $c[6] ? '<span class="kbm-quick__tag">' . esc_html( $c[6] ) . '</span>' : '' )
			. '<h3 class="kbm-quick__name">' . esc_html( $c[0] ) . '</h3>'
			. '<p class="kbm-quick__price">' . wp_kses_post( wc_price( $c[1], array( 'decimals' => 0 ) ) ) . '<small> ' . esc_html( $c[2] ) . '</small></p>'
			. '<p class="kbm-quick__desc">' . esc_html( $c[3] ) . '</p>'
			. '<a class="kbm-btn kbm-btn--gold kbm-quick__cta" href="' . esc_url( $c[5] ) . '" rel="nofollow">' . esc_html( $c[4] ) . '</a>'
			. '</article>';
	}
	return $h . '</div><p class="kbm-quick__note">Płacisz online kartą lub BLIK-iem. Bez karnetu i bez zobowiązań.</p>';
} );
