<?php
/**
 * 11za theme setup, assets and per-page titles/descriptions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/** URL of a file inside assets/ (escaped). */
function za_asset( $path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $path, '/' ) );
}

/**
 * Signup form templates: page template file => form name.
 * The form name is the file name (no extension) used in template-parts/signup/ and assets/js/signup/.
 * To add a new form: add a template-signup-<name>.php file, a line here, and the two form files.
 */
function za_signup_templates() {
	return array(
		'template-signup-adkrity.php'          => 'signup-adkrity',
		'template-signup-bulky-marketing.php'  => 'signup-bulky-marketing',
		'template-signup-demo.php'             => 'signup-demo',
		'template-signup-hisab-kitab.php'      => 'signup-hisab-kitab',
		'template-signup-init-infologic.php'   => 'signup-init-infologic',
		'template-signup-jiyan-infosoft.php'   => 'signup-jiyan-infosoft',
		'template-signup-ledgo.php'            => 'signup-ledgo',
		'template-signup-respondly.php'        => 'signup-respondly',
		'template-signup-rk-infotech.php'      => 'signup-rk-infotech',
		'template-signup-sunrise-software.php' => 'signup-sunrise-software',
		'template-signup-stunningworks.php'    => 'signup-stunningworks',
		'template-signup-unfoldcro.php'        => 'signup-unfoldcro',
		'template-signup-vastra.php'           => 'vastra-signup',
	);
}

/**
 * True on signup pages that should show no site header/footer.
 * Every "Signup - ..." template except AdKrity (the generic "Signup Form" keeps them too).
 */
function za_signup_bare() {
	$tpls = array_diff( array_keys( za_signup_templates() ), array( 'template-signup-adkrity.php' ) );
	return is_page_template( $tpls );
}

/**
 * Which signup form to show on this page.
 * A form-specific template decides it (the slug is free to change). The generic
 * "Signup Form" template still falls back to the page slug, then to the plain form.
 */
function za_signup_form() {
	$map = za_signup_templates();
	$tpl = get_page_template_slug( get_queried_object_id() );
	if ( $tpl && isset( $map[ $tpl ] ) ) {
		return $map[ $tpl ];
	}
	$slug = sanitize_file_name( get_post_field( 'post_name', get_queried_object_id() ) );
	if ( $slug && file_exists( get_template_directory() . '/template-parts/signup/' . $slug . '.php' ) ) {
		return $slug;
	}
	return 'signup';
}

/** Which of our custom pages is being shown: 'home', 'about' or ''. */
function za_page_key() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_page_template( 'template-about.php' ) ) {
		return 'about';
	}
	if ( is_page_template( array_merge( array( 'template-signup.php' ), array_keys( za_signup_templates() ) ) ) ) {
		return 'signup';
	}
	if ( is_page_template( 'template-integrations.php' ) ) {
		return 'integrations';
	}
	if ( is_page_template( 'template-docs.php' ) ) {
		return 'docs';
	}
	if ( is_page_template( 'template-api-doc.php' ) ) {
		return 'apidoc';
	}
	if ( is_page_template( 'template-contact.php' ) ) {
		return 'contact';
	}
	if ( is_page_template( 'template-pricing.php' ) ) {
		return 'pricing';
	}
	if ( is_page_template( 'template-legal.php' ) ) {
		return 'legal';
	}
	if ( is_page_template( 'template-qr-code.php' ) ) {
		return 'qr';
	}
	if ( is_page_template( 'template-link-generator.php' ) ) {
		return 'link';
	}
	if ( is_page_template( za_product_templates() ) ) {
		return 'product';
	}
	if ( is_page_template( za_solution_templates() ) ) {
		return 'solution';
	}
	return '';
}

/** Page templates in products/ (the product pages). */
function za_product_templates() {
	return array_map( function ( $f ) { return 'products/' . $f; }, array_keys( za_page_seo( 'products' ) ) );
}

/** Page templates in solutions/ (the industry pages). */
function za_solution_templates() {
	return array_map( function ( $f ) { return 'solutions/' . $f; }, array_keys( za_page_seo( 'solutions' ) ) );
}

/**
 * Title, meta description and FAQ JSON-LD for the product/solution templates (inc/page-seo.json,
 * keyed by template file name). With $folder, only that folder's templates are returned;
 * without it, the entry for the current page.
 */
/**
 * FAQ items for a product or solution page, from inc/page-faqs.php (single source for the page and its schema).
 * With no argument, the current page's template is used. Returns array( array( question, answer ), ... ).
 */
function za_page_faqs( $tpl = '' ) {
	static $all = null;
	if ( null === $all ) {
		$file = get_template_directory() . '/inc/page-faqs.php';
		$all  = file_exists( $file ) ? include $file : array();
		$all  = is_array( $all ) ? $all : array();
	}
	if ( ! $tpl ) {
		$tpl = basename( (string) get_page_template_slug( get_queried_object_id() ) );
	}
	return isset( $all[ $tpl ] ) ? $all[ $tpl ] : array();
}

function za_page_seo( $folder = '' ) {
	static $all = null;
	if ( null === $all ) {
		$file = get_template_directory() . '/inc/page-seo.json';
		$all  = file_exists( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
		$all  = is_array( $all ) ? $all : array();
	}
	if ( ! $folder ) {
		$tpl = get_page_template_slug( get_queried_object_id() );
		$tpl = $tpl ? basename( $tpl ) : '';
		if ( ! $tpl && is_front_page() ) {
			$tpl = 'front-page.php';
		}
		return isset( $all[ $tpl ] ) ? $all[ $tpl ] : array();
	}
	return array_filter( $all, function ( $k ) use ( $folder ) {
		return file_exists( get_template_directory() . '/' . $folder . '/' . $k );
	}, ARRAY_FILTER_USE_KEY );
}

/** Browser titles and meta descriptions, same as the static pages. */
function za_page_meta() {
	return array(
		'home'  => array(
			'title' => '11za WhatsApp Business API',
			'desc'  => '11za is the official WhatsApp Business API platform for Indian businesses: shared team inbox, broadcasts, chatbots, Shopify automations and AI calls.',
		),
		'about' => array(
			'title' => 'About 11za | 1 Company – 1 Chat',
			'desc'  => '11za is an official WhatsApp Business API platform built in Surat, India for MSMEs. Meet the team behind the shared inbox, broadcasts, chatbots and AI calls.',
		),
		'integrations' => array(
			'title' => 'Integrations & API | 11za WhatsApp Business API',
			'desc'  => 'Connect 11za to your CRM, Shopify, Pabbly, Google Sheets and more. Use webhooks and the 11za API to connect your other software.',
		),
		'contact' => array(
			'title' => 'Contact us | 11za WhatsApp Business API',
			'desc'  => 'Talk to the 11za team. Message us on WhatsApp, email hello@11za.com or send us a note. We reply within one working day.',
		),
		'link'  => array(
			'title' => 'Free WhatsApp Link Generator (wa.me Click-to-Chat) | 11za',
			'desc'  => 'Create a free WhatsApp click-to-chat link with a pre-filled message. Works with the WhatsApp Business app and API. Copy the wa.me link or button code in seconds.',
		),
		'qr'      => array(
			'title' => 'Free WhatsApp QR Code Generator (Download PNG & SVG) | 11za',
			'desc'  => 'Generate a free WhatsApp QR code that opens a chat with your number and a pre-filled message. Download as PNG or SVG for shop counters, packaging and print.',
		),
		'pricing' => array(
			'title' => 'Pricing | 11za WhatsApp Business API',
			'desc'  => '11za pricing: Half Yearly ₹10,000, Yearly ₹15,000 and Custom ₹50,000, plus GST. Every plan includes the full platform. Meta\'s WhatsApp conversation charges are billed separately at cost.',
		),
	);
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	}
);

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$key  = za_page_key();
		$meta = za_page_meta();
		if ( 'signup' === $key || 'apidoc' === $key ) {
			return get_the_title( get_queried_object_id() ) . ' | 11za WhatsApp Business API';
		}
		if ( 'product' === $key || 'solution' === $key ) {
			$seo = za_page_seo();
			return ! empty( $seo['title'] ) ? html_entity_decode( $seo['title'] ) : $title;
		}
		return isset( $meta[ $key ] ) ? $meta[ $key ]['title'] : $title;
	}
);

add_action(
	'wp_head',
	function () {
		$key  = za_page_key();
		$meta = za_page_meta();
		if ( in_array( $key, array( 'product', 'solution', 'integrations', 'pricing', 'home' ), true ) ) {
			$seo = za_page_seo();
			if ( ! empty( $seo['desc'] ) ) {
				echo '<meta name="description" content="' . esc_attr( html_entity_decode( $seo['desc'] ) ) . '">' . "\n";
			}
			foreach ( (array) ( isset( $seo['ld'] ) ? $seo['ld'] : array() ) as $ld ) {
				echo '<script type="application/ld+json">' . $ld . '</script>' . "\n";
			}
			// Product, solution and integrations pages: FAQPage schema is built from the same data as the on-page FAQ.
			if ( in_array( $key, array( 'product', 'solution', 'integrations' ), true ) ) {
				$items = array();
				foreach ( za_page_faqs() as $f ) {
					$items[] = array(
						'@type'          => 'Question',
						'name'           => html_entity_decode( wp_strip_all_tags( $f[0] ), ENT_QUOTES, 'UTF-8' ),
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => html_entity_decode( wp_strip_all_tags( $f[1] ), ENT_QUOTES, 'UTF-8' ),
						),
					);
				}
				if ( $items ) {
					echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
				}
			}
		}
		if ( isset( $meta[ $key ] ) ) {
			echo '<meta name="description" content="' . esc_attr( $meta[ $key ]['desc'] ) . '">' . "\n";
		}
		echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	},
	1
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory();
		$uri = get_template_directory_uri();
		$ver = function ( $rel ) use ( $dir ) {
			$file = $dir . '/' . $rel;
			return file_exists( $file ) ? filemtime( $file ) : null;
		};
		$key = za_page_key();

		// WordPress block styles are not used by this theme and would fight the design.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );

		wp_enqueue_style( 'za-font', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'za-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), null );
		wp_enqueue_style( 'za-home', $uri . '/assets/css/homepage.css', array( 'za-bootstrap', 'za-font' ), $ver( 'assets/css/homepage.css' ) );

		if ( is_404() ) {
			wp_enqueue_style( 'za-404', $uri . '/assets/css/404.css', array( 'za-home' ), $ver( 'assets/css/404.css' ) );
		}

		if ( 'about' === $key ) {
			wp_enqueue_style( 'za-about', $uri . '/assets/css/about.css', array( 'za-home' ), $ver( 'assets/css/about.css' ) );
			wp_enqueue_script( 'za-about', $uri . '/assets/js/about.js', array(), $ver( 'assets/js/about.js' ), true );
		}

		if ( 'signup' === $key ) {
			$js = za_signup_form();
			$js = file_exists( $dir . '/assets/js/signup/' . $js . '.js' ) ? $js : 'signup';
			wp_enqueue_style( 'za-product', $uri . '/assets/css/product.css', array( 'za-home' ), $ver( 'assets/css/product.css' ) );
			wp_enqueue_style( 'za-contact', $uri . '/assets/css/contact.css', array( 'za-product' ), $ver( 'assets/css/contact.css' ) );
			wp_enqueue_script( 'za-product', $uri . '/assets/js/product.js', array(), $ver( 'assets/js/product.js' ), true );
			wp_enqueue_script( 'za-jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js', array(), null, true );
			wp_enqueue_script( 'za-signup', $uri . '/assets/js/signup/' . $js . '.js', array( 'za-jquery' ), $ver( 'assets/js/signup/' . $js . '.js' ), true );
			wp_add_inline_script( 'za-signup', 'window.ZA_SIGNUP = ' . wp_json_encode( array( 'saveUrl' => rest_url( 'api/v1/save_fb_data' ), 'demoUrl' => rest_url( 'api/v1/save_fb_demo_data' ), 'logUrl' => rest_url( 'api/v1/log_error' ) ) ) . ';', 'before' );
		}

		if ( 'integrations' === $key ) {
			wp_enqueue_style( 'za-product', $uri . '/assets/css/product.css', array( 'za-home' ), $ver( 'assets/css/product.css' ) );
			wp_enqueue_script( 'za-product', $uri . '/assets/js/product.js', array(), $ver( 'assets/js/product.js' ), true );
		}

		if ( 'product' === $key || 'solution' === $key ) {
			wp_enqueue_style( 'za-product', $uri . '/assets/css/product.css', array( 'za-home' ), $ver( 'assets/css/product.css' ) );
			wp_enqueue_script( 'za-product', $uri . '/assets/js/product.js', array(), $ver( 'assets/js/product.js' ), true );
		}

		if ( 'product' === $key ) {
			wp_enqueue_style( 'za-all-products', $uri . '/assets/css/all-products.css', array( 'za-product' ), $ver( 'assets/css/all-products.css' ) );
			if ( is_page_template( 'products/template-ai-calls.php' ) ) {
				wp_enqueue_script( 'za-ai-calls', $uri . '/assets/js/ai-calls.js', array(), $ver( 'assets/js/ai-calls.js' ), true );
			}
		}

		if ( 'solution' === $key ) {
			// same order as the static pages
			$prev = 'za-product';
			foreach ( array( 'solutions', 'solution-modern', 'solutions-day', 'solutions-templates' ) as $css ) {
				wp_enqueue_style( 'za-' . $css, $uri . '/assets/css/' . $css . '.css', array( $prev ), $ver( 'assets/css/' . $css . '.css' ) );
				$prev = 'za-' . $css;
			}
			wp_enqueue_script( 'za-solution-modern', $uri . '/assets/js/solution-modern.js', array(), $ver( 'assets/js/solution-modern.js' ), true );
			wp_enqueue_script( 'za-solution-aicalls', $uri . '/assets/js/solution-aicalls.js', array(), $ver( 'assets/js/solution-aicalls.js' ), true );
		}

		if ( 'docs' === $key ) {
			wp_enqueue_style( 'za-docs', $uri . '/assets/css/docs.css', array( 'za-home' ), $ver( 'assets/css/docs.css' ) );
		}

		if ( 'apidoc' === $key ) {
			wp_enqueue_style( 'za-product', $uri . '/assets/css/product.css', array( 'za-home' ), $ver( 'assets/css/product.css' ) );
			wp_enqueue_style( 'za-api-doc', $uri . '/assets/css/api-doc.css', array( 'za-product' ), $ver( 'assets/css/api-doc.css' ) );
			wp_enqueue_script( 'za-product', $uri . '/assets/js/product.js', array(), $ver( 'assets/js/product.js' ), true );
		}

		if ( 'contact' === $key ) {
			wp_enqueue_style( 'za-product', $uri . '/assets/css/product.css', array( 'za-home' ), $ver( 'assets/css/product.css' ) );
			wp_enqueue_style( 'za-contact', $uri . '/assets/css/contact.css', array( 'za-product' ), $ver( 'assets/css/contact.css' ) );
			wp_enqueue_script( 'za-product', $uri . '/assets/js/product.js', array(), $ver( 'assets/js/product.js' ), true );
		}

		if ( 'pricing' === $key ) {
			wp_enqueue_style( 'za-pricing', $uri . '/assets/css/pricing.css', array( 'za-home' ), $ver( 'assets/css/pricing.css' ) );
			wp_enqueue_script( 'za-pricing', $uri . '/assets/js/pricing.js', array(), $ver( 'assets/js/pricing.js' ), true );
		}

		if ( 'qr' === $key || 'link' === $key ) {
			wp_enqueue_style( 'za-tools', $uri . '/assets/css/tools.css', array( 'za-home' ), $ver( 'assets/css/tools.css' ) );
			wp_enqueue_script( 'za-product', $uri . '/assets/js/product.js', array(), $ver( 'assets/js/product.js' ), true );
			wp_enqueue_script( 'za-qrcode', 'https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js', array(), null, true );
			wp_enqueue_script( 'za-tools', $uri . '/assets/js/tools.js', array( 'za-qrcode' ), $ver( 'assets/js/tools.js' ), true );
		}

		if ( 'legal' === $key ) {
			wp_enqueue_style( 'za-product', $uri . '/assets/css/product.css', array( 'za-home' ), $ver( 'assets/css/product.css' ) );
			wp_enqueue_style( 'za-legal', $uri . '/assets/css/legal.css', array( 'za-product' ), $ver( 'assets/css/legal.css' ) );
			wp_enqueue_script( 'za-product', $uri . '/assets/js/product.js', array(), $ver( 'assets/js/product.js' ), true );
		}

		if ( 'home' === $key ) {
			wp_enqueue_script( 'za-ai-voice', $uri . '/assets/js/ai-voice.js', array(), $ver( 'assets/js/ai-voice.js' ), true );
			wp_add_inline_script( 'za-ai-voice', 'window.ZA = ' . wp_json_encode( array( 'themeUrl' => $uri ) ) . ';', 'before' );
			wp_enqueue_script( 'za-main', $uri . '/assets/js/main.js', array( 'za-ai-voice' ), $ver( 'assets/js/main.js' ), true );
		}
	},
	20
);

/**
 * Custom post types. To add a new one, just add an entry here.
 * Key = post type name (max 20 chars). Optional 'taxonomy' => array( 'name' => ..., 'label' => ..., 'slug' => ... ).
 */
function za_custom_post_types() {
	return array(
		'integration' => array(
			'singular' => 'Integration',
			'plural'   => 'Integrations',
			'slug'     => 'integrations',
			'icon'     => 'dashicons-admin-plugins',
			'position' => 20,
			'taxonomy' => array(
				'name'     => 'integration_category',
				'singular' => 'Integration Category',
				'plural'   => 'Integration Categories',
				'slug'     => 'integration-category',
				'terms'    => array(
					'ecommerce'  => 'E-commerce',
					'payments'   => 'Payments & accounting',
					'shipping'   => 'Shipping',
					'automation' => 'Automation & productivity',
				),
			),
			'has_archive' => false,
		),
		'blue_tick'   => array(
			'singular' => 'Blue Tick',
			'plural'   => 'Blue Ticks',
			'slug'     => 'blue-tick',
			'icon'     => 'dashicons-yes-alt',
			'position' => 21,
			'taxonomy' => array(
				'name'     => 'blue_tick_industry',
				'singular' => 'Industry',
				'plural'   => 'Industries',
				'slug'     => 'blue-tick-industry',
				'terms'    => array(
					'real-estate'       => 'Real estate',
					'd2c-ecommerce'     => 'D2C & e-commerce',
					'education'         => 'Education & coaching',
					'healthcare'        => 'Clinics & hospitals',
					'manufacturing-b2b' => 'Manufacturing & B2B',
					'travel'            => 'Travel & tours',
					'restaurants'       => 'Restaurants & cafés',
					'jewellery-retail'  => 'Jewellery & retail',
				),
			),
		),
		'tutorial'    => array(
			'singular' => 'Tutorial',
			'plural'   => 'Tutorials',
			'slug'     => 'tutorials',
			'icon'     => 'dashicons-welcome-learn-more',
			'position' => 23,
			'taxonomy' => array(
				'name'     => 'tutorial_category',
				'singular' => 'Tutorial Category',
				'plural'   => 'Tutorial Categories',
				'slug'     => 'tutorial-category',
				'terms'    => array( 'Case Study', 'Knowledge Center' ),
			),
		),
		'team'        => array(
			'singular' => 'Team Member',
			'plural'   => 'Our Team',
			'slug'     => 'team',
			'icon'     => 'dashicons-groups',
			'position' => 22,
			'taxonomy' => array(
				'name'     => 'team_category',
				'singular' => 'Team Category',
				'plural'   => 'Team Categories',
				'slug'     => 'team-category',
				'terms'    => array( 'Team Member', 'CEO' ),
			),
		),
	);
}

add_action(
	'init',
	function () {
		foreach ( za_custom_post_types() as $type => $cfg ) {
			$s = $cfg['singular'];
			$p = $cfg['plural'];

			register_post_type(
				$type,
				array(
					'labels'        => array(
						'name'               => $p,
						'singular_name'      => $s,
						'add_new'            => 'Add New',
						'add_new_item'       => "Add New $s",
						'edit_item'          => "Edit $s",
						'new_item'           => "New $s",
						'view_item'          => "View $s",
						'view_items'         => "View $p",
						'search_items'       => "Search $p",
						'not_found'          => 'No ' . strtolower( $p ) . ' found',
						'not_found_in_trash' => 'No ' . strtolower( $p ) . ' found in Trash',
						'all_items'          => "All $p",
						'menu_name'          => $p,
					),
					'public'        => true,
					'has_archive'   => isset( $cfg['has_archive'] ) ? $cfg['has_archive'] : $cfg['slug'],
					'rewrite'       => array(
						'slug'       => $cfg['slug'],
						'with_front' => false,
					),
					'menu_icon'     => isset( $cfg['icon'] ) ? $cfg['icon'] : 'dashicons-admin-post',
					'menu_position' => isset( $cfg['position'] ) ? $cfg['position'] : 25,
					'show_in_rest'  => true,
					'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ),
				)
			);

			if ( ! empty( $cfg['taxonomy'] ) ) {
				$t = $cfg['taxonomy'];
				register_taxonomy(
					$t['name'],
					$type,
					array(
						'labels'            => array(
							'name'          => $t['plural'],
							'singular_name' => $t['singular'],
							'menu_name'     => 'Categories',
							'add_new_item'  => 'Add New Category',
							'edit_item'     => 'Edit Category',
							'search_items'  => 'Search Categories',
							'all_items'     => 'All Categories',
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_in_rest'      => true,
						'show_admin_column' => true,
						'rewrite'           => array(
							'slug'       => $t['slug'],
							'with_front' => false,
						),
					)
				);

					// Default categories (created once, only if missing).
					if ( ! empty( $t['terms'] ) ) {
						foreach ( $t['terms'] as $term_slug => $term_name ) {
							if ( ! term_exists( $term_name, $t['name'] ) ) {
								wp_insert_term( $term_name, $t['name'], is_string( $term_slug ) ? array( 'slug' => $term_slug ) : array() );
							}
						}
					}
				}
			}
		}
);

add_action(
	'after_switch_theme',
	function () {
		flush_rewrite_rules();
	}
);

// Not needed for this theme.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/** Highlights the last word of a page title in green, like the static site's "Privacy <span class="hl">Policy</span>". */
function za_hl_title( $title ) {
	$words = explode( ' ', trim( $title ) );
	$last  = array_pop( $words );
	return ( $words ? esc_html( implode( ' ', $words ) ) . ' ' : '' ) . '<span class="hl">' . esc_html( $last ) . '</span>';
}

/** Meta description for legal pages: the page excerpt. */
add_action(
	'wp_head',
	function () {
		if ( 'legal' === za_page_key() && has_excerpt() ) {
			echo '<meta name="description" content="' . esc_attr( get_the_excerpt() ) . '">' . "\n";
		}
	},
	2
);

/** Signup pages: head tags (description, noindex). */

add_action(
	'wp_head',
	function () {
		if ( 'signup' === za_page_key() ) {
			echo '<meta name="description" content="Create your 11za WhatsApp Business API account. Enter your business details and connect your WhatsApp Business Account with Facebook.">' . "\n";
			echo '<meta name="robots" content="noindex, follow">' . "\n";
		}
	},
	2
);
/** API doc pages: meta description from the "doc_description" custom field (falls back to the excerpt). */
add_action(
	'wp_head',
	function () {
		if ( 'apidoc' === za_page_key() ) {
			$d = get_post_meta( get_queried_object_id(), 'doc_description', true );
			$d = $d ? $d : ( has_excerpt() ? get_the_excerpt() : '' );
			if ( $d ) {
				echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
			}
		}
	},
	2
);

/** Header / mobile navigation from Appearance > Menus. */
require_once get_template_directory() . '/inc/nav-walker.php';

/** Contact form -> WhatsApp lead message (token lives in wp-config.php). */
require_once get_template_directory() . "/inc/contact-whatsapp.php";

/** Contact form spam filter. */
require_once get_template_directory() . '/inc/contact-spam.php';


/** 301 redirects from the old site's page addresses. */
require_once get_template_directory() . '/inc/redirects.php';

/** SVG uploads (admins only) and favicon / Bing verification tag. */
require_once get_template_directory() . '/inc/site-extras.php';

// ******************************************************************* custom functions *************************************************************************************************
// Copied unchanged from the old theme's functions.php: one Contact Form 7 submission per email address.
add_action('wpcf7_before_send_mail', 'prevent_duplicate_cf7_submission');

function prevent_duplicate_cf7_submission($contact_form) {

    $submission = WPCF7_Submission::get_instance();

    if ($submission) {

        $posted_data = $submission->get_posted_data();
        $email = sanitize_email($posted_data['email']);

        global $wpdb;
        $table = $wpdb->prefix . 'cf7_email_log';

        // Create table if not exists
        $wpdb->query("CREATE TABLE IF NOT EXISTS $table (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        // Check if email already exists
        $exists = $wpdb->get_var(
            $wpdb->prepare("SELECT id FROM $table WHERE email = %s", $email)
        );

        if ($exists) {
            // Old line: $submission->skip_mail = true;
            // Contact Form 7 made skip_mail private (the old site's 6.1.7 and this site's 6.2.5), so assigning it is a
            // fatal error. This is the supported way to get the same result: skip sending the mails.
            add_filter('wpcf7_skip_mail', '__return_true');
            return;
        }

        // Insert email if first time
        $wpdb->insert($table, [
            'email' => $email
        ]);
    }
}


// ******************************************************************* custom functions *************************************************************************************************
// Signup form code: copied from the old theme's functions.php (same function names, same tables, same routes, same admin list).
// ---- helpers added while moving the old code over (the rest of this section is the old code) -------------------------
/**
 * Database connection used by the signup list. The old code opened a second connection with the database user and
 * password typed into the theme. Now: the site's own connection. Only if ZA_SIGNUP_DB_USER / _PASSWORD / _NAME
 * (and optionally _HOST) are defined in wp-config.php is a separate connection made, so no secret lives in the theme.
 */
function za_signup_db() {
    global $wpdb;
    if (defined('ZA_SIGNUP_DB_USER') && defined('ZA_SIGNUP_DB_PASSWORD') && defined('ZA_SIGNUP_DB_NAME')) {
        return new wpdb(ZA_SIGNUP_DB_USER, ZA_SIGNUP_DB_PASSWORD, ZA_SIGNUP_DB_NAME, defined('ZA_SIGNUP_DB_HOST') ? ZA_SIGNUP_DB_HOST : 'localhost');
    }
    return $wpdb;
}

/**
 * Signup table names: the site's table prefix + signup_form / signup_demo_form.
 * Live prefix is "ooza_" (so ooza_signup_form, which is what the old code spelled out); local is "wp_" (wp_signup_form).
 */
function za_signup_table($demo = false) {
    global $wpdb;
    return $wpdb->prefix . ($demo ? 'signup_demo_form' : 'signup_form');
}

/**
 * The tables are created by hand on the old server. CREATE TABLE IF NOT EXISTS leaves existing tables untouched and
 * only creates missing ones (fresh database / local copy). It is checked by looking for the tables themselves, so a
 * setting copied along with a database export can never hide a missing table.
 */
function za_signup_create_tables() {
    global $wpdb;
    $charset = $wpdb->get_charset_collate();
    $t1 = za_signup_table();
    $t2 = za_signup_table(true);
    $wpdb->query("CREATE TABLE IF NOT EXISTS $t1 (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        randomno varchar(40) NOT NULL DEFAULT '',
        type varchar(100) NOT NULL DEFAULT '11za',
        form_data longtext NOT NULL,
        created_at datetime DEFAULT NULL,
        updated_at datetime DEFAULT NULL,
        PRIMARY KEY  (id),
        KEY randomno (randomno)
    ) $charset");
    $wpdb->query("CREATE TABLE IF NOT EXISTS $t2 (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        randomno varchar(40) NOT NULL DEFAULT '',
        type varchar(100) NOT NULL DEFAULT '11za',
        form_data longtext NOT NULL,
        message text,
        error longtext,
        created_at datetime DEFAULT NULL,
        updated_at datetime DEFAULT NULL,
        PRIMARY KEY  (id),
        KEY randomno (randomno)
    ) $charset");
}
function za_signup_tables_missing() {
    global $wpdb;
    return !$wpdb->get_var("SHOW TABLES LIKE '" . esc_sql(za_signup_table()) . "'") || !$wpdb->get_var("SHOW TABLES LIKE '" . esc_sql(za_signup_table(true)) . "'");
}
add_action('after_switch_theme', 'za_signup_create_tables');
add_action('admin_init', function () { if (za_signup_tables_missing()) { za_signup_create_tables(); } });
add_action('rest_api_init', function () { if (za_signup_tables_missing()) { za_signup_create_tables(); } });

// custom function to store signup form data to DB
function handle_fb_data_save() {
    header("Content-Type: application/json");
    
    $inputJSON = file_get_contents('php://input');
	$data = json_decode($inputJSON, true);
	
    if (!empty($data)) {
        global $wpdb;
        $log_entry = $data;

        $randomNo = !empty($log_entry['randomNo']) ? sanitize_text_field($log_entry['randomNo']) : "";
        $dataObjToSend = !empty($log_entry['dataObjToSend']) ? json_encode($log_entry['dataObjToSend']) : '{}';
        $currentTime = current_time('mysql');
        
        $existing_record = $wpdb->get_var($wpdb->prepare("SELECT randomno FROM " . za_signup_table() . " WHERE randomno = %s",$randomNo));
        
        if($existing_record){
            $updated = $wpdb->update(
            za_signup_table(),
            array(
                'randomno' => $randomNo,
                'type'=> isset($log_entry['dataObjToSend']) && is_array($log_entry['dataObjToSend']) && isset($log_entry['dataObjToSend']['hiddenvalue']) ? sanitize_text_field($log_entry['dataObjToSend']['hiddenvalue']) : "11za",
                'form_data' => $dataObjToSend,
                'updated_at' => $currentTime
            ),
            array('randomno' => $randomNo),
            array('%s', '%s'),
            array('%s')
        );

        if ($updated !== false) {
            echo json_encode(array(
                'data' => 1,
                'status' => 200,
                'message' => 'Data updated successfully'
            ));
        } else {
            echo json_encode(array(
                'data' => 0,
                'message' => 'Failed to update data',
                'error'   => $wpdb->last_error
            ));
        }
        
        }else{
            $wpdb->insert(
                za_signup_table(),
                array(
                    'randomno' => $log_entry['randomNo'],
                    'type'=> isset($log_entry['dataObjToSend']) && is_array($log_entry['dataObjToSend']) && isset($log_entry['dataObjToSend']['hiddenvalue']) ? sanitize_text_field($log_entry['dataObjToSend']['hiddenvalue']) : "11za",
                    'form_data' => $dataObjToSend,
                    'created_at' => current_time('mysql')
                )
            );
    
            if ($wpdb->insert_id) {
                echo json_encode(array(
            		'data' => $log_entry['randomNo'],
            		'status'=> 200,
            		'message' => 'Data saved successfully'
            	));
            } else {
                echo json_encode(array(
            		'data' => 0,
            		'message' => 'Failed to save data',
            		'error'   => $wpdb->last_error
            	));
            }
        }
    
    } else {
        echo json_encode(array(
    		'data' => 0,
    		'message' => 'No data received'
    	));
    }
}
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/save_fb_data', array(
        'methods' => 'POST',
        'callback' => 'handle_fb_data_save',
        'permission_callback' => '__return_true'
    ));
});

// custom function to display signup form data to admin panel
class Custom_Data_List_Table extends WP_List_Table {

    function __construct() {
        parent::__construct([
            'singular' => 'custom_data',
            'plural'   => 'custom_data',
            'ajax'     => false
        ]);
    }

    function get_columns() {
        return [
            // 'cb'        => '<input type="checkbox" />',
            'id'        => 'ID',
            'randomno'  => 'Random No',
            'type'      => 'Type',
            'form_data' => 'Form Data',
            'date'      => 'Date Added'
        ];
    }
    
    function column_default($item, $column_name) {
        switch ($column_name) {
            case 'id':
            case 'randomno':
            case 'type':
            case 'form_data':
            case 'date':
                return isset($item[$column_name]) ? esc_html($item[$column_name]) : '';
            default:
                return "No Value";
        }
    }

    // function column_cb($item) {
    //     return sprintf('<input type="checkbox" name="id[]" value="%s" />', $item['id']);
    // }

    function column_id($item) {
        return $item['id'];
    }

    function column_type($item) {
        return esc_html($item['type']);
    }
    
    function column_randomno($item) {
        return esc_html($item['randomno']);
    }

    function column_form_data($item) {
        return '<pre style="overflow-x: auto;background: #e5e5e5;padding: 12px;border-radius: 15px;">' . esc_html(json_encode(json_decode($item['form_data']), JSON_PRETTY_PRINT)) . '</pre>';
    }

    function column_date($item) {
        return date('Y-m-d H:i:s', strtotime($item['created_at']));
    }

    function prepare_items() {
        global $wpdb;
        $external_db = za_signup_db();
        $table_prefix = $wpdb->prefix;
        $table_name = $table_prefix . 'signup_form';

        $per_page = 10;
        $current_page = $this->get_pagenum();
        $offset = ($current_page - 1) * $per_page;

        $search_query = '';
        if (!empty($_REQUEST['s'])) {
            $search_term = esc_sql($_REQUEST['s']);
            $search_query = "WHERE form_data LIKE '%$search_term%' OR type LIKE '%$search_term%'";
        }

        $filter_query = '';
        if (!empty($_REQUEST['filter_type'])) {
            $filter_type = esc_sql($_REQUEST['filter_type']);
            $filter_query = empty($search_query) ? "WHERE type = '$filter_type'" : "AND type = '$filter_type'";
        }

        $query = "SELECT * FROM $table_name $search_query $filter_query ORDER BY id DESC LIMIT $offset, $per_page";
        $this->items = $external_db->get_results($query, ARRAY_A);

        $total_items = $external_db->get_var("SELECT COUNT(*) FROM $table_name $search_query $filter_query");
        $this->_column_headers = [$this->get_columns(), [], []];

        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $per_page,
            'total_pages' => ceil($total_items / $per_page)
        ]);
    }
}

function signup_form_listing_page() {
    $table = new Custom_Data_List_Table();
    $table->prepare_items();
    ?>

    <div class="wrap">
        <h1 class="wp-heading-inline">Signup Form Listing</h1>

        <form method="get">
            <input type="hidden" name="page" value="signup-form-listing" />
            <label for="filter_type">Filter by Type: </label>
            <select name="filter_type">
                <option value="">All</option>
                <option value="11za" <?php selected($_GET['filter_type'] ?? '', '11za'); ?>>11za</option>
                <option value="vastra" <?php selected($_GET['filter_type'] ?? '', 'vastra'); ?>>Vastra</option>
                <option value="bulkyMarketing" <?php selected($_GET['filter_type'] ?? '', 'bulkyMarketing'); ?>>Bulky Marketing</option>
                <option value="hisabKitab" <?php selected($_GET['filter_type'] ?? '', 'hisabKitab'); ?>>Hisab Kitab</option>
                <option value="jiyaninfosoft" <?php selected($_GET['filter_type'] ?? '', 'jiyaninfosoft'); ?>>Jiyan Infosoft</option>
                <option value="stunningworks" <?php selected($_GET['filter_type'] ?? '', 'stunningworks'); ?>>Stunning Works</option>
                <option value="unfoldcro" <?php selected($_GET['filter_type'] ?? '', 'unfoldcro'); ?>>UnfoldCRO</option>
            </select>
            <input type="text" name="s" value="<?php echo esc_attr($_GET['s'] ?? ''); ?>" placeholder="Search Data" />
            <input type="submit" class="button button-primary" value="Filter">
        </form>

        <form method="post">
            <?php $table->display(); ?>
        </form>
    </div>

    <?php
}
add_action('admin_menu', function() {
    add_menu_page('Signup Form Listing', 'Signup Form Listing', 'manage_options', 'signup-form-listing', 'signup_form_listing_page');
});

// custom function to log error data to admin panel
function log_error_in_entry($randomNo, $message, $errorDetails) {
    global $wpdb;

    $wpdb->update(
        za_signup_table(true),
        array(
            'message' => $message,
            'error' => $errorDetails
        ),
        array('randomno' => $randomNo),
        array('%s', '%s'),
        array('%s')
    );
}
function handle_fb_data_demo_save() {
    header("Content-Type: application/json");
    
    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);
	
    if (!empty($data)) {
        global $wpdb;
        $log_entry = $data;
        $randomNo = !empty($data['randomNo']) ? sanitize_text_field($data['randomNo']) : "";
        $dataObjToSend = !empty($data['dataObjToSend']) ? json_encode($data['dataObjToSend'], JSON_UNESCAPED_UNICODE) : '{}';
        $currentTime = current_time('mysql');
        
        $existing_record = $wpdb->get_var($wpdb->prepare("SELECT randomno FROM " . za_signup_table(true) . " WHERE randomno = %s",$randomNo));
        if($existing_record){
            $updated = $wpdb->update(
                za_signup_table(true),
                array(
                    'type'=> isset($data['dataObjToSend']) && is_array($data['dataObjToSend']) && isset($data['dataObjToSend']['hiddenvalue']) ? sanitize_text_field($data['dataObjToSend']['hiddenvalue']) : "11za",
                    'form_data' => $dataObjToSend,
                    'updated_at' => $currentTime
                ),
                array('randomno' => $randomNo),
                array('%s', '%s', '%s'),
                array('%s')
            );

            if ($updated !== false) {
                echo json_encode(array(
                    'data' => 1,
                    'status' => 200,
                    'message' => 'Data updated successfully'
                ));
            } else {
                log_error_in_entry($randomNo, 'Failed to update data', $wpdb->last_error);
                echo json_encode(array(
                    'data' => 0,
                    'message' => 'Failed to update data',
                    'error' => $wpdb->last_error
                ));
            }
        
        }else{
            $inserted = $wpdb->insert(
                za_signup_table(true),
                array(
                    'type'=> isset($data['dataObjToSend']) && is_array($data['dataObjToSend']) && isset($data['dataObjToSend']['hiddenvalue']) ? sanitize_text_field($data['dataObjToSend']['hiddenvalue']) : "11za",
                    'randomno' => $randomNo,
                    'form_data' => $dataObjToSend,
                    'message' => '',
                    'error' => '',
                    'created_at' => $currentTime
                )
            );

            if ($inserted) {
                echo json_encode(array(
                    'data' => $randomNo,
                    'status' => 200,
                    'message' => 'Data saved successfully'
                ));
            } else {
                log_error_in_entry($randomNo, 'Failed to save data', $wpdb->last_error);
                echo json_encode(array(
                    'data' => 0,
                    'message' => 'Failed to save data',
                    'error' => $wpdb->last_error
                ));
            }
        }
    
    } else {
        echo json_encode(array(
    		'data' => 0,
    		'message' => 'No data received'
    	));
    }
}
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/save_fb_demo_data', array(
        'methods' => 'POST',
        'callback' => 'handle_fb_data_demo_save',
        'permission_callback' => '__return_true'
    ));
});
function handle_log_error(WP_REST_Request $request) {
    global $wpdb;
    $params = $request->get_json_params();

    $randomNo = isset($params['randomNo']) ? sanitize_text_field($params['randomNo']) : '';
    $message = isset($params['message']) ? sanitize_text_field($params['message']) : '';
    $error = isset($params['error']) ? sanitize_textarea_field($params['error']) : '';

    if (!$randomNo) {
        return new WP_REST_Response(['status' => 400, 'message' => 'randomNo is required'], 400);
    }

    log_error_in_entry($randomNo, $message, $error);

    return new WP_REST_Response(['status' => 200, 'message' => 'Error logged successfully'], 200);
}
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/log_error', array(
        'methods' => 'POST',
        'callback' => 'handle_log_error',
        'permission_callback' => '__return_true'
    ));
});
// ******************************************************************* custom functions *************************************************************************************************

/**
 * URL of the first published page that uses the given page template
 * (e.g. 'products/template-shopify.php'). Falls back to $fallback path.
 */
function za_url_by_template( $template, $fallback = '/' ) {
	$pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_wp_page_template',
		'meta_value'     => $template,
	) );
	return $pages ? get_permalink( $pages[0] ) : home_url( $fallback );
}

