<?php
/**
 * Sample content created once on activation, so a fresh install shows every section.
 * It is neutral placeholder text: edit or delete it in WordPress afterwards.
 * Nothing is ever created twice, and nothing you already have is touched.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUXPORT_WEBDEV_TEXT', 'Fast, responsive websites and online stores, or custom web apps, built with the technology that fits your business.' );
define( 'LUXPORT_WEBDEV_FEATURES', "Custom design & build\nCompany websites & landing pages\nOnline stores & product catalogues\nCustom features & integrations\nMobile-first and fast-loading" );

function luxport_seed_content() {
	if ( get_option( 'luxport_seeded' ) ) {
		return;
	}

	$lang = luxport_seed_lang();
	$sets = array(
		'luxport_experience' => luxport_experience_list( $lang ),
		'luxport_service'    => luxport_service_list( $lang ),
	);

	foreach ( $sets as $type => $items ) {
		$existing = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'lang' => '' ) );
		if ( $existing ) {
			continue; // never duplicate content the user already has.
		}
		foreach ( $items as $item ) {
			$id = wp_insert_post(
				array(
					'post_type'    => $type,
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_content' => $item['content'],
					'menu_order'   => $item['order'],
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				foreach ( $item['meta'] as $k => $v ) {
					update_post_meta( $id, $k, $v );
				}
			}
		}
	}

	update_option( 'luxport_seeded', 1 );
	luxport_seed_projects();
	luxport_seed_faqs();
	if ( function_exists( 'luxport_seed_service_pages' ) ) {
		luxport_seed_service_pages();
	}
}

/** Language used for the sample content of a fresh install. */
function luxport_seed_lang() {
	return ( ! luxport_has_polylang() && 'id' === luxport_default_lang() ) ? 'id' : 'en';
}

/** One sample job, to show how the Experience timeline looks. */
function luxport_experience_list( $lang = 'en' ) {
	if ( 'id' === $lang ) {
		return array(
			array(
				'title'   => 'Web Developer',
				'order'   => 1,
				'content' => "<ul>\n<li>Tulis apa yang Anda kerjakan di posisi ini, satu poin per baris.</li>\n<li>Sebutkan proyek, teknologi, atau hasil yang paling Anda banggakan.</li>\n</ul>",
				'meta'    => array(
					'_luxport_company'  => 'Nama Perusahaan',
					'_luxport_type'     => 'Penuh waktu',
					'_luxport_location' => 'Kota, Negara · Remote',
					'_luxport_start'    => 'Jan 2024',
					'_luxport_current'  => '1',
					'_luxport_skills'   => 'HTML, CSS, JavaScript, WordPress',
				),
			),
		);
	}
	return array(
		array(
			'title'   => 'Web Developer',
			'order'   => 1,
			'content' => "<ul>\n<li>Describe what you did in this role, one point per line.</li>\n<li>Mention the projects, technologies or results you are most proud of.</li>\n</ul>",
			'meta'    => array(
				'_luxport_company'  => 'Company Name',
				'_luxport_type'     => 'Full-time',
				'_luxport_location' => 'City, Country · Remote',
				'_luxport_start'    => 'Jan 2024',
				'_luxport_current'  => '1',
				'_luxport_skills'   => 'HTML, CSS, JavaScript, WordPress',
			),
		),
	);
}

function luxport_service_list( $lang = 'en' ) {
	if ( 'id' === $lang ) {
		return array(
			array(
				'title'   => 'Pengembangan Website',
				'order'   => 1,
				'content' => 'Website dan toko online yang cepat dan responsif, atau aplikasi web kustom, dibangun dengan teknologi yang paling cocok untuk bisnis Anda.',
				'meta'    => array(
					'_luxport_icon'     => 'code',
					'_luxport_features' => "Desain & pembuatan kustom\nWebsite perusahaan & landing page\nToko online & katalog produk\nFitur & integrasi kustom\nMobile-first dan cepat diakses",
				),
			),
			array(
				'title'   => 'Optimasi SEO & GEO',
				'order'   => 2,
				'content' => 'Mudah ditemukan di Google dan di jawaban AI seperti ChatGPT, Gemini, dan Perplexity.',
				'meta'    => array(
					'_luxport_icon'     => 'search',
					'_luxport_featured' => '1',
					'_luxport_features' => "Audit SEO teknis & on-page\nMeta title, deskripsi & struktur situs\nFAQ & schema markup untuk pencarian AI\nLaporan progres bulanan",
				),
			),
			array(
				'title'   => 'Digital Marketing',
				'order'   => 3,
				'content' => 'Kampanye Google Ads dan Meta Ads, didukung landing page dan tracking, yang mengubah pengunjung menjadi prospek dan penjualan.',
				'meta'    => array(
					'_luxport_icon'     => 'chart',
					'_luxport_features' => "Setup Google Ads & Meta Ads\nTracking konversi (GA4)\nLanding page yang menghasilkan konversi\nOptimasi berkelanjutan",
				),
			),
			array(
				'title'   => 'Perawatan & Keamanan Website',
				'order'   => 4,
				'content' => 'Migrasi, domain, email bisnis, update, dan pembersihan website yang terkena hack.',
				'meta'    => array(
					'_luxport_icon'     => 'shield',
					'_luxport_features' => "Migrasi website & domain\nEmail bisnis (MX, SPF, DKIM, DMARC)\nPembersihan malware & hardening\nUpdate & backup",
				),
			),
		);
	}
	return array(
		array(
			'title'   => 'Web Development',
			'order'   => 1,
			'content' => LUXPORT_WEBDEV_TEXT,
			'meta'    => array(
				'_luxport_icon'     => 'code',
				'_luxport_features' => LUXPORT_WEBDEV_FEATURES,
			),
		),
		array(
			'title'   => 'SEO & GEO Optimization',
			'order'   => 2,
			'content' => 'Get found on Google and in AI answers like ChatGPT, Gemini and Perplexity.',
			'meta'    => array(
				'_luxport_icon'     => 'search',
				'_luxport_featured' => '1',
				'_luxport_features' => "Technical & on-page SEO audit\nMeta titles, descriptions & site structure\nFAQ & schema markup for AI search\nMonthly progress report",
			),
		),
		array(
			'title'   => 'Digital Marketing',
			'order'   => 3,
			'content' => 'Google and Meta Ads campaigns, backed by landing pages and tracking, that turn visitors into leads and sales.',
			'meta'    => array(
				'_luxport_icon'     => 'chart',
				'_luxport_features' => "Google Ads & Meta Ads setup\nConversion tracking (GA4)\nHigh-converting landing pages\nOngoing optimisation",
			),
		),
		array(
			'title'   => 'Website Care & Security',
			'order'   => 4,
			'content' => 'Migrations, domains, business email, updates and hacked-site clean-up.',
			'meta'    => array(
				'_luxport_icon'     => 'shield',
				'_luxport_features' => "Website & domain migration\nBusiness email (MX, SPF, DKIM, DMARC)\nMalware clean-up & hardening\nUpdates & backups",
			),
		),
	);
}

/**
 * Sample FAQ. {tokens} are filled from Profile & Settings, Projects and Services when the page
 * is shown: {name}, {nickname}, {job}, {location}, {employer}, {services}, {projects}.
 */
function luxport_faq_list( $lang = 'en' ) {
	if ( 'id' === $lang ) {
		return luxport_faq_list_id();
	}
	return array(
		array( 'Who is {name}?', '{name} is a {job}. Replace this answer with a short introduction that still makes sense when it is quoted on its own.' ),
		array( 'What services does {nickname} offer?', '{nickname} offers {services}. You can request any of them through the contact form.' ),
		array( 'How do I start a project?', 'Send a message through the contact form or WhatsApp with what you need, and you will get a reply with the next steps.' ),
	);
}

function luxport_faq_list_id() {
	return array(
		array( 'Siapa {name}?', '{name} adalah {job}. Ganti jawaban ini dengan perkenalan singkat yang tetap jelas saat dikutip sendiri.' ),
		array( 'Layanan apa saja yang ditawarkan {nickname}?', '{nickname} menawarkan {services}. Anda bisa meminta layanan apa pun melalui formulir kontak.' ),
		array( 'Bagaimana cara memulai proyek?', 'Kirim pesan melalui formulir kontak atau WhatsApp tentang kebutuhan Anda, dan Anda akan mendapat balasan berisi langkah berikutnya.' ),
	);
}

function luxport_faq_items( $lang = 'en' ) {
	$out = array();
	foreach ( luxport_faq_list( $lang ) as $i => $f ) {
		$out[] = array( 'title' => $f[0], 'content' => $f[1], 'order' => $i + 1, 'meta' => array() );
	}
	return $out;
}

function luxport_seed_faqs() {
	$existing = get_posts( array( 'post_type' => 'luxport_faq', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'lang' => '' ) );
	if ( $existing ) {
		return;
	}
	foreach ( luxport_faq_list( luxport_seed_lang() ) as $i => $f ) {
		wp_insert_post(
			array(
				'post_type'    => 'luxport_faq',
				'post_status'  => 'publish',
				'post_title'   => $f[0],
				'post_content' => $f[1],
				'menu_order'   => $i + 1,
			)
		);
	}
}

/**
 * One sample project. Columns: title, link, (unused), client/industry, description, tags,
 * SEO title, SEO description, then the same four in Indonesian.
 */
function luxport_project_list() {
	return array(
		array( 'Sample Project', 'https://example.com', '', 'Online store', 'Describe the project in one or two sentences: who it is for and what you built.', 'WordPress, WooCommerce', '', '', 'Toko online', 'Jelaskan proyek ini dalam satu atau dua kalimat: untuk siapa dan apa yang Anda bangun.', '', '' ),
	);
}

/** Adds the sample project once (matched by its link). Add your own Featured Image afterwards. */
function luxport_seed_projects() {
	$existing_urls = array();
	foreach ( get_posts( array( 'post_type' => 'luxport_project', 'post_status' => 'any', 'posts_per_page' => -1, 'lang' => '', 'fields' => 'ids' ) ) as $pid ) {
		$existing_urls[] = untrailingslashit( (string) get_post_meta( $pid, '_luxport_url', true ) );
	}
	foreach ( luxport_project_list() as $i => $p ) {
		list( $title, $url, , $client, $desc, $tags ) = $p;
		if ( 'id' === luxport_seed_lang() && ! empty( $p[9] ) ) {
			$client = $p[8];
			$desc   = $p[9];
		}
		if ( in_array( untrailingslashit( $url ), $existing_urls, true ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'luxport_project',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $desc,
				'menu_order'   => $i + 1,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_luxport_url', $url );
		update_post_meta( $id, '_luxport_client', $client );
		update_post_meta( $id, '_luxport_tags', $tags );
	}
}

/** Runs the upgrade steps of each new version once (admins only). */
function luxport_maybe_upgrade() {
	$from = get_option( 'luxport_version', '1.0.0' );
	if ( ! current_user_can( 'manage_options' ) || version_compare( $from, LUXPORT_VERSION, '>=' ) ) {
		return;
	}
	// 1.17.0 — emoji icons become SVG icon names.
	if ( version_compare( $from, '1.17.0', '<' ) ) {
		$svcs = get_posts( array( 'post_type' => 'luxport_service', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '', 'suppress_filters' => true ) );
		foreach ( $svcs as $sid ) {
			$old = (string) get_post_meta( $sid, '_luxport_icon', true );
			$new = luxport_icon_key( $old, 'code' );
			if ( $old !== $new ) {
				update_post_meta( $sid, '_luxport_icon', $new );
			}
		}
	}
	update_option( 'luxport_flush_rewrites', 1 );
	update_option( 'luxport_version', LUXPORT_VERSION );
}
add_action( 'admin_init', 'luxport_maybe_upgrade' );
