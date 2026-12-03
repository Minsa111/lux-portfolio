<?php
/**
 * Updates from GitHub Releases.
 *
 * WordPress shows "Update now" for this plugin when the GitHub repository in the plugin's
 * "Update URI" header has a newer release. Publish a release with a tag such as v2.1.0;
 * the GitHub workflow in .github/workflows/release.yml attaches lux-portfolio.zip to it.
 *
 * Note: plugins hosted on WordPress.org must not update themselves from elsewhere.
 * Delete this file and its require line if the plugin is ever submitted there.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** "owner/repo" taken from the plugin's Update URI header. */
function luxport_github_repo() {
	static $repo = null;
	if ( null === $repo ) {
		$data = get_file_data( LUXPORT_FILE, array( 'uri' => 'Update URI' ) );
		$path = trim( (string) wp_parse_url( (string) $data['uri'], PHP_URL_PATH ), '/' );
		$repo = preg_match( '#^[\w.-]+/[\w.-]+$#', $path ) ? $path : '';
	}
	return $repo;
}

/** The latest GitHub release (cached for 6 hours; 1 hour after a failed check). */
function luxport_github_release( $force = false ) {
	$repo = luxport_github_repo();
	if ( ! $repo ) {
		return null;
	}
	$cached = get_site_transient( 'luxport_github_release' );
	if ( ! $force && is_array( $cached ) ) {
		return $cached ? $cached : null;
	}
	$res = wp_remote_get(
		'https://api.github.com/repos/' . $repo . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'lux-portfolio-updater',
			),
		)
	);
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		set_site_transient( 'luxport_github_release', array(), HOUR_IN_SECONDS );
		return null;
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( ! is_array( $body ) || empty( $body['tag_name'] ) || ! empty( $body['draft'] ) || ! empty( $body['prerelease'] ) ) {
		set_site_transient( 'luxport_github_release', array(), HOUR_IN_SECONDS );
		return null;
	}
	$package = '';
	foreach ( (array) ( isset( $body['assets'] ) ? $body['assets'] : array() ) as $asset ) {
		if ( isset( $asset['name'], $asset['browser_download_url'] ) && 'lux-portfolio.zip' === $asset['name'] ) {
			$package = $asset['browser_download_url'];
		}
	}
	if ( ! $package && ! empty( $body['zipball_url'] ) ) {
		$package = $body['zipball_url']; // the folder inside is renamed on install, see below.
	}
	$release = array(
		'version'   => ltrim( (string) $body['tag_name'], 'vV' ),
		'package'   => $package,
		'url'       => isset( $body['html_url'] ) ? $body['html_url'] : 'https://github.com/' . $repo,
		'notes'     => isset( $body['body'] ) ? (string) $body['body'] : '',
		'published' => isset( $body['published_at'] ) ? (string) $body['published_at'] : '',
	);
	set_site_transient( 'luxport_github_release', $release, 6 * HOUR_IN_SECONDS );
	return $release;
}

/** Tells WordPress about a newer version (WordPress 5.8+ asks this for plugins with an "Update URI" on github.com). */
function luxport_github_update( $update, $plugin_data, $plugin_file ) {
	if ( plugin_basename( LUXPORT_FILE ) !== $plugin_file ) {
		return $update;
	}
	$release = luxport_github_release();
	if ( ! $release || ! $release['package'] || version_compare( $release['version'], LUXPORT_VERSION, '<=' ) ) {
		return $update;
	}
	return array(
		'id'           => $plugin_data['UpdateURI'],
		'slug'         => dirname( plugin_basename( LUXPORT_FILE ) ),
		'plugin'       => $plugin_file,
		'version'      => $release['version'],
		'url'          => $release['url'],
		'package'      => $release['package'],
		'requires'     => '6.0',
		'requires_php' => '7.4',
	);
}
add_filter( 'update_plugins_github.com', 'luxport_github_update', 10, 3 );

/** "View details" popup: version, date and the release notes. */
function luxport_github_plugin_info( $result, $action, $args ) {
	$slug = dirname( plugin_basename( LUXPORT_FILE ) );
	if ( 'plugin_information' !== $action || empty( $args->slug ) || $slug !== $args->slug ) {
		return $result;
	}
	$release = luxport_github_release();
	if ( ! $release ) {
		return $result;
	}
	$notes = $release['notes'] ? wpautop( esc_html( $release['notes'] ) ) : '<p>' . esc_html__( 'See the release on GitHub.', 'lux-portfolio' ) . '</p>';
	return (object) array(
		'name'          => 'Lux Portfolio',
		'slug'          => $slug,
		'version'       => $release['version'],
		'author'        => '<a href="https://github.com/' . esc_attr( luxport_github_repo() ) . '">GitHub</a>',
		'homepage'      => $release['url'],
		'requires'      => '6.0',
		'requires_php'  => '7.4',
		'last_updated'  => $release['published'],
		'download_link' => $release['package'],
		'sections'      => array( 'changelog' => $notes ),
	);
}
add_filter( 'plugins_api', 'luxport_github_plugin_info', 20, 3 );

/**
 * GitHub's own source zips unpack to "owner-repo-abc123/". Rename that folder to the
 * plugin's real folder, so the update replaces the plugin instead of adding a second copy.
 */
function luxport_github_fix_folder( $source, $remote_source, $upgrader, $hook_extra = array() ) {
	global $wp_filesystem;
	if ( empty( $hook_extra['plugin'] ) || plugin_basename( LUXPORT_FILE ) !== $hook_extra['plugin'] ) {
		return $source;
	}
	$want = trailingslashit( $remote_source ) . dirname( plugin_basename( LUXPORT_FILE ) ) . '/';
	if ( untrailingslashit( $source ) === untrailingslashit( $want ) || ! $wp_filesystem ) {
		return $source;
	}
	return $wp_filesystem->move( $source, $want, true ) ? $want : $source;
}
add_filter( 'upgrader_source_selection', 'luxport_github_fix_folder', 10, 4 );

/** "Check for updates" link on the Plugins screen, for when you have just published a release. */
function luxport_github_check_link( $links, $file ) {
	if ( plugin_basename( LUXPORT_FILE ) === $file && current_user_can( 'update_plugins' ) ) {
		$url     = wp_nonce_url( admin_url( 'plugins.php?luxport_check_update=1' ), 'luxport_check_update' );
		$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Check for updates', 'lux-portfolio' ) . '</a>';
	}
	return $links;
}
add_filter( 'plugin_row_meta', 'luxport_github_check_link', 10, 2 );

function luxport_github_check_now() {
	if ( empty( $_GET['luxport_check_update'] ) || ! current_user_can( 'update_plugins' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	check_admin_referer( 'luxport_check_update' );
	delete_site_transient( 'luxport_github_release' );
	delete_site_transient( 'update_plugins' );
	wp_safe_redirect( admin_url( 'plugins.php' ) );
	exit;
}
add_action( 'admin_init', 'luxport_github_check_now' );

/** Forget the cached release after any update, so the next check is fresh. */
function luxport_github_clear_cache() {
	delete_site_transient( 'luxport_github_release' );
}
add_action( 'upgrader_process_complete', 'luxport_github_clear_cache' );
