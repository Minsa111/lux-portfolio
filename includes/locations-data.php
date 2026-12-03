<?php
/**
 * Built-in starter cities for the location pages. The template ships none:
 * add your own cities in Lux Portfolio → Locations.
 * Developers can add starter cities with the "luxport_location_list" filter.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Old page addresses (kept for the 1.16 upgrade routine). */
function luxport_location_old_url( $key, $lang ) {
	return 'id' === $lang ? '/jasa-pembuatan-website-' . $key . '/' : '/en/web-developer-' . $key . '/';
}

/** Starter locations in one language (none by default). */
function luxport_location_list( $lang = 'en' ) {
	return (array) apply_filters( 'luxport_location_list', array(), $lang );
}
