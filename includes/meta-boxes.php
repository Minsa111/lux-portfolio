<?php
/**
 * Simple extra fields for Experience, Projects and Services (no extra plugins needed).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function luxport_meta_schema() {
	return array(
		'luxport_experience' => array(
			'title'  => 'Job details',
			'fields' => array(
				'_luxport_company'     => array( 'Company', 'text' ),
				'_luxport_company_url' => array( 'Company website (optional)', 'url' ),
				'_luxport_location'    => array( 'Location, e.g. Springfield, USA · Remote', 'text' ),
				'_luxport_type'        => array( 'Type, e.g. Full-time, Freelance', 'text' ),
				'_luxport_start'       => array( 'Start, e.g. Jan 2022', 'text' ),
				'_luxport_end'         => array( 'End, e.g. Mar 2024', 'text' ),
				'_luxport_current'     => array( 'I currently work here', 'checkbox' ),
				'_luxport_skills'      => array( 'Skills used (comma separated)', 'text' ),
			),
			'help'   => 'Write what you did in the main editor above (a short paragraph or a bullet list). Use "Order" in the Page Attributes box to sort — lowest number shows first.',
		),
		'luxport_project'    => array(
			'title'  => 'Project details',
			'fields' => array(
				'_luxport_url'    => array( 'Project link (live site or case study)', 'url' ),
				'_luxport_client' => array( 'Client / company', 'text' ),
				'_luxport_year'   => array( 'Year', 'text' ),
				'_luxport_tags'   => array( 'Tags (comma separated), e.g. WordPress, SEO', 'text' ),
			),
			'help'   => 'Set the screenshot as the Featured Image (16:10 works best). The text in the editor is the short overview shown on the card and at the top of the case study.',
		),
		'luxport_project_html' => array(
			'title'     => 'Custom page HTML (optional)',
			'post_type' => 'luxport_project',
			'fields'    => array(
				'_luxport_custom_html' => array( 'Custom HTML for the case study page', 'html' ),
			),
			'help'      => 'Paste a ready-made case study HTML here (e.g. from the embed files). When this box has content, the case study page shows exactly this HTML between your header and footer, and the "Case study page" fields below are ignored. Leave it empty to use the built-in layout. The card on the home page still uses the title, text, featured image and tags of this project.',
		),
		'luxport_project_case' => array(
			'title'     => 'Case study page',
			'post_type' => 'luxport_project',
			'fields'    => array(
				'_luxport_role'      => array( 'My role, e.g. Developer — WooCommerce build, SEO & maintenance', 'text' ),
				'_luxport_duration'  => array( 'Timeline, e.g. 6 weeks, or Ongoing', 'text' ),
				'_luxport_challenge' => array( 'The challenge — what the client needed (paragraphs allowed)', 'textarea' ),
				'_luxport_solution'  => array( 'What I did — one point per line', 'textarea' ),
				'_luxport_results'   => array( 'Results — one per line. Use "number | label" for a big stat, e.g. 2x | faster page load', 'textarea' ),
				'_luxport_gallery'   => array( 'Extra screenshots (mobile view, product page…)', 'gallery' ),
				'_luxport_quote'     => array( 'Client testimonial (optional)', 'textarea' ),
				'_luxport_quote_by'  => array( 'Testimonial by, e.g. Sam, Owner of Example Store', 'text' ),
			),
			'help'      => 'Empty sections are hidden, so fill in what you have. Specific facts (platform, numbers, what changed) help Google and AI search the most. SEO title and description: use the Yoast box below.',
		),
		'luxport_service_page' => array(
			'title'     => 'Service page (optional — for [luxport_service_page])',
			'post_type' => 'luxport_service',
			'fields'    => function_exists( 'luxport_service_page_fields' ) ? luxport_service_page_fields() : array(),
			'help'      => 'This service\'s own page: put [luxport_service_page service="the key"] on any WordPress page. The icon, "What is included" list and price come from the Service details box. When "Address of this service\'s page" is filled, the service cards on the home page and the location pages link to it.',
		),
		'luxport_location'   => array(
			'title'  => 'Location page details',
			'fields' => function_exists( 'luxport_location_fields' ) ? luxport_location_fields() : array(),
			'help'   => 'The title is the city name. Write the intro (shown at the top of the page) in the editor above. Put the page on any WordPress page with [luxport_location city="the city key"]. The Services, How we work, quote form and other cities are added automatically. Order (Page Attributes) sets the order on the Service areas page.',
		),
		'luxport_service'    => array(
			'title'  => 'Service details',
			'fields' => array(
				'_luxport_icon'     => array( 'Icon', 'icon' ),
				'_luxport_price'    => array( 'Price label (optional), e.g. From $499', 'text' ),
				'_luxport_features' => array( 'What is included (one per line)', 'textarea' ),
				'_luxport_featured' => array( 'Highlight this service (glowing border + "Popular" badge)', 'checkbox' ),
			),
			'help'   => 'Write a short description in the editor above. Visitors can click "Request this service" and the quote form is pre-filled with it.',
		),
	);
}

function luxport_add_meta_boxes() {
	foreach ( luxport_meta_schema() as $key => $box ) {
		$type = isset( $box['post_type'] ) ? $box['post_type'] : $key;
		add_meta_box( 'luxport_meta_' . $key, $box['title'], 'luxport_render_meta_box', $type, 'normal', 'high', $box );
	}
	add_meta_box( 'luxport_faq_help', 'FAQ tips (SEO & GEO)', 'luxport_render_faq_help', 'luxport_faq', 'side', 'high' );
	add_meta_box( 'luxport_inquiry_details', 'Request details', 'luxport_render_inquiry_box', 'luxport_inquiry', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'luxport_add_meta_boxes' );

function luxport_project_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && $screen && 'luxport_project' === $screen->post_type ) {
		wp_enqueue_media();
		wp_enqueue_style( 'luxport-admin', LUXPORT_URL . 'assets/admin.css', array(), LUXPORT_VERSION );
		wp_enqueue_script( 'luxport-admin', LUXPORT_URL . 'assets/admin.js', array( 'jquery' ), LUXPORT_VERSION, true );
	}
}
add_action( 'admin_enqueue_scripts', 'luxport_project_admin_assets' );

function luxport_render_meta_box( $post, $metabox ) {
	$box = $metabox['args'];
	wp_nonce_field( 'luxport_save_meta', 'luxport_meta_nonce' );
	echo '<table class="form-table" role="presentation">';
	foreach ( $box['fields'] as $key => $field ) {
		list( $label, $type ) = $field;
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'f' . $key;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'gallery' === $type ) {
			echo '<div class="lux-gallery-field"><input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"><div class="lux-gallery-thumbs">';
			foreach ( array_filter( array_map( 'absint', explode( ',', (string) $value ) ) ) as $att ) {
				echo wp_get_attachment_image( $att, 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</div><p><button type="button" class="button lux-gallery-select">' . esc_html__( 'Choose images', 'lux-portfolio' ) . '</button> <button type="button" class="button-link lux-gallery-clear">' . esc_html__( 'Clear', 'lux-portfolio' ) . '</button></p></div>';
		} elseif ( 'icon' === $type ) {
			$cur = luxport_icon_key( $value, 'code' );
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '">';
			foreach ( luxport_service_icon_choices() as $k => $name ) {
				echo '<option value="' . esc_attr( $k ) . '" ' . selected( $cur, $k, false ) . '>' . esc_html( $name ) . '</option>';
			}
			echo '</select> <span class="lux-icon-preview" style="display:inline-block;width:22px;height:22px;vertical-align:middle;color:#a855f7">' . luxport_svg( $cur ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup.
		} elseif ( 'checkbox' === $type ) {
			echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="1" ' . checked( '1', $value, false ) . '>';
		} elseif ( 'html' === $type ) {
			echo '<textarea class="large-text code lux-html-field" rows="16" spellcheck="false" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" placeholder="&lt;section class=&quot;lux lux-bleed&quot;&gt; … &lt;/section&gt;">' . esc_textarea( $value ) . '</textarea>';
			if ( ! current_user_can( 'unfiltered_html' ) ) {
				echo '<p class="description" style="color:#b32d2e">' . esc_html__( 'Your account cannot save scripts or some HTML; an administrator account is needed for the full code (including the schema <script>).', 'lux-portfolio' ) . '</p>';
			}
		} elseif ( 'textarea' === $type ) {
			echo '<textarea class="large-text" rows="5" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			$t = 'url' === $type ? 'url' : 'text';
			echo '<input type="' . esc_attr( $t ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
	if ( ! empty( $box['help'] ) ) {
		echo '<p class="description">' . esc_html( $box['help'] ) . '</p>';
	}
}

function luxport_save_meta( $post_id, $post ) {
	$fields = array();
	foreach ( luxport_meta_schema() as $key => $box ) {
		$type = isset( $box['post_type'] ) ? $box['post_type'] : $key;
		if ( $type === $post->post_type ) {
			$fields = array_merge( $fields, $box['fields'] );
		}
	}
	if ( ! $fields ) {
		return;
	}
	if ( ! isset( $_POST['luxport_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['luxport_meta_nonce'] ) ), 'luxport_save_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( $fields as $key => $field ) {
		$type = $field[1];
		$raw  = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised below per type.
		if ( 'checkbox' === $type ) {
			$val = $raw ? '1' : '';
		} elseif ( 'gallery' === $type ) {
			$val = implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
		} elseif ( 'html' === $type ) {
			// Administrators may save any HTML (incl. the JSON-LD <script>); others get the post-content filter.
			$val = current_user_can( 'unfiltered_html' ) ? trim( (string) $raw ) : trim( wp_kses_post( $raw ) );
			if ( '' === $val ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, wp_slash( $val ) ); // keep backslashes intact.
			}
			continue;
		} elseif ( 'url' === $type ) {
			$val = esc_url_raw( $raw );
		} elseif ( 'textarea' === $type ) {
			$val = sanitize_textarea_field( $raw );
		} else {
			$val = sanitize_text_field( $raw );
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $val );
		}
	}
}
add_action( 'save_post', 'luxport_save_meta', 10, 2 );

function luxport_render_inquiry_box( $post ) {
	$rows = array(
		'Email'    => get_post_meta( $post->ID, '_luxport_email', true ),
		'WhatsApp' => get_post_meta( $post->ID, '_luxport_phone', true ),
		'Service'  => get_post_meta( $post->ID, '_luxport_service', true ),
		'Budget'   => get_post_meta( $post->ID, '_luxport_budget', true ),
	);
	echo '<ul>';
	foreach ( $rows as $label => $val ) {
		if ( ! $val ) {
			continue;
		}
		if ( 'Email' === $label ) {
			$val_html = '<a href="mailto:' . esc_attr( $val ) . '">' . esc_html( $val ) . '</a>';
		} elseif ( 'WhatsApp' === $label ) {
			$val_html = '<a href="' . esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $val ) ) . '" target="_blank" rel="noopener">' . esc_html( $val ) . '</a>';
		} else {
			$val_html = esc_html( $val );
		}
		echo '<li><strong>' . esc_html( $label ) . ':</strong> ' . $val_html . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</ul>';
}

function luxport_render_faq_help() {
	echo '<p>' . esc_html__( 'Write the answer in the editor. It is shown on the page and added to the FAQPage schema automatically.', 'lux-portfolio' ) . '</p>';
	echo '<ul style="list-style:disc;padding-left:18px">';
	echo '<li>' . esc_html__( 'Phrase the question the way people would ask an AI assistant.', 'lux-portfolio' ) . '</li>';
	echo '<li>' . esc_html__( 'Answer in the first sentence, then add detail (2–4 sentences).', 'lux-portfolio' ) . '</li>';
	echo '<li>' . esc_html__( 'Use the full name and real facts (places, platforms, numbers).', 'lux-portfolio' ) . '</li>';
	echo '<li>' . esc_html__( '"Order" in Page Attributes sorts the questions.', 'lux-portfolio' ) . '</li>';
	echo '</ul>';
	echo '<p><strong>' . esc_html__( 'Auto-filled placeholders', 'lux-portfolio' ) . '</strong><br>' . esc_html__( 'These are replaced on the page with your current data, so answers stay up to date:', 'lux-portfolio' ) . '</p>';
	echo '<p><code>{name}</code> <code>{nickname}</code> <code>{job}</code> <code>{location}</code> <code>{employer}</code> <code>{school}</code> <code>{projects}</code> <code>{services}</code></p>';
	echo '<p class="description">' . esc_html__( 'Edit their values under Lux Portfolio → Profile & Settings → SEO & GEO schema (projects and services come from their own lists).', 'lux-portfolio' ) . '</p>';
}
