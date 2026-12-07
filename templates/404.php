<?php
/**
 * "Page not found" page in the Lux Portfolio design. Uses the theme's header and footer,
 * so the Ultimate Addons (Header Footer Elementor) header and footer show as usual.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
echo '<main id="content" class="lux-main">';
echo luxport_html_404(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building.
echo '</main>';
get_footer();
