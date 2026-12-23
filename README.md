# Lux Portfolio

A glowing purple/pink portfolio plugin for WordPress, made for web developers and freelancers. Everything is edited in WordPress: profile, experience, projects with case study pages, services, FAQ, contact form, About and Contact pages, one page per service and per city, a header with mega menus, a footer and a "Download CV" button. It works inside Elementor and with Polylang for two languages.

Made by [Minsa](https://minsa.id). See it live on [minsa.id](https://minsa.id).

## Install

1. Download `lux-portfolio.zip` from the latest [release](https://github.com/Minsa111/lux-portfolio/releases/latest).
2. WordPress → Plugins → Add New → Upload Plugin → choose the zip → Install → Activate.
3. Make a page, add a Shortcode widget (or block) with `[luxport_portfolio]`, and fill in **Lux Portfolio → Profile & Settings**. The top of that screen has step-by-step guides.

All shortcodes are listed in [readme.txt](readme.txt).

## Updates

Once installed, the plugin checks this repository's releases. When there is a newer one, WordPress shows **Update now** on the Plugins screen. Use **Check for updates** under the plugin's name to check straight away.

## Releasing a new version

1. Raise the version in two places in `lux-portfolio.php`: the `Version:` header and `LUXPORT_VERSION`. Also update `Stable tag` and the changelog in `readme.txt`.
2. Commit and push.
3. Create a tag with the same number and push it:

   ```
   git tag v2.0.1
   git push origin v2.0.1
   ```

4. The **Release** workflow builds `lux-portfolio.zip` (with the `lux-portfolio/` folder inside) and publishes a GitHub release with it. Sites see the update within 6 hours, or at once with **Check for updates**.

The tag must match the version in the plugin, or WordPress won't see it as newer.

## Lux Core

`core/` holds the code that every Lux plugin shares: color themes and effects, header and footer, icons, settings fields, quote form and updater. Each Lux plugin ships its own copy and the newest active copy loads, so `core/` must stay backward compatible: add functions, never rename or remove them. Raise the version in `core/lux-core.php` with every change, and copy the folder to the other Lux plugins when they are released.

## Upgrading from 1.x

Version 2.0.0 renames everything from `lux_` to `luxport_`. On the first page load after the update, the plugin moves the site over: settings, projects, services, FAQ, locations, inquiries, meta fields, menu links, Yoast settings and the shortcodes inside pages and Elementor. Old `[lux_…]` shortcodes keep working on upgraded sites.

## License

GPL-3.0-or-later. See [LICENSE](LICENSE).
