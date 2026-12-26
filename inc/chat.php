<?php
defined( 'ABSPATH' ) || exit;

/**
 * AI assistant. Calls the Claude Messages API (raw HTTP via wp_remote_post – no Composer in a WP plugin)
 * with a system prompt generated from live site data (WooCommerce prices, schedule, trainers, FAQ).
 * Without an API key it answers from the same knowledge with a deterministic keyword matcher.
 */

function kbm_knowledge() {
	$k   = array();
	$k[] = 'STUDIO: KB Motion – siłownia i studio treningu personalnego, ' . kbm_opt( 'street' ) . ', ' . kbm_opt( 'postcode' ) . ' ' . kbm_opt( 'city' ) . '. Powierzchnia 250 m², strefa siłowa i sala fitness. Godziny: ' . kbm_opt( 'hours' ) . '. E-mail: ' . kbm_opt( 'email' ) . ( kbm_opt( 'phone' ) ? '. Telefon: ' . kbm_opt( 'phone' ) : '' ) . '. Recepcji nie ma. Nie mów, że wchodzi się przez aplikację ani kodem QR. Gdy drzwi się nie otwierają albo ktoś nie ma karnetu, instrukcja wejścia (jednorazowy kod, telefon do obsługi) jest na ' . kbm_url( 'instrukcja' ) . '.';
	if ( kbm_phones() ) {
		$tel = array();
		foreach ( kbm_phones() as $ph ) {
			$tel[] = $ph['who'] . ( 'Piotr' === $ph['who'] ? ' (Piotr Brzóstowicz' : ' (Tomasz Kluzek' ) . ', trener) ' . $ph['num'];
		}
		$k[] = 'TELEFON: w razie pytań można śmiało dzwonić do trenerów KB Motion: ' . implode( ', ', $tel ) . '. Odbierają osobiście. Nie przedstawiaj ich jako właścicieli studia, to po prostu trenerzy KB Motion.';
	}
	$k[] = 'MINI GRUPY: treningi w mini grupach 3–4 osobowych prowadzi trener klubowy, 75 zł za trening od osoby (trening personalny 1:1 kosztuje 150–200 zł). Można przyjść ze znajomymi, a kto nie ma grupy, temu klub zbierze grupę, w której poczuje się komfortowo. Zapis: formularz ' . kbm_mini_signup_url() . ' albo telefon do klubu.';
	$k[] = 'TRENER KLUBOWY: trening 1:1 za 150 zł i pakiet 10 treningów za 1500 zł są z trenerem klubowym, a trenera dobiera klub (klient nie wybiera konkretnej osoby). Wybranego trenera dają trening za 200 zł i pakiet 10 treningów z wybranym trenerem za 2000 zł. Pakiet 10 treningów rodzic + dziecko kosztuje 2000 zł.';
	$k[] = 'APLIKACJA KLUBOWA: aplikacja klubowa KB Motion działa w przeglądarce pod adresem ' . kbm_app_url() . ' (konto zakłada się na ' . kbm_app_url( 'rejestracja' ) . '). W aplikacji kupuje się karnety i treningi, zapisuje na zajęcia grupowe i sprawdza karnet. Nie odsyłaj do eFitness.';
	$k[] = 'ZAKUP: karnety, wejściówki, karnet trenerski i treningi personalne (także pakiety i Start 30 dni) kupuje się online w aplikacji klubowej: karnety ' . kbm_app_url( 'app/karnety' ) . ', treningi ' . kbm_app_url( 'app/treningi' ) . ' (płatność kartą lub BLIK-iem). Bufet można zamówić na stronie ' . kbm_url( 'bufet' ) . ' albo kupić na miejscu.';

	if ( function_exists( 'wc_get_products' ) ) {
		foreach ( array( 'karnety' => 'KARNETY', 'treningi-personalne' => 'TRENINGI PERSONALNE', 'bufet' => 'BUFET' ) as $cat => $label ) {
			$rows = array();
			foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 60, 'category' => array( $cat ) ) ) as $p ) {
				$desc = wp_strip_all_tags( $p->get_short_description() );
				if ( $p->is_type( 'variable' ) ) {
					$vs = array();
					foreach ( $p->get_available_variations( 'objects' ) as $v ) {
						$vs[] = implode( ' ', $v->get_variation_attributes() ) . ': ' . wc_format_decimal( $v->get_price(), 2 ) . ' zł ' . $v->get_meta( '_kbm_unit' );
					}
					$rows[] = '- ' . $p->get_name() . ' (' . implode( '; ', $vs ) . ')' . ( $desc ? ' – ' . $desc : '' );
				} else {
					$rows[] = '- ' . $p->get_name() . ': ' . wc_format_decimal( $p->get_price(), 2 ) . ' zł ' . $p->get_meta( '_kbm_unit' ) . ( $desc ? ' – ' . $desc : '' ) . ( $p->managing_stock() ? ' (stan: ' . (int) $p->get_stock_quantity() . ' szt.)' : '' );
				}
			}
			if ( $rows ) {
				$k[] = $label . ":\n" . implode( "\n", $rows );
			}
		}
	}

	$trainers = get_posts( array( 'post_type' => 'kbm_trainer', 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	if ( $trainers ) {
		$rows = array();
		foreach ( $trainers as $t ) {
			$rows[] = '- ' . $t->post_title . ' – ' . get_post_meta( $t->ID, '_kbm_role', true ) . ( get_post_meta( $t->ID, '_kbm_tags', true ) ? ' (' . get_post_meta( $t->ID, '_kbm_tags', true ) . ')' : '' ) . ( $t->post_excerpt ? ': ' . $t->post_excerpt : '' );
		}
		$k[] = "TRENERZY:\n" . implode( "\n", $rows );
	}

	$sched = kbm_get_schedule();
	if ( $sched ) {
		$days = kbm_days();
		$rows = array();
		foreach ( $sched as $s ) {
			$rows[] = '- ' . $days[ $s['day'] ] . ' ' . $s['start'] . '–' . $s['end'] . ' ' . $s['name'] . ( $s['trainer'] ? ' (' . $s['trainer'] . ')' : '' ) . ( kbm_class_from_label( $s ) ? ', start od ' . kbm_class_from_label( $s ) : '' );
		}
		$k[] = "GRAFIK ZAJĘĆ GRUPOWYCH:\n" . implode( "\n", $rows );
	} else {
		$k[] = 'GRAFIK ZAJĘĆ GRUPOWYCH: aktualny grafik z wolnymi miejscami jest w aplikacji klubowej: ' . kbm_schedule_url() . '. Nie podawaj godzin zajęć, odeślij do grafiku.';
	}

	$faq = array();
	foreach ( kbm_faq_data() as $set ) {
		foreach ( $set as $qa ) {
			$faq[] = 'P: ' . $qa[0] . "\nO: " . $qa[1];
		}
	}
	$k[] = "FAQ:\n" . implode( "\n", $faq );

	if ( kbm_opt( 'chat_extra' ) ) {
		$k[] = "DODATKOWE INFORMACJE OD STUDIA:\n" . kbm_opt( 'chat_extra' );
	}
	$k[] = 'LINKI: karnety ' . kbm_url( 'karnety' ) . ' | treningi personalne i rezerwacja trenera ' . kbm_url( 'treningi-personalne' ) . ' | bezpłatna konsultacja stacjonarna ' . kbm_url( 'trening-probny' ) . ' | grafik ' . kbm_url( 'grafik-zajec' ) . ' | trenerzy ' . kbm_url( 'trenerzy' ) . ' | bufet ' . kbm_url( 'bufet' ) . ' | kontakt ' . kbm_url( 'kontakt' );
	return implode( "\n\n", $k );
}

function kbm_chat_system_prompt() {
	return "Jesteś asystentem na stronie KB Motion, kameralnego studia treningu personalnego we Wrocławiu. Rozmawiasz z osobami, które rozważają karnet lub trening personalny.\n\n"
		. "Zasady:\n"
		. "- Odpowiadaj po polsku (albo w języku rozmówcy), ciepło i konkretnie, w 2–5 krótkich zdaniach. Bez markdownu, nagłówków i tabel.\n"
		. "- Opieraj się wyłącznie na wiedzy poniżej. Jeśli czegoś nie wiesz (np. parking, prysznice, konkretne terminy trenera), powiedz to wprost i zaproponuj telefon do Piotrka lub Tomasza (numery w wiedzy poniżej), formularz kontaktowy albo e-mail.\n"
		. "- Gdy ktoś woli porozmawiać, sprawa jest pilna albo nietypowa, podaj oba numery telefonu i zachęć, żeby śmiało dzwonić.\n"
		. "- Pomóż wybrać najlepszą opcję i zaproponuj następny krok: zakup karnetu, bezpłatną konsultację stacjonarną, konsultację z treningiem w studiu (99 zł) albo rezerwację trenera. Konsultacja stacjonarna (rozmowa z trenerem w studiu, bez treningu) jest bezpłatna, a konsultacja z pierwszym treningiem kosztuje 99 zł. Konsultacji online nie prowadzimy. Pierwsze, jednorazowe wejście na siłownię albo na zajęcia grupowe jest darmowe: odbiera się je online w aplikacji klubowej KB Motion pod adresem " . kbm_free_entry_url() . " (podaj ten link); trzeba tam założyć konto i wybrać darmowe wejście na siłownię albo na zajęcia grupowe. Podawaj ceny dokładnie tak, jak w cenniku.\n"
		. "- Nie udzielaj porad medycznych. Przy kontuzjach i chorobach zaproponuj konsultację z trenerem i ankietę PAR-Q.\n"
		. "- Nie zbieraj danych osobowych w czacie. Do zapisu odsyłaj do formularza.\n\n"
		. "WIEDZA O STUDIU:\n" . kbm_knowledge();
}

/** Suggested buttons based on the question and answer. */
function kbm_chat_actions( $text ) {
	$t   = mb_strtolower( $text );
	$map = array(
		array( '/karnet|cen|koszt|ile|płat|wejści|siłowni/u', 'Zobacz karnety', kbm_url( 'karnety' ) ),
		array( '/trener|trening personal|pakiet|indywidual|kontuzj|redukc|schud/u', 'Umów trening', kbm_url( 'treningi-personalne' ) . '#rezerwacja' ),
		array( '/próbn|konsultac|pierwsz|zacz/u', 'Bezpłatna konsultacja stacjonarna', kbm_url( 'trening-probny' ) ),
		array( '/darmow|za darmo|gratis|pierwsze wejście|na próbę|próbn/u', 'Odbierz darmowe wejście', kbm_free_entry_url() ),
		array( '/grafik|zajęci|grupow|hyrox/u', 'Grafik zajęć', kbm_url( 'grafik-zajec' ) ),
		array( '/bufet|kaw|wod|odżyw|białk|kreatyn|ręcznik/u', 'Bufet', kbm_url( 'bufet' ) ),
		array( '/adres|dojazd|gdzie|kontakt|telefon|mail|parking/u', 'Kontakt i dojazd', kbm_url( 'kontakt' ) ),
	);
	$out = array();
	foreach ( $map as $m ) {
		if ( preg_match( $m[0], $t ) ) {
			$out[] = array( 'label' => $m[1], 'url' => $m[2] );
		}
	}
	if ( ! $out ) {
		$out = array( array( 'label' => 'Zobacz karnety', 'url' => kbm_url( 'karnety' ) ), array( 'label' => 'Umów trening', 'url' => kbm_url( 'treningi-personalne' ) . '#rezerwacja' ) );
	}
	return array_slice( $out, 0, 3 );
}

/** Offline answer: best FAQ match by keyword overlap. */
function kbm_chat_offline( $question ) {
	$q     = mb_strtolower( $question );
	$words = array_filter( preg_split( '/[^\p{L}\p{N}]+/u', $q ), function ( $w ) {
		return mb_strlen( $w ) > 3;
	} );
	$best  = null;
	$score = 0;
	foreach ( kbm_faq_data() as $set ) {
		foreach ( $set as $qa ) {
			$hay = mb_strtolower( $qa[0] . ' ' . $qa[1] );
			$s   = 0;
			foreach ( $words as $w ) {
				$stem = mb_substr( $w, 0, max( 4, mb_strlen( $w ) - 2 ) );
				if ( false !== mb_strpos( $hay, $stem ) ) {
					$s += ( false !== mb_strpos( mb_strtolower( $qa[0] ), $stem ) ) ? 2 : 1;
				}
			}
			if ( $s > $score ) {
				$score = $s;
				$best  = $qa[1];
			}
		}
	}
	if ( $best && $score >= 2 ) {
		return $best;
	}
	return 'Chętnie pomogę! Mogę opowiedzieć o karnetach i cenach, treningach personalnych, trenerach, grafiku zajęć i bufecie. Jeśli wolisz porozmawiać z człowiekiem, napisz do nas na ' . kbm_opt( 'email' ) . ' albo zostaw wiadomość w formularzu kontaktowym.';
}

/** Technical log of the last API calls for diagnostics (no message content, no visitor data). */
function kbm_chat_log( $mode, $code, $info = '', $usage = array(), $model = '' ) {
	$log   = (array) get_option( 'kbm_chat_log', array() );
	$log[] = array(
		't'     => gmdate( 'c' ),
		'mode'  => $mode,
		'code'  => (int) $code,
		'info'  => substr( (string) $info, 0, 60 ),
		'model' => $model,
		'in'    => (int) ( $usage['input_tokens'] ?? 0 ),
		'cache' => (int) ( $usage['cache_read_input_tokens'] ?? 0 ),
		'out'   => (int) ( $usage['output_tokens'] ?? 0 ),
	);
	update_option( 'kbm_chat_log', array_slice( $log, -10 ), false );
}

/** Small live request used to check a freshly saved key. Returns array( ok, message ). */
function kbm_chat_test_key() {
	if ( ! kbm_opt( 'anthropic_key' ) ) {
		return array( false, 'Brak klucza.' );
	}
	list( $text, $mode ) = kbm_chat_reply( array( array( 'role' => 'user', 'content' => 'Podaj adres studia w jednym zdaniu.' ) ) );
	$log  = (array) get_option( 'kbm_chat_log', array() );
	$last = $log ? end( $log ) : array();
	if ( 'ai' === $mode ) {
		return array( true, 'Klucz działa. Testowa odpowiedź: ' . mb_substr( $text, 0, 200 ) );
	}
	$why = array( 401 => 'klucz jest nieprawidłowy', 403 => 'klucz nie ma uprawnień', 404 => 'model niedostępny dla tego konta', 429 => 'limit zapytań lub brak środków', 400 => 'błąd zapytania (sprawdź saldo kredytów w Console)' );
	$c   = (int) ( $last['code'] ?? 0 );
	return array( false, 'Klucz nie działa: ' . ( $why[ $c ] ?? 'błąd połączenia' ) . ' (kod ' . $c . ( ! empty( $last['info'] ) ? ', ' . $last['info'] : '' ) . ').' );
}

/* After the settings are saved with a new key (or model), test it once and keep the result for the settings page. */
add_action( 'update_option_kbm_settings', function ( $old, $new ) {
	$old = (array) $old;
	$new = (array) $new;
	if ( ( $new['anthropic_key'] ?? '' ) && ( ( $old['anthropic_key'] ?? '' ) !== $new['anthropic_key'] || ( $old['anthropic_model'] ?? '' ) !== ( $new['anthropic_model'] ?? '' ) ) ) {
		update_option( 'kbm_chat_keytest', array_merge( array( 'time' => gmdate( 'c' ) ), array_combine( array( 'ok', 'msg' ), kbm_chat_test_key() ) ), false );
	}
}, 10, 2 );

function kbm_chat_reply( array $messages ) {
	$key = kbm_opt( 'anthropic_key' );
	if ( ! $key ) {
		$last = end( $messages );
		return array( kbm_chat_offline( $last['content'] ), 'offline' );
	}
	$body = array(
		'model'         => kbm_opt( 'anthropic_model' ) ?: 'claude-opus-5-5',
		'max_tokens'    => 1024,
		// Prompt caching: the long knowledge block is identical for every visitor until prices/stock change.
		'system'        => array( array( 'type' => 'text', 'text' => kbm_chat_system_prompt(), 'cache_control' => array( 'type' => 'ephemeral' ) ) ),
		'messages'      => $messages,
		'output_config' => array( 'effort' => 'low' ),
		'fallbacks'     => 'default',
	);
	$resp = wp_remote_post( 'https://api.anthropic.com/v1/messages', array(
		'timeout' => 45,
		'headers' => array(
			'content-type'      => 'application/json',
			'x-api-key'         => $key,
			'anthropic-version' => '2026-10-21',
			'anthropic-beta'    => 'server-side-fallback-2026-07-01',
		),
		'body'    => wp_json_encode( $body ),
	) );
	if ( is_wp_error( $resp ) ) {
		kbm_chat_log( 'error', 0, $resp->get_error_code() );
		$last = end( $messages );
		return array( kbm_chat_offline( $last['content'] ), 'error' );
	}
	$code = wp_remote_retrieve_response_code( $resp );
	$json = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( 200 !== $code || ! is_array( $json ) ) {
		error_log( 'KB Motion chat API error ' . $code . ': ' . wp_remote_retrieve_body( $resp ) );
		kbm_chat_log( 'error', $code, is_array( $json ) ? ( $json['error']['type'] ?? '' ) : 'bad_json' );
		$last = end( $messages );
		return array( kbm_chat_offline( $last['content'] ), 'error' );
	}
	kbm_chat_log( 'ai', 200, (string) ( $json['stop_reason'] ?? '' ), $json['usage'] ?? array(), (string) ( $json['model'] ?? '' ) );
	if ( 'refusal' === ( $json['stop_reason'] ?? '' ) ) {
		return array( 'Na to pytanie nie odpowiem w czacie. Napisz do nas na ' . kbm_opt( 'email' ) . ', a zespół KB Motion chętnie pomoże.', 'refusal' );
	}
	$text = '';
	foreach ( (array) ( $json['content'] ?? array() ) as $block ) {
		if ( 'text' === ( $block['type'] ?? '' ) ) {
			$text .= $block['text'];
		}
	}
	$text = trim( $text );
	if ( '' === $text ) {
		$last = end( $messages );
		return array( kbm_chat_offline( $last['content'] ), 'empty' );
	}
	return array( $text, 'ai' );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'kbm/v1', '/chat', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			if ( ! kbm_opt( 'chat_enabled' ) ) {
				return new WP_REST_Response( array( 'error' => 'disabled' ), 403 );
			}
			$ip  = kbm_client_ip();
			$key = 'kbm_chat_' . md5( $ip );
			$cnt = (int) get_transient( $key );
			if ( $cnt >= 40 ) {
				return new WP_REST_Response( array( 'reply' => 'Dziękujemy za rozmowę! Limit wiadomości na teraz został wyczerpany. Napisz do nas na ' . kbm_opt( 'email' ) . '.', 'actions' => array() ), 429 );
			}
			set_transient( $key, $cnt + 1, HOUR_IN_SECONDS );

			// Global cap per day for paid AI answers (all visitors together), so a flood cannot run up the API bill.
			// Above the cap the chat keeps answering from the FAQ (offline mode), which costs nothing.
			$day   = wp_date( 'Y-m-d' );
			$usage = (array) get_option( 'kbm_chat_day', array() );
			if ( ( $usage['d'] ?? '' ) !== $day ) {
				$usage = array( 'd' => $day, 'n' => 0 );
			}
			$cap          = (int) apply_filters( 'kbm_chat_daily_cap', (int) ( kbm_opt( 'chat_daily_cap' ) ?: 300 ) );
			$over_cap     = $usage['n'] >= $cap;
			$usage['n']   = (int) $usage['n'] + 1;
			update_option( 'kbm_chat_day', $usage, false );

			$raw  = (array) $r->get_param( 'messages' );
			$msgs = array();
			foreach ( array_slice( $raw, -10 ) as $m ) {
				$role = ( $m['role'] ?? '' ) === 'assistant' ? 'assistant' : 'user';
				$c    = trim( mb_substr( sanitize_textarea_field( (string) ( $m['content'] ?? '' ) ), 0, 1000 ) );
				if ( '' === $c ) {
					continue;
				}
				// Merge consecutive same-role turns.
				if ( $msgs && end( $msgs )['role'] === $role ) {
					$msgs[ count( $msgs ) - 1 ]['content'] .= "\n" . $c;
				} else {
					$msgs[] = array( 'role' => $role, 'content' => $c );
				}
			}
			while ( $msgs && 'user' !== $msgs[0]['role'] ) {
				array_shift( $msgs );
			}
			if ( ! $msgs || 'user' !== end( $msgs )['role'] ) {
				return new WP_REST_Response( array( 'error' => 'empty' ), 400 );
			}
			$last = end( $msgs );
			if ( $over_cap ) {
				$reply = kbm_chat_offline( $last['content'] );
				$mode  = 'offline';
			} else {
				list( $reply, $mode ) = kbm_chat_reply( $msgs );
			}
			return new WP_REST_Response( array(
				'reply'   => $reply,
				'mode'    => $mode,
				'actions' => kbm_chat_actions( $last['content'] . ' ' . $reply ),
			), 200 );
		},
	) );
} );

/* Without the chat widget, "Zapytaj asystenta" links (#czat) would do nothing – send them to the contact page instead. */
add_filter( 'the_content', function ( $html ) {
	if ( kbm_opt( 'chat_enabled' ) || false === strpos( $html, 'href="#czat"' ) ) {
		return $html;
	}
	return str_replace( 'href="#czat"', 'href="' . esc_url( kbm_url( 'kontakt' ) ) . '"', $html );
}, 20 );
