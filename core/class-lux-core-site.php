<?php
/** Markup of the site header, the services mega menu and the site footer. The plugin decides what goes in. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Site {

	/** Logo image, or the text logo with its dot when there is no image. */
	public static function text_logo( $name, $accent = '' ) {
		return '<span class="lux-logo-dot" aria-hidden="true"></span><span class="lux-logo-text">' . esc_html( $name ) . '<span>' . esc_html( $accent ) . '</span></span>';
	}

	/** Top-level items with children and grandchildren of a WordPress menu (name, slug or ID). */
	public static function menu_tree( $menu ) {
		$menu  = trim( (string) $menu );
		$items = '' !== $menu ? wp_get_nav_menu_items( is_numeric( $menu ) ? (int) $menu : $menu ) : array();
		$tree  = array();
		foreach ( $items ? $items : array() as $it ) {
			$tree[ (int) $it->menu_item_parent ][] = $it;
		}
		$out = array();
		foreach ( isset( $tree[0] ) ? $tree[0] : array() as $it ) {
			$children = array();
			foreach ( isset( $tree[ (int) $it->ID ] ) ? $tree[ (int) $it->ID ] : array() as $c ) {
				$subs = array();
				foreach ( isset( $tree[ (int) $c->ID ] ) ? $tree[ (int) $c->ID ] : array() as $g ) {
					$subs[] = array( 'label' => $g->title, 'url' => $g->url, 'target' => $g->target, 'icon' => Lux_Core_Html::menu_icon( $g->classes ) );
				}
				$children[] = array( 'label' => $c->title, 'url' => $c->url, 'target' => $c->target, 'children' => $subs );
			}
			$out[] = array( 'label' => $it->title, 'url' => $it->url, 'target' => $it->target, 'classes' => (array) $it->classes, 'children' => $children );
		}
		return $out;
	}

	/**
	 * Site header. $a: logo (safe HTML), home (URL), sticky, cta, cta_url, langs (Lux_Core_Lang::links()),
	 * labels (main, language, open), items: label, url, target, children, mega_html (safe HTML).
	 */
	public static function header( $a ) {
		$a = wp_parse_args( $a, array( 'logo' => '', 'home' => home_url( '/' ), 'sticky' => 1, 'cta' => '', 'cta_url' => '', 'langs' => array(), 'items' => array(), 'labels' => array() ) );
		$a['labels'] = wp_parse_args( $a['labels'], array( 'main' => 'Main menu', 'language' => 'Language', 'open' => 'Open menu' ) );
		$id = 'lux-menu-' . wp_rand( 100, 999 );
		$h  = '<header class="lux-header' . ( $a['sticky'] ? ' is-sticky' : '' ) . '" data-lux-header>';
		$h .= '<div class="lux-header-in">';
		$h .= '<a class="lux-logo lux-header-logo" href="' . esc_url( $a['home'] ) . '" rel="home">' . $a['logo'] . '</a>';
		$h .= '<nav class="lux-menu" id="' . esc_attr( $id ) . '" aria-label="' . esc_attr( $a['labels']['main'] ) . '"><ul>';
		foreach ( $a['items'] as $it ) {
			$mega  = isset( $it['mega_html'] ) ? $it['mega_html'] : '';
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
		if ( $a['cta'] ) {
			$h .= '<li class="lux-menu-cta"><a class="lux-btn primary" href="' . esc_url( $a['cta_url'] ) . '">' . esc_html( $a['cta'] ) . '</a></li>';
		}
		$h .= '</ul></nav>';
		$h .= '<div class="lux-header-right">';
		if ( $a['langs'] ) {
			$h .= '<div class="lux-lang" role="navigation" aria-label="' . esc_attr( $a['labels']['language'] ) . '">';
			foreach ( $a['langs'] as $l ) {
				$h .= '<a href="' . esc_url( $l['url'] ) . '" hreflang="' . esc_attr( $l['slug'] ) . '" lang="' . esc_attr( $l['slug'] ) . '" title="' . esc_attr( $l['name'] ) . '"' . ( $l['current'] ? ' class="is-current" aria-current="true"' : '' ) . '>' . esc_html( $l['label'] ) . '</a>';
			}
			$h .= '</div>';
		}
		if ( $a['cta'] ) {
			$h .= '<a class="lux-btn primary lux-header-cta" href="' . esc_url( $a['cta_url'] ) . '">' . esc_html( $a['cta'] ) . '</a>';
		}
		$h .= '<button type="button" class="lux-burger" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr( $a['labels']['open'] ) . '"><span></span><span></span><span></span></button>';
		$h .= '</div>';
		$h .= '</div></header>';
		return $h;
	}

	/**
	 * Mega menu with a card per service. $cards: label, url, target, icon, desc. $groups (sub-items
	 * with their own children) become extra columns of compact links. $labels: services, all.
	 */
	public static function service_mega( $cards, $groups, $all_url, $labels ) {
		if ( ! $cards ) {
			return '';
		}
		$cols = count( $cards ) >= 4 && 0 === count( $cards ) % 2 ? 2 : min( 3, count( $cards ) );
		$m  = '<div class="lux-mega lux-mega--svc lux-mega--svc' . $cols . ( $groups ? ' lux-mega--groups' : '' ) . '"><div class="lux-mega-in">';
		$m .= $groups ? '<div class="lux-mega-col">' : '';
		$m .= '<div class="lux-mega-head"><span>' . esc_html( $labels['services'] ) . '</span><a href="' . esc_url( $all_url ) . '">' . esc_html( $labels['all'] ) . ' ' . Lux_Core_Icons::svg( 'arrow-right' ) . '</a></div>';
		$m .= '<ul class="lux-mega-svc-grid">';
		foreach ( $cards as $c ) {
			$desc = $c['desc'] ? wp_trim_words( $c['desc'], 14, '…' ) : '';
			$tgt  = ! empty( $c['target'] ) ? ' target="' . esc_attr( $c['target'] ) . '" rel="noopener"' : '';
			$m   .= '<li><a class="lux-mega-svc" href="' . esc_url( $c['url'] ) . '"' . $tgt . '>';
			$m   .= '<span class="lux-mega-ico" aria-hidden="true">' . Lux_Core_Icons::service_svg( $c['icon'] ) . '</span>';
			$m   .= '<span class="lux-mega-txt"><strong>' . esc_html( $c['label'] ) . '</strong>' . ( $desc ? '<small>' . esc_html( $desc ) . '</small>' : '' ) . '</span>';
			$m   .= '<span class="lux-mega-go" aria-hidden="true">' . Lux_Core_Icons::svg( 'arrow-right' ) . '</span>';
			$m   .= '</a></li>';
		}
		$m .= '</ul>';
		$m .= $groups ? '</div>' : '';
		foreach ( $groups as $g ) {
			$m .= '<div class="lux-mega-col lux-mega-group"><div class="lux-mega-head"><a class="lux-mega-title" href="' . esc_url( $g['url'] ) . '">' . esc_html( $g['label'] ) . ' ' . Lux_Core_Icons::svg( 'arrow-right' ) . '</a></div><ul class="lux-mega-links">';
			foreach ( $g['children'] as $c ) {
				$tgt = ! empty( $c['target'] ) ? ' target="' . esc_attr( $c['target'] ) . '" rel="noopener"' : '';
				$m  .= '<li><a class="lux-mega-link" href="' . esc_url( $c['url'] ) . '"' . $tgt . '><span class="lux-mega-ico" aria-hidden="true">' . Lux_Core_Icons::svg( $c['icon'] ) . '</span><span>' . esc_html( $c['label'] ) . '</span></a></li>';
			}
			$m .= '</ul></div>';
		}
		$m .= '</div></div>';
		return $m;
	}

	/** One social link: the network name, plus the username when one is set. $link = array( url, username ). */
	public static function social_link( $label, $link, $o = array(), $rel = 'noopener me' ) {
		$user = trim( (string) $link[1] );
		$net  = in_array( $label, array( 'LinkedIn', 'GitHub', 'Instagram', 'Facebook', 'TikTok', 'YouTube' ), true ) ? strtolower( $label ) : 'other';
		$text = '<span class="lux-soc-ico">' . Lux_Core_Icons::channel( $net, $o ) . '</span>' . ( $user
			? '<span class="lux-soc-net">' . esc_html( $label ) . '</span><span class="lux-soc-user">' . esc_html( $user ) . '</span>'
			: '<span class="lux-soc-net">' . esc_html( $label ) . '</span>' );
		$aria = $user ? ' aria-label="' . esc_attr( $label . ': ' . $user ) . '"' : '';
		return '<a class="lux-soc' . ( $user ? ' has-user' : '' ) . '" href="' . esc_url( $link[0] ) . '" target="_blank" rel="' . esc_attr( $rel ) . '"' . $aria . '>' . $text . '</a>';
	}

	/**
	 * Site footer. $a: logo (safe HTML), home, about (text), social (label => array( url, username )),
	 * settings (for uploaded social icons), columns (safe HTML of the middle columns), text, credit
	 * (safe HTML), top (label of "Back to top").
	 */
	public static function footer( $a ) {
		$a  = wp_parse_args( $a, array( 'logo' => '', 'home' => home_url( '/' ), 'about' => '', 'social' => array(), 'settings' => array(), 'columns' => '', 'text' => '', 'credit' => '', 'top' => 'Back to top' ) );
		$f  = '<footer class="lux-sitefoot"><div class="lux-sitefoot-in">';
		$f .= '<div class="lux-sitefoot-brand"><a class="lux-sitefoot-logo" href="' . esc_url( $a['home'] ) . '" rel="home">' . $a['logo'] . '</a>';
		if ( $a['about'] ) {
			$f .= '<p>' . esc_html( $a['about'] ) . '</p>';
		}
		if ( $a['social'] ) {
			$f .= '<div class="lux-sitefoot-social">';
			foreach ( $a['social'] as $label => $link ) {
				$f .= self::social_link( $label, $link, $a['settings'] );
			}
			$f .= '</div>';
		}
		$f .= '</div>' . $a['columns'];
		$f .= '</div><div class="lux-sitefoot-bar"><span>' . esc_html( str_replace( '{year}', gmdate( 'Y' ), $a['text'] ) ) . $a['credit'] . '</span>';
		$f .= '<a href="#top" class="lux-totop" data-lux-totop>' . esc_html( $a['top'] ) . ' ' . Lux_Core_Icons::svg( 'arrow-up' ) . '</a></div>';
		return $f . '</footer>';
	}

	/** One link column of the footer. $items: label, url. */
	public static function footer_links( $title, $items, $nav_label = '' ) {
		$tag = $nav_label ? 'nav' : 'div';
		$f   = '<' . $tag . ' class="lux-sitefoot-col"' . ( $nav_label ? ' aria-label="' . esc_attr( $nav_label ) . '"' : '' ) . '><h3>' . esc_html( $title ) . '</h3><ul>';
		foreach ( $items as $it ) {
			$f .= '<li><a href="' . esc_url( $it['url'] ) . '">' . esc_html( $it['label'] ) . '</a></li>';
		}
		return $f . '</ul></' . $tag . '>';
	}
}
