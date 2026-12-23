<?php
/** Small building blocks of the Lux markup. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Html {

	/** "Heading <span class=lux-shine>glowing words</span>" */
	public static function heading( $text, $glow ) {
		$out = esc_html( $text );
		if ( '' !== trim( (string) $glow ) ) {
			$out .= ' <span class="lux-shine">' . esc_html( $glow ) . '</span>';
		}
		return $out;
	}

	/** Gradient SVG placeholder used until a real image is uploaded. */
	public static function placeholder( $kind, $label = '', $variant = 0 ) {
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

	public static function image_tag( $attachment_id, $size, $fallback, $alt, $extra = '', $priority = false ) {
		$attachment_id = (int) $attachment_id;
		$load          = $priority ? array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) : array( 'loading' => 'lazy' );
		if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
			return wp_get_attachment_image( $attachment_id, $size, false, array_merge( array( 'alt' => $alt ), $load ) );
		}
		return '<img src="' . esc_attr( $fallback ) . '" alt="' . esc_attr( $alt ) . '"' . $extra . ( $priority ? ' fetchpriority="high"' : ' loading="lazy"' ) . '>';
	}

	public static function split_list( $text, $sep = ',' ) {
		$parts = ',' === $sep ? explode( ',', (string) $text ) : preg_split( '/\r\n|\r|\n/', (string) $text );
		return array_values( array_filter( array_map( 'trim', $parts ), 'strlen' ) );
	}

	public static function query( $type, $limit = -1 ) {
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

	public static function rich_text( $html ) {
		return wp_kses_post( wpautop( $html ) );
	}

	/** Plain text for schema: no tags, collapsed whitespace. */
	public static function plain( $html ) {
		return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $html ) ) );
	}

	/** Does a menu already link to this address (same path and #anchor) or carry this label? */
	public static function items_have_link( $items, $url, $label = '' ) {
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

	/** Icon picked for a menu item with a CSS class like lux-ico-home (Appearance → Menus → CSS Classes). */
	public static function menu_icon( $classes ) {
		foreach ( (array) $classes as $c ) {
			if ( 0 === strpos( (string) $c, 'lux-ico-' ) ) {
				return substr( $c, 8 );
			}
		}
		return 'spark';
	}

	/** "/#lux-contact" → https://example.com/#lux-contact (works from every page). */
	public static function url( $url ) {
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

	/** "Jasa SEO & *Ranking*" → escaped HTML with the starred words glowing. */
	public static function star_heading( $text ) {
		$parts = explode( '*', (string) $text );
		$html  = '';
		foreach ( $parts as $i => $part ) {
			$html .= 1 === $i % 2 ? '<span class="lux-shine">' . esc_html( $part ) . '</span>' : esc_html( $part );
		}
		return $html;
	}

	/** Plain heading text (stars removed), for schema and titles. */
	public static function star_plain( $text ) {
		return trim( str_replace( '*', '', (string) $text ) );
	}

	/** "Title | text" lines → [[title, text], …] */
	public static function pipe_pairs( $text ) {
		$out = array();
		foreach ( self::split_list( $text, "\n" ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
				$out[] = $parts;
			}
		}
		return $out;
	}

	/** "## Heading" + paragraphs → section blocks. */
	public static function body_sections( $text ) {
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

	/** Optional illustration under a hero: [shortcode image="123"] (attachment ID, alt from the media library). */
	public static function hub_image( $id ) {
		$id = absint( $id );
		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			return '';
		}
		$img = wp_get_attachment_image( $id, 'large', false, array( 'class' => 'lux-hub-img-el', 'decoding' => 'async', 'sizes' => '(max-width: 1200px) 100vw, 1200px' ) );
		return $img ? '<div class="lux-wrap"><figure class="lux-hub-img lux-r">' . $img . '</figure></div>' : '';
	}

	/** "A, B and C" */
	public static function join( $items, $and = 'and' ) {
		$items = array_values( array_filter( $items, 'strlen' ) );
		if ( count( $items ) < 2 ) {
			return implode( '', $items );
		}
		$last = array_pop( $items );
		return implode( ', ', $items ) . ' ' . $and . ' ' . $last;
	}

	/** Digits only, with the country code: local Indonesian numbers (08…) become 628… */
	public static function whatsapp_number( $number ) {
		$num = preg_replace( '/\D/', '', (string) $number );
		return 0 === strpos( $num, '0' ) ? '62' . substr( $num, 1 ) : $num;
	}

	public static function whatsapp_url( $number, $message = '' ) {
		$num = self::whatsapp_number( $number );
		return $num ? 'https://wa.me/' . $num . ( $message ? '?text=' . rawurlencode( $message ) : '' ) : '';
	}

	/** Outer wrapper with the animated background. */
	public static function wrap( $inner, $id = '' ) {
		$id_attr = $id ? ' id="' . esc_attr( $id ) . '"' : '';
		return '<section class="lux lux-bleed"' . $id_attr . '>'
			. '<div class="lux-bg" aria-hidden="true"><div class="lux-blob b1"></div><div class="lux-blob b2"></div><div class="lux-blob b3"></div><div class="lux-blob b4"></div><div class="lux-blob b5"></div><div class="lux-grid"></div></div>'
			. '<div class="lux-cursor" aria-hidden="true"></div>'
			. $inner
			. '</section>';
	}

	/** Accordion items. $faqs = list of array( plain question, answer HTML that is already safe ). */
	public static function faq_items( $faqs ) {
		$h = '<div class="lux-faq">';
		foreach ( $faqs as $f ) {
			$h .= '<details class="lux-faq-item lux-r"><summary><h3>' . esc_html( $f[0] ) . '</h3><i aria-hidden="true"></i></summary>';
			$h .= '<div class="lux-faq-a">' . $f[1] . '</div></details>';
		}
		return $h . '</div>';
	}

	/** A JSON-LD script tag that is safe to print inside a page. */
	public static function json_ld( $data ) {
		return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
	}
}
