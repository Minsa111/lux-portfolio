<?php
/** Quote request form: saved as an "Inquiry" and emailed. The work is done by Lux Core. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @return Lux_Core_Form */
function luxport_form() {
	static $form = null;
	if ( null === $form ) {
		$form = new Lux_Core_Form(
			array(
				'prefix'    => 'luxport',
				'post_type' => 'luxport_inquiry',
				'name'      => 'Lux Portfolio',
				'recipient' => function () {
					return luxport_opt( 'form_recipient' );
				},
				't'         => 'luxport_t',
				'screen'    => 'Profile & Settings',
				'where'     => 'Profile & Settings → Contact & quote form',
			)
		);
	}
	return $form;
}

/** Where form emails go: the setting, or the site's admin email. */
function luxport_form_recipient() {
	return luxport_form()->recipient();
}

function luxport_send_mail( $to, $subject, $body, $headers = array() ) {
	return luxport_form()->send_mail( $to, $subject, $body, $headers );
}
