<?php
defined( 'ABSPATH' ) || exit;

/**
 * Automatic invoices via Fakturownia (fakturownia.pl API).
 *
 * After an order is paid the plugin issues a document in Fakturownia and asks
 * Fakturownia to e-mail the PDF to the customer:
 * - customer ticked "Chcę fakturę na firmę" (NIP given) → VAT invoice for the company
 *   (buyer_company=true, so Fakturownia's KSeF auto-send mode "all_companies" sends it to KSeF),
 * - otherwise → VAT invoice for a private person (buyer_company=false, not sent to KSeF).
 *
 * Dormant until enabled in KB Motion → Ustawienia → Faktury (domain + API token).
 * Settings: invoices_enabled, fakturownia_domain, fakturownia_token,
 * invoice_vat_default (e.g. 23), invoice_vat_map ("bufet=5, karnety=23" – product category slugs).
 * A product can override the rate with meta _kbm_vat.
 */

function kbm_inv_enabled() {
	return (int) kbm_opt( 'invoices_enabled' ) && kbm_opt( 'fakturownia_domain' ) && kbm_opt( 'fakturownia_token' );
}

/** Base URL like https://kbmotion.fakturownia.pl (accepts "kbmotion", "kbmotion.fakturownia.pl" or a full URL). */
function kbm_inv_base() {
	$d = strtolower( trim( (string) kbm_opt( 'fakturownia_domain' ) ) );
	$d = preg_replace( '#^https?://#', '', $d );
	$d = trim( preg_replace( '#/.*$#', '', $d ) );
	if ( '' === $d ) {
		return '';
	}
	if ( false === strpos( $d, '.' ) ) {
		$d .= '.fakturownia.pl';
	}
	return 'https://' . $d;
}

function kbm_inv_request( $method, $path, $body = null ) {
	$args = array(
		'method'  => $method,
		'timeout' => 25,
		'headers' => array(
			'Accept'        => 'application/json',
			'Content-Type'  => 'application/json',
			'Authorization' => 'Bearer ' . kbm_opt( 'fakturownia_token' ),
		),
	);
	if ( null !== $body ) {
		$args['body'] = wp_json_encode( $body );
	}
	$res = wp_remote_request( kbm_inv_base() . $path, $args );
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( $code < 200 || $code >= 300 ) {
		$msg = is_array( $data ) ? wp_json_encode( $data['message'] ?? $data, JSON_UNESCAPED_UNICODE ) : substr( wp_remote_retrieve_body( $res ), 0, 300 );
		return new WP_Error( 'kbm_inv_http', 'HTTP ' . $code . ': ' . $msg );
	}
	return is_array( $data ) ? $data : array();
}

/** Polish NIP checksum. */
function kbm_nip_valid( $nip ) {
	$nip = preg_replace( '/[^0-9]/', '', (string) $nip );
	if ( 10 !== strlen( $nip ) ) {
		return false;
	}
	$w   = array( 6, 5, 7, 2, 3, 4, 5, 6, 7 );
	$sum = 0;
	for ( $i = 0; $i < 9; $i++ ) {
		$sum += $w[ $i ] * (int) $nip[ $i ];
	}
	return ( $sum % 11 ) === (int) $nip[9];
}

/** VAT rate for a product: product meta → category map → default. */
function kbm_inv_vat_for( $product_id ) {
	$own = get_post_meta( $product_id, '_kbm_vat', true );
	if ( '' !== $own && null !== $own ) {
		return is_numeric( $own ) ? (int) $own : (string) $own;
	}
	$map = array();
	foreach ( preg_split( '/[,;\n]+/', (string) kbm_opt( 'invoice_vat_map' ) ) as $pair ) {
		if ( strpos( $pair, '=' ) !== false ) {
			list( $slug, $rate ) = array_map( 'trim', explode( '=', $pair, 2 ) );
			if ( '' !== $slug && '' !== $rate ) {
				$map[ $slug ] = $rate;
			}
		}
	}
	if ( $map && $product_id ) {
		foreach ( wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'slugs' ) ) as $slug ) {
			if ( isset( $map[ $slug ] ) ) {
				return is_numeric( $map[ $slug ] ) ? (int) $map[ $slug ] : $map[ $slug ];
			}
		}
	}
	$def = trim( (string) kbm_opt( 'invoice_vat_default' ) );
	return is_numeric( $def ) ? (int) $def : ( '' === $def ? 23 : $def );
}

/** Build the Fakturownia invoice payload from a Woo order. */
function kbm_inv_payload( $order ) {
	$paid = $order->get_date_paid() ? $order->get_date_paid()->date_i18n( 'Y-m-d' ) : wp_date( 'Y-m-d' );
	$positions = array();
	foreach ( $order->get_items() as $item ) {
		$pid  = $item->get_product_id();
		$name = $item->get_name();
		$var  = $item->get_variation_id() ? wc_get_formatted_variation( wc_get_product( $item->get_variation_id() ), true, false ) : '';
		if ( $var && false === strpos( $name, $var ) ) {
			$name .= ' (' . $var . ')';
		}
		$positions[] = array(
			'name'              => $name,
			'quantity'          => $item->get_quantity(),
			'total_price_gross' => round( (float) $item->get_total() + (float) $item->get_total_tax(), 2 ),
			'tax'               => kbm_inv_vat_for( $pid ),
		);
	}
	foreach ( $order->get_fees() as $fee ) {
		$positions[] = array(
			'name'              => $fee->get_name(),
			'quantity'          => 1,
			'total_price_gross' => round( (float) $fee->get_total() + (float) $fee->get_total_tax(), 2 ),
			'tax'               => kbm_inv_vat_for( 0 ),
		);
	}
	if ( (float) $order->get_shipping_total() > 0 ) {
		$positions[] = array(
			'name'              => 'Dostawa',
			'quantity'          => 1,
			'total_price_gross' => round( (float) $order->get_shipping_total() + (float) $order->get_shipping_tax(), 2 ),
			'tax'               => kbm_inv_vat_for( 0 ),
		);
	}

	$method = (string) $order->get_payment_method();
	$inv    = array(
		'kind'         => 'vat',
		'number'       => null,
		'issue_date'   => wp_date( 'Y-m-d' ),
		'sell_date'    => $paid,
		'payment_to'   => $paid,
		'paid_date'    => $paid,
		'status'       => 'paid',
		'payment_type' => ( false !== strpos( $method, 'stripe' ) ) ? 'card' : 'transfer',
		'oid'          => 'kbmotion.pl #' . $order->get_order_number(),
		'lang'         => 'pl',
		'currency'     => $order->get_currency(),
		'buyer_email'  => $order->get_billing_email(),
		'positions'    => $positions,
	);

	$nip = preg_replace( '/[^0-9]/', '', (string) $order->get_meta( '_billing_nip' ) );
	if ( $nip ) {
		$inv['buyer_company']   = true;
		$inv['buyer_name']      = $order->get_billing_company() ?: trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
		$inv['buyer_tax_no']    = $nip;
		$inv['buyer_street']    = $order->get_billing_address_1();
		$inv['buyer_post_code'] = $order->get_billing_postcode();
		$inv['buyer_city']      = $order->get_billing_city();
		$inv['buyer_country']   = 'PL';
		$inv['buyer_person']    = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
	} else {
		$inv['buyer_company']    = false;
		$inv['buyer_first_name'] = $order->get_billing_first_name();
		$inv['buyer_last_name']  = $order->get_billing_last_name();
		$inv['buyer_person']     = '';
	}
	return apply_filters( 'kbm_invoice_payload', array( 'invoice' => $inv ), $order );
}

function kbm_inv_log( $order_id, $ok, $msg ) {
	$l   = (array) get_option( 'kbm_invoice_log', array() );
	$l[] = array( 'time' => gmdate( 'c' ), 'order' => (int) $order_id, 'ok' => $ok, 'msg' => mb_substr( (string) $msg, 0, 200 ) );
	update_option( 'kbm_invoice_log', array_slice( $l, -15 ), false );
}

/** Issue + e-mail the invoice. Idempotent: does nothing if the order already has one. */
function kbm_issue_invoice( $order_id, $force = false ) {
	if ( ! kbm_inv_enabled() ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_kbm_invoice_id' ) || ( (float) $order->get_total() <= 0 && ! $force ) ) {
		return;
	}
	if ( ! $order->is_paid() && ! $force ) {
		return;
	}
	// Simple lock against parallel hooks (payment_complete + status change).
	$lock = 'kbm_inv_lock_' . $order_id;
	if ( get_transient( $lock ) ) {
		return;
	}
	set_transient( $lock, 1, 120 );

	$res = kbm_inv_request( 'POST', '/invoices.json', kbm_inv_payload( $order ) );
	if ( is_wp_error( $res ) || empty( $res['id'] ) ) {
		$err = is_wp_error( $res ) ? $res->get_error_message() : 'brak id w odpowiedzi';
		$order->update_meta_data( '_kbm_invoice_error', $err );
		$order->add_order_note( 'Fakturownia: nie udało się wystawić faktury – ' . $err . '. Użyj akcji „Wystaw fakturę (Fakturownia)”, aby spróbować ponownie.' );
		$order->save();
		kbm_inv_log( $order_id, false, $err );
		delete_transient( $lock );
		if ( kbm_opt( 'staff_email' ) ) {
			wp_mail( kbm_opt( 'staff_email' ), 'Faktura nie wystawiona – zamówienie #' . $order->get_order_number(), "Fakturownia zwróciła błąd:\n" . $err . "\n\nZamówienie: " . $order->get_edit_order_url() );
		}
		return;
	}
	$order->update_meta_data( '_kbm_invoice_id', (int) $res['id'] );
	$order->update_meta_data( '_kbm_invoice_number', (string) ( $res['number'] ?? '' ) );
	$order->delete_meta_data( '_kbm_invoice_error' );

	$sent = kbm_inv_request( 'POST', '/invoices/' . (int) $res['id'] . '/send_by_email.json' );
	if ( is_wp_error( $sent ) ) {
		$order->add_order_note( 'Fakturownia: wystawiono fakturę ' . ( $res['number'] ?? '' ) . ', ale wysyłka e-mailem nie powiodła się – ' . $sent->get_error_message() );
		kbm_inv_log( $order_id, false, 'issued ' . ( $res['number'] ?? '' ) . ', email failed: ' . $sent->get_error_message() );
	} else {
		$order->update_meta_data( '_kbm_invoice_sent', gmdate( 'c' ) );
		$order->add_order_note( 'Fakturownia: wystawiono fakturę ' . ( $res['number'] ?? '' ) . ' i wysłano ją do klienta na ' . $order->get_billing_email() . '.' );
		kbm_inv_log( $order_id, true, 'issued+sent ' . ( $res['number'] ?? '' ) . ( ! empty( $res['buyer_company'] ) ? ' (firma)' : '' ) );
	}
	$order->save();
	delete_transient( $lock );
}

/* Run after payment, in the background so the Stripe webhook / thank-you page stay fast. */
function kbm_inv_schedule( $order_id ) {
	if ( kbm_inv_enabled() && ! wp_next_scheduled( 'kbm_issue_invoice', array( (int) $order_id ) ) ) {
		wp_schedule_single_event( time() + 10, 'kbm_issue_invoice', array( (int) $order_id ) );
	}
}
add_action( 'kbm_issue_invoice', 'kbm_issue_invoice' );
add_action( 'woocommerce_payment_complete', 'kbm_inv_schedule', 20 );
add_action( 'woocommerce_order_status_processing', 'kbm_inv_schedule', 20 );
add_action( 'woocommerce_order_status_completed', 'kbm_inv_schedule', 20 );

/* Manual action in the order screen (also used to retry after an error). */
add_filter( 'woocommerce_order_actions', function ( $actions, $order = null ) {
	if ( kbm_inv_enabled() && ( ! $order || ! $order->get_meta( '_kbm_invoice_id' ) ) ) {
		$actions['kbm_issue_invoice'] = 'Wystaw fakturę (Fakturownia)';
	}
	return $actions;
}, 10, 2 );
add_action( 'woocommerce_order_action_kbm_issue_invoice', function ( $order ) {
	kbm_issue_invoice( $order->get_id(), true );
} );

/* Show invoice number / link in the order screen. */
add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	if ( $id = $order->get_meta( '_kbm_invoice_id' ) ) {
		$url = kbm_inv_base() . '/invoices/' . (int) $id;
		echo '<p><strong>Faktura:</strong> <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $order->get_meta( '_kbm_invoice_number' ) ?: ( '#' . $id ) ) . '</a></p>';
	} elseif ( $err = $order->get_meta( '_kbm_invoice_error' ) ) {
		echo '<p style="color:#b32d2e"><strong>Faktura – błąd:</strong> ' . esc_html( $err ) . '</p>';
	}
}, 20 );

/* Tell the customer in the order e-mail that the invoice comes separately. */
add_action( 'woocommerce_email_after_order_table', function ( $order, $sent_to_admin ) {
	if ( $sent_to_admin || ! kbm_inv_enabled() || ! $order->is_paid() ) {
		return;
	}
	echo '<p>Fakturę za to zamówienie wyślemy osobnym e-mailem w formacie PDF.</p>';
}, 20, 2 );

/* Check the API token after saving settings. */
add_action( 'update_option_kbm_settings', function ( $old, $new ) {
	if ( empty( $new['fakturownia_domain'] ) || empty( $new['fakturownia_token'] ) ) {
		return;
	}
	if ( ( $old['fakturownia_domain'] ?? '' ) === $new['fakturownia_domain'] && ( $old['fakturownia_token'] ?? '' ) === $new['fakturownia_token'] && get_option( 'kbm_invoice_keytest' ) ) {
		return;
	}
	$r = kbm_inv_request( 'GET', '/invoices.json?per_page=1' );
	update_option( 'kbm_invoice_keytest', array(
		'time' => gmdate( 'c' ),
		'ok'   => ! is_wp_error( $r ),
		'msg'  => is_wp_error( $r ) ? 'Połączenie z Fakturownią nie działa: ' . $r->get_error_message() : 'Połączenie z Fakturownią działa.',
	), false );
}, 10, 2 );

/*
 * One-time setup file: wp-content/uploads/kbm-inv-setup.json {"domain":"…","token":"…","enabled":1}
 * uploaded by an admin through the hosting file manager. Values go into kbm_settings
 * (token is never written anywhere else) and the file is deleted right away.
 */
add_action( 'init', function () {
	$up = wp_upload_dir( null, false );
	if ( empty( $up['basedir'] ) ) {
		return;
	}
	$f = trailingslashit( $up['basedir'] ) . 'kbm-inv-setup.json';
	if ( ! file_exists( $f ) ) {
		return;
	}
	$cfg = json_decode( (string) @file_get_contents( $f ), true );
	@unlink( $f );
	if ( ! is_array( $cfg ) ) {
		kbm_inv_log( 0, false, 'setup file unreadable' );
		return;
	}
	$opts = wp_parse_args( (array) get_option( 'kbm_settings', array() ), kbm_defaults() );
	if ( ! empty( $cfg['domain'] ) ) {
		$opts['fakturownia_domain'] = sanitize_text_field( $cfg['domain'] );
	}
	if ( ! empty( $cfg['token'] ) ) {
		$opts['fakturownia_token'] = sanitize_text_field( $cfg['token'] );
	}
	if ( isset( $cfg['enabled'] ) ) {
		$opts['invoices_enabled'] = $cfg['enabled'] ? 1 : 0;
	}
	delete_option( 'kbm_invoice_keytest' );
	update_option( 'kbm_settings', $opts );
	kbm_inv_log( 0, true, 'setup file applied' );
	if ( function_exists( 'kbm_write_status' ) ) {
		kbm_write_status();
	}
}, 5 );
