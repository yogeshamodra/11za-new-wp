<?php
/**
 * Header navigation from Appearance > Menus.
 *
 * Header menu structure
 *  - top-level item, no children  -> plain link (e.g. Pricing, Log in)
 *  - top-level item with children -> dropdown button + panel
 *      * panel heading   = the top item's "Title Attribute" (falls back to its title)
 *      * panel width     = CSS class "panel-one" (single column) / default two columns; add "panel-right" to align right
 *  - child item                   -> icon + title + description
 *      * description     = the item's "Description" field (Screen Options > Description)
 *      * icon            = CSS class "icon-<key>" (keys in inc/nav-icons.php), e.g. icon-shared-team-inbox
 *  - CSS class "badge-new" on any item adds the green NEW badge; "login" / "ai" style a top-level link.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/nav-icons.php';

/**
 * Link attributes from the menu item's own settings (Appearance > Menus):
 * "Open link in a new tab" -> target="_blank" rel="noopener", plus any "Link Relationship (XFN)" value.
 */
function za_nav_link_attrs( $item ) {
	$attrs = '';
	$rel   = array_filter( array_map( 'trim', explode( ' ', (string) $item->xfn ) ) );
	if ( '_blank' === $item->target ) {
		$attrs .= ' target="_blank"';
		$rel[]  = 'noopener';
	}
	$rel = array_unique( $rel );
	if ( $rel ) {
		$attrs .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
	}
	return $attrs;
}

class ZA_Header_Walker extends Walker_Nav_Menu {

	private $heading = '';
	private $opened  = array();

	private function has( $item, $class ) {
		return in_array( $class, (array) $item->classes, true );
	}

	private function badge( $item ) {
		return $this->has( $item, 'badge-new' ) ? ' <span class="new">NEW</span>' : '';
	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<div class="panel ' . esc_attr( $this->panel_class ) . '"><h4>' . esc_html( $this->heading ) . '</h4>';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</div>';
	}

	private $panel_class = 'two';

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$title = esc_html( $item->title );
		$url   = ! empty( $item->url ) ? esc_url( $item->url ) : '#';
		$extra = array_diff( (array) $item->classes, array( '', 'menu-item', 'menu-item-type-custom', 'menu-item-type-post_type', 'menu-item-object-custom', 'menu-item-object-page', 'menu-item-has-children', 'current-menu-item', 'current_page_item', 'current-menu-ancestor', 'current-menu-parent' ) );

		if ( 0 === $depth ) {
			if ( $this->has_children ) {
				$this->opened[ $item->ID ] = true;
				$this->heading     = $item->attr_title ? $item->attr_title : $item->title;
				$this->panel_class = $this->has( $item, 'panel-one' ) ? 'one' : 'two';
				if ( $this->has( $item, 'panel-right' ) ) {
					$this->panel_class .= ' right';
				}
				$output .= '<div class="dd"><button type="button" aria-haspopup="true">' . $title . ' <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>';
			} else {
				$cls     = array_intersect( $extra, array( 'ai', 'login' ) );
				$output .= '<a' . ( $cls ? ' class="' . esc_attr( implode( ' ', $cls ) ) . '"' : '' ) . ' href="' . $url . '"' . za_nav_link_attrs( $item ) . '>' . $title . $this->badge( $item ) . '</a>';
			}
			return;
		}

		// dropdown entry
		$icons = za_nav_icons();
		$icon  = '';
		foreach ( $extra as $c ) {
			if ( 0 === strpos( $c, 'icon-' ) && isset( $icons[ substr( $c, 5 ) ] ) ) {
				$icon = $icons[ substr( $c, 5 ) ];
				break;
			}
		}
		if ( '' === $icon ) {
			$icon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle></svg>';
		}
		$desc    = $item->description ? '<span>' . esc_html( $item->description ) . '</span>' : '';
		$output .= '<a class="mi" href="' . $url . '"' . za_nav_link_attrs( $item ) . '><i>' . $icon . '</i><div><b>' . $title . $this->badge( $item ) . '</b>' . $desc . '</div></a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth && ! empty( $this->opened[ $item->ID ] ) ) {
			$output .= '</div>';
		}
	}
}

/**
 * Mobile menu: the same Header menu as desktop (Appearance > Menus > "Header menu").
 *  - top-level item with children -> tap-to-open section (<details>) listing its sub-items
 *  - top-level item without children -> plain link
 */
class ZA_Mobile_Walker extends Walker_Nav_Menu {

	private $opened = array();

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<div class="msub">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</div>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$url   = ! empty( $item->url ) ? esc_url( $item->url ) : '#';
		$new   = in_array( 'badge-new', (array) $item->classes, true ) ? ' <span class="new">NEW</span>' : '';
		$title = esc_html( $item->title );

		if ( 0 === $depth && $this->has_children ) {
			$this->opened[ $item->ID ] = true;
			$output .= '<details class="mdd"><summary><span>' . $title . '</span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></summary>';
			return;
		}
		if ( $depth > 0 ) {
			$output .= '<a class="msi" href="' . $url . '"' . za_nav_link_attrs( $item ) . '>' . $title . $new . '</a>';
			return;
		}
		$login   = in_array( 'login', (array) $item->classes, true ) ? ' class="login"' : '';
		$output .= '<a' . $login . ' href="' . $url . '"' . za_nav_link_attrs( $item ) . '>' . $title . $new . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth && ! empty( $this->opened[ $item->ID ] ) ) {
			$output .= '</details>';
		}
	}
}

add_action(
	'after_setup_theme',
	function () {
		register_nav_menus(
			array(
				'primary' => 'Header menu',
				'mobile'  => 'Mobile menu',
			)
		);
	}
);

/**
 * Footer columns: each top-level item is a column heading, its children are the links.
 * (Appearance > Menus > location "Footer menu (columns)")
 */
class ZA_Footer_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( 0 === $depth ) {
			$output .= '<div><h4>' . esc_html( $item->title ) . '</h4>';
			return;
		}
		$url     = ! empty( $item->url ) ? esc_url( $item->url ) : '#';
		$output .= '<a href="' . $url . '"' . za_nav_link_attrs( $item ) . '>' . esc_html( $item->title ) . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '</div>';
		}
	}
}

/** Plain list of links (footer cities row, legal links). */
class ZA_Links_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}
		$url     = ! empty( $item->url ) ? esc_url( $item->url ) : '#';
		$output .= '<a href="' . $url . '"' . za_nav_link_attrs( $item ) . '>' . esc_html( $item->title ) . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

add_action(
	'after_setup_theme',
	function () {
		register_nav_menus(
			array(
				'footer'        => 'Footer menu (columns)',
				'footer_cities' => 'Footer cities row',
				'footer_legal'  => 'Footer legal links',
			)
		);
	}
);
