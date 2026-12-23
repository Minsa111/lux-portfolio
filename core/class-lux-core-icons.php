<?php
/**
 * Inline SVG icons (replace every emoji and symbol on the front end).
 * All icons are simple line drawings on a 24×24 grid that take the text colour.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Icons {

	/** Icon name => inner SVG markup. */
	public static function paths() {
		return array(
			'arrow-right'    => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
			'arrow-up-right' => '<path d="M7 17L17 7"/><path d="M8 7h9v9"/>',
			'arrow-up'       => '<path d="M12 19V5"/><path d="M6 11l6-6 6 6"/>',
			'check'          => '<path d="M5 12.5l4.5 4.5L19 7"/>',
			'spark'          => '<path d="M12 3l2.1 6.9L21 12l-6.9 2.1L12 21l-2.1-6.9L3 12l6.9-2.1z"/>',
			'bolt'           => '<path d="M13 3L5 14h6l-1 7 8-11h-6z"/>',
			'code'           => '<path d="M8 8l-4 4 4 4"/><path d="M16 8l4 4-4 4"/><path d="M13.5 5l-3 14"/>',
			'search'         => '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4.2-4.2"/>',
			'chart'          => '<path d="M4 19h16"/><path d="M6 15l4-4 3 3 6-7"/><path d="M15 7h4v4"/>',
			'shield'         => '<path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6z"/><path d="M9 12l2 2 4-4"/>',
			'cart'           => '<circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M3 4h2l2.4 11h11.1l2-8H6.2"/>',
			'globe'          => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/>',
			'megaphone'      => '<path d="M4 10v4h3l7 4V6L7 10z"/><path d="M17.5 9a4 4 0 0 1 0 6"/>',
			'chat'           => '<path d="M5 19.5l1.2-3.6A8 8 0 1 1 9 18.6z"/><path d="M9 11h.01M12 11h.01M15 11h.01"/>',
			'mail'           => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>',
			'briefcase'      => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8.5 7V5.5A1.5 1.5 0 0 1 10 4h4a1.5 1.5 0 0 1 1.5 1.5V7"/><path d="M3 12.5h18"/>',
			'camera'         => '<path d="M4 8h3l1.8-2.5h6.4L17 8h3a1 1 0 0 1 1 1v9.5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13.5" r="3.4"/>',
			'terminal'       => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9l3 3-3 3"/><path d="M12.5 15H17"/>',
			'link'           => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
			'download'       => '<path d="M12 4v11"/><path d="M7 10.5l5 5 5-5"/><path d="M5 20h14"/>',
			'pin'            => '<path d="M12 21s-6.5-6-6.5-11a6.5 6.5 0 0 1 13 0c0 5-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
			'home'           => '<path d="M4 11l8-7 8 7"/><path d="M6 9.5V20h12V9.5"/><path d="M10 20v-5.5h4V20"/>',
			'store'          => '<path d="M4 9.5L5.5 4h13L20 9.5"/><path d="M4 9.5a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0 2.7 2.7 0 0 0 5.3 0"/><path d="M5.5 12.5V20h13v-7.5"/><path d="M10 20v-4h4v4"/>',
			'helmet'         => '<path d="M3 17.5h18"/><path d="M5 17.5V15a7 7 0 0 1 14 0v2.5"/><path d="M10 13V6.5h4V13"/>',
			'food'           => '<path d="M7 3v18"/><path d="M4 3v5a3 3 0 0 0 6 0V3"/><path d="M17 21v-7h-3V8c0-3 1.2-5 3-5z"/>',
			'medical'        => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M12 8v8"/><path d="M8 12h8"/>',
			'bed'            => '<path d="M3 5v14"/><path d="M3 16h18v3"/><path d="M21 16v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="1.8"/>',
			'dumbbell'       => '<path d="M8.5 12h7"/><path d="M6 7v10"/><path d="M8.5 6v12"/><path d="M15.5 6v12"/><path d="M18 7v10"/><path d="M3.5 10.5v3"/><path d="M20.5 10.5v3"/>',
			'factory'        => '<path d="M3 20h18V9l-5 3.5V9l-5 3.5V4H5z"/><path d="M8 16.5h.01M12 16.5h.01M16 16.5h.01"/>',
			'school'         => '<path d="M12 5L2.5 9.5 12 14l9.5-4.5z"/><path d="M6.5 11.5V16c1.5 1.5 3.5 2.200 5.5 2.200s4-.7 5.5-2.200v-4.5"/><path d="M21.5 9.5V15"/>',
			'users'          => '<circle cx="9" cy="8.5" r="3.2"/><path d="M3 19.5c0-3.300 2.700-5.500 6-5.500s6 2.200 6 5.500"/><path d="M15.500 5.600a3.200 3.200 0 0 1 0 5.800"/><path d="M17.500 14.400c2.100.700 3.500 2.600 3.500 5.100"/>',
			'building'       => '<rect x="5" y="3" width="14" height="18" rx="1.500"/><path d="M9 7.500h.01M12 7.500h.01M15 7.500h.01M9 11h.01M12 11h.01M15 11h.01"/><path d="M10 21v-4.500h4V21"/>',
			'award'          => '<circle cx="12" cy="9" r="5.500"/><path d="M8.500 13.500L7 21l5-2.800L17 21l-1.500-7.500"/>',
			'clock'          => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5.300l3.500 2"/>',
			'phone'          => '<path d="M6.500 3.500h3l1.500 4.500-2 1.500a12 12 0 0 0 5.500 5.500l1.500-2 4.500 1.500v3a2 2 0 0 1-2.200 2A17 17 0 0 1 4.500 5.700a2 2 0 0 1 2-2.200z"/>',
			'truck'          => '<path d="M2.500 6h11.500v10.500H2.500z"/><path d="M14 9.500h4l3.500 3.500v3.500H14z"/><circle cx="7" cy="18" r="1.900"/><circle cx="17.500" cy="18" r="1.900"/>',
			'wrench'         => '<path d="M20 7.200a5 5 0 0 1-6.700 5.500L7 19a2.100 2.100 0 0 1-3-3l6.300-6.300A5 5 0 0 1 15.800 3L13 5.800l.7 2.500 2.500.7z"/>',
			'leaf'           => '<path d="M5 19C4 10 9 4.500 20 4c.5 10-4.500 15.500-12.500 14.500"/><path d="M4 21c2-5 5-8.500 10-11"/>',
			'handshake'      => '<path d="M2.500 7.500l4-1.500 5.500 2 5.500-2 4 1.500v8l-3 .5"/><path d="M12 8l-3.500 3.500a1.500 1.500 0 0 0 2.200 2L13 12l5 4.500"/><path d="M5.500 15.500l5 4a1.800 1.800 0 0 0 2.300 0l4.700-3.500"/>',
			'plane'          => '<path d="M21 3L3 10.5l6.5 3L12.5 20z"/><path d="M9.5 13.5L21 3"/>',
		);
	}

	/** One icon as inline SVG. Unknown names fall back to "spark". */
	public static function svg( $name, $class = '' ) {
		$paths = self::paths();
		$inner = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['spark'];
		return '<svg class="lux-svg lux-svg-' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
	}

	/** Turns a stored icon value (an icon name, or an emoji from older versions) into an icon name. */
	public static function key( $value, $fallback = 'spark' ) {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return $fallback;
		}
		if ( isset( self::paths()[ $value ] ) ) {
			return $value;
		}
		$emoji = array(
			'⚡' => 'bolt',
			'🔍' => 'search',
			'🔎' => 'search',
			'📈' => 'chart',
			'📊' => 'chart',
			'🛡️' => 'shield',
			'🛡' => 'shield',
			'🛒' => 'cart',
			'💻' => 'code',
			'🌐' => 'globe',
			'📣' => 'megaphone',
			'📢' => 'megaphone',
		);
		return isset( $emoji[ $value ] ) ? $emoji[ $value ] : $fallback;
	}

	/** A service icon (from its stored value) as inline SVG. */
	public static function service_svg( $value ) {
		return self::svg( self::key( $value ) );
	}

	/** Choices for an "Icon" field. $keys limits the list. */
	public static function choices( $keys = array() ) {
		$all = array(
			'code'      => 'Code (web development)',
			'bolt'      => 'Lightning (speed)',
			'cart'      => 'Cart (online store)',
			'search'    => 'Magnifier (SEO)',
			'chart'     => 'Growth chart (marketing)',
			'megaphone' => 'Megaphone (ads)',
			'shield'    => 'Shield (security & care)',
			'globe'     => 'Globe',
			'spark'     => 'Spark',
			'users'     => 'People',
			'building'  => 'Office building',
			'award'     => 'Award',
			'clock'     => 'Clock',
			'phone'     => 'Phone',
			'truck'     => 'Truck (delivery)',
			'wrench'    => 'Wrench (repair)',
			'leaf'      => 'Leaf',
			'handshake' => 'Handshake',
			'briefcase' => 'Briefcase',
			'home'      => 'House',
			'store'     => 'Shop',
			'helmet'    => 'Helmet (construction)',
			'food'      => 'Food',
			'medical'   => 'Medical',
			'bed'       => 'Bed (hotel)',
			'dumbbell'  => 'Dumbbell (gym)',
			'factory'   => 'Factory',
			'school'    => 'School',
			'plane'     => 'Plane (travel)',
		);
		return $keys ? array_intersect_key( $all, array_flip( $keys ) ) : $all;
	}

	/**
	 * Icon for a contact channel or social network: the uploaded image ("{network}_icon" in
	 * the settings) when one is set, otherwise a simple built-in icon.
	 */
	public static function channel( $network, $o = array() ) {
		$map = array(
			'linkedin'  => 'briefcase',
			'github'    => 'terminal',
			'instagram' => 'camera',
			'whatsapp'  => 'chat',
			'email'     => 'mail',
			'phone'     => 'phone',
			'facebook'  => 'users',
			'tiktok'    => 'megaphone',
			'youtube'   => 'globe',
			'other'     => 'link',
		);
		$key = strtolower( $network );
		$key = isset( $map[ $key ] ) ? $key : 'other';
		$img = ! empty( $o[ $key . '_icon' ] ) ? (int) $o[ $key . '_icon' ] : 0;
		if ( $img ) {
			$html = wp_get_attachment_image( $img, 'thumbnail', false, array( 'class' => 'lux-soc-img', 'alt' => '', 'loading' => 'lazy', 'aria-hidden' => 'true' ) );
			if ( $html ) {
				return $html;
			}
		}
		return self::svg( $map[ $key ] );
	}

	/** Logo of a known tool: array( name, hex color, svg path ), or null. */
	public static function stack( $name ) {
		require_once LUX_CORE_DIR . 'stack-icons.php';
		return lux_core_stack_icon( $name );
	}
}
