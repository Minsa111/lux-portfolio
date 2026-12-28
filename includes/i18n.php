<?php
/**
 * Languages (Polylang): Bahasa Indonesia by default, English as the alternative.
 *
 * - Profile & Settings keep one set of texts per language ("luxport_settings" for the
 *   default language, "luxport_settings_{slug}" for the others). Photos, links,
 *   numbers and switches are shared.
 * - Experience, Projects, Services and FAQ are translatable post types.
 * - When Polylang has both Indonesian (id) and English (en), the existing English
 *   content is tagged English and an Indonesian translation is created once.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function luxport_has_polylang() {
	return function_exists( 'pll_current_language' ) && function_exists( 'pll_default_language' );
}

/** Language of the page being shown: "id" or "en". */
function luxport_lang() {
	// Set while rendering a specific post in its own language (e.g. the Yoast helper endpoint).
	if ( ! empty( $GLOBALS['luxport_force_lang'] ) ) {
		return (string) $GLOBALS['luxport_force_lang'];
	}
	if ( luxport_has_polylang() ) {
		$l = pll_current_language( 'slug' );
		if ( $l ) {
			return $l;
		}
		$d = pll_default_language( 'slug' );
		if ( $d ) {
			return $d;
		}
	}
	return 0 === strpos( get_locale(), 'id' ) ? 'id' : 'en';
}

/** Language stored in the main "luxport_settings" option. */
function luxport_default_lang() {
	if ( luxport_has_polylang() ) {
		$d = pll_default_language( 'slug' );
		if ( $d ) {
			return $d;
		}
	}
	return 0 === strpos( get_locale(), 'id' ) ? 'id' : 'en';
}

/** All languages the settings page offers tabs for. */
function luxport_languages() {
	if ( function_exists( 'pll_languages_list' ) ) {
		$list = pll_languages_list( array( 'fields' => 'slug' ) );
		if ( $list ) {
			return $list;
		}
	}
	return array( luxport_default_lang() );
}

/** Text settings that are shared by all languages (names, numbers in text fields, etc.). */
function luxport_shared_text_keys() {
	return array( 'brand_name', 'brand_accent', 'whatsapp', 'person_name', 'person_alt', 'person_country', 'header_cta_url', 'linkedin_user', 'github_user', 'instagram_user', 'other_user' );
}

function luxport_is_translatable( $key, $type ) {
	return in_array( $type, array( 'text', 'textarea' ), true ) && ! in_array( $key, luxport_shared_text_keys(), true );
}

/** Indonesian versions of the default texts. */
function luxport_defaults_id() {
	return array(
		'header_cta'        => 'Hubungi saya',
		'hero_tag'          => 'Terbuka untuk proyek baru · Remote',
		'hero_greeting'     => 'Halo, saya Nama Anda.',
		'hero_line'         => 'Saya membangun',
		'hero_highlight'    => 'website yang menjual & ranking.',
		'hero_intro'        => 'Web developer yang membangun website, toko online, dan aplikasi web yang cepat dan mudah dikelola — lengkap dengan SEO agar bisnis Anda ditemukan di Google dan AI.',
		'hero_btn1'         => 'Lihat portofolio',
		'hero_btn2'         => 'Hubungi saya',
		'chip1_label'       => '',
		'chip2_label'       => '',
		'about_eyebrow'     => 'Tentang saya',
		'about_title'       => 'Kode bertemu',
		'about_highlight'   => 'marketing',
		'about_text'        => "Tulis beberapa kalimat tentang diri Anda: siapa Anda, apa yang Anda kerjakan, dan untuk siapa.\n\nTambahkan paragraf kedua tentang cara Anda bekerja, tools yang Anda gunakan, atau hal yang Anda banggakan.",
		'skills'            => 'HTML, CSS, JavaScript, PHP, WordPress, SEO',
		'stat1_label'       => '',
		'stat2_label'       => '',
		'stat3_label'       => '',
		'exp_nav'           => 'Pengalaman',
		'exp_eyebrow'       => 'Karier',
		'exp_title'         => 'Tempat saya',
		'exp_highlight'     => 'bekerja',
		'exp_lead'          => 'Tempat saya bekerja dan apa yang saya kerjakan di sana.',
		'edu_school'        => '',
		'edu_degree'        => '',
		'edu_note'          => '',
		'certs'             => '',
		'work_nav'          => 'Portofolio',
		'work_eyebrow'      => 'Karya pilihan',
		'work_title'        => 'Proyek',
		'work_highlight'    => 'terbaru',
		'work_lead'         => 'Pilihan website dan aplikasi yang saya bangun.',
		'cs_label'          => 'Studi kasus',
		'cs_cta'            => 'Mulai proyek serupa',
		'cs_more'           => 'Proyek lainnya',
		'svc_nav'           => 'Layanan',
		'svc_eyebrow'       => 'Yang saya tawarkan',
		'svc_title'         => 'Layanan untuk',
		'svc_highlight'     => 'mengembangkan bisnis Anda',
		'svc_lead'          => 'Dari website baru hingga ranking di Google dan iklan berbayar — pilih yang Anda butuhkan dan saya kirimkan penawaran.',
		'svc_button'        => 'Minta layanan ini',
		'faq_title'         => 'Pertanyaan seputar',
		'faq_highlight'     => 'bekerja dengan saya',
		'faq_lead'          => 'Jawaban singkat tentang siapa saya, apa yang saya kerjakan, dan cara bekerja sama.',
		'posts_eyebrow'     => 'Blog',
		'posts_title'       => 'Artikel',
		'posts_highlight'   => 'terbaru',
		'posts_lead'        => 'Tips praktis soal website dan SEO untuk pemilik usaha.',
		'posts_button'      => 'Lihat semua artikel',
		'contact_nav'       => 'Kontak',
		'contact_eyebrow'   => 'Hubungi saya',
		'contact_title'     => 'Mari bangun sesuatu yang',
		'contact_highlight' => 'luar biasa',
		'contact_lead'      => 'Ceritakan proyek Anda dan saya akan membalas dalam 24 jam.',
		'whatsapp_message'  => 'Halo! Saya melihat portofolio Anda dan ingin mendiskusikan sebuah proyek.',
		'budget_options'    => "Di bawah Rp1.000.000\nRp1.000.000 – Rp3.000.000\nRp3.000.000 – Rp7.000.000\nRp7.000.000+\nBelum tahu",
		'form_success'      => 'Terima kasih! Permintaan Anda sudah terkirim — saya akan segera menghubungi Anda.',
		'person_location'   => '',
		'person_job'        => 'Web Developer',
		'person_region'     => '',
		'person_desc'       => '',
		'footer_text'       => '© {year} — Hak cipta dilindungi',
		'ap_eyebrow'        => 'Tentang',
		'ap_title'          => 'Halo, saya',
		'ap_lead'           => 'Software developer yang membangun website, toko online, dan aplikasi web — dan memastikan semuanya mudah ditemukan di Google maupun jawaban AI.',
		'ap_story_title'    => 'Cerita',
		'ap_story_glow'     => 'saya',
		'ap_story'          => '',
		'about_more'        => 'Selengkapnya tentang saya',
		'ap_cta_title'      => 'Ingin',
		'ap_cta_highlight'  => 'bekerja sama?',
		'ap_cta_lead'       => 'Ceritakan proyek Anda dan saya akan membalas dalam 24 jam.',
		'ap_cta_btn'        => 'Hubungi saya',
		'ap_work_btn'       => 'Lihat portofolio',
		'cv_label'          => 'Unduh CV',
		'e404_eyebrow'      => 'Error 404',
		'e404_title'        => 'Halaman ini',
		'e404_highlight'    => 'tidak ditemukan',
		'e404_lead'         => 'Halaman yang Anda cari tidak ada atau sudah dipindahkan. Coba salah satu tautan di bawah, atau hubungi saya dan saya bantu menemukannya.',
		'e404_suggest'      => 'Mungkin Anda mencari',
		'cp_eyebrow'        => 'Kontak',
		'cp_title'          => 'Mari bicarakan',
		'cp_highlight'      => 'proyek Anda',
		'cp_lead'           => 'Butuh website baru, toko online, aplikasi web, atau ranking yang lebih baik di Google dan AI? Ceritakan rencana Anda dan saya akan membalas dalam 24 jam.',
		'cp_form_title'     => 'Minta penawaran',
		'cp_note'           => 'Biasanya membalas dalam 24 jam',
		'svp_hub_url'       => '/layanan/',
		'svp_eyebrow'       => 'Layanan',
		'svp_title'         => 'Jasa pembuatan website, SEO &',
		'svp_highlight'     => 'digital marketing',
		'svp_lead'          => 'Jasa pembuatan website dan SEO untuk bisnis Anda: dari website dan toko online yang cepat, ranking di Google, iklan yang menghasilkan prospek, sampai website yang tetap aman.',
		'svp_cards_title'   => 'Layanan jasa pembuatan website dan SEO',
		'loc_hub_url'       => '/area-layanan/',
		'loc_eyebrow'       => 'Area layanan',
		'loc_title'         => 'Jasa pembuatan website untuk bisnis di',
		'loc_highlight'     => 'kota Anda',
		'loc_lead'          => 'Saya menyediakan jasa pembuatan website untuk bisnis di area berikut: website company profile, toko online, dan SEO, semuanya dikerjakan online. Pilih kota Anda untuk melihat bagaimana saya bisa membantu.',
		'loc_region_h2'     => 'Jasa pembuatan website di %s',
		'loc_steps_title'   => 'Cara kerja jarak jauh',
		'loc_steps'         => "Konsultasi & penawaran | Ceritakan bisnis Anda lewat WhatsApp atau video call, lalu terima rencana dan harga yang jelas.\nPengerjaan & revisi | Pantau progres lewat link preview dan kirim masukan dari mana saja di setiap tahap.\nLaunch & SEO lokal | Website online dengan SEO yang sudah diatur, dan saya bantu hubungkan Google Business Profile agar pelanggan di sekitar Anda menemukan bisnis Anda.",
		'loc_faq'           => "Apakah harus bertemu langsung? | Tidak. Semua proses berjalan lewat WhatsApp, email, dan video call, jadi kita bisa bekerja sama dari mana saja tanpa perlu jadwal bertemu.\nBerapa lama pembuatan website? | Website company profile biasanya selesai dalam 1–2 minggu dan toko online 2–4 minggu, tergantung jumlah halaman dan kesiapan konten.\nApakah bisa melayani kota di luar daftar? | Bisa. Karena semua proyek berjalan online, saya melayani bisnis di seluruh Indonesia bahkan luar negeri. Kota dalam daftar hanyalah tempat sebagian besar klien saya berada.",
		'footer_about'      => 'Web developer yang membangun website, toko online, dan aplikasi web yang cepat, lengkap dengan SEO agar mudah ditemukan.',
	);
}

/**
 * Texts the user had already customised in English, with their Indonesian version
 * (used once when Polylang is set up, so existing edits get translated too).
 */
function luxport_known_custom_translations() {
	return array(
		"Under Rp.1.000.000\nRp.1.000.000 – Rp.3.000.000\nRp.3.000.000 – Rp.7.000.000\nRp.7.000.000+\nNot sure yet"
			=> "Di bawah Rp.1.000.000\nRp.1.000.000 – Rp.3.000.000\nRp.3.000.000 – Rp.7.000.000\nRp.7.000.000+\nBelum tahu",
	);
}

/** Front-end interface strings (buttons, form labels, headings). */
function luxport_t( $text ) {
	static $id = array(
		'%s screenshot'                => 'Tangkapan layar %s',
		'Download CV'                  => 'Unduh CV',
		'%s website homepage'          => 'Halaman utama website %s',
		'About'                        => 'Tentang',
		'Budget'                       => 'Budget',
		'Built with'                   => 'Teknologi',
		'Certifications'               => 'Sertifikasi',
		'Clean version'                => 'Versi bersih',
		'Full version'                 => 'Versi penuh',
		'Switch to a clean, simple design' => 'Ganti ke tampilan bersih dan simpel',
		'Switch back to the full design' => 'Kembali ke tampilan penuh',
		'I like bold designs, but if this one feels a bit too “AI” to you, there’s a clean, no-effects version.' => 'Saya suka desain yang berani, tapi kalau tampilan ini terasa terlalu “AI”, ada versi bersih tanpa efek.',
		'Show clean version'           => 'Lihat versi bersih',
		'Keep this'                    => 'Tetap begini',
		'Close'                        => 'Tutup',
		'Education'                    => 'Pendidikan',
		'Email'                        => 'Email',
		'Gallery'                      => 'Galeri',
		'Industry'                     => 'Industri',
		'Web Developer & SEO Services in %s' => 'Jasa Pembuatan Website & SEO di %s',
		'100% online' => '100% online',
		'Get a quote' => 'Minta penawaran',
		'Every project runs online: WhatsApp, email and video calls. No meetings needed.' => 'Semua proyek berjalan online: WhatsApp, email, dan video call. Tanpa perlu bertemu langsung.',
		'Business in %s' => 'Bisnis di %s',
		'Websites made for' => 'Website yang dibuat untuk',
		'businesses in %s' => 'bisnis di %s',
		'Also serving' => 'Juga melayani',
		'How we work' => 'Cara kerja',
		'Fully online,' => 'Sepenuhnya online,',
		'from first chat to launch' => 'dari konsultasi sampai launch',
		'Chat' => 'Konsultasi',
		'Tell me about your business on WhatsApp or a video call.' => 'Ceritakan bisnis Anda lewat WhatsApp atau video call.',
		'Plan & quote' => 'Rencana & penawaran',
		'You get a clear plan, timeline and price before any work starts.' => 'Anda menerima rencana, jadwal, dan harga yang jelas sebelum pekerjaan dimulai.',
		'Build & review' => 'Pengerjaan & review',
		'Follow the work on a preview link and send feedback at every stage.' => 'Pantau pengerjaan lewat link preview dan beri masukan di setiap tahap.',
		'Launch & support' => 'Launch & dukungan',
		'Your site goes live with SEO set up, and I show you how to manage it.' => 'Website online lengkap dengan SEO, dan saya tunjukkan cara mengelolanya.',
		'Selected work' => 'Proyek pilihan',
		'Projects that fit' => 'Proyek yang relevan untuk',
		'Questions from' => 'Pertanyaan dari',
		'Start your project' => 'Mulai proyek Anda',
		'Tell me about' => 'Ceritakan',
		'your project' => 'proyek Anda',
		'I usually reply within 24 hours.' => 'Biasanya saya membalas dalam 24 jam.',
		'Other service areas' => 'Area layanan lainnya',
		'View page' => 'Lihat halaman',
		'Not on the list?' => 'Kota Anda tidak ada?',
		'Frequently asked' => 'Pertanyaan yang',
		'questions' => 'sering diajukan',
		'Let\'s talk anyway' => 'Tetap bisa kita diskusikan',
		'Because every project runs online, I can work with businesses anywhere in Indonesia and abroad.' => 'Karena semua proyek berjalan online, saya bisa bekerja sama dengan bisnis di mana pun di Indonesia maupun luar negeri.',
		'Hi %1$s, I have a business in %2$s and would like to talk about a website.' => 'Halo %1$s, saya punya usaha di %2$s dan ingin konsultasi soal website.',
		'Hi, I have a business in %s and would like to talk about a website.' => 'Halo, saya punya usaha di %s dan ingin konsultasi soal website.',
		'Online (WhatsApp, email and video calls)' => 'Online (WhatsApp, email, dan video call)',
		'For businesses in %1$s, the services most often needed are %2$s.' => 'Untuk bisnis di %1$s, layanan yang paling sering dibutuhkan adalah %2$s.',
		'Learn more' => 'Pelajari layanan',
		'Hi %1$s, I am interested in your %2$s service.' => 'Halo %1$s, saya tertarik dengan layanan %2$s.',
		'Hi, I am interested in your %s service.' => 'Halo, saya tertarik dengan layanan %s.',
		'What is included' => 'Yang Anda dapatkan',
		'Everything you need,' => 'Semua yang Anda butuhkan,',
		'in one place' => 'dalam satu layanan',
		'Tools & platforms' => 'Tools & platform',
		'Who it is for' => 'Cocok untuk siapa',
		'A good fit for' => 'Cocok untuk',
		'businesses like yours' => 'bisnis seperti Anda',
		'Recent projects' => 'Proyek terbaru',
		'Questions about' => 'Pertanyaan seputar',
		'Service areas' => 'Area layanan',
		'%s for businesses in' => '%s untuk bisnis di',
		'Other services' => 'Layanan lainnya',
		'Main menu'                    => 'Menu utama',
		'View all projects'            => 'Lihat semua proyek',
		'View all services'            => 'Lihat semua layanan',
		'Services'                     => 'Layanan',
		'Featured projects'            => 'Proyek pilihan',
		'More screens'                 => 'Tampilan lainnya',
		'Open menu'                    => 'Buka menu',
		'Please fill in your name, a valid email and a message.' => 'Mohon isi nama, email yang valid, dan pesan Anda.',
		'Popular'                      => 'Populer',
		'Present'                      => 'Sekarang',
		'Read case study'              => 'Baca studi kasus',
		'Results'                      => 'Hasil',
		'Role'                         => 'Peran',
		'See all projects'             => 'Lihat semua proyek',
		'Send request'                 => 'Kirim permintaan',
		'Service'                      => 'Layanan',
		'Something else'               => 'Lainnya',
		'Tell me about your project'   => 'Ceritakan proyek Anda',
		'The challenge'                => 'Tantangan',
		'The form expired — please try again.' => 'Formulir kedaluwarsa — silakan coba lagi.',
		'The outcome'                  => 'Hasil yang dicapai',
		'The solution'                 => 'Solusi',
		'Timeline'                     => 'Durasi',
		'Too many requests — please wait a few minutes or message me on WhatsApp.' => 'Terlalu banyak permintaan — tunggu beberapa menit atau hubungi saya via WhatsApp.',
		'Visit live site'              => 'Kunjungi website',
		'What I did'                   => 'Yang saya kerjakan',
		'What the client needed'       => 'Kebutuhan klien',
		'WhatsApp (optional)'          => 'WhatsApp (opsional)',
		'Year'                         => 'Tahun',
		'Your name'                    => 'Nama Anda',
		'and'                          => 'dan',
		'Language'                     => 'Bahasa',
		'Menu'                         => 'Menu',
		'Footer menu'                  => 'Menu footer',
		'Location'                     => 'Lokasi',
		'Back to top'                  => 'Kembali ke atas',
		'Home'                         => 'Beranda',
		'Back to home'                 => 'Kembali ke beranda',
		'See my work'                  => 'Lihat portofolio',
		'Contact me'                   => 'Hubungi saya',
		'About me'                     => 'Tentang saya',
		'Portfolio'                    => 'Portofolio',
		'Chat on WhatsApp'             => 'Chat via WhatsApp',
		'Send an email'                => 'Kirim email',
		'Social media'                 => 'Media sosial',
	);
	return ( 'id' === luxport_lang() && isset( $id[ $text ] ) ) ? $id[ $text ] : $text;
}

/** Strings for lux.js. */
function luxport_js_strings() {
	$id = 'id' === luxport_lang();
	return array(
		'more'      => $id ? 'Lihat %d lagi' : 'Show %d more',
		'less'      => $id ? 'Tutup' : 'Show less',
		'openMenu'  => $id ? 'Buka menu' : 'Open menu',
		'closeMenu' => $id ? 'Tutup menu' : 'Close menu',
	);
}

/** One @id for the person on every page and in every language. */
function luxport_person_id() {
	return untrailingslashit( (string) get_option( 'home' ) ) . '/#person';
}

/* ---------- Polylang integration ---------- */

/** Make Experience, Projects, Services and FAQ translatable (hidden from Polylang's list because it's automatic). */
function luxport_pll_post_types( $post_types, $is_settings ) {
	$ours = array( 'luxport_experience', 'luxport_project', 'luxport_service', 'luxport_faq', 'luxport_location' );
	foreach ( $ours as $t ) {
		if ( $is_settings ) {
			unset( $post_types[ $t ] );
		} else {
			$post_types[ $t ] = $t;
		}
	}
	return $post_types;
}
add_filter( 'pll_get_post_types', 'luxport_pll_post_types', 10, 2 );

/** Don't let Polylang copy translated texts between languages (links, images and gallery are fine to share). */
function luxport_pll_copy_metas( $metas ) {
	$own_language = array( '_luxport_company', '_luxport_location', '_luxport_type', '_luxport_start', '_luxport_end', '_luxport_skills', '_luxport_client', '_luxport_tags', '_luxport_role', '_luxport_duration', '_luxport_challenge', '_luxport_solution', '_luxport_results', '_luxport_quote', '_luxport_quote_by', '_luxport_features', '_luxport_price', '_yoast_wpseo_title', '_yoast_wpseo_metadesc', '_luxport_custom_html', '_luxport_loc_url', '_luxport_loc_province', '_luxport_loc_region', '_luxport_loc_h1', '_luxport_loc_card', '_luxport_loc_need', '_luxport_loc_local', '_luxport_loc_areas', '_luxport_loc_faq', '_luxport_svc_url', '_luxport_svc_h1', '_luxport_svc_anchor', '_luxport_svc_lead', '_luxport_svc_body', '_luxport_svc_who', '_luxport_svc_tech', '_luxport_svc_faq' );
	return array_values( array_diff( (array) $metas, $own_language ) );
}
add_filter( 'pll_copy_post_metas', 'luxport_pll_copy_metas' );

/** Language switcher items for the header (empty without Polylang). */
function luxport_language_links() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return array();
	}
	$raw = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0 ) );
	$out = array();
	foreach ( (array) $raw as $l ) {
		$out[] = array(
			'slug'    => $l['slug'],
			'label'   => strtoupper( $l['slug'] ),
			'name'    => $l['name'],
			'url'     => $l['url'],
			'current' => ! empty( $l['current_lang'] ),
		);
	}
	return count( $out ) > 1 ? $out : array();
}

/**
 * One-time setup once Polylang has Indonesian + English:
 * 1) settings: English texts move to the English tab, Indonesian becomes the default
 * 2) existing Experience / Projects / Services / FAQ are tagged English and get an
 *    Indonesian translation (from the built-in translations, or a copy to translate).
 */
function luxport_pll_setup() {
	if ( ! luxport_has_polylang() || ! function_exists( 'pll_set_post_language' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$langs = luxport_languages();
	if ( ! in_array( 'id', $langs, true ) || ! in_array( 'en', $langs, true ) || get_option( 'luxport_pll_done' ) ) {
		return;
	}
	$default = luxport_default_lang();
	$untranslated = array();

	// 1) Settings.
	$main    = get_option( 'luxport_settings', array() );
	$main    = is_array( $main ) ? $main : array();
	$en_def  = luxport_settings_defaults( 'en' );
	$id_def  = luxport_settings_defaults( 'id' );
	$custom  = luxport_known_custom_translations();
	$en_vals = array();
	$id_vals = array();
	foreach ( luxport_settings_schema() as $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			if ( ! luxport_is_translatable( $key, $field[1] ) ) {
				continue;
			}
			$current         = isset( $main[ $key ] ) ? $main[ $key ] : $en_def[ $key ];
			$en_vals[ $key ] = $current;
			$norm            = str_replace( "\r\n", "\n", (string) $current );
			if ( $norm === $en_def[ $key ] ) {
				$id_vals[ $key ] = $id_def[ $key ];
			} elseif ( isset( $custom[ $norm ] ) ) {
				$id_vals[ $key ] = $custom[ $norm ];
			} else {
				$id_vals[ $key ] = $current; // your own text — translate it on the Bahasa Indonesia tab.
				if ( '' !== trim( $norm ) && $norm !== $id_def[ $key ] ) {
					$untranslated[] = $field[0];
				}
			}
		}
	}
	if ( 'id' === $default ) {
		update_option( 'luxport_settings', array_merge( $main, $id_vals ) );
		update_option( 'luxport_settings_en', $en_vals );
	} else {
		update_option( 'luxport_settings_id', $id_vals );
	}

	// 2) Content.
	$id_items = array(
		'luxport_experience' => luxport_index_by_title( luxport_experience_list( 'en' ), luxport_experience_list( 'id' ) ),
		'luxport_service'    => luxport_index_by_title( luxport_service_list( 'en' ), luxport_service_list( 'id' ) ),
		'luxport_faq'        => luxport_index_by_title( luxport_faq_items( 'en' ), luxport_faq_items( 'id' ) ),
	);
	$projects_id = array();
	foreach ( luxport_project_list() as $row ) {
		$projects_id[ untrailingslashit( $row[1] ) ] = $row;
	}

	foreach ( array( 'luxport_experience', 'luxport_project', 'luxport_service', 'luxport_faq' ) as $type ) {
		$posts = get_posts( array( 'post_type' => $type, 'post_status' => array( 'publish', 'draft', 'private' ), 'posts_per_page' => -1, 'lang' => '', 'suppress_filters' => true ) );
		foreach ( $posts as $p ) {
			$tr = function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( $p->ID ) : array();
			if ( ! empty( $tr['id'] ) && ! empty( $tr['en'] ) ) {
				continue; // already done.
			}
			pll_set_post_language( $p->ID, 'en' );

			$new = array(
				'post_type'    => $type,
				'post_status'  => $p->post_status,
				'post_title'   => $p->post_title,
				'post_content' => $p->post_content,
				'menu_order'   => $p->menu_order,
			);
			$meta = array();
			foreach ( get_post_meta( $p->ID ) as $mk => $mv ) {
				if ( 0 === strpos( $mk, '_luxport_' ) || 0 === strpos( $mk, '_yoast_wpseo_' ) ) {
					$meta[ $mk ] = maybe_unserialize( $mv[0] );
				}
			}
			$found = false;
			if ( 'luxport_project' === $type ) {
				$u = untrailingslashit( (string) get_post_meta( $p->ID, '_luxport_url', true ) );
				if ( isset( $projects_id[ $u ] ) && ! empty( $projects_id[ $u ][9] ) ) {
					$row = $projects_id[ $u ];
					if ( trim( $p->post_content ) === $row[4] ) {
						$new['post_content'] = $row[9];
					}
					if ( (string) get_post_meta( $p->ID, '_luxport_client', true ) === $row[3] ) {
						$meta['_luxport_client'] = $row[8];
					}
					$meta['_luxport_tags']             = str_replace( 'Custom search', 'Pencarian kustom', (string) get_post_meta( $p->ID, '_luxport_tags', true ) );
					$meta['_yoast_wpseo_title']    = $row[10];
					$meta['_yoast_wpseo_metadesc'] = $row[11];
					$found                         = trim( $p->post_content ) === $row[4];
				}
			} elseif ( isset( $id_items[ $type ][ $p->post_title ] ) ) {
				$item                = $id_items[ $type ][ $p->post_title ];
				$new['post_title']   = $item['title'];
				$new['post_content'] = $item['content'];
				foreach ( $item['meta'] as $mk => $mv ) {
					$meta[ $mk ] = $mv;
				}
				$found = true;
			}
			if ( ! $found ) {
				$untranslated[] = get_post_type_object( $type )->labels->singular_name . ': ' . $p->post_title;
			}

			$new_id = wp_insert_post( $new );
			if ( ! $new_id || is_wp_error( $new_id ) ) {
				continue;
			}
			foreach ( $meta as $mk => $mv ) {
				update_post_meta( $new_id, $mk, $mv );
			}
			$thumb = get_post_thumbnail_id( $p->ID );
			if ( $thumb ) {
				set_post_thumbnail( $new_id, $thumb );
			}
			pll_set_post_language( $new_id, 'id' );
			pll_save_post_translations( array( 'en' => $p->ID, 'id' => $new_id ) );
		}
	}

	if ( function_exists( 'luxport_seed_service_pages' ) ) {
		luxport_seed_service_pages(); // Indonesian copies get the Indonesian service page text.
	}
	update_option( 'luxport_pll_done', 1 );
	update_option( 'luxport_pll_untranslated', array_values( array_unique( $untranslated ) ) );
	update_option( 'luxport_flush_rewrites', 1 );
}
add_action( 'admin_init', 'luxport_pll_setup', 20 );

/** title => item map, matching English and Indonesian lists by position. */
function luxport_index_by_title( $en, $id ) {
	$out = array();
	foreach ( $en as $i => $item ) {
		if ( isset( $id[ $i ] ) ) {
			$out[ $item['title'] ] = $id[ $i ];
		}
	}
	return $out;
}

/** Admin notices: what's missing for Polylang, and what still needs a human translation. */
function luxport_pll_notices() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( luxport_has_polylang() && ! get_option( 'luxport_pll_done' ) ) {
		$langs = luxport_languages();
		if ( ! in_array( 'id', $langs, true ) || ! in_array( 'en', $langs, true ) ) {
			echo '<div class="notice notice-info"><p><strong>Lux Portfolio:</strong> add <em>Bahasa Indonesia</em> (set as default) and <em>English</em> in Languages → Languages. The portfolio texts, experience, projects, services and FAQ will then be translated automatically.</p></div>';
		}
	}
	$todo = get_option( 'luxport_pll_untranslated' );
	if ( $todo && is_array( $todo ) ) {
		$screen = get_current_screen();
		if ( $screen && ( false !== strpos( $screen->id, 'lux' ) || 'dashboard' === $screen->id ) ) {
			echo '<div class="notice notice-warning is-dismissible"><p><strong>Lux Portfolio:</strong> these were your own texts, so the Indonesian version is still a copy of the English — please translate them:</p><ul style="list-style:disc;padding-left:20px">';
			foreach ( array_slice( $todo, 0, 30 ) as $t ) {
				echo '<li>' . esc_html( $t ) . '</li>';
			}
			echo '</ul><p><a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=luxport_clear_todo' ), 'luxport_clear_todo' ) ) . '">Done, hide this list</a></p></div>';
		}
	}
}
add_action( 'admin_notices', 'luxport_pll_notices' );

add_action(
	'admin_post_luxport_clear_todo',
	function () {
		if ( current_user_can( 'manage_options' ) && check_admin_referer( 'luxport_clear_todo' ) ) {
			delete_option( 'luxport_pll_untranslated' );
		}
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
		exit;
	}
);
