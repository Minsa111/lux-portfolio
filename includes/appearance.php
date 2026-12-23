<?php
/**
 * Appearance of Lux Portfolio. Color themes, effects, layout, corners, fonts and the visitor
 * switch come from Lux Core; the homepage hero and the About skills styles are added here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @return Lux_Core_Appearance */
function luxport_look() {
	static $look = null;
	if ( null === $look ) {
		$look = new Lux_Core_Appearance(
			array(
				'option'         => 'luxport_appearance',
				'storage'        => 'luxport_design',
				'menu'           => 'lux-portfolio',
				'page'           => 'lux-appearance',
				'title'          => 'Lux Portfolio — Appearance',
				'prefix'         => 'luxport',
				'settings'       => luxport_settings(),
				't'              => 'luxport_t',
				'hint'           => 'I like bold designs, but if this one feels a bit too “AI” to you, there’s a clean, no-effects version.',
				'defaults'       => array(
					'hero'       => 'split',
					'hero_photo' => 0,
					'hero_stack' => '',
					'skills'     => 'pills',
				),
				'extra_rows'     => 'luxport_appearance_rows',
				'extra_sanitize' => 'luxport_appearance_sanitize_extra',
			)
		);
	}
	return $look;
}

function luxport_appearance() {
	return luxport_look()->get();
}

/** Classes for <html>. $which = '' for the main look, 'alt_' for the switch's second look. */
function luxport_appearance_classes( $which = '' ) {
	return luxport_look()->classes( $which );
}

/** Header logo: add the light-background version next to the normal one (CSS shows the right one). */
function luxport_appearance_logo( $logo_html, $attr ) {
	return luxport_look()->logo( $logo_html, $attr );
}

/** Optional designer credit for the footer bar. */
function luxport_credit_html() {
	return luxport_look()->credit();
}

/** Homepage hero styles. Not part of the visitor switch: the hero markup differs per style. */
function luxport_appearance_hero_styles() {
	return array(
		'split'    => __( 'Split: text on the left, photo on the right', 'lux-portfolio' ),
		'centered' => __( 'Centered: big photo in the middle, your name big along the bottom', 'lux-portfolio' ),
	);
}

/** The chosen hero style: split or centered. */
function luxport_appearance_hero() {
	$a = luxport_appearance();
	return isset( luxport_appearance_hero_styles()[ $a['hero'] ] ) ? $a['hero'] : 'split';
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

/** Lux Portfolio's own rows on the Appearance screen. */
function luxport_appearance_rows( $a ) {
	echo '<tr><th scope="row"><label for="lux_ap_hero">' . esc_html__( 'Homepage hero', 'lux-portfolio' ) . '</label></th><td><select id="lux_ap_hero" name="luxport_appearance[hero]">';
	foreach ( luxport_appearance_hero_styles() as $v => $label ) {
		echo '<option value="' . esc_attr( $v ) . '" ' . selected( $a['hero'], $v, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Centered: a big photo in the middle, the Job title split left and right of it and your Full name in huge capitals along the bottom. Used by both looks of the visitor switch.', 'lux-portfolio' ) . '</p></td></tr>';
	luxport_render_field( 'hero_photo', array( __( 'Centered hero photo (a cut-out portrait with a transparent background works best; empty = use the profile photo)', 'lux-portfolio' ), 'image' ), $a['hero_photo'], 'luxport_appearance' );
	luxport_render_field( 'hero_stack', array( __( 'Centered hero tech stack: shown as a slowly scrolling strip under your name (comma separated; empty = no strip)', 'lux-portfolio' ), 'textarea' ), $a['hero_stack'], 'luxport_appearance' );
	echo '<tr><th scope="row"><label for="lux_ap_skills">' . esc_html__( 'About skills', 'lux-portfolio' ) . '</label></th><td><select id="lux_ap_skills" name="luxport_appearance[skills]">';
	foreach ( luxport_appearance_skills_styles() as $v => $label ) {
		echo '<option value="' . esc_attr( $v ) . '" ' . selected( $a['skills'], $v, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Logo marquee: put each row on its own line in Settings → Skills (comma separated within a line), or use one line and it is split into even rows. Known tools show their logo; others show as a text chip.', 'lux-portfolio' ) . '</p></td></tr>';
}

function luxport_appearance_sanitize_extra( $out, $in ) {
	$out['hero']        = ( isset( $in['hero'] ) && isset( luxport_appearance_hero_styles()[ $in['hero'] ] ) ) ? $in['hero'] : 'split';
	$out['hero_photo']  = isset( $in['hero_photo'] ) ? absint( $in['hero_photo'] ) : 0;
	$out['hero_stack']  = isset( $in['hero_stack'] ) ? sanitize_textarea_field( $in['hero_stack'] ) : '';
	$out['skills']      = ( isset( $in['skills'] ) && isset( luxport_appearance_skills_styles()[ $in['skills'] ] ) ) ? $in['skills'] : 'pills';
	return $out;
}
