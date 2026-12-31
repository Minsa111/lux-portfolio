<?php
/**
 * Appearance: color themes, effects, layout, corners and fonts for the whole Lux design,
 * plus an optional floating switch that lets visitors flip to a second (calmer) look.
 *
 * Everything is driven by classes on <html> (see assets/lux-themes.css):
 * lux-t-{theme} lux-light lux-fx-{effects} lux-l-{layout} lux-c-{corners} lux-f-{font}
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Color themes: slug => array( label, light? ). Colors live in assets/lux-themes.css. */
function luxport_appearance_themes() {
	return array(
		'glow'     => array( __( 'Purple glow (dark, the original)', 'lux-portfolio' ), false ),
		'ocean'    => array( __( 'Ocean blue (dark)', 'lux-portfolio' ), false ),
		'emerald'  => array( __( 'Emerald green (dark)', 'lux-portfolio' ), false ),
		'sunset'   => array( __( 'Sunset orange (dark)', 'lux-portfolio' ), false ),
		'gold'     => array( __( 'Gold (dark)', 'lux-portfolio' ), false ),
		'graphite' => array( __( 'Graphite mono (dark)', 'lux-portfolio' ), false ),
		'clean'    => array( __( 'Clean navy (light)', 'lux-portfolio' ), true ),
		'paper'    => array( __( 'Warm paper (light)', 'lux-portfolio' ), true ),
		'lilac'    => array( __( 'Lilac (light)', 'lux-portfolio' ), true ),
	);
}

/** The choices of each design option, used for the main look and for the switch's second look. */
function luxport_appearance_choices() {
	$themes = array();
	foreach ( luxport_appearance_themes() as $slug => $t ) {
		$themes[ $slug ] = $t[0];
	}
	return array(
		'theme'   => array( __( 'Color theme', 'lux-portfolio' ), $themes ),
		'effects' => array(
			__( 'Effects', 'lux-portfolio' ),
			array(
				'full'   => __( 'Full: moving glow, sparkles, animations', 'lux-portfolio' ),
				'subtle' => __( 'Subtle: soft static glow, no moving parts', 'lux-portfolio' ),
				'none'   => __( 'None: calm and flat, no glow or animation', 'lux-portfolio' ),
			),
		),
		'layout'  => array(
			__( 'Layout', 'lux-portfolio' ),
			array(
				'classic'   => __( 'Classic: centered sections, cards, round photo', 'lux-portfolio' ),
				'editorial' => __( 'Editorial: titles on the left, ruled lists, framed photo', 'lux-portfolio' ),
			),
		),
		'corners' => array(
			__( 'Corners', 'lux-portfolio' ),
			array(
				'round'  => __( 'Round (pill buttons)', 'lux-portfolio' ),
				'soft'   => __( 'Soft (10px)', 'lux-portfolio' ),
				'square' => __( 'Square (4px)', 'lux-portfolio' ),
			),
		),
		'font'    => array(
			__( 'Heading font', 'lux-portfolio' ),
			array(
				'grotesk' => __( 'Space Grotesk (the original)', 'lux-portfolio' ),
				'inter'   => __( 'Inter (plain and neutral)', 'lux-portfolio' ),
				'serif'   => __( 'Serif (classic, no extra download)', 'lux-portfolio' ),
			),
		),
	);
}

/** Homepage hero styles. Not part of the visitor switch: the hero markup differs per style. */
function luxport_appearance_hero_styles() {
	return array(
		'split'    => __( 'Split: text on the left, photo on the right', 'lux-portfolio' ),
		'centered' => __( 'Centered: big photo in the middle, your name big along the bottom', 'lux-portfolio' ),
	);
}

/** About section skills styles. */
function luxport_appearance_skills_styles() {
	return array(
		'pills'   => __( 'Pills: a wrapped list of name tags', 'lux-portfolio' ),
		'marquee' => __( 'Logo marquee: 1-3 rows of logos scrolling in alternating directions', 'lux-portfolio' ),
	);
}

/** The chosen About skills style: pills or marquee. */
function luxport_appearance_skills() {
	$a = luxport_appearance();
	return ( isset( $a['skills'] ) && isset( luxport_appearance_skills_styles()[ $a['skills'] ] ) ) ? $a['skills'] : 'pills';
}

/**
 * Designer credit for the footer bar: an opt-in brand link to minsa.id.
 * Hidden on minsa.id itself so the site never links to its own home from every page.
 */
function luxport_credit_html() {
	$a = luxport_appearance();
	if ( empty( $a['credit'] ) ) {
		return '';
	}
	$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( 'minsa.id' === $host || '.minsa.id' === substr( $host, -9 ) ) {
		return '';
	}
	$text = trim( (string) $a['credit_text'] );
	$text = '' !== $text ? $text : 'Website by Minsa';
	return '<span class="lux-credit"><a href="' . esc_url( 'https://minsa.id/' ) . '">' . esc_html( $text ) . '</a></span>';
}

/** The chosen hero style: split or centered. */
function luxport_appearance_hero() {
	$a = luxport_appearance();
	return isset( luxport_appearance_hero_styles()[ $a['hero'] ] ) ? $a['hero'] : 'split';
}

function luxport_appearance_defaults() {
	return array(
		'theme'       => 'glow',
		'effects'     => 'full',
		'layout'      => 'classic',
		'corners'     => 'round',
		'font'        => 'grotesk',
		'hero'        => 'split',
		'hero_photo'  => 0,
		'hero_name'   => 'full',
		'hero_stack'  => '',
		'skills'      => 'pills',
		'logo_light'  => 0,
		'switch'      => 0,
		'switch_hint' => 1,
		'credit'      => 0,
		'credit_text' => 'Website by Minsa',
		'alt_theme'   => 'clean',
		'alt_effects' => 'none',
		'alt_layout'  => 'editorial',
		'alt_corners' => 'square',
		'alt_font'    => 'inter',
	);
}

function luxport_appearance() {
	static $a = null;
	if ( null === $a ) {
		$saved = get_option( 'luxport_appearance', array() );
		$a     = array_merge( luxport_appearance_defaults(), is_array( $saved ) ? $saved : array() );
	}
	return $a;
}

/** Classes for <html>. $which = '' for the main look, 'alt_' for the switch's second look. */
function luxport_appearance_classes( $which = '' ) {
	$a      = luxport_appearance();
	$themes = luxport_appearance_themes();
	$theme  = isset( $themes[ $a[ $which . 'theme' ] ] ) ? $a[ $which . 'theme' ] : 'glow';
	$c      = array(
		'lux-t-' . $theme,
		'lux-fx-' . $a[ $which . 'effects' ],
		'lux-l-' . $a[ $which . 'layout' ],
		'lux-c-' . $a[ $which . 'corners' ],
		'lux-f-' . $a[ $which . 'font' ],
	);
	if ( $themes[ $theme ][1] ) {
		$c[] = 'lux-light';
	}
	return implode( ' ', array_map( 'sanitize_html_class', $c ) );
}

/** Main look on <html> from the server, so it is there even without JavaScript. */
function luxport_appearance_html_attr( $output ) {
	if ( is_admin() || false !== strpos( $output, 'class=' ) ) {
		return $output;
	}
	return $output . ' class="' . esc_attr( luxport_appearance_classes() ) . '"';
}
add_filter( 'language_attributes', 'luxport_appearance_html_attr' );

/** Before anything is drawn: apply the main look, or the visitor's chosen second look. */
function luxport_appearance_head() {
	$a    = luxport_appearance();
	$main = luxport_appearance_classes();
	$alt  = luxport_appearance_classes( 'alt_' );
	$sw   = ! empty( $a['switch'] ) && ! isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	echo '<script>(function(){var d=document.documentElement,M=' . wp_json_encode( $main ) . ',A=' . wp_json_encode( $alt ) . ',S=' . ( $sw ? 1 : 0 ) . ',k="luxport_design",v=null;'
		. 'function set(c){(M+" "+A).split(" ").forEach(function(x){x&&d.classList.remove(x)});c.split(" ").forEach(function(x){x&&d.classList.add(x)})}'
		. 'if(S){try{var q=new URLSearchParams(location.search).get("design");if(q==="alt"||q==="main"){localStorage.setItem(k,q)}v=localStorage.getItem(k)}catch(e){}}'
		. 'set(v==="alt"?A:M);window.luxDesign={main:M,alt:A,set:set,key:k};})();</script>' . "\n";
}
add_action( 'wp_head', 'luxport_appearance_head', 0 );

/** The floating switch (bottom-left) and its one-time speech bubble. */
function luxport_appearance_switch() {
	$a = luxport_appearance();
	if ( empty( $a['switch'] ) || is_admin() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$t = array(
		'off'  => luxport_t( 'Clean version' ),
		'on'   => luxport_t( 'Full version' ),
		'tOff' => luxport_t( 'Switch to a clean, simple design' ),
		'tOn'  => luxport_t( 'Switch back to the full design' ),
		'hint' => ! empty( $a['switch_hint'] ) ? luxport_t( 'I like bold designs, but if this one feels a bit too “AI” to you, there’s a clean, no-effects version.' ) : '',
		'yes'  => luxport_t( 'Show clean version' ),
		'no'   => luxport_t( 'Keep this' ),
		'x'    => luxport_t( 'Close' ),
	);
	?>
<script>(function(){
var T=<?php echo wp_json_encode( $t ); ?>,D=window.luxDesign;if(!D)return;var H=document.documentElement;
function isAlt(){return D.alt.split(' ').every(function(c){return !c||H.classList.contains(c)})&&D.alt!==D.main}
function store(k,v){try{localStorage.setItem(k,v)}catch(e){}}
function get(k){try{return localStorage.getItem(k)}catch(e){return null}}
var b=document.createElement('button');b.type='button';b.className='lux-ds-btn';
b.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor"/></svg><span></span>';
function sync(){var on=isAlt();b.lastChild.textContent=on?T.on:T.off;b.setAttribute('aria-pressed',on?'true':'false');b.title=on?T.tOn:T.tOff}
function setAlt(on){D.set(on?D.alt:D.main);store(D.key,on?'alt':'main');sync()}
var hint=null;
function closeHint(){if(!hint)return;store('luxport_design_hint','1');var h=hint;hint=null;h.classList.remove('is-in');setTimeout(function(){h.remove()},250)}
b.addEventListener('click',function(){setAlt(!isAlt());closeHint()});
sync();document.body.appendChild(b);
if(T.hint&&!isAlt()&&!get('luxport_design_hint')&&!get(D.key)){setTimeout(function(){
  if(isAlt())return;
  hint=document.createElement('div');hint.className='lux-ds-hint';hint.setAttribute('role','dialog');hint.setAttribute('aria-label',T.off);
  var p=document.createElement('p');p.textContent=T.hint;hint.appendChild(p);
  var row=document.createElement('div');row.className='lux-ds-hint-row';
  [['lux-ds-yes',T.yes,function(){setAlt(true);closeHint()}],['lux-ds-no',T.no,function(){store(D.key,'main');closeHint()}]].forEach(function(x){var e=document.createElement('button');e.type='button';e.className=x[0];e.textContent=x[1];e.onclick=x[2];row.appendChild(e)});
  hint.appendChild(row);
  var c=document.createElement('button');c.type='button';c.className='lux-ds-x';c.setAttribute('aria-label',T.x);c.textContent='×';c.onclick=closeHint;hint.appendChild(c);
  document.body.appendChild(hint);requestAnimationFrame(function(){requestAnimationFrame(function(){hint&&hint.classList.add('is-in')})});
},2500)}
})();</script>
	<?php
}
add_action( 'wp_footer', 'luxport_appearance_switch', 5 );

/** Header logo: add the light-background version next to the normal one (CSS shows the right one). */
function luxport_appearance_logo( $logo_html, $attr ) {
	$a = luxport_appearance();
	if ( empty( $a['logo_light'] ) || '' === $logo_html ) {
		return $logo_html;
	}
	$light = wp_get_attachment_image( (int) $a['logo_light'], 'medium', false, array_merge( $attr, array( 'class' => $attr['class'] . ' lux-logo-light' ) ) );
	if ( ! $light ) {
		return $logo_html;
	}
	$dark = preg_replace( '/class="/', 'class="lux-logo-dark ', $logo_html, 1 );
	return $dark . $light;
}

/* ---------- admin page: Lux Portfolio → Appearance ---------- */

function luxport_appearance_menu() {
	add_submenu_page( 'lux-portfolio', __( 'Appearance', 'lux-portfolio' ), __( 'Appearance', 'lux-portfolio' ), 'manage_options', 'lux-appearance', 'luxport_appearance_page' );
}
add_action( 'admin_menu', 'luxport_appearance_menu', 11 );

function luxport_appearance_register() {
	register_setting(
		'luxport_appearance_group',
		'luxport_appearance',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'luxport_appearance_sanitize',
		)
	);
}
add_action( 'admin_init', 'luxport_appearance_register' );

function luxport_appearance_sanitize( $in ) {
	$in      = is_array( $in ) ? $in : array();
	$out     = luxport_appearance_defaults();
	$choices = luxport_appearance_choices();
	foreach ( array( '', 'alt_' ) as $p ) {
		foreach ( $choices as $key => $c ) {
			if ( isset( $in[ $p . $key ] ) && isset( $c[1][ $in[ $p . $key ] ] ) ) {
				$out[ $p . $key ] = $in[ $p . $key ];
			}
		}
	}
	$out['hero']        = ( isset( $in['hero'] ) && isset( luxport_appearance_hero_styles()[ $in['hero'] ] ) ) ? $in['hero'] : 'split';
	$out['hero_photo']  = isset( $in['hero_photo'] ) ? absint( $in['hero_photo'] ) : 0;
	$out['hero_name']   = ( isset( $in['hero_name'] ) && 'nick' === $in['hero_name'] ) ? 'nick' : 'full';
	$out['hero_stack']  = isset( $in['hero_stack'] ) ? sanitize_textarea_field( $in['hero_stack'] ) : '';
	$out['skills']      = ( isset( $in['skills'] ) && isset( luxport_appearance_skills_styles()[ $in['skills'] ] ) ) ? $in['skills'] : 'pills';
	$out['logo_light']  = isset( $in['logo_light'] ) ? absint( $in['logo_light'] ) : 0;
	$out['switch']      = empty( $in['switch'] ) ? 0 : 1;
	$out['switch_hint'] = empty( $in['switch_hint'] ) ? 0 : 1;
	$out['credit']      = empty( $in['credit'] ) ? 0 : 1;
	$out['credit_text'] = isset( $in['credit_text'] ) ? sanitize_text_field( $in['credit_text'] ) : '';
	if ( '' === trim( $out['credit_text'] ) ) {
		$out['credit_text'] = 'Website by Minsa';
	}
	return $out;
}

function luxport_appearance_admin_assets( $hook ) {
	if ( false === strpos( $hook, 'lux-appearance' ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'luxport-admin', LUXPORT_URL . 'assets/admin.css', array(), LUXPORT_VERSION );
	wp_enqueue_script( 'luxport-admin', LUXPORT_URL . 'assets/admin.js', array( 'jquery' ), LUXPORT_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'luxport_appearance_admin_assets' );

function luxport_appearance_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$a       = luxport_appearance();
	$choices = luxport_appearance_choices();
	$select  = function ( $key ) use ( $a, $choices ) {
		$base = preg_replace( '/^alt_/', '', $key );
		echo '<tr><th scope="row"><label for="lux_ap_' . esc_attr( $key ) . '">' . esc_html( $choices[ $base ][0] ) . '</label></th><td><select id="lux_ap_' . esc_attr( $key ) . '" name="luxport_appearance[' . esc_attr( $key ) . ']">';
		foreach ( $choices[ $base ][1] as $v => $label ) {
			echo '<option value="' . esc_attr( $v ) . '" ' . selected( $a[ $key ], $v, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></td></tr>';
	};
	?>
	<div class="wrap lux-admin">
		<h1><?php esc_html_e( 'Lux Portfolio — Appearance', 'lux-portfolio' ); ?></h1>
		<p><?php esc_html_e( 'Pick the colors and style of every Lux section, the header and the footer. Clear your cache plugin after saving.', 'lux-portfolio' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'luxport_appearance_group' ); ?>
			<div class="lux-admin-card">
				<h2><?php esc_html_e( 'Site design', 'lux-portfolio' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					foreach ( array_keys( $choices ) as $key ) {
						$select( $key );
					}
					echo '<tr><th scope="row"><label for="lux_ap_hero">' . esc_html__( 'Homepage hero', 'lux-portfolio' ) . '</label></th><td><select id="lux_ap_hero" name="luxport_appearance[hero]">';
					foreach ( luxport_appearance_hero_styles() as $v => $label ) {
						echo '<option value="' . esc_attr( $v ) . '" ' . selected( $a['hero'], $v, false ) . '>' . esc_html( $label ) . '</option>';
					}
					echo '</select><p class="description">' . esc_html__( 'Centered: a big photo in the middle, the Job title split left and right of it and your Full name in huge capitals along the bottom. Used by both looks of the visitor switch.', 'lux-portfolio' ) . '</p></td></tr>';
					echo '<tr><th scope="row"><label for="lux_ap_hero_name">' . esc_html__( 'Centered hero name', 'lux-portfolio' ) . '</label></th><td><select id="lux_ap_hero_name" name="luxport_appearance[hero_name]">';
					foreach ( array( 'full' => __( 'Full name', 'lux-portfolio' ), 'nick' => __( 'Short name large, full name below', 'lux-portfolio' ) ) as $v => $label ) {
						echo '<option value="' . esc_attr( $v ) . '" ' . selected( $a['hero_name'], $v, false ) . '>' . esc_html( $label ) . '</option>';
					}
					echo '</select><p class="description">' . esc_html__( 'The short name is the first "Also known as" name in Profile & Settings.', 'lux-portfolio' ) . '</p></td></tr>';
					luxport_render_field( 'hero_photo', array( __( 'Centered hero photo (a cut-out portrait with a transparent background works best; empty = use the profile photo)', 'lux-portfolio' ), 'image' ), $a['hero_photo'], 'luxport_appearance' );
					luxport_render_field( 'hero_stack', array( __( 'Centered hero tech stack: shown as a slowly scrolling strip under your name (comma separated; empty = no strip)', 'lux-portfolio' ), 'textarea' ), $a['hero_stack'], 'luxport_appearance' );
					echo '<tr><th scope="row"><label for="lux_ap_skills">' . esc_html__( 'About skills', 'lux-portfolio' ) . '</label></th><td><select id="lux_ap_skills" name="luxport_appearance[skills]">';
					foreach ( luxport_appearance_skills_styles() as $v => $label ) {
						echo '<option value="' . esc_attr( $v ) . '" ' . selected( $a['skills'], $v, false ) . '>' . esc_html( $label ) . '</option>';
					}
					echo '</select><p class="description">' . esc_html__( 'Logo marquee: put each row on its own line in Settings → Skills (comma separated within a line), or use one line and it is split into even rows. Known tools show their logo; others show as a text chip.', 'lux-portfolio' ) . '</p></td></tr>';
					luxport_render_field( 'logo_light', array( __( 'Header logo for light themes (dark text on transparent background; empty = use the normal logo)', 'lux-portfolio' ), 'image' ), $a['logo_light'], 'luxport_appearance' );
					luxport_render_field( 'credit', array( __( 'Show a small designer credit linking to minsa.id in the footer bar (off by default; never shown on minsa.id itself)', 'lux-portfolio' ), 'checkbox' ), $a['credit'], 'luxport_appearance' );
					luxport_render_field( 'credit_text', array( __( 'Credit text (keep it a brand name, e.g. "Website by Minsa", not keywords)', 'lux-portfolio' ), 'text' ), $a['credit_text'], 'luxport_appearance' );
					?>
				</table>
			</div>
			<div class="lux-admin-card">
				<h2><?php esc_html_e( 'Visitor design switch', 'lux-portfolio' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Shows a small floating button (bottom-left) that lets visitors switch to a second look, for example a calm light version of a glowing site. Their choice is remembered. Link with ?design=alt or ?design=main to open a look directly.', 'lux-portfolio' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					luxport_render_field( 'switch', array( __( 'Show the switch button', 'lux-portfolio' ), 'checkbox' ), $a['switch'], 'luxport_appearance' );
					luxport_render_field( 'switch_hint', array( __( 'On a visitor\'s first visit, show a short speech bubble above the button inviting them to try the clean version', 'lux-portfolio' ), 'checkbox' ), $a['switch_hint'], 'luxport_appearance' );
					foreach ( array_keys( $choices ) as $key ) {
						$select( 'alt_' . $key );
					}
					?>
				</table>
			</div>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
