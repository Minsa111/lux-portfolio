<?php
/**
 * Case study page for one project. Uses the theme's header and footer, so the
 * Ultimate Addons (Header Footer Elementor) header and footer show as usual.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
echo '<main id="content" class="lux-main">';
while ( have_posts() ) {
	the_post();
	echo luxport_render_case_study( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while building.
}
echo '</main>';
get_footer();
