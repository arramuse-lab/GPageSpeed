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
  <img src="https://img.shields.io/badge/WordPress-6.4%2B-0052CC?style=flat-square&logo=wordpress&logoColor=white" alt="WordPress 6.4+">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-4F5B93?style=flat-square&logo=php&logoColor=white" alt="PHP 7.4+">
  <img src="https://img.shields.io/badge/License-GPLv2%2B-0EA66C?style=flat-square" alt="GPLv2 or later">
  <img src="https://img.shields.io/badge/Caching%20Conflicts-Zero-0B1A4A?style=flat-square" alt="Zero Caching Conflicts">
  <img src="https://img.shields.io/badge/Custom%20REST%20API-None-0B1A4A?style=flat-square" alt="No Custom REST API">
</p>

---

## Architecture Highlights

- **Zero Page Caching Conflicts:** Runs cleanly alongside NGINX FastCGI Cache, LiteSpeed Cache, Cloudflare APO, Varnish, or any caching plugin without touching `advanced-cache.php` or `object-cache.php`.
- **Zero Custom REST API:** Uses native WordPress Settings API (`options.php`), `admin-post.php`, and nonce-verified `admin-ajax.php` with zero extra REST endpoints.
- **Zero Frontend Stamps & Zero Telemetry:** Emits clean standard HTML resource hints, SEO metadata, and XML sitemaps, with no vendor attributes, no HTML comment stamps, no promotional banners, and no telemetry.
- **Universal Hosting Compatibility:** Uses pure-PHP HTML/CSS/JS minification and native PHP `GD` / `Imagick` image compression and WebP conversion, with no external CLI binaries required.
- **Lightweight Admin Interface:** Built with pure HTML, Vanilla CSS, and Vanilla JS (under 35 KB total admin assets instead of heavy React/SPA bundles).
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

### 4. Environment Optimization
- Apache/LiteSpeed `.htaccess` **GZIP Compression (`mod_deflate`)** and **Browser Caching (`mod_expires`)** managed cleanly via WordPress marker blocks.
- Optional **Enforce HTTPS (301 Redirect)** rule and runtime **Mixed-Content HTTPS Fixer** for same-origin assets.
- Per-area **WordPress Heartbeat API Control** (Post & Page Editor, Dashboard, Frontend Visitors: Disabled or 15s/30s/60s/90s/120s).
- **Database Maintenance** (scheduled weekly via WP-Cron or on-demand via AJAX) with live overhead counters for Post Revisions, Auto-Drafts, Trashed Posts, Spam Comments, Trashed Comments, Expired Transients, and Table Optimization.

### 5. Frontend Optimization
- Pure-PHP **HTML Minification** (preserves `<pre>`, `<code>`, `<textarea>`, `<script>`, `<style>`, and conditional comments) with URL exclusion patterns.
- Pure-PHP **CSS Minification** (preserves `calc()` spacing, quoted strings, and rebases relative `url()` paths) plus optional **CSS Combining** and `<link rel="preload" as="style">`.
- Pure-PHP **JavaScript Minification** (preserves strings, regex literals, and ASI newlines, strips `sourceMappingURL` comments), optional **JS Combining**, and **Defer Render-Blocking JS** with handle exclusions.
- **Google Fonts Combiner** (merges multiple Google Fonts CSS2 requests, enforces `display=swap`, and adds `preconnect` to `fonts.gstatic.com`).
- **Local Font Preloading** (`.woff2` / `.woff` / `.ttf` / `.otf`) and clean **DNS Prefetch** hints.
- **Remove Query Strings** from static CSS/JS assets and **Disable WordPress Emojis**.

### 6. Universal Media Optimization
- **Browser-Native Lazy Loading** (`loading="lazy"`, `decoding="async"`) for content images, featured thumbnails, Gravatars, widgets, WooCommerce product images, iframes, and HTML5 `<video preload="none">`.
- **Above-the-Fold LCP Hero Protection:** Automatically skips lazy-loading for the first 1-3 images and injects `fetchpriority="high" loading="eager" decoding="sync"`.
- **Maximum Uploaded Image Width** control (`2560px`, `2048px`, `1920px`, `1600px`, or disabled).
- **Universal PHP GD / Imagick Compression** (Low 85%, Medium 75%, High 60%) on new uploads and via chunked batch processor for existing Media Library images.
- **Native WebP Conversion & Delivery:** Generates smaller sidecar `.webp` files via PHP GD or Imagick and delivers them via `<picture>` tag rewriting (compatible with NGINX, Apache, LiteSpeed, and CDNs) or `.htaccess` `Accept: image/webp` rules.

### 7. On-Demand Google PageSpeed Insights v5
- Run Mobile or Desktop Lighthouse audits on demand from the WordPress admin dashboard.
- Displays Performance Score, **Core Web Vitals** (`LCP`, `FCP`, `CLS`, `TBT`, `Speed Index`, `TTFB`), top optimization opportunities, and recent test history.
- Supports optional free Google Cloud PageSpeed Insights API key to avoid shared-IP quota limits.

### 8. Tools, WP-CLI & Clean Uninstall
- Portable **JSON Settings Export / Import** and **1-Click Reset to Defaults**.
- Native **WP-CLI Commands** (`wp gpagespeed status`, `clear-assets`, `db-cleanup`, `export`, `import`).
- Complete **Uninstall Cleanup** (`uninstall.php`) removing `.htaccess` markers, generated assets, cron jobs, plugin options, and post meta when deleted.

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

### 6. Environment Optimization (`.htaccess`, SSL, Heartbeat, Database)
![Environment Optimization](docs/screenshots/06-environment.png)

### 7. Frontend Optimization (Minify, Combine, Defer JS, Fonts, DNS)
![Frontend Optimization](docs/screenshots/07-frontend.png)

### 8. Media Optimization (Lazy Load, LCP Protection, Compression, WebP)
![Media Optimization](docs/screenshots/08-media.png)

### 9. On-Demand Google PageSpeed Insights & Core Web Vitals
![PageSpeed Insights Test](docs/screenshots/09-pagespeed.png)

### 10. Tools (Export, Import & Reset Settings)
![Tools](docs/screenshots/10-tools.png)

### 11. Per-Post Search Appearance Metabox (WordPress Editor)
![Post Editor SEO Metabox](docs/screenshots/11-post-seo-metabox.png)

---

## Installation

### Option A: Upload Release ZIP (Recommended)
1. Download the latest `gpagespeed.zip` from the [GitHub Releases](https://github.com/arramuse-lab/GPageSpeed/releases) page.
2. In your WordPress Admin dashboard, go to **Plugins > Add New > Upload Plugin**.
3. Upload `gpagespeed.zip`, click **Install Now**, and click **Activate**.
4. Open **GPageSpeed** in the WordPress sidebar to configure Search Console, Search Appearance, XML Sitemap, Environment, Frontend, and Media settings.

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
