<?php
/**
 * Plugin Name:       Lux Portfolio
 * Description:       A glowing portfolio (purple/pink by default, with more color themes, light themes and calmer layouts under Appearance) for web developers and freelancers: hero, about, experience, projects with case study pages, services, FAQ, contact form, service and location pages, header with mega menus and footer. Works with Elementor and Polylang. Use [luxport_portfolio] or the section shortcodes on any page.
 * Version:           2.1.0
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

define( 'LUXPORT_VERSION', '2.1.0' );
define( 'LUXPORT_FILE', __FILE__ );
define( 'LUXPORT_DIR', plugin_dir_path( __FILE__ ) );
define( 'LUXPORT_URL', plugin_dir_url( __FILE__ ) );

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
require_once LUXPORT_DIR . 'includes/updater.php';
require_once LUXPORT_DIR . 'includes/blog.php';

/**
 * Front-end assets. The stylesheet is loaded on every page (by default) so any
 * section wrapped in <section class="lux"> can reuse the design.
 */
function luxport_enqueue_assets() {
	$opts = luxport_get_settings();
	wp_register_style( 'luxport-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Inter:wght@400;500&display=swap', array(), null );
	wp_register_style( 'luxport-style', LUXPORT_URL . 'assets/lux-style.css', array( 'luxport-fonts' ), LUXPORT_VERSION );
	wp_register_style( 'luxport-themes', LUXPORT_URL . 'assets/lux-themes.css', array( 'luxport-style' ), LUXPORT_VERSION );
	// Deferred: it no longer blocks the page (kept normal inside the Elementor editor).
	$in_editor = isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	wp_register_script( 'luxport-script', LUXPORT_URL . 'assets/lux.js', array(), LUXPORT_VERSION, $in_editor ? true : array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'luxport-script', 'luxportI18n', luxport_js_strings() );

	if ( ! empty( $opts['load_everywhere'] ) || ( is_404() && ! empty( $opts['e404_on'] ) ) ) {
		wp_enqueue_style( 'luxport-style' );
		wp_enqueue_style( 'luxport-themes' );
		wp_enqueue_script( 'luxport-script' );
	}
}
add_action( 'wp_enqueue_scripts', 'luxport_enqueue_assets' );

/**
 * Speed: tells the page that JavaScript is on, before anything is drawn. Only then are the
 * fade-in blocks hidden, so visitors never stare at an empty page while scripts load.
 */
function luxport_head_js_flag() {
	echo "<script>document.documentElement.classList.add('lux-js')</script>\n";
}
add_action( 'wp_head', 'luxport_head_js_flag', 1 );

/** Speed: connect to Google Fonts early… */
function luxport_font_hints( $urls, $rel ) {
	if ( 'preconnect' === $rel ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'luxport_font_hints', 10, 2 );

/** …and load them without blocking the page (text shows at once, the font swaps in). */
function luxport_async_fonts( $tag, $handle ) {
	if ( 'luxport-fonts' !== $handle || is_admin() ) {
		return $tag;
	}
	$async = preg_replace( '/media=([\'"])all\1/', 'media="print" onload="this.media=\'all\'"', $tag, 1 );
	return $async === $tag ? $tag : $async . '<noscript>' . trim( $tag ) . "</noscript>\n";
}
add_filter( 'style_loader_tag', 'luxport_async_fonts', 10, 2 );

/** Make sure assets are present whenever a shortcode renders (if "load everywhere" is off). */
function luxport_require_assets() {
	wp_enqueue_style( 'luxport-style' );
	wp_enqueue_style( 'luxport-themes' );
	wp_enqueue_script( 'luxport-script' );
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
