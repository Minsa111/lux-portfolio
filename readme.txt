=== Lux Portfolio ===
Contributors: minsa111
Tags: portfolio, personal website, freelancer, case study, elementor
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 2.8.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A glowing purple/pink portfolio for web developers and freelancers, editable in WordPress, with case studies, services, location pages and schema.

== Description ==

Lux Portfolio turns any page into a one-page portfolio and adds the pages a freelancer needs around it. Everything is edited in WordPress, under Lux Portfolio in the admin menu.

* Hero with photo, badge, buttons and floating stats
* About, Experience timeline, Education & Certifications
* Projects with their own case study pages (built-in layout, or paste your own HTML) and a /portfolio/ index
* Services, FAQ (accordion + FAQPage schema), contact section with a quote form (requests are saved under Inquiries and emailed to you)
* About page, Contact page, one page per service, one page per city or area
* Site header with mega menus (projects and services), language switch and mobile menu; site footer
* "Download CV" button: upload your PDF once, update it any time
* Person / ProfilePage / Service / ContactPage schema, joined to Yoast SEO's graph when Yoast is active
* Two languages with Polylang (texts per language, photos and links shared)
* Works inside Elementor (Shortcode widget) and with Ultimate Addons header/footer templates

The plugin ships with neutral sample content (one job, one project, four services, three FAQ). Edit or delete it.

== Installation ==

1. Plugins → Add New → Upload Plugin → choose lux-portfolio.zip → Install → Activate.
2. Pages → Add New (e.g. "Home") → Edit with Elementor. Page Layout "Elementor Full Width", add a Shortcode widget with [luxport_portfolio], container Full Width with 0 padding.
3. Settings → Reading → set the page as the homepage if you want.
4. Lux Portfolio → Profile & Settings: fill in your name, texts, photos, contact details and schema. The top of that screen has step-by-step guides for every page type.

== Updates ==

The plugin updates itself from GitHub Releases (github.com/Minsa111/lux-portfolio). When a new release is published, WordPress shows "Update now" on the Plugins screen like any other plugin. "Check for updates" under the plugin's name checks straight away.

Your settings, photos, projects and other content live in the WordPress database, so updates never overwrite them.

== Shortcodes ==

[luxport_portfolio]  the whole one-page portfolio
[luxport_hero nav="yes|no"]  [luxport_about]  [luxport_experience]  [luxport_projects count="3"]  [luxport_services]  [luxport_faq]  [luxport_contact]
[luxport_schema]  schema only, no visible output
[luxport_header]  [luxport_footer]  site header and footer
[luxport_about_page]  [luxport_contact_page faq="no"]
[luxport_services_page]  overview of all services (optional image="attachment ID" under the hero)
[luxport_service_page service="web-development"]  one service's page (keys: web-development, seo, digital-marketing, website-care, or the key you give a service). Short versions: [luxport_service_web_development] [luxport_service_seo] [luxport_service_digital_marketing] [luxport_service_website_care]
[luxport_locations]  the service areas page (optional image="attachment ID" under the hero)
[luxport_location city="springfield"]  one city's page (add cities under Lux Portfolio → Locations)
[luxport_blog posts_per_page="9" category="" contact="1" title="…" highlight="…" eyebrow="…" intro="…"]  blog page: hero, post cards (published posts in the current language, newest first, ?halaman=2 pagination), contact section and CollectionPage/ItemList schema
[luxport_cv_button style="primary|ghost" label="…" align="center"]  Download CV button

Section anchors for menus: /#lux-about /#lux-experience /#lux-work /#lux-services /#lux-faq /#lux-contact

== Frequently Asked Questions ==

= Two languages? =
Install Polylang and add your languages. Profile & Settings gets a tab per language; Experience, Projects, Services, FAQ and Locations become translatable. Photos, links, numbers and switches are shared.

= A case study page shows "Page not found" =
Settings → Permalinks → Save (no changes needed).

= Quote form emails don't arrive =
Requests are always saved under Lux Portfolio → Inquiries. For reliable email install an SMTP plugin such as WP Mail SMTP. With page caching, keep the cache lifetime under 12 hours so the form's security token stays valid.

= Reusing the design on other pages =
Give any Elementor container the CSS class "lux" and use the lux- classes inside an HTML widget, e.g. <span class="lux-shine">text</span> or <a class="lux-btn primary" href="#">Button</a>.

== External services ==

* Google Fonts (fonts.googleapis.com, fonts.gstatic.com): the Space Grotesk and Inter fonts are loaded from Google on the front end. Google's privacy policy: https://policies.google.com/privacy
* GitHub (api.github.com): the WordPress admin checks the plugin's GitHub repository for new releases, at most every 6 hours. Only the request itself is sent, no site data. GitHub's privacy statement: https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement

== Changelog ==

= 2.8.0 =
* New: Appearance → "Centered hero name" can show your short name large with your full name below it. Both stay in the main heading (H1).

= 2.7.1 =
* New: Portfolio section → "Order of the projects" can show the newest added projects first. The Portfolio page keeps your own order.
* New: a "See all projects" button under the section when it shows fewer projects than you have.

= 2.7.0 =
* New: optional "Latest posts" section at the end of the portfolio: your 3 newest blog posts and a link to the blog page. Turn it on in Profile & Settings → General. It is hidden in a language that has no posts.
* The header menu keeps 7 items on one line on small laptops.

= 2.6.2 =
* Fix: the centered hero name no longer runs off the right edge on screens about 900 to 1230px wide.

= 2.6.1 =
* Speed: the centered hero photo and name slide in without fading, so they are visible from the first paint (better LCP).

= 2.6.0 =
* New: the Services mega menu can show a second column of links. Give a sub-item of Services its own sub-items in Appearance → Menus (e.g. "Website per Industri" with one item per sector). Pick each link's icon with the CSS class lux-ico-NAME: home, store, helmet, food, medical, bed, dumbbell, factory, school, plane, or any built-in icon.

= 2.5.1 =
* New: entrance animation for the centered hero. The glow, photo, name, job title, intro, stats and tech strip appear one after another on page load. Turned off for visitors who prefer reduced motion and in the no-effects look.

= 2.5.0 =
* New: optional designer credit. Appearance → "Show a small designer credit" adds a "Website by Minsa" link to minsa.id after the footer copyright text. Off by default, text can be changed, and it never shows on minsa.id itself.

= 2.4.0 =
* New: About section skills as a logo marquee. Appearance → About skills → Logo marquee shows 1-3 rows of logo + name chips scrolling in alternating directions (pauses on hover, still wrapped list for reduced motion and the no-effects look). Each line of Settings → Skills is one row; a single line is split into even rows. Tools without a bundled logo show as a text chip.
* Added MySQL, Yoast SEO and Hostinger logos.

= 2.3.1 =
* Tech stack marquee shows brand logos (Simple Icons, CC0) instead of names, with the name kept as the icon's accessible label and tooltip. Names without a bundled logo still show as text.

= 2.3.0 =
* New: tech stack marquee in the centered hero. Add your tools under Appearance → Centered hero tech stack (comma separated) and they scroll slowly under your name. Pauses on hover; shown as a still, wrapped list for visitors who prefer reduced motion.

= 2.2.2 =
* Centered hero: the big name now scales to the content width and no longer overlaps the buttons and stats; smaller hero buttons.

= 2.2.1 =
* Centered hero reworked into a "big me" layout: a large cut-out photo with a soft glow, the Job title split left and right of it, the intro bottom-left, the stats bottom-right and the Full name in huge capitals along the bottom.
* New: Appearance → Centered hero photo, for a cut-out portrait (transparent background). Empty uses the profile photo.

= 2.2.0 =
* New: Appearance → Homepage hero. Pick Split (text left, photo right, as before) or Centered: a big round photo in the middle with your Full name under it as the main heading, your Job title under the name, then the intro, buttons and the two stats as a quiet row.
* SEO: the centered hero has one H1 with your name and job title, and the photo's alt text names you, your nickname and your job. The photo still loads first for a fast LCP.

= 2.1.0 =
* New: Lux Portfolio → Appearance. Pick a color theme (Purple glow, Ocean blue, Emerald, Sunset orange, Gold, Graphite, plus light themes Clean navy, Warm paper and Lilac), effects (full, subtle or none), layout (classic or editorial), corners (round, soft or square) and heading font (Space Grotesk, Inter or serif).
* New: header logo for light themes, shown automatically when a light theme is active.
* New: optional visitor design switch, a floating button that lets visitors flip to a second look (by default a calm, light, editorial version) with an optional one-time speech bubble. Links can force a look with ?design=alt or ?design=main.
* Under the hood: the stylesheet's hard-coded purple/pink colors are now CSS variables (--g1, --g2, --g3, --surface, --bg-rgb, --ink and more), so every theme recolors glows, cards, header and footer. The default look is unchanged.

= 2.0.11 =
* SEO: the /portfolio/ index page now has an H1. Its "Recent projects" heading was an H2, which left the page without a main heading. It looks the same as before.

= 2.0.10 =
* Fix: the Yoast helper endpoint (/luxport/v1/rendered/{id}) rendered every page in the default language. It now switches to the post's language (Polylang language, locale and the plugin's own language) while rendering and restores everything afterwards, even on errors.
* Fix: "Contact" appeared twice in the footer menu when the header menu already had a contact link.

= 2.0.9 =
* [luxport_locations]: descriptive region headings (setting "Region headings", e.g. "Web developer in %s"), an optional "What businesses here need" line under each city card (new Location field), a "How remote projects work" section (3 steps from settings, with "Google Business Profile" linked to google.com/business), an FAQ with FAQPage schema, and an optional image="ID" attribute.
* [luxport_services_page]: an H2 above the service cards (setting), service cards now use H3, optional image="ID" attribute.
* New default intro texts that start with the main keyphrase (only used where the setting was never saved).

= 2.0.8 =
* Fix: Yoast rejected the content modification because it was registered while the integration was still "loading". The order is now registerPlugin → fetch → pluginReady → registerModification (return value checked) → pluginReloaded, and it is re-added if Yoast resets its pluggable.
* Yoast analysis copy no longer includes breadcrumbs, eyebrows, backgrounds, the cursor, scripts, styles or SVGs, so the first paragraph is the page's real intro.

= 2.0.7 =
* Fix: Yoast content analysis now reliably sees the rendered shortcodes. The modification is verified in Yoast's pluggable after registering and re-registered if Yoast resets it (retries for up to 10 seconds, never registered twice).
* Change: in the text Yoast analyses, shortcodes are replaced by the rendered HTML in place (at the first shortcode's position) instead of appended, so the first paragraph is the page's real intro.

= 2.0.6 =
* Fix: fatal error (500) on the /luxport/v1/rendered/{id} REST endpoint under PHP 8 (validate_callback used an internal function).
* New: 301 redirects from the old /%category%/%postname%/ permalinks: a 404 on /tips-website/{slug}/ goes to the post's new URL (only if a published post with that slug exists), and /category/tips-website/ goes to the blog page.

= 2.0.5 =
* New [luxport_blog] shortcode: blog page with hero, responsive post cards (featured image, category, title, excerpt, Indonesian date, read time), pagination, contact section with a blended background, and CollectionPage + ItemList schema (merged into Yoast's own WebPage node when Yoast is active).
* Yoast SEO: in the block editor, pages that are only a Lux Portfolio shortcode (blog, location, service pages…) are now analysed using what the shortcode actually shows.
* The "Tips Website" category archive redirects (301) to the /blog/ page (filters: luxport_blog_redirect_categories, luxport_blog_page_slug).

= 2.0.4 =
* New: "page not found" (404) page in the Lux Portfolio design, with buttons and links to your services, About, Portfolio and Contact. Texts in Profile & Settings → Page not found (404); switch it off there to use the theme's page.

= 2.0.3 =
* Re-release of 2.0.2 (its tag pointed at the wrong commit). Includes the CV button that opens in a new tab and the even spacing around it.

= 2.0.2 =
* More even spacing around the CV button in the About section.

= 2.0.1 =
* CV button opens the PDF in a new tab by default (Profile & Settings → CV download → "Open the PDF in a new browser tab"; untick to download instead).

= 2.0.0 =
* Public template: personal content removed; neutral sample content and empty profile fields.
* All code names now use the "luxport_" prefix. Sites on 1.x are moved over automatically: settings, posts, meta fields, menu links, Yoast settings and shortcodes inside pages and Elementor. Old [lux_…] shortcodes keep working on those sites.
* Updates from GitHub Releases.
* Location pages ship without starter cities.
