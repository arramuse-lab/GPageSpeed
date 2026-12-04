<?php
/**
 * Single frontend HTML output-buffer pipeline for GPageSpeed.
 *
 * Strictly transforms HTML for enabled frontend/media optimizations without
 * writing page caches or injecting any author stamps.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Coordinates HTML output transformations safely on public HTML views only.
 */
class Parser {

	/**
	 * Register output buffer hook only when at least one HTML-pass optimization is active.
	 */
	public function register_hooks(): void {
		if ( ! $this->should_buffer() ) {
			return;
		}

		add_action( 'template_redirect', array( $this, 'start_buffer' ), 1 );
	}

	/**
	 * Determine if the current request needs HTML output buffering.
	 *
	 * @return bool
	 */
	private function should_buffer(): bool {
		if (
			is_admin() ||
			wp_doing_ajax() ||
			wp_doing_cron() ||
			( defined( 'REST_REQUEST' ) && REST_REQUEST ) ||
			( defined( 'WP_CLI' ) && WP_CLI ) ||
			Plugin::is_builder_request()
		) {
			return false;
		}

		return (
			Options::is_enabled( 'fix_insecure_content' ) ||
			Options::is_enabled( 'inline_small_css' ) ||
			Options::is_enabled( 'combine_css' ) ||
			Options::is_enabled( 'combine_js' ) ||
			Options::is_enabled( 'delay_js' ) ||
			Options::is_enabled( 'optimize_web_fonts' ) ||
			! empty( Options::get( 'preconnect_urls', array() ) ) ||
			! empty( Options::get( 'fonts_preload_urls', array() ) ) ||
			! empty( Options::get( 'dns_prefetch_urls', array() ) ) ||
			'' !== trim( (string) Options::get( 'cdn_url', '' ) ) ||
			Options::is_enabled( 'add_image_dimensions' ) ||
			Options::is_enabled( 'preload_lcp_image' ) ||
			Options::is_enabled( 'youtube_facade' ) ||
			Options::is_enabled( 'minify_html' ) ||
			( Options::is_enabled( 'webp_enabled' ) && 'picture' === Options::get( 'webp_delivery_mode', 'picture' ) )
		);
	}

	/**
	 * Start output buffering on template_redirect after conditional tags are ready.
	 */
	public function start_buffer(): void {
		if (
			is_feed() ||
			is_robots() ||
			is_trackback() ||
			is_embed() ||
			is_preview() ||
			is_customize_preview()
		) {
			return;
		}

		ob_start( array( $this, 'transform_html' ) );
	}

	/**
	 * Execute enabled HTML optimization passes in deterministic order.
	 *
	 * @param string $html Rendered page HTML.
	 * @return string
	 */
	public function transform_html( $html ) {
		if ( ! is_string( $html ) || '' === $html || false === stripos( $html, '</html>' ) ) {
			return (string) $html;
		}

		// Skip XML documents and AMP pages.
		$head_sample = substr( ltrim( $html ), 0, 250 );
		if ( 0 === strpos( $head_sample, '<?xml' ) || preg_match( '/<html\b[^>]*\b(?:amp|⚡)(?=[\s>])/i', $head_sample ) ) {
			return $html;
		}

		// 1. Mixed-content HTTPS upgrade.
		$html = Ssl::fix_insecure_content( $html );

		// 2. Inline small local CSS & combine CSS/JS (before HTML minification).
		$html = Frontend::inline_small_css_in_html( $html );
		$html = Frontend::combine_css_in_html( $html );
		$html = Frontend::combine_js_in_html( $html );

		// 3. Google Fonts combining, Preconnect origins, local font preloads, and DNS prefetch hints.
		$html = Fonts_Dns::process( $html );

		// 4. Add missing image width/height (CLS prevention), normalize duplicate attributes, YouTube facades, and LCP image preload.
		$html = Media::add_missing_image_dimensions( $html );
		$html = Media::normalize_img_attributes( $html );
		$html = Media::replace_youtube_with_facade( $html );
		$html = Media::preload_lcp_image_in_html( $html );

		// 5. WebP <picture> delivery rewrite (if enabled).
		if ( Options::is_enabled( 'webp_enabled' ) && 'picture' === Options::get( 'webp_delivery_mode', 'picture' ) ) {
			$html = Media::rewrite_images_to_picture( $html );
		}

		// 6. Delay non-critical third-party JavaScript until user interaction.
		$html = Frontend::delay_js_in_html( $html );

		// 7. Optional static asset CDN URL rewriting.
		$html = Frontend::rewrite_cdn_urls( $html );

		// 8. HTML minification (honoring URL exclusions).
		if ( Options::is_enabled( 'minify_html' ) && ! $this->is_current_url_excluded_from_html_minify() ) {
			$html = Minifier::minify_html( $html );
		}

		return $html;
	}

	/**
	 * Check whether the current request URI matches any user-excluded HTML minify patterns.
	 *
	 * @return bool
	 */
	private function is_current_url_excluded_from_html_minify(): bool {
		$excluded = Options::get( 'minify_html_exclude_urls', array() );
		if ( ! is_array( $excluded ) || empty( $excluded ) ) {
			return false;
		}

		$current = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';

		foreach ( $excluded as $pattern ) {
			$pattern = trim( (string) $pattern );
			if ( '' === $pattern ) {
				continue;
			}
			if ( false !== stripos( $current, $pattern ) ) {
				return true;
			}
		}

		return false;
	}
}
