<?php
/**
 * Lux Core: the design, settings screens, quote form and updater shared by every Lux plugin.
 *
 * Every Lux plugin ships its own copy of this folder. When a site runs more than one Lux
 * plugin, only the newest copy is loaded. That is why Lux Core must stay backward compatible:
 * an older plugin can run on a newer core. Add methods and options, never rename or remove them.
 *
 * In a plugin's main file:   require_once __DIR__ . '/core/lux-core.php';
 * Core classes are ready from "plugins_loaded" (priority 0 and later).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Lux_Core_Loader', false ) ) {
	final class Lux_Core_Loader {

		/** @var array version => folder */
		private static $copies = array();

		/** @var string the version in use, '' until one is loaded */
		private static $loaded = '';

		public static function register( $version, $dir ) {
			if ( ! isset( self::$copies[ $version ] ) ) {
				self::$copies[ $version ] = $dir;
			}
		}

		/** Loads the newest registered copy, once. */
		public static function load() {
			if ( self::$loaded || ! self::$copies ) {
				return;
			}
			uksort( self::$copies, 'version_compare' );
			$dir          = end( self::$copies );
			self::$loaded = (string) key( self::$copies );
			require_once $dir . '/bootstrap.php';
		}

		public static function version() {
			return self::$loaded;
		}
	}
	add_action( 'plugins_loaded', array( 'Lux_Core_Loader', 'load' ), -100 );
}

Lux_Core_Loader::register( '1.0.0', __DIR__ );

// Plugin activation includes the plugin after "plugins_loaded": load right away.
if ( did_action( 'plugins_loaded' ) ) {
	Lux_Core_Loader::load();
}
