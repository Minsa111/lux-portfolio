<?php
/**
 * Plugin Name:       Lux Portfolio
 * Description:       A glowing portfolio (purple/pink by default, with more color themes, light themes and calmer layouts under Appearance) for web developers and freelancers: hero, about, experience, projects with case study pages, services, FAQ, contact form, service and location pages, header with mega menus and footer. Works with Elementor and Polylang. Use [luxport_portfolio] or the section shortcodes on any page.
 * Version:           3.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Plugin URI:        https://github.com/Minsa111/lux-portfolio
 * Update URI:        https://github.com/Minsa111/lux-portfolio
 * Author:            Minsa
 * Author URI:        https://minsa.id
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       lux-portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUXPORT_VERSION', '3.0.0' );
define( 'LUXPORT_FILE', __FILE__ );
define( 'LUXPORT_DIR', plugin_dir_path( __FILE__ ) );
define( 'LUXPORT_URL', plugin_dir_url( __FILE__ ) );

require_once LUXPORT_DIR . 'core/lux-core.php';
require_once LUXPORT_DIR . 'includes/migrate.php';
require_once LUXPORT_DIR . 'includes/i18n.php';
require_once LUXPORT_DIR . 'includes/icons.php';
require_once LUXPORT_DIR . 'includes/settings.php';
require_once LUXPORT_DIR . 'includes/appearance.php';
require_once LUXPORT_DIR . 'includes/post-types.php';
require_once LUXPORT_DIR . 'includes/meta-boxes.php';
require_once LUXPORT_DIR . 'includes/forms.php';
require_once LUXPORT_DIR . 'includes/render.php';
require_once LUXPORT_DIR . 'includes/locations.php';
require_once LUXPORT_DIR . 'includes/service-pages.php';
require_once LUXPORT_DIR . 'includes/seed.php';
require_once LUXPORT_DIR . 'includes/blog.php';

/** Starts the parts that come from Lux Core (loaded on "plugins_loaded", priority -100). */
function luxport_boot() {
	Lux_Core_Assets::boot();
	luxport_look()->hooks();
	luxport_form()->hooks();
	$updater = new Lux_Core_Updater(
		array(
			'file'    => LUXPORT_FILE,
			'version' => LUXPORT_VERSION,
			'name'    => 'Lux Portfolio',
			'key'     => 'luxport',
			'zip'     => 'lux-portfolio.zip',
		)
	);
	$updater->hooks();
}
add_action( 'plugins_loaded', 'luxport_boot', 0 );

/**
 * Front-end assets. The stylesheet is loaded on every page (by default) so any
 * section wrapped in <section class="lux"> can reuse the design.
 */
function luxport_enqueue_assets() {
	$opts = luxport_get_settings();
	Lux_Core_Assets::register( 'luxport', luxport_js_strings() );
	if ( ! empty( $opts['load_everywhere'] ) || ( is_404() && ! empty( $opts['e404_on'] ) ) ) {
		luxport_require_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'luxport_enqueue_assets' );

/** Make sure assets are present whenever a shortcode renders (if "load everywhere" is off). */
function luxport_require_assets() {
	Lux_Core_Assets::enqueue( 'luxport' );
}

register_activation_hook( __FILE__, 'luxport_activate' );
function luxport_activate() {
	// Sites on 1.x: move their data to the new names first, so nothing is seeded on top of it.
	luxport_migrate_from_lux();
	luxport_register_post_types();
	luxport_seed_content();
	update_option( 'luxport_version', LUXPORT_VERSION );
	flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
