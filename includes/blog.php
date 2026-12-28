<?php
/**
 * [luxport_blog] — blog page in the Lux Portfolio design: hero, post cards with pagination,
 * the contact section underneath, and CollectionPage/ItemList schema.
 *
 * Also: Yoast content analysis for shortcode-only pages, and a redirect from the blog
 * category archive to the blog page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Query-string key for the page number (?halaman=2). Pretty /page/2/ URLs clash with a /blog/%postname%/ structure. */
function luxport_blog_page_arg() {
	return (string) apply_filters( 'luxport_blog_page_arg', 'halaman' );
}

/** Default shortcode attributes. Texts are Indonesian; pass your own on English pages. */
function luxport_blog_defaults() {
	$o    = luxport_get_settings();
	$name = function_exists( 'luxport_first_alt' ) && luxport_first_alt() ? luxport_first_alt() : trim( (string) $o['person_name'] );
	$job  = trim( (string) $o['person_job'] );
	$by   = $name ? ' Ditulis oleh ' . $name . ( $job ? ', ' . $job : '' ) . '.' : '';
	return array(
		'eyebrow'        => 'Blog · Tips & panduan',
		'title'          => 'Blog Tips',
		'highlight'      => 'Website & SEO',
		'intro'          => 'Tips website dan SEO untuk pemilik usaha: cara mengatasi website kena hack, website lemot, tidak muncul di Google, sampai memilih jasa website yang tepat.' . $by,
		'crumb'          => 'Blog',
		'posts_per_page' => 9,
		'category'       => '',
		'contact'        => '1',
		'whatsapp'       => '',
		'wa_text'        => 'Halo, saya baru baca blog Anda dan ingin konsultasi soal website.',
		'wa_label'       => 'Konsultasi via WhatsApp',
		'cta_label'      => 'Minta penawaran',
		'empty'          => 'Belum ada artikel di sini. Artikel baru segera hadir — sementara itu, silakan tanya langsung lewat WhatsApp.',
	);
}

/** WhatsApp link: the shortcode's number, or the one in Profile & Settings. */
function luxport_blog_whatsapp( $number, $text ) {
	$num = preg_replace( '/\D/', '', (string) ( $number ? $number : luxport_opt( 'whatsapp' ) ) );
	if ( ! $num ) {
		return '';
	}
	if ( 0 === strpos( $num, '0' ) ) {
		$num = '62' . substr( $num, 1 );
	}
	return 'https://wa.me/' . $num . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

/** Current page number on a static page: paged → page → ?halaman=. */
function luxport_blog_current_page() {
	$paged = (int) get_query_var( 'paged' );
	if ( $paged < 1 ) {
		$paged = (int) get_query_var( 'page' );
	}
	$arg = luxport_blog_page_arg();
	if ( $paged < 1 && isset( $_GET[ $arg ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$paged = absint( $_GET[ $arg ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return max( 1, $paged );
}

/** The posts for a [luxport_blog] (published only, newest first, current language). */
function luxport_blog_query( $atts, $paged = 1 ) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'orderby'             => 'date',
		'order'               => 'DESC',
		'posts_per_page'      => max( 1, (int) $atts['posts_per_page'] ),
		'paged'               => max( 1, (int) $paged ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => false,
	);
	if ( '' !== trim( (string) $atts['category'] ) ) {
		$args['category_name'] = sanitize_title( $atts['category'] );
	}
	if ( luxport_has_polylang() ) {
		$args['lang'] = luxport_lang();
	}
	return new WP_Query( apply_filters( 'luxport_blog_query_args', $args, $atts ) );
}

/** "3 menit baca" — about 200 words a minute, at least 1. */
function luxport_blog_read_time( $post ) {
	$html  = (string) $post->post_content;
	$html  = preg_replace( '#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html );
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( $html ) ) );
	$mins  = max( 1, (int) round( $words / 200 ) );
	return sprintf( 'id' === luxport_lang() ? '%d menit baca' : '%d min read', $mins );
}

/** One card. The title link is stretched over the whole card, so there is one real link. */
function luxport_blog_card( $post, $first = false, $heading_tag = 'h2' ) {
	$heading_tag = 'h3' === $heading_tag ? 'h3' : 'h2';
	$link  = get_permalink( $post );
	$cats  = get_the_category( $post->ID );
	$cat   = $cats ? $cats[0]->name : '';
	$thumb = get_post_thumbnail_id( $post );
	$attrs = $first ? array( 'loading' => false, 'fetchpriority' => 'high', 'decoding' => 'async' ) : array( 'loading' => 'lazy', 'decoding' => 'async' );
	$attrs['class'] = 'lux-blog-img';
	$attrs['sizes'] = '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 400px';
	$attrs['alt']   = trim( (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) );
	$excerpt        = has_excerpt( $post ) ? $post->post_excerpt : '';
	$excerpt        = wp_trim_words( wp_strip_all_tags( $excerpt ), 25, '…' );

	$h  = '<article class="lux-blog-card lux-r">';
	$h .= '<div class="lux-blog-media">' . ( $thumb ? wp_get_attachment_image( $thumb, 'medium_large', false, $attrs ) : '<span class="lux-blog-noimg" aria-hidden="true"></span>' ) . '</div>';
	$h .= '<div class="lux-blog-body">';
	if ( $cat ) {
		$h .= '<div class="lux-eyebrow lux-blog-cat">' . esc_html( $cat ) . '</div>';
	}
	$h .= '<' . $heading_tag . ' class="lux-blog-title"><a class="lux-blog-link" href="' . esc_url( $link ) . '">' . esc_html( get_the_title( $post ) ) . '</a></' . $heading_tag . '>';
	if ( $excerpt ) {
		$h .= '<p class="lux-blog-excerpt">' . esc_html( $excerpt ) . '</p>';
	}
	$h .= '<p class="lux-blog-meta"><time datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( date_i18n( 'j F Y', get_post_time( 'U', false, $post ) ) ) . '</time><span aria-hidden="true">·</span><span>' . esc_html( luxport_blog_read_time( $post ) ) . '</span></p>';
	$h .= '</div></article>';
	return $h;
}

/** Homepage section: the newest posts in the current language, with a link to the blog page. Empty when there are none. */
function luxport_html_latest_posts() {
	$o = luxport_get_settings();
	$q = luxport_blog_query( array( 'posts_per_page' => 3, 'category' => '' ) );
	if ( ! $q->posts ) {
		return '';
	}
	$url = luxport_blog_page_url();
	$h   = '<div class="lux-sec" id="lux-posts"><div class="lux-wrap">';
	$h  .= '<div class="lux-r"><div class="lux-eyebrow">' . esc_html( $o['posts_eyebrow'] ) . '</div>';
	$h  .= '<h2>' . luxport_heading( $o['posts_title'], $o['posts_highlight'] ) . '</h2>';
	if ( $o['posts_lead'] ) {
		$h .= '<p class="lux-lead">' . esc_html( $o['posts_lead'] ) . '</p>';
	}
	$h .= '</div><div class="lux-blog-grid">';
	foreach ( $q->posts as $post ) {
		$h .= luxport_blog_card( $post, false, 'h3' );
	}
	$h .= '</div>';
	if ( $url && $o['posts_button'] ) {
		$h .= '<div class="lux-cta lux-cta-center lux-posts-more"><a class="lux-btn ghost" href="' . esc_url( $url ) . '">' . esc_html( $o['posts_button'] ) . ' ' . luxport_svg( 'arrow-right' ) . '</a></div>';
	}
	return $h . '</div></div>';
}

/** Prev / numbered / next links (?halaman=N). */
function luxport_blog_pagination( $current, $total ) {
	if ( $total < 2 ) {
		return '';
	}
	$arg  = luxport_blog_page_arg();
	$base = remove_query_arg( $arg, get_permalink() );
	$url  = function ( $n ) use ( $base, $arg ) {
		return 1 === $n ? $base : add_query_arg( $arg, $n, $base );
	};
	$id   = 'id' === luxport_lang();
	$h    = '<nav class="lux-blog-pages" aria-label="' . esc_attr( $id ? 'Halaman artikel' : 'Article pages' ) . '">';
	if ( $current > 1 ) {
		$h .= '<a class="lux-blog-pg lux-blog-prev" href="' . esc_url( $url( $current - 1 ) ) . '" rel="prev">' . esc_html( $id ? '← Sebelumnya' : '← Previous' ) . '</a>';
	}
	for ( $i = 1; $i <= $total; $i++ ) {
		if ( $i === $current ) {
			$h .= '<span class="lux-blog-pg is-current" aria-current="page">' . (int) $i . '</span>';
		} elseif ( 1 === $i || $i === $total || abs( $i - $current ) <= 1 ) {
			$h .= '<a class="lux-blog-pg" href="' . esc_url( $url( $i ) ) . '">' . (int) $i . '</a>';
		} elseif ( 2 === abs( $i - $current ) ) {
			$h .= '<span class="lux-blog-pg is-gap" aria-hidden="true">…</span>';
		}
	}
	if ( $current < $total ) {
		$h .= '<a class="lux-blog-pg lux-blog-next" href="' . esc_url( $url( $current + 1 ) ) . '" rel="next">' . esc_html( $id ? 'Berikutnya →' : 'Next →' ) . '</a>';
	}
	return $h . '</nav>';
}

/** [luxport_blog] */
function luxport_html_blog( $atts = array() ) {
	$atts  = shortcode_atts( luxport_blog_defaults(), $atts, 'luxport_blog' );
	$paged = luxport_blog_current_page();
	$q     = luxport_blog_query( $atts, $paged );
	$wa    = luxport_blog_whatsapp( $atts['whatsapp'], $atts['wa_text'] );
	luxport_require_assets();

	// Hero (same structure as the location pages).
	$h  = '<div class="lux-wrap lux-cp-hero lux-blog-hero">';
	$h .= '<nav class="lux-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ) . '">' . esc_html( luxport_t( 'Home' ) ) . '</a><span>/</span><em>' . esc_html( $atts['crumb'] ) . '</em></nav>';
	$h .= '<div class="lux-r">';
	if ( $atts['eyebrow'] ) {
		$h .= '<div class="lux-eyebrow">' . esc_html( $atts['eyebrow'] ) . '</div>';
	}
	$h .= '<h1>' . luxport_heading( $atts['title'], $atts['highlight'] ) . '</h1>';
	if ( $atts['intro'] ) {
		$h .= '<p class="lux-cp-lead">' . esc_html( $atts['intro'] ) . '</p>';
	}
	$h .= '<div class="lux-cta">';
	if ( $wa ) {
		$h .= '<a class="lux-btn primary" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . esc_html( $atts['wa_label'] ) . ' ' . luxport_svg( 'arrow-right' ) . '</a>';
	}
	$h .= '<a class="lux-btn ghost" href="#lux-contact">' . esc_html( $atts['cta_label'] ) . '</a></div>';
	$h .= '</div></div>';

	// Grid.
	$h .= '<div class="lux-sec lux-blog-list"><div class="lux-wrap">';
	if ( $q->have_posts() ) {
		$h .= '<div class="lux-blog-grid">';
		$i  = 0;
		foreach ( $q->posts as $post ) {
			$h .= luxport_blog_card( $post, 0 === $i && 1 === $paged );
			$i++;
		}
		$h .= '</div>';
		$h .= luxport_blog_pagination( $paged, (int) $q->max_num_pages );
	} else {
		$h .= '<div class="lux-blog-empty lux-r"><p>' . esc_html( $atts['empty'] ) . '</p>';
		if ( $wa ) {
			$h .= '<a class="lux-btn primary" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . esc_html( $atts['wa_label'] ) . '</a>';
		}
		$h .= '</div>';
	}
	$h .= '</div></div>';

	$out = '<section class="lux lux-bleed lux-blog-sec" id="lux-blog">'
		. '<div class="lux-bg" aria-hidden="true"><div class="lux-blob b1"></div><div class="lux-blob b2"></div><div class="lux-blob b3"></div><div class="lux-blob b4"></div><div class="lux-blob b5"></div><div class="lux-grid"></div></div>'
		. '<div class="lux-cursor" aria-hidden="true"></div>' . $h . '</section>';

	if ( ! defined( 'WPSEO_VERSION' ) ) {
		$out .= luxport_blog_schema_tag( $q->posts );
	}
	wp_reset_postdata();

	if ( in_array( strtolower( (string) $atts['contact'] ), array( '1', 'yes', 'true', 'on' ), true ) ) {
		$out .= do_shortcode( '[luxport_contact]' );
	}
	return $out;
}
add_shortcode( 'luxport_blog', 'luxport_html_blog' );

/* ---------- Schema ---------- */

/** ItemList of the listed posts. */
function luxport_blog_item_list( $posts ) {
	$items = array();
	foreach ( array_values( $posts ) as $i => $p ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $p ), 'name' => wp_strip_all_tags( get_the_title( $p ) ) );
	}
	return array( '@type' => 'ItemList', 'numberOfItems' => count( $items ), 'itemListElement' => $items );
}

/** Without Yoast: one CollectionPage block. */
function luxport_blog_schema_tag( $posts ) {
	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => wp_strip_all_tags( get_the_title() ),
		'url'         => get_permalink(),
		'description' => wp_strip_all_tags( (string) get_the_excerpt() ),
		'inLanguage'  => 'id' === luxport_lang() ? 'id-ID' : 'en-US',
		'mainEntity'  => luxport_blog_item_list( $posts ),
	);
	return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}

/** The [luxport_blog] attributes on the current page, or null when the page has none. */
function luxport_blog_page_atts() {
	if ( ! is_singular() ) {
		return null;
	}
	$post = get_queried_object();
	if ( ! $post || empty( $post->post_content ) || ! has_shortcode( $post->post_content, 'luxport_blog' ) ) {
		return null;
	}
	preg_match_all( '/' . get_shortcode_regex( array( 'luxport_blog' ) ) . '/s', $post->post_content, $m, PREG_SET_ORDER );
	$raw = $m ? shortcode_parse_atts( $m[0][3] ) : array();
	return shortcode_atts( luxport_blog_defaults(), is_array( $raw ) ? $raw : array(), 'luxport_blog' );
}

/**
 * With Yoast: extend Yoast's own WebPage node (no second page in the graph) —
 * it also becomes a CollectionPage and gets the ItemList as its main entity.
 */
function luxport_blog_yoast_webpage( $data ) {
	$atts = luxport_blog_page_atts();
	if ( ! $atts ) {
		return $data;
	}
	$q     = luxport_blog_query( $atts, luxport_blog_current_page() );
	$types = isset( $data['@type'] ) ? (array) $data['@type'] : array( 'WebPage' );
	if ( ! in_array( 'CollectionPage', $types, true ) ) {
		$types[] = 'CollectionPage';
	}
	$data['@type']      = array_values( array_unique( $types ) );
	$data['mainEntity'] = luxport_blog_item_list( $q->posts );
	if ( empty( $data['inLanguage'] ) ) {
		$data['inLanguage'] = 'id' === luxport_lang() ? 'id-ID' : 'en-US';
	}
	wp_reset_postdata();
	return $data;
}
add_filter( 'wpseo_schema_webpage', 'luxport_blog_yoast_webpage' );

/* ---------- Blog category archive → blog page ---------- */

/** Category slugs whose archive redirects to the blog page. */
function luxport_blog_redirect_categories() {
	return (array) apply_filters( 'luxport_blog_redirect_categories', array( 'tips-website' ) );
}

/** The page that holds [luxport_blog] (slug "blog" by default), in the current language. */
function luxport_blog_page_url() {
	$page = get_page_by_path( (string) apply_filters( 'luxport_blog_page_slug', 'blog' ) );
	if ( ! $page ) {
		return '';
	}
	$id = $page->ID;
	if ( function_exists( 'pll_get_post' ) && luxport_has_polylang() ) {
		$tr = pll_get_post( $id, luxport_lang() );
		$id = $tr ? $tr : $id;
	}
	return get_permalink( $id );
}

function luxport_blog_category_redirect() {
	$cats = luxport_blog_redirect_categories();
	if ( ! $cats || ! is_category( $cats ) ) {
		return;
	}
	$url = luxport_blog_page_url();
	if ( $url ) {
		wp_safe_redirect( $url, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'luxport_blog_category_redirect', 5 );

/* ---------- Old permalinks (/%category%/%postname%/) → new ones ---------- */

/** Request path relative to the site root, without slashes or the Polylang language prefix. */
function luxport_blog_request_path() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path = trim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
	$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $base && 0 === strpos( $path . '/', $base . '/' ) ) {
		$path = trim( substr( $path, strlen( $base ) ), '/' );
	}
	if ( function_exists( 'pll_languages_list' ) ) {
		$langs = (array) pll_languages_list( array( 'fields' => 'slug' ) );
		if ( $langs ) {
			$path = preg_replace( '#^(?:' . implode( '|', array_map( 'preg_quote', $langs ) ) . ')(?:/|$)#', '', $path );
		}
	}
	return rawurldecode( trim( $path, '/' ) );
}

/**
 * 404 on an old URL → 301 to the new one.
 * /tips-website/{slug}/ → the post's permalink (/blog/{slug}/), only if a published post with that slug exists.
 * /category/tips-website/ → the blog page.
 */
function luxport_blog_old_permalink_redirect() {
	if ( ! is_404() ) {
		return;
	}
	$cats = array_filter( array_map( 'sanitize_title', luxport_blog_redirect_categories() ) );
	if ( ! $cats ) {
		return;
	}
	$path = luxport_blog_request_path();
	$alt  = implode( '|', array_map( 'preg_quote', $cats ) );

	// /category/tips-website/ (also /category/tips-website/page/2/).
	if ( preg_match( '#^category/(?:' . $alt . ')(?:/page/\d+)?$#', $path ) ) {
		$url = luxport_blog_page_url();
		if ( $url ) {
			wp_safe_redirect( $url, 301 );
			exit;
		}
		return;
	}

	// /tips-website/{slug}/ (or /tips-website/sub-category/{slug}/).
	if ( ! preg_match( '#^(?:' . $alt . ')(?:/[^/]+)*/([^/]+)$#', $path, $m ) ) {
		return;
	}
	$posts = get_posts(
		array(
			'name'             => sanitize_title( $m[1] ),
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			'lang'             => '', // Polylang: any language.
			'suppress_filters' => false,
			'no_found_rows'    => true,
		)
	);
	if ( $posts ) {
		wp_safe_redirect( get_permalink( $posts[0] ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'luxport_blog_old_permalink_redirect', 1 );

/* ---------- Yoast content analysis for shortcode-only pages ---------- */

/** All Lux Portfolio shortcodes in a post's content, rendered to HTML (scripts and styles removed). */
function luxport_rendered_shortcodes( $post ) {
	$content = (string) $post->post_content;
	$tags    = array();
	global $shortcode_tags;
	foreach ( array_keys( (array) $shortcode_tags ) as $tag ) {
		if ( 0 === strpos( $tag, 'luxport_' ) || 0 === strpos( $tag, 'lux_' ) ) {
			$tags[] = $tag;
		}
	}
	if ( ! $tags || ! preg_match_all( '/' . get_shortcode_regex( $tags ) . '/s', $content, $m ) ) {
		return '';
	}
	$html = '';
	foreach ( $m[0] as $code ) {
		$html .= do_shortcode( $code );
	}
	$html = preg_replace( '#<(script|style|svg)\b[^>]*>.*?</\1>#is', '', $html );
	$html = preg_replace( '#<div class="lux-bg".*?</div></div>#s', '', $html );
	return trim( $html );
}

function luxport_rest_rendered( WP_REST_Request $req ) {
	$post = get_post( (int) $req['id'] );
	if ( ! $post ) {
		return new WP_Error( 'luxport_not_found', 'Not found', array( 'status' => 404 ) );
	}

	// Render in the post's own language, then put everything back (even on error).
	$lang        = function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $post->ID ) : '';
	$pll         = ( $lang && function_exists( 'PLL' ) ) ? PLL() : null;
	$had_curlang = $pll && property_exists( $pll, 'curlang' );
	$old_curlang = $had_curlang ? $pll->curlang : null;
	$old_force   = isset( $GLOBALS['luxport_force_lang'] ) ? $GLOBALS['luxport_force_lang'] : null;
	$switched    = false;

	try {
		if ( $lang ) {
			$GLOBALS['luxport_force_lang'] = $lang;
			if ( $pll && isset( $pll->model ) && method_exists( $pll->model, 'get_language' ) ) {
				$language = $pll->model->get_language( $lang );
				if ( $language ) {
					$pll->curlang = $language;
					$locale       = isset( $language->locale ) ? (string) $language->locale : '';
					if ( $locale && function_exists( 'switch_to_locale' ) ) {
						$switched = switch_to_locale( $locale );
					}
				}
			}
		}
		$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );
		$html = luxport_rendered_shortcodes( $post );
	} finally {
		wp_reset_postdata();
		if ( $switched ) {
			restore_previous_locale();
		}
		if ( $pll && $lang ) {
			if ( $had_curlang ) {
				$pll->curlang = $old_curlang;
			} else {
				unset( $pll->curlang );
			}
		}
		if ( null === $old_force ) {
			unset( $GLOBALS['luxport_force_lang'] );
		} else {
			$GLOBALS['luxport_force_lang'] = $old_force;
		}
	}
	return rest_ensure_response( array( 'html' => $html, 'lang' => $lang ) );
}

function luxport_register_rest_rendered() {
	register_rest_route(
		'luxport/v1',
		'/rendered/(?P<id>\d+)',
		array(
			'methods'             => 'GET',
			'callback'            => 'luxport_rest_rendered',
			'permission_callback' => function ( $req ) {
				return current_user_can( 'edit_post', (int) $req['id'] );
			},
			'args'                => array(
				'id' => array(
					// Closure, not 'is_numeric': WP passes ($value, $request, $param) and PHP 8 rejects extra args to internal functions.
					'validate_callback' => function ( $value ) {
						return is_numeric( $value );
					},
					'sanitize_callback' => 'absint',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'luxport_register_rest_rendered' );

/** Block editor + Yoast: add the rendered shortcodes to the text Yoast analyses. */
function luxport_yoast_analysis_script() {
	if ( ! defined( 'WPSEO_VERSION' ) ) {
		return;
	}
	wp_enqueue_script( 'luxport-yoast', LUXPORT_URL . 'assets/yoast-shortcodes.js', array( 'wp-api-fetch', 'wp-data', 'jquery' ), LUXPORT_VERSION, true );
}
add_action( 'enqueue_block_editor_assets', 'luxport_yoast_analysis_script' );
