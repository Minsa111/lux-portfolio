<?php
/**
 * Starter content for the service pages (Lux Portfolio → Services → "Service page" box).
 * Bahasa Indonesia and English. Edit everything in WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Service page content in one language. 'match' = the service titles it belongs to. */
function luxport_service_page_list( $lang = 'en' ) {
	$all = array(
		array(
			'key'      => 'web-development',
			'order'    => 1,
			'projects' => '',
			'match'    => array( 'Web Development', 'Pengembangan Website' ),
			'id'       => array(
				'url' => '/layanan/jasa-pembuatan-website/',
				'h1' => 'Jasa Pembuatan Website & *Toko Online*',
				'anchor' => 'jasa pembuatan website',
				'lead' => 'Saya membangun website company profile, toko online, dan aplikasi web yang cepat, mudah dikelola, dan siap ditemukan di Google. Dari WordPress, WooCommerce, dan Shopify sampai aplikasi kustom dengan React atau Laravel, semuanya dikerjakan online dari konsultasi sampai launch.',
				'tech' => 'WordPress, WooCommerce, Shopify, Magento, Elementor, React, Laravel, Midtrans, DOKU, Stripe, KiriminAja',
				'body' => '## Website yang dibangun untuk menjual, bukan sekadar tampil
Website yang baik bukan hanya enak dilihat. Ia harus cepat dibuka di HP, jelas menjelaskan apa yang Anda tawarkan, dan memudahkan pengunjung untuk menghubungi Anda atau langsung membeli. Setiap website yang saya bangun dirancang mulai dari tujuan bisnis Anda: menambah prospek, menerima pesanan online, atau membangun kepercayaan di depan klien besar.
## Toko online dengan pembayaran dan ongkir otomatis
Untuk toko online, saya menyiapkan katalog produk, varian, dan checkout yang lengkap dengan payment gateway seperti Midtrans, DOKU, atau Stripe, serta ongkir otomatis lewat layanan seperti KiriminAja. Saya juga pernah membangun program poin reward, halaman brand kustom, program reseller, toko dua bahasa, dan form permintaan grosir yang langsung masuk ke email bisnis.
## Siap SEO sejak hari pertama
Struktur halaman, meta title, meta description, slug, dan schema markup saya siapkan sejak awal, jadi website tidak perlu dibongkar ulang saat Anda mulai serius dengan SEO. Hasilnya, Google dan mesin pencari AI lebih mudah memahami bisnis, produk, dan layanan Anda.
## Mudah dikelola sendiri
Website dibangun di platform yang tepat untuk kebutuhan Anda, sehingga Anda bisa mengganti teks, foto, dan produk sendiri. Setelah website online, saya tunjukkan cara mengelolanya, dan saya tetap bisa membantu saat Anda butuh fitur baru.',
				'who' => 'Bisnis yang ingin keluar dari marketplace | Punya toko sendiri tanpa potongan biaya admin, dengan pembayaran dan ongkir otomatis.
Brand yang ingin tampil profesional | Company profile yang meyakinkan untuk klien, investor, atau tender.
Perusahaan B2B dan distributor | Katalog produk online yang mudah ditelusuri, lengkap dengan form permintaan penawaran.
Bisnis dengan pasar luar negeri | Toko dua bahasa dengan pembayaran kartu internasional.',
				'faq' => 'Berapa lama waktu pembuatan website? | Tergantung jumlah halaman dan fitur. Website company profile biasanya lebih cepat daripada toko online dengan integrasi pembayaran dan ongkir. Jadwal yang jelas selalu saya sampaikan bersama penawaran sebelum pekerjaan dimulai.
Lebih baik WordPress, Shopify, atau aplikasi kustom? | WordPress dan WooCommerce fleksibel untuk fitur khusus, Shopify cocok jika Anda ingin cepat mulai tanpa mengurus hosting, dan aplikasi kustom dengan React atau Laravel cocok untuk sistem yang tidak bisa dipenuhi CMS. Saya bantu memilih sesuai kebutuhan dan anggaran Anda.
Apakah bisa memasang payment gateway dan ongkir otomatis? | Bisa. Saya sudah mengintegrasikan Midtrans, DOKU, dan Stripe, serta ongkir dan label pengiriman otomatis lewat KiriminAja.
Apakah saya bisa mengelola website sendiri setelah jadi? | Bisa. Anda bisa mengganti teks, foto, dan produk sendiri, dan saya jelaskan cara pakainya setelah website online.',
			),
			'en'       => array(
				'url' => '/en/services/web-development/',
				'h1' => 'Website & *Online Store Development*',
				'anchor' => 'web development',
				'lead' => 'I build company websites, online stores and web apps that are fast, easy to manage and ready to be found on Google. From WordPress, WooCommerce and Shopify to custom apps in React or Laravel, everything is done online from the first chat to launch.',
				'tech' => 'WordPress, WooCommerce, Shopify, Magento, Elementor, React, Laravel, Midtrans, DOKU, Stripe, KiriminAja',
				'body' => '## Websites built to sell, not just to look good
A good website is more than nice design. It has to load fast on phones, explain clearly what you offer, and make it easy for visitors to contact you or buy straight away. Every website I build starts from your business goal: more leads, online orders, or trust with bigger clients.
## Online stores with automatic payments and shipping
For online stores, I set up the product catalogue, variants and a complete checkout with payment gateways such as Midtrans, DOKU or Stripe, plus automatic shipping rates through services like KiriminAja. I have also built reward points, custom brand pages, reseller programmes, bilingual stores and wholesale enquiry forms that go straight to the business email.
## SEO-ready from day one
Page structure, meta titles, meta descriptions, slugs and schema markup are set up from the start, so the website does not need rebuilding when you get serious about SEO. Google and AI search engines can understand your business, products and services more easily.
## Easy to manage yourself
Your website is built on the right platform for your needs, so you can change text, photos and products yourself. Once it is live, I show you how to manage it, and I can still help when you need a new feature.',
				'who' => 'Businesses moving off marketplaces | Your own store without admin fees, with automatic payments and shipping.
Brands that want to look professional | A convincing company website for clients, investors or tenders.
B2B companies and distributors | An online product catalogue that is easy to browse, with a request-for-quote form.
Businesses selling abroad | Bilingual stores with international card payments.',
				'faq' => 'How long does it take to build a website? | It depends on the number of pages and features. A company website is usually quicker than an online store with payment and shipping integrations. I always share a clear timeline with the quote before any work starts.
Is WordPress, Shopify or a custom app better? | WordPress and WooCommerce are flexible for special features, Shopify suits you if you want to start quickly without managing hosting, and a custom app in React or Laravel fits systems a CMS cannot handle. I help you choose based on your needs and budget.
Can you set up payment gateways and automatic shipping? | Yes. I have integrated Midtrans, DOKU and Stripe, plus automatic shipping rates and labels through KiriminAja.
Can I manage the website myself afterwards? | Yes. You can change text, photos and products yourself, and I show you how once the website is live.',
			),
		),
		array(
			'key'      => 'seo',
			'order'    => 2,
			'projects' => '',
			'match'    => array( 'SEO & GEO Optimization', 'Optimasi SEO & GEO' ),
			'id'       => array(
				'url' => '/layanan/jasa-seo/',
				'h1' => 'Jasa SEO & GEO: *Ranking di Google dan Jawaban AI*',
				'anchor' => 'jasa SEO',
				'lead' => 'Saya membantu website Anda mudah ditemukan di Google dan di jawaban AI seperti ChatGPT, Gemini, dan Perplexity. Mulai dari audit teknis, perbaikan on-page, sampai schema markup dan konten yang menjawab pertanyaan calon pelanggan.',
				'tech' => 'Google Search Console, Google Analytics 4, Yoast SEO, Schema markup, FAQ schema, PageSpeed Insights',
				'body' => '## SEO teknis dan on-page yang rapi
Saya memulai dengan audit: halaman mana yang sudah terindeks, mana yang bermasalah, dan apa yang membuat website lambat atau sulit dipahami mesin pencari. Lalu saya merapikan meta title, meta description, slug, heading, struktur halaman, dan internal link, agar setiap halaman jelas topiknya dan saling terhubung.
## GEO: siap muncul di jawaban AI
Semakin banyak orang bertanya ke ChatGPT, Gemini, atau Perplexity sebelum memilih penyedia jasa. Generative engine optimization (GEO) memastikan bisnis Anda dipahami dengan benar oleh AI: informasi yang konsisten, FAQ yang menjawab pertanyaan nyata, dan schema markup yang menghubungkan bisnis, layanan, dan orang di baliknya.
## Schema markup yang efisien
Schema membantu Google memahami produk, layanan, FAQ, dan profil bisnis Anda. Saya menyusunnya seefisien mungkin dalam satu graf yang saling terhubung, sehingga tidak ada data ganda atau saling bertentangan antara plugin SEO dan tema.
## Konten yang menjawab pertanyaan pelanggan
Peringkat yang bertahan lama datang dari konten yang benar-benar berguna. Saya membantu menyusun halaman layanan, panduan produk, dan FAQ yang menjawab pertanyaan calon pelanggan, dan melaporkan perkembangannya setiap bulan.',
				'who' => 'Website yang sudah ada tapi sepi pengunjung | Audit dan perbaikan agar halaman Anda mulai muncul di Google.
Bisnis lokal dan jasa | Halaman layanan dan area yang jelas untuk pencarian di kota Anda.
Toko online | Halaman produk dan kategori yang tersusun rapi dengan schema produk dan FAQ.
Brand yang ingin dikenali AI | Informasi bisnis yang konsisten agar muncul di jawaban ChatGPT, Gemini, dan Perplexity.',
				'faq' => 'Berapa lama sampai hasil SEO terlihat? | SEO butuh waktu karena Google perlu merayapi dan menilai ulang halaman Anda. Perbaikan teknis bisa terasa lebih cepat, sedangkan peringkat untuk kata kunci yang kompetitif biasanya butuh beberapa bulan.
Apa bedanya SEO dan GEO? | SEO berfokus pada peringkat di hasil pencarian Google. GEO berfokus agar AI seperti ChatGPT, Gemini, dan Perplexity memahami dan menyebut bisnis Anda dengan benar. Keduanya saling menguatkan.
Apakah ada laporan perkembangan? | Ada. Saya mengirim laporan progres bulanan berisi perubahan yang dikerjakan dan perkembangan di Google Search Console.
Apakah bisa SEO untuk website yang tidak saya buat? | Bisa. Saya bisa mengaudit dan memperbaiki website WordPress, WooCommerce, Shopify, maupun Magento yang sudah ada.',
			),
			'en'       => array(
				'url' => '/en/services/seo/',
				'h1' => 'SEO & GEO Services: *Rank on Google and in AI Answers*',
				'anchor' => 'SEO',
				'lead' => 'I help your website get found on Google and in AI answers such as ChatGPT, Gemini and Perplexity. From a technical audit and on-page fixes to schema markup and content that answers your customers’ questions.',
				'tech' => 'Google Search Console, Google Analytics 4, Yoast SEO, Schema markup, FAQ schema, PageSpeed Insights',
				'body' => '## Clean technical and on-page SEO
I start with an audit: which pages are indexed, which have problems, and what makes the website slow or hard for search engines to understand. Then I tidy up meta titles, meta descriptions, slugs, headings, page structure and internal links, so every page has a clear topic and the pages support each other.
## GEO: ready for AI answers
More and more people ask ChatGPT, Gemini or Perplexity before choosing a provider. Generative engine optimization (GEO) makes sure AI understands your business correctly: consistent information, FAQs that answer real questions, and schema markup that connects your business, your services and the people behind them.
## Efficient schema markup
Schema helps Google understand your products, services, FAQs and business profile. I structure it as efficiently as possible in one connected graph, so there is no duplicate or conflicting data between your SEO plugin and your theme.
## Content that answers customers’ questions
Rankings that last come from genuinely useful content. I help you build service pages, product guides and FAQs that answer what customers are asking, and I report on progress every month.',
				'who' => 'Existing websites with little traffic | An audit and fixes so your pages start showing up on Google.
Local and service businesses | Clear service and area pages for searches in your city.
Online stores | Well-structured product and category pages with product and FAQ schema.
Brands that want AI to know them | Consistent business information so you appear in ChatGPT, Gemini and Perplexity answers.',
				'faq' => 'How long until SEO shows results? | SEO takes time because Google needs to crawl and re-evaluate your pages. Technical fixes can show sooner, while rankings for competitive keywords usually take several months.
What is the difference between SEO and GEO? | SEO focuses on ranking in Google search results. GEO focuses on AI tools like ChatGPT, Gemini and Perplexity understanding and mentioning your business correctly. Each one strengthens the other.
Do you send progress reports? | Yes. I send a monthly progress report with the changes made and the progress in Google Search Console.
Can you do SEO for a website you did not build? | Yes. I can audit and improve existing WordPress, WooCommerce, Shopify and Magento websites.',
			),
		),
		array(
			'key'      => 'digital-marketing',
			'order'    => 3,
			'projects' => '',
			'match'    => array( 'Digital Marketing' ),
			'id'       => array(
				'url' => '/layanan/jasa-digital-marketing/',
				'h1' => 'Jasa Digital Marketing: *Google Ads, Meta Ads & Landing Page*',
				'anchor' => 'jasa digital marketing',
				'lead' => 'Iklan yang bagus butuh halaman tujuan yang bagus dan tracking yang jujur. Saya menyiapkan kampanye Google Ads dan Meta Ads, landing page yang fokus pada konversi, dan tracking GA4, agar setiap rupiah iklan bisa diukur hasilnya.',
				'tech' => 'Google Ads, Meta Ads, Google Analytics 4, Google Tag Manager, Landing page, Conversion tracking',
				'body' => '## Google Ads dan Meta Ads yang terarah
Saya membantu menyiapkan kampanye Google Ads untuk orang yang sudah mencari layanan atau produk Anda, dan Meta Ads di Facebook dan Instagram untuk menjangkau calon pelanggan baru. Target, anggaran, dan pesan iklan disesuaikan dengan tujuan Anda: chat WhatsApp, form penawaran, atau pembelian di toko online.
## Landing page yang mengubah klik menjadi prospek
Mengirim iklan ke halaman yang lambat atau membingungkan sama dengan membuang anggaran. Karena saya juga seorang web developer, landing page dibuat cepat, jelas, dan fokus pada satu tindakan, lengkap dengan tombol WhatsApp atau form yang mudah diisi di HP.
## Tracking konversi dengan GA4
Saya menyiapkan Google Analytics 4 dan tracking konversi, sehingga Anda tahu iklan mana yang benar-benar menghasilkan chat, form, atau penjualan, bukan sekadar klik.
## Optimasi berkelanjutan
Kampanye dipantau dan disesuaikan secara berkala: kata kunci, audiens, materi iklan, dan halaman tujuan diperbaiki berdasarkan data, agar biaya per prospek semakin efisien.',
				'who' => 'Bisnis yang butuh prospek cepat | Iklan Google untuk orang yang sudah mencari layanan Anda.
Toko online dan brand | Meta Ads untuk menjangkau pembeli baru di Facebook dan Instagram.
Bisnis yang sudah beriklan tapi tidak tahu hasilnya | Tracking GA4 agar setiap kampanye bisa diukur.
Peluncuran produk atau promo | Landing page khusus yang cepat dan fokus pada satu tindakan.',
				'faq' => 'Berapa anggaran iklan minimal? | Anggaran iklan dibayar langsung ke Google atau Meta dan bisa disesuaikan dengan kemampuan Anda. Saya bantu menentukan anggaran awal yang masuk akal untuk menguji kampanye.
Apakah harus punya website untuk beriklan? | Tidak selalu, tetapi iklan bekerja jauh lebih baik dengan landing page yang cepat dan jelas. Saya bisa membuatkan landing page khusus untuk kampanye Anda.
Bagaimana saya tahu iklannya berhasil? | Dengan tracking konversi di GA4, Anda bisa melihat berapa chat, form, atau penjualan yang datang dari setiap kampanye.
Apakah bisa digabung dengan SEO? | Bisa. Iklan memberi hasil cepat, sementara SEO membangun trafik jangka panjang. Data dari iklan juga membantu menentukan kata kunci untuk SEO.',
			),
			'en'       => array(
				'url' => '/en/services/digital-marketing/',
				'h1' => 'Digital Marketing: *Google Ads, Meta Ads & Landing Pages*',
				'anchor' => 'digital marketing',
				'lead' => 'Good ads need a good landing page and honest tracking. I set up Google Ads and Meta Ads campaigns, conversion-focused landing pages and GA4 tracking, so you can measure what every rupiah of ad spend brings in.',
				'tech' => 'Google Ads, Meta Ads, Google Analytics 4, Google Tag Manager, Landing pages, Conversion tracking',
				'body' => '## Targeted Google Ads and Meta Ads
I help you set up Google Ads campaigns for people already searching for your service or product, and Meta Ads on Facebook and Instagram to reach new customers. Targeting, budget and ad messages follow your goal: a WhatsApp chat, a quote form or a purchase in your online store.
## Landing pages that turn clicks into leads
Sending ads to a slow or confusing page wastes budget. Because I am also a web developer, landing pages are fast, clear and focused on one action, with a WhatsApp button or a form that is easy to fill in on a phone.
## Conversion tracking with GA4
I set up Google Analytics 4 and conversion tracking, so you know which ads actually bring chats, forms or sales, not just clicks.
## Ongoing optimisation
Campaigns are monitored and adjusted regularly: keywords, audiences, ad creative and landing pages are improved based on the data, so the cost per lead keeps getting more efficient.',
				'who' => 'Businesses that need leads quickly | Google Ads for people already searching for your service.
Online stores and brands | Meta Ads to reach new buyers on Facebook and Instagram.
Businesses already running ads without clear results | GA4 tracking so every campaign can be measured.
Product launches and promotions | A dedicated landing page that is fast and focused on one action.',
				'faq' => 'What is the minimum ad budget? | Ad spend is paid directly to Google or Meta and can match what you can afford. I help you set a sensible starting budget to test the campaign.
Do I need a website to advertise? | Not always, but ads work much better with a fast, clear landing page. I can build a dedicated landing page for your campaign.
How do I know the ads are working? | With conversion tracking in GA4, you can see how many chats, forms or sales come from each campaign.
Can this be combined with SEO? | Yes. Ads bring quick results while SEO builds long-term traffic, and the ad data also helps choose keywords for SEO.',
			),
		),
		array(
			'key'      => 'website-care',
			'order'    => 4,
			'projects' => '',
			'match'    => array( 'Website Care & Security', 'Perawatan & Keamanan Website' ),
			'id'       => array(
				'url' => '/layanan/jasa-maintenance-website/',
				'h1' => 'Jasa Maintenance & *Keamanan Website*',
				'anchor' => 'jasa maintenance website',
				'lead' => 'Website yang lambat, terkena hack, atau email bisnis yang masuk spam bisa merugikan bisnis Anda. Saya menangani migrasi website dan domain, setup email bisnis, pembersihan malware, serta update dan backup rutin, agar website tetap aman dan berjalan lancar.',
				'tech' => 'WordPress, WooCommerce, Shopify, Magento, DNS, MX, SPF, DKIM, DMARC, SSL, MySQL, Git',
				'body' => '## Migrasi website dan domain tanpa drama
Pindah hosting, ganti domain, atau memindahkan website dari platform lama butuh perencanaan agar tidak ada halaman, email, atau data yang hilang. Saya menangani transfer domain, konfigurasi DNS, migrasi file dan database, sampai pengecekan akhir, dengan downtime seminimal mungkin.
## Email bisnis yang tidak masuk spam
Email dengan domain sendiri terlihat jauh lebih profesional. Saya menyiapkan dan memigrasikan email bisnis, termasuk record MX, SPF, DKIM, dan DMARC, agar email Anda terkirim dengan baik dan tidak mudah dipalsukan.
## Pembersihan website yang terkena hack
Jika website Anda tiba-tiba mengarahkan ke situs lain, muncul konten aneh, atau ditandai berbahaya, saya mencari kode berbahaya, menghapus file yang terinfeksi, dan mengamankan website. Saya memakai workflow berbantuan AI untuk mempercepat proses, lalu menutup celah yang dipakai peretas.
## Update, backup, dan perbaikan rutin
Plugin, tema, dan sistem yang tidak diperbarui adalah pintu masuk paling umum bagi peretas. Saya membantu update rutin, backup, perbaikan error, dan pembersihan database, agar website tetap cepat dan aman.',
				'who' => 'Website yang terkena hack | Pembersihan malware dan pengamanan agar tidak terulang.
Bisnis yang pindah hosting atau domain | Migrasi yang terencana dengan downtime seminimal mungkin.
Bisnis yang emailnya masuk spam | Setup MX, SPF, DKIM, dan DMARC yang benar.
Pemilik website tanpa tim IT | Update, backup, dan bantuan teknis saat dibutuhkan.',
				'faq' => 'Website saya terkena hack, apa yang harus dilakukan? | Jangan panik dan jangan langsung menghapus semuanya. Hubungi saya lewat WhatsApp; saya akan memeriksa website, mencari kode berbahaya, membersihkannya, dan menutup celah keamanannya.
Apakah migrasi website membuat website mati? | Dengan perencanaan yang baik, downtime bisa dibuat seminimal mungkin. Saya menyiapkan website di tempat baru terlebih dahulu, baru kemudian memindahkan domain dan DNS.
Kenapa email bisnis saya masuk spam? | Biasanya karena record SPF, DKIM, atau DMARC belum diatur dengan benar. Saya bisa memeriksa dan memperbaikinya.
Platform apa saja yang bisa ditangani? | Saya menangani WordPress, WooCommerce, Shopify, dan Magento, termasuk pekerjaan database dengan MySQL.',
			),
			'en'       => array(
				'url' => '/en/services/website-maintenance/',
				'h1' => 'Website Maintenance & *Security Services*',
				'anchor' => 'website maintenance',
				'lead' => 'A slow website, a hacked site or business emails landing in spam can cost you customers. I handle website and domain migrations, business email setup, malware clean-up, and regular updates and backups, so your website stays safe and runs smoothly.',
				'tech' => 'WordPress, WooCommerce, Shopify, Magento, DNS, MX, SPF, DKIM, DMARC, SSL, MySQL, Git',
				'body' => '## Website and domain migrations without the drama
Moving hosting, changing domains or leaving an old platform needs planning so no pages, emails or data are lost. I handle domain transfers, DNS configuration, file and database migration and the final checks, with as little downtime as possible.
## Business email that stays out of spam
Email on your own domain looks far more professional. I set up and migrate business email, including MX, SPF, DKIM and DMARC records, so your emails are delivered properly and are harder to spoof.
## Cleaning up hacked websites
If your website suddenly redirects elsewhere, shows strange content or is flagged as dangerous, I find the malicious code, remove infected files and secure the site. I use an AI-assisted workflow to work faster, then close the gaps the attackers used.
## Regular updates, backups and fixes
Outdated plugins, themes and systems are the most common way in for attackers. I help with regular updates, backups, error fixes and database clean-up, so your website stays fast and secure.',
				'who' => 'Hacked websites | Malware clean-up and hardening so it does not happen again.
Businesses changing hosting or domain | A planned migration with as little downtime as possible.
Businesses whose email lands in spam | Correct MX, SPF, DKIM and DMARC setup.
Website owners without an IT team | Updates, backups and technical help when you need it.',
				'faq' => 'My website was hacked. What should I do? | Do not panic and do not delete everything. Message me on WhatsApp; I will check the website, find the malicious code, clean it up and close the security gap.
Will a migration take my website offline? | With good planning, downtime can be kept to a minimum. I set the website up in its new place first, then move the domain and DNS.
Why do my business emails go to spam? | Usually because the SPF, DKIM or DMARC records are not set up correctly. I can check and fix them.
Which platforms can you handle? | I work with WordPress, WooCommerce, Shopify and Magento, including database work with MySQL.',
			),
		),
	);
	$out = array();
	foreach ( $all as $s ) {
		$t             = 'id' === $lang ? $s['id'] : $s['en'];
		$t['key']      = $s['key'];
		$t['order']    = $s['order'];
		$t['projects'] = $s['projects'];
		$t['match']    = $s['match'];
		$out[]         = $t;
	}
	return $out;
}
