<?php
defined( 'ABSPATH' ) || exit;

/**
 * Forms: contact, trial (free consultation / trial training), trainer booking.
 * Anti-spam: honeypot + signed time-trap + IP rate limit + optional Cloudflare Turnstile.
 * GDPR: required consent checkbox with link to the privacy policy, optional marketing consent.
 */

function kbm_form_types() {
	return array(
		'contact' => array( 'title' => 'Wiadomość z formularza kontaktowego', 'button' => 'Wyślij wiadomość' ),
		'trial'   => array( 'title' => 'Zapis na bezpłatną konsultację stacjonarną', 'button' => 'Zapisz mnie na konsultację stacjonarną' ),
		'trainer' => array( 'title' => 'Rezerwacja trenera personalnego', 'button' => 'Zarezerwuj trening' ),
		'mini'    => array( 'title' => 'Zapis do mini grupy', 'button' => 'Zapisz mnie do mini grupy' ),
	);
}

function kbm_trainer_price( $name ) {
	$t = get_page_by_title( $name, OBJECT, 'kbm_trainer' );
	return $t ? (int) get_post_meta( $t->ID, '_kbm_price', true ) : 0;
}

function kbm_trainer_names() {
	return wp_list_pluck( get_posts( array( 'post_type' => 'kbm_trainer', 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC' ) ), 'post_title' );
}

function kbm_form_token() {
	$ts = time();
	return $ts . '.' . substr( hash_hmac( 'sha256', (string) $ts, wp_salt( 'nonce' ) ), 0, 16 );
}

add_shortcode( 'kbm_form', function ( $atts ) {
	$atts  = shortcode_atts( array( 'type' => 'contact' ), $atts );
	$type  = array_key_exists( $atts['type'], kbm_form_types() ) ? $atts['type'] : 'contact';
	$def   = kbm_form_types()[ $type ];
	$uid   = 'kbmf-' . $type . '-' . wp_rand( 100, 999 );
	$pre_t = isset( $_GET['trener'] ) ? sanitize_text_field( wp_unslash( $_GET['trener'] ) ) : '';
	$sent  = isset( $_GET['kbm_sent'] ) && $_GET['kbm_sent'] === $type;
	$f     = function ( $name, $label, $input ) use ( $uid ) {
		return '<div class="kbm-field kbm-field--' . esc_attr( $name ) . '"><label for="' . esc_attr( $uid . '-' . $name ) . '">' . $label . '</label>' . $input . '</div>';
	};
	$id    = function ( $n ) use ( $uid ) {
		return esc_attr( $uid . '-' . $n );
	};

	ob_start();
	?>
	<?php
	// WebMCP declarative API: agents can fill this form for the visitor, who reviews and submits it.
	$wm = array(
		'contact' => array( 'send_contact_message', 'Fill in the KB Motion contact form (question to the gym or a chosen trainer). The visitor reviews it, accepts the privacy consent and submits it.' ),
		'trainer' => array( 'request_personal_training', 'Fill in the KB Motion personal training booking request: contact details, preferred trainer, package and time of day. The visitor reviews it, accepts the privacy consent and submits it; the club calls back to confirm.' ),
		'mini'    => array( 'join_mini_group', 'Fill in the KB Motion mini group sign-up (3–4 people, 75 zł per person per training): contact details, own group or club-matched group, goal, level, days and time. The visitor reviews it, accepts the privacy consent and submits it; the club calls back.' ),
		'trial'   => array( 'book_free_consultation', 'Fill in the request for a free in-studio consultation with a KB Motion trainer: contact details, goal and preferred time. The visitor reviews it, accepts the privacy consent and submits it.' ),
	);
	$wm = $wm[ $type ] ?? array( 'kbm_form_' . $type, 'KB Motion form.' );
	?>
	<form class="kbm-form" id="<?php echo esc_attr( $uid ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-kbm-form toolname="<?php echo esc_attr( $wm[0] ); ?>" tooldescription="<?php echo esc_attr( $wm[1] ); ?>">
		<input type="hidden" name="action" value="kbm_form">
		<input type="hidden" name="kbm_type" value="<?php echo esc_attr( $type ); ?>">
		<input type="hidden" name="kbm_token" value="<?php echo esc_attr( kbm_form_token() ); ?>">
		<input type="hidden" name="kbm_page" value="<?php echo esc_url( get_permalink() ); ?>">
		<div class="kbm-hp" aria-hidden="true"><label>Strona www <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
		<div class="kbm-form__grid">
			<?php
			echo $f( 'name', 'Imię i nazwisko <span aria-hidden="true">*</span>', '<input id="' . $id( 'name' ) . '" name="name" toolparamdescription="Full name of the visitor" type="text" autocomplete="name" required maxlength="120">' );
			echo $f( 'email', 'E-mail <span aria-hidden="true">*</span>', '<input id="' . $id( 'email' ) . '" name="email" toolparamdescription="Visitor e-mail address for the reply" type="email" autocomplete="email" required maxlength="160">' );
			echo $f( 'phone', 'Telefon' . ( 'contact' === $type ? '' : ' <span aria-hidden="true">*</span>' ), '<input id="' . $id( 'phone' ) . '" name="phone" toolparamdescription="Visitor phone number, e.g. +48 600 000 000" type="tel" autocomplete="tel" inputmode="tel" maxlength="30"' . ( 'contact' === $type ? '' : ' required' ) . '>' );

			if ( 'contact' === $type || 'trainer' === $type ) {
				$opts = '<option value="">' . ( 'trainer' === $type ? 'Dobierzcie trenera za mnie' : 'Dowolny / nie wiem' ) . '</option>';
				foreach ( kbm_trainer_names() as $n ) {
					$pr    = 'trainer' === $type ? kbm_trainer_price( $n ) : 0;
					$opts .= '<option value="' . esc_attr( $n ) . '"' . selected( $pre_t, $n, false ) . '>' . esc_html( $n . ( $pr ? ' – ' . $pr . ' zł / trening' . ( $pr < 200 ? ' (trener klubowy, dobiera klub)' : '' ) : '' ) ) . '</option>';
				}
				echo $f( 'trainer', 'contact' === $type ? 'Z którym trenerem chcesz się skontaktować?' : 'Preferowany trener', '<select id="' . $id( 'trainer' ) . '" name="trainer" toolparamdescription="Preferred trainer (empty = let the club choose)">' . $opts . '</select>' );
			}
			if ( 'trainer' === $type ) {
				echo $f( 'package', 'Co Cię interesuje?', '<select id="' . $id( 'package' ) . '" name="package" toolparamdescription="What the visitor is interested in (option text)"><option>Konsultacja + pierwszy trening w studiu (99 zł)</option><option>Trening personalny (cena zależna od trenera)</option><option>Trening personalny dla dwóch osób (250 zł)</option><option>Trening rodzic + dziecko 7–15 lat (200 zł)</option><option>Pakiet 10 treningów z trenerem klubowym (1500 zł)</option><option>Pakiet 10 treningów dla dwóch osób (2500 zł)</option><option>Jeszcze nie wiem, doradźcie</option></select>' );
				echo $f( 'when', 'Kiedy możesz trenować?', '<select id="' . $id( 'when' ) . '" name="when" toolparamdescription="Preferred time of day for training"><option>Rano (6–10)</option><option>W ciągu dnia (10–16)</option><option>Po pracy (16–20)</option><option>Wieczorem (20–23)</option><option>Elastycznie</option></select>' );
			}
			if ( 'trial' === $type ) {
				echo $f( 'goal', 'Twój główny cel', '<select id="' . $id( 'goal' ) . '" name="goal" toolparamdescription="Main training goal"><option>Redukcja tkanki tłuszczowej</option><option>Budowa siły i sylwetki</option><option>Zdrowy kręgosłup i mobilność</option><option>Powrót do formy po przerwie</option><option>Przygotowanie motoryczne</option><option>Inny</option></select>' );
				echo $f( 'when', 'Preferowana pora', '<select id="' . $id( 'when' ) . '" name="when" toolparamdescription="Preferred time of day for training"><option>Rano (6–10)</option><option>W ciągu dnia (10–16)</option><option>Po pracy (16–20)</option><option>Wieczorem (20–23)</option><option>Elastycznie</option></select>' );
			}
			if ( 'mini' === $type ) {
				$sel = function ( $n, $opts, $desc ) use ( $id ) {
					$o = '';
					foreach ( $opts as $x ) {
						$o .= '<option>' . esc_html( $x ) . '</option>';
					}
					return '<select id="' . $id( $n ) . '" name="' . esc_attr( $n ) . '" toolparamdescription="' . esc_attr( $desc ) . '">' . $o . '</select>';
				};
				echo $f( 'group', 'Z kim chcesz trenować?', $sel( 'group', array( 'Mam swoją ekipę (2–4 osoby)', 'Mam jedną osobę, dobierzcie resztę', 'Jestem sam(a), dobierzcie mi grupę' ), 'Own group or a group matched by the club' ) );
				echo $f( 'people', 'Ile osób zapisujesz razem z sobą?', $sel( 'people', array( '1 (tylko ja)', '2', '3', '4' ), 'Number of people signed up including the visitor' ) );
				echo $f( 'goal', 'Wasz główny cel', $sel( 'goal', array( 'Ogólna sprawność i kondycja', 'Redukcja tkanki tłuszczowej', 'Siła i sylwetka', 'Zdrowy kręgosłup i mobilność', 'Powrót do formy po przerwie', 'Inny' ), 'Main training goal' ) );
				echo $f( 'level', 'Doświadczenie z treningiem', $sel( 'level', array( 'Dopiero zaczynam', 'Trenowałem(-am) kiedyś', 'Trenuję regularnie' ), 'Training experience' ) );
				echo $f( 'freq', 'Jak często chcesz trenować?', $sel( 'freq', array( '1 raz w tygodniu', '2 razy w tygodniu', '3 razy w tygodniu', 'Jeszcze nie wiem' ), 'Trainings per week' ) );
				echo $f( 'when', 'Preferowana pora', $sel( 'when', array( 'Rano (6–10)', 'W ciągu dnia (10–16)', 'Po pracy (16–20)', 'Wieczorem (20–23)', 'Elastycznie' ), 'Preferred time of day' ) );
				$days = '';
				foreach ( array( 'Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob', 'Nd' ) as $dn ) {
					$days .= '<label class="kbm-day"><input type="checkbox" name="days[]" value="' . esc_attr( $dn ) . '"><span>' . esc_html( $dn ) . '</span></label>';
				}
				echo '<fieldset class="kbm-field kbm-field--days"><legend>Pasujące dni</legend><div class="kbm-days">' . $days . '</div></fieldset>';
			}
			$msg_label = 'contact' === $type ? 'Wiadomość <span aria-hidden="true">*</span>' : ( 'mini' === $type ? 'Imiona osób z ekipy, kontuzje, pytania (opcjonalnie)' : 'Dodatkowe informacje (kontuzje, oczekiwania)' );
			$msg_pre   = ( 'contact' === $type && isset( $_GET['temat'] ) && 'mini-grupa' === $_GET['temat'] ) ? "Chcę zapisać się na treningi w mini grupie (3–4 osoby, 75 zł za trening).\nMam już ekipę / szukam grupy (niepotrzebne skreśl).\nPasujące dni i godziny: " : '';
			echo $f( 'message', $msg_label, '<textarea id="' . $id( 'message' ) . '" name="message" toolparamdescription="Message, questions, injuries or expectations" rows="5" maxlength="3000"' . ( 'contact' === $type ? ' required' : '' ) . '>' . esc_textarea( $msg_pre ) . '</textarea>' );
			?>
		</div>
		<div class="kbm-consents">
			<label class="kbm-check"><input type="checkbox" name="consent_rodo" value="1" required> <span>Wyrażam zgodę na przetwarzanie moich danych osobowych przez <?php echo esc_html( kbm_opt( 'company' ) ); ?> w celu obsługi zgłoszenia i kontaktu zwrotnego. Zapoznałem/-am się z <a href="<?php echo esc_url( kbm_url( 'polityka-prywatnosci' ) ); ?>" target="_blank">polityką prywatności</a>. <span aria-hidden="true">*</span></span></label>
			<label class="kbm-check"><input type="checkbox" name="consent_marketing" value="1"> <span>Chcę otrzymywać informacje o promocjach i nowościach KB Motion (e-mail/SMS). Zgodę mogę wycofać w każdej chwili.</span></label>
		</div>
		<?php if ( kbm_opt( 'turnstile_site' ) ) : ?>
			<div class="cf-turnstile" data-sitekey="<?php echo esc_attr( kbm_opt( 'turnstile_site' ) ); ?>" data-theme="dark"></div>
			<?php wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'defer' ) ); ?>
		<?php endif; ?>
		<button class="kbm-btn kbm-btn--gold kbm-form__submit" type="submit"><?php echo esc_html( $def['button'] ); ?></button>
		<p class="kbm-form__status" role="status" aria-live="polite"><?php echo $sent ? 'Dziękujemy! Wiadomość dotarła. Odezwiemy się najszybciej, jak to możliwe.' : ''; ?></p>
	</form>
	<?php
	return ob_get_clean();
} );

/** Validates and sends a submission. Returns array( ok, message ). */
function kbm_handle_form( array $in ) {
	$types = kbm_form_types();
	$type  = isset( $in['kbm_type'] ) && isset( $types[ $in['kbm_type'] ] ) ? $in['kbm_type'] : '';
	if ( ! $type ) {
		return array( false, 'Nieprawidłowy formularz.' );
	}
	// Honeypot.
	if ( ! empty( $in['website'] ) ) {
		return array( true, 'Dziękujemy!' ); // Silently accept bots.
	}
	// Signed time-trap: at least 3 s and at most 24 h after render.
	$tok   = explode( '.', (string) ( $in['kbm_token'] ?? '' ) );
	$valid = 2 === count( $tok ) && hash_equals( substr( hash_hmac( 'sha256', $tok[0], wp_salt( 'nonce' ) ), 0, 16 ), $tok[1] );
	$age   = $valid ? time() - (int) $tok[0] : -1;
	if ( ! $valid || $age < 3 || $age > DAY_IN_SECONDS ) {
		return array( false, 'Formularz wygasł lub został wysłany zbyt szybko. Odśwież stronę i spróbuj ponownie.', 'token' );
	}
	// Rate limit: 5 submissions / 10 min per IP.
	$ip  = kbm_client_ip();
	$key = 'kbm_rl_' . md5( $ip );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= 5 ) {
		return array( false, 'Wysłano zbyt wiele wiadomości. Spróbuj ponownie za kilka minut.' );
	}
	// Turnstile.
	if ( kbm_opt( 'turnstile_secret' ) ) {
		$resp = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
			'timeout' => 10,
			'body'    => array( 'secret' => kbm_opt( 'turnstile_secret' ), 'response' => $in['cf-turnstile-response'] ?? '', 'remoteip' => $ip ),
		) );
		$ok   = ! is_wp_error( $resp ) && ! empty( json_decode( wp_remote_retrieve_body( $resp ), true )['success'] );
		if ( ! $ok ) {
			return array( false, 'Weryfikacja antyspamowa nie powiodła się. Spróbuj ponownie.' );
		}
	}

	$d = array(
		'name'    => sanitize_text_field( $in['name'] ?? '' ),
		'email'   => sanitize_email( $in['email'] ?? '' ),
		'phone'   => sanitize_text_field( $in['phone'] ?? '' ),
		'trainer' => sanitize_text_field( $in['trainer'] ?? '' ),
		'package' => sanitize_text_field( $in['package'] ?? '' ),
		'goal'    => sanitize_text_field( $in['goal'] ?? '' ),
		'when'    => sanitize_text_field( $in['when'] ?? '' ),
		'group'   => sanitize_text_field( $in['group'] ?? '' ),
		'people'  => sanitize_text_field( $in['people'] ?? '' ),
		'level'   => sanitize_text_field( $in['level'] ?? '' ),
		'freq'    => sanitize_text_field( $in['freq'] ?? '' ),
		'days'    => sanitize_text_field( is_array( $in['days'] ?? null ) ? implode( ', ', $in['days'] ) : ( $in['days'] ?? '' ) ),
		'message' => sanitize_textarea_field( $in['message'] ?? '' ),
		'page'    => esc_url_raw( $in['kbm_page'] ?? '' ),
	);
	if ( mb_strlen( $d['name'] ) < 2 || mb_strlen( $d['name'] ) > 80 ) {
		return array( false, 'Podaj imię i nazwisko.' );
	}
	if ( ! is_email( $d['email'] ) ) {
		return array( false, 'Podaj poprawny adres e-mail.' );
	}
	if ( 'contact' !== $type && ! preg_match( '/^[0-9 +()-]{9,}$/', $d['phone'] ) ) {
		return array( false, 'Podaj numer telefonu, abyśmy mogli potwierdzić termin.' );
	}
	if ( 'contact' === $type && mb_strlen( $d['message'] ) < 5 ) {
		return array( false, 'Napisz, w czym możemy pomóc.' );
	}
	if ( empty( $in['consent_rodo'] ) ) {
		return array( false, 'Zaznacz zgodę na przetwarzanie danych, abyśmy mogli odpowiedzieć.' );
	}
	// Link spam filter.
	if ( preg_match_all( '#https?://#i', $d['message'] ) > 2 ) {
		return array( false, 'Wiadomość zawiera zbyt wiele linków.' );
	}

	set_transient( $key, $cnt + 1, 10 * MINUTE_IN_SECONDS );

	$labels = array( 'name' => 'Imię i nazwisko', 'email' => 'E-mail', 'phone' => 'Telefon', 'trainer' => 'Trener', 'package' => 'Oferta', 'group' => 'Grupa', 'people' => 'Liczba osób', 'goal' => 'Cel', 'level' => 'Doświadczenie', 'freq' => 'Ile razy w tygodniu', 'days' => 'Dni', 'when' => 'Pora', 'message' => 'Wiadomość', 'page' => 'Strona' );
	$lines  = array();
	foreach ( $labels as $k => $l ) {
		if ( '' !== $d[ $k ] ) {
			$lines[] = $l . ': ' . $d[ $k ];
		}
	}
	$lines[] = 'Zgoda RODO: tak (' . wp_date( 'Y-m-d H:i' ) . ')';
	$lines[] = 'Zgoda marketingowa: ' . ( empty( $in['consent_marketing'] ) ? 'nie' : 'tak' );
	$body    = implode( "\n", $lines );
	$title   = $types[ $type ]['title'];

	$lead = wp_insert_post( array(
		'post_type'    => 'kbm_lead',
		'post_status'  => 'private',
		'post_title'   => $title . ' – ' . $d['name'],
		'post_content' => $body,
	) );
	if ( $lead ) {
		update_post_meta( $lead, '_kbm_kind', $title );
		update_post_meta( $lead, '_kbm_email', $d['email'] );
	}

	$to      = kbm_opt( 'form_to' ) ?: get_option( 'admin_email' );
	$headers = array( 'Reply-To: ' . $d['name'] . ' <' . $d['email'] . '>' );
	$sent    = wp_mail( $to, '[KB Motion] ' . $title . ' – ' . $d['name'], $body, $headers );

	// Confirmation for the client: fixed text only. Nothing typed into the form is repeated here,
	// so the form cannot be used to send arbitrary content to someone else's address.
	$confirm = "Dzień dobry,\n\ndziękujemy za wiadomość do KB Motion. Odezwiemy się najszybciej, jak to możliwe (zwykle w ciągu jednego dnia roboczego).\n\nJeśli to nie Ty wysłałeś(-aś) to zgłoszenie, zignoruj tę wiadomość.\n\nKB Motion\n" . kbm_opt( 'street' ) . ', ' . kbm_opt( 'city' ) . "\n" . kbm_opt( 'email' ) . ( kbm_opt( 'phone' ) ? ' · ' . kbm_opt( 'phone' ) : '' ) . "\n" . home_url( '/' );
	wp_mail( $d['email'], 'Dziękujemy za kontakt z KB Motion', $confirm, array( 'Reply-To: KB Motion <' . kbm_opt( 'email' ) . '>' ) );

	do_action( 'kbm_form_submitted', $type, $d );

	if ( ! $sent ) {
		return array( true, 'Zgłoszenie zapisaliśmy, ale wysyłka e-maila się opóźnia. Skontaktujemy się z Tobą.' );
	}
	return array( true, 'mini' === $type ? 'Dziękujemy! Zadzwonimy w ciągu jednego dnia roboczego, żeby ustalić skład grupy i termin.' : ( 'trial' === $type || 'trainer' === $type ? 'Dziękujemy! Zadzwonimy lub napiszemy, aby potwierdzić termin.' : 'Dziękujemy! Wiadomość dotarła. Odezwiemy się najszybciej, jak to możliwe.' ) );
}

/* REST endpoint used by JS. */
add_action( 'rest_api_init', function () {
	register_rest_route( 'kbm/v1', '/form', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			$res = kbm_handle_form( $r->get_params() );
			$out = array( 'ok' => $res[0], 'message' => $res[1] );
			if ( ! empty( $res[2] ) ) {
				$out['code'] = $res[2];
			}
			$resp = new WP_REST_Response( $out, $res[0] ? 200 : 422 );
			$resp->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
			return $resp;
		},
	) );
	/* Fresh anti-spam token: pages may be served from the page cache for days, so the token baked into the HTML can expire. */
	register_rest_route( 'kbm/v1', '/form/token', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$resp = new WP_REST_Response( array( 'token' => kbm_form_token() ), 200 );
			$resp->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
			$resp->header( 'X-LiteSpeed-Cache-Control', 'no-cache' );
			return $resp;
		},
	) );
} );

/* No-JS fallback. */
function kbm_admin_post_form() {
	list( $ok, $msg ) = kbm_handle_form( wp_unslash( $_POST ) );
	$back = wp_get_referer() ?: home_url( '/' );
	if ( $ok ) {
		wp_safe_redirect( add_query_arg( 'kbm_sent', sanitize_key( $_POST['kbm_type'] ?? '' ), $back ) );
	} else {
		wp_die( esc_html( $msg ), 'KB Motion', array( 'response' => 422, 'back_link' => true ) );
	}
	exit;
}
add_action( 'admin_post_nopriv_kbm_form', 'kbm_admin_post_form' );
add_action( 'admin_post_kbm_form', 'kbm_admin_post_form' );

/* Use a proper From header. */
add_filter( 'wp_mail_from_name', function ( $n ) {
	return 'WordPress' === $n ? 'KB Motion' : $n;
} );
