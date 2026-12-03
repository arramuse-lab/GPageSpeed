=== GPageSpeed ===
Contributors: arramuse-lab
Tags: performance, pagespeed, core web vitals, minify, webp
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Search Engine Optimizations Assistant - Lightweight Your Website WordPress speed optimization plugin for Core Web Vitals, Google PageSpeed Insights, frontend minification, media optimization, and database hygiene , zero caching conflicts, for better rangking and make your website first page at Search Engine.

== Description ==

Search Engine Optimizations Assistant - Lightweight Your Website WordPress speed optimization plugin for Core Web Vitals, Google PageSpeed Insights, frontend minification, media optimization, and database hygiene , zero caching conflicts, for better rangking and make your website first page at Search Engine.

By [Komara](https://github.com/arramuse-lab/GPageSpeed)

= Key Features =

* **Connect Your Site to Google Search Console:** Instant HTML meta verification (Google, Bing, Yandex, Pinterest, Baidu) plus optional self-hosted Google OAuth 2.0 integration for 1-click XML sitemap submission and 28-day Search Performance metrics.
* **Search Appearance:** Dynamic title & meta description templates, title separator, per-post SEO metabox with live Google SERP snippet preview, Knowledge Graph Schema.org `@graph` JSON-LD, Open Graph & Twitter Cards, indexing controls (`noindex`), and 5-plugin Auto-Yield.
* **XML Sitemap Generator:** Fast `/sitemap.xml` Sitemap Index with paginated post-type & taxonomy sub-sitemaps, Image Sitemap (`xmlns:image`), styled XSL browser preview, automatic `robots.txt` injection, and `noindex` post exclusion.
* **Environment Optimization:** `.htaccess` GZIP (`mod_deflate`) and Browser Caching (`mod_expires`), optional HTTPS redirect & mixed-content fixer, per-context WordPress Heartbeat API control, and scheduled or on-demand Database Maintenance.
* **Frontend Optimization:** Pure-PHP HTML, CSS, and JavaScript minification, optional CSS/JS combining with preload hints, render-blocking JS deferral, Google Fonts combining (`display=swap` + `preconnect`), local font preloading, clean DNS prefetch hints, query string removal, and emoji disabling.
* **Universal Media Optimization:** Browser-native lazy loading (`loading="lazy"`) with above-the-fold LCP image protection (`fetchpriority="high"`), maximum upload width control, universal PHP GD/Imagick image compression, and native WebP conversion with `<picture>` or `.htaccess` delivery, with no external shell binaries required.
* **On-Demand PageSpeed Insights:** Run Google PageSpeed Insights v5 tests for Mobile or Desktop on demand, inspect Core Web Vitals (LCP, FCP, CLS, TBT, Speed Index, TTFB), and review historical scores.
* **Tools & WP-CLI:** Portable JSON settings import/export, one-click reset, and `wp gpagespeed` CLI commands.

== Installation ==

1. Upload the `gpagespeed` folder to `/wp-content/plugins/` or install the ZIP archive through **Plugins -> Add New**.
2. Activate **GPageSpeed** in the WordPress Plugins screen.
3. Open **GPageSpeed** from the WordPress admin sidebar to configure your preferred optimizations.

== Frequently Asked Questions ==

= Does GPageSpeed include page caching? =

No. GPageSpeed intentionally omits HTML page caching so it can run safely alongside any server-level cache (NGINX FastCGI, LiteSpeed, Cloudflare, Varnish) or dedicated caching plugin without conflicts.

= Does GPageSpeed send telemetry or run background API calls? =

No. The plugin operates locally on your WordPress installation. External requests to Google PageSpeed Insights occur strictly when an administrator clicks "Analyze Page" in the PageSpeed Test tab.

== Privacy ==

GPageSpeed does not collect visitor data or send plugin telemetry. When an administrator manually runs a speed test on the PageSpeed Test tab, the target public page URL is sent to Google's PageSpeed Insights v5 API.

== Changelog ==

= 1.0.0 =
* Initial release of GPageSpeed with clean modular PHP architecture, native WordPress Settings API dashboard, custom jet-speedometer icon, zero page-cache conflicts, zero REST API routes, and universal PHP GD/Imagick media optimization.

== Resources ==

* Plugin logo (`admin/images/logo.png`, `admin/images/menu-icon.png`): Custom project artwork provided by the repository owner.
