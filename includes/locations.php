<?php
/**
 * Location pages: [luxport_location city="springfield"] for one city and [luxport_locations] for the
 * "Service areas" page. The text of each city lives in Lux Portfolio → Locations.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once LUXPORT_DIR . 'includes/locations-data.php';

/* ---------- post type ---------- */

function luxport_register_location_type() {
	register_post_type(
		'luxport_location',
		array(
			'labels'              => luxport_labels( 'Location', 'Locations' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'lux-portfolio',
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'luxport_register_location_type' );

/** Fields shown under the editor of a Location. */
function luxport_location_fields() {
	return array(
		'_luxport_loc_key'      => array( 'City key used in the shortcode, e.g. springfield → [luxport_location city="springfield"] (same in every language)', 'text' ),
		'_luxport_loc_url'      => array( 'Address of this city\'s page, e.g. /service-areas/springfield/ or /en/service-areas/springfield/', 'text' ),
		'_luxport_loc_province' => array( 'Province, e.g. Jawa Timur', 'text' ),
		'_luxport_loc_region'   => array( 'Group on the Service areas page, e.g. Jawa Timur', 'text' ),
		'_luxport_loc_h1'       => array( 'Page heading (H1). Empty = "Jasa Pembuatan Website & SEO di {city}" / "Web Developer & SEO Services in {city}"', 'text' ),
		'_luxport_loc_card'     => array( 'One line for the card on the Service areas page', 'text' ),
		'_luxport_loc_need'     => array( 'What businesses in this city typically need (12–20 words, shown under the card; write a different line for every city)', 'text' ),
		'_luxport_loc_local'    => array( 'About business in this city (shown under "Business in …")', 'textarea' ),
		'_luxport_loc_areas'    => array( 'Nearby areas you also serve (comma separated)', 'text' ),
		'_luxport_loc_faq'      => array( 'Local FAQ: one per line, "Question | Answer"', 'textarea' ),
		'_luxport_loc_projects' => array( 'Projects to show: their website addresses, comma separated, e.g. example.com, example.org (empty = newest 3)', 'text' ),
		'_luxport_loc_services' => array( 'Services that fit this city most, by service key, comma separated, e.g. web-development, seo (linked from the page and shown first)', 'text' ),
	);
}

/* ---------- starter content ---------- */

/** Creates the 10 cities once (in both languages when Polylang is set up). */
function luxport_seed_locations() {
	$existing = get_posts( array( 'post_type' => 'luxport_location', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'lang' => '', 'suppress_filters' => true ) );
	if ( $existing ) {
		return;
	}
	$both  = luxport_has_polylang() && function_exists( 'pll_set_post_language' ) && in_array( 'id', luxport_languages(), true ) && in_array( 'en', luxport_languages(), true );
	$langs = $both ? array( 'en', 'id' ) : array( luxport_seed_lang() );
	$lists = array();
	foreach ( $langs as $l ) {
		$lists[ $l ] = luxport_location_list( $l );
	}
	foreach ( $lists[ $langs[0] ] as $i => $unused ) {
		$ids = array();
		foreach ( $langs as $l ) {
			$c  = $lists[ $l ][ $i ];
			$id = wp_insert_post(
				array(
					'post_type'    => 'luxport_location',
					'post_status'  => 'publish',
					'post_title'   => $c['title'],
					'post_content' => $c['intro'],
					'menu_order'   => $c['order'],
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			$meta = array(
				'_luxport_loc_key'      => $c['key'],
				'_luxport_loc_url'      => $c['url'],
				'_luxport_loc_province' => $c['province'],
				'_luxport_loc_region'   => $c['region'],
				'_luxport_loc_card'     => $c['card'],
				'_luxport_loc_local'    => $c['local'],
				'_luxport_loc_areas'    => $c['areas'],
				'_luxport_loc_faq'      => $c['faq'],
				'_luxport_loc_projects' => $c['projects'],
				'_luxport_loc_services' => $c['services'],
			);
			foreach ( $meta as $k => $v ) {
				update_post_meta( $id, $k, $v );
			}
			if ( $both ) {
				pll_set_post_language( $id, $l );
			}
			$ids[ $l ] = $id;
		}
		if ( $both && 2 === count( $ids ) && function_exists( 'pll_save_post_translations' ) ) {
			pll_save_post_translations( $ids );
		}
	}
}

/**
 * 1.16.0: cities move to /area-layanan/{city}/ and /en/service-areas/{city}/ (only cities whose
 * address was never changed), and get their matching services.
 */
function luxport_upgrade_locations_116() {
	$posts = get_posts( array( 'post_type' => 'luxport_location', 'post_status' => 'any', 'posts_per_page' => -1, 'lang' => '', 'suppress_filters' => true ) );
	$lists = array( 'id' => luxport_location_list( 'id' ), 'en' => luxport_location_list( 'en' ) );
	foreach ( $posts as $p ) {
		$key  = (string) get_post_meta( $p->ID, '_luxport_loc_key', true );
		$lang = function_exists( 'pll_get_post_language' ) && pll_get_post_language( $p->ID ) ? pll_get_post_language( $p->ID ) : luxport_seed_lang();
		$lang = 'id' === $lang ? 'id' : 'en';
		foreach ( $lists[ $lang ] as $c ) {
			if ( $c['key'] !== $key ) {
				continue;
			}
			$url = (string) get_post_meta( $p->ID, '_luxport_loc_url', true );
			if ( '' === $url || luxport_location_old_url( $key, $lang ) === $url ) {
				update_post_meta( $p->ID, '_luxport_loc_url', $c['url'] );
			}
			if ( '' === trim( (string) get_post_meta( $p->ID, '_luxport_loc_services', true ) ) ) {
				update_post_meta( $p->ID, '_luxport_loc_services', $c['services'] );
			}
		}
	}
}

/* ---------- data ---------- */

/** One city's content in the language being shown (WordPress first, built-in text as fallback). */
function luxport_location_data( $key ) {
	$key  = sanitize_title( $key );
	$args = array(
		'post_type'        => 'luxport_location',
		'post_status'      => 'publish',
		'posts_per_page'   => 1,
		'meta_key'         => '_luxport_loc_key', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'       => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
		'suppress_filters' => false,
	);
	if ( luxport_has_polylang() ) {
		$args['lang'] = luxport_lang();
	}
	$posts = get_posts( $args );
	if ( $posts ) {
		$p   = $posts[0];
		$get = function ( $k ) use ( $p ) {
			return (string) get_post_meta( $p->ID, $k, true );
		};
		return array(
			'key'      => $key,
			'title'    => get_the_title( $p ),
			'intro'    => $p->post_content,
			'url'      => $get( '_luxport_loc_url' ),
			'province' => $get( '_luxport_loc_province' ),
			'region'   => $get( '_luxport_loc_region' ),
			'h1'       => $get( '_luxport_loc_h1' ),
			'card'     => $get( '_luxport_loc_card' ),
			'need'     => $get( '_luxport_loc_need' ),
			'local'    => $get( '_luxport_loc_local' ),
			'areas'    => $get( '_luxport_loc_areas' ),
			'faq'      => $get( '_luxport_loc_faq' ),
			'projects' => $get( '_luxport_loc_projects' ),
			'services' => $get( '_luxport_loc_services' ),
			'order'    => (int) $p->menu_order,
		);
	}
	foreach ( luxport_location_list( luxport_lang() ) as $c ) {
		if ( $c['key'] === $key ) {
			$c['h1'] = '';
			return $c;
		}
	}
	return null;
}

/** Every city in the language being shown, in menu order. */
function luxport_locations_all() {
	$args = array(
		'post_type'        => 'luxport_location',
		'post_status'      => 'publish',
		'posts_per_page'   => -1,
		'orderby'          => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'suppress_filters' => false,
	);
	if ( luxport_has_polylang() ) {
		$args['lang'] = luxport_lang();
	}
	$out = array();
	foreach ( get_posts( $args ) as $p ) {
		$k = (string) get_post_meta( $p->ID, '_luxport_loc_key', true );
		if ( $k ) {
			$out[] = luxport_location_data( $k );
		}
	}
	if ( ! $out ) {
		foreach ( luxport_location_list( luxport_lang() ) as $c ) {
			$c['h1'] = '';
			$out[]   = $c;
		}
	}
	return array_values( array_filter( $out ) );
}

/** "Question | Answer" lines → array of [question, answer]. */
function luxport_location_faqs( $text ) {
	$out = array();
	foreach ( luxport_split_list( $text, "\n" ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
			$out[] = $parts;
		}
	}
	return $out;
}

/** Projects chosen for a city (matched by website address), or the newest 3. */
function luxport_location_projects( $list ) {
	$all = luxport_query( 'luxport_project' );
	$out = array();
	foreach ( luxport_split_list( $list ) as $want ) {
		$want = preg_replace( '#^https?://(www\.)?#', '', untrailingslashit( strtolower( trim( $want ) ) ) );
		foreach ( $all as $p ) {
			$u = preg_replace( '#^https?://(www\.)?#', '', untrailingslashit( strtolower( (string) get_post_meta( $p->ID, '_luxport_url', true ) ) ) );
			if ( $u && $u === $want && ! in_array( $p, $out, true ) ) {
				$out[] = $p;
			}
		}
	}
	return $out ? array_slice( $out, 0, 3 ) : array_slice( $all, 0, 3 );
}

function luxport_location_h1( $c ) {
	return $c['h1'] ? $c['h1'] : sprintf( luxport_t( 'Web Developer & SEO Services in %s' ), $c['title'] );
}

/** WhatsApp link that already says which city the visitor is in. */
function luxport_location_whatsapp( $city ) {
	$url = luxport_whatsapp_url();
	if ( ! $url ) {
		return '';
	}
	$base = strtok( $url, '?' );
	return $base . '?text=' . rawurlencode( luxport_wa_hello( 'Hi %1$s, I have a business in %2$s and would like to talk about a website.', 'Hi, I have a business in %s and would like to talk about a website.', html_entity_decode( wp_strip_all_tags( (string) $city ), ENT_QUOTES, 'UTF-8' ) ) );
}

/* ---------- [luxport_location city="springfield"] ---------- */

function luxport_html_location_page( $atts = array() ) {
	$atts = shortcode_atts( array( 'city' => '' ), $atts, 'luxport_location' );
	$c    = luxport_location_data( $atts['city'] );
	if ( ! $c ) {
		return current_user_can( 'edit_posts' ) ? '<p><strong>Lux Portfolio:</strong> ' . esc_html( sprintf( 'No location with the key "%s". Check Lux Portfolio → Locations.', $atts['city'] ) ) . '</p>' : '';
	}
	$o    = luxport_get_settings();
	$city = $c['title'];
	$hub  = trim( (string) $o['loc_hub_url'] );
	$wa   = luxport_location_whatsapp( $city );

	// Hero.
	$h  = '<div class="lux-wrap lux-cp-hero lux-loc-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( luxport_t( 'Home' ) ) . '</a><span>/</span>';
	if ( $hub ) {
		$h .= '<a href="' . esc_url( luxport_header_url( $hub ) ) . '">' . esc_html( $o['loc_eyebrow'] ) . '</a><span>/</span>';
	}
	$h .= '<em>' . esc_html( $city ) . '</em></nav>';
	$h .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( trim( $c['province'] . ' · ' . luxport_t( '100% online' ), ' ·' ) ) . '</div>';
	$h .= '<h1>' . luxport_location_heading( luxport_location_h1( $c ), $city ) . '</h1>';
	$h .= '<div class="lux-cp-lead lux-loc-lead">' . luxport_rich_text( $c['intro'] ) . '</div>';
	$h .= '<div class="lux-cta">';
	if ( $wa ) {
		$h .= '<a class="lux-btn primary" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . esc_html( luxport_t( 'Chat on WhatsApp' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
	}
	$h .= '<a class="lux-btn ghost" href="#lux-contact">' . esc_html( luxport_t( 'Get a quote' ) ) . '</a></div>';
	$h .= '<p class="lux-loc-remote"><i aria-hidden="true"></i>' . esc_html( luxport_t( 'Every project runs online: WhatsApp, email and video calls. No meetings needed.' ) ) . '</p>';
	$h .= '</div></div>';

	// Business in {city}.
	if ( $c['local'] || $c['areas'] ) {
		$h .= '<div class="lux-sec lux-loc-local"><div class="lux-wrap"><div class="lux-loc-local-in lux-r">';
		$h .= '<div class="lux-eyebrow">' . esc_html( sprintf( luxport_t( 'Business in %s' ), $city ) ) . '</div>';
		$h .= '<h2>' . luxport_heading( luxport_t( 'Websites made for' ), sprintf( luxport_t( 'businesses in %s' ), $city ) ) . '</h2>';
		if ( $c['local'] ) {
			$h .= '<div class="lux-prose">' . luxport_rich_text( $c['local'] ) . '</div>';
		}
		$svc_links = function_exists( 'luxport_service_links_sentence' ) ? luxport_service_links_sentence( luxport_split_list( $c['services'] ) ) : '';
		if ( $svc_links ) {
			$h .= '<p class="lux-loc-svc">' . sprintf( esc_html( luxport_t( 'For businesses in %1$s, the services most often needed are %2$s.' ) ), esc_html( $city ), $svc_links ) . '</p>';
		}
		$areas = luxport_split_list( $c['areas'] );
		if ( $areas ) {
			$h .= '<div class="lux-loc-areas"><span>' . esc_html( luxport_t( 'Also serving' ) ) . '</span>';
			foreach ( $areas as $a ) {
				$h .= '<b>' . esc_html( $a ) . '</b>';
			}
			$h .= '</div>';
		}
		$h .= '</div></div></div>';
	}

	// Services (the same cards as the home page), the ones that fit this city first.
	$h .= luxport_html_services( array( 'order' => luxport_split_list( $c['services'] ) ) );

	$h .= luxport_html_online_steps();

	// Relevant projects.
	$projects = luxport_location_projects( $c['projects'] );
	if ( $projects ) {
		$h .= '<div class="lux-sec lux-loc-work"><div class="lux-wrap"><div class="lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Selected work' ) ) . '</div>';
		$h .= '<h2>' . luxport_heading( luxport_t( 'Projects that fit' ), sprintf( luxport_t( 'businesses in %s' ), $city ) ) . '</h2></div><div class="lux-cards">';
		foreach ( $projects as $i => $p ) {
			$h .= luxport_project_card( $p, $i );
		}
		$h .= '</div></div></div>';
	}

	// Local FAQ.
	$faqs = luxport_location_faqs( $c['faq'] );
	if ( $faqs ) {
		$h .= '<div class="lux-sec"><div class="lux-wrap lux-faq-wrap"><div class="lux-r lux-faq-head"><div class="lux-eyebrow">FAQ</div>';
		$h .= '<h2>' . luxport_heading( luxport_t( 'Questions from' ), $city ) . '</h2></div><div class="lux-faq">';
		foreach ( $faqs as $f ) {
			$h .= '<details class="lux-faq-item lux-r"><summary><h3>' . esc_html( $f[0] ) . '</h3><i aria-hidden="true"></i></summary><div class="lux-faq-a"><p>' . esc_html( $f[1] ) . '</p></div></details>';
		}
		$h .= '</div></div></div>';
	}

	$h .= luxport_html_quote_section();

	// Other cities.
	$h .= luxport_html_location_links( $c['key'] );

	return luxport_wrap( $h, 'lux-location' ) . luxport_location_schema( $c, $faqs );
}

/** Puts the glow on the city name inside the heading, e.g. "… in <glow>Springfield</glow>". */
function luxport_location_heading( $h1, $city ) {
	$pos = '' !== $city ? strrpos( $h1, $city ) : false;
	if ( false === $pos ) {
		return esc_html( $h1 );
	}
	return esc_html( substr( $h1, 0, $pos ) ) . '<span class="lux-shine">' . esc_html( $city ) . '</span>' . esc_html( substr( $h1, $pos + strlen( $city ) ) );
}

/** Links to the other cities (internal links help Google find every page). */
function luxport_html_location_links( $current = '' ) {
	$links = '';
	foreach ( luxport_locations_all() as $c ) {
		if ( $c['key'] === $current || ! $c['url'] ) {
			continue;
		}
		$links .= '<a href="' . esc_url( luxport_header_url( $c['url'] ) ) . '">' . esc_html( $c['title'] ) . '</a>';
	}
	if ( ! $links ) {
		return '';
	}
	return '<div class="lux-sec lux-loc-others"><div class="lux-wrap lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Other service areas' ) ) . '</div><div class="lux-loc-chips">' . $links . '</div></div></div>';
}

/** Service (area served = this city) + FAQPage. */
function luxport_location_schema( $c, $faqs ) {
	$o = luxport_get_settings();
	if ( empty( $o['schema_enabled'] ) ) {
		return '';
	}
	$url   = is_singular() ? get_permalink() : ( $c['url'] ? luxport_header_url( $c['url'] ) : home_url( '/' ) );
	$lang  = 'id' === luxport_lang() ? 'id-ID' : 'en';
	$names = array();
	foreach ( luxport_query( 'luxport_service' ) as $s ) {
		$names[] = get_the_title( $s );
	}
	$graph   = array();
	$graph[] = array(
		'@type'            => 'Service',
		'@id'              => $url . '#service',
		'name'             => luxport_location_h1( $c ),
		'serviceType'      => $names ? $names : array( 'Web development', 'SEO' ),
		'description'      => luxport_plain( $c['intro'] ),
		'url'              => $url,
		'inLanguage'       => $lang,
		'provider'         => array(
			'@type' => 'Person',
			'@id'   => luxport_person_id(),
			'name'  => $o['person_name'],
			'url'   => home_url( '/' ),
		),
		'areaServed'       => array(
			'@type'            => 'City',
			'name'             => $c['title'],
			'containedInPlace' => array( '@type' => 'AdministrativeArea', 'name' => $c['province'] ),
		),
		'availableChannel' => array(
			'@type'       => 'ServiceChannel',
			'name'        => luxport_t( 'Online (WhatsApp, email and video calls)' ),
			'serviceUrl'  => $url,
		),
	);
	if ( $faqs ) {
		$q = array();
		foreach ( $faqs as $f ) {
			$q[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
		}
		$graph[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'inLanguage' => $lang, 'mainEntity' => $q );
	}
	return '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

/* ---------- [luxport_locations] — the "Service areas" page ---------- */

function luxport_html_locations_hub( $atts = array() ) {
	$atts   = shortcode_atts( array( 'image' => '' ), $atts, 'luxport_locations' );
	$o      = luxport_get_settings();
	$groups = array();
	foreach ( luxport_locations_all() as $c ) {
		$groups[ $c['region'] ? $c['region'] : '—' ][] = $c;
	}
	$h  = '<div class="lux-wrap lux-cp-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( luxport_t( 'Home' ) ) . '</a><span>/</span><em>' . esc_html( $o['loc_eyebrow'] ) . '</em></nav>';
	$h .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['loc_eyebrow'] ) . '</div>';
	$h .= '<h1>' . luxport_heading( $o['loc_title'], $o['loc_highlight'] ) . '</h1>';
	if ( $o['loc_lead'] ) {
		$h .= '<p class="lux-cp-lead">' . esc_html( $o['loc_lead'] ) . '</p>';
	}
	$h .= '<p class="lux-loc-remote"><i aria-hidden="true"></i>' . esc_html( luxport_t( 'Every project runs online: WhatsApp, email and video calls. No meetings needed.' ) ) . '</p>';
	$h .= '</div></div>';
	$h .= function_exists( 'luxport_hub_image' ) ? luxport_hub_image( $atts['image'] ) : '';

	$pattern = trim( (string) $o['loc_region_h2'] );
	foreach ( $groups as $region => $cities ) {
		$title = ( '—' !== $region && false !== strpos( $pattern, '%s' ) ) ? sprintf( $pattern, $region ) : $region;
		$h    .= '<div class="lux-sec lux-loc-group"><div class="lux-wrap"><h2 class="lux-r">' . esc_html( $title ) . '</h2><div class="lux-loc-grid">';
		foreach ( $cities as $c ) {
			$tag   = $c['url'] ? 'a' : 'div';
			$href  = $c['url'] ? ' href="' . esc_url( luxport_header_url( $c['url'] ) ) . '"' : '';
			$h    .= '<' . $tag . ' class="lux-loc-card lux-r"' . $href . '><small>' . esc_html( $c['province'] ) . '</small><strong>' . esc_html( $c['title'] ) . '</strong>';
			$h    .= $c['card'] ? '<p>' . esc_html( $c['card'] ) . '</p>' : '';
			$h    .= ! empty( $c['need'] ) ? '<p class="lux-loc-need">' . esc_html( $c['need'] ) . '</p>' : '';
			$h    .= $c['url'] ? '<span>' . esc_html( luxport_t( 'View page' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</span>' : '';
			$h    .= '</' . $tag . '>';
		}
		$h .= '</div></div></div>';
	}

	// How remote projects work.
	$steps = luxport_location_faqs( $o['loc_steps'] );
	if ( $steps && function_exists( 'luxport_html_online_steps' ) ) {
		$h .= luxport_html_online_steps(
			array(
				'eyebrow'   => luxport_t( 'How we work' ),
				'title'     => $o['loc_steps_title'],
				'highlight' => '',
				'steps'     => $steps,
			)
		);
	}

	// FAQ.
	$faqs = luxport_location_faqs( $o['loc_faq'] );
	if ( function_exists( 'luxport_html_faq_block' ) ) {
		$h .= luxport_html_faq_block( $faqs );
	}

	$h .= '<div class="lux-sec"><div class="lux-wrap"><div class="lux-contact lux-r"><h2>' . luxport_heading( luxport_t( 'Not on the list?' ), luxport_t( 'Let\'s talk anyway' ) ) . '</h2>';
	$h .= '<p class="lux-lead">' . esc_html( luxport_t( 'Because every project runs online, I can work with businesses anywhere in Indonesia and abroad.' ) ) . '</p>';
	$h .= '<div class="lux-cta lux-cta-center"><a class="lux-btn primary" href="' . esc_url( luxport_contact_link() ) . '">' . esc_html( luxport_t( 'Get a quote' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></div></div></div></div>';
	$schema = function_exists( 'luxport_faq_schema' ) ? luxport_faq_schema( $faqs ) : '';
	return luxport_wrap( $h, 'lux-locations' ) . $schema;
}

add_shortcode( 'luxport_location', 'luxport_html_location_page' );
add_shortcode( 'luxport_locations', 'luxport_html_locations_hub' );
