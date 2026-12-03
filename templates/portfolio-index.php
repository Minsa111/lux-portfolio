<?php
/**
 * /portfolio/ — all projects. Uses the theme's header and footer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
echo '<main id="content" class="lux-main">';
echo luxport_render_portfolio_index(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building.
echo '</main>';
get_footer();
