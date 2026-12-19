<?php
defined( 'ABSPATH' ) || exit;

/** Default settings – real business data of KB Motion. */
function kbm_defaults() {
	return array(
		'company'          => 'KB MOTION SPÓŁKA Z OGRANICZONĄ ODPOWIEDZIALNOŚCIĄ',
		'nip'              => '8993060269',
		'company_address'  => 'ul. Nyska 61A, 50-505 Wrocław',
		'street'           => 'ul. Nyska 61A',
		'postcode'         => '50-505',
		'city'             => 'Wrocław',
		'lat'              => '51.08582',
		'lng'              => '17.0515386',
		'email'            => 'kontakt@kbmotion.pl',
		'phone'            => '',
		'phone_piotr'      => '+48 606 398 142',
		'phone_tomasz'     => '+48 517 322 649',
		'hours'            => 'Pon–Nd 06:00–23:00',
		'opens'            => '06:00',
		'closes'           => '23:00',
		'form_to'          => 'kontakt@kbmotion.pl',
		'staff_email'      => 'kontakt@kbmotion.pl',
		'efitness_url'     => 'https://kbmotion-wroclaw.cms.efitness.com.pl',
		'app_url'          => 'https://kbmotionapp.pl',
		'instagram'        => 'https://www.instagram.com/kbmotionwroclaw/',
		'facebook'         => '',
		'gbp_url'          => '',
		'ga4_id'           => '',
		'pixel_id'         => '',
		'turnstile_site'   => '',
		'turnstile_secret' => '',
		'chat_enabled'     => 1,
		'anthropic_key'    => '',
		'anthropic_model'  => 'claude-opus-5-5',
		'chat_extra'       => '',
		'invoices_enabled'    => 0,
		'fakturownia_domain'  => '',
		'fakturownia_token'   => '',
		'invoice_vat_default' => '23',
		'invoice_vat_map'     => '',
	);
}

function kbm_opt( $key ) {
	$opts = wp_parse_args( (array) get_option( 'kbm_settings', array() ), kbm_defaults() );
	return $opts[ $key ] ?? '';
}

/** URL of a page by slug (falls back to home + slug). */
function kbm_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Owners' phone numbers shown across the site: list of array( who, number, tel: link ). */
function kbm_phones() {
	$out = array();
	foreach ( array( 'phone_piotr' => 'Piotr', 'phone_tomasz' => 'Tomasz' ) as $key => $who ) {
		$num = trim( (string) kbm_opt( $key ) );
		if ( '' !== $num ) {
			$out[] = array( 'who' => $who, 'num' => $num, 'tel' => 'tel:' . preg_replace( '/[^0-9+]/', '', $num ) );
		}
	}
	return $out;
}

/** Club app kbmotionapp.pl: every purchase on the site goes there (Tomasz 19.12.2026), nothing links to eFitness any more. */
function kbm_app_url( $path = '' ) {
	$base = untrailingslashit( (string) ( kbm_opt( 'app_url' ) ?: 'https://kbmotionapp.pl' ) );
	return $base . '/' . ltrim( (string) $path, '/' );
}

/** Where a visitor claims the one-time free entry (gym or group class): passes in the club app. */
function kbm_free_entry_url() {
	return kbm_app_url( 'app/karnety' );
}

/** Group class schedule with booking, in the club app. */
function kbm_schedule_url() {
	return kbm_app_url( 'app/grafik' );
}

/** Products sold in the club app, not in WooCommerce: memberships, single entry, trainer pass and all personal training. Only the snack bar (bufet) stays in Woo. */
function kbm_is_app_product( $pid ) {
	$pid = (int) $pid;
	if ( $pid && 'product_variation' === get_post_type( $pid ) ) {
		$pid = (int) wp_get_post_parent_id( $pid );
	}
	return $pid && has_term( array( 'karnety', 'dla-trenerow', 'treningi-personalne' ), 'product_cat', $pid );
}

/** App page for a product: personal training (packages, Start 30 dni, consultation) → /app/treningi, everything else → /app/karnety. */
function kbm_product_buy_url( $pid = 0 ) {
	$pid = (int) $pid;
	if ( $pid && 'product_variation' === get_post_type( $pid ) ) {
		$pid = (int) wp_get_post_parent_id( $pid );
	}
	return kbm_app_url( $pid && has_term( 'treningi-personalne', 'product_cat', $pid ) ? 'app/treningi' : 'app/karnety' );
}

/**
 * Hidden direct purchase of the single entry on the site (Tomasz 14.12.2026).
 * Legacy (unused since 19.12.2026, all purchases go to kbmotionapp.pl). Only a visitor who opened
 * /produkt/wejscie-jednorazowe/?dostep=<key> can buy it through the normal Woo checkout.
 * The key is generated on the server and kept out of the public repository.
 */
function kbm_single_entry_key() {
	$k = (string) get_option( 'kbm_single_entry_key', '' );
	if ( '' === $k ) {
		$k = strtolower( wp_generate_password( 12, false, false ) );
		update_option( 'kbm_single_entry_key', $k, false );
	}
	$f = WP_CONTENT_DIR . '/kbm-single-entry-key.php';
	if ( ! file_exists( $f ) ) {
		@file_put_contents( $f, "<?php exit; ?>\n" . $k . "\n" ); // readable over the hosting file API only.
	}
	return $k;
}
function kbm_single_entry_link() {
	return add_query_arg( 'dostep', kbm_single_entry_key(), home_url( '/produkt/wejscie-jednorazowe/' ) );
}
function kbm_single_entry_bypass() {
	static $on = null;
	if ( null !== $on ) {
		return $on;
	}
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $on = false;
	}
	$k = kbm_single_entry_key();
	if ( isset( $_GET['dostep'] ) && hash_equals( $k, sanitize_text_field( wp_unslash( $_GET['dostep'] ) ) ) ) {
		if ( ! headers_sent() ) {
			setcookie( 'kbm_wj', $k, time() + 2 * DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
		$_COOKIE['kbm_wj'] = $k;
	}
	$on = isset( $_COOKIE['kbm_wj'] ) && hash_equals( $k, (string) $_COOKIE['kbm_wj'] );
	if ( $on && ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	return $on;
}
add_action( 'send_headers', function () {
	if ( kbm_single_entry_bypass() ) {
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
} );

/** eFitness member app (choose the club KB Motion from the list after installing). */
function kbm_app_links() {
	return array(
		'ios'     => 'https://apps.apple.com/pl/app/efitnessapp/id1054978020',
		'android' => 'https://play.google.com/store/apps/details?id=pl.efitness.mobile&hl=pl',
	);
}

function kbm_phone_link() {
	$p = kbm_opt( 'phone' );
	return $p ? 'tel:' . preg_replace( '/[^0-9+]/', '', $p ) : '';
}

add_action( 'admin_menu', function () {
	add_menu_page( 'KB Motion', 'KB Motion', 'manage_options', 'kbm', 'kbm_settings_page', 'dashicons-heart', 3 );
	add_submenu_page( 'kbm', 'Ustawienia', 'Ustawienia', 'manage_options', 'kbm', 'kbm_settings_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'kbm', 'kbm_settings', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$out = array();
			foreach ( kbm_defaults() as $k => $v ) {
				if ( 'chat_enabled' === $k || 'invoices_enabled' === $k ) {
					$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
				} elseif ( 'chat_extra' === $k ) {
					$out[ $k ] = sanitize_textarea_field( $in[ $k ] ?? '' );
				} elseif ( in_array( $k, array( 'efitness_url', 'app_url', 'instagram', 'facebook', 'gbp_url' ), true ) ) {
					$out[ $k ] = esc_url_raw( $in[ $k ] ?? '' );
				} elseif ( in_array( $k, array( 'form_to', 'staff_email', 'email' ), true ) ) {
					$out[ $k ] = sanitize_email( $in[ $k ] ?? '' );
				} elseif ( in_array( $k, array( 'anthropic_key', 'turnstile_secret', 'fakturownia_token' ), true ) ) {
					// Keep the stored secret when the field is left empty.
					$val       = trim( (string) ( $in[ $k ] ?? '' ) );
					$out[ $k ] = '' === $val ? kbm_opt( $k ) : sanitize_text_field( $val );
				} else {
					$out[ $k ] = sanitize_text_field( $in[ $k ] ?? '' );
				}
			}
			return $out;
		},
	) );
} );

function kbm_settings_page() {
	$fields = array(
		'Dane firmy'        => array(
			'company' => 'Nazwa firmy', 'nip' => 'NIP', 'company_address' => 'Adres siedziby',
			'street' => 'Ulica studia', 'postcode' => 'Kod pocztowy', 'city' => 'Miasto',
			'lat' => 'Szerokość geogr.', 'lng' => 'Długość geogr.',
			'email' => 'E-mail kontaktowy', 'phone' => 'Telefon studia (opcjonalnie, np. +48 500 000 000)',
			'phone_piotr' => 'Telefon – Piotr', 'phone_tomasz' => 'Telefon – Tomasz',
			'hours' => 'Godziny otwarcia (tekst)', 'opens' => 'Otwarcie (HH:MM)', 'closes' => 'Zamknięcie (HH:MM)',
			'instagram' => 'Instagram URL', 'facebook' => 'Facebook URL', 'gbp_url' => 'Wizytówka Google (link do profilu)',
		),
		'Formularze i sklep' => array(
			'form_to' => 'Formularze wysyłane na', 'staff_email' => 'Aktywacja karnetów (e-mail obsługi)',
			'app_url' => 'Aplikacja klubowa – zakupy (kbmotionapp.pl)', 'efitness_url' => 'Adres eFitness (nieużywany na stronie)', 'turnstile_site' => 'Cloudflare Turnstile – site key (opcjonalnie)',
			'turnstile_secret' => 'Cloudflare Turnstile – secret (opcjonalnie)',
		),
		'Faktury (Fakturownia)' => array(
			'invoices_enabled' => 'Wystawiaj i wysyłaj faktury automatycznie po opłaceniu zamówienia',
			'fakturownia_domain' => 'Adres konta Fakturowni (np. kbmotion.fakturownia.pl)',
			'fakturownia_token' => 'Token API Fakturowni (Ustawienia → Ustawienia konta → Integracja)',
			'invoice_vat_default' => 'Domyślna stawka VAT (np. 23, 8, 5, zw)',
			'invoice_vat_map' => 'Stawki VAT wg kategorii (np. bufet=5, karnety=23) – do potwierdzenia z księgową',
		),
		'Analityka'         => array( 'ga4_id' => 'Google Analytics 4 – ID (G-XXXX)', 'pixel_id' => 'Meta Pixel – ID' ),
		'AI asystent'       => array(
			'chat_enabled' => 'Włącz czat', 'anthropic_key' => 'Klucz API Anthropic',
			'anthropic_model' => 'Model', 'chat_extra' => 'Dodatkowa wiedza dla asystenta (promocje, zasady)',
		),
	);
	?>
	<div class="wrap">
		<h1>KB Motion – ustawienia</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'kbm' ); ?>
			<?php foreach ( $fields as $section => $items ) : ?>
				<h2><?php echo esc_html( $section ); ?></h2>
				<table class="form-table" role="presentation">
				<?php foreach ( $items as $key => $label ) :
					$val  = kbm_opt( $key );
					$name = 'kbm_settings[' . $key . ']'; ?>
					<tr><th scope="row"><label for="kbm-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th><td>
					<?php if ( 'chat_enabled' === $key || 'invoices_enabled' === $key ) : ?>
						<input type="checkbox" id="kbm-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $val, 1 ); ?>>
					<?php elseif ( 'chat_extra' === $key ) : ?>
						<textarea id="kbm-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="5" class="large-text"><?php echo esc_textarea( $val ); ?></textarea>
					<?php elseif ( in_array( $key, array( 'anthropic_key', 'turnstile_secret', 'fakturownia_token' ), true ) ) : ?>
						<input type="password" id="kbm-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="" class="regular-text" autocomplete="new-password" placeholder="<?php echo $val ? esc_attr( '•••••••• zapisany' ) : ''; ?>">
						<p class="description">Pozostaw puste, aby zachować zapisaną wartość.</p>
						<?php if ( 'anthropic_key' === $key && ( $kt = get_option( 'kbm_chat_keytest' ) ) ) : ?>
							<p class="description" style="color:<?php echo ! empty( $kt['ok'] ) ? '#0a7d2c' : '#b32d2e'; ?>"><?php echo esc_html( ( ! empty( $kt['ok'] ) ? '✓ ' : '✗ ' ) . $kt['msg'] ); ?></p>
						<?php endif; ?>
						<?php if ( 'fakturownia_token' === $key && ( $it = get_option( 'kbm_invoice_keytest' ) ) ) : ?>
							<p class="description" style="color:<?php echo ! empty( $it['ok'] ) ? '#0a7d2c' : '#b32d2e'; ?>"><?php echo esc_html( ( ! empty( $it['ok'] ) ? '✓ ' : '✗ ' ) . $it['msg'] ); ?></p>
						<?php endif; ?>
					<?php else : ?>
						<input type="text" id="kbm-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $val ); ?>" class="regular-text">
					<?php endif; ?>
					</td></tr>
				<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
