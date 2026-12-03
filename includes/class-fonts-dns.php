<?php
/**
 * Web Fonts optimizer (Google Fonts combiner + local font preload) and DNS Prefetch.
 *
 * Emits clean standard HTML resource hints with zero vendor or author stamps.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Optimizes Google Fonts, preloads local font files, and injects clean DNS prefetch hints.
 */
class Fonts_Dns {

	/**
	 * Apply font optimization and DNS prefetch hints to an HTML document.
	 *
	 * @param string $html Rendered HTML document.
	 * @return string
	 */
	public static function process( $html ) {
		if ( ! is_string( $html ) || '' === $html ) {
			return is_string( $html ) ? $html : '';
		}

		if ( Options::is_enabled( 'optimize_web_fonts' ) ) {
			$html = self::optimize_google_fonts( $html );
		}

		$html = self::inject_preconnect( $html );
		$html = self::inject_font_preloads( $html );
		$html = self::inject_dns_prefetch( $html );

		return $html;
	}

	/**
	 * Combine multiple Google Fonts CSS2/CSS stylesheet links, ensure display=swap, and add preconnect.
	 *
	 * @param string $html HTML document.
	 * @return string
	 */
	private static function optimize_google_fonts( string $html ): string {
		$pattern = '/<link\b[^>]*href=["\']((?:https?:)?\/\/fonts\.googleapis\.com\/css2?\?[^"\']+)["\'][^>]*>/i';

		if ( ! preg_match_all( $pattern, $html, $matches, PREG_SET_ORDER ) ) {
			return $html;
		}

		$css2_families = array();
		$css1_families = array();
		$matched_tags  = array();

		foreach ( $matches as $match ) {
			$full_tag = $match[0];
			$raw_url  = html_entity_decode( $match[1], ENT_QUOTES, 'UTF-8' );

			// Only combine stylesheet links.
			if ( ! preg_match( '/rel=["\']stylesheet["\']/i', $full_tag ) ) {
				continue;
			}

			$matched_tags[] = $full_tag;

			if ( false !== stripos( $raw_url, '/css2?' ) ) {
				$query = (string) wp_parse_url( $raw_url, PHP_URL_QUERY );
				// Extract every family=... parameter (css2 allows repeated family params).
				if ( preg_match_all( '/(?:^|&)family=([^&]+)/i', $query, $fam_matches ) ) {
					foreach ( $fam_matches[1] as $fam ) {
						$css2_families[] = $fam;
					}
				}
			} else {
				$query = (string) wp_parse_url( $raw_url, PHP_URL_QUERY );
				parse_str( $query, $params );
				if ( ! empty( $params['family'] ) && is_string( $params['family'] ) ) {
					foreach ( explode( '|', $params['family'] ) as $fam ) {
						$fam = trim( $fam );
						if ( '' !== $fam ) {
							$css1_families[] = $fam;
						}
					}
				}
			}
		}

		if ( empty( $matched_tags ) || ( empty( $css2_families ) && empty( $css1_families ) ) ) {
			return $html;
		}

		$replacement_tags = array();

		// Preconnect hints (avoid duplicating if theme already printed them).
		if ( false === stripos( $html, 'rel="preconnect" href="https://fonts.googleapis.com' ) ) {
			$replacement_tags[] = '<link rel="preconnect" href="https://fonts.googleapis.com">';
		}
		if ( false === stripos( $html, 'rel="preconnect" href="https://fonts.gstatic.com' ) ) {
			$replacement_tags[] = '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
		}

		if ( ! empty( $css2_families ) ) {
			$unique_css2 = array_values( array_unique( $css2_families ) );
			$url         = 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $unique_css2 ) . '&display=swap';
			// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- Output-buffer HTML post-processor combining already-enqueued Google Fonts tags.
			$replacement_tags[] = '<link rel="stylesheet" href="' . esc_url( $url ) . '">';
		}

		if ( ! empty( $css1_families ) ) {
			$unique_css1 = array_values( array_unique( $css1_families ) );
			$url         = 'https://fonts.googleapis.com/css?family=' . rawurlencode( implode( '|', $unique_css1 ) ) . '&display=swap';
			// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- Output-buffer HTML post-processor combining already-enqueued Google Fonts tags.
			$replacement_tags[] = '<link rel="stylesheet" href="' . esc_url( $url ) . '">';
		}

		// Remove original individual tags and insert combined links cleanly before </head>.
		foreach ( $matched_tags as $tag ) {
			$html = str_replace( $tag, '', $html );
		}

		$injected = implode( "\n", $replacement_tags ) . "\n";
		return preg_replace( '/<\/head>/i', $injected . '</head>', $html, 1 ) ?? $html;
	}

	/**
	 * Inject clean <link rel="preload" as="font"> hints for user-configured local fonts.
	 *
	 * @param string $html HTML document.
	 * @return string
	 */
	private static function inject_font_preloads( string $html ): string {
		$urls = Options::get( 'fonts_preload_urls', array() );
		if ( ! is_array( $urls ) || empty( $urls ) ) {
			return $html;
		}

		$tags = '';
		foreach ( $urls as $url ) {
			$safe = esc_url( (string) $url );
			if ( '' === $safe ) {
				continue;
			}

			$type = '';
			$path = strtolower( (string) wp_parse_url( $safe, PHP_URL_PATH ) );
			if ( substr( $path, -6 ) === '.woff2' ) {
				$type = ' type="font/woff2"';
			} elseif ( substr( $path, -5 ) === '.woff' ) {
				$type = ' type="font/woff"';
			}

			$tags .= '<link rel="preload" as="font" href="' . $safe . '"' . $type . ' crossorigin>' . "\n";
		}

		if ( '' === $tags ) {
			return $html;
		}

		return preg_replace( '/<\/head>/i', $tags . '</head>', $html, 1 ) ?? $html;
	}

	/**
	 * Inject clean <link rel="preconnect"> hints for user-configured critical origins.
	 *
	 * @param string $html HTML document.
	 * @return string
	 */
	private static function inject_preconnect( $html ) {
		$origins = Options::get( 'preconnect_urls', array() );
		if ( ! is_array( $origins ) || empty( $origins ) ) {
			return $html;
		}

		$tags = '';
		$seen = array();
		foreach ( $origins as $raw ) {
			$raw = trim( (string) $raw );
			if ( '' === $raw ) {
				continue;
			}
			if ( ! preg_match( '/^https?:\/\//i', $raw ) ) {
				$raw = 'https://' . ltrim( $raw, '/' );
			}
			$parts = wp_parse_url( $raw );
			if ( ! is_array( $parts ) || empty( $parts['host'] ) ) {
				continue;
			}
			$scheme = ! empty( $parts['scheme'] ) && in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true )
				? strtolower( $parts['scheme'] )
				: 'https';
			$origin = $scheme . '://' . strtolower( $parts['host'] );
			if ( ! empty( $parts['port'] ) ) {
				$origin .= ':' . (int) $parts['port'];
			}

			if ( isset( $seen[ $origin ] ) || false !== stripos( $html, 'rel="preconnect" href="' . $origin ) ) {
				continue;
			}
			$seen[ $origin ] = true;
			$tags           .= '<link rel="preconnect" href="' . esc_url( $origin ) . '" crossorigin>' . "\n";
		}

		if ( '' === $tags ) {
			return $html;
		}

		return preg_replace( '/<\/head>/i', $tags . '</head>', $html, 1 ) ?? $html;
	}

	/**
	 * Inject clean <link rel="dns-prefetch"> hints for user-configured external domains.
	 *
	 * @param string $html HTML document.
	 * @return string
	 */
	private static function inject_dns_prefetch( $html ) {
		$urls = Options::get( 'dns_prefetch_urls', array() );
		if ( ! is_array( $urls ) || empty( $urls ) ) {
			return $html;
		}

		$tags = '';
		foreach ( $urls as $domain ) {
			$clean = preg_replace( '/^(?:https?:)?\/\//i', '', trim( (string) $domain ) ) ?? '';
			$clean = strtok( $clean, '/' ) ?: '';
			$clean = preg_replace( '/[^a-zA-Z0-9\.\-:]/', '', $clean ) ?? '';

			if ( '' === $clean || false === strpos( $clean, '.' ) ) {
				continue;
			}

			$tags .= '<link rel="dns-prefetch" href="//' . esc_attr( $clean ) . '">' . "\n";
		}

		if ( '' === $tags ) {
			return $html;
		}

		return preg_replace( '/<\/head>/i', $tags . '</head>', $html, 1 ) ?? $html;
	}
}
