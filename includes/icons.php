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
	return Lux_Core_Icons::paths();
}

/** One icon as inline SVG. Unknown names fall back to "spark". */
function luxport_svg( $name, $class = '' ) {
	return Lux_Core_Icons::svg( $name, $class );
}

/** Choices for the Service "Icon" field. */
function luxport_service_icon_choices() {
	return Lux_Core_Icons::choices( array( 'code', 'bolt', 'cart', 'search', 'chart', 'megaphone', 'shield', 'globe', 'spark' ) );
}

/** Turns a stored icon value (an icon name, or an emoji from older versions) into an icon name. */
function luxport_icon_key( $value, $fallback = 'spark' ) {
	return Lux_Core_Icons::key( $value, $fallback );
}

/** A service icon (from its stored value) as inline SVG. */
function luxport_service_svg( $value ) {
	return Lux_Core_Icons::service_svg( $value );
}

/**
 * Icon for a contact channel or social network: the uploaded image when one is set in
 * Profile & Settings → Social links & footer, otherwise a simple built-in icon.
 */
function luxport_channel_icon( $network, $o = null ) {
	return Lux_Core_Icons::channel( $network, $o ? $o : luxport_get_settings() );
}
