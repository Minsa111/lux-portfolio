<?php
/**
 * Settings page: every text, photo, stat, link and label on the portfolio.
 * All fields are defined once in luxport_settings_schema() — that drives the
 * admin form, the defaults and the sanitising.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function luxport_settings_schema() {
	return array(
		'general'    => array(
			'title'  => __( 'General', 'lux-portfolio' ),
			'fields' => array(
				'brand_name'      => array( 'Logo text', 'text', 'yourname' ),
				'brand_accent'    => array( 'Logo accent (shown in pink)', 'text', '.com' ),
				'show_nav'        => array( 'Show the built-in top bar (logo + menu). Leave off if your Ultimate Addons header is used', 'checkbox', 0 ),
				'show_footer'     => array( 'Show the built-in footer line. Leave off if your Ultimate Addons footer is used', 'checkbox', 0 ),
				'show_about'      => array( 'Show About section', 'checkbox', 1 ),
				'show_experience' => array( 'Show Experience section', 'checkbox', 1 ),
				'show_work'       => array( 'Show Portfolio section', 'checkbox', 1 ),
				'show_services'   => array( 'Show Services section', 'checkbox', 1 ),
				'show_faq'        => array( 'Show FAQ section', 'checkbox', 1 ),
				'show_contact'    => array( 'Show Contact section', 'checkbox', 1 ),
				'show_posts'      => array( 'Show your 3 newest blog posts at the end of the portfolio (hidden in a language that has no posts)', 'checkbox', 0 ),
				'load_everywhere' => array( 'Load the lux CSS/JS on every page (so other pages can use class="lux")', 'checkbox', 1 ),
			),
		),
		'header'     => array(
			'title'  => __( 'Site header [luxport_header]', 'lux-portfolio' ),
			'fields' => array(
				'header_logo'    => array( 'Logo image (optional — leave empty to show the text logo)', 'image', 0 ),
				'header_menu'    => array( 'WordPress menu to show (name, slug or ID from Appearance → Menus). Leave empty to link to the portfolio sections automatically', 'text', '' ),
				'header_cta'     => array( 'Button text (empty = no button)', 'text', 'Hire me' ),
				'header_cta_url' => array( 'Button link', 'text', '/#lux-contact' ),
				'header_sticky'  => array( 'Keep the header at the top while scrolling', 'checkbox', 1 ),
				'header_langs'   => array( 'Show the language switcher (ID / EN) when Polylang is active', 'checkbox', 1 ),
				'header_mega'       => array( 'Show a mega menu with your projects (and their Featured Images) under the Portfolio menu item', 'checkbox', 1 ),
				'header_mega_svc' => array( 'Services mega menu: show the Layanan / Services item\'s sub-items as cards with icons and short descriptions (same style as the portfolio mega menu)', 'checkbox', 1 ),
				'header_mega_count' => array( 'How many projects the mega menu shows', 'select', '6', array( '4' => '4 projects (1 row of 4)', '6' => '6 projects (2 rows of 3)', '8' => '8 projects (2 rows of 4)' ) ),
			),
		),
		'hero'       => array(
			'title'  => __( 'Hero (top of page)', 'lux-portfolio' ),
			'fields' => array(
				'hero_available' => array( 'Show the green "available" badge', 'checkbox', 1 ),
				'hero_tag'       => array( 'Badge text', 'text', 'Open to new projects · Remote' ),
				'hero_greeting'  => array( 'Greeting line', 'text', 'Hi, I\'m Your Name.' ),
				'hero_line'      => array( 'Headline (before the glowing words)', 'text', 'I build' ),
				'hero_highlight' => array( 'Headline glowing words', 'text', 'websites that sell and rank.' ),
				'hero_intro'     => array( 'Intro paragraph', 'textarea', 'Web developer building fast, easy-to-manage websites, online stores and web apps — plus the SEO that gets them found on Google and in AI search.' ),
				'hero_btn1'      => array( 'Primary button label', 'text', 'View my work' ),
				'hero_btn2'      => array( 'Secondary button label', 'text', 'Hire me' ),
				'profile_photo'  => array( 'Profile photo (square works best)', 'image', 0 ),
				'chip1_value'    => array( 'Floating chip 1 — number', 'text', '' ),
				'chip1_label'    => array( 'Floating chip 1 — label', 'text', '' ),
				'chip2_value'    => array( 'Floating chip 2 — number', 'text', '' ),
				'chip2_label'    => array( 'Floating chip 2 — label', 'text', '' ),
			),
		),
		'about'      => array(
			'title'  => __( 'About', 'lux-portfolio' ),
			'fields' => array(
				'about_photo'     => array( 'About photo (portrait 4:5 works best)', 'image', 0 ),
				'about_eyebrow'   => array( 'Small label', 'text', 'About me' ),
				'about_title'     => array( 'Heading', 'text', 'Code meets' ),
				'about_highlight' => array( 'Heading glowing words', 'text', 'marketing' ),
				'about_text'      => array( 'About text (paragraphs allowed)', 'textarea', "Write a few sentences about yourself: who you are, what you do and who you do it for.\n\nAdd a second paragraph about how you work, the tools you use or what you are proud of." ),
				'about_more'      => array( 'Link under the About text — label', 'text', 'More about me' ),
				'about_more_url'  => array( 'Link under the About text — address of your About page, e.g. /tentang/ or /en/about/ (empty = no link)', 'text', '' ),
				'skills'          => array( 'Skills (comma separated)', 'textarea', 'HTML, CSS, JavaScript, PHP, WordPress, SEO' ),
				'stat1_value'     => array( 'Stat 1 — number', 'text', '' ),
				'stat1_label'     => array( 'Stat 1 — label', 'text', '' ),
				'stat2_value'     => array( 'Stat 2 — number', 'text', '' ),
				'stat2_label'     => array( 'Stat 2 — label', 'text', '' ),
				'stat3_value'     => array( 'Stat 3 — number', 'text', '' ),
				'stat3_label'     => array( 'Stat 3 — label', 'text', '' ),
			),
		),
		'experience' => array(
			'title'  => __( 'Experience section', 'lux-portfolio' ),
			'fields' => array(
				'exp_nav'       => array( 'Menu label', 'text', 'Experience' ),
				'exp_eyebrow'   => array( 'Small label', 'text', 'Career' ),
				'exp_title'     => array( 'Heading', 'text', 'Where I have' ),
				'exp_highlight' => array( 'Heading glowing words', 'text', 'worked' ),
				'exp_lead'      => array( 'Intro text', 'textarea', 'The places I have worked and what I did there.' ),
				'edu_school'    => array( 'Education — school', 'text', '' ),
				'edu_degree'    => array( 'Education — degree', 'text', '' ),
				'edu_dates'     => array( 'Education — dates', 'text', '' ),
				'edu_note'      => array( 'Education — note (e.g. GPA)', 'text', '' ),
				'certs'         => array( 'Certifications — one per line: Name | Issuer | Year', 'textarea', '' ),
			),
		),
		'work'       => array(
			'title'  => __( 'Portfolio section', 'lux-portfolio' ),
			'fields' => array(
				'work_nav'       => array( 'Menu label', 'text', 'Work' ),
				'work_eyebrow'   => array( 'Small label', 'text', 'Selected work' ),
				'work_title'     => array( 'Heading', 'text', 'Recent' ),
				'work_highlight' => array( 'Heading glowing words', 'text', 'projects' ),
				'work_lead'      => array( 'Intro text', 'textarea', 'A selection of websites and apps I have built.' ),
				'work_source'    => array( 'Portfolio items come from', 'select', 'projects', array( 'projects' => 'Lux Portfolio → Projects (built-in case study pages)', 'posts' => 'Blog posts in a category (e.g. "Portfolio")' ) ),
				'work_category'  => array( 'Category slug (when using posts)', 'text', 'portfolio' ),
				'work_count'     => array( 'How many projects to show (0 = all). A "See all projects" button appears when some are left out.', 'number', 0 ),
				'work_order'     => array( 'Order of the projects in this section (the Portfolio page always uses your own order)', 'select', 'manual', array( 'manual' => 'My own order (Order field on each project)', 'newest' => 'Newest added first' ) ),
				'work_link_case' => array( 'Project cards open the case study page (untick = open the live website)', 'checkbox', 1 ),
				'cs_label'       => array( 'Case study — small label', 'text', 'Case study' ),
				'cs_cta'         => array( 'Case study — button to hire you', 'text', 'Start a similar project' ),
				'cs_more'        => array( 'Case study — "more projects" heading', 'text', 'More projects' ),
			),
		),
		'services'   => array(
			'title'  => __( 'Services section', 'lux-portfolio' ),
			'fields' => array(
				'svc_nav'       => array( 'Menu label', 'text', 'Services' ),
				'svc_eyebrow'   => array( 'Small label', 'text', 'What I offer' ),
				'svc_title'     => array( 'Heading', 'text', 'Services that' ),
				'svc_highlight' => array( 'Heading glowing words', 'text', 'grow your business' ),
				'svc_lead'      => array( 'Intro text', 'textarea', 'From a new website to ranking on Google and running ads — pick what you need and I will send you a proposal.' ),
				'svc_button'    => array( 'Button label on each service', 'text', 'Request this service' ),
			),
		),
		'faq'        => array(
			'title'  => __( 'FAQ section', 'lux-portfolio' ),
			'fields' => array(
				'faq_nav'       => array( 'Menu label', 'text', 'FAQ' ),
				'faq_eyebrow'   => array( 'Small label', 'text', 'FAQ' ),
				'faq_title'     => array( 'Heading', 'text', 'Questions about' ),
				'faq_highlight' => array( 'Heading glowing words', 'text', 'working with me' ),
				'faq_lead'      => array( 'Intro text', 'textarea', 'Quick answers about who I am, what I do and how to hire me.' ),
			),
		),
		'posts'      => array(
			'title'  => __( 'Latest posts section', 'lux-portfolio' ),
			'fields' => array(
				'posts_eyebrow'   => array( 'Small label', 'text', 'Blog' ),
				'posts_title'     => array( 'Heading', 'text', 'Latest' ),
				'posts_highlight' => array( 'Heading glowing words', 'text', 'articles' ),
				'posts_lead'      => array( 'Intro text', 'textarea', 'Practical website and SEO tips for business owners.' ),
				'posts_button'    => array( 'Button label (links to your blog page)', 'text', 'All articles' ),
			),
		),
		'contact'    => array(
			'title'  => __( 'Contact & quote form', 'lux-portfolio' ),
			'fields' => array(
				'contact_nav'       => array( 'Menu label', 'text', 'Contact' ),
				'contact_eyebrow'   => array( 'Small label', 'text', 'Get in touch' ),
				'contact_title'     => array( 'Heading', 'text', "Let's build something" ),
				'contact_highlight' => array( 'Heading glowing words', 'text', 'brilliant' ),
				'contact_lead'      => array( 'Intro text', 'textarea', 'Tell me about your project and I will reply within 24 hours.' ),
				'contact_url'       => array( 'Contact page address — all "Contact me / Hubungi saya" buttons go here (e.g. /kontak/; on the English tab /en/contact/). Empty = they jump to the form on the home page', 'text', '' ),
				'email'             => array( 'Public email', 'email', '' ),
				'whatsapp'          => array( 'WhatsApp number (with country code, e.g. 62812...)', 'text', '' ),
				'whatsapp_message'  => array( 'WhatsApp pre-filled message', 'text', "Hi! I found your portfolio and I'd like to discuss a project." ),
				'form_enabled'      => array( 'Show the quote request form', 'checkbox', 1 ),
				'form_recipient'    => array( 'Send form requests to (blank = site admin email)', 'email', '' ),
				'budget_options'    => array( 'Budget options (one per line)', 'textarea', "Under $500\n$500 – $1,500\n$1,500 – $5,000\n$5,000+\nNot sure yet" ),
				'form_success'      => array( 'Message after sending', 'text', 'Thanks! Your request was sent — I will get back to you soon.' ),
			),
		),
		'schema'     => array(
			'title'  => __( 'SEO & GEO schema (structured data)', 'lux-portfolio' ),
			'fields' => array(
				'schema_enabled'      => array( 'Output Person + ProfilePage + FAQPage schema (JSON-LD) with the portfolio', 'checkbox', 1 ),
				'person_name'         => array( 'Full name', 'text', '' ),
				'person_alt'          => array( 'Also known as — separate several names with commas, e.g. Alex, AJ (the first one is used in texts)', 'text', '' ),
				'person_job'          => array( 'Job title', 'text', 'Web Developer' ),
				'person_employer'     => array( 'Works for — company or brand name (leave blank to leave the employer out of the schema)', 'text', '' ),
				'person_employer_url' => array( 'Works for — website', 'url', '' ),
				'person_parent'       => array( 'Parent company (optional), e.g. the group the brand belongs to', 'text', '' ),
				'person_parent_url'   => array( 'Parent company website', 'url', '' ),
				'person_location'     => array( 'Location as written in text (used for {location} in FAQ answers)', 'text', '' ),
				'person_city'         => array( 'City', 'text', '' ),
				'person_region'       => array( 'Province / region', 'text', '' ),
				'person_country'      => array( 'Country code (2 letters)', 'text', '' ),
				'person_desc'         => array( 'Short bio for search engines & AI (1–2 sentences)', 'textarea', '' ),
			),
		),
		'about_page' => array(
			'title'  => __( 'About page [luxport_about_page]', 'lux-portfolio' ),
			'fields' => array(
				'ap_eyebrow'       => array( 'Small label (also used in the breadcrumb)', 'text', 'About' ),
				'ap_title'         => array( 'H1 heading', 'text', "Hi, I'm" ),
				'ap_highlight'     => array( 'H1 glowing words', 'text', 'Your Name' ),
				'ap_lead'          => array( 'Intro text', 'textarea', 'Software developer who builds websites, online stores and web apps — and makes sure they get found on Google and in AI answers.' ),
				'ap_story_title'   => array( 'Story — heading', 'text', 'My' ),
				'ap_story_glow'    => array( 'Story — heading glowing words', 'text', 'story' ),
				'ap_story'         => array( 'Story — the longer About text shown on the About page instead of the homepage About text (paragraphs allowed; empty = use the homepage text)', 'textarea', '' ),
				'ap_cta_title'     => array( 'Closing box — heading', 'text', 'Want to' ),
				'ap_cta_highlight' => array( 'Closing box — glowing words', 'text', 'work together?' ),
				'ap_cta_lead'      => array( 'Closing box — text', 'textarea', 'Tell me about your project and I will reply within 24 hours.' ),
				'ap_cta_btn'       => array( 'Closing box — button text', 'text', 'Contact me' ),
				'ap_cta_url'       => array( 'Closing box — button link (e.g. /kontak/ or /en/contact/)', 'text', '/#lux-contact' ),
				'ap_work_btn'      => array( 'Closing box — second button (to the portfolio)', 'text', 'See my work' ),
			),
		),
		'services_page' => array(
			'title'  => __( 'Service pages [luxport_service_page] & [luxport_services_page]', 'lux-portfolio' ),
			'fields' => array(
				'svp_hub_url'   => array( 'Address of the Services overview page (used in the breadcrumb), e.g. /layanan/ or /en/services/', 'text', '/services/' ),
				'svp_eyebrow'   => array( 'Small label (also the breadcrumb name)', 'text', 'Services' ),
				'svp_title'     => array( 'Services overview — heading (before the glowing words)', 'text', 'Web development, SEO &' ),
				'svp_highlight' => array( 'Heading glowing words', 'text', 'digital marketing' ),
				'svp_lead'      => array( 'Intro paragraph (start with your main keyphrase)', 'textarea', 'Web development and SEO services for your business: from a fast website or online store to rankings on Google, ads that bring leads, and a website that stays safe.' ),
				'svp_cards_title' => array( 'Heading above the service cards (H2)', 'text', 'Web development and SEO services' ),
			),
		),
		'locations'  => array(
			'title'  => __( 'Location pages [luxport_location] & [luxport_locations]', 'lux-portfolio' ),
			'fields' => array(
				'loc_hub_url'   => array( 'Address of the Service areas page (used in the breadcrumb), e.g. /area-layanan/ or /en/service-areas/', 'text', '/service-areas/' ),
				'loc_eyebrow'   => array( 'Small label (also the breadcrumb name)', 'text', 'Service areas' ),
				'loc_title'     => array( 'Service areas page — heading (before the glowing words)', 'text', 'Websites for businesses in' ),
				'loc_highlight' => array( 'Heading glowing words', 'text', 'your city' ),
				'loc_lead'      => array( 'Intro paragraph (start with your main keyphrase)', 'textarea', 'I am a web developer building websites, online stores and SEO for businesses in these areas, all done online. Pick your city to see how I can help.' ),
				'loc_region_h2' => array( 'Region headings (%s = the region name set on each Location)', 'text', 'Web developer in %s' ),
				'loc_steps_title' => array( 'Remote-work section: heading', 'text', 'How remote projects work' ),
				'loc_steps'     => array( 'Remote-work section: steps, one per line as "Title | Text". The words Google Business Profile link to google.com/business.', 'textarea', "Chat & quote | Tell me about your business on WhatsApp or a video call and get a clear plan and price.\nBuild & review | Follow the progress on a preview link and send feedback from anywhere, at every stage.\nLaunch & local SEO | Your site goes live with SEO set up, and I help connect your Google Business Profile so nearby customers find you." ),
				'loc_faq'       => array( 'Service areas FAQ, one per line as "Question | Answer" (also output as FAQPage schema). Empty = no FAQ.', 'textarea', "Do we need to meet in person? | No. Everything runs on WhatsApp, email and video calls, so we can work together from anywhere without travelling or scheduling meetings.\nHow long does a website take? | A company profile site usually takes 1–2 weeks and an online store 2–4 weeks, depending on the number of pages and how quickly the content is ready.\nCan you work with businesses outside these cities? | Yes. Because every project runs online, I work with businesses anywhere in Indonesia and abroad. The cities listed are simply where most of my clients are." ),
			),
		),
		'contact_page' => array(
			'title'  => __( 'Contact page [luxport_contact_page]', 'lux-portfolio' ),
			'fields' => array(
				'cp_eyebrow'    => array( 'Small label (also used in the breadcrumb)', 'text', 'Contact' ),
				'cp_title'      => array( 'H1 heading', 'text', "Let's talk about" ),
				'cp_highlight'  => array( 'H1 glowing words', 'text', 'your project' ),
				'cp_lead'       => array( 'Intro text', 'textarea', "Need a new website, an online store, a web app or better rankings on Google and AI? Tell me what you have in mind and I'll get back to you within 24 hours." ),
				'cp_form_title' => array( 'Form heading', 'text', 'Request a quote' ),
				'cp_note'       => array( 'Response time note (empty = hidden)', 'text', 'Usually replies within 24 hours' ),
				'cp_hours'      => array( 'Working hours (optional, e.g. Mon–Sat, 09:00–18:00 WIB)', 'text', '' ),
			),
		),
		'e404'       => array(
			'title'  => __( 'Page not found (404)', 'lux-portfolio' ),
			'fields' => array(
				'e404_on'        => array( 'Use the Lux Portfolio design for "page not found" (404) pages', 'checkbox', 1 ),
				'e404_eyebrow'   => array( 'Small label', 'text', 'Error 404' ),
				'e404_title'     => array( 'H1 heading', 'text', 'This page' ),
				'e404_highlight' => array( 'H1 glowing words', 'text', 'went missing' ),
				'e404_lead'      => array( 'Text', 'textarea', "The page you're looking for doesn't exist or has moved. Try one of the links below, or get in touch and I'll help you find it." ),
				'e404_suggest'   => array( 'Heading above the suggested links', 'text', 'Maybe you were looking for' ),
			),
		),
		'cv'         => array(
			'title'  => __( 'CV download [luxport_cv_button]', 'lux-portfolio' ),
			'fields' => array(
				'cv_file'        => array( 'CV file (PDF). To update your CV later, upload the new PDF here and save; every button switches to it.', 'file', 0 ),
				'cv_file_alt'    => array( 'CV for the other language (optional, e.g. an English CV for the English pages; empty = the same file)', 'file', 0 ),
				'cv_label'       => array( 'Button text', 'text', 'Download CV' ),
				'cv_new_tab'     => array( 'Open the PDF in a new browser tab (untick to download it instead)', 'checkbox', 1 ),
				'cv_show_meta'   => array( 'Show "PDF · size" next to the button text', 'checkbox', 1 ),
				'cv_in_hero'     => array( 'Show the button in the hero (next to the other buttons)', 'checkbox', 1 ),
				'cv_in_about'    => array( 'Show the button under the About text (homepage and About page)', 'checkbox', 1 ),
				'cv_in_ap_cta'   => array( 'Show the button in the About page closing box', 'checkbox', 1 ),
			),
		),
		'social'     => array(
			'title'  => __( 'Social links & footer [luxport_footer]', 'lux-portfolio' ),
			'fields' => array(
				'linkedin_url'  => array( 'LinkedIn URL', 'url', '' ),
				'linkedin_user' => array( 'LinkedIn username to show (e.g. yourname; empty = show only "LinkedIn")', 'text', '' ),
				'github_url'    => array( 'GitHub URL', 'url', '' ),
				'github_user'   => array( 'GitHub username to show (e.g. @yourname)', 'text', '' ),
				'instagram_url' => array( 'Instagram URL', 'url', '' ),
				'instagram_user'=> array( 'Instagram username to show (e.g. @yourname)', 'text', '' ),
				'other_label'   => array( 'Extra link label', 'text', '' ),
				'other_url'     => array( 'Extra link URL', 'url', '' ),
				'other_user'    => array( 'Extra link username to show', 'text', '' ),
				'linkedin_icon' => array( 'LinkedIn icon (optional: upload the official icon, square PNG/SVG; empty = built-in line icon)', 'image', 0 ),
				'github_icon'   => array( 'GitHub icon (optional, same as above)', 'image', 0 ),
				'instagram_icon'=> array( 'Instagram icon (optional, same as above)', 'image', 0 ),
				'whatsapp_icon' => array( 'WhatsApp icon (optional, same as above)', 'image', 0 ),
				'email_icon'    => array( 'Email icon (optional, same as above)', 'image', 0 ),
				'other_icon'    => array( 'Extra link icon (optional, same as above)', 'image', 0 ),
				'footer_text'   => array( 'Footer text ({year} = current year)', 'text', '© {year} — All rights reserved' ),
				'footer_logo'   => array( 'Footer logo + wordmark image for [luxport_footer] (PNG/SVG with transparent background, about 400×100 px; empty = text logo)', 'image', 0 ),
				'footer_about'  => array( 'Footer — short description under the logo', 'textarea', 'Web developer building fast websites, online stores and web apps, with the SEO to get them found.' ),
				'footer_menu'   => array( 'Footer — WordPress menu to show (empty = same links as the header)', 'text', '' ),
			),
		),
	);
}

function luxport_settings_defaults( $lang = 'en' ) {
	$defaults = array();
	foreach ( luxport_settings_schema() as $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			$defaults[ $key ] = $field[2];
		}
	}
	if ( 'id' === $lang ) {
		$defaults = array_merge( $defaults, luxport_defaults_id() );
	}
	return $defaults;
}

/**
 * Settings for the language being shown. The default language uses "luxport_settings";
 * other languages use "luxport_settings_{slug}" for texts and share everything else.
 */
function luxport_get_settings( $lang = null ) {
	static $cache = array();
	$lang = $lang ? $lang : luxport_lang();
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}
	$main = get_option( 'luxport_settings', array() );
	$main = is_array( $main ) ? $main : array();
	if ( $lang === luxport_default_lang() ) {
		$out = array_merge( luxport_settings_defaults( $lang ), $main );
	} else {
		$shared = array();
		foreach ( luxport_settings_schema() as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				if ( ! luxport_is_translatable( $key, $field[1] ) && array_key_exists( $key, $main ) ) {
					$shared[ $key ] = $main[ $key ];
				}
			}
		}
		$own = get_option( 'luxport_settings_' . $lang, array() );
		$out = array_merge( luxport_settings_defaults( $lang ), $shared, is_array( $own ) ? $own : array() );
	}
	$cache[ $lang ] = $out;
	return $out;
}

function luxport_opt( $key ) {
	$opts = luxport_get_settings();
	return isset( $opts[ $key ] ) ? $opts[ $key ] : '';
}

/* ---------- admin menu ---------- */

function luxport_admin_menu() {
	add_menu_page(
		__( 'Lux Portfolio', 'lux-portfolio' ),
		__( 'Lux Portfolio', 'lux-portfolio' ),
		'manage_options',
		'lux-portfolio',
		'luxport_render_settings_page',
		'dashicons-art',
		25
	);
	add_submenu_page( 'lux-portfolio', __( 'Profile & Settings', 'lux-portfolio' ), __( 'Profile & Settings', 'lux-portfolio' ), 'manage_options', 'lux-portfolio', 'luxport_render_settings_page' );
}
add_action( 'admin_menu', 'luxport_admin_menu', 9 );

function luxport_register_settings() {
	register_setting(
		'luxport_settings_group',
		'luxport_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'luxport_sanitize_settings',
		)
	);
	foreach ( luxport_languages() as $lang ) {
		if ( $lang === luxport_default_lang() ) {
			continue;
		}
		register_setting(
			'luxport_settings_group_' . $lang,
			'luxport_settings_' . $lang,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'luxport_sanitize_translation',
			)
		);
	}
}

/** Other languages store only their texts. */
function luxport_sanitize_translation( $input ) {
	$clean = luxport_sanitize_settings( $input );
	foreach ( luxport_settings_schema() as $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			if ( ! luxport_is_translatable( $key, $field[1] ) ) {
				unset( $clean[ $key ] );
			}
		}
	}
	return $clean;
}
add_action( 'admin_init', 'luxport_register_settings' );

function luxport_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$clean = array();
	foreach ( luxport_settings_schema() as $section ) {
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

function luxport_admin_assets( $hook ) {
	if ( 'toplevel_page_lux-portfolio' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'luxport-admin', LUXPORT_URL . 'assets/admin.css', array(), LUXPORT_VERSION );
	wp_enqueue_script( 'luxport-admin', LUXPORT_URL . 'assets/admin.js', array( 'jquery' ), LUXPORT_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'luxport_admin_assets' );

function luxport_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$langs   = luxport_languages();
	$default = luxport_default_lang();
	$edit    = isset( $_GET['luxport_lang'] ) ? sanitize_key( wp_unslash( $_GET['luxport_lang'] ) ) : $default; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$edit    = in_array( $edit, $langs, true ) ? $edit : $default;
	$is_main = $edit === $default;
	$opts    = luxport_get_settings( $edit );
	$schema  = luxport_settings_schema();
	$names   = array( 'id' => 'Bahasa Indonesia', 'en' => 'English' );
	?>
	<div class="wrap lux-admin">
		<h1><?php esc_html_e( 'Lux Portfolio — Profile & Settings', 'lux-portfolio' ); ?></h1>
		<?php if ( count( $langs ) > 1 ) : ?>
			<h2 class="nav-tab-wrapper lux-lang-tabs">
				<?php foreach ( $langs as $l ) : ?>
					<a class="nav-tab<?php echo $l === $edit ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'page' => 'lux-portfolio', 'luxport_lang' => $l ), admin_url( 'admin.php' ) ) ); ?>"><?php echo esc_html( ( isset( $names[ $l ] ) ? $names[ $l ] : strtoupper( $l ) ) . ( $l === $default ? ' (default)' : '' ) ); ?></a>
				<?php endforeach; ?>
			</h2>
			<?php if ( ! $is_main ) : ?>
				<p class="description"><?php esc_html_e( 'Only texts are shown here. Photos, links, numbers and on/off switches are shared — change them on the default-language tab.', 'lux-portfolio' ); ?></p>
			<?php endif; ?>
		<?php endif; ?>

		<div class="lux-admin-help">
			<p><strong><?php esc_html_e( 'How to show the portfolio:', 'lux-portfolio' ); ?></strong>
			<?php esc_html_e( 'add the shortcode below to any page (in Elementor use the "Shortcode" widget, and set the page layout to Elementor Full Width or Canvas).', 'lux-portfolio' ); ?></p>
			<p><code>[luxport_portfolio]</code> — <?php esc_html_e( 'whole page', 'lux-portfolio' ); ?> &nbsp;·&nbsp;
			<code>[luxport_hero]</code> <code>[luxport_about]</code> <code>[luxport_experience]</code> <code>[luxport_projects]</code> <code>[luxport_services]</code> <code>[luxport_faq]</code> <code>[luxport_contact]</code> — <?php esc_html_e( 'single sections', 'lux-portfolio' ); ?> &nbsp;·&nbsp; <code>[luxport_about_page]</code> <code>[luxport_contact_page]</code> — <?php esc_html_e( 'full About and Contact pages', 'lux-portfolio' ); ?> &nbsp;·&nbsp; <code>[luxport_header]</code> — <?php esc_html_e( 'site header (put it in your Ultimate Addons header template)', 'lux-portfolio' ); ?></p>
			<p><?php esc_html_e( 'Experience, projects, services and FAQ are edited from their own menus on the left. Quote requests from visitors appear under "Inquiries".', 'lux-portfolio' ); ?></p>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to add the header (logo, menu, ID/EN switch, button)', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Go to Appearance → Elementor Header & Footer Builder. Open your Header template (or add one with "Display On: Entire Website").', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Click "Edit with Elementor", add a Shortcode widget and type', 'lux-portfolio' ); ?> <code>[luxport_header]</code></li>
					<li><?php esc_html_e( 'Select the container around it: Layout → Content Width "Full Width", and set Padding and Gap to 0. Click Update.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Menu: leave "WordPress menu to show" (Site header section below) empty for automatic links to the portfolio sections, or create a menu in Appearance → Menus and type its name there. With Polylang, make one menu per language and type each name on that language\'s tab.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'The ID / EN switch appears by itself once Polylang has both languages. Logo image, button text/link, sticky header and the switch can be changed in the Site header section below.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'Make sure quote form emails reach you (SMTP)', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Every request is always saved in Lux Portfolio → Inquiries, even when the email fails. The "Emailed to you" column shows whether each one was emailed.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Set "Send form requests to" in the Contact & quote form section below to the inbox you read every day.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'WordPress sends email through the server by default, which is often blocked or lands in spam. Install the free plugin "WP Mail SMTP" and connect a real mailbox: a Hostinger email on your domain (SMTP host smtp.hostinger.com, port 465, SSL, your full email address and its password) or Gmail.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'In WP Mail SMTP, set "From Email" to that same mailbox and tick "Force From Email".', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Go to Lux Portfolio → Inquiries and click "Send a test email". Check the inbox and the spam folder.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to add (and update) your CV download button', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Bahasa Indonesia tab → "CV download" → Choose PDF → upload or pick your CV → Save. The button appears in the hero, under the About text and in the About page closing box (switch each one off in the same section).', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Different CV for English? Choose it in "CV for the other language". Change the button text on each language tab (e.g. Unduh CV / Download CV).', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'To update your CV: Choose PDF again, pick the new file and Save. Every button switches to the new file at once. Tip: name the file e.g. Your-Name-CV.pdf; that is the name people get when they download it.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Anywhere else (Elementor, a case study):', 'lux-portfolio' ); ?> <code>[luxport_cv_button]</code> <?php esc_html_e( 'or', 'lux-portfolio' ); ?> <code>[luxport_cv_button style="ghost" align="center"]</code></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to make the service pages (one page per service)', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'The text of each service page is on the Service itself: Lux Portfolio → Services → open a service → "Service page" box (heading, intro, sections, who it is for, FAQ…).', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Make the overview first: Pages → Add New, title Layanan, slug layanan. Elementor Full Width + Hide Title, and a Shortcode widget with', 'lux-portfolio' ); ?> <code>[luxport_services_page]</code> <?php esc_html_e( 'English translation: slug services, same shortcode.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'One page per service, with Layanan as Parent (Page Attributes). Example: title Jasa Pembuatan Website, slug jasa-pembuatan-website →', 'lux-portfolio' ); ?> <code>[luxport_service_page service="web-development"]</code> <?php esc_html_e( 'Other keys: seo, digital-marketing, website-care. English: parent Services, slugs web-development, seo, digital-marketing, website-maintenance.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Short versions that do the same:', 'lux-portfolio' ); ?> <code>[luxport_service_web_development]</code> <code>[luxport_service_seo]</code> <code>[luxport_service_digital_marketing]</code> <code>[luxport_service_website_care]</code> <?php esc_html_e( 'Lux Portfolio > Services also shows each service\'s shortcode in the list.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'As soon as a service\'s page address is filled in, the home page, the location pages and the other service pages link to it.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to make the location pages (one page per city)', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'The text for each city is in Lux Portfolio → Locations (10 cities, in Bahasa Indonesia and English): intro, local text, nearby areas, FAQ, projects and the services that fit the city.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Make the Service areas page first: Pages → Add New, title Area Layanan, slug area-layanan, with', 'lux-portfolio' ); ?> <code>[luxport_locations]</code> <?php esc_html_e( 'English translation: slug service-areas. Elementor Full Width + Hide Title.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'One page per city with Area Layanan as Parent (Page Attributes). Title e.g. Web Developer in Springfield, slug springfield → example.com/service-areas/springfield/ — Shortcode widget:', 'lux-portfolio' ); ?> <code>[luxport_location city="surabaya"]</code></li>
					<li><?php esc_html_e( 'English translation (Polylang "+"): parent Service Areas, slug springfield too → example.com/en/service-areas/springfield/, same shortcode.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'If you use other slugs, update "Address of this city\'s page" in each Location, and "Address of the Service areas page" below.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Set the Yoast SEO title and description on every page, and add Layanan and Area Layanan to your menu or footer so Google finds every page.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to use the Portfolio mega menu (projects with images in the header)', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'In "Site header" below, keep "Show a mega menu with your projects" on and pick 4, 6 or 8 projects.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'It opens under the menu item that links to your portfolio (/portfolio/ or /en/portfolio/). To put it on another item: Appearance → Menus → Screen Options → tick "CSS Classes", then type lux-mega in that item\'s CSS Classes.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Each project shows its Featured Image, title and "Client / company" field. Set a Featured Image on every project (a 16:10 screenshot looks best).', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'To choose which projects come first: open a project → Page Attributes → Order (1 = first). Projects with the same order show newest first.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'The "View all projects" link and the Portfolio link always open the portfolio page in the language being shown. On phones the projects show as a 2-column grid inside the menu.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to add a case study (project) with your own HTML', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Set "Portfolio items come from" (Portfolio section below) to Lux Portfolio → Projects.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Lux Portfolio → Projects → Add Project (or open an existing one). Title = client name; the editor text = the short line shown on the card; Featured Image = the screenshot; fill in the link, category and tags.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Paste the case study HTML into the "Custom page HTML" box. The page will show exactly that HTML between your header and footer.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Set the slug (permalink under the title) and the Yoast SEO title, description and focus keyphrase. The page lives at /portfolio/slug/.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Polylang: click "+" for English in the Languages box, then repeat with the English HTML (the English slug must be different, e.g. name-case-study).', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to make the About page', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Pages → Add New. Title: Tentang (slug: tentang). Edit with Elementor → Page Settings: Page Layout "Elementor Full Width" and turn on "Hide Title" (the page has its own H1).', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Add a Shortcode widget with', 'lux-portfolio' ); ?> <code>[luxport_about_page]</code> <?php esc_html_e( '— Container: Full Width, Padding 0. Publish.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'It shows the About section (photo, text, skills, stats), Experience, Education & Certifications from your existing settings, plus a closing box. Texts: "About page" section below.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Polylang: "+" for English → slug "about", same shortcode. On the English tab set the closing button link to /en/contact/.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to make the contact page', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Pages → Add New. Title: Kontak (slug: kontak). Edit with Elementor → Page Settings: Page Layout "Elementor Full Width" and turn on "Hide Title" (the page has its own H1).', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Add a Shortcode widget with', 'lux-portfolio' ); ?> <code>[luxport_contact_page]</code> <?php esc_html_e( '(add faq="no" to hide the FAQ). Container: Full Width, Padding 0. Publish.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Texts: "Contact page" section below (on each language tab). WhatsApp, email and social links come from the Contact and Social sections.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Polylang: "+" for English → slug "contact", same shortcode.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Send every "Hubungi saya / Contact me" button to it: Contact & quote form → "Contact page address" = /kontak/ (on the English tab: /en/contact/).', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to add the footer (logo + wordmark, links, services, contact)', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Go to Appearance → Elementor Header & Footer Builder. Open your Footer template (or add one with "Display On: Entire Website").', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Click "Edit with Elementor", add a Shortcode widget and type', 'lux-portfolio' ); ?> <code>[luxport_footer]</code></li>
					<li><?php esc_html_e( 'Select the container around it: Content Width "Full Width", Padding and Gap 0. Click Update.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Upload your logo + wordmark in the "Social links & footer" section below (transparent PNG or SVG). Leave it empty to use the text logo.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'The footer shows your social links, services, WhatsApp, email and location from these settings. Turn off "Show the built-in footer line" (General) so the copyright doesn\'t appear twice.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
			<details class="lux-admin-guide">
				<summary><strong><?php esc_html_e( 'How to show your social media usernames', 'lux-portfolio' ); ?></strong></summary>
				<ol>
					<li><?php esc_html_e( 'Open the "Social links & footer" section below. Next to each URL there is a "username to show" field.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Type the username exactly as you want it shown, for example yourname or @yourname. It is shared by both languages.', 'lux-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Save. The username appears next to the network name in the footer and on the contact page. Leave it empty to show only the network name.', 'lux-portfolio' ); ?></li>
				</ol>
			</details>
		</div>

		<nav class="lux-admin-tabs">
			<?php foreach ( $schema as $id => $section ) : ?>
				<a href="#lux-sec-<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $section['title'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="options.php">
			<?php settings_fields( $is_main ? 'luxport_settings_group' : 'luxport_settings_group_' . $edit ); ?>
			<?php
			foreach ( $schema as $id => $section ) :
				$fields = $section['fields'];
				if ( ! $is_main ) {
					foreach ( $fields as $k => $f ) {
						if ( ! luxport_is_translatable( $k, $f[1] ) ) {
							unset( $fields[ $k ] );
						}
					}
					if ( ! $fields ) {
						continue;
					}
				}
				?>
				<div class="lux-admin-card" id="lux-sec-<?php echo esc_attr( $id ); ?>">
					<h2><?php echo esc_html( $section['title'] ); ?></h2>
					<table class="form-table" role="presentation">
						<?php
						foreach ( $fields as $key => $field ) {
							luxport_render_field( $key, $field, $opts[ $key ], $is_main ? 'luxport_settings' : 'luxport_settings_' . $edit );
						}
						?>
					</table>
				</div>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function luxport_render_field( $key, $field, $value, $option = 'luxport_settings' ) {
	list( $label, $type ) = $field;
	$name = $option . '[' . $key . ']';
	$id   = 'luxport_' . $key;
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
		case 'number':
			echo '<input type="number" min="0" class="small-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
			break;
		case 'file':
			$furl  = $value ? wp_get_attachment_url( (int) $value ) : '';
			$fname = $furl ? wp_basename( $furl ) : '';
			echo '<div class="lux-file-field">';
			echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
			echo '<p class="lux-file-name"' . ( $furl ? '' : ' style="display:none"' ) . '><a href="' . esc_url( $furl ) . '" target="_blank" rel="noopener">' . esc_html( $fname ) . '</a></p>';
			echo '<p><button type="button" class="button lux-file-select">' . esc_html__( 'Choose PDF', 'lux-portfolio' ) . '</button> ';
			echo '<button type="button" class="button-link lux-file-remove"' . ( $furl ? '' : ' style="display:none"' ) . '>' . esc_html__( 'Remove', 'lux-portfolio' ) . '</button></p>';
			echo '</div>';
			break;
		case 'image':
			$src = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
			echo '<div class="lux-image-field">';
			echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
			echo '<img class="lux-image-preview" src="' . esc_url( $src ) . '" alt=""' . ( $src ? '' : ' style="display:none"' ) . '>';
			echo '<p><button type="button" class="button lux-image-select">' . esc_html__( 'Choose image', 'lux-portfolio' ) . '</button> ';
			echo '<button type="button" class="button-link lux-image-remove"' . ( $src ? '' : ' style="display:none"' ) . '>' . esc_html__( 'Remove', 'lux-portfolio' ) . '</button></p>';
			echo '</div>';
			break;
		default:
			$input_type = in_array( $type, array( 'email', 'url' ), true ) ? $type : 'text';
			echo '<input type="' . esc_attr( $input_type ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
	}
	echo '</td></tr>';
}

/** Re-check URLs after settings change (portfolio source can switch case-study pages on/off). */
add_action(
	'update_option_luxport_settings_en',
	function () {
		update_option( 'luxport_flush_rewrites', 1 );
	}
);
add_action(
	'update_option_luxport_settings',
	function () {
		update_option( 'luxport_flush_rewrites', 1 );
	}
);
