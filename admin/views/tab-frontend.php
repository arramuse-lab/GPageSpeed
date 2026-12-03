<?php
/**
 * Frontend Optimization tab template.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gpagespeed_opts
 */

defined( 'ABSPATH' ) || exit;
?>

<form method="post" action="options.php" class="gps-form">
	<?php settings_fields( 'gpagespeed_settings_group' ); ?>
	<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="frontend">

	<div class="gps-section-header">
		<h2><?php esc_html_e( 'Frontend Optimization', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Pure-PHP minification, script deferral, Google Fonts combining, font preloading, and WordPress bloat removal.', 'gpagespeed' ); ?></p>
	</div>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'HTML Optimization', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_minify_html"><?php esc_html_e( 'Minify HTML Output', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Removes unnecessary whitespace and HTML comments while safely preserving pre, code, textarea, script, and style tags.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_minify_html" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[minify_html]" value="1" <?php checked( ! empty( $gpagespeed_opts['minify_html'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-field gps-mt-12">
			<label for="gps_minify_html_exclude_urls"><?php esc_html_e( 'Exclude URLs from HTML Minification (one path or keyword per line)', 'gpagespeed' ); ?></label>
			<textarea id="gps_minify_html_exclude_urls" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[minify_html_exclude_urls]" rows="2" class="gps-textarea" placeholder="/checkout/&#10;/my-account/"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['minify_html_exclude_urls'] ) ); ?></textarea>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'CSS Optimization', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_minify_css"><?php esc_html_e( 'Minify CSS Files', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Compresses local stylesheets into uploads/gpagespeed-assets/ while preserving calc() expressions and rebasing url() paths.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_minify_css" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[minify_css]" value="1" <?php checked( ! empty( $gpagespeed_opts['minify_css'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_inline_small_css"><?php esc_html_e( 'Inline Small Local CSS (<= 4 KB)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Inlines small local stylesheets directly into HTML to eliminate render-blocking CSS round-trips.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_inline_small_css" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[inline_small_css]" value="1" <?php checked( ! empty( $gpagespeed_opts['inline_small_css'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_combine_css"><?php esc_html_e( 'Combine CSS Files', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Bundles multiple local screen/all stylesheets into a single CSS file to cut HTTP requests. Optional on HTTP/2 & HTTP/3 servers.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_combine_css" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[combine_css]" value="1" <?php checked( ! empty( $gpagespeed_opts['combine_css'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_preload_combined_css"><?php esc_html_e( 'Preload Combined CSS', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Emits a <link rel="preload" as="style"> hint for the combined stylesheet to accelerate First Contentful Paint.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_preload_combined_css" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[preload_combined_css]" value="1" <?php checked( ! empty( $gpagespeed_opts['preload_combined_css'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-grid-2 gps-mt-12">
			<div class="gps-field">
				<label for="gps_minify_css_exclude"><?php esc_html_e( 'Exclude Handles from CSS Minify', 'gpagespeed' ); ?></label>
				<textarea id="gps_minify_css_exclude" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[minify_css_exclude]" rows="2" class="gps-textarea" placeholder="theme-custom-style"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['minify_css_exclude'] ) ); ?></textarea>
			</div>
			<div class="gps-field">
				<label for="gps_combine_css_exclude"><?php esc_html_e( 'Exclude Handles/Paths from CSS Combine', 'gpagespeed' ); ?></label>
				<textarea id="gps_combine_css_exclude" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[combine_css_exclude]" rows="2" class="gps-textarea" placeholder="woocommerce-layout"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['combine_css_exclude'] ) ); ?></textarea>
			</div>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'JavaScript Optimization', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_minify_js"><?php esc_html_e( 'Minify JavaScript Files', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Strips comments and extra whitespace safely while preserving strings, regex literals, and ASI line breaks.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_minify_js" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[minify_js]" value="1" <?php checked( ! empty( $gpagespeed_opts['minify_js'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_defer_js"><?php esc_html_e( 'Defer Render-Blocking JavaScript', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Adds defer to non-excluded frontend scripts so HTML rendering finishes faster.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_defer_js" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[defer_js]" value="1" <?php checked( ! empty( $gpagespeed_opts['defer_js'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_delay_js"><?php esc_html_e( 'Delay Non-Critical Third-Party JS Until User Interaction', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Delays matching analytics, chat, and ad scripts until scroll/click/keydown (passive listeners, bfcache-safe) to slash TBT and main-thread work.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_delay_js" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[delay_js]" value="1" <?php checked( ! empty( $gpagespeed_opts['delay_js'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_combine_js"><?php esc_html_e( 'Combine JavaScript Files', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Combines eligible local scripts into a footer bundle. Test interactive theme components after enabling.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_combine_js" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[combine_js]" value="1" <?php checked( ! empty( $gpagespeed_opts['combine_js'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-field gps-mt-12">
			<label for="gps_delay_js_keywords"><?php esc_html_e( 'Delayed Third-Party Script Keywords (one keyword per line)', 'gpagespeed' ); ?></label>
			<textarea id="gps_delay_js_keywords" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[delay_js_keywords]" rows="2" class="gps-textarea" placeholder="googletagmanager&#10;fbevents&#10;hotjar"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['delay_js_keywords'] ) ); ?></textarea>
		</div>

		<div class="gps-grid-3 gps-mt-12">
			<div class="gps-field">
				<label for="gps_minify_js_exclude"><?php esc_html_e( 'Exclude from JS Minify', 'gpagespeed' ); ?></label>
				<textarea id="gps_minify_js_exclude" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[minify_js_exclude]" rows="2" class="gps-textarea"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['minify_js_exclude'] ) ); ?></textarea>
			</div>
			<div class="gps-field">
				<label for="gps_defer_js_exclude"><?php esc_html_e( 'Exclude from JS Defer', 'gpagespeed' ); ?></label>
				<textarea id="gps_defer_js_exclude" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[defer_js_exclude]" rows="2" class="gps-textarea"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['defer_js_exclude'] ) ); ?></textarea>
			</div>
			<div class="gps-field">
				<label for="gps_combine_js_exclude"><?php esc_html_e( 'Exclude from JS Combine', 'gpagespeed' ); ?></label>
				<textarea id="gps_combine_js_exclude" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[combine_js_exclude]" rows="2" class="gps-textarea"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['combine_js_exclude'] ) ); ?></textarea>
			</div>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Web Fonts, Resource Hints & Bloat Cleanup', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_optimize_web_fonts"><?php esc_html_e( 'Combine & Optimize Google Fonts', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Merges multiple Google Fonts requests, enforces font-display=swap, and adds clean preconnect hints (zero vendor attributes).', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_optimize_web_fonts" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[optimize_web_fonts]" value="1" <?php checked( ! empty( $gpagespeed_opts['optimize_web_fonts'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_remove_query_strings"><?php esc_html_e( 'Remove Query Strings (?ver=) from Static Resources', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Strips version query parameters from CSS and JavaScript asset URLs for cleaner CDN/proxy caching.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_remove_query_strings" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[remove_query_strings]" value="1" <?php checked( ! empty( $gpagespeed_opts['remove_query_strings'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_disable_emojis"><?php esc_html_e( 'Disable WordPress Core Emojis', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Removes wp-emoji-release.min.js, inline emoji styles, and the WordPress core emoji DNS prefetch request.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_disable_emojis" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[disable_emojis]" value="1" <?php checked( ! empty( $gpagespeed_opts['disable_emojis'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_disable_embeds"><?php esc_html_e( 'Disable WordPress oEmbed Script (wp-embed)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Removes oEmbed discovery links and wp-embed.min.js to keep frontend request counts low.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_disable_embeds" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[disable_embeds]" value="1" <?php checked( ! empty( $gpagespeed_opts['disable_embeds'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_disable_dashicons_frontend"><?php esc_html_e( 'Remove Dashicons CSS for Logged-Out Visitors', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Dequeues the ~35 KB WordPress Dashicons stylesheet on public pages while keeping it active for logged-in admins.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_disable_dashicons_frontend" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[disable_dashicons_frontend]" value="1" <?php checked( ! empty( $gpagespeed_opts['disable_dashicons_frontend'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_clean_head_bloat"><?php esc_html_e( 'Clean Unnecessary WordPress Head Tags', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Removes RSD, WLWManifest, Shortlink, WP Generator, and adjacent post links from <head> for a leaner HTML document.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_clean_head_bloat" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[clean_head_bloat]" value="1" <?php checked( ! empty( $gpagespeed_opts['clean_head_bloat'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-grid-3 gps-mt-12">
			<div class="gps-field">
				<label for="gps_preconnect_urls"><?php esc_html_e( 'Preconnect Critical Origins (one origin per line)', 'gpagespeed' ); ?></label>
				<textarea id="gps_preconnect_urls" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[preconnect_urls]" rows="3" class="gps-textarea" placeholder="https://fonts.gstatic.com&#10;https://cdn.example.com"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['preconnect_urls'] ) ); ?></textarea>
			</div>

			<div class="gps-field">
				<label for="gps_fonts_preload_urls"><?php esc_html_e( 'Preload Local Font URLs (one .woff2/.woff URL per line)', 'gpagespeed' ); ?></label>
				<textarea id="gps_fonts_preload_urls" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[fonts_preload_urls]" rows="3" class="gps-textarea" placeholder="https://example.com/wp-content/themes/my-theme/fonts/inter.woff2"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['fonts_preload_urls'] ) ); ?></textarea>
			</div>

			<div class="gps-field">
				<label for="gps_dns_prefetch_urls"><?php esc_html_e( 'DNS Prefetch External Domains (one domain per line)', 'gpagespeed' ); ?></label>
				<textarea id="gps_dns_prefetch_urls" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[dns_prefetch_urls]" rows="3" class="gps-textarea" placeholder="cdn.example.com&#10;fonts.gstatic.com"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['dns_prefetch_urls'] ) ); ?></textarea>
			</div>
		</div>
	</article>

	<div class="gps-form-footer">
		<button type="submit" class="gps-btn gps-btn-primary">
			<?php esc_html_e( 'Save Frontend Settings', 'gpagespeed' ); ?>
		</button>
	</div>
</form>
