<?php
/**
 * Inline SVG icons (replace every emoji and symbol on the front end).
 * All icons are simple line drawings on a 24×24 grid that take the text colour.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Icon name => inner SVG markup. */
function luxport_icon_paths() {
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
		'plane'          => '<path d="M21 3L3 10.5l6.5 3L12.5 20z"/><path d="M9.5 13.5L21 3"/>',
	);
}

/** One icon as inline SVG. Unknown names fall back to "spark". */
function luxport_svg( $name, $class = '' ) {
	$paths = luxport_icon_paths();
	$inner = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['spark'];
	return '<svg class="lux-svg lux-svg-' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/** Choices for the Service "Icon" field. */
function luxport_service_icon_choices() {
	return array(
		'code'      => 'Code (web development)',
		'bolt'      => 'Lightning (speed)',
		'cart'      => 'Cart (online store)',
		'search'    => 'Magnifier (SEO)',
		'chart'     => 'Growth chart (marketing)',
		'megaphone' => 'Megaphone (ads)',
		'shield'    => 'Shield (security & care)',
		'globe'     => 'Globe',
		'spark'     => 'Spark',
	);
}

/** Turns a stored icon value (an icon name, or an emoji from older versions) into an icon name. */
function luxport_icon_key( $value, $fallback = 'spark' ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return $fallback;
	}
	if ( isset( luxport_icon_paths()[ $value ] ) ) {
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
function luxport_service_svg( $value ) {
	return luxport_svg( luxport_icon_key( $value ) );
}

/**
 * Icon for a contact channel or social network: the uploaded image when one is set in
 * Profile & Settings → Social links & footer, otherwise a simple built-in icon.
 */
function luxport_channel_icon( $network, $o = null ) {
	$o   = $o ? $o : luxport_get_settings();
	$map = array(
		'linkedin'  => array( 'linkedin_icon', 'briefcase' ),
		'github'    => array( 'github_icon', 'terminal' ),
		'instagram' => array( 'instagram_icon', 'camera' ),
		'whatsapp'  => array( 'whatsapp_icon', 'chat' ),
		'email'     => array( 'email_icon', 'mail' ),
		'other'     => array( 'other_icon', 'link' ),
	);
	$key = strtolower( $network );
	$row = isset( $map[ $key ] ) ? $map[ $key ] : $map['other'];
	$img = ! empty( $o[ $row[0] ] ) ? (int) $o[ $row[0] ] : 0;
	if ( $img ) {
		$html = wp_get_attachment_image( $img, 'thumbnail', false, array( 'class' => 'lux-soc-img', 'alt' => '', 'loading' => 'lazy', 'aria-hidden' => 'true' ) );
		if ( $html ) {
			return $html;
		}
	}
	return luxport_svg( $row[1] );
}
