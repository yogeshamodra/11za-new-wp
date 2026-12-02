<?php
/**
 * 301 redirects from the OLD site's page addresses to the new ones (keeps shared links and search rankings).
 *
 * - za_slug_redirects()   exact old path  => new path     (both without the leading slash)
 * - za_prefix_redirects() old post-type base => new base  (the rest of the path is kept: /tutorial/x/ -> /tutorials/x/)
 *
 * Add or change entries with the filters `za_slug_redirects` / `za_prefix_redirects`, or edit the arrays below.
 * Only normal front-end GET/HEAD requests are redirected (never wp-admin, REST, cron or AJAX).
 * Anything that is not listed keeps its normal behaviour, including a real 404.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Old page slug => new path. Empty string = the homepage. */
function za_slug_redirects() {
	return apply_filters(
		'za_slug_redirects',
		array(
			// old homepage address (About, Contact and the Pabbly doc page keep their old slugs, so need no redirect)
			'home'                        => '',

			// signup forms: the pages use the old slugs (xxx-signup-form) directly. There is one main signup page: signup-form.
			'signup'                      => 'signup-form/',      // earlier address of the main signup page
			'signup-old'                  => 'signup-form/',      // old "Signup Old" page

			// list pages that are now category pages of the Tutorials post type
			'knowledge-center'            => 'tutorial-category/knowledge-center/',
			'case-study'                  => 'tutorial-category/case-study/',

			// team member whose address changed
			'our_team/nirmitkumar-choraria-founder-ceo' => 'team/nirmitkumar-choraria/',
		)
	);
}

/** Old post-type base => new base. Same slug under the new base is assumed. */
function za_prefix_redirects() {
	return apply_filters(
		'za_prefix_redirects',
		array(
			'tutorial'         => 'tutorials',
			'our_team'         => 'team',
			'green_tick'       => 'blue-tick',
			'our_integrations' => 'integrations',
		)
	);
}

/** Path of the current request relative to the site root, lower-cased, without slashes at both ends. */
function za_request_path() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url(), PHP_URL_PATH ); // "" on the live site, "/11za-wp-new" on localhost
	if ( '' !== $base && 0 === stripos( $path, $base ) ) {
		$path = substr( $path, strlen( $base ) );
	}
	$path = trim( rawurldecode( $path ), '/' );
	if ( 0 === stripos( $path, 'index.php' ) ) {
		$path = trim( substr( $path, strlen( 'index.php' ) ), '/' );
	}
	return strtolower( $path );
}

/*
 * WordPress "guesses" a close match for a missing URL: a page whose slug STARTS with what was typed
 * (e.g. /jiyan-infosoft -> /jiyan-infosoft-signup-form/). That default is left ON, as on the old site.
 * To switch it off (real 404s for anything not listed above), add:
 *     add_filter( 'do_redirect_guess_404_permalink', '__return_false' );
 */

add_action(
	'template_redirect',
	function () {
		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : 'GET'; // phpcs:ignore
		if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) || is_admin() ) {
			return;
		}
		$path = za_request_path();
		if ( '' === $path ) {
			return;
		}

		$target = null;
		$exact  = za_slug_redirects();
		if ( array_key_exists( $path, $exact ) ) {
			$target = $exact[ $path ];
		} else {
			$parts = explode( '/', $path, 2 );
			$map   = za_prefix_redirects();
			if ( isset( $map[ $parts[0] ] ) ) {
				$target = $map[ $parts[0] ] . '/' . ( isset( $parts[1] ) ? $parts[1] . '/' : '' );
			}
		}
		if ( null === $target ) {
			return;
		}

		$url = home_url( '/' . ltrim( $target, '/' ) );
		$qs  = isset( $_SERVER['QUERY_STRING'] ) ? (string) $_SERVER['QUERY_STRING'] : ''; // phpcs:ignore
		if ( '' !== $qs ) {
			$url .= ( false === strpos( $url, '?' ) ? '?' : '&' ) . $qs;
		}
		wp_safe_redirect( $url, 301 );
		exit;
	},
	1
);
