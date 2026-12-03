<?php
/**
 * Quote request form: saves each request as an "Inquiry" in the dashboard and emails it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_post_nopriv_luxport_quote', 'luxport_handle_quote' );
add_action( 'admin_post_luxport_quote', 'luxport_handle_quote' );

function luxport_handle_quote() {
	$back = isset( $_POST['luxport_back'] ) ? esc_url_raw( wp_unslash( $_POST['luxport_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );
	$back = remove_query_arg( 'luxport_sent', $back );

	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'luxport_sent', $code, $back ) . '#lux-contact' );
		exit;
	};

	// The security token is only checked for logged-in users. Visitors get cached pages
	// (LiteSpeed / Hostinger CDN keep them for days) whose token has long expired, so for them
	// spam is stopped by the hidden field and the rate limit below instead.
	if ( is_user_logged_in() && ( ! isset( $_POST['luxport_quote_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['luxport_quote_nonce'] ) ), 'luxport_quote' ) ) ) {
		$fail( 'expired' );
	}

	// Honeypot: real visitors never fill this hidden field (browsers don't autofill it).
	if ( ! empty( $_POST['luxport_hpf'] ) ) {
		$fail( '1' );
	}
	// Older cached pages still have the previous hidden field, which Chrome sometimes autofills
	// with a website address. Keep those requests, but mark them so you can check them.
	$suspect = ! empty( $_POST['luxport_website'] );
	$no_js   = empty( $_POST['luxport_js'] );

	// Simple rate limit: 3 requests per 10 minutes per visitor.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rl    = 'luxport_rl_' . md5( $ip );
	$count = (int) get_transient( $rl );
	if ( $count >= 3 ) {
		$fail( 'slow' );
	}
	set_transient( $rl, $count + 1, 10 * MINUTE_IN_SECONDS );

	$name    = isset( $_POST['luxport_name'] ) ? sanitize_text_field( wp_unslash( $_POST['luxport_name'] ) ) : '';
	$email   = isset( $_POST['luxport_email'] ) ? sanitize_email( wp_unslash( $_POST['luxport_email'] ) ) : '';
	$phone   = isset( $_POST['luxport_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['luxport_phone'] ) ) : '';
	$service = isset( $_POST['luxport_service'] ) ? sanitize_text_field( wp_unslash( $_POST['luxport_service'] ) ) : '';
	$budget  = isset( $_POST['luxport_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['luxport_budget'] ) ) : '';
	$message = isset( $_POST['luxport_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['luxport_message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$fail( 'missing' );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'luxport_inquiry',
			'post_status'  => 'private',
			'post_title'   => $name . ( $service ? ' — ' . $service : '' ),
			'post_content' => $message,
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_luxport_email', $email );
		update_post_meta( $post_id, '_luxport_phone', $phone );
		update_post_meta( $post_id, '_luxport_service', $service );
		update_post_meta( $post_id, '_luxport_budget', $budget );
		update_post_meta( $post_id, '_luxport_page', $back );
		if ( $suspect || $no_js ) {
			update_post_meta( $post_id, '_luxport_check', $suspect ? 'Hidden field was filled (maybe browser autofill)' : 'Sent without JavaScript' );
		}
	}

	$to      = luxport_form_recipient();
	$flag    = $suspect ? '[Check] ' : '';
	$subject = $flag . sprintf( '[%s] New request: %s — %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $service ? $service : 'General enquiry', $name );
	$body    = "Name: {$name}\nEmail: {$email}\nWhatsApp/phone: {$phone}\nService: {$service}\nBudget: {$budget}\nPage: {$back}\n\n{$message}\n\n— Sent from the quote form on " . wp_parse_url( home_url(), PHP_URL_HOST ) . '. Also saved under Lux Portfolio → Inquiries.';
	$sent    = luxport_send_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_luxport_mail', $sent ? 'sent' : 'failed: ' . get_option( 'luxport_mail_last_error', 'unknown error' ) );
	}

	wp_safe_redirect( add_query_arg( 'luxport_sent', '1', $back ) . '#lux-contact' );
	exit;
}

/** Where form emails go: the setting, or the site's admin email. */
function luxport_form_recipient() {
	$to = luxport_opt( 'form_recipient' );
	return is_email( $to ) ? $to : get_option( 'admin_email' );
}

/**
 * wp_mail() + remembers the error when it fails, so it can be shown in the dashboard.
 * The sender is "Site name <wordpress@your-domain>", which an SMTP plugin can replace.
 */
function luxport_send_mail( $to, $subject, $body, $headers = array() ) {
	$error = '';
	$catch = function ( $wp_error ) use ( &$error ) {
		$error = is_wp_error( $wp_error ) ? $wp_error->get_error_message() : 'unknown error';
	};
	add_action( 'wp_mail_failed', $catch );
	$ok = wp_mail( $to, $subject, $body, $headers );
	remove_action( 'wp_mail_failed', $catch );
	if ( $ok ) {
		update_option( 'luxport_mail_last_ok', time(), false );
	} else {
		update_option( 'luxport_mail_last_error', $error ? $error : 'wp_mail() returned false', false );
		update_option( 'luxport_mail_last_fail', time(), false );
	}
	return (bool) $ok;
}

/* ---------- "Send a test email" (Inquiries screen) ---------- */

add_action(
	'admin_post_luxport_test_mail',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'luxport_test_mail' ) ) {
			wp_die( 'Not allowed.' );
		}
		$to = luxport_form_recipient();
		$ok = luxport_send_mail( $to, sprintf( '[%s] Test email from the quote form', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ), "This is a test from Lux Portfolio.\n\nIf you are reading this, quote form requests will reach " . $to . '.' );
		wp_safe_redirect( add_query_arg( array( 'post_type' => 'luxport_inquiry', 'luxport_test' => $ok ? 'ok' : 'fail' ), admin_url( 'edit.php' ) ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'edit-luxport_inquiry' !== $screen->id || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$to   = luxport_form_recipient();
		$test = isset( $_GET['luxport_test'] ) ? sanitize_key( wp_unslash( $_GET['luxport_test'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'ok' === $test ) {
			echo '<div class="notice notice-success"><p><strong>Test email sent to ' . esc_html( $to ) . '.</strong> Check the inbox and the spam folder. If it is not there within a few minutes, set up an SMTP plugin (see the guide in Profile &amp; Settings).</p></div>';
		} elseif ( 'fail' === $test ) {
			echo '<div class="notice notice-error"><p><strong>The test email could not be sent:</strong> ' . esc_html( get_option( 'luxport_mail_last_error', '' ) ) . '. Set up an SMTP plugin (see the guide in Profile &amp; Settings).</p></div>';
		}
		$fail = (int) get_option( 'luxport_mail_last_fail', 0 );
		if ( $fail && $fail > (int) get_option( 'luxport_mail_last_ok', 0 ) && ! $test ) {
			echo '<div class="notice notice-warning"><p><strong>The last form email failed</strong> (' . esc_html( wp_date( 'j M Y H:i', $fail ) ) . '): ' . esc_html( get_option( 'luxport_mail_last_error', '' ) ) . '. The request is still saved below.</p></div>';
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=luxport_test_mail' ), 'luxport_test_mail' );
		echo '<div class="notice notice-info"><p>Form requests are emailed to <strong>' . esc_html( $to ) . '</strong> (change it in Profile &amp; Settings → Contact &amp; quote form). <a class="button" href="' . esc_url( $url ) . '">Send a test email</a></p></div>';
	}
);
