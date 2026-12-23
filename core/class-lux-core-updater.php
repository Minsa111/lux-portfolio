<?php
/**
 * Updates from GitHub Releases, for any Lux plugin.
 *
 * WordPress shows "Update now" when the GitHub repository in the plugin's "Update URI" header
 * has a newer release. Publish a release with a tag such as v1.1.0 and attach {folder}.zip.
 *
 * Note: plugins hosted on WordPress.org must not update themselves from elsewhere.
 * Don't start the updater in a build made for WordPress.org.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Updater {

	/** @var array */
	private $c;

	/** @var string|null */
	private $repo = null;

	/**
	 * @param array $config file (main plugin file), version, name, key (prefix for stored data
	 *                      and links), zip (release file name), requires, requires_php.
	 */
	public function __construct( $config ) {
		$this->c = wp_parse_args( $config, array( 'file' => '', 'version' => '', 'name' => '', 'key' => '', 'zip' => '', 'requires' => '6.0', 'requires_php' => '7.4' ) );
	}

	public function hooks() {
		add_filter( 'update_plugins_github.com', array( $this, 'update' ), 10, 3 );
		add_filter( 'plugins_api', array( $this, 'plugin_info' ), 20, 3 );
		add_filter( 'upgrader_source_selection', array( $this, 'fix_folder' ), 10, 4 );
		add_filter( 'plugin_row_meta', array( $this, 'check_link' ), 10, 2 );
		add_action( 'admin_init', array( $this, 'check_now' ) );
		add_action( 'upgrader_process_complete', array( $this, 'clear_cache' ) );
	}

	private function basename() {
		return plugin_basename( $this->c['file'] );
	}

	private function transient() {
		return $this->c['key'] . '_github_release';
	}

	/** "owner/repo" taken from the plugin's Update URI header. */
	public function repo() {
		if ( null === $this->repo ) {
			$data       = get_file_data( $this->c['file'], array( 'uri' => 'Update URI' ) );
			$path       = trim( (string) wp_parse_url( (string) $data['uri'], PHP_URL_PATH ), '/' );
			$this->repo = preg_match( '#^[\w.-]+/[\w.-]+$#', $path ) ? $path : '';
		}
		return $this->repo;
	}

	/** The latest GitHub release (cached for 6 hours; 1 hour after a failed check). */
	public function release( $force = false ) {
		$repo = $this->repo();
		if ( ! $repo ) {
			return null;
		}
		$cached = get_site_transient( $this->transient() );
		if ( ! $force && is_array( $cached ) ) {
			return $cached ? $cached : null;
		}
		$res = wp_remote_get(
			'https://api.github.com/repos/' . $repo . '/releases/latest',
			array(
				'timeout' => 10,
				'headers' => array(
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => dirname( $this->basename() ) . '-updater',
				),
			)
		);
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			set_site_transient( $this->transient(), array(), HOUR_IN_SECONDS );
			return null;
		}
		$body = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! is_array( $body ) || empty( $body['tag_name'] ) || ! empty( $body['draft'] ) || ! empty( $body['prerelease'] ) ) {
			set_site_transient( $this->transient(), array(), HOUR_IN_SECONDS );
			return null;
		}
		$package = '';
		foreach ( (array) ( isset( $body['assets'] ) ? $body['assets'] : array() ) as $asset ) {
			if ( isset( $asset['name'], $asset['browser_download_url'] ) && $this->c['zip'] === $asset['name'] ) {
				$package = $asset['browser_download_url'];
			}
		}
		if ( ! $package && ! empty( $body['zipball_url'] ) ) {
			$package = $body['zipball_url']; // the folder inside is renamed on install, see fix_folder().
		}
		$release = array(
			'version'   => ltrim( (string) $body['tag_name'], 'vV' ),
			'package'   => $package,
			'url'       => isset( $body['html_url'] ) ? $body['html_url'] : 'https://github.com/' . $repo,
			'notes'     => isset( $body['body'] ) ? (string) $body['body'] : '',
			'published' => isset( $body['published_at'] ) ? (string) $body['published_at'] : '',
		);
		set_site_transient( $this->transient(), $release, 6 * HOUR_IN_SECONDS );
		return $release;
	}

	/** Tells WordPress about a newer version (WordPress 5.8+ asks this for plugins with an "Update URI" on github.com). */
	public function update( $update, $plugin_data, $plugin_file ) {
		if ( $this->basename() !== $plugin_file ) {
			return $update;
		}
		$release = $this->release();
		if ( ! $release || ! $release['package'] || version_compare( $release['version'], $this->c['version'], '<=' ) ) {
			return $update;
		}
		return array(
			'id'           => $plugin_data['UpdateURI'],
			'slug'         => dirname( $this->basename() ),
			'plugin'       => $plugin_file,
			'version'      => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => $this->c['requires'],
			'requires_php' => $this->c['requires_php'],
		);
	}

	/** "View details" popup: version, date and the release notes. */
	public function plugin_info( $result, $action, $args ) {
		$slug = dirname( $this->basename() );
		if ( 'plugin_information' !== $action || empty( $args->slug ) || $slug !== $args->slug ) {
			return $result;
		}
		$release = $this->release();
		if ( ! $release ) {
			return $result;
		}
		$notes = $release['notes'] ? wpautop( esc_html( $release['notes'] ) ) : '<p>' . esc_html__( 'See the release on GitHub.', 'lux-core' ) . '</p>';
		return (object) array(
			'name'          => $this->c['name'],
			'slug'          => $slug,
			'version'       => $release['version'],
			'author'        => '<a href="https://github.com/' . esc_attr( $this->repo() ) . '">GitHub</a>',
			'homepage'      => $release['url'],
			'requires'      => $this->c['requires'],
			'requires_php'  => $this->c['requires_php'],
			'last_updated'  => $release['published'],
			'download_link' => $release['package'],
			'sections'      => array( 'changelog' => $notes ),
		);
	}

	/**
	 * GitHub's own source zips unpack to "owner-repo-abc123/". Rename that folder to the
	 * plugin's real folder, so the update replaces the plugin instead of adding a second copy.
	 */
	public function fix_folder( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;
		if ( empty( $hook_extra['plugin'] ) || $this->basename() !== $hook_extra['plugin'] ) {
			return $source;
		}
		$want = trailingslashit( $remote_source ) . dirname( $this->basename() ) . '/';
		if ( untrailingslashit( $source ) === untrailingslashit( $want ) || ! $wp_filesystem ) {
			return $source;
		}
		return $wp_filesystem->move( $source, $want, true ) ? $want : $source;
	}

	/** "Check for updates" link on the Plugins screen, for when you have just published a release. */
	public function check_link( $links, $file ) {
		if ( $this->basename() === $file && current_user_can( 'update_plugins' ) ) {
			$arg     = $this->c['key'] . '_check_update';
			$url     = wp_nonce_url( admin_url( 'plugins.php?' . $arg . '=1' ), $arg );
			$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Check for updates', 'lux-core' ) . '</a>';
		}
		return $links;
	}

	public function check_now() {
		$arg = $this->c['key'] . '_check_update';
		if ( empty( $_GET[ $arg ] ) || ! current_user_can( 'update_plugins' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		check_admin_referer( $arg );
		$this->clear_cache();
		delete_site_transient( 'update_plugins' );
		wp_safe_redirect( admin_url( 'plugins.php' ) );
		exit;
	}

	/** Forget the cached release after any update, so the next check is fresh. */
	public function clear_cache() {
		delete_site_transient( $this->transient() );
	}
}
