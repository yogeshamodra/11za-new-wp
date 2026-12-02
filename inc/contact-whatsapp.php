<?php
/**
 * Contact form -> WhatsApp lead message.
 *
 * When the Contact Form 7 form used on the Contact page is sent successfully, the visitor receives a
 * WhatsApp template message through the 11za API (template "website_link", tag "website-lead").
 *
 * Secret:   define( 'ZA_11ZA_API_TOKEN', '...' ) in wp-config.php  (never stored in the theme).
 * Optional: ZA_11ZA_API_URL, ZA_11ZA_WA_TEMPLATE, ZA_11ZA_WA_ORIGIN in wp-config.php.
 *
 * Which form triggers it: by form hash (shown in the shortcode, e.g. id="bf137af"). The hash survives
 * export/import between sites; the numeric ID does not. Add more with the filter `za_whatsapp_form_hashes`.
 * Fields read from the form: full_name, telephone (plus email, weburl, message for the log).
 *
 * Every attempt is logged (last 50) and shown in Tools > WhatsApp leads.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Forms (by hash) that send the WhatsApp message. */
function za_whatsapp_form_hashes() {
	return apply_filters( 'za_whatsapp_form_hashes', array( 'bf137af' ) );
}

/** Phone number for the API: digits only, with country code. A 10-digit Indian mobile gets 91 in front. */
function za_whatsapp_phone( $raw ) {
	$d = preg_replace( '/\D+/', '', (string) $raw );
	$d = ltrim( $d, '0' );
	if ( 10 === strlen( $d ) && preg_match( '/^[6-9]/', $d ) ) {
		$d = '91' . $d;
	}
	return $d;
}

/** Keep the last 50 attempts (no token, no full message text). */
function za_whatsapp_log( $status, $name, $phone, $detail = '' ) {
	$log = get_option( 'za_whatsapp_lead_log', array() );
	if ( ! is_array( $log ) ) {
		$log = array();
	}
	array_unshift(
		$log,
		array(
			'time'   => current_time( 'mysql' ),
			'status' => $status,
			'name'   => $name,
			'phone'  => $phone,
			'detail' => mb_substr( (string) $detail, 0, 300 ),
		)
	);
	update_option( 'za_whatsapp_lead_log', array_slice( $log, 0, 50 ), false );
}

/** Calls the 11za sendTemplate API. Returns array( ok(bool), detail(string) ). */
function za_whatsapp_send( $name, $phone ) {
	if ( ! defined( 'ZA_11ZA_API_TOKEN' ) || '' === ZA_11ZA_API_TOKEN ) {
		return array( false, 'ZA_11ZA_API_TOKEN is not defined in wp-config.php' );
	}
	$url = defined( 'ZA_11ZA_API_URL' ) ? ZA_11ZA_API_URL : 'https://app.11za.in/apis/template/sendTemplate';

	$body = array(
		'authToken'     => ZA_11ZA_API_TOKEN,
		'name'          => $name,
		'sendto'        => $phone,
		'originWebsite' => defined( 'ZA_11ZA_WA_ORIGIN' ) ? ZA_11ZA_WA_ORIGIN : 'https://11za.com',
		'templateName'  => defined( 'ZA_11ZA_WA_TEMPLATE' ) ? ZA_11ZA_WA_TEMPLATE : 'website_link',
		'language'      => 'en',
		'tags'          => 'website-lead',
		'buttonValue'   => 'https://cal.id/11za/11za-personalized-product-demo',
	);

	$res = wp_remote_post( $url, array( 'timeout' => 15, 'body' => $body ) );
	if ( is_wp_error( $res ) ) {
		return array( false, 'HTTP error: ' . $res->get_error_message() );
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	$text = wp_remote_retrieve_body( $res );
	if ( $code < 200 || $code >= 300 ) {
		return array( false, "HTTP $code: " . $text );
	}
	return array( true, "HTTP $code: " . $text );
}

add_action(
	'wpcf7_mail_sent',
	function ( $contact_form ) {
		try {
			if ( ! in_array( $contact_form->hash(), za_whatsapp_form_hashes(), true ) ) {
				return;
			}
			$submission = WPCF7_Submission::get_instance();
			if ( ! $submission ) {
				return;
			}
			$data  = $submission->get_posted_data();
			$name  = isset( $data['full_name'] ) ? sanitize_text_field( $data['full_name'] ) : '';
			$phone = za_whatsapp_phone( isset( $data['telephone'] ) ? $data['telephone'] : '' );

			if ( strlen( $phone ) < 11 || strlen( $phone ) > 15 ) {
				za_whatsapp_log( 'skipped', $name, $phone, 'Phone number is not valid, WhatsApp message not sent' );
				return;
			}
			list( $ok, $detail ) = za_whatsapp_send( $name, $phone );
			za_whatsapp_log( $ok ? 'sent' : 'failed', $name, $phone, $detail );
		} catch ( \Throwable $e ) {
			za_whatsapp_log( 'failed', '', '', 'Exception: ' . $e->getMessage() );
		}
	}
);

/* Admin: Tools > WhatsApp leads (log of the messages sent after the contact form). */
add_action(
	'admin_menu',
	function () {
		add_management_page( 'WhatsApp leads', 'WhatsApp leads', 'manage_options', 'za-whatsapp-leads', 'za_whatsapp_admin_page' );
	}
);

function za_whatsapp_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>WhatsApp leads</h1>';
	za_whatsapp_admin_tab();
	echo '</div>';
}

function za_whatsapp_admin_tab() {
	$log = get_option( 'za_whatsapp_lead_log', array() );
	echo '<p style="color:#646970">Last 50 WhatsApp messages sent after the contact form. The API token is kept in wp-config.php and never shown here.</p>';
	echo '<table class="widefat striped"><thead><tr><th style="width:150px">Time</th><th style="width:90px">Status</th><th>Name</th><th>Phone</th><th>API response / reason</th></tr></thead><tbody>';
	if ( empty( $log ) ) {
		echo '<tr><td colspan="5">Nothing sent yet.</td></tr>';
	}
	foreach ( (array) $log as $r ) {
		$col = 'sent' === $r['status'] ? '#1a7f37' : ( 'skipped' === $r['status'] ? '#9a6700' : '#b32d2e' );
		printf(
			'<tr><td>%s</td><td><strong style="color:%s">%s</strong></td><td>%s</td><td>%s</td><td><code style="white-space:pre-wrap">%s</code></td></tr>',
			esc_html( $r['time'] ),
			esc_attr( $col ),
			esc_html( $r['status'] ),
			esc_html( $r['name'] ),
			esc_html( $r['phone'] ),
			esc_html( $r['detail'] )
		);
	}
	echo '</tbody></table>';
}
