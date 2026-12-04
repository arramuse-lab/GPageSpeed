<?php
/**
 * Frontend asset optimization: CSS/JS minify & combine, JS defer, query strings, emojis.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Optimizes enqueued stylesheets, scripts, query strings, and WordPress core emojis.
 */
class Frontend {

	/**
	 * Built-in CSS handles never minified/combined to prevent core or editor regressions.
	 *
	 * @var array<int, string>
	 */
	private $default_css_exclude = array(
		'admin-bar',
		'dashicons',
	);

	/**
	 * Built-in JS handles never combined/deferred by default.
	 *
	 * @var array<int, string>
	 */
	private $default_js_exclude = array(
		'admin-bar',
		'jquery',
		'jquery-core',
		'jquery-migrate',
		'wp-i18n',
		'wp-hooks',
	);

	/**
	 * Register frontend hooks.
	 */
	public function register_hooks() {
		// Daily disk cap check for generated minified/combined files.
		add_action( 'gpagespeed_assets_gc_cron', array( Assets_Store::class, 'maybe_garbage_collect' ) );
		if ( ! wp_next_scheduled( 'gpagespeed_assets_gc_cron' ) ) {
			wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'gpagespeed_assets_gc_cron' );
		}

		// Disable emojis globally (head + feeds + email + TinyMCE) when enabled.
		if ( Options::is_enabled( 'disable_emojis' ) ) {
			$this->register_emoji_removal_hooks();
		}

		// Disable WordPress oEmbed host scripts & discovery links (cuts extra JS requests).
		if ( Options::is_enabled( 'disable_embeds' ) ) {
			$this->register_embed_removal_hooks();
		}

		// Remove unnecessary head meta tags (RSD, WLWManifest, Shortlink, WP Generator).
		if ( Options::is_enabled( 'clean_head_bloat' ) ) {
			$this->register_head_cleanup_hooks();
		}

		if ( is_admin() || Plugin::is_builder_request() ) {
			return;
		}

		// Dequeue dashicons CSS on frontend for logged-out visitors (~35 KB saved).
		if ( Options::is_enabled( 'disable_dashicons_frontend' ) ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_frontend_dashicons' ), 100 );
		}

		// Remove ?ver= query strings from static CSS/JS resources.
		if ( Options::is_enabled( 'remove_query_strings' ) ) {
			add_filter( 'style_loader_src', array( $this, 'strip_query_strings' ), 15 );
			add_filter( 'script_loader_src', array( $this, 'strip_query_strings' ), 15 );
		}

		// Defer non-excluded render-blocking JS.
		if ( Options::is_enabled( 'defer_js' ) ) {
			add_filter( 'script_loader_tag', array( $this, 'add_defer_attribute' ), 20, 3 );
		}

		// Individual CSS/JS file minification at print time.
		if ( Options::is_enabled( 'minify_css' ) ) {
			add_action( 'wp_print_styles', array( $this, 'minify_enqueued_styles' ), 11 );
			add_action( 'wp_print_footer_scripts', array( $this, 'minify_enqueued_styles' ), 11 );
		}

		if ( Options::is_enabled( 'minify_js' ) ) {
			add_action( 'wp_print_scripts', array( $this, 'minify_enqueued_scripts' ), 20 );
			add_action( 'wp_print_footer_scripts', array( $this, 'minify_enqueued_scripts' ), 9 );
		}
	}

	/**
	 * Disable WordPress oEmbed scripts and head discovery tags.
	 */
	private function register_embed_removal_hooks() {
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		add_filter( 'embed_oembed_discover', '__return_false' );
		add_action(
			'wp_footer',
			static function () {
				wp_deregister_script( 'wp-embed' );
			}
		);
	}

	/**
	 * Remove non-essential discovery and generator tags from <head>.
	 */
	private function register_head_cleanup_hooks() {
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
		remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
		add_filter( 'the_generator', '__return_empty_string' );
	}

	/**
	 * Remove Dashicons stylesheet for non-logged-in frontend visitors.
	 */
	public function dequeue_frontend_dashicons() {
		if ( ! is_user_logged_in() ) {
			wp_deregister_style( 'dashicons' );
		}
	}

	/**
	 * Disable WordPress emoji scripts, styles, and s.w.org DNS prefetch.
	 */
	private function register_emoji_removal_hooks() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'option_use_smilies', '__return_false' );
		add_filter( 'tiny_mce_plugins', array( $this, 'filter_tinymce_emojis' ) );
		add_filter( 'wp_resource_hints', array( $this, 'filter_emoji_resource_hints' ), 10, 2 );
	}

	/**
	 * Strip wpemoji from TinyMCE plugins.
	 *
	 * @param mixed $plugins TinyMCE plugins.
	 * @return array<int, string>
	 */
	public function filter_tinymce_emojis( $plugins ) {
		if ( ! is_array( $plugins ) ) {
			return array();
		}
		return array_values( array_diff( $plugins, array( 'wpemoji' ) ) );
	}

	/**
	 * Remove WordPress.org emoji CDN from dns-prefetch resource hints.
	 *
	 * @param mixed $urls          Resource hint URLs.
	 * @param mixed $relation_type Hint relation type.
	 * @return array<int, mixed>
	 */
	public function filter_emoji_resource_hints( $urls, $relation_type = '' ) {
		if ( ! is_array( $urls ) ) {
			return array();
		}

		if ( 'dns-prefetch' !== (string) $relation_type ) {
			return $urls;
		}

		return array_values(
			array_filter(
				$urls,
				static function ( $item ) {
					$href = is_array( $item ) ? (string) ( $item['href'] ?? '' ) : (string) $item;
					return false === strpos( $href, '/images/core/emoji/' );
				}
			)
		);
	}

	/**
	 * Remove version query string (`?ver=`) from static asset URLs.
	 *
	 * @param mixed $src Asset URL.
	 * @return mixed
	 */
	public function strip_query_strings( $src ) {
		if ( ! is_string( $src ) || '' === $src || false === strpos( $src, 'ver=' ) ) {
			return $src;
		}

		// Keep Google Fonts family queries intact.
		if ( false !== stripos( $src, 'fonts.googleapis.com' ) ) {
			return $src;
		}

		return remove_query_arg( 'ver', $src );
	}

	/**
	 * Add `defer` attribute to frontend scripts unless excluded or already async/defer/module.
	 *
	 * @param mixed $tag    Script HTML tag.
	 * @param mixed $handle Registered script handle.
	 * @param mixed $src    Script source URL.
	 * @return mixed
	 */
	public function add_defer_attribute( $tag, $handle = '', $src = '' ) {
		if ( ! is_string( $tag ) || ! is_string( $src ) || '' === $src || false === strpos( $tag, '<script' ) ) {
			return $tag;
		}

		$excluded = array_merge(
			array( 'admin-bar' ),
			(array) Options::get( 'defer_js_exclude', array() )
		);
		$excluded = (array) apply_filters( 'gpagespeed_defer_js_exclude', $excluded );

		if ( in_array( (string) $handle, $excluded, true ) ) {
			return $tag;
		}

		return preg_replace_callback(
			'/<script\b([^>]*\bsrc\s*=\s*["\'][^"\']+["\'][^>]*)>/i',
			static function ( $m ) {
				$open_tag = $m[0];
				$attrs    = $m[1];
				if ( preg_match( '/\b(?:defer|async)\b/i', $attrs ) || preg_match( '/\btype\s*=\s*["\']module["\']/i', $attrs ) ) {
					return $open_tag;
				}
				return '<script defer' . $attrs . '>';
			},
			$tag
		) ?? $tag;
	}

	/**
	 * Minify individual enqueued local CSS files and point wp_styles to generated copies.
	 */
	public function minify_enqueued_styles(): void {
		global $wp_styles;
		if ( ! ( $wp_styles instanceof \WP_Styles ) || empty( $wp_styles->queue ) ) {
			return;
		}

		$excluded = array_merge(
			$this->default_css_exclude,
			(array) Options::get( 'minify_css_exclude', array() )
		);
		$excluded = (array) apply_filters( 'gpagespeed_minify_css_exclude', $excluded );

		foreach ( $wp_styles->queue as $handle ) {
			if ( in_array( $handle, $excluded, true ) || ! isset( $wp_styles->registered[ $handle ] ) ) {
				continue;
			}

			$obj = $wp_styles->registered[ $handle ];
			if ( empty( $obj->src ) || ! is_string( $obj->src ) ) {
				continue;
			}

			$local_path = self::url_to_local_path( $obj->src );
			if ( false === $local_path || ! is_readable( $local_path ) ) {
				continue;
			}

			// Skip files already minified or inside our own generated assets store.
			if ( false !== strpos( $local_path, 'gpagespeed-assets' ) || preg_match( '/\.min\.css$/i', $local_path ) ) {
				continue;
			}

			$mtime    = (int) filemtime( $local_path );
			$filename = 'min-' . substr( md5( $local_path . '|' . $mtime ), 0, 16 ) . '.css';
			$cached   = Assets_Store::get_url_if_exists( $filename );

			if ( false === $cached ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$raw = @file_get_contents( $local_path );
				if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
					continue;
				}
				$min    = Minifier::minify_css( $raw, self::normalize_asset_url( $obj->src ) );
				$cached = Assets_Store::put( $filename, $min );
			}

			if ( false !== $cached ) {
				$wp_styles->registered[ $handle ]->src = $cached;
			}
		}
	}

	/**
	 * Minify individual enqueued local JS files and point wp_scripts to generated copies.
	 */
	public function minify_enqueued_scripts(): void {
		global $wp_scripts;
		if ( ! ( $wp_scripts instanceof \WP_Scripts ) || empty( $wp_scripts->queue ) ) {
			return;
		}

		$excluded = array_merge(
			array( 'admin-bar' ),
			(array) Options::get( 'minify_js_exclude', array() )
		);
		$excluded = (array) apply_filters( 'gpagespeed_minify_js_exclude', $excluded );

		foreach ( $wp_scripts->queue as $handle ) {
			if ( in_array( $handle, $excluded, true ) || ! isset( $wp_scripts->registered[ $handle ] ) ) {
				continue;
			}

			$obj = $wp_scripts->registered[ $handle ];
			if ( empty( $obj->src ) || ! is_string( $obj->src ) ) {
				continue;
			}

			$local_path = self::url_to_local_path( $obj->src );
			if ( false === $local_path || ! is_readable( $local_path ) ) {
				continue;
			}

			if ( false !== strpos( $local_path, 'gpagespeed-assets' ) || preg_match( '/\.min\.js$/i', $local_path ) ) {
				continue;
			}

			$mtime    = (int) filemtime( $local_path );
			$filename = 'min-' . substr( md5( $local_path . '|' . $mtime ), 0, 16 ) . '.js';
			$cached   = Assets_Store::get_url_if_exists( $filename );

			if ( false === $cached ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$raw = @file_get_contents( $local_path );
				if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
					continue;
				}
				$raw    = self::strip_js_source_map( $raw );
				$min    = self::strip_js_source_map( Minifier::minify_js( $raw ) );
				$cached = Assets_Store::put( $filename, $min );
			}

			if ( false !== $cached ) {
				$wp_scripts->registered[ $handle ]->src = $cached;
			}
		}
	}

	/**
	 * Combine eligible local <link rel="stylesheet"> tags in rendered HTML into a single bundle.
	 *
	 * @param string $html Rendered HTML document.
	 * @return string
	 */
	public static function combine_css_in_html( string $html ): string {
		if ( ! Options::is_enabled( 'combine_css' ) ) {
			return $html;
		}

		$pattern = '/<link\b[^>]*rel=["\']stylesheet["\'][^>]*>/i';
		if ( ! preg_match_all( $pattern, $html, $matches ) ) {
			return $html;
		}

		$excluded_tokens = array_merge(
			array( 'admin-bar', 'dashicons' ),
			(array) Options::get( 'combine_css_exclude', array() )
		);

		$targets     = array();
		$hash_inputs = array();

		foreach ( $matches[0] as $tag ) {
			// Skip print/special media stylesheets.
			if ( preg_match( '/media=["\']([^"\']+)["\']/i', $tag, $media_m ) ) {
				$media = strtolower( trim( $media_m[1] ) );
				if ( '' !== $media && 'all' !== $media && 'screen' !== $media ) {
					continue;
				}
			}

			if ( ! preg_match( '/href=["\']([^"\']+)["\']/i', $tag, $href_m ) ) {
				continue;
			}

			$href = html_entity_decode( $href_m[1], ENT_QUOTES, 'UTF-8' );

			// Check ID handle or filename exclusions.
			$id_attr = '';
			if ( preg_match( '/id=["\']([^"\']+)["\']/i', $tag, $id_m ) ) {
				$id_attr = preg_replace( '/-css$/', '', $id_m[1] ) ?? $id_m[1];
			}

			$skip = false;
			foreach ( $excluded_tokens as $token ) {
				if ( '' !== $token && ( $token === $id_attr || false !== strpos( $href, $token ) ) ) {
					$skip = true;
					break;
				}
			}
			if ( $skip ) {
				continue;
			}

			$local = self::url_to_local_path( $href );
			if ( false === $local || ! is_readable( $local ) ) {
				continue;
			}

			$targets[]     = array(
				'tag'  => $tag,
				'path' => $local,
				'url'  => self::normalize_asset_url( $href ),
			);
			$hash_inputs[] = $local . '|' . (int) filemtime( $local );
		}

		if ( count( $targets ) < 2 ) {
			return $html;
		}

		$bundle_file = 'bundle-' . substr( md5( implode( ';', $hash_inputs ) ), 0, 16 ) . '.css';
		$bundle_url  = Assets_Store::get_url_if_exists( $bundle_file );

		if ( false === $bundle_url ) {
			$combined = '';
			foreach ( $targets as $item ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$raw = @file_get_contents( $item['path'] );
				if ( ! is_string( $raw ) ) {
					continue;
				}
				// Strip @charset rules that are only valid at top of file.
				$raw       = preg_replace( '/@charset\s+["\'][^"\']+["\']\s*;/i', '', $raw ) ?? $raw;
				$combined .= Minifier::minify_css( $raw, $item['url'] ) . "\n";
			}

			if ( '' === trim( $combined ) ) {
				return $html;
			}

			$bundle_url = Assets_Store::put( $bundle_file, $combined );
			if ( false === $bundle_url ) {
				return $html;
			}
		}

		// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- Output-buffer HTML post-processor combining already-enqueued local stylesheets.
		$replacement = '<link rel="stylesheet" href="' . esc_url( $bundle_url ) . '" media="all">';
		if ( Options::is_enabled( 'preload_combined_css' ) ) {
			$replacement = '<link rel="preload" as="style" href="' . esc_url( $bundle_url ) . '">' . "\n" . $replacement;
		}

		// Replace the first matched stylesheet with the bundle and remove subsequent ones.
		$first = true;
		foreach ( $targets as $item ) {
			if ( $first ) {
				$html  = str_replace( $item['tag'], $replacement, $html );
				$first = false;
			} else {
				$html = str_replace( $item['tag'], '', $html );
			}
		}

		return $html;
	}

	/**
	 * Combine eligible local <script src="..."> tags in rendered HTML safely.
	 *
	 * @param string $html Rendered HTML document.
	 * @return string
	 */
	public static function combine_js_in_html( string $html ): string {
		if ( ! Options::is_enabled( 'combine_js' ) ) {
			return $html;
		}

		// Never combine on POST requests.
		if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) ) {
			return $html;
		}

		$pattern = '/<script\b[^>]*src=["\']([^"\']+)["\'][^>]*>\s*<\/script>/i';
		if ( ! preg_match_all( $pattern, $html, $matches, PREG_SET_ORDER ) ) {
			return $html;
		}

		$excluded_tokens = array_merge(
			array( 'admin-bar', 'jquery-core', 'jquery-migrate', 'jquery.min.js', 'wp-i18n', 'wp-hooks' ),
			(array) Options::get( 'combine_js_exclude', array() )
		);

		$targets     = array();
		$hash_inputs = array();

		foreach ( $matches as $match ) {
			$tag  = $match[0];
			$src  = html_entity_decode( $match[1], ENT_QUOTES, 'UTF-8' );

			// Never combine ES modules, nomodule, or custom script types.
			if ( preg_match( '/type=["\'](?!text\/javascript|application\/javascript)[^"\']+["\']/i', $tag ) || preg_match( '/\bnomodule\b/i', $tag ) ) {
				continue;
			}

			$id_attr = '';
			if ( preg_match( '/id=["\']([^"\']+)["\']/i', $tag, $id_m ) ) {
				$id_attr = preg_replace( '/-js$/', '', $id_m[1] ) ?? $id_m[1];
			}

			$skip = false;
			foreach ( $excluded_tokens as $token ) {
				if ( '' !== $token && ( $token === $id_attr || false !== strpos( $src, $token ) ) ) {
					$skip = true;
					break;
				}
			}
			if ( $skip ) {
				continue;
			}

			$local = self::url_to_local_path( $src );
			if ( false === $local || ! is_readable( $local ) ) {
				continue;
			}

			$targets[]     = array(
				'tag'  => $tag,
				'path' => $local,
			);
			$hash_inputs[] = $local . '|' . (int) filemtime( $local );
		}

		if ( count( $targets ) < 2 ) {
			return $html;
		}

		$bundle_file = 'bundle-' . substr( md5( implode( ';', $hash_inputs ) ), 0, 16 ) . '.js';
		$bundle_url  = Assets_Store::get_url_if_exists( $bundle_file );

		if ( false === $bundle_url ) {
			$combined = '';
			foreach ( $targets as $item ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$raw = @file_get_contents( $item['path'] );
				if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
					continue;
				}
				$raw       = self::strip_js_source_map( $raw );
				$code      = preg_match( '/\.min\.js$/i', $item['path'] ) ? trim( $raw ) : Minifier::minify_js( $raw );
				$code      = self::strip_js_source_map( $code );
				if ( '' === $code ) {
					continue;
				}
				$combined .= rtrim( $code, ';' ) . ";\n";
			}

			if ( '' === trim( $combined ) ) {
				return $html;
			}

			$bundle_url = Assets_Store::put( $bundle_file, $combined );
			if ( false === $bundle_url ) {
				return $html;
			}
		}

		$defer_attr = Options::is_enabled( 'defer_js' ) ? ' defer' : '';
		$bundle_tag = '<script' . $defer_attr . ' src="' . esc_url( $bundle_url ) . '"></script>';

		// Remove individual tags and place the combined script right before the final </body>.
		foreach ( $targets as $item ) {
			$html = str_replace( $item['tag'], '', $html );
		}

		$pos = strripos( $html, '</body>' );
		if ( false !== $pos ) {
			return substr_replace( $html, $bundle_tag . "\n</body>", $pos, 7 );
		}

		return $html . "\n" . $bundle_tag;
	}

	/**
	 * Strip JS sourceMappingURL comments so combined/minified scripts do not trigger 404 .map requests
	 * or comment out appended semicolons.
	 *
	 * @param mixed $js Raw or minified JavaScript.
	 * @return string
	 */
	public static function strip_js_source_map( $js ) {
		if ( ! is_string( $js ) || '' === $js ) {
			return '';
		}

		$js = preg_replace( '/^[ \t]*\/\/[#@]\s*sourceMappingURL=[^\r\n]*$/m', '', $js ) ?? $js;
		$js = preg_replace( '/\/\*[#@]\s*sourceMappingURL=[^*]*\*\//', '', $js ) ?? $js;
		$js = preg_replace( '/\/\/[#@]\s*sourceMappingURL=\S+\s*$/', '', $js ) ?? $js;

		return trim( $js );
	}

	/**
	 * Convert a local site asset URL into an absolute server path inside ABSPATH/WP_CONTENT_DIR.
	 *
	 * @param string $url Asset URL (absolute or root-relative).
	 * @return string|false
	 */
	public static function url_to_local_path( string $url ) {
		$clean_url = strtok( trim( $url ), '?#' );
		if ( ! is_string( $clean_url ) || '' === $clean_url ) {
			return false;
		}

		$site_host = wp_parse_url( site_url( '/' ), PHP_URL_HOST );
		$home_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
		$url_host  = wp_parse_url( $clean_url, PHP_URL_HOST );

		if ( is_string( $url_host ) && '' !== $url_host && $url_host !== $site_host && $url_host !== $home_host ) {
			return false;
		}

		$url_path = (string) wp_parse_url( $clean_url, PHP_URL_PATH );
		if ( '' === $url_path ) {
			return false;
		}

		$content_path = (string) wp_parse_url( content_url(), PHP_URL_PATH );
		if ( '' !== $content_path && 0 === strpos( $url_path, $content_path ) ) {
			$rel  = substr( $url_path, strlen( $content_path ) );
			$path = realpath( WP_CONTENT_DIR . $rel );
			if ( false !== $path && 0 === strpos( $path, realpath( WP_CONTENT_DIR ) ?: WP_CONTENT_DIR ) ) {
				return $path;
			}
		}

		$site_path = rtrim( (string) wp_parse_url( site_url(), PHP_URL_PATH ), '/' );
		$rel_root  = ( '' !== $site_path && 0 === strpos( $url_path, $site_path ) )
			? substr( $url_path, strlen( $site_path ) )
			: $url_path;

		$path = realpath( ABSPATH . ltrim( $rel_root, '/' ) );
		if ( false !== $path && 0 === strpos( $path, realpath( ABSPATH ) ?: ABSPATH ) ) {
			return $path;
		}

		return false;
	}

	/**
	 * Inline small local stylesheets (<= 4 KB) directly into HTML to eliminate blocking round-trips.
	 *
	 * @param mixed $html Rendered HTML document.
	 * @return string
	 */
	public static function inline_small_css_in_html( $html ) {
		if ( ! is_string( $html ) || '' === $html || ! Options::is_enabled( 'inline_small_css' ) ) {
			return is_string( $html ) ? $html : '';
		}

		$pattern = '/<link\b[^>]*rel=["\']stylesheet["\'][^>]*>/i';
		if ( ! preg_match_all( $pattern, $html, $matches ) ) {
			return $html;
		}

		$max_bytes       = (int) apply_filters( 'gpagespeed_inline_css_max_bytes', 4096 );
		$max_total_bytes = (int) apply_filters( 'gpagespeed_inline_css_max_total_bytes', 16384 );
		$inlined_total   = 0;
		$excluded        = array_merge(
			array( 'admin-bar', 'dashicons' ),
			(array) Options::get( 'minify_css_exclude', array() )
		);

		foreach ( $matches[0] as $tag ) {
			if ( $inlined_total >= $max_total_bytes ) {
				break;
			}

			if ( preg_match( '/media=["\']([^"\']+)["\']/i', $tag, $media_m ) ) {
				$media = strtolower( trim( $media_m[1] ) );
				if ( '' !== $media && 'all' !== $media && 'screen' !== $media ) {
					continue;
				}
			}

			if ( ! preg_match( '/href=["\']([^"\']+)["\']/i', $tag, $href_m ) ) {
				continue;
			}

			$href    = html_entity_decode( $href_m[1], ENT_QUOTES, 'UTF-8' );
			$id_attr = '';
			if ( preg_match( '/id=["\']([^"\']+)["\']/i', $tag, $id_m ) ) {
				$id_attr = preg_replace( '/-css$/', '', $id_m[1] ) ?? $id_m[1];
			}

			$skip = false;
			foreach ( $excluded as $token ) {
				if ( '' !== $token && ( $token === $id_attr || false !== strpos( $href, $token ) ) ) {
					$skip = true;
					break;
				}
			}
			if ( $skip ) {
				continue;
			}

			$local = self::url_to_local_path( $href );
			if ( false === $local || ! is_readable( $local ) ) {
				continue;
			}

			$size = (int) @filesize( $local );
			if ( $size <= 0 || $size > $max_bytes ) {
				continue;
			}

			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$raw = @file_get_contents( $local );
			if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
				continue;
			}

			// Skip files containing @import to avoid unresolved relative cascades.
			if ( false !== stripos( $raw, '@import' ) ) {
				continue;
			}

			$min = Minifier::minify_css( $raw, self::normalize_asset_url( $href ) );
			if ( '' === $min ) {
				continue;
			}

			$min_len = strlen( $min );
			if ( ( $inlined_total + $min_len ) > $max_total_bytes ) {
				continue;
			}

			$style_tag      = '<style>' . $min . '</style>';
			$html           = str_replace( $tag, $style_tag, $html );
			$inlined_total += $min_len;
		}

		return $html;
	}

	/**
	 * Delay matching non-critical third-party JavaScript until first user interaction
	 * (or 5s fallback) using passive listeners for optimal TBT, INP, and bfcache compatibility.
	 *
	 * @param mixed $html Rendered HTML document.
	 * @return string
	 */
	public static function delay_js_in_html( $html ) {
		if ( ! is_string( $html ) || '' === $html || ! Options::is_enabled( 'delay_js' ) ) {
			return is_string( $html ) ? $html : '';
		}

		$keywords = (array) Options::get( 'delay_js_keywords', array() );
		$keywords = array_values( array_filter( array_map( 'trim', $keywords ) ) );
		if ( empty( $keywords ) ) {
			return $html;
		}

		// Automatically pair inline fbq() calls when fbevents is delayed to prevent ReferenceError.
		$lower_keywords = array_map( 'strtolower', $keywords );
		if ( in_array( 'fbevents', $lower_keywords, true ) && ! in_array( 'fbq(', $lower_keywords, true ) ) {
			$keywords[] = 'fbq(';
		}

		$delayed_count = 0;

		$html = preg_replace_callback(
			'/<script\b([^>]*)>([\s\S]*?)<\/script>/i',
			static function ( $m ) use ( $keywords, &$delayed_count ) {
				$full  = $m[0];
				$attrs = $m[1];
				$body  = $m[2];

				// Never touch JSON-LD, importmap, template, or non-JS script blocks.
				if ( preg_match( '/\btype=["\']([^"\']+)["\']/i', $attrs, $tm ) ) {
					$t = strtolower( trim( $tm[1] ) );
					if ( ! in_array( $t, array( 'text/javascript', 'application/javascript', 'module' ), true ) ) {
						return $full;
					}
				}

				// Never delay core jQuery or GPageSpeed own scripts.
				if ( preg_match( '/jquery(?:-core|-migrate)?(?:\.min)?\.js|gpagespeed/i', $attrs ) ) {
					return $full;
				}

				// Never delay synchronous inline Google Consent Mode v2 default bootstrap scripts.
				if (
					! preg_match( '/\bsrc\s*=/i', $attrs ) &&
					(
						preg_match( '/\bid=["\'][^"\']*consent-mode[^"\']*["\']/i', $attrs ) ||
						preg_match( '/\bgtag\s*\(\s*["\']consent["\']\s*,\s*["\']default["\']/i', $body )
					)
				) {
					return $full;
				}

				$matched = false;
				foreach ( $keywords as $kw ) {
					if ( '' !== $kw && ( false !== stripos( $attrs, $kw ) || false !== stripos( $body, $kw ) ) ) {
						$matched = true;
						break;
					}
				}

				if ( ! $matched ) {
					return $full;
				}

				$delayed_count++;

				// Rewrite type and external src safely into data-gps-src.
				$new_attrs = preg_replace( '/\btype=["\'][^"\']*["\']/i', '', $attrs ) ?? $attrs;
				$new_attrs = preg_replace( '/\bsrc=(["\'])([^"\']+)\1/i', 'data-gps-src=$1$2$1', $new_attrs ) ?? $new_attrs;

				return '<script type="gps/delayed"' . $new_attrs . '>' . $body . '</script>';
			},
			$html
		) ?? $html;

		if ( $delayed_count <= 0 ) {
			return $html;
		}

		// Passive-only interaction loader (zero unload handlers for 100% bfcache compliance).
		$loader = '<script>(function(){var d=false,e=["pointerdown","keydown","touchstart","scroll","mousemove"];function r(){if(d)return;d=true;e.forEach(function(t){window.removeEventListener(t,r,{passive:true});});document.querySelectorAll(\'script[type="gps/delayed"]\').forEach(function(s){var n=document.createElement("script"),src=s.getAttribute("data-gps-src");Array.prototype.slice.call(s.attributes).forEach(function(a){if(a.name!=="type"&&a.name!=="data-gps-src"&&(!src||a.name!=="async"))n.setAttribute(a.name,a.value);});if(src){n.src=src;n.async=false;}else{n.text=s.textContent;}s.parentNode.replaceChild(n,s);});}e.forEach(function(t){window.addEventListener(t,r,{passive:true,once:true});});setTimeout(r,5000);})();</script>';

		$pos = strripos( $html, '</body>' );
		if ( false !== $pos ) {
			return substr_replace( $html, $loader . "\n</body>", $pos, 7 );
		}

		return $html . "\n" . $loader;
	}

	/**
	 * Rewrite local static asset URLs (wp-content/uploads, themes, plugins) to a configured CDN origin.
	 *
	 * @param mixed $html Rendered HTML document.
	 * @return string
	 */
	public static function rewrite_cdn_urls( $html ) {
		if ( ! is_string( $html ) || '' === $html ) {
			return is_string( $html ) ? $html : '';
		}

		$cdn = rtrim( trim( (string) Options::get( 'cdn_url', '' ) ), '/' );
		if ( '' === $cdn || ! preg_match( '/^https?:\/\//i', $cdn ) ) {
			return $html;
		}

		$site_origin = rtrim( (string) home_url( '' ), '/' );
		if ( '' === $site_origin || 0 === strcasecmp( $site_origin, $cdn ) ) {
			return $html;
		}

		$quoted = preg_quote( $site_origin, '/' );
		$exts   = 'css|js|jpe?g|png|gif|webp|avif|svg|ico|woff2?|ttf|otf|mp4|webm';
		$regex  = '/(' . $quoted . ')(\/wp-content\/(?:uploads|themes|plugins)\/[^"\'\s\)>]+\.(?:' . $exts . ')(?:\?[^"\'\s\)>]*)?)/i';

		return preg_replace( $regex, $cdn . '$2', $html ) ?? $html;
	}

	/**
	 * Ensure root-relative asset URLs resolve cleanly with site origin.
	 *
	 * @param string $url Raw asset URL.
	 * @return string
	 */
	private static function normalize_asset_url( string $url ): string {
		if ( 0 === strpos( $url, '//' ) ) {
			return ( is_ssl() ? 'https:' : 'http:' ) . $url;
		}
		if ( 0 === strpos( $url, '/' ) ) {
			return home_url( $url );
		}
		return $url;
	}
}
