<?php
/**
 * Settings engine. A plugin describes its fields once, as
 * section => array( title, fields => array( key => array( label, type, default, choices ) ) ),
 * and gets defaults, one set of texts per language, sanitising and the form fields from it.
 *
 * The main language is stored in {option}; other languages in {option}_{slug}, which hold only
 * their texts. Photos, links, numbers and switches are shared.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Settings {

	/** @var array */
	private $c;

	/** @var array language => settings */
	private $cache = array();

	/**
	 * @param array $config option, prefix (HTML ids), schema (callable), texts (callable: language →
	 *                      default texts of that language), shared (text keys all languages share),
	 *                      lang (callable: language being shown).
	 */
	public function __construct( $config ) {
		$this->c = wp_parse_args(
			$config,
			array(
				'option' => '',
				'prefix' => 'lux',
				'schema' => '__return_empty_array',
				'texts'  => '__return_empty_array',
				'shared' => array(),
				'lang'   => array( 'Lux_Core_Lang', 'current' ),
			)
		);
	}

	public function schema() {
		return call_user_func( $this->c['schema'] );
	}

	public function is_translatable( $key, $type ) {
		return in_array( $type, array( 'text', 'textarea' ), true ) && ! in_array( $key, $this->c['shared'], true );
	}

	public function defaults( $lang = 'en' ) {
		$defaults = array();
		foreach ( $this->schema() as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$defaults[ $key ] = $field[2];
			}
		}
		return array_merge( $defaults, (array) call_user_func( $this->c['texts'], $lang ) );
	}

	/** Settings for a language (default: the one being shown). */
	public function get( $lang = null ) {
		$lang = $lang ? $lang : call_user_func( $this->c['lang'] );
		if ( isset( $this->cache[ $lang ] ) ) {
			return $this->cache[ $lang ];
		}
		$main = get_option( $this->c['option'], array() );
		$main = is_array( $main ) ? $main : array();
		if ( Lux_Core_Lang::default_lang() === $lang ) {
			$out = array_merge( $this->defaults( $lang ), $main );
		} else {
			$shared = array();
			foreach ( $this->schema() as $section ) {
				foreach ( $section['fields'] as $key => $field ) {
					if ( ! $this->is_translatable( $key, $field[1] ) && array_key_exists( $key, $main ) ) {
						$shared[ $key ] = $main[ $key ];
					}
				}
			}
			$own = get_option( $this->c['option'] . '_' . $lang, array() );
			$out = array_merge( $this->defaults( $lang ), $shared, is_array( $own ) ? $own : array() );
		}
		$this->cache[ $lang ] = $out;
		return $out;
	}

	public function opt( $key ) {
		$opts = $this->get();
		return isset( $opts[ $key ] ) ? $opts[ $key ] : '';
	}

	/** Settings group of a language's form, for settings_fields(). */
	public function group( $lang ) {
		return $this->c['option'] . '_group' . ( Lux_Core_Lang::default_lang() === $lang ? '' : '_' . $lang );
	}

	/** Option a language's form saves to. */
	public function option( $lang ) {
		return $this->c['option'] . ( Lux_Core_Lang::default_lang() === $lang ? '' : '_' . $lang );
	}

	/** Hook to admin_init. */
	public function register() {
		foreach ( array_unique( array_merge( array( Lux_Core_Lang::default_lang() ), Lux_Core_Lang::all() ) ) as $lang ) {
			register_setting(
				$this->group( $lang ),
				$this->option( $lang ),
				array(
					'type'              => 'array',
					'sanitize_callback' => array( $this, Lux_Core_Lang::default_lang() === $lang ? 'sanitize' : 'sanitize_translation' ),
				)
			);
		}
	}

	/** Other languages store only their texts. */
	public function sanitize_translation( $input ) {
		$clean = $this->sanitize( $input );
		foreach ( $this->schema() as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				if ( ! $this->is_translatable( $key, $field[1] ) ) {
					unset( $clean[ $key ] );
				}
			}
		}
		return $clean;
	}

	public function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = array();
		foreach ( $this->schema() as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$type = $field[1];
				$raw  = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
				switch ( $type ) {
					case 'checkbox':
						$clean[ $key ] = empty( $raw ) ? 0 : 1;
						break;
					case 'select':
						$clean[ $key ] = isset( $field[3][ $raw ] ) ? $raw : $field[2];
						break;
					case 'image':
					case 'file':
					case 'number':
						$clean[ $key ] = absint( $raw );
						break;
					case 'color':
						$clean[ $key ] = (string) sanitize_hex_color( $raw );
						break;
					case 'gallery':
						$clean[ $key ] = implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
						break;
					case 'email':
						$clean[ $key ] = sanitize_email( $raw );
						break;
					case 'url':
						$clean[ $key ] = esc_url_raw( $raw );
						break;
					case 'textarea':
						$clean[ $key ] = wp_kses_post( $raw );
						break;
					default:
						$clean[ $key ] = sanitize_text_field( $raw );
				}
			}
		}
		return $clean;
	}

	/** One form row. $field = array( label, type, default, choices ). */
	public function field( $key, $field, $value, $option = '' ) {
		$option = $option ? $option : $this->c['option'];
		list( $label, $type ) = $field;
		$name = $option . '[' . $key . ']';
		$id   = $this->c['prefix'] . '_' . $key;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		switch ( $type ) {
			case 'checkbox':
				echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0">';
				echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( 1, (int) $value, false ) . '>';
				break;
			case 'textarea':
				echo '<textarea class="large-text" rows="4" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( $value ) . '</textarea>';
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
				foreach ( $field[3] as $opt_val => $opt_label ) {
					echo '<option value="' . esc_attr( $opt_val ) . '" ' . selected( $value, $opt_val, false ) . '>' . esc_html( $opt_label ) . '</option>';
				}
				echo '</select>';
				break;
			case 'color':
				echo '<input type="text" class="regular-text" placeholder="#1f3a5f" pattern="#[0-9a-fA-F]{6}" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
				break;
			case 'gallery':
				echo '<div class="lux-gallery-field"><input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"><div class="lux-gallery-thumbs">';
				foreach ( array_filter( array_map( 'absint', explode( ',', (string) $value ) ) ) as $gid ) {
					echo wp_get_attachment_image( $gid, 'thumbnail' );
				}
				echo '</div><p><button type="button" class="button lux-gallery-select">' . esc_html__( 'Choose images', 'lux-core' ) . '</button> <button type="button" class="button-link lux-gallery-clear">' . esc_html__( 'Remove all', 'lux-core' ) . '</button></p></div>';
				break;
			case 'number':
				echo '<input type="number" min="0" class="small-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
				break;
			case 'file':
				$furl  = $value ? wp_get_attachment_url( (int) $value ) : '';
				$fname = $furl ? wp_basename( $furl ) : '';
				echo '<div class="lux-file-field">';
				echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
				echo '<p class="lux-file-name"' . ( $furl ? '' : ' style="display:none"' ) . '><a href="' . esc_url( $furl ) . '" target="_blank" rel="noopener">' . esc_html( $fname ) . '</a></p>';
				echo '<p><button type="button" class="button lux-file-select">' . esc_html__( 'Choose PDF', 'lux-core' ) . '</button> ';
				echo '<button type="button" class="button-link lux-file-remove"' . ( $furl ? '' : ' style="display:none"' ) . '>' . esc_html__( 'Remove', 'lux-core' ) . '</button></p>';
				echo '</div>';
				break;
			case 'image':
				$src = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
				echo '<div class="lux-image-field">';
				echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
				echo '<img class="lux-image-preview" src="' . esc_url( $src ) . '" alt=""' . ( $src ? '' : ' style="display:none"' ) . '>';
				echo '<p><button type="button" class="button lux-image-select">' . esc_html__( 'Choose image', 'lux-core' ) . '</button> ';
				echo '<button type="button" class="button-link lux-image-remove"' . ( $src ? '' : ' style="display:none"' ) . '>' . esc_html__( 'Remove', 'lux-core' ) . '</button></p>';
				echo '</div>';
				break;
			default:
				$input_type = in_array( $type, array( 'email', 'url' ), true ) ? $type : 'text';
				echo '<input type="' . esc_attr( $input_type ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '</td></tr>';
	}
}
