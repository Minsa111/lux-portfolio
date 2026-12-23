<?php
/** Stylesheets and scripts of the Lux design, registered once even when several Lux plugins ask for them. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Assets {

	/** @var string handle prefix of the plugin that registered the real files */
	private static $owner = '';

	/** @var bool */
	private static $booted = false;

	/** Page-speed helpers around the files. Safe to call from every Lux plugin. */
	public static function boot() {
		if ( self::$booted ) {
			return;
		}
		self::$booted = true;
		add_action( 'wp_head', array( __CLASS__, 'head_js_flag' ), 1 );
		add_filter( 'wp_resource_hints', array( __CLASS__, 'font_hints' ), 10, 2 );
		add_filter( 'style_loader_tag', array( __CLASS__, 'async_fonts' ), 10, 2 );
	}

	/**
	 * Registers {prefix}-fonts, {prefix}-style, {prefix}-themes and {prefix}-script.
	 * A second Lux plugin gets the same handles as aliases of the first one's files.
	 */
	public static function register( $prefix, $js_strings = array() ) {
		if ( wp_style_is( $prefix . '-style', 'registered' ) ) {
			return;
		}
		if ( self::$owner && self::$owner !== $prefix ) {
			foreach ( array( 'fonts', 'style', 'themes' ) as $h ) {
				wp_register_style( $prefix . '-' . $h, false, array( self::$owner . '-' . $h ), null );
			}
			wp_register_script( $prefix . '-script', false, array( self::$owner . '-script' ), null, true );
			return;
		}
		self::$owner = $prefix;
		$ver         = Lux_Core_Loader::version();
		wp_register_style( $prefix . '-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Inter:wght@400;500&display=swap', array(), null );
		wp_register_style( $prefix . '-style', LUX_CORE_URL . 'assets/lux-style.css', array( $prefix . '-fonts' ), $ver );
		wp_register_style( $prefix . '-themes', LUX_CORE_URL . 'assets/lux-themes.css', array( $prefix . '-style' ), $ver );
		// Deferred: it no longer blocks the page (kept normal inside the Elementor editor).
		$in_editor = isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_register_script( $prefix . '-script', LUX_CORE_URL . 'assets/lux.js', array(), $ver, $in_editor ? true : array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_localize_script( $prefix . '-script', 'luxI18n', $js_strings );
	}

	public static function enqueue( $prefix ) {
		wp_enqueue_style( $prefix . '-style' );
		wp_enqueue_style( $prefix . '-themes' );
		wp_enqueue_script( $prefix . '-script' );
	}

	/** Media pickers and styles for the Lux admin screens. */
	public static function enqueue_admin( $prefix ) {
		wp_enqueue_media();
		wp_enqueue_style( $prefix . '-admin', LUX_CORE_URL . 'assets/admin.css', array(), Lux_Core_Loader::version() );
		wp_enqueue_script( $prefix . '-admin', LUX_CORE_URL . 'assets/admin.js', array( 'jquery' ), Lux_Core_Loader::version(), true );
	}

	/**
	 * Tells the page that JavaScript is on, before anything is drawn. Only then are the
	 * fade-in blocks hidden, so visitors never stare at an empty page while scripts load.
	 */
	public static function head_js_flag() {
		echo "<script>document.documentElement.classList.add('lux-js')</script>\n";
	}

	/** Connect to Google Fonts early… */
	public static function font_hints( $urls, $rel ) {
		if ( 'preconnect' === $rel ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	}

	/** …and load them without blocking the page (text shows at once, the font swaps in). */
	public static function async_fonts( $tag, $handle ) {
		if ( self::$owner . '-fonts' !== $handle || is_admin() ) {
			return $tag;
		}
		$async = preg_replace( '/media=([\'"])all\1/', 'media="print" onload="this.media=\'all\'"', $tag, 1 );
		return $async === $tag ? $tag : $async . '<noscript>' . trim( $tag ) . "</noscript>\n";
	}
}
