<?php
/**
 * Appearance: color themes, effects, layout, corners and fonts for the whole Lux design,
 * plus an optional floating switch that lets visitors flip to a second (calmer) look.
 *
 * Everything is driven by classes on <html> (see assets/lux-themes.css):
 * lux-t-{theme} lux-light lux-fx-{effects} lux-l-{layout} lux-c-{corners} lux-f-{font}
 *
 * Only the plugin that owns the site design (Lux Portfolio or Lux Business) should start this.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Appearance {

	const CREDIT = 'Website by Minsa';

	/** @var array */
	private $c;

	/** @var array|null */
	private $saved = null;

	/**
	 * @param array $config option, storage (browser storage key), menu (parent menu slug), page
	 *                      (screen slug), title, prefix (asset handles), settings (Lux_Core_Settings,
	 *                      draws the fields), t (callable: translate), hint (switch bubble text),
	 *                      defaults (overrides), brand (offer a brand color), extra_rows and
	 *                      extra_sanitize (callables for the plugin's own options).
	 */
	public function __construct( $config ) {
		$this->c = wp_parse_args(
			$config,
			array(
				'option'         => '',
				'storage'        => '',
				'menu'           => '',
				'page'           => 'lux-appearance',
				'title'          => '',
				'prefix'         => 'lux',
				'settings'       => null,
				't'              => 'strval',
				'hint'           => '',
				'defaults'       => array(),
				'brand'          => false,
				'extra_rows'     => null,
				'extra_sanitize' => null,
			)
		);
	}

	public function hooks() {
		add_filter( 'language_attributes', array( $this, 'html_attr' ) );
		add_action( 'wp_head', array( $this, 'head' ), 0 );
		add_action( 'wp_footer', array( $this, 'switch_button' ), 5 );
		add_action( 'admin_menu', array( $this, 'menu' ), 11 );
		add_action( 'admin_init', array( $this, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
		if ( $this->c['brand'] ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'brand_css' ), 20 );
		}
	}

	private function t( $text ) {
		return call_user_func( $this->c['t'], $text );
	}

	/** Color themes: slug => array( label, light? ). Colors live in assets/lux-themes.css. */
	public static function themes() {
		return array(
			'glow'     => array( __( 'Purple glow (dark, the original)', 'lux-core' ), false ),
			'ocean'    => array( __( 'Ocean blue (dark)', 'lux-core' ), false ),
			'emerald'  => array( __( 'Emerald green (dark)', 'lux-core' ), false ),
			'sunset'   => array( __( 'Sunset orange (dark)', 'lux-core' ), false ),
			'gold'     => array( __( 'Gold (dark)', 'lux-core' ), false ),
			'graphite' => array( __( 'Graphite mono (dark)', 'lux-core' ), false ),
			'clean'    => array( __( 'Clean navy (light)', 'lux-core' ), true ),
			'paper'    => array( __( 'Warm paper (light)', 'lux-core' ), true ),
			'lilac'    => array( __( 'Lilac (light)', 'lux-core' ), true ),
		);
	}

	/** The choices of each design option, used for the main look and for the switch's second look. */
	public static function choices() {
		$themes = array();
		foreach ( self::themes() as $slug => $t ) {
			$themes[ $slug ] = $t[0];
		}
		return array(
			'theme'   => array( __( 'Color theme', 'lux-core' ), $themes ),
			'effects' => array(
				__( 'Effects', 'lux-core' ),
				array(
					'full'   => __( 'Full: moving glow, sparkles, animations', 'lux-core' ),
					'subtle' => __( 'Subtle: soft static glow, no moving parts', 'lux-core' ),
					'none'   => __( 'None: calm and flat, no glow or animation', 'lux-core' ),
				),
			),
			'layout'  => array(
				__( 'Layout', 'lux-core' ),
				array(
					'classic'   => __( 'Classic: centered sections, cards, round photo', 'lux-core' ),
					'editorial' => __( 'Editorial: titles on the left, ruled lists, framed photo', 'lux-core' ),
				),
			),
			'corners' => array(
				__( 'Corners', 'lux-core' ),
				array(
					'round'  => __( 'Round (pill buttons)', 'lux-core' ),
					'soft'   => __( 'Soft (10px)', 'lux-core' ),
					'square' => __( 'Square (4px)', 'lux-core' ),
				),
			),
			'font'    => array(
				__( 'Heading font', 'lux-core' ),
				array(
					'grotesk' => __( 'Space Grotesk (the original)', 'lux-core' ),
					'inter'   => __( 'Inter (plain and neutral)', 'lux-core' ),
					'serif'   => __( 'Serif (classic, no extra download)', 'lux-core' ),
				),
			),
		);
	}

	public function defaults() {
		return array_merge(
			array(
				'theme'       => 'glow',
				'effects'     => 'full',
				'layout'      => 'classic',
				'corners'     => 'round',
				'font'        => 'grotesk',
				'brand'       => '',
				'logo_light'  => 0,
				'switch'      => 0,
				'switch_hint' => 1,
				'credit'      => 0,
				'credit_text' => self::CREDIT,
				'alt_theme'   => 'clean',
				'alt_effects' => 'none',
				'alt_layout'  => 'editorial',
				'alt_corners' => 'square',
				'alt_font'    => 'inter',
			),
			$this->c['defaults']
		);
	}

	public function get() {
		if ( null === $this->saved ) {
			$saved       = get_option( $this->c['option'], array() );
			$this->saved = array_merge( $this->defaults(), is_array( $saved ) ? $saved : array() );
		}
		return $this->saved;
	}

	/** Classes for <html>. $which = '' for the main look, 'alt_' for the switch's second look. */
	public function classes( $which = '' ) {
		$a      = $this->get();
		$themes = self::themes();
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
	public function html_attr( $output ) {
		if ( is_admin() || false !== strpos( $output, 'class=' ) ) {
			return $output;
		}
		return $output . ' class="' . esc_attr( $this->classes() ) . '"';
	}

	/** Before anything is drawn: apply the main look, or the visitor's chosen second look. */
	public function head() {
		$a    = $this->get();
		$main = $this->classes();
		$alt  = $this->classes( 'alt_' );
		$sw   = ! empty( $a['switch'] ) && ! isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<script>(function(){var d=document.documentElement,M=' . wp_json_encode( $main ) . ',A=' . wp_json_encode( $alt ) . ',S=' . ( $sw ? 1 : 0 ) . ',k=' . wp_json_encode( $this->c['storage'] ) . ',v=null;'
			. 'function set(c){(M+" "+A).split(" ").forEach(function(x){x&&d.classList.remove(x)});c.split(" ").forEach(function(x){x&&d.classList.add(x)})}'
			. 'if(S){try{var q=new URLSearchParams(location.search).get("design");if(q==="alt"||q==="main"){localStorage.setItem(k,q)}v=localStorage.getItem(k)}catch(e){}}'
			. 'set(v==="alt"?A:M);window.luxDesign={main:M,alt:A,set:set,key:k};})();</script>' . "\n";
	}

	/** The floating switch (bottom-left) and its one-time speech bubble. */
	public function switch_button() {
		$a = $this->get();
		if ( empty( $a['switch'] ) || is_admin() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$t = array(
			'off'  => $this->t( 'Clean version' ),
			'on'   => $this->t( 'Full version' ),
			'tOff' => $this->t( 'Switch to a clean, simple design' ),
			'tOn'  => $this->t( 'Switch back to the full design' ),
			'hint' => ! empty( $a['switch_hint'] ) ? $this->t( $this->c['hint'] ) : '',
			'yes'  => $this->t( 'Show clean version' ),
			'no'   => $this->t( 'Keep this' ),
			'x'    => $this->t( 'Close' ),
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
	function closeHint(){if(!hint)return;store(<?php echo wp_json_encode( $this->c['storage'] . '_hint' ); ?>,'1');var h=hint;hint=null;h.classList.remove('is-in');setTimeout(function(){h.remove()},250)}
	b.addEventListener('click',function(){setAlt(!isAlt());closeHint()});
	sync();document.body.appendChild(b);
	if(T.hint&&!isAlt()&&!get(<?php echo wp_json_encode( $this->c['storage'] . '_hint' ); ?>)&&!get(D.key)){setTimeout(function(){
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

	/** Header logo: add the light-background version next to the normal one (CSS shows the right one). */
	public function logo( $logo_html, $attr ) {
		$a = $this->get();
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

	/**
	 * Designer credit for the footer bar: an opt-in brand link to minsa.id.
	 * Hidden on minsa.id itself so the site never links to its own home from every page.
	 */
	public function credit() {
		$a = $this->get();
		if ( empty( $a['credit'] ) ) {
			return '';
		}
		$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		if ( 'minsa.id' === $host || '.minsa.id' === substr( $host, -9 ) ) {
			return '';
		}
		$text = trim( (string) $a['credit_text'] );
		$text = '' !== $text ? $text : self::CREDIT;
		return '<span class="lux-credit"><a href="' . esc_url( 'https://minsa.id/' ) . '">' . esc_html( $text ) . '</a></span>';
	}

	public function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$a       = $this->get();
		$choices = self::choices();
		$option  = $this->c['option'];
		$field   = $this->c['settings'];
		$select  = function ( $key ) use ( $a, $choices, $option ) {
			$base = preg_replace( '/^alt_/', '', $key );
			echo '<tr><th scope="row"><label for="lux_ap_' . esc_attr( $key ) . '">' . esc_html( $choices[ $base ][0] ) . '</label></th><td><select id="lux_ap_' . esc_attr( $key ) . '" name="' . esc_attr( $option . '[' . $key . ']' ) . '">';
			foreach ( $choices[ $base ][1] as $v => $label ) {
				echo '<option value="' . esc_attr( $v ) . '" ' . selected( $a[ $key ], $v, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select></td></tr>';
		};
		?>
		<div class="wrap lux-admin">
			<h1><?php echo esc_html( $this->c['title'] ); ?></h1>
			<p><?php esc_html_e( 'Pick the colors and style of every Lux section, the header and the footer. Clear your cache plugin after saving.', 'lux-core' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( $this->c['option'] . '_group' ); ?>
				<div class="lux-admin-card">
					<h2><?php esc_html_e( 'Site design', 'lux-core' ); ?></h2>
					<table class="form-table" role="presentation">
						<?php
						foreach ( array_keys( $choices ) as $key ) {
							$select( $key );
						}
						if ( $this->c['brand'] ) {
							$field->field( 'brand', array( __( 'Your brand color, e.g. #0f766e (empty = the theme\'s own color). Shades are adjusted by themselves so texts stay readable.', 'lux-core' ), 'color' ), $a['brand'], $option );
						}
						if ( $this->c['extra_rows'] ) {
							call_user_func( $this->c['extra_rows'], $a, $option );
						}
						$field->field( 'logo_light', array( __( 'Header logo for light themes (dark text on transparent background; empty = use the normal logo)', 'lux-core' ), 'image' ), $a['logo_light'], $option );
						$field->field( 'credit', array( __( 'Show a small designer credit linking to minsa.id in the footer bar (off by default; never shown on minsa.id itself)', 'lux-core' ), 'checkbox' ), $a['credit'], $option );
						$field->field( 'credit_text', array( __( 'Credit text (keep it a brand name, e.g. "Website by Minsa", not keywords)', 'lux-core' ), 'text' ), $a['credit_text'], $option );
						?>
					</table>
				</div>
				<div class="lux-admin-card">
					<h2><?php esc_html_e( 'Visitor design switch', 'lux-core' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Shows a small floating button (bottom-left) that lets visitors switch to a second look, for example a calm light version of a glowing site. Their choice is remembered. Link with ?design=alt or ?design=main to open a look directly.', 'lux-core' ); ?></p>
					<table class="form-table" role="presentation">
						<?php
						$field->field( 'switch', array( __( 'Show the switch button', 'lux-core' ), 'checkbox' ), $a['switch'], $option );
						$field->field( 'switch_hint', array( __( 'On a visitor\'s first visit, show a short speech bubble above the button inviting them to try the clean version', 'lux-core' ), 'checkbox' ), $a['switch_hint'], $option );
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

	/* ---------- brand color ---------- */

	private static function rgb( $hex ) {
		$hex = ltrim( $hex, '#' );
		return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
	}

	/** WCAG relative luminance. */
	private static function luminance( $rgb ) {
		$c = array();
		foreach ( $rgb as $v ) {
			$v  /= 255;
			$c[] = $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
		}
		return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
	}

	private static function contrast( $a, $b ) {
		$a = self::luminance( $a );
		$b = self::luminance( $b );
		return ( max( $a, $b ) + 0.05 ) / ( min( $a, $b ) + 0.05 );
	}

	/** Moves a color toward black or white in small steps until it reads well (4.5:1) on $on. */
	private static function readable( $rgb, $on ) {
		$target = self::luminance( $on ) > 0.4 ? 0 : 255;
		for ( $i = 0; $i < 40 && self::contrast( $rgb, $on ) < 4.5; $i++ ) {
			foreach ( $rgb as $k => $v ) {
				$rgb[ $k ] = (int) round( $v + ( $target - $v ) * 0.06 );
			}
		}
		return $rgb;
	}

	/** CSS that recolors the main look with the brand color. */
	public function brand_css() {
		$a   = $this->get();
		$hex = sanitize_hex_color( $a['brand'] );
		if ( ! $hex || 7 !== strlen( $hex ) ) {
			return;
		}
		$themes = self::themes();
		$theme  = isset( $themes[ $a['theme'] ] ) ? $a['theme'] : 'glow';
		$rgb    = self::rgb( $hex );
		// Buttons carry white text; labels and links sit on the page background.
		$btn    = self::readable( $rgb, array( 255, 255, 255 ) );
		$text   = $themes[ $theme ][1] ? self::readable( $rgb, array( 247, 247, 245 ) ) : self::readable( $rgb, array( 19, 16, 28 ) );
		$css    = 'html.lux-t-' . $theme . ' :is(.lux,.lux-header){';
		foreach ( array( 1 => $text, 2 => $text, 3 => $btn ) as $n => $c ) {
			$css .= '--p' . $n . ':rgb(' . implode( ',', $c ) . ');--g' . $n . ':' . implode( ',', $c ) . ';';
		}
		$css .= '}';
		// Gradients on buttons mix p3 and p2: use the button shade for both, so white text stays readable.
		$css .= 'html.lux-t-' . $theme . ' :is(.lux,.lux-header,.lux-sitefoot) .lux-btn.primary{--p2:rgb(' . implode( ',', $btn ) . ');--p3:rgb(' . implode( ',', $btn ) . ')}';
		wp_add_inline_style( $this->c['prefix'] . '-themes', $css );
	}

	/* ---------- admin ---------- */

	public function menu() {
		add_submenu_page( $this->c['menu'], __( 'Appearance', 'lux-core' ), __( 'Appearance', 'lux-core' ), 'manage_options', $this->c['page'], array( $this, 'page' ) );
	}

	public function register() {
		register_setting(
			$this->c['option'] . '_group',
			$this->c['option'],
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
			)
		);
	}

	public function admin_assets( $hook ) {
		if ( false !== strpos( $hook, $this->c['page'] ) ) {
			Lux_Core_Assets::enqueue_admin( $this->c['prefix'] );
		}
	}

	public function sanitize( $in ) {
		$in      = is_array( $in ) ? $in : array();
		$out     = $this->defaults();
		$choices = self::choices();
		foreach ( array( '', 'alt_' ) as $p ) {
			foreach ( $choices as $key => $c ) {
				if ( isset( $in[ $p . $key ] ) && isset( $c[1][ $in[ $p . $key ] ] ) ) {
					$out[ $p . $key ] = $in[ $p . $key ];
				}
			}
		}
		$out['brand']       = isset( $in['brand'] ) ? (string) sanitize_hex_color( $in['brand'] ) : '';
		$out['logo_light']  = isset( $in['logo_light'] ) ? absint( $in['logo_light'] ) : 0;
		$out['switch']      = empty( $in['switch'] ) ? 0 : 1;
		$out['switch_hint'] = empty( $in['switch_hint'] ) ? 0 : 1;
		$out['credit']      = empty( $in['credit'] ) ? 0 : 1;
		$out['credit_text'] = isset( $in['credit_text'] ) ? sanitize_text_field( $in['credit_text'] ) : '';
		if ( '' === trim( $out['credit_text'] ) ) {
			$out['credit_text'] = self::CREDIT;
		}
		return $this->c['extra_sanitize'] ? call_user_func( $this->c['extra_sanitize'], $out, $in ) : $out;
	}
}
