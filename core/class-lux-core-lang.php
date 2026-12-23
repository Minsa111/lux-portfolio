<?php
/** Languages: works with Polylang when it is active, otherwise follows the site language. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Lang {

	public static function has_polylang() {
		return function_exists( 'pll_current_language' ) && function_exists( 'pll_default_language' );
	}

	/** Language of the page being shown, e.g. "id" or "en". */
	public static function current() {
		if ( self::has_polylang() ) {
			$l = pll_current_language( 'slug' );
			if ( $l ) {
				return $l;
			}
		}
		return self::default_lang();
	}

	/** The site's main language. */
	public static function default_lang() {
		if ( self::has_polylang() ) {
			$d = pll_default_language( 'slug' );
			if ( $d ) {
				return $d;
			}
		}
		return 0 === strpos( get_locale(), 'id' ) ? 'id' : 'en';
	}

	public static function all() {
		if ( function_exists( 'pll_languages_list' ) ) {
			$list = pll_languages_list( array( 'fields' => 'slug' ) );
			if ( $list ) {
				return $list;
			}
		}
		return array( self::default_lang() );
	}

	/** Home page of the language being shown. */
	public static function home() {
		return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	}

	/** Language switcher items for the header (empty without Polylang). */
	public static function links() {
		if ( ! function_exists( 'pll_the_languages' ) ) {
			return array();
		}
		$raw = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0 ) );
		$out = array();
		foreach ( (array) $raw as $l ) {
			$out[] = array(
				'slug'    => $l['slug'],
				'label'   => strtoupper( $l['slug'] ),
				'name'    => $l['name'],
				'url'     => $l['url'],
				'current' => ! empty( $l['current_lang'] ),
			);
		}
		return count( $out ) > 1 ? $out : array();
	}

	/** Strings for lux.js. */
	public static function js_strings( $lang ) {
		$id = 'id' === $lang;
		return array(
			'more'      => $id ? 'Lihat %d lagi' : 'Show %d more',
			'less'      => $id ? 'Tutup' : 'Show less',
			'openMenu'  => $id ? 'Buka menu' : 'Open menu',
			'closeMenu' => $id ? 'Tutup menu' : 'Close menu',
		);
	}
}
