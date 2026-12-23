<?php
/** Loaded once per request by Lux_Core_Loader, from the newest copy of Lux Core on the site. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUX_CORE_DIR', __DIR__ . '/' );
define( 'LUX_CORE_URL', plugin_dir_url( __FILE__ ) );

foreach ( array( 'lang', 'icons', 'html', 'assets', 'settings', 'appearance', 'form', 'site', 'updater' ) as $lux_core_part ) {
	require_once LUX_CORE_DIR . 'class-lux-core-' . $lux_core_part . '.php';
}
unset( $lux_core_part );
