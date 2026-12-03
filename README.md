<p align="center">
  <img src="admin/images/logo.png" alt="GPageSpeed Logo" width="128" height="128">
</p>

<h1 align="center">GPageSpeed</h1>

<p align="center">
  Search Engine Optimizations Assistant - Lightweight Your Website WordPress speed optimization plugin for Core Web Vitals, Google PageSpeed Insights, frontend minification, media optimization, and database hygiene , zero caching conflicts, for better rangking and make your website first page at Search Engine.
</p>

<p align="center">
  By <a href="https://github.com/arramuse-lab/GPageSpeed"><strong>Komara</strong></a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Version-1.0.0-0052CC?style=flat-square" alt="Version 1.0.0">
  <img src="https://img.shields.io/badge/WordPress-6.4%2B-0052CC?style=flat-square&logo=wordpress&logoColor=white" alt="WordPress 6.4+">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-4F5B93?style=flat-square&logo=php&logoColor=white" alt="PHP 7.4+">
  <img src="https://img.shields.io/badge/GTmetrix%20%26%20CWV-Ready-0EA66C?style=flat-square" alt="GTmetrix and Core Web Vitals Ready">
  <img src="https://img.shields.io/badge/License-GPLv2%2B-0EA66C?style=flat-square" alt="GPLv2 or later">
  <img src="https://img.shields.io/badge/Caching%20Conflicts-Zero-0B1A4A?style=flat-square" alt="Zero Caching Conflicts">
</p>

---

## Architecture Highlights

- **Zero Page Caching Conflicts:** Runs cleanly alongside NGINX FastCGI Cache, LiteSpeed Cache, Cloudflare APO, Varnish, or any caching plugin without touching `advanced-cache.php` or `object-cache.php`.
- **Zero Custom REST API:** Uses native WordPress Settings API (`options.php`), `admin-post.php`, and nonce-verified `admin-ajax.php` with zero extra REST endpoints.
- **Zero Frontend Stamps & Zero Telemetry:** Emits clean standard HTML resource hints, SEO metadata, and XML sitemaps, with no vendor attributes, no HTML comment stamps, no promotional banners, and no telemetry.
- **Full GTmetrix Recommendations & Features Coverage:** Covers Lighthouse, Core Web Vitals (LCP, INP, CLS, FCP, TBT, SI, TTFB), PageSpeed, and YSlow audits plus GTmetrix-grade reporting, CrUX real-user field data, global test locations, scheduled monitoring, historical trend charts, regression alerts, weekly email digests, and CSV exports.
- **Universal Hosting Compatibility:** Uses pure-PHP HTML/CSS/JS minification and native PHP `GD` / `Imagick` image compression and WebP conversion, with no external CLI binaries required.
- **Lightweight Admin Interface:** Built with pure HTML, Vanilla CSS, and Vanilla JS (zero React/SPA bundles, zero Chart.js bloat, pure inline SVG graphs).
- **5-Plugin SEO Auto-Yield:** Automatically pauses duplicate SEO meta and Schema output if Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework is active.

---

## Complete Feature List

### 1. Connect Your Site to Google Search Console
- Instant HTML `<meta>` site verification for **Google Search Console**, **Bing Webmaster Tools**, **Yandex Webmaster**, **Pinterest**, and **Baidu** (paste either the full `<meta>` tag or just the verification token).
- Direct self-hosted **Google OAuth 2.0** connection using your own Google Cloud Client ID and Client Secret (zero third-party proxy servers).
- **1-Click XML Sitemap Submission** directly to your Google Search Console property (`PUT /webmasters/v3/sites/{siteUrl}/sitemaps/{feedpath}`).
- On-demand **28-Day Search Performance Report** showing Total Clicks, Impressions, Average CTR, Average Position, and **Top 10 Queries** table cached locally.

### 2. Search Appearance & Technical SEO
- Configurable **Title Separator** (`-`, `|`, `•`, `»`, `/`, and more) and dynamic Smart-Tag templates (`{site_title}`, `{tagline}`, `{separator}`, `{title}`, `{excerpt}`, `{category}`, `{author}`, `{year}`, `{archive_title}`, `{archive_description}`).
- Real-time **Homepage Google Search Preview** in the admin tab plus a per-post/per-page **Search Appearance Metabox** with live SERP snippet preview, character counters, custom canonical URL, `noindex`, and `nofollow`.
- Connected **Schema.org `@graph` JSON-LD** structured data (`Organization` / `Person` Knowledge Graph, `WebSite` with `SearchAction`, `WebPage`, `BlogPosting`, and `BreadcrumbList`).
- **Open Graph** (`og:title`, `og:description`, `og:url`, `og:type`, `og:image`, article timestamps) and **Twitter / X Summary Cards** (`summary_large_image`) with fallback social share image support.
- Granular **Robots Indexing Controls** (`noindex` for Search & 404, Author archives, Date archives, Category archives, Tag archives, Posts, and Pages).
- Built-in **Auto-Yield** to prevent duplicate meta tags when a dedicated SEO plugin is active.

### 3. XML Sitemap Generator
- Permalink-agnostic `/sitemap.xml` Sitemap Index with paginated sub-sitemaps (configurable 100-5000 links per sitemap file).
- Selective **Post Types** and **Taxonomies** inclusion, optional **Author Archive Sitemap**, and post ID exclusion list.
- Automatic exclusion of `noindex` posts and pages from generated sitemaps.
- **Image Sitemap (`xmlns:image`)** support indexing featured images and embedded post images.
- Clean **XSLT 1.0 Stylesheet** (`/sitemap-style.xsl`) for human-readable browser preview.
- Automatic `Sitemap:` directive injection into dynamic WordPress `/robots.txt`.

### 4. Environment & Server Optimization (GTmetrix Server Audits)
- Apache/LiteSpeed `.htaccess` **GZIP Compression (`mod_deflate`)** with `Vary: Accept-Encoding` header.
- **Efficient Static Cache Policy (`mod_expires`)** with `Cache-Control: public, max-age=31536000, immutable` and clean ETag hygiene (`FileETag None`).
- **Enable HTTP Keep-Alive** (`Connection: keep-alive`) to reuse TCP connections across requests.
- **Static Asset CDN Origin URL Rewriter** (`Use a Content Delivery Network`) to serve `wp-content/uploads`, `themes`, and `plugins` assets from your CDN hostname.
- Optional **Enforce HTTPS (301 Redirect)** rule and runtime **Mixed-Content HTTPS Fixer** for same-origin assets.
- Per-area **WordPress Heartbeat API Control** (Post & Page Editor, Dashboard, Frontend Visitors: Disabled or 15s/30s/60s/90s/120s).
- **Database Maintenance** (scheduled weekly via WP-Cron or on-demand via AJAX) with live overhead counters for Post Revisions, Auto-Drafts, Trashed Posts, Spam Comments, Trashed Comments, Expired Transients, and Table Optimization.

### 5. Frontend Optimization (GTmetrix Render-Blocking, JS & Network Audits)
- Pure-PHP **HTML Minification** (preserves `<pre>`, `<code>`, `<textarea>`, `<script>`, `<style>`, and conditional comments) with URL exclusion patterns.
- Pure-PHP **CSS Minification** (preserves `calc()` spacing, quoted strings, and rebases relative `url()` paths), **Inline Small Local CSS (<= 4 KB)**, optional **CSS Combining**, and `<link rel="preload" as="style">`.
- Pure-PHP **JavaScript Minification** (preserves strings, regex literals, and ASI newlines, strips `sourceMappingURL` comments), optional **JS Combining**, and **Defer Render-Blocking JS**.
- **Delay Non-Critical Third-Party JS Until User Interaction** (`pointerdown`, `keydown`, `touchstart`, `scroll`, `mousemove` with passive listeners and zero `unload` handlers for 100% bfcache compliance) to cut Total Blocking Time (TBT), INP, and main-thread work.
- **Google Fonts Combiner** (merges multiple Google Fonts CSS2 requests, enforces `display=swap`, and adds `preconnect` to `fonts.gstatic.com`).
- **Preconnect to Required Origins**, **Local Font Preloading** (`.woff2` / `.woff`), and clean **DNS Prefetch** hints.
- **Remove Query Strings (`?ver=`)** and **WordPress Bloat Cleanup** (Disable Emojis, Disable oEmbed `wp-embed`, Remove frontend Dashicons CSS for logged-out visitors, Clean RSD/WLW/Shortlink/WP Generator `<head>` tags).

### 6. Universal Media Optimization (GTmetrix LCP, CLS, WebP & Facade Audits)
- **Browser-Native Lazy Loading** (`loading="lazy"`, `decoding="async"`) for content images, featured thumbnails, Gravatars, widgets, WooCommerce product images, iframes, and HTML5 `<video preload="none">`.
- **Above-the-Fold LCP Hero Protection:** Skips lazy-loading for the first 1-3 images with `fetchpriority="high" loading="eager" decoding="sync"`.
- **Preload Largest Contentful Paint (LCP) Image:** Automatically injects `<link rel="preload" as="image" fetchpriority="high">` in `<head>` (automatically preferring `.webp` when available).
- **Add Missing Explicit `width` and `height` on `<img>` Elements:** Resolves local image pixel dimensions automatically to prevent layout shifts (**0.000 CLS**).
- **Lazy Load Third-Party Resources with Facades (YouTube):** Replaces heavy YouTube `<iframe>` players with lightweight clickable preview thumbnails until the visitor clicks Play.
- **Maximum Uploaded Image Width** control (`2560px`, `2048px`, `1920px`, `1600px`, or disabled).
- **Universal PHP GD / Imagick Compression** (Low 85%, Medium 75%, High 60%) on new uploads and via chunked batch processor for existing Media Library images.
- **Native WebP Conversion & Delivery:** Generates smaller sidecar `.webp` files via PHP GD or Imagick and delivers them via `<picture>` tag rewriting (NGINX, Apache, LiteSpeed, CDNs) or `.htaccess` `Accept: image/webp` rules.

### 7. PageSpeed Insights & GTmetrix Performance Suite
- **Dual Testing Engines:**
  - **Google PageSpeed Insights v5** (Free Lighthouse + Real User Chrome UX Report / CrUX Field Data including real-user **INP**, **LCP**, **CLS**, **FCP**, **TTFB**).
  - **Official GTmetrix REST API v2.0** (Optional API key) supporting **Global Test Server Locations** (Vancouver, London, Sydney, San Antonio, Mumbai, Hong Kong, Sao Paulo), **Connection Speed Throttling** (Unthrottled, Cable, LTE, 4G, 3G), and **Ad Blocking**.
- **GTmetrix-Style Letter Grade (`A`-`F`)**, **Performance Score**, and **Structure Score** alongside all 6 Core Web Vitals & Lab Metrics (`LCP`, `FCP`, `CLS`, `TBT`, `Speed Index`, `TTFB`).
- **Page Weight & Request Waterfall Summary** (Total Page Size, Total HTTP Requests, DOM Elements, and per-resource-type breakdown table) + **Top Optimization Opportunities** ranked by impact.
- **Live 16-Point GTmetrix Recommendations Audit Matrix** showing real-time Optimized/Recommended status across Lighthouse, PageSpeed, and YSlow audits with 1-click jump links.
- **Page Overview (Typical Median / Best / Worst)** + **Pure-SVG Historical Performance & Structure Trend Chart** (zero JS chart library overhead).
- **Scheduled Performance Monitoring (`WP-Cron`):** Daily, Weekly, or Monthly automated tests on up to 5 monitored URLs.
- **Custom Regression Email Alerts & Alert Log:** Automatically emails you when Performance Score drops below your threshold or LCP exceeds your ms limit (with 6-hour per-URL repeat suppression).
- **Weekly Performance Digest Email** and **1-Click CSV Report Export** for Excel, Google Sheets, or client dashboards.

### 8. Tools, WP-CLI & Clean Uninstall
- Portable **JSON Settings Export / Import** (auto-strips API keys and OAuth secrets by default) and **1-Click Reset to Defaults**.
- Native **WP-CLI Commands** (`wp gpagespeed status`, `clear-assets`, `db-cleanup`, `export`, `import`).
- Complete **Uninstall Cleanup** (`uninstall.php`) removing `.htaccess` markers, generated assets, cron jobs, plugin options, alert logs, and post meta when deleted.

---

## GTmetrix Recommendations Coverage Matrix

| GTmetrix Audit Category | Covered Recommendations | GPageSpeed Module |
| :--- | :--- | :--- |
| **Core Web Vitals (LCP)** | Preload LCP image, Do not lazy-load LCP image, Reduce initial server response time | Media + Environment |
| **Core Web Vitals (CLS)** | Explicit `width` & `height` on `<img>` elements, Font `display=swap` | Media + Frontend |
| **Core Web Vitals (TBT / INP)** | Delay non-critical third-party JS, Defer render-blocking JS, YouTube facades, Passive listeners | Frontend + Media |
| **Images & Media** | Serve images in next-gen WebP, Defer offscreen images, Efficiently encode & properly size images | Media |
| **Network & Server** | Enable text compression (GZIP + Vary), Efficient static cache policy (Expires + Immutable + ETag), Enable Keep-Alive, Preconnect to required origins, Use a CDN | Environment + Frontend |
| **Payload & Bloat** | Minify HTML/CSS/JS, Inline small CSS, Keep request counts low (disable emojis, oEmbed, frontend Dashicons, head bloat), bfcache compliance | Frontend |
| **Monitoring & Reporting** | Grade (A-F), Performance + Structure Scores, CrUX real-user INP, Waterfall summary, Global Locations, Throttling, Ad Blocking, Scheduled Monitoring, Historical Graphs, Regression Alerts, Weekly Digest, CSV Export | PageSpeed & GTmetrix |

---

## Screenshots

### 1. Dashboard Overview
![GPageSpeed Dashboard](docs/screenshots/01-dashboard.png)

### 2. Connect Your Site to Google Search Console
![Connect Your Site to Google Search Console](docs/screenshots/02-search-console.png)

### 3. Search Appearance & Live Homepage SERP Preview
![Search Appearance](docs/screenshots/03-search-appearance.png)

### 4. XML Sitemap Generator Settings
![XML Sitemap Settings](docs/screenshots/04-sitemap.png)

### 5. Styled XML Sitemap Browser Preview (`/sitemap.xml`)
![XML Sitemap Browser Preview](docs/screenshots/05-sitemap-xsl-preview.png)

### 6. Environment Optimization (`.htaccess`, Keep-Alive, CDN, SSL, Heartbeat, Database)
![Environment Optimization](docs/screenshots/06-environment.png)

### 7. Frontend Optimization (Minify, Inline CSS, Delay JS, Preconnect, Fonts, Bloat Cleanup)
![Frontend Optimization](docs/screenshots/07-frontend.png)

### 8. Media Optimization (Lazy Load, LCP Preload, CLS Dimensions, YouTube Facades, Compression, WebP)
![Media Optimization](docs/screenshots/08-media.png)

### 9. PageSpeed Insights & GTmetrix Suite (Grade, CrUX Field Data, Waterfall, Trend Chart, Recommendations, Monitoring & Alerts)
![PageSpeed Insights and GTmetrix Suite](docs/screenshots/09-pagespeed.png)

### 10. Tools (Export, Import & Reset Settings)
![Tools](docs/screenshots/10-tools.png)

### 11. Per-Post Search Appearance Metabox (WordPress Editor)
![Post Editor SEO Metabox](docs/screenshots/11-post-seo-metabox.png)

---

## Installation

### Option A: Upload Release ZIP (Recommended)
1. Download the latest release archive from the [GitHub Releases](https://github.com/arramuse-lab/GPageSpeed/releases) page.
2. In your WordPress Admin dashboard, go to **Plugins > Add New > Upload Plugin**.
3. Upload `gpagespeed.zip`, click **Install Now**, and click **Activate**.
4. Open **GPageSpeed** in the WordPress sidebar to configure Search Console, Search Appearance, XML Sitemap, Environment, Frontend, Media, and PageSpeed & GTmetrix settings.

### Option B: Manual / Git Clone
```bash
cd wp-content/plugins
git clone https://github.com/arramuse-lab/GPageSpeed.git gpagespeed
```
Then activate **GPageSpeed** from **Plugins > Installed Plugins**.

---

## WP-CLI Commands

```bash
wp gpagespeed status
wp gpagespeed clear-assets
wp gpagespeed db-cleanup
wp gpagespeed export > gpagespeed-settings.json
wp gpagespeed import gpagespeed-settings.json
```

---

## Requirements

- WordPress **6.4** or higher
- PHP **7.4** or higher (tested up to PHP 8.3 and WordPress 7.1)
- PHP `GD` or `Imagick` extension (optional, required only for image compression and WebP generation)

## License

Licensed under the **GNU General Public License v2.0 or later** (`GPL-2.0-or-later`). See [LICENSE](LICENSE) for full details.
