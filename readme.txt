=== GPageSpeed ===
Contributors: arramuse
Tags: performance, pagespeed, gtmetrix, core web vitals, webp
Requires at least: 6.4
Tested up to: 7.1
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
* **Search Appearance:** Dynamic title & meta description templates, title separator, per-post SEO metabox with live Google SERP snippet preview, Knowledge Graph Schema.org `@graph` JSON-LD (including BreadcrumbList), Open Graph & Twitter Cards, indexing controls (`noindex`), and 5-plugin Auto-Yield.
* **XML Sitemap Generator:** Fast `/sitemap.xml` Sitemap Index with paginated post-type & taxonomy sub-sitemaps, Image Sitemap (`xmlns:image`), styled XSLT 1.0 browser preview, automatic `robots.txt` injection, and `noindex` post exclusion.
* **Environment & Server Rules (GTmetrix Ready):** `.htaccess` GZIP (`mod_deflate` + `Vary: Accept-Encoding`), Browser Caching (`mod_expires`, `Cache-Control: immutable`, clean ETag), HTTP Keep-Alive, static asset CDN URL rewriter, optional HTTPS redirect & mixed-content fixer, per-context WordPress Heartbeat API control, and scheduled or on-demand Database Maintenance.
* **Frontend Optimization (GTmetrix Ready):** Pure-PHP HTML, CSS, and JavaScript minification, Inline small local CSS (<= 4 KB), optional CSS/JS combining with preload hints, render-blocking JS deferral, Delay non-critical third-party JS until user interaction (passive & bfcache-safe), Google Fonts combining (`display=swap` + `preconnect`), custom Preconnect origins, local font preloading, clean DNS prefetch hints, query string removal, and WordPress bloat cleanup (emojis, oEmbed, frontend Dashicons, head tags).
* **Universal Media Optimization (GTmetrix Ready):** Browser-native lazy loading (`loading="lazy"`) with above-the-fold LCP image protection (`fetchpriority="high"`), automatic LCP hero image `<link rel="preload" as="image">`, automatic missing image `width` and `height` injection (0.000 CLS), lightweight YouTube facades, maximum upload width control, universal PHP GD/Imagick image compression, and native WebP conversion with `<picture>` or `.htaccess` delivery, with no external shell binaries required.
* **PageSpeed Insights & GTmetrix Suite:** Run live tests via Google PageSpeed Insights v5 (Lighthouse + Real User CrUX Field Data including INP) or Official GTmetrix REST API v2.0 (Global Test Locations, Connection Throttling, Ad Blocking), inspect Letter Grade (A-F), Performance & Structure Scores, Waterfall Resource Summary, live 16-point GTmetrix Recommendations Checklist, Historical SVG Trend Graph, Scheduled Monitoring, Regression Email Alerts, Weekly Performance Digest, and 1-Click CSV Report Export.
* **Tools & WP-CLI:** Portable JSON settings import/export, one-click reset, and `wp gpagespeed` CLI commands.

== Installation ==

1. Upload the `gpagespeed` folder to `/wp-content/plugins/` or install the ZIP archive through **Plugins -> Add New**.
2. Activate **GPageSpeed** in the WordPress Plugins screen.
3. Open **GPageSpeed** from the WordPress admin sidebar to configure your preferred optimizations.

== Frequently Asked Questions ==

= Does GPageSpeed include page caching? =

No. GPageSpeed intentionally omits HTML page caching so it can run safely alongside any server-level cache (NGINX FastCGI, LiteSpeed, Cloudflare, Varnish) or dedicated caching plugin without conflicts.

= Does GPageSpeed send telemetry or unauthorized background calls? =

No. The plugin collects zero telemetry. External requests to Google PageSpeed Insights or GTmetrix API occur strictly when triggered by an administrator or when the administrator explicitly enables Scheduled Performance Monitoring.

== Privacy ==

GPageSpeed does not collect visitor data or send plugin telemetry. When an administrator runs a speed test or enables scheduled monitoring, only the configured public page URL is sent to Google PageSpeed Insights v5 or GTmetrix REST API v2.0.

== External services ==

This plugin connects to optional external APIs strictly when configured or triggered by an administrator:

* **Google PageSpeed Insights API v5 (`https://www.googleapis.com/pagespeedonline/v5/runPagespeed`):** Sends the public page URL requested by the administrator to retrieve Lighthouse and CrUX performance metrics. Subject to [Google Terms of Service](https://policies.google.com/terms) and [Google Privacy Policy](https://policies.google.com/privacy).
* **Google Search Console & OAuth 2.0 (`https://accounts.google.com`, `https://oauth2.googleapis.com`, `https://www.googleapis.com/webmasters/v3/`):** Optional connection configured with the site owner's own Google Cloud OAuth credentials to submit XML sitemaps and fetch 28-day search performance statistics. Subject to [Google APIs Terms of Service](https://developers.google.com/terms) and [Google Privacy Policy](https://policies.google.com/privacy).
* **GTmetrix REST API v2.0 (`https://gtmetrix.com/api/2.0/`):** Optional connection used only when the site owner enters a GTmetrix API key and selects the GTmetrix engine to test a public URL. Subject to [GTmetrix Terms of Service](https://gtmetrix.com/terms-of-service.html) and [GTmetrix Privacy Policy](https://gtmetrix.com/privacy-policy.html).
* **YouTube Poster Thumbnails (`https://i.ytimg.com` & `https://www.youtube-nocookie.com`):** Used only when the administrator enables the optional YouTube Facade feature on pages that already embed YouTube videos. Subject to [YouTube Terms of Service](https://www.youtube.com/t/terms).

== Changelog ==

= 1.0.0 =
* Initial release of GPageSpeed with clean modular PHP architecture, native WordPress Settings API dashboard, custom jet-speedometer icon, zero page-cache conflicts, zero REST API routes, and universal PHP GD/Imagick media optimization.
* Includes Connect Your Site to Google Search Console (meta verification + self-hosted Google OAuth 2.0), Search Appearance & Technical SEO (smart-tag templates, live SERP preview, Schema.org `@graph` JSON-LD with BreadcrumbList, Open Graph, Twitter Cards, 5-plugin Auto-Yield), and XML Sitemap Generator (`/sitemap.xml`, Image Sitemaps, XSLT 1.0, `robots.txt`).
* Full GTmetrix Recommendations coverage: LCP image preloading, missing image width/height CLS protection, lightweight YouTube facades, Delay non-critical third-party JS until user interaction, Inline small local CSS, Preconnect origins, WordPress bloat cleanup (emojis, oEmbed, frontend Dashicons, head tags), HTTP Keep-Alive, immutable Cache-Control & ETag `.htaccess` rules, and static asset CDN URL rewriting.
* Full PageSpeed Insights & GTmetrix suite: Letter Grade (A-F), Performance & Structure scores, Real User CrUX Field Data (including INP), Page Weight & Waterfall Resource Summary, Official GTmetrix REST API v2.0 support (global test locations, connection throttling, ad blocking), 16-point live GTmetrix Recommendations Checklist, Page Overview (Typical/Best/Worst), Historical SVG Trend Graph, Scheduled WP-Cron Monitoring, Regression Email Alerts, Weekly Digest, and 1-Click CSV Export.

== Resources ==

* Plugin logo (`admin/images/logo.png`, `admin/images/menu-icon.png`): Custom project artwork provided by the repository owner.
