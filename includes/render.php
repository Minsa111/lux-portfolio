<?php
/**
 * Front-end output: shortcodes that render the lux design from WordPress data.
 *
 * [luxport_portfolio]  whole page (nav, hero, about, experience, projects, services, contact, footer)
 * [luxport_hero nav="yes|no"] [luxport_about] [luxport_experience] [luxport_projects count="6"] [luxport_services] [luxport_faq] [luxport_contact]
 * [luxport_schema]  only the Person/ProfilePage/FAQPage JSON-LD (no visible output)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- helpers ---------- */

/** "Heading <span class=lux-shine>glowing words</span>" */
function luxport_heading( $text, $glow ) {
	$out = esc_html( $text );
	if ( '' !== trim( (string) $glow ) ) {
		$out .= ' <span class="lux-shine">' . esc_html( $glow ) . '</span>';
	}
	return $out;
}

/** Gradient SVG placeholder used until a real image is uploaded. */
function luxport_placeholder( $kind, $label = '', $variant = 0 ) {
	$pairs = array( array( '#7c3aed', '#ec4899' ), array( '#ec4899', '#3b0764' ), array( '#a855f7', '#f472b6' ), array( '#6d28d9', '#db2777' ) );
	$c     = $pairs[ $variant % count( $pairs ) ];
	if ( 'avatar' === $kind ) {
		$svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='{$c[0]}'/><stop offset='1' stop-color='{$c[1]}'/></linearGradient></defs><rect width='400' height='400' fill='url(#g)'/><circle cx='200' cy='165' r='72' fill='#fff' fill-opacity='.85'/><path d='M60 400c0-85 63-150 140-150s140 65 140 150z' fill='#fff' fill-opacity='.85'/></svg>";
	} elseif ( 'portrait' === $kind ) {
		$svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 500'><defs><linearGradient id='g' x1='0' y1='1' x2='1' y2='0'><stop offset='0' stop-color='#ec4899'/><stop offset='.6' stop-color='#a855f7'/><stop offset='1' stop-color='#1e1035'/></linearGradient></defs><rect width='400' height='500' fill='url(#g)'/><circle cx='200' cy='200' r='80' fill='#fff' fill-opacity='.8'/><path d='M50 500c0-100 67-170 150-170s150 70 150 170z' fill='#fff' fill-opacity='.8'/></svg>";
	} else {
		$label = htmlspecialchars( mb_substr( $label, 0, 36 ), ENT_QUOTES | ENT_XML1, 'UTF-8' );
		$svg   = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 640 400'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='{$c[0]}'/><stop offset='1' stop-color='{$c[1]}'/></linearGradient></defs><rect width='640' height='400' fill='url(#g)'/><rect x='70' y='60' width='500' height='300' rx='14' fill='#0b0614' fill-opacity='.55'/><circle cx='95' cy='82' r='6' fill='#fff' fill-opacity='.6'/><circle cx='115' cy='82' r='6' fill='#fff' fill-opacity='.6'/><circle cx='135' cy='82' r='6' fill='#fff' fill-opacity='.6'/><text x='320' y='225' font-family='Arial,sans-serif' font-size='24' font-weight='700' fill='#fff' text-anchor='middle'>{$label}</text></svg>";
	}
	return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode( $svg );
}

function luxport_image_tag( $attachment_id, $size, $fallback, $alt, $extra = '', $priority = false ) {
	$attachment_id = (int) $attachment_id;
	$load          = $priority ? array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) : array( 'loading' => 'lazy' );
	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		return wp_get_attachment_image( $attachment_id, $size, false, array_merge( array( 'alt' => $alt ), $load ) );
	}
	return '<img src="' . esc_attr( $fallback ) . '" alt="' . esc_attr( $alt ) . '"' . $extra . ( $priority ? ' fetchpriority="high"' : ' loading="lazy"' ) . '>';
}

function luxport_split_list( $text, $sep = ',' ) {
	$parts = ',' === $sep ? explode( ',', (string) $text ) : preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $parts ), 'strlen' ) );
}

function luxport_whatsapp_url() {
	$num = preg_replace( '/\D/', '', (string) luxport_opt( 'whatsapp' ) );
	if ( ! $num ) {
		return '';
	}
	// wa.me needs the country code: local Indonesian numbers (08…) become 628…
	if ( 0 === strpos( $num, '0' ) ) {
		$num = '62' . substr( $num, 1 );
	}
	$msg = luxport_opt( 'whatsapp_message' );
	return 'https://wa.me/' . $num . ( $msg ? '?text=' . rawurlencode( $msg ) : '' );
}

function luxport_query( $type, $limit = -1 ) {
	return get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'publish',
			'posts_per_page'   => $limit > 0 ? $limit : -1,
			'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'suppress_filters' => false,
		)
	);
}

function luxport_rich_text( $html ) {
	return wp_kses_post( wpautop( $html ) );
}

/** First of the "Also known as" names ("Alex, AJ" → "Alex"). */
function luxport_first_alt() {
	$alts = luxport_split_list( luxport_opt( 'person_alt' ) );
	return $alts ? $alts[0] : '';
}

/** "A, B and C" */
function luxport_join( $items ) {
	$items = array_values( array_filter( $items, 'strlen' ) );
	if ( count( $items ) < 2 ) {
		return implode( '', $items );
	}
	$last = array_pop( $items );
	return implode( ', ', $items ) . ' ' . luxport_t( 'and' ) . ' ' . $last;
}

/**
 * Placeholders usable in FAQ answers (and the schema bio), filled from your
 * current settings and content, so answers stay in sync when you edit things:
 * {name} {nickname} {job} {location} {employer} {school} {projects} {services}
 */
function luxport_tokens( $text ) {
	if ( false === strpos( (string) $text, '{' ) ) {
		return $text;
	}
	static $map = null;
	if ( null === $map ) {
		$o   = luxport_get_settings();
		$map = array(
			'{name}'     => $o['person_name'],
			'{nickname}' => luxport_first_alt() ? luxport_first_alt() : $o['person_name'],
			'{job}'      => $o['person_job'],
			'{location}' => $o['person_location'],
			'{employer}' => $o['person_employer'],
			'{school}'   => $o['edu_school'],
			'{projects}' => luxport_join( wp_list_pluck( luxport_portfolio_items(), 'post_title' ) ),
			'{services}' => luxport_join( wp_list_pluck( luxport_query( 'luxport_service' ), 'post_title' ) ),
		);
	}
	return strtr( $text, $map );
}

/** Outer wrapper with the animated background. */
function luxport_wrap( $inner, $id = '' ) {
	luxport_require_assets();
	$id_attr = $id ? ' id="' . esc_attr( $id ) . '"' : '';
	return '<section class="lux lux-bleed"' . $id_attr . '>'
		. '<div class="lux-bg" aria-hidden="true"><div class="lux-blob b1"></div><div class="lux-blob b2"></div><div class="lux-blob b3"></div><div class="lux-blob b4"></div><div class="lux-blob b5"></div><div class="lux-grid"></div></div>'
		. '<div class="lux-cursor" aria-hidden="true"></div>'
		. $inner
		. '</section>';
}

/* ---------- sections ---------- */

function luxport_html_nav() {
	$o     = luxport_get_settings();
	$links = array();
	if ( $o['show_about'] ) {
		$links['lux-about'] = luxport_t( 'About' );
	}
	if ( $o['show_experience'] ) {
		$links['lux-experience'] = $o['exp_nav'];
	}
	if ( $o['show_work'] ) {
		$links['lux-work'] = $o['work_nav'];
	}
	if ( $o['show_services'] ) {
		$links['lux-services'] = $o['svc_nav'];
	}
	if ( $o['show_faq'] ) {
		$links['lux-faq'] = $o['faq_nav'];
	}
	$html  = '<nav class="lux-nav">';
	$html .= '<a href="#lux-top" class="lux-logo">' . esc_html( $o['brand_name'] ) . '<span>' . esc_html( $o['brand_accent'] ) . '</span></a>';
	$html .= '<div class="lux-links">';
	foreach ( $links as $anchor => $label ) {
		$html .= '<a href="#' . esc_attr( $anchor ) . '">' . esc_html( $label ) . '</a>';
	}
	$html .= '</div>';
	if ( $o['show_contact'] ) {
		$html .= '<a href="' . esc_url( trim( (string) $o['contact_url'] ) ? luxport_contact_link() : '#lux-contact' ) . '" class="lux-btn ghost lux-nav-cta">' . esc_html( $o['contact_nav'] ) . '</a>';
	}
	$html .= '</nav>';
	return $html;
}

/** Centered "big me" hero: a large cut-out photo in the middle with a soft glow, the job title split left and right of it, a small intro bottom-left, the stats bottom-right and the name in huge capitals across the bottom. */
function luxport_html_hero_centered() {
	$o     = luxport_get_settings();
	$a     = function_exists( 'luxport_appearance' ) ? luxport_appearance() : array();
	$name  = trim( (string) $o['person_name'] );
	$name  = '' !== $name ? $name : trim( $o['brand_name'] . $o['brand_accent'] );
	$nick  = luxport_first_alt();
	$job   = trim( (string) $o['person_job'] );
	$alt   = $name . ( $nick ? ' (' . $nick . ')' : '' ) . ( $job ? ' — ' . $job : '' );
	// A cut-out (transparent PNG/WebP) photo looks best here; fall back to the profile photo.
	$photo = ! empty( $a['hero_photo'] ) ? (int) $a['hero_photo'] : (int) $o['profile_photo'];
	$words = $job ? preg_split( '/\s+/', $job, 2 ) : array();
	$html  = '<div class="lux-hero lux-hero-c" id="lux-top">';
	$html .= '<div class="lux-hc-photo lux-r"><div class="lux-hc-glow" aria-hidden="true"></div>';
	// The hero photo is the first thing people see: load it right away (better PageSpeed / LCP).
	$html .= luxport_image_tag( $photo, 'full', luxport_placeholder( 'portrait' ), $alt, '', true );
	$html .= '</div>';
	// One H1 that says who and what. Its parts are placed around the photo by CSS.
	if ( $nick && isset( $a['hero_name'] ) && 'nick' === $a['hero_name'] ) {
		// Short name large, full name small below it. --nl (number of letters) keeps a longer short name on one line.
		$len   = function_exists( 'mb_strlen' ) ? mb_strlen( $nick ) : strlen( $nick );
		$html .= '<h1 class="lux-hc-h1"><span class="lux-hc-name lux-hc-name--nick" style="--nl:' . (int) $len . '">' . esc_html( $nick ) . ' <span class="lux-hc-full">' . esc_html( $name ) . '</span></span>';
	} else {
		$html .= '<h1 class="lux-hc-h1"><span class="lux-hc-name">' . esc_html( $name ) . '</span>';
	}
	if ( $words ) {
		$html .= ' <span class="lux-hc-role lux-hc-role-l">' . esc_html( $words[0] ) . '</span>';
		if ( isset( $words[1] ) ) {
			$html .= ' <span class="lux-hc-role lux-hc-role-r">' . esc_html( $words[1] ) . '</span>';
		}
	}
	$html .= '</h1>';
	$html .= '<div class="lux-hc-intro lux-r">';
	if ( $o['hero_available'] && $o['hero_tag'] ) {
		$html .= '<div class="lux-tag"><i></i> ' . esc_html( $o['hero_tag'] ) . '</div>';
	}
	if ( $o['hero_intro'] ) {
		$html .= '<p>' . esc_html( $o['hero_intro'] ) . '</p>';
	}
	$html .= '<div class="lux-cta">';
	$first = $o['show_work'] ? '#lux-work' : '#lux-services';
	if ( $o['hero_btn1'] ) {
		$html .= '<a href="' . esc_attr( $first ) . '" class="lux-btn primary">' . esc_html( $o['hero_btn1'] ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
	}
	if ( $o['hero_btn2'] ) {
		$html .= '<a href="' . esc_url( trim( (string) $o['contact_url'] ) ? luxport_contact_link() : '#lux-contact' ) . '" class="lux-btn ghost">' . esc_html( $o['hero_btn2'] ) . '</a>';
	}
	if ( ! empty( $o['cv_in_hero'] ) ) {
		$html .= luxport_cv_button( 'ghost' );
	}
	$html .= '</div></div>';
	$chips = '';
	foreach ( array( 'chip1', 'chip2' ) as $c ) {
		if ( $o[ $c . '_value' ] || $o[ $c . '_label' ] ) {
			$chips .= '<li><b>' . esc_html( $o[ $c . '_value' ] ) . '</b> ' . esc_html( $o[ $c . '_label' ] ) . '</li>';
		}
	}
	if ( $chips ) {
		$html .= '<ul class="lux-hero-stats lux-r">' . $chips . '</ul>';
	}
	// Tech stack marquee: the list twice, the copy hidden from screen readers, so the loop is seamless.
	$stack = isset( $a['hero_stack'] ) ? luxport_split_list( str_replace( array( "\r", "\n" ), ',', $a['hero_stack'] ) ) : array();
	if ( $stack ) {
		require_once __DIR__ . '/stack-icons.php';
		$items = '';
		foreach ( $stack as $t ) {
			// Known tools show their logo (name kept as title and label); unknown ones fall back to text.
			$icon = luxport_stack_icon( $t );
			if ( $icon ) {
				$items .= '<li title="' . esc_attr( $t ) . '"><svg viewBox="0 0 24 24" role="img" aria-label="' . esc_attr( $t ) . '"><title>' . esc_html( $t ) . '</title><path d="' . esc_attr( $icon[2] ) . '"/></svg></li>';
			} else {
				$items .= '<li class="lux-hc-txt">' . esc_html( $t ) . '</li>';
			}
		}
		$html .= '<div class="lux-hc-stack" role="region" aria-label="' . esc_attr( luxport_t( 'Tech stack' ) ) . '"><div class="lux-hc-track" style="--n:' . count( $stack ) . '"><ul>' . $items . '</ul><ul aria-hidden="true">' . $items . '</ul></div></div>';
	}
	$html .= '</div>';
	return $html;
}

function luxport_html_hero() {
	if ( function_exists( 'luxport_appearance_hero' ) && 'centered' === luxport_appearance_hero() ) {
		return luxport_html_hero_centered();
	}
	$o     = luxport_get_settings();
	$name  = trim( $o['brand_name'] );
	$html  = '<div class="lux-hero" id="lux-top">';
	$html .= '<div class="lux-r">';
	if ( $o['hero_available'] && $o['hero_tag'] ) {
		$html .= '<div class="lux-tag"><i></i> ' . esc_html( $o['hero_tag'] ) . '</div>';
	}
	$html .= '<h1>' . esc_html( $o['hero_greeting'] ) . '<br>' . luxport_heading( $o['hero_line'], $o['hero_highlight'] ) . '</h1>';
	$html .= '<p>' . esc_html( $o['hero_intro'] ) . '</p>';
	$html .= '<div class="lux-cta">';
	$first = $o['show_work'] ? '#lux-work' : '#lux-services';
	if ( $o['hero_btn1'] ) {
		$html .= '<a href="' . esc_attr( $first ) . '" class="lux-btn primary">' . esc_html( $o['hero_btn1'] ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
	}
	if ( $o['hero_btn2'] ) {
		$html .= '<a href="' . esc_url( trim( (string) $o['contact_url'] ) ? luxport_contact_link() : '#lux-contact' ) . '" class="lux-btn ghost">' . esc_html( $o['hero_btn2'] ) . '</a>';
	}
	if ( ! empty( $o['cv_in_hero'] ) ) {
		$html .= luxport_cv_button( 'ghost' );
	}
	$html .= '</div></div>';

	$html .= '<div class="lux-avatar lux-r"><div class="lux-ring blur"></div><div class="lux-ring"></div>';
	$alt   = $o['person_name'] ? $o['person_name'] . ( luxport_first_alt() ? ' (' . luxport_first_alt() . ')' : '' ) : $name;
	// The hero photo is the first thing people see: load it right away (better PageSpeed / LCP).
	$html .= luxport_image_tag( $o['profile_photo'], 'large', luxport_placeholder( 'avatar' ), $alt ? $alt : 'Profile photo', '', true );
	if ( $o['chip1_value'] || $o['chip1_label'] ) {
		$html .= '<div class="lux-chip c1"><b>' . esc_html( $o['chip1_value'] ) . '</b>' . esc_html( $o['chip1_label'] ) . '</div>';
	}
	if ( $o['chip2_value'] || $o['chip2_label'] ) {
		$html .= '<div class="lux-chip c2"><b>' . esc_html( $o['chip2_value'] ) . '</b>' . esc_html( $o['chip2_label'] ) . '</div>';
	}
	$html .= '</div></div>';
	return $html;
}

/**
 * About section skills as a logo marquee: 1-3 rows scrolling in alternating directions.
 * Each line of the Skills field is one row; without line breaks the list is split into
 * up to three even rows. Tools with a bundled logo show logo + name, the rest a text chip.
 */
function luxport_html_skills_marquee( $text ) {
	require_once __DIR__ . '/stack-icons.php';
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$items = luxport_split_list( $line );
		if ( $items ) {
			$rows[] = $items;
		}
	}
	if ( 1 === count( $rows ) ) {
		$all  = $rows[0];
		$n    = count( $all );
		$want = $n >= 15 ? 3 : ( $n >= 8 ? 2 : 1 );
		$rows = array_chunk( $all, (int) ceil( $n / $want ) );
	}
	$rows = array_slice( $rows, 0, 4 );
	$html = '<div class="lux-skills-mq" role="region" aria-label="' . esc_attr( luxport_t( 'Tech stack' ) ) . '">';
	foreach ( $rows as $i => $items ) {
		$lis = '';
		foreach ( $items as $t ) {
			$icon = luxport_stack_icon( $t );
			if ( $icon ) {
				// Brand color on hover, except near-black brands that would vanish on dark themes.
				$hex = $icon[1];
				$lum = ( 0.299 * hexdec( substr( $hex, 0, 2 ) ) + 0.587 * hexdec( substr( $hex, 2, 2 ) ) + 0.114 * hexdec( substr( $hex, 4, 2 ) ) ) / 255;
				$sty = $lum > 0.2 ? ' style="--c:#' . esc_attr( $hex ) . '"' : '';
				$lis .= '<li class="lux-mq-i"' . $sty . '><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . esc_attr( $icon[2] ) . '"/></svg><span>' . esc_html( $t ) . '</span></li>';
			} else {
				$lis .= '<li class="lux-mq-i lux-mq-txt"><span>' . esc_html( $t ) . '</span></li>';
			}
		}
		// Short rows are repeated (copies hidden from screen readers) so the strip never shows a gap.
		$rep   = max( 1, (int) ceil( 8 / count( $items ) ) );
		$fill  = str_repeat( str_replace( '<li class=', '<li aria-hidden="true" class=', $lis ), $rep - 1 );
		$dir   = $i % 2 ? ' lux-mq-rev' : '';
		$html .= '<div class="lux-mq-row' . $dir . '"><div class="lux-mq-track" style="--n:' . ( count( $items ) * $rep ) . '"><ul>' . $lis . $fill . '</ul><ul aria-hidden="true">' . str_repeat( $lis, $rep ) . '</ul></div></div>';
	}
	return $html . '</div>';
}

function luxport_html_about( $story = false ) {
	$o     = luxport_get_settings();
	// On the About page: its own heading + longer story (falls back to the homepage text).
	$title = $o['about_title'];
	$glow  = $o['about_highlight'];
	$text  = $o['about_text'];
	if ( $story && '' !== trim( (string) $o['ap_story'] ) ) {
		$title = $o['ap_story_title'];
		$glow  = $o['ap_story_glow'];
		$text  = $o['ap_story'];
	}
	$html  = '<div class="lux-sec" id="lux-about"><div class="lux-wrap lux-about">';
	$html .= '<div class="lux-photo lux-r">' . luxport_image_tag( $o['about_photo'], 'large', luxport_placeholder( 'portrait' ), trim( $o['person_name'] . ' — ' . $o['person_job'], ' —' ) ) . '</div>';
	$html .= '<div class="lux-r">';
	$html .= '<div class="lux-eyebrow">' . esc_html( $o['about_eyebrow'] ) . '</div>';
	$html .= '<h2>' . luxport_heading( $title, $glow ) . '</h2>';
	$html .= '<div class="lux-lead lux-prose">' . luxport_rich_text( $text ) . '</div>';
	if ( ! $story && $o['about_more'] && trim( (string) $o['about_more_url'] ) ) {
		$html .= '<p class="lux-about-more"><a href="' . esc_url( luxport_header_url( $o['about_more_url'] ) ) . '">' . esc_html( $o['about_more'] ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></p>';
	}
	if ( ! empty( $o['cv_in_about'] ) && ( $cv = luxport_cv_button( 'primary' ) ) ) {
		$html .= '<p class="lux-about-cv">' . $cv . '</p>';
	}
	$skills = luxport_split_list( str_replace( array( "\r", "\n" ), ',', $o['skills'] ) );
	if ( $skills ) {
		if ( function_exists( 'luxport_appearance_skills' ) && 'marquee' === luxport_appearance_skills() ) {
			$html .= luxport_html_skills_marquee( $o['skills'] );
		} else {
			$html .= '<div class="lux-skills">';
			foreach ( $skills as $s ) {
				$html .= '<span class="lux-skill">' . esc_html( $s ) . '</span>';
			}
			$html .= '</div>';
		}
	}
	$html .= '<div class="lux-stats">';
	foreach ( array( 1, 2, 3 ) as $i ) {
		if ( $o[ "stat{$i}_value" ] || $o[ "stat{$i}_label" ] ) {
			$html .= '<div class="lux-stat"><b class="lux-shine">' . esc_html( $o[ "stat{$i}_value" ] ) . '</b>' . esc_html( $o[ "stat{$i}_label" ] ) . '</div>';
		}
	}
	$html .= '</div></div></div></div>';
	return $html;
}

function luxport_html_experience() {
	$o     = luxport_get_settings();
	$items = luxport_query( 'luxport_experience' );
	$html  = '<div class="lux-sec" id="lux-experience"><div class="lux-wrap">';
	$html .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['exp_eyebrow'] ) . '</div>';
	$html .= '<h2>' . luxport_heading( $o['exp_title'], $o['exp_highlight'] ) . '</h2>';
	if ( $o['exp_lead'] ) {
		$html .= '<p class="lux-lead">' . esc_html( $o['exp_lead'] ) . '</p>';
	}
	$html .= '</div>';

	if ( $items ) {
		$html .= '<div class="lux-timeline">';
		foreach ( $items as $p ) {
			$company = get_post_meta( $p->ID, '_luxport_company', true );
			$url     = get_post_meta( $p->ID, '_luxport_company_url', true );
			$type    = get_post_meta( $p->ID, '_luxport_type', true );
			$loc     = get_post_meta( $p->ID, '_luxport_location', true );
			$current = get_post_meta( $p->ID, '_luxport_current', true );
			$skills  = luxport_split_list( get_post_meta( $p->ID, '_luxport_skills', true ) );
			$co_html = $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $company ) . '</a>' : esc_html( $company );

			$html .= '<article class="lux-tl-item lux-r' . ( $current ? ' is-current' : '' ) . '"><span class="lux-tl-dot" aria-hidden="true"></span><div class="lux-tl-card">';
			$html .= '<div class="lux-tl-head"><div>';
			if ( has_post_thumbnail( $p ) ) {
				$html .= '<span class="lux-tl-logo">' . get_the_post_thumbnail( $p, 'thumbnail', array( 'alt' => $company ) ) . '</span>';
			}
			$html .= '<h3>' . esc_html( get_the_title( $p ) ) . '</h3>';
			$html .= '<div class="lux-tl-co">' . $co_html . ( $type ? ' · ' . esc_html( $type ) : '' ) . '</div></div>';
			$html .= '<div class="lux-tl-date">' . esc_html( luxport_experience_dates( $p->ID ) ) . '</div></div>';
			if ( $loc ) {
				$html .= '<div class="lux-tl-loc">' . esc_html( $loc ) . '</div>';
			}
			if ( trim( $p->post_content ) ) {
				$html .= '<div class="lux-tl-body">' . luxport_rich_text( $p->post_content ) . '</div>';
			}
			if ( $skills ) {
				$html .= '<div class="lux-tags">';
				foreach ( $skills as $s ) {
					$html .= '<span>' . esc_html( $s ) . '</span>';
				}
				$html .= '</div>';
			}
			$html .= '</div></article>';
		}
		$html .= '</div>';
	}

	// Education & certifications.
	$certs = array();
	foreach ( luxport_split_list( $o['certs'], "\n" ) as $line ) {
		$certs[] = array_map( 'trim', explode( '|', $line ) );
	}
	if ( $o['edu_school'] || $certs ) {
		$html .= '<div class="lux-creds">';
		if ( $o['edu_school'] ) {
			$html .= '<div class="lux-cred lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Education' ) ) . '</div>';
			$html .= '<h3>' . esc_html( $o['edu_school'] ) . '</h3>';
			$html .= '<p>' . esc_html( $o['edu_degree'] ) . ( $o['edu_dates'] ? ' · ' . esc_html( $o['edu_dates'] ) : '' ) . '</p>';
			if ( $o['edu_note'] ) {
				$html .= '<p class="lux-cred-note">' . esc_html( $o['edu_note'] ) . '</p>';
			}
			$html .= '</div>';
		}
		if ( $certs ) {
			$html .= '<div class="lux-cred lux-r"><div class="lux-eyebrow">' . esc_html( luxport_t( 'Certifications' ) ) . '</div><ul class="lux-cert-list">';
			foreach ( $certs as $c ) {
				$meta  = array_filter( array( isset( $c[1] ) ? $c[1] : '', isset( $c[2] ) ? $c[2] : '' ) );
				$html .= '<li><strong>' . esc_html( $c[0] ) . '</strong>' . ( $meta ? '<span>' . esc_html( implode( ' · ', $meta ) ) . '</span>' : '' ) . '</li>';
			}
			$html .= '</ul></div>';
		}
		$html .= '</div>';
	}

	$html .= '</div></div>';
	return $html;
}

function luxport_html_projects( $count = null, $heading_tag = 'h2' ) {
	$heading_tag = 'h1' === $heading_tag ? 'h1' : 'h2';
	$o     = luxport_get_settings();
	$count = null === $count ? (int) $o['work_count'] : (int) $count;
	$items = luxport_portfolio_items();
	// The full Portfolio page (h1) always keeps the manual order.
	if ( 'newest' === $o['work_order'] && 'h2' === $heading_tag ) {
		$items = luxport_sort_newest( $items );
	}
	$more = $count > 0 && count( $items ) > $count;
	if ( $more ) {
		$items = array_slice( $items, 0, $count );
	}
	$html  = '<div class="lux-sec" id="lux-work"><div class="lux-wrap">';
	$html .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['work_eyebrow'] ) . '</div>';
	$html .= '<' . $heading_tag . '>' . luxport_heading( $o['work_title'], $o['work_highlight'] ) . '</' . $heading_tag . '>';
	if ( $o['work_lead'] ) {
		$html .= '<p class="lux-lead">' . esc_html( $o['work_lead'] ) . '</p>';
	}
	$html .= '</div><div class="lux-cards">';
	foreach ( $items as $i => $p ) {
		$html .= 'post' === $p->post_type ? luxport_post_card( $p, $i ) : luxport_project_card( $p, $i );
	}
	$html .= '</div>';
	$index = $more ? luxport_portfolio_index_url() : '';
	if ( $index ) {
		$html .= '<p class="lux-cs-all"><a class="lux-btn ghost" href="' . esc_url( $index ) . '">' . esc_html( luxport_t( 'See all projects' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></p>';
	}
	$html .= '</div></div>';
	return $html;
}

/** Newest first. Items added in the same minute (an import) keep their manual order. */
function luxport_sort_newest( $items ) {
	usort(
		$items,
		function ( $a, $b ) {
			$by_date = strcmp( substr( $b->post_date, 0, 16 ), substr( $a->post_date, 0, 16 ) );
			return $by_date ? $by_date : $a->menu_order - $b->menu_order;
		}
	);
	return $items;
}

/** Address of the page that lists every portfolio item, or '' when there is none. */
function luxport_portfolio_index_url() {
	$o = luxport_get_settings();
	if ( 'posts' === $o['work_source'] ) {
		$term = get_category_by_slug( sanitize_title( $o['work_category'] ) );
		return $term ? (string) get_category_link( $term ) : '';
	}
	return luxport_uses_cpt_pages() ? (string) get_post_type_archive_link( 'luxport_project' ) : '';
}

/** Projects (built-in) or blog posts in the portfolio category, depending on the setting. */
function luxport_portfolio_items( $count = 0 ) {
	$o = luxport_get_settings();
	if ( 'posts' === $o['work_source'] ) {
		return get_posts(
			array(
				'post_type'        => 'post',
				'post_status'      => 'publish',
				'category_name'    => sanitize_title( $o['work_category'] ),
				'posts_per_page'   => $count > 0 ? $count : -1,
				'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
				'suppress_filters' => false,
			)
		);
	}
	return luxport_query( 'luxport_project', $count );
}

/** Card for a blog post. Uses the Featured Image, the Excerpt, the post's tags and an optional "industry" custom field. */
function luxport_post_card( $p, $i = 0 ) {
	$title    = get_the_title( $p );
	$industry = get_post_meta( $p->ID, 'industry', true );
	$tags     = wp_get_post_tags( $p->ID, array( 'fields' => 'names' ) );
	$html     = '<a class="lux-card lux-r" href="' . esc_url( get_permalink( $p ) ) . '"><div class="lux-card-in">';
	$html    .= luxport_image_tag( get_post_thumbnail_id( $p ), 'large', luxport_placeholder( 'project', $title, $i ), sprintf( luxport_t( '%s website homepage' ), $title ) );
	$html    .= '<div class="lux-card-body">';
	if ( $industry ) {
		$html .= '<div class="lux-card-meta">' . esc_html( $industry ) . '</div>';
	}
	$html .= '<h3>' . esc_html( $title ) . '</h3>';
	if ( has_excerpt( $p ) ) {
		$html .= '<div class="lux-card-text"><p>' . esc_html( $p->post_excerpt ) . '</p></div>';
	}
	if ( $tags && ! is_wp_error( $tags ) ) {
		$html .= '<div class="lux-tags">';
		foreach ( $tags as $t ) {
			$html .= '<span>' . esc_html( $t ) . '</span>';
		}
		$html .= '</div>';
	}
	$html .= '<span class="lux-card-more">' . esc_html( luxport_t( 'Read case study' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</span>';
	$html .= '</div></div></a>';
	return $html;
}

/** One project card (used on the home page, the /portfolio/ index and "more projects"). */
function luxport_project_card( $p, $i = 0 ) {
	$o      = luxport_get_settings();
	$url    = get_post_meta( $p->ID, '_luxport_url', true );
	$client = get_post_meta( $p->ID, '_luxport_client', true );
	$year   = get_post_meta( $p->ID, '_luxport_year', true );
	$tags   = luxport_split_list( get_post_meta( $p->ID, '_luxport_tags', true ) );
	$title  = get_the_title( $p );

	if ( ! empty( $o['work_link_case'] ) ) {
		$attrs = ' href="' . esc_url( get_permalink( $p ) ) . '"';
		$tag   = 'a';
	} elseif ( $url ) {
		$attrs = ' href="' . esc_url( $url ) . '" target="_blank" rel="noopener"';
		$tag   = 'a';
	} else {
		$attrs = '';
		$tag   = 'div';
	}

	$html  = '<' . $tag . ' class="lux-card lux-r"' . $attrs . '><div class="lux-card-in">';
	$html .= luxport_image_tag( get_post_thumbnail_id( $p ), 'large', luxport_placeholder( 'project', $title, $i ), sprintf( luxport_t( '%s website homepage' ), $title ) );
	$html .= '<div class="lux-card-body">';
	$meta  = array_filter( array( $client, $year ) );
	if ( $meta ) {
		$html .= '<div class="lux-card-meta">' . esc_html( implode( ' · ', $meta ) ) . '</div>';
	}
	$html .= '<h3>' . esc_html( $title ) . '</h3>';
	$html .= '<div class="lux-card-text">' . luxport_rich_text( $p->post_content ) . '</div>';
	if ( $tags ) {
		$html .= '<div class="lux-tags">';
		foreach ( $tags as $t ) {
			$html .= '<span>' . esc_html( $t ) . '</span>';
		}
		$html .= '</div>';
	}
	if ( ! empty( $o['work_link_case'] ) ) {
		$html .= '<span class="lux-card-more">' . esc_html( luxport_t( 'Read case study' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</span>';
	}
	$html .= '</div></div></' . $tag . '>';
	return $html;
}

/* ---------- case study page ---------- */

function luxport_case_section( $label, $title, $body, $extra_class = '' ) {
	return '<section class="lux-cs-block lux-r ' . esc_attr( $extra_class ) . '"><div class="lux-eyebrow">' . esc_html( $label ) . '</div><h2>' . esc_html( $title ) . '</h2>' . $body . '</section>';
}

function luxport_render_case_study( $p ) {
	// A project with its own pasted HTML shows exactly that (it carries its own design + schema).
	$custom = (string) get_post_meta( $p->ID, '_luxport_custom_html', true );
	if ( '' !== trim( $custom ) ) {
		luxport_require_assets();
		return $custom;
	}
	$o         = luxport_get_settings();
	$title     = get_the_title( $p );
	$url       = get_post_meta( $p->ID, '_luxport_url', true );
	$client    = get_post_meta( $p->ID, '_luxport_client', true );
	$year      = get_post_meta( $p->ID, '_luxport_year', true );
	$role      = get_post_meta( $p->ID, '_luxport_role', true );
	$duration  = get_post_meta( $p->ID, '_luxport_duration', true );
	$tags      = luxport_split_list( get_post_meta( $p->ID, '_luxport_tags', true ) );
	$challenge = get_post_meta( $p->ID, '_luxport_challenge', true );
	$solution  = luxport_split_list( get_post_meta( $p->ID, '_luxport_solution', true ), "\n" );
	$results   = luxport_split_list( get_post_meta( $p->ID, '_luxport_results', true ), "\n" );
	$gallery   = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $p->ID, '_luxport_gallery', true ) ) ) );
	$quote     = get_post_meta( $p->ID, '_luxport_quote', true );
	$quote_by  = get_post_meta( $p->ID, '_luxport_quote_by', true );
	$home      = home_url( '/' );
	$index     = get_post_type_archive_link( 'luxport_project' );

	// Hero.
	$h  = '<div class="lux-wrap lux-cs-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( $home ) . '">' . esc_html( $o['brand_name'] . $o['brand_accent'] ) . '</a><span>/</span><a href="' . esc_url( $index ? $index : $home . '#lux-work' ) . '">' . esc_html( $o['work_nav'] ) . '</a><span>/</span><em>' . esc_html( $title ) . '</em></nav>';
	$h .= '<div class="lux-cs-intro lux-r">';
	$h .= '<div class="lux-eyebrow">' . esc_html( $o['cs_label'] . ( $client ? ' · ' . $client : '' ) ) . '</div>';
	$h .= '<h1><span class="lux-shine">' . esc_html( $title ) . '</span></h1>';
	$h .= '<div class="lux-cs-lead">' . luxport_rich_text( $p->post_content ) . '</div>';
	$h .= '<div class="lux-cta">';
	if ( $url ) {
		$h .= '<a class="lux-btn primary" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( luxport_t( 'Visit live site' ) ) . ' ' . luxport_svg( 'arrow-up-right' ) . '</a>';
	}
	if ( $o['show_contact'] ) {
		$h .= '<a class="lux-btn ghost" href="#lux-contact">' . esc_html( $o['cs_cta'] ) . '</a>';
	}
	$h .= '</div></div>';

	// Facts row.
	$facts = array_filter(
		array(
			luxport_t( 'Role' )     => $role,
			luxport_t( 'Industry' ) => $client,
			luxport_t( 'Year' )     => $year,
			luxport_t( 'Timeline' ) => $duration,
			luxport_t( 'Built with' ) => implode( ', ', $tags ),
		)
	);
	if ( $facts ) {
		$h .= '<dl class="lux-cs-facts lux-r">';
		foreach ( $facts as $k => $v ) {
			$h .= '<div><dt>' . esc_html( $k ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
		}
		$h .= '</dl>';
	}

	// Big screenshot in a browser frame.
	$h .= '<figure class="lux-cs-shot lux-r"><div class="lux-cs-bar"><i></i><i></i><i></i>' . ( $url ? '<span>' . esc_html( preg_replace( '#^https?://(www\.)?#', '', untrailingslashit( $url ) ) ) . '</span>' : '' ) . '</div>';
	$h .= luxport_image_tag( get_post_thumbnail_id( $p ), 'full', luxport_placeholder( 'project', $title ), sprintf( luxport_t( '%s website homepage' ), $title ), '', true ) . '</figure>';
	$h .= '</div>';

	// Story.
	$story = '';
	if ( trim( (string) $challenge ) ) {
		$story .= luxport_case_section( luxport_t( 'The challenge' ), luxport_t( 'What the client needed' ), '<div class="lux-prose">' . luxport_rich_text( $challenge ) . '</div>' );
	}
	if ( $solution ) {
		$list = '<ul class="lux-features lux-cs-list">';
		foreach ( $solution as $line ) {
			$list .= '<li>' . esc_html( $line ) . '</li>';
		}
		$story .= luxport_case_section( luxport_t( 'What I did' ), luxport_t( 'The solution' ), $list . '</ul>' );
	}
	if ( $results ) {
		$stats = '';
		$plain = '';
		foreach ( $results as $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			if ( 2 === count( $parts ) ) {
				$stats .= '<div class="lux-stat"><b class="lux-shine">' . esc_html( $parts[0] ) . '</b>' . esc_html( $parts[1] ) . '</div>';
			} else {
				$plain .= '<li>' . esc_html( $line ) . '</li>';
			}
		}
		$body = ( $stats ? '<div class="lux-stats lux-cs-stats">' . $stats . '</div>' : '' ) . ( $plain ? '<ul class="lux-features lux-cs-list">' . $plain . '</ul>' : '' );
		$story .= luxport_case_section( luxport_t( 'Results' ), luxport_t( 'The outcome' ), $body );
	}
	if ( $gallery ) {
		$g = '<div class="lux-cs-gallery">';
		foreach ( $gallery as $att ) {
			$g .= '<a href="' . esc_url( wp_get_attachment_image_url( $att, 'full' ) ) . '" target="_blank" rel="noopener">' . wp_get_attachment_image( $att, 'large', false, array( 'loading' => 'lazy', 'alt' => sprintf( luxport_t( '%s screenshot' ), $title ) ) ) . '</a>';
		}
		$story .= luxport_case_section( luxport_t( 'Gallery' ), luxport_t( 'More screens' ), $g . '</div>' );
	}
	if ( trim( (string) $quote ) ) {
		$story .= '<blockquote class="lux-cs-quote lux-r"><p>“' . esc_html( $quote ) . '”</p>' . ( $quote_by ? '<cite>— ' . esc_html( $quote_by ) . '</cite>' : '' ) . '</blockquote>';
	}
	if ( $story ) {
		$h .= '<div class="lux-sec lux-cs-story"><div class="lux-wrap">' . $story . '</div></div>';
	}

	// More projects.
	$others = array_values(
		array_filter(
			luxport_query( 'luxport_project' ),
			function ( $x ) use ( $p ) {
				return (int) $x->ID !== (int) $p->ID;
			}
		)
	);
	if ( $others ) {
		$pos    = 0;
		$all    = luxport_query( 'luxport_project' );
		foreach ( $all as $k => $x ) {
			if ( (int) $x->ID === (int) $p->ID ) {
				$pos = $k;
			}
		}
		// The next three projects after this one (wrapping around).
		$pick = array();
		for ( $k = 1; $k <= count( $all ) && count( $pick ) < 3; $k++ ) {
			$cand = $all[ ( $pos + $k ) % count( $all ) ];
			if ( (int) $cand->ID !== (int) $p->ID ) {
				$pick[] = $cand;
			}
		}
		$h .= '<div class="lux-sec lux-cs-more"><div class="lux-wrap"><div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['work_eyebrow'] ) . '</div><h2>' . esc_html( $o['cs_more'] ) . '</h2></div><div class="lux-cards">';
		foreach ( $pick as $k => $x ) {
			$h .= luxport_project_card( $x, $k + 1 );
		}
		$h .= '</div>';
		if ( $index ) {
			$h .= '<p class="lux-cs-all"><a class="lux-btn ghost" href="' . esc_url( $index ) . '">' . esc_html( luxport_t( 'See all projects' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></p>';
		}
		$h .= '</div></div>';
	}

	if ( $o['show_contact'] ) {
		$h .= luxport_html_contact();
	}

	return luxport_wrap( $h, 'lux-case' ) . luxport_case_schema( $p );
}

/** CreativeWork schema for a case study, linked to the Person on the home page. */
function luxport_case_schema( $p ) {
	$o = luxport_get_settings();
	if ( empty( $o['schema_enabled'] ) ) {
		return '';
	}
	$url  = get_permalink( $p );
	$live = get_post_meta( $p->ID, '_luxport_url', true );
	$node = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'CreativeWork',
		'@id'         => $url . '#casestudy',
		'name'        => get_the_title( $p ) . ' — ' . $o['cs_label'],
		'url'         => $url,
		'description' => luxport_plain( $p->post_content ),
		'genre'       => 'Case study',
		'creator'     => array(
			'@type' => 'Person',
			'@id'   => luxport_person_id(),
			'name'  => $o['person_name'],
			'url'   => home_url( '/' ),
		),
	);
	$tags = luxport_split_list( get_post_meta( $p->ID, '_luxport_tags', true ) );
	if ( $tags ) {
		$node['keywords'] = implode( ', ', $tags );
	}
	$img = get_the_post_thumbnail_url( $p, 'full' );
	if ( $img ) {
		$node['image'] = $img;
	}
	if ( $live ) {
		$node['about'] = array(
			'@type' => 'WebSite',
			'name'  => get_the_title( $p ),
			'url'   => $live,
		);
	}
	$year = get_post_meta( $p->ID, '_luxport_year', true );
	if ( preg_match( '/^\d{4}$/', (string) $year ) ) {
		$node['dateCreated'] = $year;
	}
	return '<script type="application/ld+json">' . wp_json_encode( $node, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

/* ---------- /portfolio/ index page ---------- */

function luxport_render_portfolio_index() {
	$o  = luxport_get_settings();
	$h  = '<div class="lux-wrap lux-cs-hero"><nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( $o['brand_name'] . $o['brand_accent'] ) . '</a><span>/</span><em>' . esc_html( $o['work_nav'] ) . '</em></nav></div>';
	$h .= luxport_html_projects( 0, 'h1' ); // The portfolio index has no other heading, so this one is the page's H1.
	if ( $o['show_contact'] ) {
		$h .= luxport_html_contact();
	}
	return luxport_wrap( $h, 'lux-portfolio-index' );
}

/* ---------- templates (work with Hello Elementor + Ultimate Addons header/footer) ---------- */

function luxport_template_include( $template ) {
	if ( is_singular( 'luxport_project' ) ) {
		return LUXPORT_DIR . 'templates/single-project.php';
	}
	if ( is_post_type_archive( 'luxport_project' ) ) {
		return LUXPORT_DIR . 'templates/portfolio-index.php';
	}
	$o = luxport_get_settings();
	if ( is_404() && ! empty( $o['e404_on'] ) ) {
		return LUXPORT_DIR . 'templates/404.php';
	}
	if ( 'posts' === $o['work_source'] && $o['work_category'] && is_category( sanitize_title( $o['work_category'] ) ) ) {
		return LUXPORT_DIR . 'templates/portfolio-index.php';
	}
	return $template;
}
add_filter( 'template_include', 'luxport_template_include', 50 );

function luxport_html_services( $args = array() ) {
	$o     = luxport_get_settings();
	$items = luxport_query( 'luxport_service' );
	// Location pages: show the services that fit the city first.
	$order = isset( $args['order'] ) ? array_values( array_filter( array_map( 'trim', (array) $args['order'] ) ) ) : array();
	if ( $order ) {
		usort(
			$items,
			function ( $a, $b ) use ( $order ) {
				$ia = array_search( (string) get_post_meta( $a->ID, '_luxport_svc_key', true ), $order, true );
				$ib = array_search( (string) get_post_meta( $b->ID, '_luxport_svc_key', true ), $order, true );
				$ia = false === $ia ? 99 : $ia;
				$ib = false === $ib ? 99 : $ib;
				return $ia === $ib ? (int) ( $a->menu_order ?? 0 ) - (int) ( $b->menu_order ?? 0 ) : $ia - $ib;
			}
		);
	}
	$html  = '<div class="lux-sec" id="lux-services"><div class="lux-wrap">';
	$html .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['svc_eyebrow'] ) . '</div>';
	$html .= '<h2>' . luxport_heading( $o['svc_title'], $o['svc_highlight'] ) . '</h2>';
	if ( $o['svc_lead'] ) {
		$html .= '<p class="lux-lead">' . esc_html( $o['svc_lead'] ) . '</p>';
	}
	$html .= '</div><div class="lux-cards lux-svc">';
	foreach ( $items as $p ) {
		$icon     = get_post_meta( $p->ID, '_luxport_icon', true );
		$price    = get_post_meta( $p->ID, '_luxport_price', true );
		$features = luxport_split_list( get_post_meta( $p->ID, '_luxport_features', true ), "\n" );
		$featured = get_post_meta( $p->ID, '_luxport_featured', true );
		$title    = get_the_title( $p );

		$html .= '<div class="lux-card lux-r' . ( $featured ? ' is-featured' : '' ) . '"><div class="lux-card-in"><div class="lux-card-body">';
		if ( $featured ) {
			$html .= '<span class="lux-badge">' . esc_html( luxport_t( 'Popular' ) ) . '</span>';
		}
		$html .= '<div class="lux-ico" aria-hidden="true">' . luxport_service_svg( $icon ) . '</div>';
		$html .= '<h3>' . esc_html( $title ) . '</h3>';
		$html .= '<div class="lux-card-text">' . luxport_rich_text( $p->post_content ) . '</div>';
		if ( $features ) {
			$html .= '<ul class="lux-features">';
			foreach ( $features as $f ) {
				$html .= '<li>' . esc_html( $f ) . '</li>';
			}
			$html .= '</ul>';
		}
		$page_url = (string) get_post_meta( $p->ID, '_luxport_svc_url', true );
		if ( $page_url ) {
			$html .= '<a class="lux-svc-more" href="' . esc_url( luxport_header_url( $page_url ) ) . '">' . esc_html( luxport_t( 'Learn more' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
		}
		$html .= '<div class="lux-svc-foot">';
		if ( $price ) {
			$html .= '<span class="lux-price">' . esc_html( $price ) . '</span>';
		}
		if ( $o['show_contact'] && $o['svc_button'] ) {
			$html .= '<a href="#lux-contact" class="lux-btn ghost lux-svc-btn" data-lux-service="' . esc_attr( $title ) . '">' . esc_html( $o['svc_button'] ) . '</a>';
		}
		$html .= '</div></div></div></div>';
	}
	$html .= '</div></div></div>';
	return $html;
}

function luxport_html_contact( $with_footer = true ) {
	$o      = luxport_get_settings();
	$wa     = luxport_whatsapp_url();
	$status = isset( $_GET['luxport_sent'] ) ? sanitize_key( wp_unslash( $_GET['luxport_sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.

	$html  = '<div class="lux-sec" id="lux-contact"><div class="lux-wrap">';
	$html .= '<div class="lux-contact lux-r">';
	$html .= '<div class="lux-eyebrow">' . esc_html( $o['contact_eyebrow'] ) . '</div>';
	$html .= '<h2>' . luxport_heading( $o['contact_title'], $o['contact_highlight'] ) . '</h2>';
	$html .= '<p class="lux-lead">' . esc_html( $o['contact_lead'] ) . '</p>';

	if ( $o['email'] || $wa ) {
		$html .= '<div class="lux-cta lux-cta-center">';
		if ( $o['email'] ) {
			$html .= '<a href="mailto:' . esc_attr( antispambot( $o['email'] ) ) . '" class="lux-btn primary">' . luxport_channel_icon( 'email', $o ) . esc_html( antispambot( $o['email'] ) ) . '</a>';
		}
		if ( $wa ) {
			$html .= '<a href="' . esc_url( $wa ) . '" class="lux-btn ghost" target="_blank" rel="noopener">' . luxport_channel_icon( 'whatsapp', $o ) . 'WhatsApp</a>';
		}
		$html .= '</div>';
	}

	if ( $o['form_enabled'] ) {
		$html .= luxport_html_quote_form();
	}

	$html .= '</div>';
	if ( $with_footer && $o['show_footer'] ) {
		$html .= luxport_html_footer();
	}
	$html .= '</div></div>';
	return $html;
}

function luxport_html_faq() {
	$o     = luxport_get_settings();
	$items = luxport_query( 'luxport_faq' );
	if ( ! $items ) {
		return '';
	}
	$html  = '<div class="lux-sec" id="lux-faq"><div class="lux-wrap lux-faq-wrap">';
	$html .= '<div class="lux-r lux-faq-head"><div class="lux-eyebrow">' . esc_html( $o['faq_eyebrow'] ) . '</div>';
	$html .= '<h2>' . luxport_heading( $o['faq_title'], $o['faq_highlight'] ) . '</h2>';
	if ( $o['faq_lead'] ) {
		$html .= '<p class="lux-lead">' . esc_html( $o['faq_lead'] ) . '</p>';
	}
	$html .= '</div><div class="lux-faq">';
	foreach ( $items as $p ) {
		$html .= '<details class="lux-faq-item lux-r"><summary><h3>' . esc_html( luxport_tokens( get_the_title( $p ) ) ) . '</h3><i aria-hidden="true"></i></summary>';
		$html .= '<div class="lux-faq-a">' . luxport_rich_text( luxport_tokens( $p->post_content ) ) . '</div></details>';
	}
	$html .= '</div></div></div>';
	return $html;
}

/** Plain text for schema: no tags, collapsed whitespace. */
function luxport_plain( $html ) {
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $html ) ) );
}

/**
 * JSON-LD: ProfilePage → Person (+ offers, credentials, skills) and FAQPage.
 * Printed once per page, right next to the visible content it describes.
 */
function luxport_schema_jsonld( $include_faq = true ) {
	static $done = false;
	$o = luxport_get_settings();
	if ( $done || empty( $o['schema_enabled'] ) ) {
		return '';
	}
	$done = true;

	$url    = is_singular() ? get_permalink() : home_url( '/' );
	$person = array(
		'@type'       => 'Person',
		'@id'         => luxport_person_id(),
		'name'        => $o['person_name'],
		'url'         => $url,
		'jobTitle'    => $o['person_job'],
		'description' => luxport_plain( luxport_tokens( $o['person_desc'] ) ),
	);
	$alts = luxport_split_list( $o['person_alt'] );
	if ( $alts ) {
		$person['alternateName'] = count( $alts ) > 1 ? $alts : $alts[0];
	}
	if ( $o['profile_photo'] ) {
		$img = wp_get_attachment_image_url( (int) $o['profile_photo'], 'large' );
		if ( $img ) {
			$person['image'] = $img;
		}
	}
	if ( $o['person_employer'] ) {
		$person['worksFor'] = array_filter(
			array(
				'@type' => 'Organization',
				'name'  => $o['person_employer'],
				'url'   => $o['person_employer_url'],
			)
		);
		if ( $o['person_parent'] && $o['person_parent'] !== $o['person_employer'] ) {
			$person['worksFor']['parentOrganization'] = array_filter(
				array(
					'@type' => 'Organization',
					'name'  => $o['person_parent'],
					'url'   => $o['person_parent_url'],
				)
			);
		}
	}
	if ( $o['edu_school'] ) {
		$person['alumniOf'] = array( '@type' => 'CollegeOrUniversity', 'name' => $o['edu_school'] );
	}
	if ( $o['person_city'] || $o['person_country'] ) {
		$person['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'addressLocality' => $o['person_city'],
				'addressRegion'   => $o['person_region'],
				'addressCountry'  => $o['person_country'],
			)
		);
	}
	$skills = luxport_split_list( str_replace( array( "\r", "\n" ), ',', $o['skills'] ) );
	if ( $skills ) {
		$person['knowsAbout'] = $skills;
	}
	$same = array_values( array_filter( array( $o['linkedin_url'], $o['github_url'], $o['instagram_url'], $o['other_url'] ) ) );
	if ( $same ) {
		$person['sameAs'] = $same;
	}
	if ( $o['email'] ) {
		$person['email'] = 'mailto:' . $o['email'];
	}
	$creds = array();
	foreach ( luxport_split_list( $o['certs'], "\n" ) as $line ) {
		$c    = array_map( 'trim', explode( '|', $line ) );
		$cred = array( '@type' => 'EducationalOccupationalCredential', 'name' => $c[0] );
		if ( ! empty( $c[1] ) ) {
			$cred['recognizedBy'] = array( '@type' => 'Organization', 'name' => $c[1] );
		}
		$creds[] = $cred;
	}
	if ( $creds ) {
		$person['hasCredential'] = $creds;
	}
	$offers = array();
	foreach ( luxport_query( 'luxport_service' ) as $svc ) {
		$offers[] = array(
			'@type'       => 'Offer',
			'itemOffered' => array(
				'@type'       => 'Service',
				'name'        => get_the_title( $svc ),
				'description' => luxport_plain( $svc->post_content ),
				'provider'    => array( '@id' => luxport_person_id() ),
				'areaServed'  => 'Indonesia',
			),
		);
	}
	if ( $offers ) {
		$person['makesOffer'] = $offers;
	}

	$graph = array( $person );
	if ( ! luxport_yoast_active() ) {
		// Without Yoast we describe the page ourselves. With Yoast, its WebPage
		// node is turned into a ProfilePage instead (see luxport_yoast_webpage()).
		array_unshift(
			$graph,
			array(
				'@type'      => 'ProfilePage',
				'@id'        => $url . '#profilepage',
				'url'        => $url,
				'name'       => $o['person_name'] . ( luxport_first_alt() ? ' (' . luxport_first_alt() . ')' : '' ) . ' — ' . $o['person_job'],
				'mainEntity' => array( '@id' => luxport_person_id() ),
			)
		);
	}

	if ( $include_faq && ! empty( $o['show_faq'] ) ) {
		$qa = array();
		foreach ( luxport_query( 'luxport_faq' ) as $f ) {
			$qa[] = array(
				'@type'          => 'Question',
				'name'           => luxport_plain( luxport_tokens( get_the_title( $f ) ) ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => luxport_plain( luxport_tokens( $f->post_content ) ) ),
			);
		}
		if ( $qa ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'inLanguage' => 'id' === luxport_lang() ? 'id-ID' : 'en',
				'url'        => $url,
				'about'      => array( '@id' => luxport_person_id() ),
				'isPartOf'   => array( '@id' => luxport_yoast_active() ? $url : $url . '#profilepage' ),
				'mainEntity' => $qa,
			);
		}
	}

	$json = wp_json_encode(
		array( '@context' => 'https://schema.org', '@graph' => $graph ),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
	);
	return '<script type="application/ld+json">' . $json . '</script>';
}

/** Does a menu already link to this address (same path and #anchor) or carry this label? */
function luxport_items_have_link( $items, $url, $label = '' ) {
	$key = function ( $u ) {
		$u = (string) $u;
		return untrailingslashit( strtolower( (string) wp_parse_url( $u, PHP_URL_PATH ) ) ) . '#' . (string) wp_parse_url( $u, PHP_URL_FRAGMENT );
	};
	$want  = $key( $url );
	$label = strtolower( trim( wp_strip_all_tags( (string) $label ) ) );
	foreach ( (array) $items as $it ) {
		if ( $key( isset( $it['url'] ) ? $it['url'] : '' ) === $want ) {
			return true;
		}
		if ( '' !== $label && strtolower( trim( wp_strip_all_tags( (string) ( isset( $it['label'] ) ? $it['label'] : '' ) ) ) ) === $label ) {
			return true;
		}
	}
	return false;
}

/* ---------- site header: [luxport_header] (put it in the Ultimate Addons header template) ---------- */

/** Icon picked for a menu item with a CSS class like lux-ico-home (Appearance → Menus → CSS Classes). */
function luxport_menu_icon( $classes ) {
	foreach ( (array) $classes as $c ) {
		if ( 0 === strpos( (string) $c, 'lux-ico-' ) ) {
			return substr( $c, 8 );
		}
	}
	return 'spark';
}

function luxport_header_items() {
	$o    = luxport_get_settings();
	$home = home_url( '/' );
	$menu = trim( (string) $o['header_menu'] );
	if ( $menu ) {
		$items = wp_get_nav_menu_items( is_numeric( $menu ) ? (int) $menu : $menu );
		if ( $items ) {
			$tree = array();
			foreach ( $items as $it ) {
				$tree[ (int) $it->menu_item_parent ][] = $it;
			}
			$out = array();
			foreach ( isset( $tree[0] ) ? $tree[0] : array() as $it ) {
				$children = array();
				foreach ( isset( $tree[ (int) $it->ID ] ) ? $tree[ (int) $it->ID ] : array() as $c ) {
					$subs = array();
					foreach ( isset( $tree[ (int) $c->ID ] ) ? $tree[ (int) $c->ID ] : array() as $g ) {
						$subs[] = array( 'label' => $g->title, 'url' => $g->url, 'target' => $g->target, 'icon' => luxport_menu_icon( $g->classes ) );
					}
					$children[] = array( 'label' => $c->title, 'url' => $c->url, 'target' => $c->target, 'children' => $subs );
				}
				$mega  = in_array( 'lux-mega', (array) $it->classes, true ) || luxport_is_portfolio_url( $it->url );
				$svc   = ! $mega && ( in_array( 'lux-mega-services', (array) $it->classes, true ) || luxport_is_services_url( $it->url ) );
				$out[] = array( 'label' => $it->title, 'url' => $it->url, 'target' => $it->target, 'children' => $children, 'mega' => $mega, 'mega_svc' => $svc );
			}
			return $out;
		}
	}
	// No menu chosen: link to the portfolio sections that are switched on.
	$out = array();
	if ( $o['show_about'] ) {
		$out[] = array( 'label' => luxport_t( 'About' ), 'url' => $home . '#lux-about' );
	}
	if ( $o['show_experience'] ) {
		$out[] = array( 'label' => $o['exp_nav'], 'url' => $home . '#lux-experience' );
	}
	if ( $o['show_work'] ) {
		$work = $home . '#lux-work';
		if ( 'posts' === $o['work_source'] && $o['work_category'] ) {
			$cat = get_category_by_slug( sanitize_title( $o['work_category'] ) );
			if ( $cat ) {
				$work = get_category_link( $cat );
			}
		} elseif ( luxport_uses_cpt_pages() && get_post_type_archive_link( 'luxport_project' ) ) {
			$work = get_post_type_archive_link( 'luxport_project' );
		}
		$out[] = array( 'label' => $o['work_nav'], 'url' => $work, 'mega' => true );
	}
	if ( $o['show_services'] ) {
		$out[] = array( 'label' => $o['svc_nav'], 'url' => $home . '#lux-services' );
	}
	if ( $o['show_faq'] ) {
		$out[] = array( 'label' => $o['faq_nav'], 'url' => $home . '#lux-faq' );
	}
	return $out;
}

/** Is this link the services overview (/layanan/, /en/services/, the hub address in settings, or #lux-services)? */
function luxport_is_services_url( $url ) {
	$url = (string) $url;
	if ( false !== strpos( $url, '#lux-services' ) ) {
		return true;
	}
	$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	if ( '' === $path ) {
		return false;
	}
	$parts = explode( '/', $path );
	$last  = end( $parts );
	$hub   = trim( (string) wp_parse_url( (string) luxport_opt( 'svp_hub_url' ), PHP_URL_PATH ), '/' );
	$hubs  = array( 'layanan', 'services' );
	if ( $hub ) {
		$hp     = explode( '/', $hub );
		$hubs[] = end( $hp );
	}
	return in_array( $last, $hubs, true );
}

/** Finds the service a menu link points to (by its page address, then by name). */
function luxport_mega_service_for( $url, $label ) {
	if ( ! function_exists( 'luxport_service_pages_all' ) ) {
		return null;
	}
	$path = trim( (string) wp_parse_url( (string) $url, PHP_URL_PATH ), '/' );
	$last = $path ? basename( $path ) : '';
	foreach ( luxport_service_pages_all() as $key => $s ) {
		$sp = trim( (string) wp_parse_url( luxport_header_url( $s['url'] ), PHP_URL_PATH ), '/' );
		if ( ( $sp && $sp === $path ) || ( $last && ( $last === $key || ( $sp && basename( $sp ) === $last ) ) ) ) {
			return $s;
		}
	}
	foreach ( luxport_service_pages_all() as $s ) {
		if ( 0 === strcasecmp( trim( $s['title'] ), trim( (string) $label ) ) ) {
			return $s;
		}
	}
	return null;
}

/**
 * Mega menu under the Services item, in the same style as the portfolio one:
 * a card per service with its icon and a short description.
 * Uses the item's sub-items from the WordPress menu when it has them, otherwise every service.
 * A sub-item that has its own sub-items (e.g. "Website per industry") becomes a second
 * column of compact links instead of a card.
 */
function luxport_html_service_mega( $item ) {
	$cards  = array();
	$groups = array();
	foreach ( ! empty( $item['children'] ) ? $item['children'] : array() as $i => $c ) {
		if ( ! empty( $c['children'] ) ) {
			$groups[] = $c;
			unset( $item['children'][ $i ] );
		}
	}
	if ( ! empty( $item['children'] ) ) {
		foreach ( $item['children'] as $c ) {
			$s       = luxport_mega_service_for( $c['url'], $c['label'] );
			$cards[] = array(
				'label'  => $c['label'],
				'url'    => $c['url'],
				'target' => $c['target'],
				'icon'   => $s ? $s['icon'] : 'spark',
				'desc'   => $s ? luxport_plain( $s['text'] ? $s['text'] : $s['lead'] ) : '',
			);
		}
	} elseif ( function_exists( 'luxport_service_pages_all' ) ) {
		foreach ( luxport_service_pages_all() as $s ) {
			$cards[] = array(
				'label'  => $s['title'],
				'url'    => $s['url'] ? luxport_header_url( $s['url'] ) : home_url( '/#lux-services' ),
				'target' => '',
				'icon'   => $s['icon'],
				'desc'   => luxport_plain( $s['text'] ? $s['text'] : $s['lead'] ),
			);
		}
	}
	if ( ! $cards ) {
		return '';
	}
	$cols = count( $cards ) >= 4 && 0 === count( $cards ) % 2 ? 2 : min( 3, count( $cards ) );
	$m  = '<div class="lux-mega lux-mega--svc lux-mega--svc' . $cols . ( $groups ? ' lux-mega--groups' : '' ) . '"><div class="lux-mega-in">';
	$m .= $groups ? '<div class="lux-mega-col">' : '';
	$m .= '<div class="lux-mega-head"><span>' . esc_html( luxport_t( 'Services' ) ) . '</span><a href="' . esc_url( $item['url'] ) . '">' . esc_html( luxport_t( 'View all services' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></div>';
	$m .= '<ul class="lux-mega-svc-grid">';
	foreach ( $cards as $c ) {
		$desc = $c['desc'] ? wp_trim_words( $c['desc'], 14, '…' ) : '';
		$tgt  = ! empty( $c['target'] ) ? ' target="' . esc_attr( $c['target'] ) . '" rel="noopener"' : '';
		$m   .= '<li><a class="lux-mega-svc" href="' . esc_url( $c['url'] ) . '"' . $tgt . '>';
		$m   .= '<span class="lux-mega-ico" aria-hidden="true">' . luxport_service_svg( $c['icon'] ) . '</span>';
		$m   .= '<span class="lux-mega-txt"><strong>' . esc_html( $c['label'] ) . '</strong>' . ( $desc ? '<small>' . esc_html( $desc ) . '</small>' : '' ) . '</span>';
		$m   .= '<span class="lux-mega-go" aria-hidden="true">' . luxport_svg( 'arrow-right' ) . '</span>';
		$m   .= '</a></li>';
	}
	$m .= '</ul>';
	$m .= $groups ? '</div>' : '';
	foreach ( $groups as $g ) {
		$m .= '<div class="lux-mega-col lux-mega-group"><div class="lux-mega-head"><a class="lux-mega-title" href="' . esc_url( $g['url'] ) . '">' . esc_html( $g['label'] ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></div><ul class="lux-mega-links">';
		foreach ( $g['children'] as $c ) {
			$tgt = ! empty( $c['target'] ) ? ' target="' . esc_attr( $c['target'] ) . '" rel="noopener"' : '';
			$m  .= '<li><a class="lux-mega-link" href="' . esc_url( $c['url'] ) . '"' . $tgt . '><span class="lux-mega-ico" aria-hidden="true">' . luxport_svg( $c['icon'] ) . '</span><span>' . esc_html( $c['label'] ) . '</span></a></li>';
		}
		$m .= '</ul></div>';
	}
	$m .= '</div></div>';
	return $m;
}

/** Is this link the portfolio index (/portfolio/, /en/portfolio/ or #lux-work)? */
function luxport_is_portfolio_url( $url ) {
	$url = (string) $url;
	if ( false !== strpos( $url, '#lux-work' ) ) {
		return true;
	}
	$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	if ( '' === $path ) {
		return false;
	}
	$parts = explode( '/', $path );
	return end( $parts ) === luxport_portfolio_slug();
}

/** Where a project in the mega menu links to: its case study page, or the live site. */
function luxport_mega_link( $p ) {
	if ( 'post' === $p->post_type || ! empty( luxport_opt( 'work_link_case' ) ) ) {
		return array( get_permalink( $p ), false );
	}
	$url = get_post_meta( $p->ID, '_luxport_url', true );
	return $url ? array( $url, true ) : array( get_permalink( $p ), false );
}

/**
 * Mega menu under the Portfolio item: your newest/ordered projects with their
 * Featured Images (4, 6 or 8 — Profile & Settings → Site header).
 */
function luxport_html_mega_menu( $item ) {
	$o     = luxport_get_settings();
	$count = in_array( (int) $o['header_mega_count'], array( 4, 6, 8 ), true ) ? (int) $o['header_mega_count'] : 6;
	$items = luxport_portfolio_items( $count );
	if ( ! $items ) {
		return '';
	}
	$all = $item['url'];
	if ( luxport_uses_cpt_pages() && get_post_type_archive_link( 'luxport_project' ) ) {
		$all = get_post_type_archive_link( 'luxport_project' );
	}

	$m  = '<div class="lux-mega lux-mega--' . $count . '"><div class="lux-mega-in">';
	$m .= '<div class="lux-mega-head"><span>' . esc_html( luxport_t( 'Featured projects' ) ) . '</span><a href="' . esc_url( $all ) . '">' . esc_html( luxport_t( 'View all projects' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></div>';
	$m .= '<ul class="lux-mega-grid">';
	foreach ( $items as $i => $p ) {
		list( $url, $external ) = luxport_mega_link( $p );
		$title = get_the_title( $p );
		$meta  = 'post' === $p->post_type ? get_post_meta( $p->ID, 'industry', true ) : get_post_meta( $p->ID, '_luxport_client', true );
		$img   = luxport_image_tag( get_post_thumbnail_id( $p ), 'medium_large', luxport_placeholder( 'project', $title, $i ), '' );
		$m .= '<li><a class="lux-mega-card" href="' . esc_url( $url ) . '"' . ( $external ? ' target="_blank" rel="noopener"' : '' ) . '>';
		$m .= '<span class="lux-mega-img">' . $img . '</span>';
		$m .= '<span class="lux-mega-txt"><strong>' . esc_html( $title ) . '</strong>' . ( $meta ? '<small>' . esc_html( $meta ) . '</small>' : '' ) . '</span>';
		$m .= '</a></li>';
	}
	$m .= '</ul></div></div>';
	return $m;
}

function luxport_html_site_header() {
	luxport_require_assets();
	$o    = luxport_get_settings();
	$home = home_url( '/' );
	$id   = 'lux-menu-' . wp_rand( 100, 999 );

	$logo_attr = array( 'class' => 'lux-header-logo-img', 'alt' => $o['brand_name'] . $o['brand_accent'] );
	$logo      = $o['header_logo'] ? luxport_appearance_logo( wp_get_attachment_image( (int) $o['header_logo'], 'medium', false, $logo_attr ), $logo_attr ) : '';
	if ( ! $logo ) {
		$logo = '<span class="lux-logo-dot" aria-hidden="true"></span><span class="lux-logo-text">' . esc_html( $o['brand_name'] ) . '<span>' . esc_html( $o['brand_accent'] ) . '</span></span>';
	}

	$h  = '<header class="lux-header' . ( $o['header_sticky'] ? ' is-sticky' : '' ) . '" data-lux-header>';
	$h .= '<div class="lux-header-in">';
	$h .= '<a class="lux-logo lux-header-logo" href="' . esc_url( $home ) . '" rel="home">' . $logo . '</a>';
	$h .= '<nav class="lux-menu" id="' . esc_attr( $id ) . '" aria-label="' . esc_attr( luxport_t( 'Main menu' ) ) . '"><ul>';
	$mega_done = false;
	foreach ( luxport_header_items() as $it ) {
		$mega = '';
		if ( ! empty( $it['mega_svc'] ) && ! empty( $o['header_mega_svc'] ) ) {
			$mega = luxport_html_service_mega( $it );
		}
		if ( ! $mega && ! $mega_done && ! empty( $it['mega'] ) && $o['header_mega'] ) {
			$mega = luxport_html_mega_menu( $it );
			if ( $mega ) {
				$mega_done = true;
				// Always open the portfolio index in the language being shown.
				if ( luxport_uses_cpt_pages() && luxport_is_portfolio_url( $it['url'] ) && get_post_type_archive_link( 'luxport_project' ) ) {
					$it['url'] = get_post_type_archive_link( 'luxport_project' );
				}
			}
		}
		$has   = ! empty( $it['children'] ) && ! $mega;
		$cls   = $mega ? 'has-sub has-mega' : ( $has ? 'has-sub' : '' );
		$tgt   = ! empty( $it['target'] ) ? ' target="' . esc_attr( $it['target'] ) . '" rel="noopener"' : '';
		$h    .= '<li' . ( $cls ? ' class="' . $cls . '"' : '' ) . '><a href="' . esc_url( $it['url'] ) . '"' . $tgt . ( $mega ? ' aria-haspopup="true"' : '' ) . '>' . esc_html( $it['label'] ) . ( $has || $mega ? ' <i aria-hidden="true"></i>' : '' ) . '</a>';
		$h    .= $mega;
		if ( $has ) {
			$h .= '<ul class="lux-sub">';
			foreach ( $it['children'] as $c ) {
				$ct = ! empty( $c['target'] ) ? ' target="' . esc_attr( $c['target'] ) . '" rel="noopener"' : '';
				$h .= '<li><a href="' . esc_url( $c['url'] ) . '"' . $ct . '>' . esc_html( $c['label'] ) . '</a></li>';
			}
			$h .= '</ul>';
		}
		$h .= '</li>';
	}
	if ( $o['header_cta'] ) {
		$h .= '<li class="lux-menu-cta"><a class="lux-btn primary" href="' . esc_url( luxport_contact_or( $o['header_cta_url'] ) ) . '">' . esc_html( $o['header_cta'] ) . '</a></li>';
	}
	$h .= '</ul></nav>';
	$h .= '<div class="lux-header-right">';
	$switch = $o['header_langs'] ? luxport_language_links() : array();
	if ( $switch ) {
		$h .= '<div class="lux-lang" role="navigation" aria-label="' . esc_attr( luxport_t( 'Language' ) ) . '">';
		foreach ( $switch as $l ) {
			$h .= '<a href="' . esc_url( $l['url'] ) . '" hreflang="' . esc_attr( $l['slug'] ) . '" lang="' . esc_attr( $l['slug'] ) . '" title="' . esc_attr( $l['name'] ) . '"' . ( $l['current'] ? ' class="is-current" aria-current="true"' : '' ) . '>' . esc_html( $l['label'] ) . '</a>';
		}
		$h .= '</div>';
	}
	if ( $o['header_cta'] ) {
		$h .= '<a class="lux-btn primary lux-header-cta" href="' . esc_url( luxport_contact_or( $o['header_cta_url'] ) ) . '">' . esc_html( $o['header_cta'] ) . '</a>';
	}
	$h .= '<button type="button" class="lux-burger" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr( luxport_t( 'Open menu' ) ) . '"><span></span><span></span><span></span></button>';
	$h .= '</div>';
	$h .= '</div></header>';
	return $h;
}

/**
 * Where "Contact me / Hubungi saya" buttons go: your contact page when its address is
 * set (Profile & Settings → Contact & quote form), otherwise the form on the home page.
 */
function luxport_contact_link() {
	$url = trim( (string) luxport_opt( 'contact_url' ) );
	return $url ? luxport_header_url( $url ) : home_url( '/#lux-contact' );
}

/** Buttons whose link is still the default form anchor follow the contact page address. */
function luxport_contact_or( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url || in_array( $url, array( '/#lux-contact', '#lux-contact' ), true ) ) {
		return luxport_contact_link();
	}
	return luxport_header_url( $url );
}

/** "/#lux-contact" → https://example.com/#lux-contact (works from every page). */
function luxport_header_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return home_url( '/#lux-contact' );
	}
	if ( 0 === strpos( $url, '#' ) ) {
		return home_url( '/' . $url );
	}
	if ( 0 === strpos( $url, '/' ) ) {
		return home_url( $url );
	}
	return $url;
}

add_shortcode( 'luxport_header', 'luxport_html_site_header' );

/* ---------- site footer: [luxport_footer] (put it in the Ultimate Addons footer template) ---------- */

function luxport_html_site_footer() {
	luxport_require_assets();
	$o    = luxport_get_settings();
	$home = home_url( '/' );

	$logo = $o['footer_logo'] ? wp_get_attachment_image( (int) $o['footer_logo'], 'medium_large', false, array( 'class' => 'lux-foot-logo-img', 'alt' => $o['brand_name'] . $o['brand_accent'], 'loading' => 'lazy' ) ) : '';
	if ( ! $logo ) {
		$logo = '<span class="lux-logo-dot" aria-hidden="true"></span><span class="lux-logo-text">' . esc_html( $o['brand_name'] ) . '<span>' . esc_html( $o['brand_accent'] ) . '</span></span>';
	}

	// Column 1: brand.
	$f  = '<footer class="lux-sitefoot"><div class="lux-sitefoot-in">';
	$f .= '<div class="lux-sitefoot-brand"><a class="lux-sitefoot-logo" href="' . esc_url( $home ) . '" rel="home">' . $logo . '</a>';
	if ( $o['footer_about'] ) {
		$f .= '<p>' . esc_html( $o['footer_about'] ) . '</p>';
	}
	$social = luxport_social_links( $o );
	if ( $social ) {
		$f .= '<div class="lux-sitefoot-social">';
		foreach ( $social as $label => $link ) {
			$f .= luxport_social_link_html( $label, $link );
		}
		$f .= '</div>';
	}
	$f .= '</div>';

	// Column 2: menu (a chosen WordPress menu, or the same links as the header).
	$items = array();
	$menu  = trim( (string) $o['footer_menu'] );
	if ( $menu ) {
		$mi = wp_get_nav_menu_items( is_numeric( $menu ) ? (int) $menu : $menu );
		foreach ( $mi ? $mi : array() as $it ) {
			if ( ! (int) $it->menu_item_parent ) {
				$items[] = array( 'label' => $it->title, 'url' => $it->url );
			}
		}
	}
	if ( ! $items ) {
		$items = luxport_header_items();
		if ( $o['show_contact'] && ! luxport_items_have_link( $items, luxport_contact_link(), $o['contact_nav'] ) ) {
			$items[] = array( 'label' => $o['contact_nav'], 'url' => luxport_contact_link() );
		}
	}
	$f .= '<nav class="lux-sitefoot-col" aria-label="' . esc_attr( luxport_t( 'Footer menu' ) ) . '"><h3>' . esc_html( luxport_t( 'Menu' ) ) . '</h3><ul>';
	foreach ( $items as $it ) {
		$f .= '<li><a href="' . esc_url( $it['url'] ) . '">' . esc_html( $it['label'] ) . '</a></li>';
	}
	$f .= '</ul></nav>';

	// Column 3: services.
	$services = $o['show_services'] ? luxport_query( 'luxport_service' ) : array();
	if ( $services ) {
		$f .= '<div class="lux-sitefoot-col"><h3>' . esc_html( $o['svc_nav'] ) . '</h3><ul>';
		foreach ( $services as $svc ) {
			$f .= '<li><a href="' . esc_url( $home . '#lux-services' ) . '">' . esc_html( get_the_title( $svc ) ) . '</a></li>';
		}
		$f .= '</ul></div>';
	}

	// Column 4: contact.
	$wa  = luxport_whatsapp_url();
	$num = preg_replace( '/\D/', '', (string) $o['whatsapp'] );
	if ( 0 === strpos( $num, '0' ) ) {
		$num = '62' . substr( $num, 1 );
	}
	$f .= '<div class="lux-sitefoot-col"><h3>' . esc_html( $o['contact_nav'] ) . '</h3><ul class="lux-sitefoot-contact">';
	if ( $wa ) {
		$f .= '<li><span>' . luxport_channel_icon( 'whatsapp', $o ) . 'WhatsApp</span><a href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">+' . esc_html( $num ) . '</a></li>';
	}
	if ( $o['email'] ) {
		$f .= '<li><span>' . luxport_channel_icon( 'email', $o ) . 'Email</span><a href="mailto:' . esc_attr( antispambot( $o['email'] ) ) . '">' . esc_html( antispambot( $o['email'] ) ) . '</a></li>';
	}
	if ( $o['person_location'] ) {
		$f .= '<li><span>' . luxport_svg( 'pin' ) . esc_html( luxport_t( 'Location' ) ) . '</span>' . esc_html( $o['person_location'] ) . '</li>';
	}
	$f .= '</ul>';
	if ( $o['show_contact'] && $o['header_cta'] ) {
		$f .= '<a class="lux-btn primary" href="' . esc_url( luxport_contact_or( $o['header_cta_url'] ) ) . '">' . esc_html( $o['header_cta'] ) . '</a>';
	}
	$f .= '</div>';

	// Bottom bar.
	$f .= '</div><div class="lux-sitefoot-bar"><span>' . esc_html( str_replace( '{year}', gmdate( 'Y' ), $o['footer_text'] ) ) . luxport_credit_html() . '</span>';
	$f .= '<a href="#top" class="lux-totop" data-lux-totop>' . esc_html( luxport_t( 'Back to top' ) ) . ' ' . luxport_svg( 'arrow-up' ) . '</a></div>';
	$f .= '</footer>';
	return $f;
}
add_shortcode( 'luxport_footer', 'luxport_html_site_footer' );

/* ---------- standalone contact page: [luxport_contact_page faq="yes"] ---------- */

function luxport_html_contact_page( $atts = array() ) {
	$atts = shortcode_atts( array( 'faq' => 'yes' ), $atts, 'luxport_contact_page' );
	$o    = luxport_get_settings();
	$wa   = luxport_whatsapp_url();
	$num  = preg_replace( '/\D/', '', (string) $o['whatsapp'] );
	if ( 0 === strpos( $num, '0' ) ) {
		$num = '62' . substr( $num, 1 );
	}

	// Hero with the page's H1.
	$h  = '<div class="lux-wrap lux-cp-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( luxport_t( 'Home' ) ) . '</a><span>/</span><em>' . esc_html( $o['cp_eyebrow'] ) . '</em></nav>';
	$h .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['cp_eyebrow'] ) . '</div>';
	$h .= '<h1>' . luxport_heading( $o['cp_title'], $o['cp_highlight'] ) . '</h1>';
	if ( $o['cp_lead'] ) {
		$h .= '<p class="lux-cp-lead">' . esc_html( $o['cp_lead'] ) . '</p>';
	}
	$h .= '</div></div>';

	// Contact cards + form.
	$h .= '<div class="lux-sec lux-cp-main"><div class="lux-wrap lux-cp-grid"><div class="lux-cp-cards">';
	if ( $wa ) {
		$h .= '<div class="lux-cp-card lux-r"><div class="lux-ico" aria-hidden="true">' . luxport_channel_icon( 'whatsapp', $o ) . '</div><h2>WhatsApp</h2><p>+' . esc_html( $num ) . '</p><a class="lux-btn primary" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . esc_html( luxport_t( 'Chat on WhatsApp' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></div>';
	}
	if ( $o['email'] ) {
		$mail = antispambot( $o['email'] );
		$h   .= '<div class="lux-cp-card lux-r"><div class="lux-ico" aria-hidden="true">' . luxport_channel_icon( 'email', $o ) . '</div><h2>Email</h2><p><a href="mailto:' . esc_attr( $mail ) . '">' . esc_html( $mail ) . '</a></p><a class="lux-btn ghost" href="mailto:' . esc_attr( $mail ) . '">' . esc_html( luxport_t( 'Send an email' ) ) . '</a></div>';
	}
	$social = luxport_social_links( $o );
	if ( $social ) {
		$h .= '<div class="lux-cp-card lux-r"><div class="lux-ico" aria-hidden="true">' . luxport_svg( 'globe' ) . '</div><h2>' . esc_html( luxport_t( 'Social media' ) ) . '</h2><div class="lux-cp-social">';
		foreach ( $social as $label => $link ) {
			$h .= luxport_social_link_html( $label, $link );
		}
		$h .= '</div></div>';
	}
	if ( $o['cp_note'] || $o['cp_hours'] ) {
		$h .= '<div class="lux-cp-note lux-r"><i aria-hidden="true"></i><div>';
		if ( $o['cp_note'] ) {
			$h .= '<strong>' . esc_html( $o['cp_note'] ) . '</strong>';
		}
		if ( $o['cp_hours'] ) {
			$h .= '<span>' . esc_html( $o['cp_hours'] ) . '</span>';
		}
		$h .= '</div></div>';
	}
	$h .= '</div>';
	if ( $o['form_enabled'] ) {
		$h .= '<div class="lux-cp-form lux-r" id="lux-contact"><h2>' . esc_html( $o['cp_form_title'] ) . '</h2>' . luxport_html_quote_form() . '</div>';
	}
	$h .= '</div></div>';

	if ( 'no' !== strtolower( $atts['faq'] ) && $o['show_faq'] ) {
		$h .= luxport_html_faq();
	}

	return luxport_wrap( $h, 'lux-contact-page' ) . luxport_contact_page_schema();
}
add_shortcode( 'luxport_contact_page', 'luxport_html_contact_page' );

/** ContactPage schema pointing at the same Person as the home page. */
function luxport_contact_page_schema() {
	$o = luxport_get_settings();
	if ( empty( $o['schema_enabled'] ) ) {
		return '';
	}
	$url  = is_singular() ? get_permalink() : home_url( '/' );
	$node = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'ContactPage',
		'@id'        => $url . '#contactpage',
		'url'        => $url,
		'name'       => trim( $o['cp_title'] . ' ' . $o['cp_highlight'] ),
		'inLanguage' => 'id' === luxport_lang() ? 'id-ID' : 'en',
		'about'      => array( '@id' => luxport_person_id() ),
		'mainEntity' => array( '@id' => luxport_person_id() ),
	);
	return '<script type="application/ld+json">' . wp_json_encode( $node, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

/* ---------- standalone about page: [luxport_about_page] ---------- */

function luxport_html_about_page() {
	$o = luxport_get_settings();

	$h  = '<div class="lux-wrap lux-cp-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( luxport_t( 'Home' ) ) . '</a><span>/</span><em>' . esc_html( $o['ap_eyebrow'] ) . '</em></nav>';
	$h .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['ap_eyebrow'] ) . '</div>';
	$h .= '<h1>' . luxport_heading( $o['ap_title'], $o['ap_highlight'] ) . '</h1>';
	if ( $o['ap_lead'] ) {
		$h .= '<p class="lux-cp-lead">' . esc_html( $o['ap_lead'] ) . '</p>';
	}
	$h .= '</div></div>';

	$h .= luxport_html_about( true );
	$h .= luxport_html_experience();

	// Call to action.
	$work = home_url( '/#lux-work' );
	if ( 'posts' !== $o['work_source'] && get_post_type_archive_link( 'luxport_project' ) ) {
		$work = get_post_type_archive_link( 'luxport_project' );
	}
	$h .= '<div class="lux-sec"><div class="lux-wrap"><div class="lux-contact lux-r">';
	$h .= '<h2>' . luxport_heading( $o['ap_cta_title'], $o['ap_cta_highlight'] ) . '</h2>';
	if ( $o['ap_cta_lead'] ) {
		$h .= '<p class="lux-lead">' . esc_html( $o['ap_cta_lead'] ) . '</p>';
	}
	$h .= '<div class="lux-cta lux-cta-center"><a class="lux-btn primary" href="' . esc_url( luxport_contact_or( $o['ap_cta_url'] ) ) . '">' . esc_html( $o['ap_cta_btn'] ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
	$h .= '<a class="lux-btn ghost" href="' . esc_url( $work ) . '">' . esc_html( $o['ap_work_btn'] ) . '</a>';
	if ( ! empty( $o['cv_in_ap_cta'] ) ) {
		$h .= luxport_cv_button( 'ghost' );
	}
	$h .= '</div>';
	$h .= '</div></div></div>';

	return luxport_wrap( $h, 'lux-about-page' ) . luxport_about_page_schema();
}
add_shortcode( 'luxport_about_page', 'luxport_html_about_page' );

/** AboutPage + the full Person (same @id as on the home page). */
function luxport_about_page_schema() {
	$o = luxport_get_settings();
	if ( empty( $o['schema_enabled'] ) ) {
		return '';
	}
	if ( luxport_yoast_active() ) {
		// Yoast's WebPage becomes AboutPage + ProfilePage (luxport_yoast_webpage); we add the Person.
		return luxport_schema_jsonld( false );
	}
	$url  = is_singular() ? get_permalink() : home_url( '/' );
	$page = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'AboutPage',
		'@id'        => $url . '#aboutpage',
		'url'        => $url,
		'name'       => trim( $o['ap_title'] . ' ' . $o['ap_highlight'] ),
		'inLanguage' => 'id' === luxport_lang() ? 'id-ID' : 'en',
		'mainEntity' => array( '@id' => luxport_person_id() ),
	);
	return '<script type="application/ld+json">' . wp_json_encode( $page, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . luxport_schema_jsonld( false );
}

/* ---------- Yoast SEO ---------- */

function luxport_yoast_active() {
	return defined( 'WPSEO_VERSION' );
}

/** Does this page show the portfolio? (checks normal content and Elementor data) */
function luxport_page_has_portfolio( $post_id ) {
	if ( ! $post_id ) {
		return false;
	}
	$haystack = (string) get_post_field( 'post_content', $post_id ) . (string) get_post_meta( $post_id, '_elementor_data', true );
	return (bool) preg_match( '/\[luxport_(portfolio|faq|schema|about_page)/', $haystack );
}

/**
 * Yoast prints a WebPage for every page. On the portfolio page we make it a
 * ProfilePage whose main entity is the Person, so both graphs describe one page.
 */
function luxport_yoast_webpage( $data ) {
	$o = luxport_get_settings();
	if ( empty( $o['schema_enabled'] ) || ! is_singular() || ! luxport_page_has_portfolio( get_queried_object_id() ) ) {
		return $data;
	}
	$types         = isset( $data['@type'] ) ? (array) $data['@type'] : array( 'WebPage' );
	$types[]       = 'ProfilePage';
	if ( false !== strpos( (string) get_post_field( 'post_content', get_queried_object_id() ) . (string) get_post_meta( get_queried_object_id(), '_elementor_data', true ), '[luxport_about_page' ) ) {
		$types[] = 'AboutPage';
	}
	$data['@type'] = array_values( array_unique( $types ) );
	$data['mainEntity'] = array( '@id' => luxport_person_id() );
	return $data;
}
add_filter( 'wpseo_schema_webpage', 'luxport_yoast_webpage' );

/** The quote form (alerts + form), used by [luxport_contact] and [luxport_contact_page]. */
function luxport_html_quote_form() {
	$o      = luxport_get_settings();
	$status = isset( $_GET['luxport_sent'] ) ? sanitize_key( wp_unslash( $_GET['luxport_sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	$html   = '';
	$messages = array(
		'1'       => array( 'ok', $o['form_success'] ),
		'missing' => array( 'err', luxport_t( 'Please fill in your name, a valid email and a message.' ) ),
		'expired' => array( 'err', luxport_t( 'The form expired — please try again.' ) ),
		'slow'    => array( 'err', luxport_t( 'Too many requests — please wait a few minutes or message me on WhatsApp.' ) ),
	);
	if ( isset( $messages[ $status ] ) ) {
		$html .= '<div class="lux-alert lux-alert-' . esc_attr( $messages[ $status ][0] ) . '" role="status">' . esc_html( $messages[ $status ][1] ) . '</div>';
	}

	$back     = is_singular() ? get_permalink() : home_url( '/' );
	$services = wp_list_pluck( luxport_query( 'luxport_service' ), 'post_title' );
	$budgets  = luxport_split_list( $o['budget_options'], "\n" );

	$html .= '<form class="lux-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$html .= '<input type="hidden" name="action" value="luxport_quote">';
	$html .= wp_nonce_field( 'luxport_quote', 'luxport_quote_nonce', false, false );
	$html .= '<input type="hidden" name="luxport_back" value="' . esc_url( $back ) . '">';
	$html .= '<div class="lux-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="luxport_hpf" value="" tabindex="-1" autocomplete="off" data-lpignore="true" data-1p-ignore></label></div><input type="hidden" name="luxport_js" value="">';
	$html .= '<div class="lux-form-grid">';
	$html .= '<label>' . esc_html( luxport_t( 'Your name' ) ) . ' *<input type="text" name="luxport_name" required autocomplete="name"></label>';
	$html .= '<label>' . esc_html( luxport_t( 'Email' ) ) . ' *<input type="email" name="luxport_email" required autocomplete="email"></label>';
	$html .= '<label>' . esc_html( luxport_t( 'WhatsApp (optional)' ) ) . '<input type="tel" name="luxport_phone" autocomplete="tel"></label>';
	$html .= '<label>' . esc_html( luxport_t( 'Service' ) ) . '<select name="luxport_service">';
	foreach ( $services as $s ) {
		$html .= '<option value="' . esc_attr( $s ) . '">' . esc_html( $s ) . '</option>';
	}
	$html .= '<option value="' . esc_attr( luxport_t( 'Something else' ) ) . '">' . esc_html( luxport_t( 'Something else' ) ) . '</option></select></label>';
	if ( $budgets ) {
		$html .= '<label class="lux-span2">' . esc_html( luxport_t( 'Budget' ) ) . '<select name="luxport_budget">';
		foreach ( $budgets as $b ) {
			$html .= '<option value="' . esc_attr( $b ) . '">' . esc_html( $b ) . '</option>';
		}
		$html .= '</select></label>';
	}
	$html .= '<label class="lux-span2">' . esc_html( luxport_t( 'Tell me about your project' ) ) . ' *<textarea name="luxport_message" rows="5" required></textarea></label>';
	$html .= '</div>';
	$html .= '<button type="submit" class="lux-btn primary">' . esc_html( luxport_t( 'Send request' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</button>';
	$html .= '</form>';
	return $html;
}

/**
 * Social links in display order: label => array( url, username ).
 * Only links with a URL are returned.
 */
function luxport_social_links( $o = null ) {
	$o     = $o ? $o : luxport_get_settings();
	$links = array(
		'LinkedIn'  => array( $o['linkedin_url'], $o['linkedin_user'] ),
		'GitHub'    => array( $o['github_url'], $o['github_user'] ),
		'Instagram' => array( $o['instagram_url'], $o['instagram_user'] ),
	);
	if ( $o['other_label'] && $o['other_url'] ) {
		$links[ $o['other_label'] ] = array( $o['other_url'], $o['other_user'] );
	}
	return array_filter(
		$links,
		function ( $l ) {
			return '' !== trim( (string) $l[0] );
		}
	);
}

/** One social link: the network name, plus the username when one is set. */
function luxport_social_link_html( $label, $link, $rel = 'noopener me' ) {
	$user = trim( (string) $link[1] );
	$net  = in_array( $label, array( 'LinkedIn', 'GitHub', 'Instagram' ), true ) ? strtolower( $label ) : 'other';
	$text = '<span class="lux-soc-ico">' . luxport_channel_icon( $net ) . '</span>' . ( $user
		? '<span class="lux-soc-net">' . esc_html( $label ) . '</span><span class="lux-soc-user">' . esc_html( $user ) . '</span>'
		: '<span class="lux-soc-net">' . esc_html( $label ) . '</span>' );
	$aria = $user ? ' aria-label="' . esc_attr( $label . ': ' . $user ) . '"' : '';
	return '<a class="lux-soc' . ( $user ? ' has-user' : '' ) . '" href="' . esc_url( $link[0] ) . '" target="_blank" rel="' . esc_attr( $rel ) . '"' . $aria . '>' . $text . '</a>';
}

function luxport_html_footer() {
	$o      = luxport_get_settings();
	$text   = str_replace( '{year}', gmdate( 'Y' ), $o['footer_text'] );
	$html = '<footer class="lux-foot"><span>' . esc_html( $text ) . luxport_credit_html() . '</span><div>';
	foreach ( luxport_social_links( $o ) as $label => $link ) {
		$html .= luxport_social_link_html( $label, $link, 'noopener' );
	}
	$html .= '</div></footer>';
	return $html;
}

/* ---------- shortcodes ---------- */

function luxport_sc_portfolio() {
	$o     = luxport_get_settings();
	$nav   = $o['show_nav'] ? luxport_html_nav() : '';
	$inner = '<div class="lux-wrap' . ( $nav ? '' : ' lux-no-nav' ) . '">' . $nav . luxport_html_hero() . '</div>';
	if ( $o['show_about'] ) {
		$inner .= luxport_html_about();
	}
	if ( $o['show_experience'] ) {
		$inner .= luxport_html_experience();
	}
	if ( $o['show_work'] ) {
		$inner .= luxport_html_projects();
	}
	if ( $o['show_services'] ) {
		$inner .= luxport_html_services();
	}
	// Quote form first, then the FAQ (answers questions people still have after seeing the form).
	if ( $o['show_contact'] ) {
		$inner .= luxport_html_contact( false );
	}
	if ( $o['show_faq'] ) {
		$inner .= luxport_html_faq();
	}
	if ( $o['show_posts'] ) {
		$inner .= luxport_html_latest_posts();
	}
	if ( $o['show_footer'] ) {
		$inner .= '<div class="lux-wrap">' . luxport_html_footer() . '</div>';
	}
	return luxport_wrap( $inner, 'lux-portfolio' ) . luxport_schema_jsonld();
}
add_shortcode( 'luxport_portfolio', 'luxport_sc_portfolio' );

add_shortcode(
	'luxport_hero',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'nav' => luxport_opt( 'show_nav' ) ? 'yes' : 'no' ), $atts, 'luxport_hero' );
		$nav  = 'yes' === strtolower( $atts['nav'] ) ? luxport_html_nav() : '';
		return luxport_wrap( '<div class="lux-wrap">' . $nav . luxport_html_hero() . '</div>' );
	}
);
add_shortcode( 'luxport_about', function () { return luxport_wrap( luxport_html_about() ); } );
add_shortcode( 'luxport_experience', function () { return luxport_wrap( luxport_html_experience() ); } );
add_shortcode(
	'luxport_projects',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'count' => null ), $atts, 'luxport_projects' );
		return luxport_wrap( luxport_html_projects( null === $atts['count'] ? null : (int) $atts['count'] ) );
	}
);
add_shortcode( 'luxport_services', function () { return luxport_wrap( luxport_html_services() ); } );
add_shortcode( 'luxport_faq', function () { return luxport_wrap( luxport_html_faq() ) . luxport_schema_jsonld(); } );
add_shortcode( 'luxport_schema', function () { return luxport_schema_jsonld(); } );
add_shortcode( 'luxport_contact', function () { return luxport_wrap( luxport_html_contact() ); } );


/* ---------- CV download button ---------- */

/** The CV attachment for the language being shown (0 = none uploaded). */
function luxport_cv_attachment() {
	$o   = luxport_get_settings();
	$id  = (int) $o['cv_file'];
	$alt = (int) $o['cv_file_alt'];
	if ( $alt && luxport_lang() !== luxport_default_lang() && wp_get_attachment_url( $alt ) ) {
		$id = $alt;
	}
	return $id && wp_get_attachment_url( $id ) ? $id : 0;
}

/** "Download CV" button; empty string until a CV is uploaded. */
function luxport_cv_button( $style = 'ghost', $label = '' ) {
	$id = luxport_cv_attachment();
	if ( ! $id ) {
		return '';
	}
	$o     = luxport_get_settings();
	$url   = wp_get_attachment_url( $id );
	$label = $label ? $label : ( $o['cv_label'] ? $o['cv_label'] : luxport_t( 'Download CV' ) );
	$meta  = '';
	if ( ! empty( $o['cv_show_meta'] ) ) {
		$path = get_attached_file( $id );
		$size = ( $path && file_exists( $path ) ) ? size_format( filesize( $path ), 0 ) : '';
		$ext  = strtoupper( (string) pathinfo( $url, PATHINFO_EXTENSION ) );
		$meta = trim( $ext . ( $size ? ' · ' . $size : '' ) );
	}
	$file  = sanitize_file_name( wp_basename( $url ) );
	$style = in_array( $style, array( 'primary', 'ghost' ), true ) ? $style : 'ghost';
	$open  = ! isset( $o['cv_new_tab'] ) || ! empty( $o['cv_new_tab'] );
	$attrs = $open ? ' target="_blank" rel="noopener"' : ' download="' . esc_attr( $file ) . '"';
	return '<a class="lux-btn ' . esc_attr( $style ) . ' lux-cv-btn" href="' . esc_url( $url ) . '"' . $attrs . ' type="application/pdf">'
		. luxport_svg( $open ? 'arrow-up-right' : 'download' ) . '<span>' . esc_html( $label ) . '</span>'
		. ( $meta ? '<small class="lux-cv-meta">' . esc_html( $meta ) . '</small>' : '' ) . '</a>';
}

/** [luxport_cv_button style="primary|ghost" label="…"] — the CV button anywhere (Elementor, posts, case studies). */
function luxport_html_cv_button( $atts = array() ) {
	$atts = shortcode_atts( array( 'style' => 'primary', 'label' => '', 'align' => '' ), $atts, 'luxport_cv_button' );
	$btn  = luxport_cv_button( $atts['style'], $atts['label'] );
	if ( ! $btn ) {
		return current_user_can( 'edit_posts' ) ? '<p><strong>Lux Portfolio:</strong> ' . esc_html( 'Upload your CV in Lux Portfolio > Profile & Settings > CV download to show this button.' ) . '</p>' : '';
	}
	$align = in_array( $atts['align'], array( 'center', 'right' ), true ) ? ' style="text-align:' . $atts['align'] . '"' : '';
	return '<div class="lux lux-cv-wrap"' . $align . '>' . $btn . '</div>';
}
add_shortcode( 'luxport_cv_button', 'luxport_html_cv_button' );


/** WhatsApp greeting with the person's first name ("Hi Alex, …"), or without a name when none is set. */
function luxport_wa_hello( $with_name, $without_name, $subject ) {
	$o    = luxport_get_settings();
	$name = luxport_first_alt() ? luxport_first_alt() : trim( (string) $o['person_name'] );
	return $name ? sprintf( luxport_t( $with_name ), $name, $subject ) : sprintf( luxport_t( $without_name ), $subject );
}


/* ---------- 404 page ---------- */

/** The "page not found" page: a big 404, a short message, buttons and suggested links. */
function luxport_html_404() {
	$o       = luxport_get_settings();
	$home    = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	$work    = get_post_type_archive_link( 'luxport_project' );
	$work    = $work ? $work : trailingslashit( $home ) . '#lux-work';
	$contact = trim( (string) $o['contact_url'] ) ? luxport_contact_link() : trailingslashit( $home ) . '#lux-contact';

	$h  = '<div class="lux-wrap lux-404">';
	$h .= '<div class="lux-404-code lux-shine" aria-hidden="true">404</div>';
	$h .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['e404_eyebrow'] ) . '</div>';
	$h .= '<h1>' . luxport_heading( $o['e404_title'], $o['e404_highlight'] ) . '</h1>';
	if ( $o['e404_lead'] ) {
		$h .= '<p class="lux-404-lead">' . esc_html( $o['e404_lead'] ) . '</p>';
	}
	$h .= '<div class="lux-cta lux-cta-center">';
	$h .= '<a class="lux-btn primary" href="' . esc_url( $home ) . '">' . esc_html( luxport_t( 'Back to home' ) ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
	$h .= '<a class="lux-btn ghost" href="' . esc_url( $work ) . '">' . esc_html( luxport_t( 'See my work' ) ) . '</a>';
	$h .= '<a class="lux-btn ghost" href="' . esc_url( $contact ) . '">' . esc_html( luxport_t( 'Contact me' ) ) . '</a>';
	$h .= '</div></div>';

	// Suggested links: each service's own page, plus About, Portfolio and Contact.
	$links = array();
	if ( function_exists( 'luxport_service_pages_all' ) ) {
		foreach ( luxport_service_pages_all() as $s ) {
			if ( ! empty( $s['url'] ) ) {
				$links[] = array( luxport_header_url( $s['url'] ), $s['title'], luxport_service_svg( $s['icon'] ) );
			}
		}
	}
	if ( trim( (string) $o['about_more_url'] ) ) {
		$links[] = array( luxport_header_url( $o['about_more_url'] ), luxport_t( 'About me' ), luxport_svg( 'spark' ) );
	}
	$links[] = array( $work, luxport_t( 'Portfolio' ), luxport_svg( 'briefcase' ) );
	$links[] = array( $contact, luxport_t( 'Contact me' ), luxport_svg( 'chat' ) );

	$h .= '<div class="lux-404-links lux-r"><div class="lux-eyebrow">' . esc_html( $o['e404_suggest'] ) . '</div><ul>';
	foreach ( $links as $l ) {
		$h .= '<li><a href="' . esc_url( $l[0] ) . '"><span class="lux-404-ico" aria-hidden="true">' . $l[2] . '</span><span>' . esc_html( $l[1] ) . '</span>' . luxport_svg( 'arrow-right' ) . '</a></li>';
	}
	$h .= '</ul></div></div>';

	return luxport_wrap( $h, 'lux-404' );
}
