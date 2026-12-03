<?php
/**
 * Pure-PHP HTML, CSS, and JavaScript minifier with zero external vendor dependencies.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Minifies HTML, CSS (preserving calc() spacing & rewriting relative url()), and JS safely.
 */
class Minifier {

	/**
	 * Minify an HTML document while preserving preformatted blocks, scripts, styles, and IE conditionals.
	 *
	 * @param string $html Raw HTML document.
	 * @return string
	 */
	public static function minify_html( string $html ): string {
		if ( '' === trim( $html ) ) {
			return $html;
		}

		$placeholders = array();
		$index        = 0;

		// Protect <pre>, <code>, <textarea>, <script>, <style>, and conditional comments.
		$protected_pattern = '/(<(?:pre|code|textarea|script|style)\b[^>]*>[\s\S]*?<\/(?:pre|code|textarea|script|style)>|<!--\[if[\s\S]*?<!\[endif\]-->)/i';

		$html = preg_replace_callback(
			$protected_pattern,
			static function ( array $matches ) use ( &$placeholders, &$index ): string {
				$token                  = '<!--GPS_HOLD_' . ( $index++ ) . '-->';
				$placeholders[ $token ] = $matches[0];
				return $token;
			},
			$html
		) ?? $html;

		// Remove standard HTML comments (keeping our temporary tokens).
		$html = preg_replace( '/<!--(?!GPS_HOLD_\d+-->)[\s\S]*?-->/', '', $html ) ?? $html;

		// Collapse redundant whitespace safely without gluing inline text nodes.
		$html = preg_replace( '/[ \t]+/', ' ', $html ) ?? $html;
		$html = preg_replace( '/\s*\r?\n\s*/', "\n", $html ) ?? $html;
		$html = preg_replace( '/>\n+</', '><', $html ) ?? $html;

		// Restore protected blocks verbatim.
		if ( ! empty( $placeholders ) ) {
			$html = strtr( $html, $placeholders );
		}

		return trim( $html );
	}

	/**
	 * Minify CSS safely (preserves quoted strings, data URIs, and calc() operators).
	 *
	 * @param string $css      Raw CSS content.
	 * @param string $base_url Optional source stylesheet URL for rebasing relative url().
	 * @return string
	 */
	public static function minify_css( string $css, string $base_url = '' ): string {
		if ( '' === trim( $css ) ) {
			return '';
		}

		if ( '' !== $base_url ) {
			$css = self::rewrite_css_urls( $css, $base_url );
		}

		// Protect quoted strings and url(...) from aggressive whitespace stripping.
		$tokens = array();
		$idx    = 0;

		$css = preg_replace_callback(
			'/(?:"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|url\(\s*[^)]+\s*\))/i',
			static function ( array $m ) use ( &$tokens, &$idx ): string {
				$key            = '__GPS_CSS_' . ( $idx++ ) . '__';
				$tokens[ $key ] = $m[0];
				return $key;
			},
			$css
		) ?? $css;

		// Strip /* ... */ comments.
		$css = preg_replace( '/\/\*[\s\S]*?\*\//', '', $css ) ?? $css;

		// Protect calc(...) / clamp(...) / min(...) / max(...) expressions so +/- spacing stays valid.
		$css = preg_replace_callback(
			'/\b(?:calc|clamp|min|max)\((?:[^()]+|\((?:[^()]+|\([^()]*\))*\))*\)/i',
			static function ( array $m ) use ( &$tokens, &$idx ): string {
				$normalized     = preg_replace( '/\s+/', ' ', $m[0] ) ?? $m[0];
				$key            = '__GPS_CSS_' . ( $idx++ ) . '__';
				$tokens[ $key ] = $normalized;
				return $key;
			},
			$css
		) ?? $css;

		// Collapse whitespace and trim around CSS punctuation.
		$css = preg_replace( '/\s+/', ' ', $css ) ?? $css;
		$css = preg_replace( '/\s*([\{\};:,>~])\s*/', '$1', $css ) ?? $css;
		$css = str_replace( ';}', '}', $css );

		if ( ! empty( $tokens ) ) {
			$css = strtr( $css, $tokens );
		}

		return trim( $css );
	}

	/**
	 * Rewrite relative url(...) references in CSS to absolute paths so combined/moved files stay valid.
	 *
	 * @param string $css      Raw CSS string.
	 * @param string $base_url Original stylesheet URL.
	 * @return string
	 */
	public static function rewrite_css_urls( string $css, string $base_url ): string {
		$parsed = wp_parse_url( $base_url );
		if ( ! is_array( $parsed ) || empty( $parsed['path'] ) ) {
			return $css;
		}

		$scheme   = isset( $parsed['scheme'] ) ? $parsed['scheme'] . '://' : '//';
		$host     = $parsed['host'] ?? '';
		$port     = isset( $parsed['port'] ) ? ':' . $parsed['port'] : '';
		$origin   = '' !== $host ? $scheme . $host . $port : '';
		$base_dir = trailingslashit( dirname( $parsed['path'] ) );

		return preg_replace_callback(
			'/url\(\s*(["\']?)([^)"\']+)\1\s*\)/i',
			static function ( array $m ) use ( $origin, $base_dir ): string {
				$quote = $m[1];
				$ref   = trim( $m[2] );

				if (
					'' === $ref ||
					0 === strpos( $ref, 'data:' ) ||
					0 === strpos( $ref, 'http://' ) ||
					0 === strpos( $ref, 'https://' ) ||
					0 === strpos( $ref, '//' ) ||
					0 === strpos( $ref, '#' )
				) {
					return $m[0];
				}

				if ( 0 === strpos( $ref, '/' ) ) {
					$resolved = $origin . $ref;
				} else {
					$resolved = $origin . self::normalize_path( $base_dir . $ref );
				}

				return 'url(' . $quote . $resolved . $quote . ')';
			},
			$css
		) ?? $css;
	}

	/**
	 * Normalize ../ and ./ segments in a URL path.
	 *
	 * @param string $path Path with optional query/fragment.
	 * @return string
	 */
	private static function normalize_path( string $path ): string {
		$suffix = '';
		$pos    = strcspn( $path, '?#' );
		if ( $pos < strlen( $path ) ) {
			$suffix = substr( $path, $pos );
			$path   = substr( $path, 0, $pos );
		}

		$parts = explode( '/', $path );
		$stack = array();

		foreach ( $parts as $part ) {
			if ( '' === $part || '.' === $part ) {
				continue;
			}
			if ( '..' === $part ) {
				array_pop( $stack );
			} else {
				$stack[] = $part;
			}
		}

		return '/' . implode( '/', $stack ) . $suffix;
	}

	/**
	 * Token-safe JavaScript minifier.
	 *
	 * Strips comments and redundant indentation/blank lines while preserving strings,
	 * template literals, regular expression literals, and ASI-significant newlines.
	 *
	 * @param string $js Raw JavaScript code.
	 * @return string
	 */
	public static function minify_js( string $js ): string {
		if ( '' === trim( $js ) ) {
			return '';
		}

		$len      = strlen( $js );
		$out      = '';
		$i        = 0;
		$prev_sig = ''; // Last significant non-whitespace char written.

		while ( $i < $len ) {
			$ch   = $js[ $i ];
			$next = ( $i + 1 < $len ) ? $js[ $i + 1 ] : '';

			// Single-quoted, double-quoted, or template string literals.
			if ( "'" === $ch || '"' === $ch || '`' === $ch ) {
				$quote = $ch;
				$out  .= $ch;
				$i++;
				while ( $i < $len ) {
					$c    = $js[ $i ];
					$out .= $c;
					if ( '\\' === $c && $i + 1 < $len ) {
						$i++;
						$out .= $js[ $i ];
					} elseif ( $c === $quote ) {
						$i++;
						break;
					}
					$i++;
				}
				$prev_sig = $quote;
				continue;
			}

			// Single-line comment // ...
			if ( '/' === $ch && '/' === $next ) {
				$i += 2;
				while ( $i < $len && "\n" !== $js[ $i ] && "\r" !== $js[ $i ] ) {
					$i++;
				}
				continue;
			}

			// Block comment /* ... */.
			if ( '/' === $ch && '*' === $next ) {
				$i += 2;
				while ( $i + 1 < $len && ! ( '*' === $js[ $i ] && '/' === $js[ $i + 1 ] ) ) {
					$i++;
				}
				$i += 2;
				// Insert space to prevent merging adjacent identifiers across removed comment.
				if ( '' !== $out && ! ctype_space( substr( $out, -1 ) ) ) {
					$out .= ' ';
				}
				continue;
			}

			// Regular expression literal heuristic: follows operator/delimiter or start of file.
			if ( '/' === $ch && ( '' === $prev_sig || false !== strpos( '(,=:[!&|?{};+-*/%^~<>', $prev_sig ) ) ) {
				$out .= $ch;
				$i++;
				$in_class = false;
				while ( $i < $len ) {
					$c    = $js[ $i ];
					$out .= $c;
					if ( '\\' === $c && $i + 1 < $len ) {
						$i++;
						$out .= $js[ $i ];
					} elseif ( '[' === $c ) {
						$in_class = true;
					} elseif ( ']' === $c ) {
						$in_class = false;
					} elseif ( '/' === $c && ! $in_class ) {
						$i++;
						break;
					} elseif ( "\n" === $c ) {
						$i++;
						break;
					}
					$i++;
				}
				$prev_sig = '/';
				continue;
			}

			// Newlines: collapse consecutive blank lines to a single newline to preserve ASI safety.
			if ( "\r" === $ch || "\n" === $ch ) {
				$out = rtrim( $out, " \t" );
				if ( '' !== $out && "\n" !== substr( $out, -1 ) ) {
					$out .= "\n";
				}
				while ( $i < $len && ( "\r" === $js[ $i ] || "\n" === $js[ $i ] || ' ' === $js[ $i ] || "\t" === $js[ $i ] ) ) {
					$i++;
				}
				continue;
			}

			// Horizontal whitespace: collapse runs of spaces/tabs to a single space.
			if ( ' ' === $ch || "\t" === $ch ) {
				if ( '' !== $out && ! ctype_space( substr( $out, -1 ) ) ) {
					$out .= ' ';
				}
				while ( $i < $len && ( ' ' === $js[ $i ] || "\t" === $js[ $i ] ) ) {
					$i++;
				}
				continue;
			}

			$out     .= $ch;
			$prev_sig = $ch;
			$i++;
		}

		return trim( $out );
	}
}
