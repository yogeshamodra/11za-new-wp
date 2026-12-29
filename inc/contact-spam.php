<?php
/**
 * Spam filter for Contact Form 7.
 *
 * A submission marked as spam is not mailed, gets no WhatsApp message, and does not reach
 * wpcf7_before_send_mail (so it is not saved to the entries list either).
 *
 * Checks: a hidden field people never see, a JavaScript timer (at least 3 seconds on the page),
 * Cyrillic text, .ru addresses, and links in the name or several links in the message.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Hidden fields. The leading underscore keeps them out of the mail and the saved entry. */
add_filter(
	'wpcf7_form_elements',
	function ( $html ) {
		return $html
			. '<input type="text" name="_za_hp" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">'
			. '<input type="hidden" name="_za_t" value="">';
	}
);

/* Seconds spent on the page, written just before Contact Form 7 reads the form. */
add_action(
	'wp_footer',
	function () {
		echo "<script>document.addEventListener('submit',function(e){var f=e.target.querySelector&&e.target.querySelector('input[name=\"_za_t\"]');if(f){f.value=Math.floor(performance.now()/1000);}},true);</script>\n";
	}
);

/** Reason the posted values look like spam, or '' if they look fine. */
function za_spam_reason( $post ) {
	$get = function ( $key ) use ( $post ) {
		return isset( $post[ $key ] ) && is_string( $post[ $key ] ) ? trim( $post[ $key ] ) : '';
	};

	if ( '' !== $get( '_za_hp' ) ) {
		return 'Hidden field was filled';
	}
	if ( (int) $get( '_za_t' ) < 3 ) {
		return 'Sent without JavaScript or in under 3 seconds';
	}

	$name    = $get( 'full_name' );
	$email   = $get( 'email' );
	$website = $get( 'weburl' );
	$message = $get( 'message' );

	if ( preg_match( '/\p{Cyrillic}/u', "$name $message" ) ) {
		return 'Cyrillic text';
	}
	$host = (string) wp_parse_url( false === strpos( $website, '//' ) ? "//$website" : $website, PHP_URL_HOST );
	if ( preg_match( '/\.ru$/i', $email ) || preg_match( '/\.ru$/i', $host ) ) {
		return '.ru email or website';
	}
	if ( preg_match( '/(^|\.)11za\.com$/i', $host ) ) {
		return 'Our own site given as the website';
	}
	if ( preg_match( '#https?://|www\.#i', $name ) ) {
		return 'Link in the name';
	}
	if ( preg_match_all( '#https?://|\[url=|<a\s#i', $message ) > 1 ) {
		return 'Several links in the message';
	}
	return '';
}

add_filter(
	'wpcf7_spam',
	function ( $spam, $submission = null ) {
		if ( $spam ) {
			return $spam;
		}
		$reason = za_spam_reason( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( '' === $reason ) {
			return false;
		}
		if ( $submission ) {
			$submission->add_spam_log( array( 'agent' => '11za-theme', 'reason' => $reason ) );
		}
		return true;
	},
	10,
	2
);
