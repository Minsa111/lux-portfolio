<?php
/**
 * Content types: Experience, Projects (portfolio), Services, Inquiries (quote requests).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function luxport_register_post_types() {
	$common = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'lux-portfolio',
		'show_in_rest'        => false, // classic editor + simple fields
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'has_archive'         => false,
		'rewrite'             => false,
	);

	register_post_type(
		'luxport_experience',
		array_merge(
			$common,
			array(
				'labels'   => luxport_labels( 'Experience', 'Experience' ),
				'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'luxport_project',
		array_merge(
			$common,
			array(
				'labels'              => luxport_labels( 'Project', 'Projects' ),
				'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				// Each project has its own case-study page: /portfolio/project-name/
				// (switched off when the portfolio comes from blog posts, to avoid duplicate pages)
				'public'              => luxport_uses_cpt_pages(),
				'publicly_queryable'  => luxport_uses_cpt_pages(),
				'exclude_from_search' => ! luxport_uses_cpt_pages(),
				'show_in_nav_menus'   => luxport_uses_cpt_pages(),
				'has_archive'         => luxport_uses_cpt_pages() ? luxport_portfolio_slug() : false,
				'rewrite'             => luxport_uses_cpt_pages() ? array( 'slug' => luxport_portfolio_slug(), 'with_front' => false ) : false,
			)
		)
	);

	register_post_type(
		'luxport_service',
		array_merge(
			$common,
			array(
				'labels'   => luxport_labels( 'Service', 'Services' ),
				'supports' => array( 'title', 'editor', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'luxport_faq',
		array_merge(
			$common,
			array(
				'labels'   => luxport_labels( 'FAQ', 'FAQ' ),
				'supports' => array( 'title', 'editor', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'luxport_inquiry',
		array_merge(
			$common,
			array(
				'labels'       => luxport_labels( 'Inquiry', 'Inquiries' ),
				'supports'     => array( 'title', 'editor' ),
				'capabilities' => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap' => true,
			)
		)
	);
}
add_action( 'init', 'luxport_register_post_types' );

function luxport_uses_cpt_pages() {
	return 'posts' !== luxport_opt( 'work_source' );
}

/** URL base for case studies, e.g. example.com/portfolio/project-name/ (filterable). */
function luxport_portfolio_slug() {
	return apply_filters( 'luxport_portfolio_slug', 'portfolio' );
}

/** Rewrite rules are flushed once after the plugin adds or changes URLs. */
function luxport_maybe_flush_rewrites() {
	if ( get_option( 'luxport_flush_rewrites' ) ) {
		delete_option( 'luxport_flush_rewrites' );
		flush_rewrite_rules();
	}
}
add_action( 'init', 'luxport_maybe_flush_rewrites', 99 );

function luxport_labels( $singular, $plural ) {
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $plural,
		'all_items'          => $plural,
		'add_new'            => 'Add ' . $singular,
		'add_new_item'       => 'Add ' . $singular,
		'edit_item'          => 'Edit ' . $singular,
		'new_item'           => 'New ' . $singular,
		'view_item'          => 'View ' . $singular,
		'search_items'       => 'Search ' . $plural,
		'not_found'          => 'No ' . strtolower( $plural ) . ' yet',
		'not_found_in_trash' => 'No ' . strtolower( $plural ) . ' in trash',
	);
}

/** Friendlier title placeholders. */
function luxport_title_placeholder( $title, $post ) {
	$map = array(
		'luxport_experience' => 'Job title, e.g. SEO Specialist',
		'luxport_project'    => 'Project name',
		'luxport_service'    => 'Service name, e.g. SEO Optimization',
		'luxport_faq'        => 'Question, e.g. What services do you offer?',
	);
	return isset( $map[ $post->post_type ] ) ? $map[ $post->post_type ] : $title;
}
add_filter( 'enter_title_here', 'luxport_title_placeholder', 10, 2 );

/** Order lists in the admin by the "Order" field so they match the front end. */
function luxport_admin_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$type = $query->get( 'post_type' );
	if ( in_array( $type, array( 'luxport_experience', 'luxport_project', 'luxport_service', 'luxport_faq' ), true ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'luxport_admin_order' );

/* ---------- admin list columns ---------- */

function luxport_experience_columns( $cols ) {
	return array(
		'cb'          => $cols['cb'],
		'title'       => 'Role',
		'luxport_company' => 'Company',
		'luxport_dates'   => 'Dates',
		'luxport_order'   => 'Order',
	);
}
add_filter( 'manage_luxport_experience_posts_columns', 'luxport_experience_columns' );

function luxport_experience_column_content( $col, $post_id ) {
	if ( 'luxport_company' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_luxport_company', true ) );
	} elseif ( 'luxport_dates' === $col ) {
		echo esc_html( luxport_experience_dates( $post_id ) );
	} elseif ( 'luxport_order' === $col ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_luxport_experience_posts_custom_column', 'luxport_experience_column_content', 10, 2 );

function luxport_inquiry_columns( $cols ) {
	return array(
		'cb'          => $cols['cb'],
		'title'       => 'From',
		'luxport_service' => 'Service',
		'luxport_budget'  => 'Budget',
		'luxport_email'   => 'Email',
		'luxport_mail'    => 'Emailed to you',
		'date'        => $cols['date'],
	);
}
add_filter( 'manage_luxport_inquiry_posts_columns', 'luxport_inquiry_columns' );

function luxport_inquiry_column_content( $col, $post_id ) {
	$map = array(
		'luxport_service' => '_luxport_service',
		'luxport_budget'  => '_luxport_budget',
		'luxport_email'   => '_luxport_email',
	);
	if ( 'luxport_mail' === $col ) {
		$mail  = (string) get_post_meta( $post_id, '_luxport_mail', true );
		$check = (string) get_post_meta( $post_id, '_luxport_check', true );
		echo '' === $mail ? '—' : ( 'sent' === $mail ? 'Sent' : '<span style="color:#b32d2e">Failed: ' . esc_html( $mail ) . '</span>' );
		if ( $check ) {
			echo '<br><small style="color:#996800">' . esc_html( $check ) . '</small>';
		}
		return;
	}
	if ( isset( $map[ $col ] ) ) {
		$val = get_post_meta( $post_id, $map[ $col ], true );
		if ( 'luxport_email' === $col && $val ) {
			echo '<a href="mailto:' . esc_attr( $val ) . '">' . esc_html( $val ) . '</a>';
		} else {
			echo esc_html( $val );
		}
	}
}
add_action( 'manage_luxport_inquiry_posts_custom_column', 'luxport_inquiry_column_content', 10, 2 );

/** "Jan 2022 – Present" */
function luxport_experience_dates( $post_id ) {
	$start   = get_post_meta( $post_id, '_luxport_start', true );
	$end     = get_post_meta( $post_id, '_luxport_end', true );
	$current = get_post_meta( $post_id, '_luxport_current', true );
	if ( $current ) {
		$end = luxport_t( 'Present' );
	}
	return trim( $start . ( $start && $end ? ' – ' : '' ) . $end );
}
