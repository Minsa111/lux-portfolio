<?php
/**
 * Service pages: [luxport_service_page service="web-development"] for one service and
 * [luxport_services_page] for the overview. The text lives on each Service
 * (Lux Portfolio → Services → "Service page" box).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once LUXPORT_DIR . 'includes/service-pages-data.php';

/** Extra fields on a Service for its own page. */
function luxport_service_page_fields() {
	return array(
		'_luxport_svc_key'      => array( 'Service key used in the shortcode, e.g. seo → [luxport_service_page service="seo"] (same in every language)', 'text' ),
		'_luxport_svc_url'      => array( 'Address of this service\'s page, e.g. /layanan/jasa-seo/ or /en/services/seo/', 'text' ),
		'_luxport_svc_h1'       => array( 'Page heading (H1). Put the glowing words between *stars*, e.g. Jasa SEO & GEO: *Ranking di Google*', 'text' ),
		'_luxport_svc_anchor'   => array( 'Link text used when other pages link here, e.g. jasa SEO / SEO services', 'text' ),
		'_luxport_svc_lead'     => array( 'Intro paragraph under the heading', 'textarea' ),
		'_luxport_svc_body'     => array( 'Main content. Start a new section with "## Heading" on its own line; the lines under it are paragraphs.', 'textarea' ),
		'_luxport_svc_who'      => array( 'Who it is for: one per line, "Title | text"', 'textarea' ),
		'_luxport_svc_tech'     => array( 'Tools & platforms (comma separated)', 'text' ),
		'_luxport_svc_faq'      => array( 'FAQ: one per line, "Question | Answer"', 'textarea' ),
		'_luxport_svc_projects' => array( 'Projects to show: their website addresses, comma separated (empty = newest 3)', 'text' ),
	);
}

/* ---------- starter content ---------- */

/**
 * Fills the "Service page" fields of the existing Services (matched by title, then by order).
 * Only empty fields are filled, plus fields that still hold the other language's starter text.
 */
function luxport_seed_service_pages() {
	$posts = get_posts( array( 'post_type' => 'luxport_service', 'post_status' => array( 'publish', 'draft', 'private' ), 'posts_per_page' => -1, 'lang' => '', 'suppress_filters' => true, 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) ) );
	if ( ! $posts ) {
		return;
	}
	$lists = array( 'id' => luxport_service_page_list( 'id' ), 'en' => luxport_service_page_list( 'en' ) );
	$pos   = array();
	foreach ( $posts as $p ) {
		$lang = function_exists( 'pll_get_post_language' ) && pll_get_post_language( $p->ID ) ? pll_get_post_language( $p->ID ) : luxport_seed_lang();
		$lang = 'id' === $lang ? 'id' : 'en';
		$pos[ $lang ] = isset( $pos[ $lang ] ) ? $pos[ $lang ] + 1 : 0;

		$row = null;
		foreach ( $lists[ $lang ] as $r ) {
			if ( in_array( trim( $p->post_title ), $r['match'], true ) ) {
				$row = $r;
				break;
			}
		}
		if ( ! $row && isset( $lists[ $lang ][ $pos[ $lang ] ] ) && ! get_post_meta( $p->ID, '_luxport_svc_key', true ) ) {
			$row = $lists[ $lang ][ $pos[ $lang ] ];
		}
		if ( ! $row ) {
			continue;
		}
		$other = 'id' === $lang ? 'en' : 'id';
		$twin  = null;
		foreach ( $lists[ $other ] as $r ) {
			if ( $r['key'] === $row['key'] ) {
				$twin = $r;
			}
		}
		$values = array(
			'_luxport_svc_key'      => array( $row['key'], $row['key'] ),
			'_luxport_svc_url'      => array( $row['url'], $twin ? $twin['url'] : '' ),
			'_luxport_svc_h1'       => array( $row['h1'], $twin ? $twin['h1'] : '' ),
			'_luxport_svc_anchor'   => array( $row['anchor'], $twin ? $twin['anchor'] : '' ),
			'_luxport_svc_lead'     => array( $row['lead'], $twin ? $twin['lead'] : '' ),
			'_luxport_svc_body'     => array( $row['body'], $twin ? $twin['body'] : '' ),
			'_luxport_svc_who'      => array( $row['who'], $twin ? $twin['who'] : '' ),
			'_luxport_svc_tech'     => array( $row['tech'], $twin ? $twin['tech'] : '' ),
			'_luxport_svc_faq'      => array( $row['faq'], $twin ? $twin['faq'] : '' ),
			'_luxport_svc_projects' => array( $row['projects'], $row['projects'] ),
		);
		foreach ( $values as $k => $v ) {
			$cur = (string) get_post_meta( $p->ID, $k, true );
			if ( '' === trim( $cur ) || ( '' !== $v[1] && $cur === $v[1] && $v[0] !== $v[1] ) ) {
				update_post_meta( $p->ID, $k, $v[0] );
			}
		}
	}
}

/* ---------- data ---------- */

function luxport_service_page_data( $p ) {
	$get = function ( $k ) use ( $p ) {
		return (string) get_post_meta( $p->ID, $k, true );
	};
	return array(
		'id'       => $p->ID,
		'key'      => $get( '_luxport_svc_key' ),
		'title'    => get_the_title( $p ),
		'text'     => $p->post_content,
		'icon'     => $get( '_luxport_icon' ),
		'price'    => $get( '_luxport_price' ),
		'features' => luxport_split_list( $get( '_luxport_features' ), "\n" ),
		'url'      => $get( '_luxport_svc_url' ),
		'h1'       => $get( '_luxport_svc_h1' ),
		'anchor'   => $get( '_luxport_svc_anchor' ),
		'lead'     => $get( '_luxport_svc_lead' ),
		'body'     => $get( '_luxport_svc_body' ),
		'who'      => $get( '_luxport_svc_who' ),
		'tech'     => $get( '_luxport_svc_tech' ),
		'faq'      => $get( '_luxport_svc_faq' ),
		'projects' => $get( '_luxport_svc_projects' ),
	);
}

/** All services (language being shown) with their page data, keyed by service key. */
function luxport_service_pages_all() {
	static $cache = array();
	$lang = luxport_lang();
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}
	$out = array();
	foreach ( luxport_query( 'luxport_service' ) as $p ) {
		$d = luxport_service_page_data( $p );
		$out[ $d['key'] ? $d['key'] : 'svc-' . $p->ID ] = $d;
	}
	$cache[ $lang ] = $out;
	return $out;
}

/** "Jasa SEO & *Ranking*" → escaped HTML with the starred words glowing. */
function luxport_star_heading( $text ) {
	$parts = explode( '*', (string) $text );
	$html  = '';
	foreach ( $parts as $i => $part ) {
		$html .= 1 === $i % 2 ? '<span class="lux-shine">' . esc_html( $part ) . '</span>' : esc_html( $part );
	}
	return $html;
}

/** Plain heading text (stars removed), for schema and titles. */
function luxport_star_plain( $text ) {
	return trim( str_replace( '*', '', (string) $text ) );
}

/** "Title | text" lines → [[title, text], …] */
function luxport_pipe_pairs( $text ) {
	$out = array();
	foreach ( luxport_split_list( $text, "\n" ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
			$out[] = $parts;
		}
	}
	return $out;
}

/** "## Heading" + paragraphs → section blocks. */
function luxport_body_sections( $text ) {
	$sections = array();
	$cur      = null;
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( 0 === strpos( $line, '## ' ) ) {
			if ( $cur ) {
				$sections[] = $cur;
			}
			$cur = array( 'h' => trim( substr( $line, 3 ) ), 'p' => array() );
		} else {
			if ( ! $cur ) {
				$cur = array( 'h' => '', 'p' => array() );
			}
			$cur['p'][] = $line;
		}
	}
	if ( $cur ) {
		$sections[] = $cur;
	}
	return $sections;
}

/** Shared "how we work" block (also on the location pages). */
function luxport_html_online_steps( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'eyebrow'   => luxport_t( 'How we work' ),
			'title'     => luxport_t( 'Fully online,' ),
			'highlight' => luxport_t( 'from first chat to launch' ),
			'steps'     => array(
				array( luxport_t( 'Chat' ), luxport_t( 'Tell me about your business on WhatsApp or a video call.' ) ),
				array( luxport_t( 'Plan & quote' ), luxport_t( 'You get a clear plan, timeline and price before any work starts.' ) ),
				array( luxport_t( 'Build & review' ), luxport_t( 'Follow the work on a preview link and send feedback at every stage.' ) ),
				array( luxport_t( 'Launch & support' ), luxport_t( 'Your site goes live with SEO set up, and I show you how to manage it.' ) ),
			),
		)
	);
	$steps = $args['steps'];
	if ( ! $steps ) {
		return '';
	}
	$cols = count( $steps ) < 4 ? ' lux-loc-steps-' . count( $steps ) : '';
	$h    = '<div class="lux-sec lux-loc-steps' . $cols . '"><div class="lux-wrap"><div class="lux-r"><div class="lux-eyebrow">' . esc_html( $args['eyebrow'] ) . '</div>';
	$h   .= '<h2>' . luxport_heading( $args['title'], $args['highlight'] ) . '</h2></div><ol class="lux-loc-step-list">';
	foreach ( $steps as $i => $s ) {
		$h .= '<li class="lux-r"><span class="lux-loc-num">' . ( $i + 1 ) . '</span><h3>' . esc_html( $s[0] ) . '</h3><p>' . luxport_gbp_link( esc_html( $s[1] ) ) . '</p></li>';
	}
	return $h . '</ol></div></div>';
}

/** Links the words "Google Business Profile" (already escaped text) to Google's page. */
function luxport_gbp_link( $escaped ) {
	$url = (string) apply_filters( 'luxport_gbp_url', 'https://www.google.com/business/' );
	return preg_replace( '/Google Business Profile/', '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">Google Business Profile</a>', $escaped, 1 );
}

/** Optional illustration under a hero: [shortcode image="123"] (attachment ID, alt from the media library). */
function luxport_hub_image( $id ) {
	$id = absint( $id );
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return '';
	}
	$img = wp_get_attachment_image( $id, 'large', false, array( 'class' => 'lux-hub-img-el', 'decoding' => 'async', 'sizes' => '(max-width: 1200px) 100vw, 1200px' ) );
	return $img ? '<div class="lux-wrap"><figure class="lux-hub-img lux-r">' . $img . '</figure></div>' : '';
}

/** FAQ block in the lux-faq style. $faqs = array of [question, answer]. */
function luxport_html_faq_block( $faqs, $eyebrow = 'FAQ' ) {
	if ( ! $faqs ) {
		return '';
	}
	$h  = '<div class="lux-sec"><div class="lux-wrap lux-faq-wrap"><div class="lux-r lux-faq-head"><div class="lux-eyebrow">' . esc_html( $eyebrow ) . '</div>';
	$h .= '<h2>' . luxport_heading( luxport_t( 'Frequently asked' ), luxport_t( 'questions' ) ) . '</h2></div><div class="lux-faq">';
	foreach ( $faqs as $f ) {
		$h .= '<details class="lux-faq-item lux-r"><summary><h3>' . esc_html( $f[0] ) . '</h3><i aria-hidden="true"></i></summary><div class="lux-faq-a"><p>' . esc_html( $f[1] ) . '</p></div></details>';
	}
	return $h . '</div></div></div>';
}

/** FAQPage JSON-LD for a page (respects the schema setting). */
function luxport_faq_schema( $faqs ) {
	$o = luxport_get_settings();
	if ( ! $faqs || empty( $o['schema_enabled'] ) ) {
		return '';
	}
	$url = is_singular() ? get_permalink() : home_url( '/' );
	$q   = array();
	foreach ( $faqs as $f ) {
		$q[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'@id'        => $url . '#faq',
		'inLanguage' => 'id' === luxport_lang() ? 'id-ID' : 'en',
		'mainEntity' => $q,
	);
	return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

/** Quote form section; $preselect = a service title to choose in the form. */
function luxport_html_quote_section( $preselect = '' ) {
	$wa = luxport_whatsapp_url();
	$h  = '<div class="lux-sec" id="lux-contact"><div class="lux-wrap lux-loc-contact"><div class="lux-r lux-loc-contact-head"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Start your project' ) ) . '</div>';
	$h .= '<h2>' . luxport_heading( luxport_t( 'Tell me about' ), luxport_t( 'your project' ) ) . '</h2><p class="lux-lead">' . esc_html( luxport_t( 'I usually reply within 24 hours.' ) ) . '</p>';
	if ( $wa ) {
		$h .= '<a class="lux-btn ghost" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . esc_html( luxport_t( 'Chat on WhatsApp' ) ) . '</a>';
	}
	$form = luxport_html_quote_form();
	if ( $preselect ) {
		$opt  = '<option value="' . esc_attr( $preselect ) . '"';
		$form = str_replace( $opt . '>', $opt . ' selected>', $form );
	}
	return $h . '</div><div class="lux-cp-form lux-r">' . $form . '</div></div></div>';
}

/** Links to services in a sentence: "a, b and c". */
function luxport_service_links_sentence( $keys ) {
	$all   = luxport_service_pages_all();
	$links = array();
	foreach ( $keys as $k ) {
		$k = trim( $k );
		if ( isset( $all[ $k ] ) && $all[ $k ]['url'] ) {
			$text    = $all[ $k ]['anchor'] ? $all[ $k ]['anchor'] : $all[ $k ]['title'];
			$links[] = '<a href="' . esc_url( luxport_header_url( $all[ $k ]['url'] ) ) . '">' . esc_html( $text ) . '</a>';
		}
	}
	if ( ! $links ) {
		return '';
	}
	$last = array_pop( $links );
	return $links ? implode( ', ', $links ) . ' ' . esc_html( luxport_t( 'and' ) ) . ' ' . $last : $last;
}

/* ---------- [luxport_service_page service="seo"] ---------- */

function luxport_html_service_page( $atts = array() ) {
	$atts = shortcode_atts( array( 'service' => '' ), $atts, 'luxport_service_page' );
	$all  = luxport_service_pages_all();
	$key  = luxport_service_key_alias( sanitize_title( $atts['service'] ) );
	$s    = isset( $all[ $key ] ) ? $all[ $key ] : luxport_service_page_find( $key, $all );
	if ( ! $s ) {
		$keys = implode( ', ', array_filter( array_keys( $all ), function ( $k ) { return 0 !== strpos( $k, 'svc-' ); } ) );
		return current_user_can( 'edit_posts' ) ? '<p><strong>Lux Portfolio:</strong> ' . esc_html( sprintf( 'No service with the key "%1$s". Keys in use: %2$s. Set the key in Lux Portfolio > Services > open the service > "Service page" box.', $atts['service'], $keys ? $keys : 'none yet' ) ) . '</p>' : '';
	}
	$o   = luxport_get_settings();
	$hub = trim( (string) $o['svp_hub_url'] );
	$h1  = $s['h1'] ? $s['h1'] : $s['title'];
	$wa  = luxport_whatsapp_url();
	if ( $wa ) {
		$wa = strtok( $wa, '?' ) . '?text=' . rawurlencode( luxport_wa_hello( 'Hi %1$s, I am interested in your %2$s service.', 'Hi, I am interested in your %s service.', html_entity_decode( wp_strip_all_tags( $s['title'] ), ENT_QUOTES, 'UTF-8' ) ) );
	}

	// Hero.
	$h  = '<div class="lux-wrap lux-cp-hero lux-svp-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( luxport_t( 'Home' ) ) . '</a><span>/</span>';
	if ( $hub ) {
		$h .= '<a href="' . esc_url( luxport_header_url( $hub ) ) . '">' . esc_html( $o['svp_eyebrow'] ) . '</a><span>/</span>';
	}
	$h .= '<em>' . esc_html( $s['title'] ) . '</em></nav>';
	$h .= '<div class="lux-r"><div class="lux-eyebrow">' . luxport_service_svg( $s['icon'] ) . ' ' . esc_html( $s['title'] ) . '</div>';
	$h .= '<h1>' . luxport_star_heading( $h1 ) . '</h1>';
	$h .= '<div class="lux-cp-lead lux-loc-lead">' . luxport_rich_text( $s['lead'] ? $s['lead'] : $s['text'] ) . '</div>';
	$h .= '<div class="lux-cta">';
	if ( $wa ) {
		$h .= '<a class="lux-btn primary" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . esc_html( luxport_t( 'Chat on WhatsApp' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
	}
	$h .= '<a class="lux-btn ghost" href="#lux-contact">' . esc_html( luxport_t( 'Get a quote' ) ) . '</a></div>';
	$h .= '<p class="lux-loc-remote"><i aria-hidden="true"></i>' . esc_html( luxport_t( 'Every project runs online: WhatsApp, email and video calls. No meetings needed.' ) ) . '</p>';
	$h .= '</div></div>';

	// What's included + tools.
	$tech = luxport_split_list( $s['tech'] );
	if ( $s['features'] || $tech ) {
		$h .= '<div class="lux-sec lux-svp-inc"><div class="lux-wrap"><div class="lux-svp-inc-in lux-r">';
		$h .= '<div><div class="lux-eyebrow">' . esc_html( luxport_t( 'What is included' ) ) . '</div><h2>' . luxport_heading( luxport_t( 'Everything you need,' ), luxport_t( 'in one place' ) ) . '</h2>';
		if ( $s['price'] ) {
			$h .= '<p class="lux-price">' . esc_html( $s['price'] ) . '</p>';
		}
		$h .= '</div><div>';
		if ( $s['features'] ) {
			$h .= '<ul class="lux-features">';
			foreach ( $s['features'] as $f ) {
				$h .= '<li>' . esc_html( $f ) . '</li>';
			}
			$h .= '</ul>';
		}
		if ( $tech ) {
			$h .= '<div class="lux-loc-areas"><span>' . esc_html( luxport_t( 'Tools & platforms' ) ) . '</span>';
			foreach ( $tech as $t ) {
				$h .= '<b>' . esc_html( $t ) . '</b>';
			}
			$h .= '</div>';
		}
		$h .= '</div></div></div></div>';
	}

	// Main content.
	$sections = luxport_body_sections( $s['body'] );
	if ( $sections ) {
		$h .= '<div class="lux-sec lux-svp-body"><div class="lux-wrap lux-svp-grid">';
		foreach ( $sections as $sec ) {
			$h .= '<section class="lux-cs-block lux-r">' . ( $sec['h'] ? '<h2>' . esc_html( $sec['h'] ) . '</h2>' : '' ) . '<div class="lux-prose">';
			foreach ( $sec['p'] as $para ) {
				$h .= '<p>' . esc_html( $para ) . '</p>';
			}
			$h .= '</div></section>';
		}
		$h .= '</div></div>';
	}

	// Who it's for.
	$who = luxport_pipe_pairs( $s['who'] );
	if ( $who ) {
		$h .= '<div class="lux-sec"><div class="lux-wrap"><div class="lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Who it is for' ) ) . '</div>';
		$h .= '<h2>' . luxport_heading( luxport_t( 'A good fit for' ), luxport_t( 'businesses like yours' ) ) . '</h2></div><div class="lux-svp-who">';
		foreach ( $who as $w ) {
			$h .= '<div class="lux-svp-who-card lux-r"><h3>' . esc_html( $w[0] ) . '</h3><p>' . esc_html( $w[1] ) . '</p></div>';
		}
		$h .= '</div></div></div>';
	}

	$h .= luxport_html_online_steps();

	// Projects.
	$projects = function_exists( 'luxport_location_projects' ) ? luxport_location_projects( $s['projects'] ) : array();
	if ( $projects ) {
		$h .= '<div class="lux-sec lux-loc-work"><div class="lux-wrap"><div class="lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Selected work' ) ) . '</div>';
		$h .= '<h2>' . luxport_heading( luxport_t( 'Recent projects' ), '' ) . '</h2></div><div class="lux-cards">';
		foreach ( $projects as $i => $p ) {
			$h .= luxport_project_card( $p, $i );
		}
		$h .= '</div></div></div>';
	}

	// FAQ.
	$faqs = luxport_pipe_pairs( $s['faq'] );
	if ( $faqs ) {
		$h .= '<div class="lux-sec"><div class="lux-wrap lux-faq-wrap"><div class="lux-r lux-faq-head"><div class="lux-eyebrow">FAQ</div>';
		$h .= '<h2>' . luxport_heading( luxport_t( 'Questions about' ), $s['title'] ) . '</h2></div><div class="lux-faq">';
		foreach ( $faqs as $f ) {
			$h .= '<details class="lux-faq-item lux-r"><summary><h3>' . esc_html( $f[0] ) . '</h3><i aria-hidden="true"></i></summary><div class="lux-faq-a"><p>' . esc_html( $f[1] ) . '</p></div></details>';
		}
		$h .= '</div></div></div>';
	}

	// Cities (links to the location pages) + other services.
	$h .= luxport_html_service_cities( $s );
	$h .= luxport_html_other_services( $key );

	$h .= luxport_html_quote_section( $s['title'] );

	return luxport_wrap( $h, 'lux-service-page' ) . luxport_service_page_schema( $s, $faqs );
}

/** "Available for businesses in …" → links to every location page. */
function luxport_html_service_cities( $s ) {
	if ( ! function_exists( 'luxport_locations_all' ) ) {
		return '';
	}
	$links = '';
	foreach ( luxport_locations_all() as $c ) {
		if ( $c['url'] ) {
			$links .= '<a href="' . esc_url( luxport_header_url( $c['url'] ) ) . '">' . esc_html( $c['title'] ) . '</a>';
		}
	}
	if ( ! $links ) {
		return '';
	}
	$label = $s['anchor'] ? $s['anchor'] : $s['title'];
	return '<div class="lux-sec lux-loc-others"><div class="lux-wrap lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Service areas' ) ) . '</div><h2 class="lux-svp-small">' . esc_html( sprintf( luxport_t( '%s for businesses in' ), luxport_mb_ucfirst( $label ) ) ) . '</h2><div class="lux-loc-chips">' . $links . '</div></div></div>';
}

function luxport_mb_ucfirst( $s ) {
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 ) : ucfirst( $s );
}

/** Links to the other service pages. */
function luxport_html_other_services( $current ) {
	$links = '';
	foreach ( luxport_service_pages_all() as $k => $s ) {
		if ( $k !== $current && $s['url'] ) {
			$links .= '<a href="' . esc_url( luxport_header_url( $s['url'] ) ) . '">' . luxport_service_svg( $s['icon'] ) . ' ' . esc_html( $s['title'] ) . '</a>';
		}
	}
	return $links ? '<div class="lux-sec lux-loc-others lux-svp-others"><div class="lux-wrap lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Other services' ) ) . '</div><div class="lux-loc-chips">' . $links . '</div></div></div>' : '';
}

/** Service + FAQPage. */
function luxport_service_page_schema( $s, $faqs ) {
	$o = luxport_get_settings();
	if ( empty( $o['schema_enabled'] ) ) {
		return '';
	}
	$url   = is_singular() ? get_permalink() : ( $s['url'] ? luxport_header_url( $s['url'] ) : home_url( '/' ) );
	$lang  = 'id' === luxport_lang() ? 'id-ID' : 'en';
	$areas = array( array( '@type' => 'Country', 'name' => 'Indonesia' ) );
	if ( function_exists( 'luxport_locations_all' ) ) {
		foreach ( luxport_locations_all() as $c ) {
			$areas[] = array( '@type' => 'City', 'name' => $c['title'] );
		}
	}
	$service = array(
		'@type'            => 'Service',
		'@id'              => $url . '#service',
		'name'             => luxport_star_plain( $s['h1'] ? $s['h1'] : $s['title'] ),
		'serviceType'      => $s['title'],
		'description'      => luxport_plain( $s['lead'] ? $s['lead'] : $s['text'] ),
		'url'              => $url,
		'inLanguage'       => $lang,
		'provider'         => array( '@type' => 'Person', '@id' => luxport_person_id(), 'name' => $o['person_name'], 'url' => home_url( '/' ) ),
		'areaServed'       => $areas,
		'availableChannel' => array( '@type' => 'ServiceChannel', 'name' => luxport_t( 'Online (WhatsApp, email and video calls)' ), 'serviceUrl' => $url ),
	);
	if ( $s['features'] ) {
		$service['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => $s['title'],
			'itemListElement' => array_map(
				function ( $f ) {
					return array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $f ) );
				},
				$s['features']
			),
		);
	}
	$graph = array( $service );
	if ( $faqs ) {
		$q = array();
		foreach ( $faqs as $f ) {
			$q[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
		}
		$graph[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'inLanguage' => $lang, 'mainEntity' => $q );
	}
	return '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

/* ---------- [luxport_services_page] — the services overview ---------- */

function luxport_html_services_overview( $atts = array() ) {
	$atts = shortcode_atts( array( 'image' => '' ), $atts, 'luxport_services_page' );
	$o    = luxport_get_settings();
	$h  = '<div class="lux-wrap lux-cp-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( luxport_t( 'Home' ) ) . '</a><span>/</span><em>' . esc_html( $o['svp_eyebrow'] ) . '</em></nav>';
	$h .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['svp_eyebrow'] ) . '</div>';
	$h .= '<h1>' . luxport_heading( $o['svp_title'], $o['svp_highlight'] ) . '</h1>';
	if ( $o['svp_lead'] ) {
		$h .= '<p class="lux-cp-lead">' . esc_html( $o['svp_lead'] ) . '</p>';
	}
	$h .= '<p class="lux-loc-remote"><i aria-hidden="true"></i>' . esc_html( luxport_t( 'Every project runs online: WhatsApp, email and video calls. No meetings needed.' ) ) . '</p>';
	$h .= '</div></div>';
	$h .= luxport_hub_image( $atts['image'] );

	$h .= '<div class="lux-sec"><div class="lux-wrap">';
	if ( '' !== trim( (string) $o['svp_cards_title'] ) ) {
		$h .= '<h2 class="lux-svp-list-title lux-r">' . esc_html( $o['svp_cards_title'] ) . '</h2>';
	}
	$h .= '<div class="lux-svp-list">';
	foreach ( luxport_service_pages_all() as $s ) {
		$tag  = $s['url'] ? 'a' : 'div';
		$href = $s['url'] ? ' href="' . esc_url( luxport_header_url( $s['url'] ) ) . '"' : '';
		$h   .= '<' . $tag . ' class="lux-svp-card lux-r"' . $href . '><div class="lux-ico" aria-hidden="true">' . luxport_service_svg( $s['icon'] ) . '</div>';
		$h   .= '<h3>' . esc_html( $s['title'] ) . '</h3><p>' . esc_html( luxport_plain( $s['text'] ) ) . '</p>';
		if ( $s['features'] ) {
			$h .= '<ul class="lux-features">';
			foreach ( array_slice( $s['features'], 0, 4 ) as $f ) {
				$h .= '<li>' . esc_html( $f ) . '</li>';
			}
			$h .= '</ul>';
		}
		$h .= $s['url'] ? '<span class="lux-svp-more">' . esc_html( luxport_t( 'Learn more' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</span>' : '';
		$h .= '</' . $tag . '>';
	}
	$h .= '</div></div></div>';

	$h .= luxport_html_online_steps();
	if ( function_exists( 'luxport_html_location_links' ) ) {
		$h .= luxport_html_location_links( '' );
	}
	$h .= luxport_html_quote_section();
	return luxport_wrap( $h, 'lux-services-page' );
}

add_shortcode( 'luxport_service_page', 'luxport_html_service_page' );

/** Other spellings people use for the four service keys. */
function luxport_service_key_alias( $key ) {
	$alias = array(
		'web'                 => 'web-development',
		'website'             => 'web-development',
		'webdev'              => 'web-development',
		'jasa-pembuatan-website' => 'web-development',
		'seo-geo'             => 'seo',
		'jasa-seo'            => 'seo',
		'marketing'           => 'digital-marketing',
		'jasa-digital-marketing' => 'digital-marketing',
		'care'                => 'website-care',
		'maintenance'         => 'website-care',
		'website-maintenance' => 'website-care',
		'jasa-maintenance-website' => 'website-care',
	);
	return isset( $alias[ $key ] ) ? $alias[ $key ] : $key;
}

/**
 * Finds a service whose "Service page" key was never filled in (for example when the
 * starter text could not be matched), by its title in either language.
 */
function luxport_service_page_find( $key, $all ) {
	foreach ( array( 'id', 'en' ) as $lang ) {
		foreach ( luxport_service_page_list( $lang ) as $row ) {
			if ( $row['key'] !== $key ) {
				continue;
			}
			foreach ( $all as $d ) {
				if ( in_array( trim( $d['title'] ), $row['match'], true ) ) {
					return $d;
				}
			}
		}
	}
	return null;
}

/* One shortcode per service: [luxport_service_web_development], [luxport_service_seo], … */
foreach ( array( 'web-development', 'seo', 'digital-marketing', 'website-care' ) as $luxport_svc_key ) {
	add_shortcode(
		'luxport_service_' . str_replace( '-', '_', $luxport_svc_key ),
		function () use ( $luxport_svc_key ) {
			return luxport_html_service_page( array( 'service' => $luxport_svc_key ) );
		}
	);
}
unset( $luxport_svc_key );

/* Services list in the admin: a column with the ready-to-copy shortcode. */
function luxport_service_columns( $cols ) {
	$out = array();
	foreach ( $cols as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'title' === $k ) {
			$out['luxport_shortcode'] = 'Page shortcode';
		}
	}
	return $out;
}
add_filter( 'manage_luxport_service_posts_columns', 'luxport_service_columns' );

function luxport_service_column_content( $col, $post_id ) {
	if ( 'luxport_shortcode' !== $col ) {
		return;
	}
	$key = (string) get_post_meta( $post_id, '_luxport_svc_key', true );
	if ( '' === $key ) {
		echo '<em>' . esc_html__( 'Set a key in the "Service page" box', 'lux-portfolio' ) . '</em>';
		return;
	}
	echo '<code style="user-select:all">[luxport_service_page service="' . esc_html( $key ) . '"]</code>';
}
add_action( 'manage_luxport_service_posts_custom_column', 'luxport_service_column_content', 10, 2 );
add_shortcode( 'luxport_services_page', 'luxport_html_services_overview' );
