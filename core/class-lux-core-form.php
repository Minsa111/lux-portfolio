<?php
/**
 * Quote request form: saves each request as an "Inquiry" in the dashboard and emails it.
 * Every field name, stored key and address argument starts with the plugin's prefix.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Lux_Core_Form {

	/** @var array */
	private $c;

	/**
	 * @param array $config prefix, post_type (stores the requests), name (plugin name), recipient
	 *                      (callable: address), t (callable: translate), screen and where (names of
	 *                      the settings screen and section, used in hints).
	 */
	public function __construct( $config ) {
		$this->c = wp_parse_args(
			$config,
			array(
				'prefix'    => '',
				'post_type' => '',
				'name'      => '',
				'recipient' => '__return_empty_string',
				't'         => 'strval',
				'screen'    => 'Settings',
				'where'     => 'Settings → Contact & quote form',
			)
		);
	}

	public function hooks() {
		add_action( 'admin_post_nopriv_' . $this->c['prefix'] . '_quote', array( $this, 'handle' ) );
		add_action( 'admin_post_' . $this->c['prefix'] . '_quote', array( $this, 'handle' ) );
		add_action( 'admin_post_' . $this->c['prefix'] . '_test_mail', array( $this, 'send_test' ) );
		add_action( 'admin_notices', array( $this, 'notices' ) );
		add_filter( 'manage_' . $this->c['post_type'] . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . $this->c['post_type'] . '_posts_custom_column', array( $this, 'column_content' ), 10, 2 );
	}

	private function t( $text ) {
		return call_user_func( $this->c['t'], $text );
	}

	/** Receives the form. */
	public function handle() {
		$p    = $this->c['prefix'] . '_';
		$back = isset( $_POST[ $p . 'back' ] ) ? esc_url_raw( wp_unslash( $_POST[ $p . 'back' ] ) ) : home_url( '/' );
		$back = wp_validate_redirect( $back, home_url( '/' ) );
		$back = remove_query_arg( $p . 'sent', $back );

		$fail = function ( $code ) use ( $back, $p ) {
			wp_safe_redirect( add_query_arg( $p . 'sent', $code, $back ) . '#lux-contact' );
			exit;
		};

		// The security token is only checked for logged-in users. Visitors get cached pages
		// (LiteSpeed / Hostinger CDN keep them for days) whose token has long expired, so for them
		// spam is stopped by the hidden field and the rate limit below instead.
		if ( is_user_logged_in() && ( ! isset( $_POST[ $p . 'quote_nonce' ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $p . 'quote_nonce' ] ) ), $p . 'quote' ) ) ) {
			$fail( 'expired' );
		}

		// Honeypot: real visitors never fill this hidden field (browsers don't autofill it).
		if ( ! empty( $_POST[ $p . 'hpf' ] ) ) {
			$fail( '1' );
		}
		// Older cached pages still have the previous hidden field, which Chrome sometimes autofills
		// with a website address. Keep those requests, but mark them so you can check them.
		$suspect = ! empty( $_POST[ $p . 'website' ] );
		$no_js   = empty( $_POST[ $p . 'js' ] );

		// Simple rate limit: 3 requests per 10 minutes per visitor.
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$rl    = $p . 'rl_' . md5( $ip );
		$count = (int) get_transient( $rl );
		if ( $count >= 3 ) {
			$fail( 'slow' );
		}
		set_transient( $rl, $count + 1, 10 * MINUTE_IN_SECONDS );

		$name    = isset( $_POST[ $p . 'name' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $p . 'name' ] ) ) : '';
		$email   = isset( $_POST[ $p . 'email' ] ) ? sanitize_email( wp_unslash( $_POST[ $p . 'email' ] ) ) : '';
		$phone   = isset( $_POST[ $p . 'phone' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $p . 'phone' ] ) ) : '';
		$service = isset( $_POST[ $p . 'service' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $p . 'service' ] ) ) : '';
		$budget  = isset( $_POST[ $p . 'budget' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $p . 'budget' ] ) ) : '';
		$message = isset( $_POST[ $p . 'message' ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $p . 'message' ] ) ) : '';

		if ( '' === $name || ! is_email( $email ) || '' === $message ) {
			$fail( 'missing' );
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => $this->c['post_type'],
				'post_status'  => 'private',
				'post_title'   => $name . ( $service ? ' — ' . $service : '' ),
				'post_content' => $message,
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_' . $p . 'email', $email );
			update_post_meta( $post_id, '_' . $p . 'phone', $phone );
			update_post_meta( $post_id, '_' . $p . 'service', $service );
			update_post_meta( $post_id, '_' . $p . 'budget', $budget );
			update_post_meta( $post_id, '_' . $p . 'page', $back );
			if ( $suspect || $no_js ) {
				update_post_meta( $post_id, '_' . $p . 'check', $suspect ? 'Hidden field was filled (maybe browser autofill)' : 'Sent without JavaScript' );
			}
		}

		$to      = $this->recipient();
		$flag    = $suspect ? '[Check] ' : '';
		$subject = $flag . sprintf( '[%s] New request: %s — %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $service ? $service : 'General enquiry', $name );
		$body    = "Name: {$name}\nEmail: {$email}\nWhatsApp/phone: {$phone}\nService: {$service}\nBudget: {$budget}\nPage: {$back}\n\n{$message}\n\n— Sent from the quote form on " . wp_parse_url( home_url(), PHP_URL_HOST ) . '. Also saved under ' . $this->c['name'] . ' → Inquiries.';
		$sent    = $this->send_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_' . $p . 'mail', $sent ? 'sent' : 'failed: ' . get_option( $p . 'mail_last_error', 'unknown error' ) );
		}

		wp_safe_redirect( add_query_arg( $p . 'sent', '1', $back ) . '#lux-contact' );
		exit;
	}

	/** Where form emails go: the setting, or the site's admin email. */
	public function recipient() {
		$to = call_user_func( $this->c['recipient'] );
		return is_email( $to ) ? $to : get_option( 'admin_email' );
	}

	/**
	 * wp_mail() + remembers the error when it fails, so it can be shown in the dashboard.
	 * The sender is "Site name <wordpress@your-domain>", which an SMTP plugin can replace.
	 */
	public function send_mail( $to, $subject, $body, $headers = array() ) {
		$error = '';
		$catch = function ( $wp_error ) use ( &$error ) {
			$error = is_wp_error( $wp_error ) ? $wp_error->get_error_message() : 'unknown error';
		};
		add_action( 'wp_mail_failed', $catch );
		$ok = wp_mail( $to, $subject, $body, $headers );
		remove_action( 'wp_mail_failed', $catch );
		if ( $ok ) {
			update_option( $this->c['prefix'] . '_mail_last_ok', time(), false );
		} else {
			update_option( $this->c['prefix'] . '_mail_last_error', $error ? $error : 'wp_mail() returned false', false );
			update_option( $this->c['prefix'] . '_mail_last_fail', time(), false );
		}
		return (bool) $ok;
	}

	/** "Send a test email" on the Inquiries screen. */
	public function send_test() {
		$p = $this->c['prefix'] . '_';
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( $p . 'test_mail' ) ) {
			wp_die( 'Not allowed.' );
		}
		$to = $this->recipient();
		$ok = $this->send_mail( $to, sprintf( '[%s] Test email from the quote form', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ), 'This is a test from ' . $this->c['name'] . ".\n\nIf you are reading this, quote form requests will reach " . $to . '.' );
		wp_safe_redirect( add_query_arg( array( 'post_type' => $this->c['post_type'], $p . 'test' => $ok ? 'ok' : 'fail' ), admin_url( 'edit.php' ) ) );
		exit;
	}

	public function notices() {
		$p      = $this->c['prefix'] . '_';
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'edit-' . $this->c['post_type'] !== $screen->id || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$to   = $this->recipient();
		$test = isset( $_GET[ $p . 'test' ] ) ? sanitize_key( wp_unslash( $_GET[ $p . 'test' ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'ok' === $test ) {
			echo '<div class="notice notice-success"><p><strong>Test email sent to ' . esc_html( $to ) . '.</strong> Check the inbox and the spam folder. If it is not there within a few minutes, set up an SMTP plugin (see the guide in ' . esc_html( $this->c['screen'] ) . ').</p></div>';
		} elseif ( 'fail' === $test ) {
			echo '<div class="notice notice-error"><p><strong>The test email could not be sent:</strong> ' . esc_html( get_option( $p . 'mail_last_error', '' ) ) . '. Set up an SMTP plugin (see the guide in ' . esc_html( $this->c['screen'] ) . ').</p></div>';
		}
		$fail = (int) get_option( $p . 'mail_last_fail', 0 );
		if ( $fail && $fail > (int) get_option( $p . 'mail_last_ok', 0 ) && ! $test ) {
			echo '<div class="notice notice-warning"><p><strong>The last form email failed</strong> (' . esc_html( wp_date( 'j M Y H:i', $fail ) ) . '): ' . esc_html( get_option( $p . 'mail_last_error', '' ) ) . '. The request is still saved below.</p></div>';
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=' . $p . 'test_mail' ), $p . 'test_mail' );
		echo '<div class="notice notice-info"><p>Form requests are emailed to <strong>' . esc_html( $to ) . '</strong> (change it in ' . esc_html( $this->c['where'] ) . '). <a class="button" href="' . esc_url( $url ) . '">Send a test email</a></p></div>';
	}

	/** Alerts + form. $args: success, slow and message (texts), services and budgets (choices). */
	public function render( $args ) {
		$args = wp_parse_args( $args, array( 'success' => '', 'slow' => '', 'message' => '', 'services' => array(), 'budgets' => array() ) );
		$p      = $this->c['prefix'] . '_';
		$status = isset( $_GET[ $p . 'sent' ] ) ? sanitize_key( wp_unslash( $_GET[ $p . 'sent' ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$html   = '';
		$messages = array(
			'1'       => array( 'ok', $args['success'] ),
			'missing' => array( 'err', $this->t( 'Please fill in your name, a valid email and a message.' ) ),
			'expired' => array( 'err', $this->t( 'The form expired — please try again.' ) ),
			'slow'    => array( 'err', $args['slow'] ),
		);
		if ( isset( $messages[ $status ] ) ) {
			$html .= '<div class="lux-alert lux-alert-' . esc_attr( $messages[ $status ][0] ) . '" role="status">' . esc_html( $messages[ $status ][1] ) . '</div>';
		}

		$back     = is_singular() ? get_permalink() : home_url( '/' );
		$services = $args['services'];
		$budgets  = $args['budgets'];

		$html .= '<form class="lux-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		$html .= '<input type="hidden" name="action" value="' . $p . 'quote">';
		$html .= wp_nonce_field( $p . 'quote', $p . 'quote_nonce', false, false );
		$html .= '<input type="hidden" name="' . $p . 'back" value="' . esc_url( $back ) . '">';
		$html .= '<div class="lux-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="' . $p . 'hpf" value="" tabindex="-1" autocomplete="off" data-lpignore="true" data-1p-ignore></label></div><input type="hidden" name="' . $p . 'js" value="">';
		$html .= '<div class="lux-form-grid">';
		$html .= '<label>' . esc_html( $this->t( 'Your name' ) ) . ' *<input type="text" name="' . $p . 'name" required autocomplete="name"></label>';
		$html .= '<label>' . esc_html( $this->t( 'Email' ) ) . ' *<input type="email" name="' . $p . 'email" required autocomplete="email"></label>';
		$html .= '<label>' . esc_html( $this->t( 'WhatsApp (optional)' ) ) . '<input type="tel" name="' . $p . 'phone" autocomplete="tel"></label>';
		$html .= '<label>' . esc_html( $this->t( 'Service' ) ) . '<select name="' . $p . 'service">';
		foreach ( $services as $s ) {
			$html .= '<option value="' . esc_attr( $s ) . '">' . esc_html( $s ) . '</option>';
		}
		$html .= '<option value="' . esc_attr( $this->t( 'Something else' ) ) . '">' . esc_html( $this->t( 'Something else' ) ) . '</option></select></label>';
		if ( $budgets ) {
			$html .= '<label class="lux-span2">' . esc_html( $this->t( 'Budget' ) ) . '<select name="' . $p . 'budget">';
			foreach ( $budgets as $b ) {
				$html .= '<option value="' . esc_attr( $b ) . '">' . esc_html( $b ) . '</option>';
			}
			$html .= '</select></label>';
		}
		$html .= '<label class="lux-span2">' . esc_html( $args['message'] ) . ' *<textarea name="' . $p . 'message" rows="5" required></textarea></label>';
		$html .= '</div>';
		$html .= '<button type="submit" class="lux-btn primary">' . esc_html( $this->t( 'Send request' ) ) . ' ' . Lux_Core_Icons::svg( 'arrow-right' ) . '</button>';
		$html .= '</form>';
		return $html;
	}

	public function columns( $cols ) {
		$p = $this->c['prefix'] . '_';
		return array(
			'cb'          => $cols['cb'],
			'title'       => 'From',
			$p . 'service' => 'Service',
			$p . 'budget'  => 'Budget',
			$p . 'email'   => 'Email',
			$p . 'mail'    => 'Emailed to you',
			'date'        => $cols['date'],
		);
	}

	public function column_content( $col, $post_id ) {
		$p = $this->c['prefix'] . '_';
		$map = array(
			$p . 'service' => '_' . $p . 'service',
			$p . 'budget'  => '_' . $p . 'budget',
			$p . 'email'   => '_' . $p . 'email',
		);
		if ( $p . 'mail' === $col ) {
			$mail  = (string) get_post_meta( $post_id, '_' . $p . 'mail', true );
			$check = (string) get_post_meta( $post_id, '_' . $p . 'check', true );
			echo '' === $mail ? '—' : ( 'sent' === $mail ? 'Sent' : '<span style="color:#b32d2e">Failed: ' . esc_html( $mail ) . '</span>' );
			if ( $check ) {
				echo '<br><small style="color:#996800">' . esc_html( $check ) . '</small>';
			}
			return;
		}
		if ( isset( $map[ $col ] ) ) {
			$val = get_post_meta( $post_id, $map[ $col ], true );
			if ( $p . 'email' === $col && $val ) {
				echo '<a href="mailto:' . esc_attr( $val ) . '">' . esc_html( $val ) . '</a>';
			} else {
				echo esc_html( $val );
			}
		}
	}
}
