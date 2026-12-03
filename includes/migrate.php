<?php
/**
 * One-time move from the old "lux_" names (before 2.0.0) to "luxport_".
 *
 * Sites that ran an older version keep everything: settings, projects, services,
 * locations, FAQ, inquiries, meta fields, menu links, Yoast settings and the
 * shortcodes inside pages (Elementor included). Old [lux_…] shortcodes keep working
 * on those sites as aliases, in case one is left in a widget or somewhere else.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Old post type => new post type. */
function luxport_legacy_post_types() {
	return array(
		'lux_experience' => 'luxport_experience',
		'lux_project'    => 'luxport_project',
		'lux_service'    => 'luxport_service',
		'lux_faq'        => 'luxport_faq',
		'lux_inquiry'    => 'luxport_inquiry',
		'lux_location'   => 'luxport_location',
	);
}

function luxport_migrate_from_lux() {
	if ( false !== get_option( 'luxport_version', false ) || false === get_option( 'lux_version', false ) ) {
		return;
	}
	// Run once, even if two requests arrive at the same moment.
	if ( get_transient( 'luxport_migrating' ) ) {
		return;
	}
	set_transient( 'luxport_migrating', 1, 5 * MINUTE_IN_SECONDS );

	global $wpdb;
	$types = luxport_legacy_post_types();

	// 1. Options: lux_settings, lux_settings_en, lux_version, lux_seeded, … → luxport_…
	$names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'lux_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $names as $old ) {
		$new = 'luxport_' . substr( $old, 4 );
		if ( false === get_option( $new, false ) ) {
			$wpdb->update( $wpdb->options, array( 'option_name' => $new ), array( 'option_name' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		} else {
			delete_option( $old );
		}
	}
	wp_cache_delete( 'alloptions', 'options' );
	wp_cache_delete( 'notoptions', 'options' );

	// 2. Post meta keys: _lux_… → _luxport_…
	$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_key = CONCAT('_luxport_', SUBSTRING(meta_key, 6)) WHERE meta_key LIKE %s", $wpdb->esc_like( '_lux_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	// 3. Post types, and menu links that point to them.
	foreach ( $types as $old => $new ) {
		$wpdb->update( $wpdb->posts, array( 'post_type' => $new ), array( 'post_type' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $new ), array( 'meta_key' => '_menu_item_object', 'meta_value' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	// 4. Shortcodes inside pages, Elementor data and project HTML: [lux_… → [luxport_…
	$like = '%' . $wpdb->esc_like( '[lux_' ) . '%';
	$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} SET post_content = REPLACE(post_content, '[lux_', '[luxport_') WHERE post_content LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value = REPLACE(meta_value, '[lux_', '[luxport_') WHERE meta_key IN ('_elementor_data', '_luxport_custom_html') AND meta_value LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	delete_post_meta_by_key( '_elementor_element_cache' );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	// 5. Yoast SEO: title/description settings per post type, and its index of posts.
	$titles = get_option( 'wpseo_titles' );
	if ( is_array( $titles ) ) {
		$moved = array();
		foreach ( $titles as $key => $value ) {
			$moved[ strtr( $key, $types ) ] = $value;
		}
		update_option( 'wpseo_titles', $moved );
	}
	$table = $wpdb->prefix . 'yoast_indexable';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $types as $old => $new ) {
			$wpdb->update( $table, array( 'object_sub_type' => $new ), array( 'object_sub_type' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
	}

	update_option( 'luxport_legacy_shortcodes', 1 );
	update_option( 'luxport_flush_rewrites', 1 );
	if ( false === get_option( 'luxport_version', false ) ) {
		// No version stored under the old name: treat the site as fully up to date with the old releases.
		update_option( 'luxport_version', '1.19.1' );
	}
	clean_post_cache( 0 );
	wp_cache_flush();
	delete_transient( 'luxport_migrating' );
}
add_action( 'plugins_loaded', 'luxport_migrate_from_lux', 1 );

/** On sites moved from the old names, [lux_header] etc. keep working next to [luxport_header]. */
function luxport_legacy_shortcode_aliases() {
	if ( ! get_option( 'luxport_legacy_shortcodes' ) ) {
		return;
	}
	global $shortcode_tags;
	foreach ( (array) $shortcode_tags as $tag => $callback ) {
		if ( 0 === strpos( $tag, 'luxport_' ) ) {
			$old = 'lux_' . substr( $tag, 8 );
			if ( ! shortcode_exists( $old ) ) {
				add_shortcode( $old, $callback );
			}
		}
	}
}
add_action( 'init', 'luxport_legacy_shortcode_aliases', 99 );
