<?php
/**
 * Small site-wide extras:
 *  1. SVG uploads for administrators (with a safety check)
 *  2. Favicon and the Bing site-verification tag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------------------------------------
 * 1. SVG uploads
 *    - only users who can manage the site (administrators) may upload SVG files
 *    - SVGs that contain scripts, event handlers, javascript: links or external references are rejected
 *    - width/height are stored in the media metadata, so WordPress does not print width="1" height="1"
 * ------------------------------------------------------------------------------------------- */

/** Allow the SVG type, for administrators only. */
add_filter(
	'upload_mimes',
	function ( $mimes ) {
		if ( current_user_can( 'manage_options' ) ) {
			$mimes['svg'] = 'image/svg+xml';
		}
		return $mimes;
	}
);

/** WordPress cannot sniff SVG content itself, so tell it the type is fine (still admin-only via upload_mimes). */
add_filter(
	'wp_check_filetype_and_ext',
	function ( $data, $file, $filename ) {
		if ( 'svg' === strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) && current_user_can( 'manage_options' ) ) {
			return array( 'ext' => 'svg', 'type' => 'image/svg+xml', 'proper_filename' => false );
		}
		return $data;
	},
	10,
	3
);

/**
 * Reject unsafe SVG files before they are saved.
 * Runs for browser uploads (wp_handle_upload_prefilter) and for sideloads used by importers and plugins
 * (wp_handle_sideload_prefilter).
 */
function za_svg_safety_check( $file ) {
	if ( 'svg' !== strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) ) ) {
		return $file;
	}
	$svg = is_readable( $file['tmp_name'] ) ? file_get_contents( $file['tmp_name'] ) : '';
	if ( '' === $svg || false === stripos( $svg, '<svg' ) ) {
		$file['error'] = 'This SVG file is empty or not valid.';
		return $file;
	}
	$unsafe = array(
		'<script',
		'javascript:',
		'<foreignobject',
		'<iframe',
		'<embed',
		'<object',
		'<!entity',                       // XML entity tricks
		'/\son[a-z]+\s*=/i',              // onload=, onclick=, ...
		'/(href|src)\s*=\s*["\']\s*https?:/i', // external references
	);
	foreach ( $unsafe as $needle ) {
		$hit = ( '/' === $needle[0] ) ? (bool) preg_match( $needle, $svg ) : ( false !== stripos( $svg, $needle ) );
		if ( $hit ) {
			$file['error'] = 'This SVG was rejected because it contains scripts or external links. Please export a clean SVG.';
			return $file;
		}
	}
	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'za_svg_safety_check' );
add_filter( 'wp_handle_sideload_prefilter', 'za_svg_safety_check' );

/** Store the SVG's size in the attachment metadata (from width/height or the viewBox). */
add_filter(
	'wp_generate_attachment_metadata',
	function ( $metadata, $attachment_id ) {
		if ( 'image/svg+xml' !== get_post_mime_type( $attachment_id ) ) {
			return $metadata;
		}
		$path = get_attached_file( $attachment_id );
		$size = $path ? za_svg_size( $path ) : null;
		if ( $size ) {
			$metadata = array(
				'width'  => $size[0],
				'height' => $size[1],
				'file'   => _wp_relative_upload_path( $path ),
				'sizes'  => array(),
			);
		}
		return $metadata;
	},
	10,
	2
);

/** [width, height] of an SVG file, or null. */
function za_svg_size( $path ) {
	$svg = is_readable( $path ) ? file_get_contents( $path, false, null, 0, 4096 ) : '';
	if ( ! preg_match( '/<svg\b[^>]*>/i', $svg, $tag ) ) {
		return null;
	}
	$w = $h = 0;
	if ( preg_match( '/\swidth=["\']([\d.]+)/i', $tag[0], $m ) ) {
		$w = (float) $m[1];
	}
	if ( preg_match( '/\sheight=["\']([\d.]+)/i', $tag[0], $m ) ) {
		$h = (float) $m[1];
	}
	if ( ( ! $w || ! $h ) && preg_match( '/viewBox=["\']\s*[\d.\-]+[\s,]+[\d.\-]+[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $tag[0], $m ) ) {
		$w = (float) $m[1];
		$h = (float) $m[2];
	}
	return ( $w > 0 && $h > 0 ) ? array( (int) round( $w ), (int) round( $h ) ) : null;
}

/** Media library: show SVG thumbnails at a sensible size. */
add_action(
	'admin_head',
	function () {
		echo '<style>.attachment .thumbnail img[src$=".svg"],.media-icon img[src$=".svg"]{width:100%;height:auto}</style>' . "\n";
	}
);

/* ---------------------------------------------------------------------------------------------
 * 2. Favicon + Bing verification
 * ------------------------------------------------------------------------------------------- */

/**
 * Favicon from the theme (assets/images/favicon.png). If an administrator sets a Site Icon in
 * Settings > General / Appearance > Customize, WordPress prints that one and this is skipped.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/images/favicon.png' ) . '" type="image/png">' . "\n";
		}
		// Bing Webmaster Tools site verification (same value as the old site).
		echo '<meta name="msvalidate.01" content="E436D9D6EDE304CBFEEF9CDACEC15C89">' . "\n";
	},
	3
);

/* ---------------------------------------------------------------------------------------------
 * 4. Tutorial lists (/tutorials/ and the tutorial categories): show every tutorial on one page,
 *    in the order set by the "Order" field, then oldest first (same order as the old Knowledge Center page).
 * ------------------------------------------------------------------------------------------- */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}
		if ( $q->is_post_type_archive( 'tutorial' ) || $q->is_tax( 'tutorial_category' ) ) {
			$q->set( 'posts_per_page', 100 );
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
		}
	}
);
